<?php
declare(strict_types=1);

function respond(array $payload,int $status=200): never {
    http_response_code($status);
    echo json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;
}
function fail(string $message,?string $field=null,int $status=400): never {
    global $db;
    if($db->inTransaction()) $db->rollBack();
    respond(['error'=>$message,'field'=>$field],$status);
}
function value(string $name): string {
    global $data;
    return is_string($data[$name]??null)?$data[$name]:'';
}
function cookieSession(string $token,int $expires): void {
    global $origin;
    setcookie('salad_session',$token,['expires'=>$expires,'path'=>'/','httponly'=>true,
        'secure'=>str_starts_with($origin,'https://'),'samesite'=>'Strict']);
}
function issueSession(int $version): string {
    global $conf;
    $token=bin2hex(random_bytes(32));
    sql('INSERT INTO admin_sessions(sid,token_version,expires) VALUES(?,?,?)',[hash('sha256',$token),$version,time()+28800]);
    return $token.'.'.hash_hmac('sha256',$token,$conf['key']);
}
function authorize(): array {
    global $conf;
    $parts=explode('.',$_COOKIE['salad_session']??'');
    if(count($parts)!==2||!hash_equals(hash_hmac('sha256',$parts[0],$conf['key']),$parts[1]))
        fail('Silakan masuk kembali.',null,401);
    $session=sql('SELECT s.sid,a.token_version FROM admin_sessions s JOIN admins a ON a.id=1 AND a.token_version=s.token_version WHERE sid=? AND expires>?',[hash('sha256',$parts[0]),time()])->fetch();
    if(!$session) fail('Sesi berakhir.',null,401);
    return $session;
}
function login(): never {
    global $db,$conf;
    $email=strtolower(trim(value('email')));
    $password=value('password');
    $identity=hash_hmac('sha256',$email,$conf['key']);
    $ip=$_SERVER['REMOTE_ADDR'];
    if(str_starts_with($ip,'::ffff:')) $ip=substr($ip,7);
    $db->beginTransaction();
    // Serialisasi percobaan untuk akun tunggal agar batas tetap konsisten.
    $a=sql('SELECT * FROM admins WHERE id=1 FOR UPDATE')->fetch();
    if(!$a) fail('Akun belum disiapkan.',null,503);
    $now=(int)floor(microtime(true)*1000);
    $span=900000;
    $history=sql("SELECT identity_hash,ip,result,ts FROM login_attempts WHERE (identity_hash=? OR ip=?) AND ts>? AND result IN ('Gagal','Terkunci')",[$identity,$ip,$now-$span]);
    $nEmail=$nIp=$until=0;
    foreach($history as $row){
        if($row['result']==='Terkunci') $until=max($until,$row['ts']+$span);
        if($row['identity_hash']===$identity) $nEmail++;
        if($row['ip']===$ip) $nIp++;
    }
    $status='Diblokir';
    if(!$until){
        $correct=password_verify(substr($password,0,72),$a['hash']) && strlen($password)<=72 && !str_contains($password,"\0") && hash_equals($a['email'],$email);
        if($correct){
            $status='Berhasil';
            $token=issueSession((int)$a['token_version']);
        } elseif(max($nEmail,$nIp)>=4){
            $status='Terkunci'; $until=$now+$span;
        } else $status='Gagal';
    }
    sql('INSERT INTO login_attempts(identity_hash,ip,result,ts) VALUES(?,?,?,?)',[$identity,$ip,$status,$now]);
    sql('DELETE FROM login_attempts WHERE ts<? LIMIT 200',[$now-2592000000]);
    sql('DELETE FROM admin_sessions WHERE expires<=? LIMIT 200',[time()]);
    $db->commit();
    if($status==='Berhasil'){cookieSession($token,time()+28800);respond(['ok'=>true]);}
    if($status==='Gagal') fail('Email atau kata sandi salah.',null,401);
    $seconds=(int)ceil(($until-$now)/1000);
    header('Retry-After: '.$seconds);
    respond(['seconds'=>$seconds,'error'=>'Terlalu banyak percobaan. Coba lagi dalam '.ceil($seconds/60).' menit.'],429);
}

$http=$_SERVER['REQUEST_METHOD'];
$method=$http;
$data=[];
if($http!=='GET'){
    if(($_SERVER['HTTP_ORIGIN']??'')!==$origin) fail('Asal permintaan tidak sesuai.',null,403);
    // POST dengan penanda metode untuk dukungan multipart PHP 8.2 dan shared hosting.
    if($http==='POST') $method=$_SERVER['HTTP_X_SALAD_METHOD']??'POST';
    if(!in_array($method,['POST','PUT','PATCH','DELETE'],true)) fail('Metode tidak valid.',null,405);
    if(str_starts_with($_SERVER['CONTENT_TYPE']??'','application/json')){
        $raw=file_get_contents('php://input',false,null,0,16385);
        if(strlen($raw)>16384) fail('Isian terlalu besar.',null,413);
        $data=json_decode($raw,true,16);
        if(!is_array($data)) fail('Isian tidak valid.');
    } else $data=$_POST;
}
require __DIR__.'/promo.php';
$route=$method.' '.$uri;
if($route==='POST /api/auth/login') login();
if($route==='GET /api/products') respond(catalogWithPrices(false,promoToday()));
if($route==='GET /api/settings') respond(sql('SELECT wa,hours FROM settings WHERE id=1')->fetch());
$session=authorize();
if(str_starts_with($uri,'/api/admin/promotions')) managePromotions();
switch($route){
    case 'GET /api/auth/me': respond(['ok'=>true]);
    case 'POST /api/auth/logout':
        sql('DELETE FROM admin_sessions WHERE sid=?',[$session['sid']]);
        cookieSession('',1);
        respond(['ok'=>true]);
    case 'GET /api/admin/attempts':
        $before=filter_var($_GET['before']??'',FILTER_VALIDATE_INT)?:PHP_INT_MAX;
        respond(sql('SELECT id,ip,result,ts FROM login_attempts WHERE ts>? AND id<? ORDER BY id DESC LIMIT 30',[time()*1000-2592000000,$before])->fetchAll());
    case 'PUT /api/admin/settings':
        $wa=preg_replace('/^0/','62',preg_replace('/\D/','',value('wa')));
        $hours=value('hours');
        if(!preg_match('/^62[0-9]{8,13}$/D',$wa)) fail('Nomor WhatsApp tidak valid.','wa');
        if(trim($hours)===''||lengthOf($hours)>60) fail('Isi jam operasional hingga 60 karakter.','hours');
        sql('UPDATE settings SET wa=?,hours=? WHERE id=1',[$wa,$hours]);
        respond(compact('wa','hours'));
    case 'PUT /api/admin/password':
        $old=value('old');$new=value('password');
        $db->beginTransaction();
        $a=sql('SELECT hash,token_version FROM admins WHERE id=1 FOR UPDATE')->fetch();
        if($a['token_version']!==$session['token_version']) fail('Silakan masuk kembali.',null,401);
        if(strlen($old)>72||str_contains($old,"\0")||!password_verify($old,$a['hash'])) fail('Kata sandi lama salah.','old');
        if(!goodPassword($new)||$new===$old) fail('Gunakan sandi berbeda, minimal 10 karakter dan maksimal 72 byte.','password');
        if(value('confirm')!==$new) fail('Konfirmasi tidak cocok.','confirm');
        sql('UPDATE admins SET hash=?,token_version=token_version+1 WHERE id=1',[hashPassword($new)]);
        sql('DELETE FROM admin_sessions');
        $token=issueSession($a['token_version']+1);
        $db->commit();cookieSession($token,time()+28800);
        respond(['ok'=>true]);
    case 'GET /api/admin/products':
        respond(catalogWithPrices(true,promoToday()));
}
require __DIR__.'/products.php';

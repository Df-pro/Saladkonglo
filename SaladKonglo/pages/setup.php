<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') {http_response_code(404); exit;}
require dirname(__DIR__).'/inc.koneksi.php';
umask(0077);
chdir(__DIR__);
$mode=$argv[1]??'';
$cfg=dirname(__DIR__).'/config.php';
function stopInstall(string $text): never {
    fwrite(STDERR,$text."\n"); exit(1);
}
function answer(string $default=''): string {
    $s=fgets(STDIN);
    if($s===false) stopInstall('Isian belum lengkap. Gunakan bash pasang.sh.');
    $s=rtrim($s,"\r\n");
    return $s===''?$default:$s;
}
try {
    if(!in_array($mode,['pasang','reset'],true)) stopInstall('Gunakan bash pasang.sh');
    $conf=['database'=>answer('saladkon_website'),'user'=>answer('saladkon_admin'),'password'=>answer(),'host'=>answer('localhost'),'port'=>answer('3306')];
    $email=strtolower(trim(answer())); $pass=answer();
    if(!goodPassword($pass)) stopInstall('Sandi admin harus minimal 10 karakter dan maksimal 72 byte.');
    if($mode==='reset'){
        if(!is_file($cfg)) stopInstall('Belum terpasang.');
        $db=connectStore(require $cfg);
        sql('UPDATE admins SET hash=?,token_version=token_version+1 WHERE id=1',[hashPassword($pass)]);
        echo "Sandi diperbarui. Semua sesi lama berakhir.\n";exit;
    }
    if(file_exists($cfg)) stopInstall('Sudah dikonfigurasi.');
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254) stopInstall('Periksa email admin.');
    if(!preg_match('/^[a-zA-Z0-9_-]+$/D',$conf['database'])||!preg_match('/^[a-zA-Z0-9.:-]+$/D',$conf['host'])||
        !preg_match('/^[0-9]{1,5}$/D',$conf['port'])) stopInstall('Periksa host, port, atau nama database.');
    $conf+=['key'=>bin2hex(random_bytes(32)),'origin'=>'https://saladkonglo.my.id'];
    $db=connectStore($conf);
    foreach(explode(';',file_get_contents(dirname(__DIR__,2).'/DDL/saladkonglo.sql')) as $query) if(trim($query)!=='') $db->exec(trim($query));
    if(!is_dir(PHOTOS)&&!mkdir(PHOTOS,0700,true)) throw new Exception();
    $db->beginTransaction();
    foreach(['admins','settings','products'] as $table)
        if(sql("SELECT id FROM $table LIMIT 1 FOR UPDATE")->fetch()) throw new RuntimeException('Data lama ditemukan. Gunakan database kosong.');
    sql('INSERT INTO admins(id,email,hash) VALUES(1,?,?)',[$email,hashPassword($pass)]);
    sql('INSERT INTO settings VALUES(1,?,?)',['6281398245620','Senin–Jumat, 07.00–10.00 WIB']);
    $items=[['Egg Salad Roll',30000,'BEST SELLER','telur, '],['Chicken Salad Roll',35000,'HIGH PROTEIN','ayam, '],['Salad Roll',25000,'','']];
    foreach($items as $i=>[$name,$price,$tag,$extra]){
        $file=bin2hex(random_bytes(16)).'.jpg';
        if(!copy('seed/'.str_replace(' ','-',strtolower($name)).'.jpg',PHOTOS.$file)) throw new Exception();
        $created[]=PHOTOS.$file;
        sql('INSERT INTO products(name,price,tag,ingredients,allergen,photo,featured,visible,position) VALUES(?,?,?,?,?,?,1,1,?)',
            [$name,$price,$tag,'Kol ungu, lettuce, '.$extra.'baby wortel, timun, selada, crabstick, rice paper, minyak wijen, wijen sangrai',
            $i===0?'Telur, wijen, crabstick':'Wijen, crabstick',$file,$i+1]);
    }
    $fh=fopen($cfg,'x');
    if(!$fh) throw new Exception();
    $made=true;
    $content="<?php\nreturn ".var_export($conf,true).";\n";
    if(fwrite($fh,$content)!==strlen($content)) throw new Exception();
    fclose($fh);chmod($cfg,0600);
    $db->commit();
    echo "Database, foto, dan akun admin siap.\n";
} catch(Throwable $e){
    if(isset($db)&&$db->inTransaction()) $db->rollBack();
    foreach($created??[] as $path) @unlink($path);
    if(isset($made)) @unlink($cfg);
    if($e instanceof PDOException) stopInstall('Kesalahan MySQL '.($e->errorInfo[1]??$e->getCode()).'. Periksa nama database, user, sandi, host dan hak akses.');
    stopInstall(get_class($e)===RuntimeException?$e->getMessage():'Instalasi gagal. Periksa izin folder, file paket dan ruang penyimpanan.');
}

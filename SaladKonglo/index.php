<?php
declare(strict_types=1);
ini_set('display_errors','0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('Permissions-Policy: geolocation=(), microphone=()');
header('Cache-Control: no-store');
define('ROOT',__DIR__);
$uri=explode('?',$_SERVER['REQUEST_URI'],2)[0];
$isApi=str_starts_with($uri,'/api/');
set_exception_handler(function(Throwable $e) use ($isApi) {
    global $db;
    if(isset($db)&&$db->inTransaction()) $db->rollBack();
    error_log('Salad Konglo '.get_class($e).' '.$e->getCode().' '.basename($e->getFile()).' '.$e->getLine());
    http_response_code(500);
    if($isApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo '{"error":"Permintaan gagal. Coba lagi."}';
    } else echo 'Halaman belum dapat dimuat.';
});
require ROOT.'/inc.koneksi.php';
$conf=require ROOT.'/config.php';
$origin=$conf['origin'];
if($uri!=='/' && str_ends_with($uri,'/') && !$isApi) {
    header('Location: '.$origin.rtrim($uri,'/'),true,301);exit;
}
if($isApi){
    header('X-Robots-Tag: noindex');
    header('Content-Type: application/json; charset=utf-8');
    $db=connectStore($conf);
    require ROOT.'/pages/api.php';
    exit;
}
if(str_starts_with($uri,'/uploads/')){
    if(!preg_match('~^/uploads/products/([a-f0-9]{32}\.(jpg|png|webp))$~D',$uri,$m)||!is_file(PHOTOS.$m[1])) {
        http_response_code(404);exit;
    }
    header('Content-Type: image/'.($m[2]==='jpg'?'jpeg':$m[2]));
    header('Cache-Control: public, max-age=86400, immutable');
    readfile(PHOTOS.$m[1]);exit;
}
$pages=[
    '/'=>['Salad Konglo | Pesan Salad Roll Segar via WhatsApp','Pesan salad roll segar untuk sarapan atau makan siang di Salad Konglo. Pilih varian telur, ayam, atau salad roll klasik dan pesan via WhatsApp.'],
    '/menu'=>['Menu dan Harga Salad Roll | Salad Konglo','Lihat harga, komposisi, dan informasi alergen Egg Salad Roll, Chicken Salad Roll, serta pilihan Salad Konglo lainnya.'],
    '/tentang'=>['Tentang Salad Konglo | Dapur, Jam Buka dan FAQ','Kenali dapur Salad Konglo, proses pembuatan salad roll, jadwal pre-order dan cara memesan lewat WhatsApp.']
];
if($uri==='/index.php'||$uri==='/index.html'){header('Location: /',true,301);exit;}
$public=isset($pages[$uri]);
$admin=preg_match('~^/admin(?:/(?:login|pengaturan|promo|produk(?:/(?:baru|[1-9][0-9]*))?))?$~D',$uri);
if(!$public) header('X-Robots-Tag: noindex, nofollow');
if(!$public&&!$admin) http_response_code(404);
[$title,$description]=$pages[$uri]??[$admin?'Panel admin | Salad Konglo':'Tidak ditemukan | Salad Konglo','Salad Konglo'];
header('Content-Type: text/html; charset=utf-8');
echo strtr(file_get_contents(ROOT.'/pages/halaman.html'),[
    'PAGE_TITLE'=>$title,'PAGE_DESCRIPTION'=>$description,'PAGE_ROBOTS'=>$public?'index,follow':'noindex,nofollow',
    'PAGE_URL'=>$origin.($public?$uri:'/'),'SITE_ORIGIN'=>$origin
]);

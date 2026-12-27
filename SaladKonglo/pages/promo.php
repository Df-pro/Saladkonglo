<?php
declare(strict_types=1);

// All calendar decisions use Jakarta time, independent of the hosting time zone.
function promoToday(): string {
    return (new DateTimeImmutable('now',new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
}

function catalogWithPrices(bool $admin, string $today): array {
    // Choose exactly one promotion. Same percentage: product-specific first, then newest ID.
    $visibility=$admin?'':' WHERE p.visible=1 ';
    $rows=sql("SELECT p.*, d.id AS promo_id, d.title AS promo_title,
            d.percent_off, d.ends_on AS promo_end
        FROM products p
        LEFT JOIN promotions d ON d.id=(
            SELECT x.id FROM promotions x
            WHERE x.enabled=1 AND x.percent_off BETWEEN 1 AND 99
              AND x.starts_on<=? AND x.ends_on>=?
              AND (x.product_id IS NULL OR x.product_id=p.id)
            ORDER BY x.percent_off DESC, (x.product_id IS NOT NULL) DESC, x.id DESC LIMIT 1
        ) $visibility ORDER BY p.position,p.id",[$today,$today])->fetchAll();
    foreach ($rows as &$p) {
        $base=(int)$p['price'];
        $p['base_price']=$base;
        $p['sale_price']=intdiv($base*(100-(int)$p['percent_off'])+50,100);
        // Product editor always receives the original price.
        $p['price']=$admin?$base:$p['sale_price'];
    }
    return $rows;
}

function promoDate(string $key): string {
    $date=value($key);
    if(!preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D',$date,$parts)
       || !checkdate((int)$parts[2],(int)$parts[3],(int)$parts[1])) {
        fail('Pilih tanggal yang valid.',$key);
    }
    return $date;
}

function promoResponse(): never {
    global $db;
    $today=promoToday();
    $db->beginTransaction();
    $promotions=sql('SELECT id,title,product_id,percent_off,starts_on,ends_on,enabled,revision
        FROM promotions ORDER BY ends_on DESC, id DESC')->fetchAll();
    $products=catalogWithPrices(true,$today);
    $db->commit();
    respond(compact('today','promotions','products'));
}

function managePromotions(): never {
    global $db,$data,$uri,$method;
    if(!preg_match('~^/api/admin/promotions(?:/([1-9][0-9]{0,9}))?$~D',$uri,$match)) fail('Tidak ditemukan.',null,404);
    $id=(int)($match[1]??0);
    if(!$id && $method==='GET') promoResponse();
    if(!in_array($method,$id?['PUT','PATCH','DELETE']:['POST'],true)) fail('Metode tidak valid.',null,405);
    if($method!=='DELETE' && !in_array($data['enabled']??null,[0,1],true)) fail('Status tidak valid.','enabled');
    if($method==='PUT'||$method==='POST'){
        $title=trim(value('title'));
        if($title===''||lengthOf($title)>60) fail('Nama promo wajib diisi, maksimal 60 karakter.','title');
        $percent=$data['percent_off']??null;
        if(!is_int($percent)||$percent<1||$percent>99) fail('Diskon harus bilangan bulat 1–99%.','percent_off');
        $from=promoDate('starts_on');
        $until=promoDate('ends_on');
        if($until<$from) fail('Tanggal akhir tidak boleh sebelum tanggal mulai.','ends_on');
        if(!array_key_exists('product_id',$data)) fail('Pilih cakupan promo.','product_id');
        $product=$data['product_id'];
        if($product!==null && (!is_int($product)||$product<1)) fail('Produk tidak valid.','product_id');
        $values=[$title,$product,$percent,$from,$until,$data['enabled']];
    }
    $db->beginTransaction();
    if(isset($product)&&!sql('SELECT id FROM products WHERE id=? FOR UPDATE',[$product])->fetch())
        fail('Produk sudah tidak tersedia. Muat ulang halaman.','product_id');
    if($id){
        $current=sql('SELECT revision FROM promotions WHERE id=? FOR UPDATE',[$id])->fetch();
        if(!$current) fail('Promo tidak ditemukan. Muat ulang halaman.',null,404);
        if((int)$current['revision']!==($data['revision']??null))
            fail('Promo sudah berubah di perangkat lain. Muat ulang sebelum mengedit.',null,409);
    }
    switch($method){
        case 'POST':
            sql('INSERT INTO promotions(title,product_id,percent_off,starts_on,ends_on,enabled)
                VALUES(?,?,?,?,?,?)',$values);
            break;
        case 'PUT':
            sql('UPDATE promotions SET title=?,product_id=?,percent_off=?,starts_on=?,ends_on=?,enabled=?,revision=revision+1 WHERE id=?',[...$values,$id]);
            break;
        case 'PATCH':
            sql('UPDATE promotions SET enabled=?,revision=revision+1 WHERE id=?',[$data['enabled'],$id]);
            break;
        case 'DELETE':
            sql('DELETE FROM promotions WHERE id=?',[$id]);
            break;
    }
    $db->commit();
    promoResponse();
}

<?php
declare(strict_types=1);

function removePhoto(string $file): void {
    if(preg_match('/^[a-f0-9]{32}\.(webp|jpg|png)$/D',$file)&&is_file(PHOTOS.$file)){
        if(!unlink(PHOTOS.$file)) error_log('Salad Konglo: foto lama gagal dihapus.');
    }
}
function validatePhoto(): ?string {
    $file=$_FILES['photo']??null;
    if(!$file||$file['error']===UPLOAD_ERR_NO_FILE) return null;
    if(in_array($file['error'],[UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE],true)||$file['size']>2097152)
        fail('Ukuran foto maksimal 2 MB.','photo',413);
    if($file['error']!==UPLOAD_ERR_OK||!is_uploaded_file($file['tmp_name'])) fail('Foto gagal diunggah.','photo');
    $info=@getimagesize($file['tmp_name']);
    $ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$info[2]??0]??null;
    if(!$ext||$file['type']!==$info['mime']) fail('Format foto harus JPG, PNG, atau WebP.','photo');
    if(max($info[0],$info[1])>1200||min($info[0],$info[1])<1) fail('Sisi terpanjang foto maksimal 1200 piksel.','photo');
    return bin2hex(random_bytes(16)).'.'.$ext;
}
function saveProduct(int $id): never {
    global $db;
    if(!$_POST&&empty($_FILES)&&($_SERVER['CONTENT_LENGTH']??0)>2097152) fail('Foto terlalu besar.','photo',413);
    $name=trim(value('name'));$tag=trim(value('tag'));$ingredients=trim(value('ingredients'));
    $allergen=trim(value('allergen'));$price=value('price');$position=value('position');
    $visible=value('visible');$featured=value('featured');
    if($position==='') $position='0';
    if(lengthOf($name)<3||lengthOf($name)>60) fail('Nama harus 3–60 karakter.','name');
    if(!preg_match('/^[0-9]+$/D',$price)||(int)$price<1000||(int)$price>1000000) fail('Masukkan 1.000–1.000.000 tanpa titik.','price');
    if($ingredients===''||lengthOf($ingredients)>500) fail('Isi komposisi hingga 500 karakter.','ingredients');
    if(lengthOf($tag)>20) fail('Maksimal 20 karakter.','tag');
    if(lengthOf($allergen)>200) fail('Maksimal 200 karakter.','allergen');
    if(!preg_match('/^[0-9]+$/D',$position)||(int)$position>4294967295) fail('Urutan tidak valid.','position');
    foreach(['featured'=>$featured,'visible'=>$visible] as $k=>$flag)
        if(!in_array($flag,['0','1'],true)) fail('Pilih status.',$k);
    $new=validatePhoto();
    if(!$id&&!$new) fail('Foto produk wajib diunggah.','photo');
    $db->beginTransaction();
    sql('SELECT id FROM settings WHERE id=1 FOR UPDATE')->fetch();
    $old=$id?sql('SELECT photo FROM products WHERE id=? FOR UPDATE',[$id])->fetchColumn():null;
    if($id&&!$old) fail('Produk tidak ditemukan.',null,404);
    if($featured==='1' && count(sql('SELECT id FROM products WHERE featured=1 AND id<>? FOR UPDATE',[$id])->fetchAll())>=3)
        fail('Maksimal tiga. Lepas tanda produk lain terlebih dahulu.','featured');
    $values=[$name,(int)$price,$tag,$ingredients,$allergen,$new??$old,(int)$featured,(int)$visible,(int)$position];
    try {
        if($id) sql('UPDATE products SET name=?,price=?,tag=?,ingredients=?,allergen=?,photo=?,featured=?,visible=?,position=? WHERE id=?',[...$values,$id]);
        else sql('INSERT INTO products(name,price,tag,ingredients,allergen,photo,featured,visible,position) VALUES(?,?,?,?,?,?,?,?,?)',$values);
        if($new&&!move_uploaded_file($_FILES['photo']['tmp_name'],PHOTOS.$new)) fail('Gagal menyimpan foto. Periksa izin folder.','photo',500);
        $db->commit();
    } catch(Throwable $e){
        if($new) removePhoto($new);
        if($e instanceof PDOException&&($e->errorInfo[1]??0)===1062) fail('Nama sudah dipakai.','name');
        throw $e;
    }
    if($old&&$new) removePhoto($old);
    respond(['ok'=>true]);
}

if($route==='POST /api/admin/products') saveProduct(0);
if(preg_match('~^/api/admin/products/([1-9][0-9]{0,9})(/status)?$~D',$uri,$match)){
    $id=(int)$match[1];
    $status=isset($match[2]);
    if(!$status&&$method==='PUT') saveProduct($id);
    if(($status&&$method==='PATCH')||(!$status&&$method==='DELETE')){
        $db->beginTransaction();
        $old=sql('SELECT photo FROM products WHERE id=? FOR UPDATE',[$id])->fetchColumn();
        if(!$old) fail('Produk tidak ditemukan.',null,404);
        if($status){
            $v=$data['visible']??null;
            if(!in_array($v,[0,1],true)) fail('Status tidak valid.');
            sql('UPDATE products SET visible=? WHERE id=?',[$v,$id]);
        } else sql('DELETE FROM products WHERE id=?',[$id]);
        $db->commit();
        if(!$status) removePhoto($old);
        respond(['ok'=>true]);
    }
}
fail('Tidak ditemukan.',null,404);

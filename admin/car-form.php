<?php
require_once __DIR__.'/auth.php';
$id=(int)($_GET['id']??0); $editing=$id>0; $pageTitle=$editing?'Edit Mobil':'Tambah Mobil'; $active='cars';
$car=['name'=>'','category'=>'MPV','description'=>'','self_drive_price'=>'','with_driver_price'=>'','driver_only'=>0,'image_path'=>'','is_active'=>1,'sort_order'=>0];
if($editing){$s=$pdo->prepare('SELECT * FROM cars WHERE id=?');$s->execute([$id]);$found=$s->fetch();if(!$found){http_response_code(404);exit('Data mobil tidak ditemukan.');}$car=$found;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach(['name','category','description','self_drive_price','with_driver_price','sort_order'] as $k){$car[$k]=trim($_POST[$k]??'');}
 $car['driver_only']=isset($_POST['driver_only'])?1:0; $car['is_active']=isset($_POST['is_active'])?1:0;
 if($car['name']===''||$car['category']===''||$car['description']==='') $error='Nama, kategori, dan deskripsi wajib diisi.';
 elseif(!ctype_digit((string)$car['self_drive_price'])||!ctype_digit((string)$car['with_driver_price'])) $error='Harga harus berupa angka tanpa titik atau koma.';
 $image=$car['image_path'];
 if(!$error && !empty($_FILES['car_image']['name'])){
  $file=$_FILES['car_image']; $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION)); $allowed=['jpg','jpeg','png','webp'];
  if($file['error']!==UPLOAD_ERR_OK || !in_array($ext,$allowed,true) || $file['size']>4*1024*1024 || !getimagesize($file['tmp_name'])) $error='Foto harus JPG, PNG, atau WEBP dan maksimal 4 MB.';
  else { $dir=__DIR__.'/../uploads/mobil'; if(!is_dir($dir))mkdir($dir,0755,true); $filename='car_'.bin2hex(random_bytes(8)).'.'.$ext; if(move_uploaded_file($file['tmp_name'],$dir.'/'.$filename)){$image='uploads/mobil/'.$filename;}else $error='Gagal mengunggah foto.'; }
 }
 if(!$editing && !$image && !$error) $error='Foto mobil wajib diunggah.';
 if(!$error){$values=[$car['name'],$car['category'],$car['description'],(int)$car['self_drive_price'],(int)$car['with_driver_price'],$car['driver_only'],$image,$car['is_active'],(int)$car['sort_order']]; if($editing){$values[]=$id;$pdo->prepare('UPDATE cars SET name=?,category=?,description=?,self_drive_price=?,with_driver_price=?,driver_only=?,image_path=?,is_active=?,sort_order=? WHERE id=?')->execute($values);}else{$pdo->prepare('INSERT INTO cars (name,category,description,self_drive_price,with_driver_price,driver_only,image_path,is_active,sort_order) VALUES (?,?,?,?,?,?,?,?,?)')->execute($values);} header('Location: cars.php?saved=1');exit;}
}
require __DIR__.'/header.php'; ?>
<div class="page-heading"><div><p class="eyebrow">INVENTORY</p><h1><?= e($pageTitle) ?></h1><p class="muted">Lengkapi informasi mobil di bawah ini.</p></div><a class="btn secondary" href="cars.php">← Kembali</a></div>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form class="panel form-panel" method="post" enctype="multipart/form-data"><div class="form-grid"><label>Nama Mobil<input name="name" value="<?= e($car['name']) ?>" required maxlength="120" placeholder="Contoh: Toyota Avanza"></label><label>Kategori<input name="category" value="<?= e($car['category']) ?>" required placeholder="MPV / SUV / Luxury"></label><label class="wide">Deskripsi singkat<input name="description" value="<?= e($car['description']) ?>" required maxlength="180" placeholder="Pilihan nyaman untuk keluarga"></label><label>Harga Lepas Kunci (Rp)<input type="number" min="0" name="self_drive_price" value="<?= e($car['self_drive_price']) ?>" required></label><label>Harga Dengan Sopir (Rp)<input type="number" min="0" name="with_driver_price" value="<?= e($car['with_driver_price']) ?>" required></label><label>Urutan Tampilan<input type="number" name="sort_order" value="<?= e($car['sort_order']) ?>"></label><label class="upload-label">Foto Mobil <small>JPG, PNG, WEBP · Maks. 4 MB <?= $editing?'(kosongkan jika tidak diganti)':'' ?></small><input type="file" name="car_image" accept="image/jpeg,image/png,image/webp" <?= $editing?'':'required' ?>></label></div><div class="checks"><label><input type="checkbox" name="driver_only" <?= $car['driver_only']?'checked':'' ?>> Hanya tersedia dengan sopir</label><label><input type="checkbox" name="is_active" <?= $car['is_active']?'checked':'' ?>> Tampilkan di website</label></div><?php if($editing): ?><div class="current-image"><img src="../<?= e($car['image_path']) ?>" alt="Foto saat ini"><span>Foto saat ini</span></div><?php endif; ?><div class="form-actions"><button class="btn primary">Simpan Mobil</button><a class="btn secondary" href="cars.php">Batal</a></div></form>
<?php require __DIR__.'/footer.php'; ?>
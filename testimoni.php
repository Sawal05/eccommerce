<?php
include("connection/connect.php");
session_start();
error_reporting(0);

// Simpan Testimoni
if(isset($_POST['submit']))
{
    $nama   = mysqli_real_escape_string($db,$_POST['nama']);
    $email  = mysqli_real_escape_string($db,$_POST['email']);
    $menu   = mysqli_real_escape_string($db,$_POST['menu']);
    $rating = $_POST['rating'];
    $kesan  = mysqli_real_escape_string($db,$_POST['kesan']);
    $pesan  = mysqli_real_escape_string($db,$_POST['pesan']);

    $query = mysqli_query($db,"INSERT INTO testimoni(nama,email,menu,rating,kesan,pesan)
    VALUES('$nama','$email','$menu','$rating','$kesan','$pesan')");

    if($query){
        $msg = "<div class='alert alert-success'>Terima kasih, testimoni berhasil dikirim.</div>";
    }else{
        $msg = "<div class='alert alert-danger'>Testimoni gagal dikirim.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Testimoni Pelanggan</title>

<link rel="stylesheet" href="css/bootstrap.min.css">

<link rel="stylesheet" href="css/font-awesome.min.css">

<style>

body{
    background:#fff5f8;
}

.card{
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.testimoni{
    background:#fff;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    border-left:5px solid hotpink;
}

</style>

</head>

<body>

<?php include("includes/navbar.php");?>

<div class="container" style="margin-top:40px;">

<div class="row">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-danger text-white">

<h3>Kesan & Pesan Pelanggan</h3>

</div>

<div class="card-body">

<?php if(isset($msg)) echo $msg; ?>

<form method="POST">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="form-group">
<label>Menu Favorit</label>

<select name="menu" class="form-control">

<?php

$q=mysqli_query($db,"SELECT title FROM dishes");

while($r=mysqli_fetch_array($q))
{

echo "<option>".$r['title']."</option>";

}

?>

</select>

</div>

<div class="form-group">
<label>Rating</label>

<select name="rating" class="form-control">

<option value="5">⭐⭐⭐⭐⭐ Sangat Puas</option>
<option value="4">⭐⭐⭐⭐ Puas</option>
<option value="3">⭐⭐⭐ Cukup</option>
<option value="2">⭐⭐ Kurang</option>
<option value="1">⭐ Buruk</option>

</select>

</div>

<div class="form-group">
<label>Kesan</label>
<textarea name="kesan" class="form-control" rows="3" required></textarea>
</div>

<div class="form-group">
<label>Pesan / Saran</label>
<textarea name="pesan" class="form-control" rows="3"></textarea>
</div>

<button type="submit" name="submit" class="btn btn-danger btn-block">

<i class="fa fa-paper-plane"></i>

Kirim Testimoni

</button>

</form>

</div>

</div>

</div>

<div class="col-md-6">

<h3 class="text-danger">

<i class="fa fa-comments"></i>

Testimoni Pelanggan

</h3>

<?php

$data=mysqli_query($db,"SELECT * FROM testimoni ORDER BY id DESC");

while($row=mysqli_fetch_array($data))
{

?>

<div class="testimoni">

<h4><?php echo $row['nama']; ?></h4>

<p>

<?php

for($i=1;$i<=$row['rating'];$i++)

echo "⭐";

?>

</p>

<p><b>Menu :</b> <?php echo $row['menu']; ?></p>

<p><b>Kesan :</b><br><?php echo $row['kesan']; ?></p>

<p><b>Pesan :</b><br><?php echo $row['pesan']; ?></p>

<small class="text-muted">

<?php echo $row['tanggal']; ?>

</small>

</div>

<?php

}

?>

</div>

</div>

</div>

<script src="js/jquery.min.js"></script>

<script src="js/bootstrap.min.js"></script>

</body>

</html>
<?php
include("connection/connect.php");
error_reporting(0);
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Menu Kedai Pink Ain</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/font-awesome.min.css">

<style>

body{
    background:#fff5f8;
    font-family: 'Poppins',sans-serif;
}

.banner{
    background:linear-gradient(rgba(255,105,180,.7),rgba(255,105,180,.7)),
    url('images/img/bg.jpeg');
    background-size:cover;
    background-position:center;
    padding:100px 0;
    color:white;
    text-align:center;
}

.banner h1{
    font-size:45px;
    font-weight:bold;
}

.banner p{
    font-size:20px;
}

.section-title{
    text-align:center;
    margin:60px 0 40px;
}

.section-title h2{
    color:#ff1493;
    font-weight:bold;
}

.menu-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
    transition:.4s;
    margin-bottom:35px;
}

.menu-card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 40px rgba(0,0,0,.18);
}

.menu-card img{
    display:block;
    width:100%;
    height:230px;
    object-fit:contain;
    object-position:center center;
    background:#fff;
    padding:12px;
    border-bottom:1px solid #eee;
    transition:.4s;
}

.menu-card:hover img{
    transform:scale(1.08);
}

.menu-body{
    padding:20px;
}

.menu-body h4{
    color:#ff1493;
    font-weight:bold;
}

.menu-body p{
    color:#666;
    min-height:50px;
}

.price{
    font-size:25px;
    color:#28a745;
    font-weight:bold;
}

.btn-order{

    width:100%;
    border:none;
    padding:12px;
    border-radius:30px;
    background:#ff1493;
    color:white;
    font-size:17px;
    transition:.4s;

}

.btn-order:hover{

    background:#e60073;
    color:white;

}

.badge-menu{

    background:#ff69b4;
    color:white;
    padding:5px 15px;
    border-radius:20px;
    font-size:14px;

}

</style>

</head>

<body>

<?php include("includes/navbar.php");?>

<div class="banner">

<h1>🍽 Menu Kedai Pink Ain</h1>

<p>Nikmati Menu Favorit dengan Harga Terjangkau</p>

</div>

<div class="container">

<div class="section-title">

<h2>Menu Pilihan</h2>

<p>Makanan & Minuman Terbaik Kedai Pink Ain</p>

</div>

<div class="row">

<?php

$query=mysqli_query($db,"SELECT * FROM dishes ORDER BY d_id ASC");

while($row=mysqli_fetch_array($query))
{

?>

<div class="col-lg-4 col-md-6">

<div class="menu-card">

<img src="admin/Res_img/dishes/<?php echo $row['img'];?>">

<div class="menu-body">

<span class="badge-menu">

<?php
if($row['price']>=50000){

echo "Paket";

}else if($row['price']<=10000){

echo "Minuman";

}else{

echo "Makanan";

}
?>

</span>

<h4 style="margin-top:15px">

<?php echo $row['title'];?>

</h4>

<p>

<?php echo $row['slogan'];?>

</p>

<div class="price">

Rp <?php echo number_format($row['price'],0,',','.');?>

</div>

<br>

<a href="dishes.php?id=<?php echo $row['d_id']; ?>">
    <button class="btn-order">
        <i class="fa fa-shopping-cart"></i>
        Pesan Sekarang
    </button>
</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

<?php include("includes/footer.php");?>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>


</body>

</html>
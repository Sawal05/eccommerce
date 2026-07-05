<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
error_reporting(0);
session_start();

include_once 'product-action.php';

?>


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="#">
    <title>Menu</title>
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/footer.css" rel="stylesheet">
</head>

<body>


    <!--header starts-->
    <?php include("includes/navbar.php") ?>
    <!-- header end -->

    <div class="page-wrapper">
        <!-- top Links -->
        <div class="top-links">
            <div class="container">
                <ul class="row links">
<li class="col-xs-12 col-sm-4 link-item active">
    <span>🍽</span>
    <a href="menu.php">Daftar Menu</a>
</li>

<li class="col-xs-12 col-sm-4 link-item">
    <span>🛒</span>
    <a href="#">Keranjang Belanja</a>
</li>

<li class="col-xs-12 col-sm-4 link-item">
    <span>💳</span>
    <a href="checkout.php">Pembayaran</a>
</li>
                   
                </ul>
            </div>
        </div>
        <!-- end:Top links -->
        <!-- start: Inner page hero -->
       
        <div class="profile">
<div class="container">

<div class="row">

<div class="col-md-3 text-center">

<img src="images/logo.png"
class="img-circle"
width="180">

</div>

<div class="col-md-9 text-white">

<h2>Kedai Pink Ain Palopo</h2>

<p>
Jl. Wecudai dekat Stadion Lagaligo
</p>

<ul class="nav nav-inline">

<li class="nav-item">

<i class="fa fa-clock-o"></i>

08.00 - 22.00 WIB

</li>

<li class="nav-item">

<i class="fa fa-phone"></i>

082291954166

</li>

<li class="nav-item">

<i class="fa fa-star text-warning"></i>

4.9 / 5

</li>

</ul>

</div>

</div>

</div>
</div>
        </section>
        <!-- end:Inner page hero -->
        <div class="breadcrumb">
            <div class="container">

            </div>
        </div>
        <div class="container m-t-30">
            <div class="row">
                <div class="col-xs-12 col-sm-4 col-md-4 col-lg-3">
                    <div class="widget widget-cart">
                        <div class="widget-heading">
                            <h3 class="widget-title text-dark">
                                Keranjang Belanja
                            </h3>
                            <div class="clearfix"></div>
                        </div>
                        <div class="order-row bg-white">
                            <div class="widget-body">

                                <?php

                                $item_total = 0;

                                foreach ($_SESSION["cart_item"] as $item) {
                                ?>

                                    <div class="title-row">
                                        <?php echo $item["title"]; ?><a href="dishes.php?res_id=<?php echo $_GET['res_id']; ?>&action=remove&id=<?php echo $item["d_id"]; ?>">
                                            <i class="fa fa-trash pull-right"></i></a>
                                    </div>

                                    <div class="form-group row no-gutter">
                                        <div class="col-xs-8">
                                            <input type="text" class="form-control b-r-0" value=<?php echo "Rp." . $item["price"]; ?> readonly id="exampleSelect1">

                                        </div>
                                        <div class="col-xs-4">
                                            <input class="form-control" type="text" readonly value='<?php echo $item["quantity"]; ?>' id="example-number-input">
                                        </div>

                                    </div>

                                <?php
                                    $item_total += ($item["price"] * $item["quantity"]);
                                }
                                ?>
                            </div>
                        </div>

                        <!-- end:Order row -->

                        <div class="widget-body">
                            <div class="price-wrap text-xs-center">
                                <p>Total Belanja</p>
                                <h3 class="value"><strong><?php echo "Rp." . $item_total; ?></strong></h3>
                                <p>Gratis Ongkir Area Kota Palopo</p>
                                <a href="checkout.php?res_id=<?php echo $_GET['res_id']; ?>&action=check" class="btn theme-btn btn-lg">Lanjut Pembayaran</a>
                            </div>
                        </div>




                    </div>
                </div>

                <div class="col-xs-12 col-sm-8 col-md-8 col-lg-6">

                <div class="alert alert-info text-center">

<h4>

🍗 Makanan

&nbsp;&nbsp;

🥤 Minuman

</h4>

</div>

                   <!-- Menu Kedai Pink Ain -->
<div class="menu-widget" id="menu">
    <div class="widget-heading">
        <h3 class="widget-title text-dark">
            🍽️ Daftar Menu Kedai Pink Ain Palopo
            <center><p style="font-size:16px;color:#666">Silakan pilih makanan atau minuman favorit Anda.
</p>

</center>
            <a class="btn btn-link pull-right" data-toggle="collapse" href="#popular2" aria-expanded="true">
                <i class="fa fa-angle-right pull-right"></i>
                <i class="fa fa-angle-down pull-right"></i>
            </a>
        </h3>

        <p style="margin-left:15px; color:#777;">
            Nikmati berbagai pilihan makanan dan minuman favorit Kedai Pink Ain Palopo.
        </p>

        <div class="clearfix"></div>
    </div>

    <div class="collapse in" id="popular2">

    <?php
$id = intval($_GET['id']);

$stmt = $db->prepare("SELECT * FROM dishes WHERE d_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$products = $stmt->get_result();

while($product = $products->fetch_assoc()){
?>

<div class="card mb-4 shadow-sm" style="border-radius:15px;padding:15px;">

<div class="row align-items-center">

<div class="col-md-3 text-center">

<img src="admin/Res_img/dishes/<?php echo $product['img'];?>"
class="img-fluid rounded"
style="width:180px;height:180px;object-fit:contain;background:#fff;padding:8px;">

</div>

<div class="col-md-5">

<h4 style="font-weight:bold;">
<?php echo $product['title'];?>
</h4>

<p style="color:#666;">
<?php echo $product['slogan'];?>
</p>

<span class="badge badge-danger">
Menu Favorit
</span>

</div>

<div class="col-md-4 text-center">

<h3 style="color:#ff4081;font-weight:bold;">
Rp <?php echo number_format($product['price'],0,',','.');?>
</h3>

<form method="post"
action="dishes.php?res_id=<?php echo $_GET['res_id'];?>&action=add&id=<?php echo $product['d_id'];?>">

<input
type="number"
name="quantity"
value="1"
min="1"
class="form-control text-center mb-3"
style="width:90px;margin:auto;">

<button
type="submit"
class="btn btn-success btn-block">

<i class="fa fa-shopping-cart"></i>

Tambahkan

</button>

</form>

</div>

</div>

</div>

<?php } ?>

</div>

                </div>
            </div>
            <!-- end:row -->
        </div>
        <div class="container">

<hr>

<center>

<h3>

Terima Kasih Telah Berkunjung

</h3>

<p>

Seluruh menu dibuat menggunakan bahan pilihan dengan cita rasa khas Kedai Pink Ain Palopo.

</p>

<img src="images/logo.png" width="90">

</center>

</div>


        <!-- FOOTER SECTION ----------------------- -->
        <?php include("includes/footer.php"); ?>
        <!-- FOOTER SECTION END----------------- -->
    </div>
    <!-- end:page wrapper -->
    </div>
    <!--/end:Site wrapper -->
    <!-- Bootstrap core JavaScript
    ================================================== -->
    <script src="js/jquery.min.js"></script>
    <script src="js/tether.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/animsition.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/headroom.js"></script>
    <script src="js/foodpicky.min.js"></script>
</body>

</html>
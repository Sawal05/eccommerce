<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
include_once 'product-action.php';
error_reporting(0);
session_start();
if (empty($_SESSION["user_id"])) {
    header('location:login.php');
} else {

    foreach ($_SESSION["cart_item"] as $item) {

        $item_total += ($item["price"] * $item["quantity"]);

    if ($_POST['submit']) {

    // Mengambil data dari form
    $nama     = $_POST['nama'];
    $telepon  = $_POST['telepon'];
    $alamat   = $_POST['alamat'];
    $catatan  = $_POST['catatan'];
    $metode   = $_POST['mod'];
    $payment_proof="";

if(!empty($_FILES['payment_proof']['name']))
{
    $payment_proof=time()."_".$_FILES['payment_proof']['name'];

    move_uploaded_file(
        $_FILES['payment_proof']['tmp_name'],
        "payment/".$payment_proof
    );
}

    $SQL = "INSERT INTO users_orders
(u_id,title,quantity,price,nama,telepon,alamat,catatan,payment_method,payment_proof)
VALUES
(
'" . $_SESSION["user_id"] . "',
'" . $item["title"] . "',
'" . $item["quantity"] . "',
'" . $item["price"] . "',
'$nama',
'$telepon',
'$alamat',
'$catatan',
'$metode',
'$payment_proof'
)";

    mysqli_query($db, $SQL);

    $success = "🎉 Terima kasih! Pesanan Anda berhasil diterima oleh Kedai Pink Ain.";
}       
    }
?>


    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <link rel="icon" href="#">
        <title>Check Out Page</title>
        <!-- Bootstrap core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/font-awesome.min.css" rel="stylesheet">
        <link href="css/animsition.min.css" rel="stylesheet">
        <link href="css/animate.css" rel="stylesheet">
        <!-- Custom styles for this template -->
        <link href="css/style.css" rel="stylesheet">
        <link href="footer.css" rel="stylesheet">

    </head>

    <body>
        <!--header starts-->
        <?php include("includes/navbar.php"); ?>
        <!-- header end -->

        <div class="site-wrapper">
            

            <div class="page-wrapper">
                <div class="top-links">
        <ul class="row links">

            <li class="col-md-4 col-sm-4 col-xs-12 link-item">
                <span>1</span>
                <a href="menu.php">Pilih Menu</a>
            </li>

            <li class="col-md-4 col-sm-4 col-xs-12 link-item">
                <span>2</span>
                <a href="#">Konfirmasi Pesanan</a>
            </li>

            <li class="col-md-4 col-sm-4 col-xs-12 link-item active">
                <span>3</span>
                <a href="checkout.php">Checkout</a>
            </li>

        </ul>
    </div>
</div>

<div class="container mt-4">

<?php
if(isset($success))
{
?>
<div class="alert alert-success text-center" style="font-size:18px;border-radius:10px;">
    <i class="fa fa-check-circle"></i>
    <?php echo $success; ?>
</div>
<?php
}
?>


</div>

<div class="container m-t-30">
<form action="" method="post" enctype="multipart/form-data">
<div class="widget clearfix">
<div class="widget-body">
<div class="row">

<div class="col-sm-12">
<div class="cart-totals margin-b-20">
<div class="cart-totals-title">
<div class="card mb-4">
<div class="card-header bg-danger text-white">
<h4>📍 Alamat Pengiriman</h4>
</div>

<div class="card-body">
<div class="form-group">
<label>Nama Pengirim</label>
<input type="text"
name="nama"
class="form-control"
required>
</div>

<div class="form-group">
<label>No. HP</label>
<input type="text"
name="telepon"
class="form-control"
required>
</div>

<div class="form-group">
<label>Alamat Lengkap</label>
<textarea
name="alamat"
class="form-control"
rows="3"
required></textarea>
</div>

<div class="form-group">
<label>Catatan Pesanan</label>
<textarea
name="catatan"
class="form-control"
rows="2"
placeholder="Contoh: Sambal dipisah"></textarea>
</div>
</div>                                
                                                    <h4>Ringkasan Pesanan</h4>
                                                </div>
                                                <div class="cart-totals-fields">

                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <td>Total Menu</td>
                                                                <td> <?php echo "Rp." . $item_total; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Biaya Pengiriman</td>
                                                                <td>Gratis (Area Kota Palopo)</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-color"><strong>Total Pembayaran</strong></td>
                                                                <td class="text-color"><strong> <?php echo "Rp." . $item_total; ?></strong></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!--cart summary-->
                                        

<div class="payment-option">

<h4>Metode Pembayaran</h4>

<label>

<input type="radio"
name="mod"
value="COD"
checked>

COD

</label>

<br><br>

<label>

<input type="radio"
name="mod"
value="Transfer">

Transfer Bank

</label>
<div id="bankBox" style="display:none; margin-top:20px;">

<div class="text-center">

<img src="images/bri.png" width="120">

<h4 class="mt-3">Transfer Bank BRI</h4>

<p><b>No. Rekening</b></p>

<h3 style="color:#0d6efd;">1234567890</h3>

<p>a.n Kedai Pink Ain</p>

<hr>

<p class="text-danger">
Upload bukti transfer setelah melakukan pembayaran.
</p>
<input
type="file"
name="payment_proof"
class="form-control"
accept="image/*">
</div>

</div>
<

<br>

<label>

<input type="radio"
name="mod"
value="QRIS">

QRIS

</label>

<div id="qrisBox">
<div id="uploadBox" style="display:none;margin-top:20px;">

<label>Upload Bukti Pembayaran</label>

<input
type="file"
name="payment_proof"
class="form-control"
accept="image/*">

</div>
<hr>

<img src="images/qris.png"
width="250">

</div>

</div>
                                                </ul>
                                                <p class="text-xs-center"> <input type="submit" onclick="return confirm('Are you sure?');" name="submit" class="btn btn-outline-success btn-block" value="Pesan Sekarang"> </p>
                                            </div>
                                            
                                </form>
                            </div>
                        </div>

                </div>
            </div>
            </form>
        </div>
        <div class="alert alert-success text-center">

        <style>

#qrisBox,
#bankBox{
display:none;
margin-top:15px;
}

</style>


        <!-- Featured restaurants ends -->




        </div>
        <!-- end:page wrapper -->
        </div>
        
        <!-- FOOTER SECTION ----------------------- -->
        <?php include("includes/footer.php"); ?>
        <!-- FOOTER SECTION END----------------- -->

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
       <script>

$('input[name=mod]').change(function(){

var metode=$(this).val();

$('#bankBox').hide();
$('#qrisBox').hide();
$('#uploadBox').hide();

if(metode=="Transfer"){
    $('#bankBox').show();
    $('#uploadBox').show();
}

if(metode=="QRIS"){
    $('#qrisBox').show();
    $('#uploadBox').show();
}

});

</script>
    </body>

</html>

<?php
}
?>
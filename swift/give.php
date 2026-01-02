<?php 
include_once('inc/head.php'); 

/*Handle Payments
if(isset($_GET['payref']) && $_GET['payref']!=''){
	$payref = $_GET['payref']; // from init

    //Verify Payment (include a file or use function here)
    include_once('inc/payments/verify.php');

    // Customer feedback
    $payResponse = verifyPayment($payref);
}*/
?>

    <body>
        <?php include_once('inc/nav.php'); ?>
        
        <?php  
            include_once('inc/sections/breadcrumb.php'); 
            include_once('inc/sections/give.php');  
        ?>

        <?php include_once('inc/footer.php'); ?>
    </body>
    
<?php include_once('inc/foot.php'); ?>

<script src="https://js.paystack.co/v1/inline.js"></script>
<!--script src="https://ravesandboxapi.flutterwave.com/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script-->
<!--script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script-->
<script src="https://checkout.flutterwave.com/v3.js"></script>
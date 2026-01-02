<?php include_once('inc/head.php'); ?>
	
		<section class="error-section padding">
            <div class="container">
              <div class="error-content text-center">
                    <h1>THANKS!</h1>
                    <h2>Your Donation have been received.</h2>
                    <h4>Your Transaction Reference is <?= $_GET['payref']; ?>.</h4>
              </div>
            </div>
        </section>
		
<?php include_once('inc/foot.php'); ?>
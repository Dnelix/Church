<?php include_once('inc/head.php'); ?>
	
		<section class="error-section padding">
            <div class="container">
              <div class="error-content text-center">
                    <h1>AWWW!</h1>
                    <h2>Something went wrong and your payment was not successful. Please retry.</h2>
                    <h2>Your Transaction Reference is <?= $_GET['payref']; ?>.</h2>
              </div>
            </div>
        </section>
		
<?php include_once('inc/foot.php'); ?>
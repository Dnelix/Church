<?php include_once('inc/head.php'); ?>

    <body>
        <?php include_once('inc/nav.php'); ?>
        
        <?php 
            include_once('inc/sections/breadcrumb.php');

            if(isset($_GET['sid'])){
                include_once('inc/sections/message_details.php');
            }else {
                include_once('inc/sections/messages.php');
            }
            
            include_once('inc/sections/testimonies-intro.php');
        ?>

        <?php include_once('inc/footer.php'); ?>
    </body>
    
<?php include_once('inc/foot.php'); ?>

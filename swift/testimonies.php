<?php include_once('inc/head.php'); ?>

    <body>
        <?php include_once('inc/nav.php'); ?>
        
        <?php 
            include_once('inc/sections/breadcrumb.php');

            if(isset($_GET['tid'])){
                include_once('inc/sections/testimony_details.php');
            }else {
                include_once('inc/sections/testimonies.php');
            }

            include_once('inc/sections/noticeboard.php'); 
        ?>

        <?php include_once('inc/footer.php'); ?>
    </body>
    
<?php include_once('inc/foot.php'); ?>

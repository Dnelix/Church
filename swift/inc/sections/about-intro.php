<section class="about-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-4 xs-padding">
                <div class="profile-wrap">
                    <?php 
                        if(empty($pastor)){
                            echo '<h3> Create a profile for the Head Pastor to populate this section';
                        } else {
                    ?>

                    <img class="profile" src="<?= $resources.$pastor->photo; ?>" alt="Pastor">
                    <h3><?= $pastor->name; ?> <span><?= $pastor->role; ?>.</span></h3>
                    <p><?= $pastor->about; ?>.</p>
                    <img src="assets/img/sign.png" alt="sign">

                    <?php } ?>
                </div>
            </div>
            <div class="col-md-8 xs-padding">
                <div class="about-wrap row">
                    <div class=" xs-padding">
                        <!--img src="<?//= $resources.$church->logo; ?>" alt="about-thumb" style="max-width:200px"-->
                        <h3>About Us</h3>
                        <p><?= limit_text($church->about, 50); ?></p>
                        <a href="about" class="default-btn">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
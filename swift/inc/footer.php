<?php
$sermons = retrieveAndCacheResponse($appURL.'controllers/sermons.php?cid='.$cid);
$sermons = !empty($sermons) ? $sermons->data : null;
?>
        
        <!--div class="sponsor-section bd-bottom">
            <div class="container">
                <ul id="sponsor-carousel" class="sponsor-items owl-carousel">
                    <li class="sponsor-item">
                        <img src="img/sponsor-1.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-2.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-3.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-4.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-5.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-6.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-7.png" alt="sponsor-image">
                    </li>
                    <li class="sponsor-item">
                        <img src="img/sponsor-8.png" alt="sponsor-image">
                    </li>
                </ul>
            </div>
        </div><!-- ./Sponsor Section -->
        
        <section class="widget-section padding">
            <div class="container">
                <div class="widget-wrap row">
                    <div class="col-md-4 xs-padding">
                        <div class="widget-content">
                            <!--img src="img/logo-light.png" alt="logo"-->
							<h3><?= $church->name; ?></h3>
                            <p><?= limit_text($church->about, 15); ?></p>
                            <ul class="social-icon">
                                <li><a href="<?= $church->facebook; ?>"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?= $church->twitter; ?>"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="<?= $church->youtube; ?>"><i class="fa fa-youtube"></i></a></li>
                                <li><a href="<?= $church->instagram; ?>"><i class="fa fa-instagram"></i></a></li>
                                <!--li><a href="<?//= $church->linkedin; ?>"><i class="fa fa-linkedin"></i></a></li-->
                            </ul>
							<a href="give" class="default-btn"><i class="fa fa-hand-o-right"></i> &nbsp; Give Today!</a>
                        </div>
                    </div>
                    <div class="col-md-4 xs-padding">
                        <div class="widget-content">
                            <h3>Recent Messages</h3>
                            <ul class="widget-link">
                                <?php
                                if(empty($sermons)){
                                    echo '<li>No sermons posted yet</li>';
                                }

                                else foreach ($sermons as $s): ?>
                                <li>
                                    <a href="sermons?sid=<?= $s->id;?>">
                                        <b>[<?= $s->type;?>]</b> <?= $s->title;?> <span> - <?= readableDateTime($s->date, 'dateonly'); ?></span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 xs-padding">
                        <div class="widget-content">
                            <h3>Contact Information</h3>
                            <ul class="address">
                                <li><i class="ti-email"></i> <?= $church->email; ?></li>
                                <li><i class="ti-mobile"></i> <?= $church->phone; ?></li>
                                <li><i class="ti-world"></i> <?= $church->weburl; ?></li>
                                <li><i class="ti-location-pin"></i> <?= $church->address.', '.$church->city; ?></li>
                            </ul>
							
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- ./Widget Section -->
        
        <footer class="footer-section">
			<div class="container">
                <div class="row">
                    <div class="col-md-6 sm-padding">
                        <div class="copyright">&copy; <?= date('Y'); ?> Powered by <a href="<?=$c_website;?>">CHURCH.APP</a></div>
                    </div>
                    <div class="col-md-6 sm-padding">
                        <ul class="footer-social">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms</a></li>
                            <li><a href="<?=$appURL;?>">Admin</a></li>
                        </ul>
                    </div>
                </div>
			</div>
		</footer><!-- /Footer Section -->
        
		<a data-scroll href="#header" id="scroll-to-top" class="pri_bg"><i class="arrow_up"></i></a>
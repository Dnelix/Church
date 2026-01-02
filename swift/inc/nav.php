    <header id="header" class="header-section">
        <div class="top-header pri_bg">
            <div class="container">
                <div class="top-content-wrap row">
                    <div class="col-sm-8">
                        <ul class="left-info">
                            <li><a href="#"><i class="ti-email"></i><?= $church->email; ?></a></li>
                            <li><a href="#"><i class="ti-mobile"></i><?= $church->phone; ?></a></li>
                        </ul>
                    </div>
                    <div class="col-sm-4 d-none d-md-block">
                        <ul class="right-info">
                            <li><a href="<?= $church->facebook; ?>"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="<?= $church->twitter; ?>"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="<?= $church->youtube; ?>"><i class="fa fa-youtube"></i></a></li>
                            <li><a href="<?= $church->instagram; ?>"><i class="fa fa-instagram"></i></a></li>
                            <!--li><a href="<?//= $church->linkedin; ?>"><i class="fa fa-linkedin"></i></a></li-->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-header">
            <div class="container">
                <div class="bottom-content-wrap row">
                    <div class="col-sm-4">
                        <div class="site-branding">
                            <a href="./">
                                <img src="<?= $resources.$church->logo; ?>" alt="Brand" style="max-height:100px">
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-8 text-right">
                        <ul id="mainmenu" class="nav navbar-nav nav-menu">
                            <li class="active"> <a href="./">Home</a>
                                <!--ul>
                                    <li><a href="index.html">Home Default</a></li>
                                    <li><a href="index-2.html">Home Modern</a></li>
                                </ul-->
                            </li>
                            <li><a href="about">About Us</a>
                                <ul>
                                    <li><a href="gallery">Our Gallery</a></li>
                                </ul>
                            </li>
                            <li><a href="testimonies">Testimonies</a></li>
                            <li><a href="sermons">Sermons</a> 
                                <ul>
                                    <li><a href="sermons?type=video">Videos</a></li>
                                    <li><a href="sermons?type=audio">Audio</a></li>
                                    <li><a href="sermons?type=text">Texts</a></li>
                                </ul>
                            </li>
                            <li> <a href="contact">Contact Us</a></li>
                        </ul>
                        <a href="give" class="pri_bg default-btn"><i class="fa fa-hand-o-right"></i> &nbsp; Give Today!</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="header-height"></div>
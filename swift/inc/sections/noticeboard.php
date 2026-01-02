<?php
$announcements = retrieveAndCacheResponse($appURL.'controllers/announcements.php?cid='.$cid);
$announcements = !empty($announcements) ? $announcements->data : null;

?>

<section class="news-section bd-bottom shape circle padding" style="background: linear-gradient(45deg, <?= $sec_color;?>, <?= $pri_color;?>);">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Notice Board</h2>
            <span class="heading-border"></span>
        </div>
        <div id="news-carousel" class="news-carousel owl-carousel">
            
            <?php if (empty($announcements)){ ?>

            <div class="news-item">
                <div class="testi-footer">
                    <i class="fa fa-pencil-square-o fa-3x pri_color"></i>
                    <strong> Stay informed! Annoucements and notifications will be featured here.</strong>
                </div>
            </div>

            <?php } else foreach ($announcements as $ann): ?>

            <div class="news-item">
                <div class="testi-footer">
                    <i class="fa fa-pencil-square-o fa-3x pri_color"></i>
                    <h4><?= $ann->title; ?> <span><?= readableDateTime($ann->date); ?></span></h4>
                </div>
                <p><?= $ann->content; ?></p>
            </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>
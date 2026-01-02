<?php
$testimonies = retrieveAndCacheResponse($appURL.'controllers/testimonies.php?cid='.$cid.'&type=approved');
$testimonies = !empty($testimonies) ? $testimonies->data : null;
?>

<section class="events-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Featured Testimonies</h2>
            <span class="heading-border"></span>
            <p>And they overcame him by the blood of the lamb and by the words of their testimonies...<br> Hear our members testify of God's greatness</p>
        </div>
        <div class="row">
            <?php if (empty($testimonies)){ ?>

                <div class="testimonial-item"><strong>
                    Testimonies will be featured here once they are submitted and approved
                </strong></div>

            <?php } else { foreach ($testimonies as $t): ?>
                <div class="col-md-4">
                    <?php include('inc/components/testimony.php'); ?>
                </div>
            <?php endforeach; } ?>
        </div>
    </div>
</section>
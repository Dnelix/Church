<?php
$testimonies = retrieveAndCacheResponse($appURL.'controllers/testimonies.php?cid='.$cid.'&type=approved&limit=1');
$testimonies = !empty($testimonies) ? $testimonies->data : null;
?>
    
    <section class="testimonial-section bd-bottom padding">
        <div class="container">
            <div class="section-heading text-center mb-40">
                <h2>Testimonies</h2>
                <span class="heading-border"></span>
                <p>And they overcame him by the blood of the lamb and by the words of their testimonies...<br> Hear our members testify of God's greatness</p>
                <span>
                    <a href="#"> Send in your testimony </a> | 
                    <a href="testimonies" class="sec_color"> See all testimonies </a>
                </span>
            </div>

            <div id="testimonial-carousel" class="testimonial-carousel owl-carousel">
                <?php if (empty($testimonies)){ ?>
                    <div class="testimonial-item"><strong>
                        Testimonies will be featured here once they are submitted and approved
                    </strong></div>

                <?php } else foreach ($testimonies as $t) {
                        include('inc/components/testimony.php'); 
                    }
                ?>
            </div>
        </div>
    </section>
<?php
$ministers = retrieveAndCacheResponse($appURL.'controllers/members.php?cid='.$cid.'&role=minister');
$ministers = !empty($ministers) ? $ministers->data : null;
?>

<section class="events-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Our Ministers</h2>
            <span class="heading-border"></span>
            <p>Let the elders that rule well be counted worthy of double honour, especially they who labour in the word and doctrine... 1 tim 5:17</p>
        </div>
        <div class="team-wrap row">
            
            <?php if (empty($ministers)){ ?>

                <div class="testimonial-item"><strong>
                    Profiles of ministers in the church will be displayed in this section.
                </strong></div>

            <?php } 
                else foreach ($ministers as $m){
                    include('inc/components/minister.php');
                }
            ?>

        </div>
    </div>
</section>
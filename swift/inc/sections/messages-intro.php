<?php
$sermons = retrieveAndCacheResponse($appURL.'controllers/sermons.php?cid='.$cid);
$sermons = !empty($sermons) ? $sermons->data : null;
?>

    <style>
        .event-details{padding-left:4em;}
    </style>

        <section class="events-section bg-grey bd-bottom padding" style="background-image: url(<?= $uploadRetPath.'_bg/'.$church->webbg.'.png'; ?>);">
           <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2 class="text-white">Recent Messages</h2>
                    <span class="heading-border"></span>
                    <p class="text-white">Get inspired with our collection of free video, audio and text-based messages.<br> <a href="sermons">See all Messages Here</a>.</p>
                </div>
                
                <div id="event-carousel" class="events-wrap owlCarousel">

                    <?php if (empty($sermons)){ ?>

                        <div class="testimonial-item"><strong>
                            Uploaded sermons and messages will be featured here when they are available. Please check back.
                        </strong></div>

                    <?php 
                        } else { 
                            foreach ($sermons as $s): 
                                include('inc/components/message.php'); 
                            endforeach; 
                        } 
                    ?>
					
                </div>
           </div>
        </section>
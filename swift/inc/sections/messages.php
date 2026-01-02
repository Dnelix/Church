<?php
if(isset($_GET['type']) && !empty($_GET['type'])){
    $type = strtolower($_GET['type']);
    $sermons = retrieveAndCacheResponse($appURL.'controllers/sermons.php?cid='.$cid.'&type='.$type);
} else {
    $sermons = retrieveAndCacheResponse($appURL.'controllers/sermons.php?cid='.$cid);
}
$sermons = !empty($sermons) ? $sermons->data : null;
?>

<section class="events-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Recent Messages</h2>
            <span class="heading-border"></span>
            <p>Get inspired with our collection of free video, audio and text-based messages.</p>
        </div>
        <div class="row">
            <?php if (empty($sermons)){ ?>

                <div class="testimonial-item"><strong>
                    Uploaded sermons and messages will be featured here when they are available. Please check back.
                </strong></div>

            <?php 
                } else { 
                    foreach ($sermons as $s){
                        echo '<div class="col-md-4">';
                        include('inc/components/message.php');
                        echo '</div>';
                    }
                } 
            ?>

        </div>
    </div>
</section>
<?php
$tid = $_GET['tid'];
if(empty($tid)){
    echo '<script>history.back();</script>';
}

$testimony = retrieveAndCacheResponse($appURL.'controllers/testimonies.php?cid='.$cid.'&tid='.$tid);
$testimony = !empty($testimony) ? $testimony->data : null;
?>
        <section class="events-section bg-grey bd-bottom padding">
           <div class="container">
                <div class="event-details">
                    <div class="event-info">
                        <a href="javascript:history.back()" class="btn btn-outline"><i class="fa fa-arrow-left"></i> Go Back</a>

                        <div class="section-heading text-center mb-40 mt-40">
                            <h2 class=""><?= $testimony->postedby; ?></h2>
                            <span class="heading-border"></span>
                            <p class="text-gray"><?= $testimony->date; ?></p>
                        </div>
                    </div>
                    <div style="padding:20px">
                        <p> <?= $testimony->content; ?></p>
                    </div>
                </div>
            </div>
        </section>
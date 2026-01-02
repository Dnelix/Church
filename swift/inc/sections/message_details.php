<?php
$sid = $_GET['sid'];
if(empty($sid)){
    echo '<script>history.back();</script>';
}

$message = retrieveAndCacheResponse($appURL.'controllers/sermons.php?cid='.$cid.'&sid='.$sid);
$message = !empty($message) ? $message->data : null;
?>
        <section class="events-section bg-grey bd-bottom padding">
           <div class="container">
                <div class="event-details">
                    <div class="event-info">
                        <a href="javascript:history.back()" class="btn btn-outline"><i class="fa fa-arrow-left"></i> Go Back</a>

                        <div class="section-heading text-center mb-40 mt-40">
                            <h2 class=""><?= $message->title; ?></h2>
                            <span class="heading-border"></span>
                            <p class="text-gray"><?= $message->note; ?></p>
                            <iframe src="<?= $message->fileurl; ?>" frameborder="0" height="600" width="80%"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
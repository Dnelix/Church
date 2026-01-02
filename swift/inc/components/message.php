<?php
$sermonicon;
switch($s->type){
    case 'video':
        $sermonicon = 'fa fa-video-camera fa-3x';
        break;
    case 'audio':
        $sermonicon = 'fa fa-microphone fa-3x';
        break;
    case 'text':
        $sermonicon = 'fa fa-file-zip-o fa-3x';
        break;
    default:
        $sermonicon = 'fa fa-file fa-3x';
        break;
}
?>
        <div class="message">
            <div class="event-details">
                <p><i class="<?= $sermonicon; ?> pri_color"></i></p>
                <h3><?= $s->title; ?></h3>
                <div class="event-info">
                    <div><?= $s->note; ?></div>
                    <p><i class="ti-calendar"></i><?= readableDateTime($s->date, 'dateonly'); ?></p>
                    <p><a href="sermons?sid=<?= $s->id; ?>" class="sec_color">Click to View</a></p>
                </div>
            </div>
        </div>
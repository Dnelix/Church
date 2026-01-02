    <div class="testimonial-item">
        <p>
            <?= limit_text($t->content, 50); ?> <a href="testimonies?tid=<?= $t->id;?>">more</a>
        </p>
        <div class="testi-footer">
            <i class="fa fa-user fa-3x pri_color"></i>
            <h4><?= ucwords($t->postedby); ?> <span><?= readableDateTime($t->date); ?></span></h4>
        </div>
    </div>
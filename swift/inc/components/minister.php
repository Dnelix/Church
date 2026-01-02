<div class="col-md-3 xs-padding">
    <div class="team-details">
        <img src="<?= $resources.$church->logo; ?>" alt="team">
        <div class="hover">
            <h3><?= $m->name; ?> <span>Birthday: <?= $m->birthday.'/'. $months_of_the_year[($m->birthmonth - 1)]; ?></span></h3>
        </div>
    </div>
    <div>
        <h3><?= $m->name; ?></h3>
        <h6>Birthday: <?= $months_of_the_year[($m->birthmonth - 1)].' '.$m->birthday; ?></h6>
    </div>
</div>
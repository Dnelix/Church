<div class="pager-header" style="background-image: url(<?= $uploadRetPath.'_bg/'.$church->webbg.'.png'; ?>);">
    <div class="container">
        <div class="page-content">
            <h2><?= strtoupper($page); ?> </h2>
            <p><?= $church->motto; ?></p>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item active"><?= $page; ?> </li>
            </ol>
        </div>
    </div>
</div>
<style>
    .gallery-item{
        background-color: #fafafa;
        text-align: center;
        padding: 0px;
        border: 2px dashed #ddd;
    }
    .gallery-item img{
        max-width:100%
    }
    .gallery-item p{
        padding:20px;
    }
</style>

<section class="events-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Image gallery</h2>
            <span class="heading-border"></span>
            <p>Our stories in photos.</p>
        </div>
        <div class="row">
            <div class="col-md-3">
                <?php include('inc/components/gallery-item2.php'); ?>
            </div>
            <div class="col-md-3">
                <?php include('inc/components/gallery-item2.php'); ?>
            </div>
            <div class="col-md-3">
                <?php include('inc/components/gallery-item2.php'); ?>
            </div>
            <div class="col-md-3">
                <?php include('inc/components/gallery-item2.php'); ?>
            </div>
        </div>
    </div>
</section>
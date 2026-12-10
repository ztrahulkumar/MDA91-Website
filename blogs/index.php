<!-- Header start -->
<?php require_once __DIR__. '/../common/header-1.php'; ?>
<!-- Header end -->
    <!-- banner -->
    <section>
        <div class="top-banner">
            <img src="<?php echo $site_url;?>static/images/common/bannerpackages.webp" width="100%" height="100%" alt="banner"
                style="position: absolute;top: 0;left: 0; right: 0;object-fit:cover;">
            <div class="row justify-content-center align-items-center py-5">
                <div class="col-10">
                    <div class="row py-5">
                        <div class="col-lg-6 banner-text px-md-0">
                            <h1>Blogs</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner end -->
<!-- content -->
<div class="container py-4 my-1">
    <?php if(isset($_GET['slug'])){ ?>
        <div class="card border-0">
            <?php if($BlogData['image']!=''){ ?>
                <picture> <img class="card-img-top" src="<?php echo $site_url;?>images/blog/<?php echo $BlogData['image']; ?>" alt="Card image cap"></picture>
            <?php }else{ ?>
                <picture><img src="<?php echo $site_url;?>static/images/blog/blogposter1.png" class="card-img-top" alt="blogposter"></picture>
            <?php } ?>
            <div class="card-body">
                <h1 class="card-title"><?php echo $BlogData['title']?></h1>
                <small class="text-muted"><?php echo date('M d, Y H:i A',strtotime($BlogData['created']));?></small>
                <?php echo $BlogData['content']?>
            </div>
        </div>
    <?php }else{ ?>
    
    <div class="row g-3">
        <?php 
             $Qry = mysqli_query($conn,"select * from blog where status='0' and publish=1 order by id desc");
             $blogCount = mysqli_num_rows($Qry);
             $j=1;
             if($blogCount){
                while($data= mysqli_fetch_array($Qry)){
        ?>
        <div class="col-md-4">
            <a href="<?php echo $site_url;?>blogs/<?php echo $data['slug'];?>">
                <div class="card border-0 shadow-sm hover-shadow  h-100">
                    <?php if($data['image']!=''){ ?>
                        <picture> <img class="card-img-top blog-top" src="<?php echo $site_url;?>images/blog/<?php echo $data['image']; ?>" alt="Card image cap">
                    </picture>
                    <?php }else{ ?>
                        <picture> <img class="card-img-top blog-top" src="<?php echo $site_url;?>images/blog/6dd123a6b3bc8c5444de0d243a1cc02b.png" alt="Card image cap">
                    </picture>
                    <?php } ?>
                    <div class="card-body d-flex flex-column align-items-start">
                        <h5 class="card-title"><?php echo $data['title']; ?></h5>
                        <p class="card-text"><?php echo substr($data['content'],0,175).' . . .'; ?></p>
                        <footer class="blockquote-footer mt-auto"><cite title="Source Title"><?php echo date('M d, Y H:i A',strtotime($data['created'])); ?></cite></footer>
                        <button type="button" class="btn btn-outline-primary">Read more</button>
                    </div>
                </div>
            </a>
        </div>
        <?php $j++; }} ?>
    </div>
    <?php } ?>
</div>
<!-- clients -->
<?php  include_once __DIR__. '/../common/clients.php'; ?>
<!-- clients end -->
<!-- form start -->
<?php  include_once __DIR__. '/../common/form.php'; ?>
<!-- form end -->
<!-- reviews start -->
<?php  include_once __DIR__. '/../common/testimonials.php'; ?>
<!-- reviews end -->
<?php
$cta_title = "Empower Your Workforce with Corporate Training";
$cta_btn   = "Contact Us";
$cta_link = $site_url . "contact";
$cta_bg = $site_url . "static/images/new-images/footer-bg.webp";
include_once __DIR__. '/../common/footer-1.php'; ?>
<!-- Scripts start -->
<?php  include_once __DIR__. '/../common/scripts.php'; ?>
<!-- Scripts end -->


</body>

</html>
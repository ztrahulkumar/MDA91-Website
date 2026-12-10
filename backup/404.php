<!-- Header start -->
<?php require_once __DIR__. '/common/header.php'; ?>
<!-- Header end -->
<style>
body{
    background-color:#262626;
}

</style>
 <!-- 404 start -->
    <div class="container p-5 mt-5 text-center">
        <h1 class="display-1 text-white mt-5">404</h1>
        <h2 class="mb-4 text-white">Page Not Found</h2>
        <p class="mb-4 text-white">We’re sorry, the page you have looked for does not exist in our website!
            Maybe go to our home page or try to use a search?</p>
        <a class="btn btn-primary rounded-pill text-white py-3 px-5" href="<?php echo $site_url;?>">Go Back To Home</a>
    </div>
    <!-- 404 end -->


<!-- Footer start -->
<?php  include_once __DIR__. '/common/footer.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->
</body>

</html>
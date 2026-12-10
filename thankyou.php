<!-- Header start -->
<?php require_once __DIR__. '/common/header-1.php';
include_once __DIR__. '/submitform.php'; 
	if(!empty($_SESSION['message3'])){
?>
<!-- Header end -->

<style>
/* .navbar {
    backdrop-filter: saturate(180%) blur(20px);
    background-color: rgba(0, 0, 0, 0.363);
} */


.site-header {
    margin: 0 auto;
    max-width: 820px;
    color: var(--primary);
}

.site-header__titlee {
    margin: 0;
    font-family: Montserrat, sans-serif;
    font-size: 2.1rem;
    font-weight: 700;
    line-height: 1.1;
    text-transform: uppercase;
    -webkit-hyphens: auto;
    -moz-hyphens: auto;
    -ms-hyphens: auto;
    hyphens: auto;
}

.main-content {
    margin: 0 auto;
    max-width: 820px;
}

.main-content__checkmark {
    font-size: 4.0625rem;
    line-height: 1;
    color: #24b663;
}

.main-content__body {
    margin: 20px 0;
    font-size: 1rem;
    line-height: 1.4;
}

@media only screen and (min-width: 40em) {

    .site-header__titlee {
        font-size: 4.25rem;
    }

    .main-content__checkmark {
        font-size: 9.75rem;
    }

    .main-content__body {
        font-size: 1rem;
    }

}
</style>
<!-- banner -->
<section class="text-center">
    <div>
        <svg id="wave" style="transform:rotate(180deg); transition: 0.3s" viewBox="0 0 1440 270" version="1.1"
            xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sw-gradient-0" x1="0" x2="0" y1="1" y2="0">
                    <stop stop-color="#905ffb" offset="0%"></stop>
                    <stop stop-color="#5176ca" offset="100%"></stop>
                </linearGradient>
            </defs>
            <path style="transform:translate(0, 0px); opacity:1" fill="url(#sw-gradient-0)"
                d="M0,54L80,76.5C160,99,320,144,480,135C640,126,800,63,960,40.5C1120,18,1280,36,1440,76.5C1600,117,1760,180,1920,175.5C2080,171,2240,99,2400,99C2560,99,2720,171,2880,193.5C3040,216,3200,189,3360,148.5C3520,108,3680,54,3840,58.5C4000,63,4160,126,4320,162C4480,198,4640,207,4800,193.5C4960,180,5120,144,5280,135C5440,126,5600,144,5760,157.5C5920,171,6080,180,6240,175.5C6400,171,6560,153,6720,130.5C6880,108,7040,81,7200,67.5C7360,54,7520,54,7680,58.5C7840,63,8000,72,8160,81C8320,90,8480,99,8640,112.5C8800,126,8960,144,9120,157.5C9280,171,9440,180,9600,171C9760,162,9920,135,10080,103.5C10240,72,10400,36,10560,22.5C10720,9,10880,18,11040,31.5C11200,45,11360,63,11440,72L11520,81L11520,270L11440,270C11360,270,11200,270,11040,270C10880,270,10720,270,10560,270C10400,270,10240,270,10080,270C9920,270,9760,270,9600,270C9440,270,9280,270,9120,270C8960,270,8800,270,8640,270C8480,270,8320,270,8160,270C8000,270,7840,270,7680,270C7520,270,7360,270,7200,270C7040,270,6880,270,6720,270C6560,270,6400,270,6240,270C6080,270,5920,270,5760,270C5600,270,5440,270,5280,270C5120,270,4960,270,4800,270C4640,270,4480,270,4320,270C4160,270,4000,270,3840,270C3680,270,3520,270,3360,270C3200,270,3040,270,2880,270C2720,270,2560,270,2400,270C2240,270,2080,270,1920,270C1760,270,1600,270,1440,270C1280,270,1120,270,960,270C800,270,640,270,480,270C320,270,160,270,80,270L0,270Z">
            </path>
        </svg>

    </div>

    <header class="site-header">
        <h1 class="site-header__titlee">THANK YOU!</h1>
    </header>
    <svg class="" fill="#4CAF50" width="150px" height="150px" viewBox="0 0 24 24" version="1.2" baseProfile="tiny"
        xmlns="http://www.w3.org/2000/svg">
        <path
            d="M16.972 6.251c-.967-.538-2.185-.188-2.72.777l-3.713 6.682-2.125-2.125c-.781-.781-2.047-.781-2.828 0-.781.781-.781 2.047 0 2.828l4 4c.378.379.888.587 1.414.587l.277-.02c.621-.087 1.166-.46 1.471-1.009l5-9c.537-.966.189-2.183-.776-2.72z" />
    </svg>
    <div class="main-content">
        <p class="main-content__body mb-5">Thanks a bunch for filling that out. It means a lot to us, just like you do!
            We really appreciate you giving us a moment of your time today. Thanks for being you.</p>
    </div>

</section>
<h1>Thank you!</h1>
<!-- banner end -->



<script>
      window.setTimeout( function(){
                 window.location = "<?php echo $site_url;?>";
             }, 8000 );
</script>
<!-- Footer start -->
<?php  include_once __DIR__. '/common/footer.php'; ?>
<!-- Footer end -->
<!-- Scripts start -->
<?php  include_once __DIR__. '/common/scripts.php'; ?>
<!-- Scripts end -->

</body>

</html>
<?php

exit();
// $_SESSION['message']='';
//     $_SESSION['message2']='';
//     $_SESSION['message3']='';
}
else{ 
	echo '<script>window.history.back();</script>';
	// echo '<META HTTP-EQUIV="refresh" content="0;URL='.$site_url.'">';
	exit();
} ?>
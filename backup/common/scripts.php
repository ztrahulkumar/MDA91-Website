   <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
   <!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
       integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
   </script> -->
   <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
       integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"
       async></script>

   <!-- Slick slider js -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"
       integrity="sha512-XtmMtDEcNz2j7ekrtHvOVR4iwwaD6o/FUJe6+Zq+HgcCsk3kj4uSQQR8weQ2QVj1o0Pk6PwYLohm206ZzNfubg=="
       crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>
   <script defer="true">
//scroll to top function main
function scrollToTop() {
    document.body.scrollTop = document.documentElement.scrollTop = 0;
    document.getElementById("scroll-up").style.transform = "translateX(-120%)";
}

$(document).ready(function() {
    //    dropdown togglers
    $(".dropdown-item").click(function() {
        $(this).closest(".dropdown-menu").css("pointer-events", "none");
    });
    $(".dropdown").hover(function() {
        $(this).children(".dropdown-menu").css("pointer-events", "auto");
    });

    
    // setTimeout(function(){ 
    //     $('.msg').fadeOut();
    // }, 2000);

    $('.msg').delay(2000).fadeOut();

    $(document).on("input", ".phone", function() {
        this.value = this.value.replace(/[^\d\.\-]/g, '').replace(/[^\w\s]/gi, '');
    });

    $(document).on("input", ".input", function() {
        this.value = $(this).val().replace(/[^\w\s\][.,'/-]/gi, '');
      });

      $(document).on("input", ".email", function() {
        this.value = $(this).val().replace(/[^\w\s\][.@]/gi, '');
      });

    $(".dropdown, .btn-group").hover(function() {
        var dropdownMenu = $(this).children(".dropdown-menu");
        if (dropdownMenu.is(":visible")) {
            if ($(window).width() > 768) {
                $('body > *:not(nav)').addClass("blur");
            }
        } else {
            $('body > *:not(nav)').removeClass("blur");
        }
    });

    $(window).scroll(function() {
        if ($(window).width() > 768) {
            if (scrollY > 1) {
                $("nav").addClass("fix-nav");
            } else {
                $("nav").removeClass("fix-nav");
            }
        }
    });

    $(".steps-slider").find(".d-none").removeClass("d-none")
    $('.steps-slider').slick({
        dots: false,
        arrows: false,
        infinite: true,
        speed: 300,
        autoplay: true,
        autoplaySpeed: 1000,
        slidesToShow: 3,
        slidesToScroll: 1,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: true
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
        ]
    });

    $(".testimonial-slider").find(".d-none").removeClass("d-none");
    $('.testimonial-slider').slick({
        dots: false,
        arrows: true,
        infinite: true,
        speed: 300,
        autoplay: false,
        autoplaySpeed: 1000,
        slidesToShow: 2,
        slidesToScroll: 1,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    infinite: true
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
        ]
    });
});

// $(document).ready(function() {
//     $(window).on('load', function() {
//     $('#create_lead').modal('show');

//     $('.link_is').click(function() {
//         var vall = $(this).val();
//         if (vall == 'no') {
//             $('.msg').hide();
//             $('#link_phonee').attr('readonly', true);
//             $('#link_phonee').val('');
//             $('#link_phonee').removeAttr('required', true);
//         } else {
//             $('#link_phonee').attr('required', true);
//             $('#link_phonee').removeAttr('readonly', true);
//         }
//     });
// });
// });
   </script>

<!-- <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init({
        duration: 2000,
        once: true
    });
  </script> -->

   <!--Start of Tawk.to Script-->
   <!-- <script type="text/javascript">
var Tawk_API = Tawk_API || {},
    Tawk_LoadStart = new Date();
(function() {
    var s1 = document.createElement("script"),
        s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/619ddf236885f60a50bd46d8/1fl8av9as';
    s1.src = 'https://embed.tawk.to/5aefeb175f7cdf4f0533e948/default';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
   </script> -->
   <!--End of Tawk.to Script-->

   <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5aefeb175f7cdf4f0533e948/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
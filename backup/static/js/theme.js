/*jshint esversion: 6 */
function reportConversion(){
    gtag('event', 'conversion', {'send_to': 'AW-663616853/cJrhCNOTt8cBENX6t7wC'}); 
    window.lintrk('track', { conversion_id: 5105116 }); 
    fbq('track', 'Lead');
}
$(document).ready(function () {

    // scroll to a specific section

    function scrollToSection(id) {
                   if ($(window).width() > 768){
          $(window).scrollTop($('#'+id).offset().top-80);
        // console.log("Scrolled to "+"#"+id);
    }else{
        $(window).scrollTop($('#'+id).offset().top-($(".navbar").height()-250));
        // console.log("Scrolled to "+"#"+id);
    }
    }

    //        nav links click event handler
    $(".dropdown-item").click(function (e) {
        e.preventDefault();
//        document.cookie = "scroll-to=" + $(this).text() + ";path=" + $(this).attr("href");
       if (document.location.href.replace(".php", "") == $(this).attr("href").replace(".php", "")) {
            scrollToSection($(this).text().split(" ").join(""));
        } else {
            window.location = $(this).attr("href");
        }
//        console.log($(this).attr("href"));
//        console.log($(this).text());
    })

    //    dropdown togglers
    $(".dropdown-item").click(function () {
        $(this).closest(".dropdown-menu").css("pointer-events", "none");
    })
    $(".dropdown").hover(function () {
        $(this).children(".dropdown-menu").css("pointer-events", "auto");
    })

    $(".dropdown, .btn-group").hover(function () {
        var dropdownMenu = $(this).children(".dropdown-menu");
        if (dropdownMenu.is(":visible")) {
            if ($(window).width() > 768) {
                $('body > *:not(nav)').addClass("blur");
            }
        } else {
            $('body > *:not(nav)').removeClass("blur");
        }
    });

    //    slider scroll automatically

    function scrl() {
        $('.slider-automatic-con').animate({
            scrollLeft: '+=533'
        }, 15000, "swing", () => {
            $('.slider-automatic-con').animate({
                scrollLeft: '-=533'
            }, 15000, "swing");
            scrl();
        });
    };
    if ($(window).width() > 768) {
        scrl();
    }

    //Cache reference to window and animation items
    var $animation_elements = $('.comesFromLeft,.comesFromRight,.appear');
    var $window = $(window);

    function check_if_in_view() {
        var window_height = $window.height();
        var window_top_position = $window.scrollTop();
        var window_bottom_position = (window_top_position + window_height);

        $.each($animation_elements, function () {
            var $element = $(this);
            var element_height = $element.outerHeight();
            var element_top_position = $element.offset().top;
            var element_bottom_position = (element_top_position + element_height);

            //check to see if this current container is within viewport
            if ((element_bottom_position >= window_top_position) &&
                (element_top_position <= window_bottom_position - 100)) { //-100 here is bias
                $element.addClass('in-view');
            } else {
                //                $element.removeClass('in-view');
            }
        });
    }

    $(window).scroll(function () {
        if (scrollY > 500) {
            document.getElementById("scroll-up").style.transform = "translateX(0)";
        } else {
            document.getElementById("scroll-up").style.transform = "translateX(-120%)";
        }
        if ($(window).width() > 768) {
            if (scrollY > 1) {
                $("nav").addClass("fix-nav");
            } else {
                $("nav").removeClass("fix-nav");
            }
        }

    });

    $window.on('scroll resize', check_if_in_view);
    $window.trigger('scroll');

    $(".contact-form input").on("focus", function (e) {
        $(this).prev().css({
            "transform": "translateY(0)"
        });
    });

    $(".contact-form input").on("input", function (e) {
        if ($(this)[0].checkValidity()) {
            $(this).css({
                "borderColor": "green"
            });
        } else {
            $(this).css({
                "borderColor": "red"
            });
        }
    });

    $(".contact-form input").on("focusout", function (e) {
        if ($(this)[0].checkValidity()) {
            $(this).css({
                "borderColor": "green"
            });
            if ($(this).val() == "") {
                $(this).prev().css("transform", "translateY(100%)");
            }
        } else {
            $(this).css({
                "borderColor": "red"
            });
            if ($(this).val() == "") {
                $(this).prev().css("transform", "translateY(100%)");
            }
        }
    });

    $("#short-form").on("submit", function (e) {
        e.preventDefault();
        $("#phoneNumber-email")[0].disabled = true;
        $("#phoneNumber-email").html('<div class="spinner-border"></div>');
        var success = false;
        $.ajax({
            type: "POST",
            url: "/sendEmail/",
            data: $("#short-form").serialize()+"&url="+window.location.href,
            success: function (data) {
                if (JSON.parse(data)['success'] == 1){
                    $("#sf-success-msg").html('<p class="text-success m-auto">Thanks for Choosing Us</p>');
                    // alert(data);
                    success = true; 
                    reportConversion();
                }else{
                    $("#sf-success-msg").html('<p class="text-danger m-auto">Something Went Wrong Please try again Later!</p>');
                    // alert(data);
                    success = false;
                }
                
            },
            error: function (data) {
                $("#sf-success-msg").html('<p class="text-danger m-auto">Something Went Wrong Please try again Later!</p>');
            },
            complete: function () {
                if (success) {
                    $("#phoneNumber-email").html('Done');
                } else {
                    $("#phoneNumber-email").addClass("text-danger").html('Oops!');
                }
            },
        });
    });

    $("#form").on("submit", function (e) {
        e.preventDefault();
        $("#submit")[0].disabled = true;
        $("#submit").html('<div class="spinner-border"></div>');
        var success = false;
        $.ajax({
            type: "POST",
            url: "/sendEmail/",
            data: $("#form").serialize()+"&url="+window.location.href,
            success: function (data) {
                if (JSON.parse(data)['success'] == 1){
                    $("#success-msg").html('<p class="text-success m-auto">Thanks for Choosing Us</p>');
                    // alert(data);
                    success = true;  
                    reportConversion();
                }else{
                    $("#success-msg").html('<p class="text-danger m-auto">Something Went Wrong Please try again Later!</p>');
                    // alert(data);
                    success = false;
                }
                
            },
            error: function (data) {
                $("#success-msg").html('<p class="text-danger m-auto">Something Went Wrong Please try again Later!</p>');
            },
            complete: function () {
                if (success) {
                    $("#submit").html('Done');
                } else {
                    $("#submit").addClass("text-danger").html('Oops!');
                }
            },
        });
    });

    $(".form-open-trigger").click(function (e) {
        $("#contact-form-container").css({
            "transform": "translateX(0)",
            "opacity": "1"
        });
        $('body > *:not(#contact-form-container)').addClass("blur");
    });

    $(".form-close-trigger").click(function (e) {
        $("#contact-form-container").css({
            "transform": "translateX(110%)",
            "opacity": "0"
        });
        $('body > *:not(#contact-form-container)').removeClass("blur");
    });

});

//scroll to top function main
function scrollToTop() {
    document.body.scrollTop = document.documentElement.scrollTop = 0;
    document.getElementById("scroll-up").style.transform = "translateX(-120%)";
}

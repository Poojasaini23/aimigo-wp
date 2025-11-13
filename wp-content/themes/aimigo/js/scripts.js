jQuery(document).ready(function () {
    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        });
    }

    if (jQuery("header").length) {
        var scrollTrigger = 100, // px
            activeTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("header").addClass("active");
                } else {
                    jQuery("header").removeClass("active");
                }
            };
        activeTop();
        jQuery(window).on("scroll", function () {
            activeTop();
        });
    }


    jQuery(document).ready(function () {
        jQuery('header a[href^="#"]').on("click", function (e) {
            e.preventDefault();

            // Remove class from all navigation items
            jQuery('header a').removeClass('active-class');

            // Add class to the clicked navigation item
            jQuery(this).addClass('active-class');

            var target = this.hash;
            var $target = jQuery(target);
            var offset = (jQuery(window).width() <= 991) ? $target.offset().top - 135 : $target.offset().top - 60;

            jQuery("html, body")
                .stop()
                .animate(
                    {
                        // scrollTop: $target.offset().top - 60,
                        scrollTop: offset,
                    },
                    900,
                    "swing",
                    function () {
                        // window.location.hash = target;
                    }
                );
        });
    });


    let img3 = document.getElementsByClassName('img3');
    new simpleParallax(img3, {
        delay: 5
    });


    var jQueryanimation_elements = jQuery('.slide');
    var jQuerywindow = jQuery(window);
    function check_if_in_view() {
        var window_height = jQuerywindow.height();
        var window_top_position = jQuerywindow.scrollTop();
        var window_bottom_position = (window_top_position + window_height);
        jQuery.each(jQueryanimation_elements, function () {
            var jQueryelement = jQuery(this);
            var element_height = jQueryelement.outerHeight();
            var element_top_position = jQueryelement.offset().top;
            var element_bottom_position = (element_top_position + element_height);
            if ((element_bottom_position >= window_top_position) &&
                (element_top_position <= window_bottom_position)) jQueryelement.addClass('hasSlid');
            else jQueryelement.removeClass('hasSlid');
        });
    }
    jQuerywindow.on('scroll resize', check_if_in_view);


});
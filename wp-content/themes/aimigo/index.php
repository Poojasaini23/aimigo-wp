<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="home-page" id="home-page">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php $option = get_field('home_page__choose_button'); ?>
                        <?php if ($option == "Image") { ?>
                            <div class="home-page-banner-image area3" style="background-image: url('<?php the_field("home_page_background_image"); ?>');">
                                <img class="img3 home-page-image" src="<?php the_field("home_page_background_image"); ?>" alt="">
                                <div class="home-page-banner-description cn-left">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("home_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("home_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide">
                                            <div class="order-md-1 order-12 col-md-6 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("home_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 col-md-6 home-page-right-section">
                                                <?php the_field("home_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if ($option == "Video") { ?>
                            <div class="header-banner-video" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
                                <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("home_page_background_video"); ?>">
                                    <source src="<?php the_field("home_page_background_video"); ?>" type="video/mp4">
                                </video>
                                <div class="home-page-banner-description cn-left">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("home_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("home_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide why-section-description">
                                            <div class="order-md-1 order-12 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("home_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("home_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="home-page model-page why-page" id="model-page">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php $option = get_field('model_page_choose_button'); ?>
                        <?php if ($option == "Image") { ?>
                            <div class="home-page-banner-image area3" style="background-image: url(<?php the_field("model_page_background_image"); ?>)">
                                <div class="contact-page-banner-description">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("model_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("model_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide why-section-description">
                                            <div class="order-md-1 order-12 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("model_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("model_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if ($option == "Video") { ?>
                            <div class="header-banner-video" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
                                <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("model_page_background_video"); ?>">
                                    <source src="<?php the_field("model_page_background_video"); ?>" type="video/mp4">
                                </video>
                                <div class="home-page-banner-description cn-left">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("model_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("model_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide">
                                            <div class="order-md-1 order-12 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("model_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("model_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>



        <div class="home-page why-page" id="why-page">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php $option = get_field('why_page_choose_button'); ?>
                        <?php if ($option == "Image") { ?>
                            <div class="home-page-banner-image area3" style="background-image: url('<?php the_field("why_page_background_image"); ?>');">
                                <div class="contact-page-banner-description">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("why_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("why_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide why-section-description">
                                            <div class="order-md-1 order-12 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("why_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("why_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if ($option == "Video") { ?>
                            <div class="header-banner-video" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
                                <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("why_page_background_video"); ?>">
                                    <source src="<?php the_field("why_page_background_video"); ?>" type="video/mp4">
                                </video>
                                <div class="home-page-banner-description cn-left">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("why_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("why_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide">
                                            <div class="order-md-1 order-12 col-md-6 home-page-left-section">
                                                <img src="<?php the_field("why_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("why_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>



        <div class="home-page contact-page" id="contact-page">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <?php $option = get_field('contact_page_choose_button'); ?>
                        <?php if ($option == "Image") { ?>
                            <div class="home-page-banner-image area3" style="background-image: url('<?php the_field("contact_page_background_image"); ?>');">
                                <div class="contact-page-banner-description">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("contact_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("contact_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide">
                                            <div class="order-md-1 order-12 col-md-6 contact-page-left-section">
                                                <img src="<?php the_field("contact_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("contact_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if ($option == "Video") { ?>
                            <div class="header-banner-video" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
                                <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("contact_page_background_video"); ?>">
                                    <source src="<?php the_field("contact_page_background_video"); ?>" type="video/mp4">
                                </video>
                                <div class="home-page-banner-description cn-left">
                                    <div class="container home-page-description">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="home-page-top-section">
                                                    <img src="<?php the_field("contact_page_icon"); ?>" alt="">
                                                    <hr>
                                                    <span> <?php the_field("contact_page_icon_text"); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row slide">
                                            <div class="order-md-1 order-12 col-md-6 contact-page-left-section">
                                                <img src="<?php the_field("contact_page_logo"); ?>" alt="">
                                            </div>
                                            <div class="order-md-12 order-1 col-md-6 home-page-right-section">
                                                <?php the_field("contact_page_content"); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>
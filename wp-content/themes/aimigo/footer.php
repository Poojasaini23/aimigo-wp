<!-- footer -->
<?php wp_footer(); ?>
<footer>

    <div class="footer-background-image" style="background-image: url('<?php the_field("footer_background_image", "option") ?>');">
        <img src="<?php the_field("footer_background_image", "option") ?>" alt="" style="visibility: hidden; width: 100%;">
        <div class="footer-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <img src="<?php the_field("footer_logo", "option") ?>" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        var links = document.querySelectorAll('#navbarMobile a');
        var toggle = document.getElementById('toggle');

        links.forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.checked = false;
            });
        });
    });
</script>

</body>

</html>
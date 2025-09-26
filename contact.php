<?php
include("navbar.php");

?>

<div class="has-smooth" id="has_smooth"></div>
<div id="smooth-wrapper">
    <div id="smooth-content">

        <main>

            <!-- page title area start  -->
            <section class="page-title-area">
                <div class="container large">
                    <div class="page-title-area-inner section-spacing-top">
                        <div class="page-title-wrapper">
                            <h2 class="page-title fade-anim">Contact</h2>
                        </div>
                    </div>
                </div>
            </section>
            <!-- page title area end  -->

            <!-- contact area start  -->
            <section class="contact-area-contact-page">
                <div class="container large">
                    <div class="contact-area-contact-page-inner section-spacing-top">
                        <div class="section-header fade-anim">
                            <div class="section-title-wrapper">
                                <div class="subtitle-wrapper">
                                    <span class="section-subtitle">Contact</span>
                                </div>
                                <div class="title-wrapper">
                                    <h2 class="section-title font-sequelsans-romanbody">Let’s drop us a line
                                        and get the project
                                        started.</h2>
                                </div>
                            </div>
                        </div>
                        <div class="section-content-wrapper fade-anim">
                            <div class="section-content">
                                <div class="contact-mail">
                                    <p class="title">Get in touch</p>
                                    <p class="text">
                                        We’re here to help you with contracting, IT, and industrial solutions.<br>
                                        Reach us anytime at <br>
                                        <a href="mailto:info@al-marefa.com">info@al-marefa.com</a>
                                    </p>
                                    <p class="text">
                                        Or WhatsApp us directly:<br>
                                        <a href="https://wa.me/966115485284" target="_blank">+966-11-5485284</a>
                                    </p>
                                </div>
                                <div class="contact-social">
                                    <p class="title">Follow</p>
                                    <div class="social-links">
                                        <a href="#">Facebook</a>
                                        <a href="#">LinkedIn</a>
                                        <a href="#">Instagram</a>
                                        <a href="#">YouTube</a>
                                    </div>
                                </div>
                            </div>

                            <div class="contact-wrap">
                                <form id="contact__form" method="POST" action="send_mail.php">
                                    <div class="contact-formwrap">
                                        <div class="contact-formfield">
                                            <input type="text" name="name" id="name" placeholder="Name*">
                                        </div>
                                        <div class="contact-formfield">
                                            <input type="text" name="email" id="email" placeholder="Email*">
                                        </div>
                                        <div class="contact-formfield">
                                            <input type="text" name="phone" id="phone" placeholder="Phone*">
                                        </div>
                                        <div class="contact-formfield">
                                            <input type="text" name="company" id="company" placeholder="Company">
                                        </div>
                                        <!-- <div class="contact-formfield">
                                            <select name="Budget" id="Budget">
                                                <option value="0" disabled selected>Budget*</option>
                                                <option value="1">5,000 - 10,000</option>
                                                <option value="2">10,000 - 15,000</option>
                                                <option value="3">15,000 - 20,000</option>
                                                <option value="4">20,000 - 25,000</option>
                                                <option value="5">25,000 - Above</option>
                                            </select>
                                        </div> -->
                                        <div class="contact-formfield message">
                                            <input type="text" name="message" id="message" placeholder="Message*">
                                        </div>
                                    </div>
                                    <div class="submit-btn">
                                        <button type="submit" class="rr-btn">
                                            <span class="btn-wrap">
                                                <span class="text-one">Send Message</span>
                                                <span class="text-two">Send Message</span>
                                            </span>
                                        </button>
                                    </div>
                                    <div id="response-message"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- contact area end  -->

        </main>

        <?php
        include("footer.php");

        ?>

    </div>
</div>

<!-- Vendor JS Files -->
<script src="assets/vendor/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery.magnific-popup.min.js"></script>
<script src="assets/vendor/swiper-bundle.min.js"></script>
<script src="assets/vendor/ajax-form.js"></script>
<script src="assets/vendor/gsap.min.js"></script>
<script src="assets/vendor/ScrollSmoother.min.js"></script>
<script src="assets/vendor/ScrollToPlugin.min.js"></script>
<script src="assets/vendor/ScrollTrigger.min.js"></script>
<script src="assets/vendor/SplitText.min.js"></script>
<script src="assets/vendor/TextPlugin.js"></script>
<script src="assets/vendor/customEase.js"></script>
<script src="assets/vendor/jquery.meanmenu.min.js"></script>
<script src="assets/vendor/backToTop.js"></script>
<script src="assets/vendor/matter.js"></script>
<script src="assets/vendor/throwable.js"></script>
<script src="assets/js/magiccursor.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

</body>


</html>
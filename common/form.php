<?php $actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
<section class="form-section">
    <div class="container-fluid pt-5 form-sections" style="background-color:#0B2D5D;">
        <div class="row justify-content-center">
            <div class="col-md-6 d-flex justify-content-center">
                <img src="<?php echo $site_url; ?>static/images/common/contact-side.webp" width="562" height="393" loading="lazy" class="img-fluid" alt="responisive">
            </div>
            <div class="col-lg-5 col-md-6 d-flex align-items-center justify-content-center">
                <div class="card border-0" style="background-color:#0B2D5D;">
                    <div class="card-body text-white px-4">
                        <?php echo ($_SESSION['message']); ?>
                        <h4 class="card-title text-center mb-4">Get Free Quotation for Your Project.</h4>
                        <form class="banner-form text-white" method="POST" action="<?php echo $site_url. 'thankyou.php'; ?>">
                            <div class="row">
                                <div class="col-md-6"><input type="text" name="name" placeholder="Your Name*" class="form-control mb-3" required></div>
                                <div class="col-md-6"><input type="email" name="email" placeholder="Your Email*" class="form-control mb-3" required></div>
                                <div class="col-md-6"><input type="text" name="phone" maxlength="10" placeholder="Phone Number*" class="form-control mb-3 phone" pattern="[0-9]*" required></div>
                                <div class="col-md-6">
                                    <input type="text" name="message" placeholder="Message" class="form-control mb-3">
                                    <input type="hidden" name="urll" value="<?php echo $actual_link;?>">
                                    <input type="hidden" class="recaptchaResponses" name="recaptcha_token">
                                    <input type="hidden" name="action" value="contact_us">
                                </div>
                                
                                <div class="col-md-12">

                                    <!-- <input class="btn btn-danger w-100 font-weight-bold mb-2" type="submit" value="Submit"> -->
                                     <button  type="submit" class="btn btn-danger w-100" name="submit">GET
                    STARTED</button>
                                    <p class="text-center">
                                        <span><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20px" height="20px" fill="#fff" viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                                                <path d="M77.7,63.9l-6.2-5c-2.1-1.7-5.1-1.801-7.3-0.2L58.3,63c-0.8,0.6-1.899,0.5-2.6-0.2L46,54l-8.9-9.8
	c-0.7-0.7-0.8-1.8-0.2-2.6l4.3-5.9c1.6-2.2,1.5-5.2-0.2-7.3l-5-6.2c-2.2-2.8-6.4-3-8.9-0.5l-5.4,5.4c-1.2,1.2-1.8,2.9-1.8,4.5
	c0.7,12.7,6.5,24.8,15,33.3s20.5,14.3,33.3,15c1.7,0.1,3.3-0.601,4.5-1.801L78.1,72.7C80.8,70.3,80.5,66.1,77.7,63.9z" />
                                            </svg></span> : +91 84471 21833&nbsp;&nbsp;|&nbsp;&nbsp;
                                        <span>
                                            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 490 490" height="20" width="20" fill="#fff" style="enable-background:new 0 0 490 490;" xml:space="preserve">
                                                <g>
                                                    <g>
                                                        <path d="M480,85H10C4.478,85,0,89.478,0,95v300c0,5.522,4.478,10,10,10h470c5.522,0,10-4.478,10-10V95
			C490,89.478,485.522,85,480,85z M443.676,105L245,223.36L46.324,105H443.676z M470,385H20V112.597l150.807,89.842l-107.014,84.72
			l12.414,15.682l112.986-89.447l50.688,30.197C241.459,244.53,243.229,245,245,245s3.541-0.47,5.118-1.409l50.688-30.197
			l112.986,89.447l12.414-15.682L319.193,202.44L470,112.597V385z" />
                                                    </g>
                                                </g>

                                            </svg></span> : info@mda91.com
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
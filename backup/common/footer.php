
<!-- Modal Update Username -->
<div class="modal fade" id="create_lead" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document"
        style="color:#000; font-size:14px; min-width: 600px;">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #d7692a; color:#fff;">
                <h5 class="modal-title">Contact Us</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <form autocomplete="off" method="POST" class="form" id="linked_phone" name="linked_phone"
                        role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                        <div class="msg"><b><?php echo $_SESSION['msggg'];?></b></div>

                        <div class="form-group">
                            <label for="phonee"> Name <span style="color: red;">*</span></label>
                            <input required class="form-control name input" value="" name="name" type="text">
                        </div>
                        <div class="form-group">
                            <label for="phonee"> Email <span style="color: red;">*</span></label>
                            <input required class="form-control email" value="" name="email" type="email">
                        </div>
                        <div class="form-group">
                            <label for="phonee"> Phone <span style="color: red;">*</span></label>
                            <input required class="form-control phone" value="" maxlength="10" minlength="10" name="phone" id="link_phonee" type="text" placeholder="##########">
                        </div>
                        <div class="form-group">
                            <label for="phonee"> Message <span style="color: red;">*</span></label>
                            <textarea required class="form-control message input" rows="3" name="message"></textarea>
                        </div>
                        <input type="hidden" name="updated_id" value="<?php echo $MainUserID;?>">
                        <button class="btn btn-primary float-right" onclick="return validateForm()" name="link_phonne"
                            type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!--    footer code start-->
<div class="container-fluid border-top" style="background-color:#262626">
    <div class="container py-5">
        <div class="row footer">
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white">Follow us On</h5>
                <div class="col-12">
                    <div class="row">
                        <a href="https://twitter.com/MDA59907442" class="m-2" target="_blank"><img
                                src="<?php echo $site_url; ?>static/images/common/tw2.webp" width="25" height="25"
                                alt="twitter"></a>
                        <a href="https://www.facebook.com/MDA-Mildain-Digital-Agency-107240271738923/" class="m-2"
                            target="_blank"><img src="<?php echo $site_url; ?>static/images/common/face2.webp"
                                width="25" height="25" alt="facebook"></a>
                        <a href="https://www.instagram.com/mildaindigitalagencymda/" class="m-2" target="_blank"><img
                                src="<?php echo $site_url; ?>static/images/common/inst2.webp" width="25" height="25"
                                alt="insta"></a>
                    </div>
                    <div class="row">
                        <a href="<?php echo $site_url; ?>contact" target="_blank" class="m-2"><img
                                src="<?php echo $site_url; ?>static/images/common/you2.webp" width="35" height="25"
                                alt="youtube"></a>
                        <a href="https://www.linkedin.com/company/mildain-digital-agency/" class="m-2"
                            target="_blank"><img src="<?php echo $site_url; ?>static/images/common/in2.webp" width="25"
                                height="25" alt="linkedin"></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white">Company</h5>

                <ul class="list-unstyled font-weight-light">
                    <li><a href="<?php echo $site_url; ?>about">About us</a></li>
                    <li><a href="<?php echo $site_url; ?>blogs">Blogs</a></li>
                    <li><a href="<?php echo $site_url; ?>contact">Contact us</a></li>
                    <li><a href="<?php echo $site_url; ?>privacy-policy">Privacy Policy</a></li>
                    <li><a href="<?php echo $site_url; ?>refund-policy">Refund Policy</a></li>
                    <li><a href="<?php echo $site_url; ?>terms-and-conditions">Term and Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white">Services</h5>
                <ul class="list-unstyled font-weight-light">
                    <li><a href="<?php echo $site_url; ?>web-development-company">Software Development</a></li>
                    <li><a href="<?php echo $site_url; ?>digital-marketing-company">Digital Marketing</a></li>
                    <li><a href="<?php echo $site_url; ?>web-development-company">Website Development</a></li>
                    <li><a href="<?php echo $site_url; ?>digital-marketing-company">UX/UI Design</a></li>
                    <li><a href="<?php echo $site_url; ?>web-development-company">ECommerce Solutions</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white">Contact us</h5>
                <ul class="list-unstyled font-weight-light text-white">
                    <li><img src="<?php echo $site_url; ?>static/images/common/email2.webp" width="20" height="20"
                            alt="email"> <a href="mailto:info@mda91.com">info@mda91.com</a></li>
                    <!-- <li>Landline: 0120 4326873</li> -->
                    <li><a href="https://api.whatsapp.com/send?phone=918929199708" target="_blank"
                            class="whatsapp"><img src="<?php echo $site_url; ?>static/images/common/whatsapp.svg"
                                width="20" height="20" alt="whatsapp"> +91 8929199708</a></li>
                    <li><img src="<?php echo $site_url; ?>static/images/common/call.png" width="20" height="20"
                            alt="email"> Toll Free Number: 1800 274 1700</li>
                </ul>
                <div
                    style="position: fixed;bottom: 5px;left: 5px;z-index: 999;box-shadow: 0 0 8px 4px rgba(0,0,0,0.2);height: 40px;">
                </div>
            </div>
        </div>
        <p class="mt-4" style="text-align: justify;color:#9d9d9d; font-size:14px; font-family: 'Poppins';">
            <span>Disclaimer : </span> All Content ,Pictures, Videos etc copyright to their respective owner(s). Our
            website does not claim ownership of any of the pictures/Videos displayed on this site unless stated
            otherwise. Our website does not knowingly intend or attempt to offend or violate any copyright or
            intellectual property rights of any entity. Some images/Videos used on Our website are taken from the web
            and believed to be in the public domain. The pictures/Videos are provided for comment/criticism/news
            reporting/educational purposes only.
            If any images posted here are in violation of copyright law, please <a
                href="<?php echo $site_url; ?>contact" style="color:#fff;text-decoration:underline">contact us</a> and
            we will gladly remove the offending images immediately .
        </p>
        <p class="m-0 text-center" style="font-size:.8rem;color:#9d9d9d; font-family: 'Poppins';">&#169; <?php echo date("Y"); ?>, MDA91 LLP All
            Rights Reserved.</p>
    </div>
</div>
<!-- footer code end-->
<!-- go to top button start-->
<button id="scroll-up" onclick="scrollToTop()" name="scroll"><img
        src="<?php echo $site_url; ?>static/images/common/up-aerrow.svg" height="25" width="25" alt="scroll"></button>
<!--    go to top button end-->

        <a href="<?php echo $site_url;?>contact" class="whatsapp-fixed"><img loading="lazy"
        class="img-fluid" width="56%" src="<?php echo $site_url; ?>static/images/common/get-in-touch.webp"
        alt="Get-in-touch"></a>

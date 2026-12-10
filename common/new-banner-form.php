<?php $actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
<div class="col-lg-5">
            <div 
              style="
                max-width:380px;
                margin-left:auto;
                background:linear-gradient(135deg,#0B2D5D,#163a6b);
                border-radius:12px;
                box-shadow:0 8px 20px rgba(0,0,0,0.25);
                padding:28px;
                color:#fff;
                transition:transform .3s,box-shadow .3s;
              "
              onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 26px rgba(0,0,0,0.35)';"
              onmouseout="this.style.transform='none';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.25)';"
            >
              <h4 style="font-family:Poppins,sans-serif;font-size:1.7rem;font-weight:600;text-align:center;margin-bottom:20px;">
                Get Free Quotation for Your Project.
              </h4>

              <?php echo ($_SESSION['message2']); ?>

              <form method="POST" action="<?php echo $site_url . 'thankyou.php'; ?>" style="padding-top:6px;">
                <div style="margin-bottom:14px;">
                  <input type="text" name="name" placeholder="Name*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border:1px solid rgba(255,255,255,0.3);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="email" name="email" placeholder="Email*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border:1px solid rgba(255,255,255,0.3);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="text" name="phone" maxlength="10" placeholder="Phone number*" pattern="[0-9]*" required
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border:1px solid rgba(255,255,255,0.3);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                </div>

                <div style="margin-bottom:14px;">
                  <input type="text" name="message" placeholder="Message"
                    style="
                      width:100%;
                      padding:10px 14px;
                      border-radius:8px;
                      border:1px solid rgba(255,255,255,0.3);
                      background:rgba(255,255,255,0.08);
                      color:#fff;
                      transition:all .3s;
                    "
                    onfocus="this.style.background='rgba(255,255,255,0.15)';"
                    onblur="this.style.background='rgba(255,255,255,0.08)';">
                  <input type="hidden" name="action" value="banner_form">
                  <input type="hidden" name="urll" value="<?php echo $actual_link;?>">
                  <input type="hidden" class="recaptchaResponse" name="recaptcha_token">
                </div>

                <button type="submit" name="submit"
                  style="
                    width:100%;
                    background:#e63946;
                    border:none;
                    padding:10px;
                    font-size:1rem;
                    font-weight:600;
                    border-radius:8px;
                    color:#fff;
                    cursor:pointer;
                    transition:background .3s,transform .2s;
                  "
                  onmouseover="this.style.background='#ff4d5a';this.style.transform='translateY(-2px)';"
                  onmouseout="this.style.background='#e63946';this.style.transform='none';">
                  GET STARTED
                </button>

                <p style="text-align:center;margin-top:16px;font-size:0.9rem;opacity:0.9;">
                  📞 +91 84471 21833 &nbsp;|&nbsp; ✉️ info@mda91.com
                </p>
              </form>
            </div>
          </div>
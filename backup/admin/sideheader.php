<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3">
    <nav class="navbar navbar-light" id="sidemenu" style="background-color: #c1c1c1;">
        <a href="index" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary">MDA91</h3>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="<?php echo $site_url;?>admin/img/avtar.png" alt="avtar"
                    style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">Admin</h6>
            </div>
        </div>
        <div class="d-flex align-items-center ms-4 mb-4"><a href="<?php echo $site_url; ?>" target="_blank">Visit
                website</a></div>
        <div class="navbar-nav w-100" id="mainnav">
            <a href="<?php echo $site_url;?>admin/dashboard"
                class="nav-item nav-link"><i
                    class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
            <!-- <div class="nav-item dropdown">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                        class="fa fa-blog me-2"></i>Blogs</a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="<?php echo $site_url;?>admin/blog" class="dropdown-item"><i
                            class="fa fa-diamond me-2"></i>Add Blog</a>
                    <a href="<?php echo $site_url;?>admin/blog-list" class="dropdown-item"><i
                            class="fa fa-diamond me-2"></i>Blog List</a>
                    <a href="<?php echo $site_url;?>admin/blog-category-list" class="dropdown-item"><i class="fa fa-diamond me-2"></i>Category</a>
                </div>
            </div> -->
            
            <a href="<?php echo $site_url;?>admin/blog-list" class="nav-item nav-link"><i class="fa fa-blog me-2"></i>Blog List</a>
            <a href="<?php echo $site_url;?>admin/blog-category-list" class="nav-item nav-link"><i class="fab fa-blogger me-2"></i>Blog Category List</a>
            <a href="<?php echo $site_url;?>admin/portfolio-list" class="nav-item nav-link"><i class="fa fa-briefcase me-2"></i>Portfolio</a>
            <!-- <a href="<?php echo $site_url;?>admin/banners-list" class="nav-item nav-link"><i
                    class="fa fa-chalkboard-teacher me-2"></i>Banners</a>
            <a href="<?php echo $site_url;?>admin/gallery-list" class="nav-item nav-link"><i
                    class="fa fa-chalkboard-teacher me-2"></i>Gallery</a> -->
            <a href="<?php echo $site_url;?>admin/contact-list" class="nav-item nav-link"><i class="fa fa-address-book me-2"></i>Contact Us</a>
            <a href="<?php echo $site_url;?>admin/testimonial-list" class="nav-item nav-link"><i class="fa fa-handshake me-2"></i>Testimonials</a>
            <!-- <div class="nav-item dropdown">
                  <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                          class="fa fa-handshake"></i>Testimonials</a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="admin/testimonial" class="dropdown-item"><i
                              class="fa fa-diamond  mx-2 px-2"></i>Add Testimonial</a>
                      <a href="admin/testimonial-list" class="dropdown-item"><i
                              class="fa fa-diamond  mx-2 px-2"></i>List</a>
                  </div>
              </div> -->
            <a href="<?php echo $site_url;?>admin/logout" class="nav-item nav-link"><i class="fa fa-power-off me-2"></i>Logout</a>
        </div>
    </nav>
</div>
<!-- Sidebar End -->
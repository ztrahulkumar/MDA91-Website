<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- CK editor -->

<script src="https://cdn.ckeditor.com/4.19.0/standard-all/ckeditor.js"></script>


<!-- Template Javascript -->
<script src="js/main.js"></script>
<script>
    var url = window.location.href;
    var btnContainer = document.getElementById("mainnav");
    var btns = btnContainer.getElementsByClassName("nav-link");
    var btn2 = btnContainer.getElementsByClassName("dropdown-item");
    var links = document.getElementsByTagName('a'), hrefs = [];
</script>
<script>   
  setTimeout(function() {
        $('.msg').fadeOut('fast');
    }, 5000);

    $(document).on("input", ".phone", function() {
        this.value = this.value.replace(/[^\d\.\-]/g, '').replace(/[^\w\s]/gi, '');
    });

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
        })

    $('.publish_blog').click(function(){
      var id = $(this).attr('data-id');
      if($(this).is(':checked')){
        var status= 1;
      }else{
        var status= 0;
      }
      var datastring = 'id='+id+'&status='+status+'&action=publish_blog_status';
      //alert(datastring);
      $.ajax({
            type: "POST",
            url: "./ajaxfiles/data.php",
            data: datastring,
                success: function(data){
            }
        });
    });

    $('.publish_portfolio').click(function(){
      var id = $(this).attr('data-id');
      if($(this).is(':checked')){
        var status= 1;
      }else{
        var status= 0;
      }
      var datastring = 'id='+id+'&status='+status+'&action=publish_portfolio_status';
      // alert(datastring);
      $.ajax({
            type: "POST",
            url: "ajaxfiles/data.php",
            data: datastring,
                success: function(data){
            }
        });
    });

    $('.publish_testimonial').click(function(){
      var id = $(this).attr('data-id');
      if($(this).is(':checked')){
        var status= 1;
      }else{
        var status= 0;
      }
      var datastring = 'id='+id+'&status='+status+'&action=publish_testimonial_status';
      //alert(datastring);
      $.ajax({
            type: "POST",
            url: "./ajaxfiles/data.php",
            data: datastring,
                success: function(data){
            }
        });
    });

    //ACTIVE CLASS IN MENU
    $("#sidemenu a").click(function(e) {
        var link = $(this);
        var item = link.parent(".menu-item");
        if(item.hasClass("active")){
            item.removeClass("active").children("a").removeClass("active");
        }else {
            item.addClass("active").children("a").addClass("active");
        }
        if(item.children(".dropdown").length > 0) {
            var href = link.attr("href");
            link.attr("href", "javascript:void(0)");
            setTimeout(function() {
                link.attr("href", href);
            }, 300);
            e.preventDefault();
        }
      }).each(function() {
        var link = $(this);
        if (link.get(0).href === location.href) {
            link.addClass("active").parents(".menu-item").addClass("active");
            return false;
        }
    });
</script>

 <script>
    CKEDITOR.replace('editor', {
      height: 300,
      baseFloatZIndex: 10005,
      removeButtons: 'PasteFromWord'
    });
  </script>
  <?php $_SESSION['msg']='';?>


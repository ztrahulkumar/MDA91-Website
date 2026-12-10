
<div class="container-fluid py-5 overflow-hidden testimonial-section" style="background-color: #f0f5f9;">
    <div class="container pb-5">
        <div class="row">
            <div class="col-12">
                <h2 style="font-family: Graphit; font-size: 30px; font-weight: 300; color:black;">Testimonials</h2>
            </div>
        </div>
<?php 
$Qry = mysqli_query($conn,"select * from testimonial where status='0' AND publish='1'");
$partnerCount = mysqli_num_rows($Qry);

?>
        <div class="row testimonial-slider">
            <?php  $j=1;
if($partnerCount){
while($data= mysqli_fetch_array($Qry)){
             ?>
            <div class="col-6">
                <div class="box BB h-100 d<?php echo $j;?>-ads">
                    <p class="card-text">
                    <?php echo $data['message'];?>
                    </p>
                    <div class="mt-md-4">
                        <h6 class="card-title font-weight-bold mb-0">
                        <?php echo $data['name'];?>
                        </h6>
                        <p class="text-muted"><?php echo $data['designation'];?></p>
                    </div>
                </div>
            </div>

            <?php   $j++; } }else{ echo('<strong>No Record</strong>');  }  ?>
           
        </div>

    </div>
</div>
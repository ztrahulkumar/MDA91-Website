<?php 
//  Location With IP ADDRESS
function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}


$adresseip = getRealIpAddr();

if($adresseip !=''){
    $url = 'http://ip-api.com/php/'.$adresseip;
    $ch = curl_init();
    curl_setopt ($ch, CURLOPT_URL, $url);
    curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
    $Gcontents = curl_exec($ch);
    if (curl_errno($ch)) {
    $Gcontents = '';
    } else {
    curl_close($ch);
    }
    if (!is_string($Gcontents) || !strlen($Gcontents)) {
    $Gcontents = '';
    }
    $geoquery = unserialize($Gcontents);
}

$geocity = $geoquery['city'];
$geostate = $geoquery['region'];
$geocountry = $geoquery['country'];

$rq = str_replace('/','',$_SERVER['REQUEST_URI']);
$url = $site_url.$rq;

function submit_form_data() {
    global $conn, $date, $sender_email, $adresseip, $url, $geocity, $geostate, $geocountry; 
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $messagee = mysqli_real_escape_string($conn, $_POST['message']);
    $url = mysqli_real_escape_string($conn, $_POST['urll']);

    $sql = "INSERT INTO contact_us(name,phone,email,message,ip,track_url,city,state,country,created) VALUES ('{$name}','{$phone}','{$email}','{$messagee}','{$adresseip}','{$url}','{$geocity}','{$geostate}','{$geocountry}','{$date}')";
    $v_list_res= mysqli_query($conn, $sql);
    if($v_list_res !== false){

        //$to   = ' info@mildain.in';
        $to   =  'info@mda91.com';
        $subject = 'ContactFormEnquiry';
        $message = '<p>Hi,</p>';
        $message.= '<p>You recieved a new contact Enquiry.</p>';
        $message.= '<p>Name= '.$name.' <br> Email= '.$email.' <br> Phone= '.$phone.' <br> Message= '.$messagee.' <br> User IP= '.$adresseip.' <br> Date= '.$date.' <br> URL= '.$url.' <br> City= '.$geocity.' <br> State= '.$geostate.' <br> Country= '.$geocountry.'</p>';

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";	
        $headers .= "From: MDA91 <".$sender_email."> \r\n";
       //$headers .= 'Cc: mildaindigitalagency@gmail.com' . "\r\n"; 
        $headers .= "Reply-To: ".$sender_email." \r\n";

        $subjectt = 'Thank You - MDA91';
        $message2 = '<p>Dear '.$name.',</p>';
        $message2.= '<p>Thank You for contacting us. Our executive will contact you soon! </p>';
        $message2.= '<p>&nbsp;&nbsp;&nbsp;</p><p>&nbsp;&nbsp;</p><p>This email was sent to you using <a href="https://mda91.com/">MDA91.com</a></p>';

        $response =  mail($to, $subject, $message, $headers);

        $response2 =  mail($email, $subjectt, $message2, $headers);

        return $response;
    }else{
        return null; // MUST!
    }


  }
  

// if($_SERVER["REQUEST_METHOD"] == "POST"){
//     // echo '<script>alert("success")</script>';
//     //   submitData();

//       if (submitData() !== NULL)
// {
//     echo '<script>alert("success")</script>';
// }
// }

function verify_goggle_token(){

    $reCaptchaToken = $_POST['recaptcha_token'];
    $postArray = array(
        'secret' => '6Lez3uojAAAAAFtjaWTArNBJ83g1NCRHH6kF23jp',
        'response' => $reCaptchaToken
    );
    
    $postJSON = http_build_query($postArray);
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $postJSON);
    $response = curl_exec($curl);
    curl_close($curl);
    $curlResponseArray = json_decode($response, true);
    
    if ($curlResponseArray["success"] == true && !empty($curlResponseArray["action"]) && $curlResponseArray["score"] >= 0.5) {
        return true;
    }
    return false;

}


 
if($_POST["action"] == "contact_us"){
  //if (verify_goggle_token(true)){
    if(submit_form_data() !== NULL){
      $_SESSION['message3'] = 'success';
      $_SESSION['message'] = '<div class="alert alert-success" role="alert"><strong>Success </strong>Form submitted successfully. We will contact you soon!</div>';
      
    }else {
      $_SESSION['message'] = '<div class="alert alert-danger" role="alert">Something went wrong. Try again!</div>'; 
    }
    
  //}else{$_SESSION['message'] = '<div class="alert alert-danger" role="alert">Goggle Recpatcha Failed. Try again!</div>'; }
}

if($_POST["action"] == "banner_form"){
  if (verify_goggle_token(true)){
        if(submit_form_data() !== NULL){
          $_SESSION['message3'] = 'success';
          $_SESSION['message2'] = '<div class="alert alert-success" role="alert"><strong>Success </strong>Form submitted successfully. We will contact you soon!</div>';
          
        }else {
          $_SESSION['message2'] = '<div class="alert alert-danger" role="alert">Something went wrong. Try again!</div>'; 
        }
        
  }else{$_SESSION['message2'] = '<div class="alert alert-danger" role="alert">Goggle Recpatcha Failed. Try again!</div>'; }
}    

     
    
?>
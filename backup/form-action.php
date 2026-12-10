<?php require_once __DIR__. '/connection/conn.php'; ?>

<p>
  test Form Data
</p>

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
    $sql = "INSERT INTO contact_us(name,phone,email,message,created) VALUES ('{$name}','{$phone}','{$email}','{$messagee}','{$date}')";
    $v_list_res= mysqli_query($conn, $sql);
    if($v_list_res !== false){

        $to   = 'amit.mildain@gmail.com';
        $subject = 'ContactFormEnquiry';
        $message = '<p>Hi,</p>';
        $message.= '<p>You recieved a new contact Enquiry.</p>';
        $message.= '<p>Name= '.$name.' <br> Email= '.$email.' <br> Phone= '.$phone.' <br> Message= '.$messagee.' <br> User IP= '.$adresseip.' <br> Date= '.$date.' <br> URL= '.$url.' <br> City= '.$geocity.' <br> State= '.$geostate.' <br> Country= '.$geocountry.'</p>';

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";	
        $headers .= "From: MDA91 <".$sender_email."> \r\n";
        $headers .= 'Cc: mildaindigitalagency@gmail.com' . "\r\n"; 
        $headers .= "Reply-To: ".$sender_email." \r\n";

        $response =  mail($to, $subject, $message, $headers);
        return $response;
    }else{
        return null; // MUST!
    }


  }
  



if($_SERVER['REQUEST_METHOD']=="POST"){

    if(submit_form_data() !== NULL){
      $_SESSION['message'] = '<div class="alert alert-success" role="alert">successs</div>'; 
      // echo '<META HTTP-EQUIV="refresh" content="0;URL=' . $thank_url . '">';
    }else {
      $_SESSION['message'] = '<div class="alert alert-danger" role="alert">Something went wrong. Try again!</div>'; }
    
}



?>
<div class="msg"><?php echo ($_SESSION['message']); ?></div>
<div class="msg"><?php echo ($_SESSION['message2']); ?></div>

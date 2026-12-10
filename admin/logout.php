<?php
require_once __DIR__. '/../connection/conn.php'; 
   session_start();
   
   if(session_destroy()) {
      unset($_SESSION['id']);
      unset($_SESSION['username']);
      unset($_SESSION['email']);
      unset($_SESSION['name']);
      header("location:".$site_url."admin");
   }
?>
<?php 
    session_start();
    require_once __DIR__. '/../../connection/conn.php'; 
    if($_POST['action']=='publish_blog_status'){
        if($_POST['id']!=''){
            $qry = mysqli_query($conn,"update blog set publish='".$_POST['status']."' where id='".$_POST['id']."'");
        }
    }

    if($_POST['action']=='publish_portfolio_status'){
        if($_POST['id']!=''){
            $qry = mysqli_query($conn,"update portfolio set publish='".$_POST['status']."' where id='".$_POST['id']."'");
        }
    }

    if($_POST['action']=='publish_testimonial_status'){
        if($_POST['id']!=''){
            $qry = mysqli_query($conn,"update testimonial set publish='".$_POST['status']."' where id='".$_POST['id']."'");
        }
    }
?>
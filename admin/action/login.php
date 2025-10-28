<?php
date_default_timezone_set("Asia/Phnom_Penh");
    session_start();
    $_SESSION['login']=false;

    include("db/db.php");
    $db = new Db;

    $umail = $_POST['uemail']; //test
    $umail = $db->realStr($umail);

    $upass = $_POST['upass']; //1234
    $upass = $db->realStr($upass);

    $upass = md5($upass);

    $ip= $_SERVER['REMOTE_ADDR'];
    $res['dpl']=false;
    $timelogin = date("h:i:sa");

    $dpl = $db->dplData("tbl_user","*","u_email = '$umail'"); // true, false

    if($dpl==true){ 
        $post_data = $db->getCurrentData("tbl_user","*","u_email='$umail'");
        if( password_verify( $upass, $post_data[3]) ){

            $db->updData("tbl_user","u_ip='$ip',timelogin='$timelogin'","u_email='$umail'");
            $res['dpl']=true;
            $_SESSION['login']=true;
            $_SESSION['uid']=$post_data[0];
            $_SESSION['uemail']=$umail;
            $_SESSION['utype']=$post_data[4];
       
        }

    }
    echo json_encode($res);
?>
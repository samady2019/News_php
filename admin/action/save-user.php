<?php
date_default_timezone_set("Asia/Phnom_Penh");
include('db/db.php');
$db = new Db;
$editId = $_POST['txt-edit-id'];
$id = $_POST['txt-id'];
$name = $_POST['txt-name'];
$name = $db->realStr($name);

$email = $_POST['txt-email'];
$email = $db->realStr($email);

$pass = $_POST['txt-password'];
$pass = $db->realStr($pass);
$pass = md5($pass);
$pass = password_hash($pass,PASSWORD_DEFAULT);

$utype = $_POST['txt-u-type'];
$status = $_POST['txt-status'];
$ip= '000';
$img = $_POST['txt-img-name'];
$timelogin = date("h:i:sa");
$msg['edit'] = false;
//check duplicate
if($db->dplData("tbl_user","u_name"," u_email = '$email' && id !=$editId ")==true){
    $msg['dpl'] = true;
}
else{
    if ($editId == 0) {
        $db->saveData("tbl_user","null,'$name','$email','$pass','$utype','$ip','123','$status','$timelogin','$img'");
        $msg['id'] = $db->lastId;
    } else {
        $tbl = "tbl_user";
        $fld = "u_name='$name',u_email='$email',u_type='$utype',img='$img',status = '$status'";
        $con = "id = $editId";
        $db->updData($tbl,$fld,$con);
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
$msg['timelogin'] = $timelogin;
echo json_encode($msg);
?>
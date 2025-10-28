<?php
include('db/db.php');
$db = new Db;
$url = ($_POST['txt-url']);
$type = ($_POST['txt-type']);
$status = $_POST['txt-status'];
$img = $_POST['txt-img-name'];
$editId = $_POST['txt-edit-id'];
$msg['edit'] = false;
//check duplicate
if($db->dplData("tbl_ads","url"," url = '$url' && id !=$editId ")==true){
    $msg['dpl'] = true;
}
else{
    if ($editId == 0) {
        $db->saveData("tbl_ads","null,'$url','$type','$img','$status'");
        $msg['id'] = $db->lastId;
    } else {
        $tbl = "tbl_ads";
        $fld = "url='$url',type='$type',
        img='$img',status = '$status'";
        $con = "id = $editId";
        $db->updData($tbl,$fld,$con);
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
echo json_encode($msg);
?>

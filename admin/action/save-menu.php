<?php
include('db/db.php');
$db = new Db;
$title = trim($_POST['txt-title']);
$title = $db->realStr($title);
$img = $_POST['txt-photo'];

$list_img = '';
foreach($img as $photo){
    if($photo != ''){
        $list_img .= $photo." ";
    }
}
$list_img = trim($list_img);
$od = $_POST['txt-od'];
$name_link = $db->slugStr($title);
$status = $_POST['txt-status'];
$editId = $_POST['txt-edit-id'];
$msg['edit'] = false;
//check duplicate
// $sql = "SELECT title FROM tbl_menu WHERE title = '$title' && id !='$editId'";
// $rs = $cn->query($sql);
// $msg['edit'] = false;
// if ($rs->num_rows > 0) {
//     $msg['dpl'] = true;
if($db->dplData("tbl_menu","title"," title = '$title' && id !=$editId ")==true){

    $msg['dpl'] = true;
}
else{
    if ($editId == 0) {
        // $sql = "INSERT INTO tbl_menu VALUES (null,'$title','$img','$od','$name_link','$status')";
        // $cn->query($sql);
        $db->saveData("tbl_menu","null,'$title','$list_img','$od','$name_link','$status'");
        $msg['id'] = $db->lastId;
    } else {
        // $sql = "UPDATE tbl_menu SET title='$title',img='$img',
        // od='$od',name_link='$name_link',status = '$status' WHERE id = '$editId'";
        // $cn->query($sql);
        $tbl = "tbl_menu";
        $fld = "title='$title',img='$list_img',
        od='$od',name_link='$name_link',status = '$status'";
        $con = "id = $editId";
        $db->updData($tbl,$fld,$con);
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
echo json_encode($msg);
?>

<?php
date_default_timezone_set("Asia/Phnom_Penh");
// $cn = new mysqli('localhost', 'root', '', 'db_sabay');
// $cn->set_charset('utf8');
include ('db/db.php');
$db = new Db;
$menu = $_POST['txt-menu'];
$title = trim($_POST['txt-title']);
$title = $db->realStr($title);
$des = $_POST['txt-des'];
$img = $_POST['txt-img-name'];
$uid = $_POST['uid'];
$od = $_POST['txt-od'];
$datePost = date("d-m-Y h:i:sa");
$name_link = $db->slugStr($title);
$status = $_POST['txt-status'];
$editId = $_POST['txt-edit-id'];
//check duplicate
// $sql = "SELECT title FROM tbl_news WHERE title = '$title' && id !='$editId'";
// $rs = $cn->query($sql);
$msg['edit'] = false;
if($db->dplData("tbl_news","title"," title = '$title' && id !=$editId ")==true){
    $msg['dpl'] = true;
} else {
    if ($editId == 0) {

        // $sql = "INSERT INTO tbl_news VALUES (null,$menu,'$title','$des','$img',$uid,$od,'$datePost',0,'$name_link',$status)";
        // $cn->query($sql);
        // $msg['id'] = $cn->insert_id;

        $db->saveData("tbl_news","null,$menu,'$title','$des','$img',$uid,$od,'$datePost',0,'$name_link',$status");
        $msg['id'] = $db->lastId;
    }else{
        // $sql = "UPDATE tbl_news SET mid='$menu',title='$title',img='$img',
        // detail ='$des', od='$od',name_link='$name_link',status = $status WHERE id = '$editId'";
        // $cn->query($sql);
        // $msg['edit'] = true;

        $tbl = "tbl_news";
        $fld = "mid='$menu',title='$title',img='$img',
        detail ='$des', od='$od',name_link='$name_link',status = $status";
        $con = "id = '$editId'";
        $db->updData($tbl,$fld,$con);
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
$msg['datePost'] = $datePost;
echo json_encode($msg);
?>

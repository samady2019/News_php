<?php 
    include("../../admin/action/db/db.php");
    $db = new Db;
    $s = $_POST['s'];
    $e = $_POST['e'];
    $mid = $_POST['mid'];
    $tbl = "tbl_news";
    $fld = "id, date_post, title, img, detail, mid, name_link";
    $con = "status = 1";
    $od = "id DESC";
    
    if($mid>0){
        // $sql = "SELECT id, date_post, title, img, detail, mid FROM tbl_news WHERE status = 1 && mid=$mid ORDER BY id DESC LIMIT $s,$e";
        $con = "status = 1 && mid=$mid";
    }
    $postData = $db->getData($tbl,$fld,$con,$od,$s,$e);
    
    $data = array();
    if($postData != 0){
        foreach($postData as $row){
            $newDate = date("d-m-Y",strtotime($row[1]));
            $newTime = date("H:iA",strtotime($row[1]));
            $data[] = array(
                "id" => $row[0],
                "date_post" => $db->get_post_date($newTime,$newDate),
                "title" => $row[2],
                "img" => $row[3],
                "detail" => mb_substr(strip_tags($row[4]),0,200,'utf8'),
                "mid" => $row[5],
                "name_link" => $row[6],
            );
        }
    }
        echo json_encode($data);
?>

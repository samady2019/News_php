<?php 
    $cn = new mysqli("localhost","root","","db_sabay");
    $id = 0;
    $tbl = array("1"=>"tbl_menu","2"=>"tbl_news","3"=>"tbl_ads","4"=>"tbl_user");
    $frm = $_POST['frm'];
    $sql = "SELECT id FROM ".$tbl[$frm]." ORDER BY id DESC";
    $rs = $cn->query($sql);
    if($rs->num_rows>0){
        $row = $rs->fetch_array();
        $id = $row[0];
    }
    $msg['id'] = $id;
    echo json_encode($msg);
?>
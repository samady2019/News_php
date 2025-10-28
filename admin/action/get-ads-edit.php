<?php 
    $cn = new mysqli("localhost","root","","db_sabay");
    $cn -> set_charset("utf8");
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_ads WHERE id =$id";
    $rs = $cn->query($sql);
    $row = $rs->fetch_array();
    $data['url'] = $row[1];
    $data['type'] = $row[2];
    $data['img'] = $row[3];
    $data['status'] = $row[4];
    echo json_encode($data);
?>
<?php 
    $cn = new mysqli("localhost","root","","db_sabay");
    $cn -> set_charset("utf8");
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_news WHERE id =$id";
    $rs = $cn->query($sql);
    $row = $rs->fetch_array();
    $data['mid'] = $row[1];
    $data['title'] = $row[2];
    $data['detail'] = $row[3];
    $data['od'] = $row[6];
    $data['status'] = $row[10];
    $data['img'] = $row[4];
    echo json_encode($data);
?>
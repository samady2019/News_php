<?php 
    $cn = new mysqli("localhost","root","","db_sabay");
    $cn -> set_charset("utf8");
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_user WHERE id =$id";
    $rs = $cn->query($sql);
    $row = $rs->fetch_array();
    $data['u_name'] = $row[1];
    $data['u_email'] = $row[2];
    $data['u_type'] = $row[4];
    $data['img'] = $row[9];
    $data['status'] = $row[7];
    echo json_encode($data);
?>
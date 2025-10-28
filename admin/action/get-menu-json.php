<?php 
    include('db/db.php');
    $db = new Db;
    $db->connection();
    $s = $_POST['s'];
    $e = $_POST['e'];
    $searchOpt = $_POST['search'];
    $tbl = "tbl_menu";
    $conCount = "id>0";
    // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_menu";
    if($searchOpt==0){
        // $sql = "SELECT * FROM tbl_menu ORDER BY id DESC LIMIT $s,$e";   
        $postData = $db->getData($tbl,"*","id>0","id DESC",$s,$e);
    }else{
        $searchText= $_POST['searchText'];
        $searchFld = explode("-", $_POST['searchFld']);
        if($searchFld[1]==0){
            $postData = $db->getData($tbl,"*","".$searchFld[0]." ='$searchText'","id DESC",$s,$e);
            // $sql = "SELECT * FROM tbl_menu WHERE ".$searchFld[0]." ='$searchText' ORDER BY id DESC LIMIT $s,$e";
            // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_menu WHERE ".$searchFld[0]." ='$searchText'" ;
            $conCount = $searchFld[0]." ='$searchText'";
        }else{
            $postData = $db->getData($tbl,"*","".$searchFld[0]." LIKE '%$searchText%'","id DESC",$s,$e);
            // $sql = "SELECT * FROM tbl_menu WHERE ".$searchFld[0]." LIKE '%$searchText%' ORDER BY id DESC LIMIT $s,$e";
            // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_menu WHERE ".$searchFld[0]." LIKE '%$searchText%'";
            $conCount = $searchFld[0]." LIKE '%$searchText%'";
        } 
    }
    // $rsCount = $db->cn->query($sqlCount);
    // $rowCount = $rsCount->fetch_array(); 
    $rowCount = $db->countData($tbl,$conCount);
    // $rs = $db->cn->query($sql);
    $data = array();
    if($postData != 0){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "title" => $row[1],
                "img" => $row[2],
                "od" => $row[3],
                "name_link" => $row[4],
                "status" => $row[5],
                "total" => $rowCount,
            );
        }
    }


    // while($row = $rs->fetch_array()){
    //     $data[] = array(
    //         "id" => $row[0],
    //         "title" => $row[1],
    //         "img" => $row[2],
    //         "od" => $row[3],
    //         "name_link" => $row[4],
    //         "status" => $row[5],
    //         "total" => $rowCount ,
    //     );
    // }
    echo json_encode($data);
?>
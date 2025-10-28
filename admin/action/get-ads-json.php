<?php 
    include('db/db.php');
    $db = new Db;
    $db->connection();
    $s = $_POST['s'];
    $e = $_POST['e'];
    // $searchOpt = $_POST['search'];
    $tbl = "tbl_ads";
    $conCount = "id>0";
    $postData = $db->getData($tbl,"*","id>0","id DESC",$s,$e);
    // if($searchOpt==0){
    //     $postData = $db->getData($tbl,"*","id>0","id DESC",$s,$e);
    // }else{
    //     $searchText= $_POST['searchText'];
    //     $searchFld = explode("-", $_POST['searchFld']);
    //     if($searchFld[1]==0){
    //         $postData = $db->getData($tbl,"*","".$searchFld[0]." ='$searchText'","id DESC",$s,$e);
    //         $conCount = $searchFld[0]." ='$searchText'";
    //     }else{
    //         $postData = $db->getData($tbl,"*","".$searchFld[0]." LIKE '%$searchText%'","id DESC",$s,$e);
    //         $conCount = $searchFld[0]." LIKE '%$searchText%'";
    //     } 
    // }
    $rowCount = $db->countData($tbl,$conCount);
    $data = array();
    if($postData != 0){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "url" => htmlspecialchars($row[1]),
                "type" => $row[2],
                "img" => $row[3],
                "status" => $row[4],
                "total" => $rowCount,
            );
        }
    }
    echo json_encode($data);
?>
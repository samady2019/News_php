<?php 
    include('db/db.php');
    $db = new Db;
    $db->connection();
    $s = $_POST['s'];
    $e = $_POST['e'];
    $searchOpt = $_POST['search'];
    $tbl = "tbl_user";
    $conCount = "id>0";
    if($searchOpt==0){   
        $postData = $db->getData($tbl,"*","id>0","id DESC",$s,$e);
    }else{
        $searchText= $_POST['searchText'];
        $searchFld = explode("-", $_POST['searchFld']);
        if($searchFld[1]==0){
            $postData = $db->getData($tbl,"*","".$searchFld[0]." ='$searchText'","id DESC",$s,$e);
            $conCount = $searchFld[0]." ='$searchText'";
        }else{
            $postData = $db->getData($tbl,"*","".$searchFld[0]." LIKE '%$searchText%'","id DESC",$s,$e);
            $conCount = $searchFld[0]." LIKE '%$searchText%'";
        } 
    }
    $rowCount = $db->countData($tbl,$conCount);
    $data = array();
    if($postData != 0){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "u_name" => $row[1],
                "u_email" => $row[2],
                // "u_pass" => $row[3],
                "u_type" => $row[4],
                "u_ip" => $row[5],
                "code" => $row[6],
                "status" => $row[7],
                "timelogin" => $row[8],
                "img" => $row[9],
                "total" => $rowCount,
            );
        }
    }
    echo json_encode($data);
?>
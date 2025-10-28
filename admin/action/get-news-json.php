<?php 
    // $cn = new mysqli("localhost","root","","db_sabay");
    // $cn -> set_charset("utf8");
    include ('db/db.php');
    $db = new Db;
    $s = $_POST['s'];
    $e = $_POST['e'];
    $searchOpt = $_POST['search'];
    $tbl= "tbl_news";
    $conCount = "id>0";
    // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_news";
    if($searchOpt==0){
        // $sql = "SELECT * FROM tbl_news ORDER BY id DESC LIMIT $s,$e"; 
        $sql = "SELECT tbl_news.* ,tbl_menu.title FROM tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id ORDER BY tbl_news.id DESC LIMIT $s,$e";   
        $postData = $db->getData("tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id",
                                "tbl_news.* ,tbl_menu.title","tbl_news.id>0","tbl_news.id DESC",$s,$e);
    }else{
        $searchText= $_POST['searchText'];
        $searchFld = explode("-", $_POST['searchFld']);
        $tblVal = $searchFld[2];
        if($tblVal==1){
            $tblName = "tbl_news";
        }else if($tblVal==2){
            $tblName = "tbl_menu";
        }
        if($searchFld[1]==0){
            // $sql = "SELECT tbl_news.* ,tbl_menu.title FROM tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id 
            // WHERE ".$tblName.".".$searchFld[0]." ='$searchText' ORDER BY tbl_news.id DESC LIMIT $s,$e";
            $tblJoin = "tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id";
            $fld = "tbl_news.* ,tbl_menu.title";
            $con = "".$tblName.".".$searchFld[0]." ='$searchText'";
            $od = "tbl_news.id DESC";
            $postData = $db-> getData($tblJoin,$fld,$con,$od,$s,$e);
            // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_news WHERE ".$searchFld[0]." ='$searchText'" ;
            $conCount = "".$searchFld[0]." ='$searchText'";
        }else{
            // $sql = "SELECT tbl_news.* ,tbl_menu.title FROM tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id 
            // WHERE ".$tblName.".".$searchFld[0]." LIKE '%$searchText%' ORDER BY id DESC LIMIT $s,$e";
            $tblJoin = "tbl_news INNER JOIN tbl_menu ON tbl_news.mid = tbl_menu.id";
            $fld = "tbl_news.* ,tbl_menu.title";
            $con = "".$tblName.".".$searchFld[0]." LIKE '%$searchText%'";
            $od = "id DESC";
            $postData = $db-> getData($tblJoin,$fld,$con,$od,$s,$e);
            // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_news INNER JOIN tbl_menu ON tbl_menu.id = tbl_news.mid
            // WHERE ".$tblName.".".$searchFld[0]." LIKE '%$searchText%'";
            $conCount = "".$tblName.".".$searchFld[0]." LIKE '%$searchText%'";
        } 
    }
    // $rsCount = $cn->query($sqlCount);
    // $rowCount = $rsCount->fetch_array(); 
    // $rs = $cn->query($sql);

    $rowCount = $db->countData($tbl,$conCount);
    $data = array();
    if($postData != 0){
        foreach($postData as $row){
            $data[] = array(
                "id" => $row[0],
                "date_post" => $row[7],
                "mid" => $row[11],
                "title" => $row[2],
                "img" => $row[4],
                "od" => $row[6],
                "click" => $row[8],
                "uid" => $row[5],
                "status" => $row[10],
                "total" => $rowCount,
            );
        }
    }
    
    
    
    // $data = array();
    // while($row = $rs->fetch_array()){
    //     $data[] = array(
    //         "id" => $row[0],
    //         "date_post" => $row[7],
    //         "mid" => $row[11],
    //         "title" => $row[2],
    //         "img" => $row[4],
    //         "od" => $row[6],
    //         "click" => $row[8],
    //         "uid" => $row[5],
    //         "status" => $row[10],
    //         "total" => $rowCount,
    //     );
    // }
    echo json_encode($data);
?>
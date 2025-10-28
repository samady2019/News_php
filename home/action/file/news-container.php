<div class="col-xl-9 news-container">
    <?php 
        // $sql = "SELECT id, date_post, title, img, detail, mid FROM tbl_news WHERE status = 1 ORDER BY id DESC LIMIT 0,$e";
        $tbl = "tbl_news";
        $fld = "id, date_post, title, img, detail, mid,name_link";
        $con = "status = 1";
        $od = "id DESC";
        
        if($mid>0){
        // $sql = "SELECT id, date_post, title, img, detail, mid FROM tbl_news WHERE status = 1 && mid = $mid ORDER BY id DESC LIMIT 0,$e";
        $con = "status = 1 && mid = $mid";
        }
        $postData = $db->getData($tbl,$fld,$con,$od,0,$e);
        if($postData != 0){
            foreach($postData as $row){
                ?>
                    <a class="news-box" href="<?php echo $BASE_URL; ?><?php echo $row[5]; ?>/<?php echo $row[6];?>">
                        <div class="img-box">
                            <img src="<?php echo $BASE_URL ?>admin/img/<?php echo $row[3]; ?>" alt="">
                        </div>
                        <div class="txt-box">
                            <h1><?php echo $row[2]; ?></h1>
                            <h1><?php echo $row[0]; ?></h1>
                            <p>
                                <?php 
                                    echo mb_substr(strip_tags($row[4]),0,200,'utf8'); 
                                ?>
                            </p>
                            <span>
                                នៅវេលាថ្ងៃទី ៖ 
                                <?php 
                                
                                // echo $row[1]; 
                                $newDate = date("d-m-Y",strtotime($row[1]));
                                $newTime = date("H:iA",strtotime($row[1]));
                                echo $db->get_post_date($newTime,$newDate);
                                ?>
                            </span>
                        </div>
                    </a>
                <?php
            }
        }
    ?>
    <?php 
        if($numData>0){
            ?>
            <div id="btnMore">
                More...
            </div>
            <?php
        }
    ?>
</div>
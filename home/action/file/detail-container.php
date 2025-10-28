<div class="col-xl-9 detail-container">
    <?php 
        // $sql ="UPDATE tbl_news SET click = click+1 WHERE id = $newid";
        // $rs = $db->cn->query($sql);

        $db->updData("tbl_news","click = click+1","name_link = '$newid'");

        // $sql ="SELECT title, detail FROM tbl_news WHERE id = $newid";
        // $rs = $db->cn->query($sql);
        // $row = $rs->fetch_array();

        $postData = $db->getCurrentData("tbl_news"," title, detail","name_link = '$newid'");
        if($postData != 0){
            ?>
                <h1><?php echo $postData[0]; ?></h1>
                
                <!-- <div class="fb-share-button" data-href="<?php echo $fbUrl;?>" data-layout="" data-size=""><a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fdevelopers.facebook.com%2Fdocs%2Fplugins%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Share</a></div> -->
                <!-- ShareThis BEGIN --><div class="sharethis-inline-share-buttons"><?php echo $fbUrl;?></div><!-- ShareThis END --><br>
                <?php echo $postData[1]; ?>
                
                
            <?php
        }
    ?>
    
</div>
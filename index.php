<?php 
    include('admin/action/db/db.php');
    include('_config_inc.php');
    $BASE_PATH = BASE_PATH;
    $BASE_URL = BASE_URL;
    $fbUrl = $BASE_URL;
    $fbTitle = "Rean Web";
    $fbImg = $BASE_URL.'home/img/3c3560d96ed541b4057416aff4bf85d8-12-768x448.jpg';
    $db = new Db;
    $e = 3;
    $mid = 0;
    $tbl= "tbl_news";
    $con = "status = 1";
    // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_news WHERE status =1";
    if(isset($_GET['mid'])){
        $mid = $_GET['mid'];
        // $sqlCount = "SELECT COUNT(*) AS total FROM tbl_news WHERE status =1 && mid=$mid";
        $con = "status =1 && mid=$mid";
    }
    if(isset($_GET['newid'])){
        $nid = $_GET['newid'];
        $postData = $db->getCurrentData("tbl_news","title, img","name_link = '$nid'");
        $fbUrl = $BASE_URL.$mid.'/'.$nid;
        $fbTitle = $postData[0];
        $fbImg = $BASE_URL.'admin/img/'.$postData[1];
    }

    // $rsCount = $db->cn->query($sqlCount);
    // $totalCount = $rsCount->fetch_array();
    $totalCount = $db->countData($tbl,$con);
    $numData = $totalCount - $e;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samady-Website</title>
    <link rel="shortcut icon" type="x-icon" href="home/img/samady.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@100&family=Koulen&display=swap" rel="stylesheet">
    

    <meta property="og:url"           content="<?php echo $fbUrl; ?>" />
    <meta property="og:type"          content="website" />
    <meta property="og:title"         content="<?php echo $fbTitle; ?>" />
    <!-- <meta property="og:description"   content="Your description" /> -->
    <meta property="og:image"         content="<?php echo $fbImg; ?>" />

    <!-- <meta property="og:title" content="Join the best company in the world!" />
    <meta property="og:url" content="http://www.sharethis.com" />
    <meta property="og:image" content="http://sharethis.com/images/logo.jpg" />
    <meta property="og:site_name" content="ShareThis" /> -->
    
    <link rel="stylesheet" href="<?php echo $BASE_URL ?>home/style/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $BASE_URL ?>home/style/style1.css">
    <script src="<?php echo $BASE_URL ?>home/js/jquery-3.6.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>

    <script src="home/icomoon/demo-files/demo.js"></script>
    <link rel="stylesheet" href="home/icomoon/style.css">
</head>
<body>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v17.0" nonce="v9WXaSWJ"></script>
<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=64a4d39ad2ddeb0019614a93&product=inline-share-buttons' async='async'></script>
    <div class="container-fluid bar1 fixed-top">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 menu-bar">
                    <ul>
                        <li>
                            <?php 
                            $active = '';
                                if($mid==0){
                                    $active = 'active';
                                }
                            ?>
                            <a class="<?php echo $active; ?>" href="<?php echo $BASE_URL ?>">
                                <span style="font-size: 25px;" class="icon-samady" ></span>
                            </a>
                        </li>
                        <?php 
                            // $sql = "SELECT * FROM tbl_menu WHERE status = 1 ORDER BY od ASC";
                            // $rs = $db->cn->query($sql);
                            $postData = $db->getData("tbl_menu","*","status=1","od ASC",0,5);
                            if($postData != 0){
                                foreach($postData as $row){
                                    if($row[0] == $mid){
                                        $active = 'active';
                                    }else{
                                        $active = '';
                                    }
                                ?>
                                    <li>
                                        <a class="<?php echo $active; ?>" href="<?php echo $BASE_URL ?><?php echo $row[0]; ?>"><?php echo $row[1]; ?></a>
                                    </li>
                                <?php
                                }
                            }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row mb-3">
            <?php 
            if(isset($_GET['newid'])){
                $newid = $_GET['newid'];
                include($BASE_PATH.'home/action/file/detail-container.php');
            }else{
                include($BASE_PATH.'home/action/file/news-container.php'); 
            }
            
            ?>
            <div class="col-xl-3 ads3">
            <!-- echo BASE_PATH;
                    echo BASE_URL; -->
                <ul>
                <li style="margin-bottom: 10px;">
                <div class="fb-page" data-href="https://www.facebook.com/profile.php?id=100080716730055" data-width="" data-height="" data-small-header="false" data-adapt-container-width="false" data-hide-cover="false" data-show-facepile="false"><blockquote cite="https://www.facebook.com/facebook" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/facebook"></a></blockquote></div>
                </li>
                <?php 
                    
                    $postData = $db->getData("tbl_ads","*","status=1","id DESC ",0,20);
                    if($postData != '0'){
                        foreach($postData as $val){
                            if($val[2] == '2'){
                                ?>
                                    <li>
                                        <?php echo $val[1]; ?>
                                        
                                    </li>
                                <?php
                            }else{
                            ?>
                            <?php if(isset($_GET['newid'])){?>
                            <li>
                                <a href="<?php echo $val[1]; ?>" target="_blank">
                                    <img src="../admin/img/<?php echo $val[3]; ?>" alt="">  
                               </a>
                            </li>
                            <?php
                            }else{?>
                            <li>
                                <a href="<?php echo $val[1]; ?>" target="_blank">
                                    <img src="admin/img/<?php echo $val[3]; ?>" alt="">  
                               </a>
                            </li>
                            <?php
                            }
                            ?>
                            <?php
                            }
                        }
                        
                    }
                ?>
            </ul>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    var e = <?php echo $e; ?>;
    var totalData = <?php echo $totalCount - $e; ?>;
    var mid = <?php echo $mid; ?>;
    var baseUrl = "<?php echo $BASE_URL; ?>";
</script>
<script>
    $(document).ready(function(){
            var s = 0;
            var e = <?php echo $e; ?>;
        $('#btnMore').click(function(){
            var ethis = $(this);
            s = s + e;
            $.ajax({
                url : 'home/action/get-more.php',
                type : 'POST',
                data : {s:s,e:e,mid:mid} ,
                cache : false,
                dataType : "json",
                beforeSend :function(){
                    ethis.html("<i class='fa fa-spinner fa-spin'></i> Wait...");
                    ethis.css({"pointer-events":"none"});
                },
                success : function(data){
                   
                    var txt = '';
                    for(i in data){
                        txt+=`
                        <a class="news-box"  href="${baseUrl}${data[i]['mid']}/${data[i]['name_link']}">
                            <div class="img-box">
                                <img src="admin/img/${data[i]['img']}" alt="">
                            </div>
                            <div class="txt-box">
                                <h1>${data[i]['title']}</h1>
                                <h1>${data[i]['id']}</h1>
                                <p>
                                    ${data[i]['detail']}
                                </p>
                                <span>នៅវេលាថ្ងៃទី ៖ ${data[i]['date_post']}</span>
                            </div>
                        </a>
                        `;
                    }
                    ethis.before(txt);
                    totalData = totalData - e;
                    if(totalData<=0){
                        ethis.hide();
                        return;
                    }
                    ethis.html("More...");
                    ethis.css({"pointer-events":"auto"});
                    
                }
            });
        });
    });
</script>
<script>
$(document).ready(function() {
  $.ajaxSetup({ cache: true });
  $.getScript('https://connect.facebook.net/en_US/sdk.js', function(){
    FB.init({
      appId: '{your-app-id}',
      version: 'v2.7' // or v2.1, v2.2, v2.3, ...
    });     
    $('#loginbutton,#feedbutton').removeAttr('disabled');
    FB.getLoginStatus(updateStatusCallback);
  });
});
</script>
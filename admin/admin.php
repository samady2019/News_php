<?php
     session_start();
     include('action/db/db.php');
     $db = new Db;
    
     if( !isset($_SESSION['login']) || $_SESSION['login'] == false ){
         header('Location: http://localhost/php24/p2/');
     }

     $ip= $_SERVER['REMOTE_ADDR'];
     $umail = $_SESSION['uemail'];

     $post_data = $db->getCurrentData("tbl_user","*","u_email='$umail'");
     
     if($post_data == '0'){
            header('Location: http://localhost/Samady-Website%e2%80%8b/admin/');
     }else{
         if($ip != $post_data[5]){
             header('Location: http://localhost/Samady-Website%e2%80%8b/admin/');
         }
     }
     $uid = $post_data[0];
     $uname= $post_data[1];
     $utype =$post_data[4];
     $img = $post_data[9];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samady</title>
    <link rel="shortcut icon" type="x-icon" href="../home/img/samady.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@100&family=Koulen&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="dist/toastr/toastr.min.css">
    <link rel="stylesheet" href="css/fontawesome.min.css">
    <link rel="stylesheet" href="css/bootstrap-4.min.css">
    <script src="js/tinymce/js/tinymce/tinymce.min.js"></script>
     
    <script src="js/jquery-3.6.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>

    <link rel="stylesheet" href="../home/icomoon/style.css">
    <script src="../home/icomoon/demo-files/demo.js"></script>
</head>
<script> 
    var uid = <?php echo $uid; ?>
</script>
<body>
    <!-- bar1 -->
    <div class="bar1 fixed-top">
        <div class="btn-meun">
            <!-- <span style="font-size: 25px;" class="icon-samady" ></span> -->
        </div>
        <div class="h-title">
            Samady
        </div>
        <div class="h-user">
            
            <ul>
                <li>
                <img src="img/<?php echo $img; ?>" alt="">&nbsp;
                    <?php echo $uname; ?>

                </li>
                <li>
                    <a href="action/logout.php">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- end bar1 -->

    <!-- left-menu -->
    <div class="left-menu">
        <ul>
            <li>
            
                <a href=""><i class="fa-solid fa-user-gear"></i><br>System</a>
                <ul class="sub-menu">
                    <li data-opt='4'>
                        <a><i class="fa-solid fa-user-plus"></i> User</a> 
                    </li>
                    <li data-opt='5'>
                    <a><i class="fa-solid fa-user-shield"></i> Permission</a>
                    </li>
                </ul>
            </li>
            <li>
                <a><i class="fa-solid fa-cart-shopping"></i><br>Items</a>
                <ul class="sub-menu">
                    <li data-opt='1'>
                        <a><i class="fa-solid fa-layer-group"></i> Meun</a>
                    </li>
                    <li data-opt='2'>
                        <a><i class="fa-solid fa-square-plus"></i> News</a>
                    </li>
                    <li data-opt='3'>
                        <a><i class="fa-regular fa-credit-card"></i> ads
                    </li>
                </ul>
            </li>
        </ul>
    </div>
    <!-- end left-menu -->

    <!-- container bar2 -->
    <div class="container">
        <div class="bar2">
        <ul>
            <li class="btn btn-add" id="btn-add">
                    <i class="fas fa-plus"></i> Add
            </li>
        </ul>
        <ul>
            <li class="search-box">
                <input type="text"​ name="txt-search-text" id="txt-search-text">
                <select name="" id="txt-search-field">
                    <option value="0">Search Field Name</option>
                </select>
                <div class="btnSearch">
                    <i class="fas fa-search"></i>
                </div>
            </li>
        </ul>
        <ul>
                <select name="txtLimit" class="btn" id="txtLimit">
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="30">30</option>
                </select>
            <li class="btn btn2 btnBack">
                <i class="fa-solid fa-angle-left"></i>
            </li>
            <li class="btn">
            <span id="curPage">1</span> / <span id="totalPage">0</span> of <span id="totalData">0</span>
            </li>
            <li class="btn btn2 btnNext">
                <i class="fa-solid fa-angle-right"></i>
            </li>
        </ul>
        </div>
        <table class="tblData">
        </table>
    </div>
    <!-- end container bar2 -->
</body>
<script src="js/jquery-3.6.1.min.js"></script>
<script src="js/jquery-3.6.1.js"></script>
<script src="dist/toastr/toastr.min.js"></script>
<script>
    $(document).ready(function(){
        var body = $('body');
        var popup = "<div class='popup'></div>";
        var loading = "<div class ='loading'></div>";
        var tblData = $('.tblData');
        var frmOpt;
        var frm = {"1":"frm-menu2.php",
                    "2":"frm-news.php",
                    "3":"frm-ads.php",
                    "4":"frm-user.php"};

        var waiting = "<div class ='waiting'>"+
                            "<h1><i class='fa fa-spinner fa-spin'></i> Loading</h1>"+
                        "</div>";
        var btnEdit = "<input type='button' value='Edit' class='btnEdit'>";
        var trInd;
        var s = 0;
        var e = $('#txtLimit').val();
        var totalData = $('#totalData');
        var totalPage = $('#totalPage');
        var curPage = $('#curPage');
        var searchOpt = 0;
        var searchText = $('#txt-search-text');
        var searchFld = $('#txt-search-field');
        var searchField = [ 
            {},
            {"id-0":"ID","title-1":"Name","status-0":"Status"},
            {"id-0-1":"ID","title-1-2":"Menu","title-1-1":"Name","detail-1-1":"Detail","status-0-1":"Status"},
        ];
        var btnPermission = "<a class='btn-permission'><i class='fa-solid fa-user-gear'>&nbsp</i></a>";
        
        //add form
        $('#btn-add').click(function(){ 
            body.append(popup);
            $(".popup").load("frm/"+frm[frmOpt], function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
            getAutoId()
            if(frmOpt==2){
                calleditor();
            }
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        });
        //left-Menu
        $('.left-menu').on('click','.sub-menu li',function(){
            searchOpt = 0;
            var eThis = $(this);
            frmOpt = eThis.data('opt'); 
            $('.bar2').show();
            var title = eThis.find('a').text(); 
            $('.h-title').text(title);
            if(frmOpt==1){
                getMenu();
            }else if(frmOpt==2){
                getNew();
            }else if(frmOpt==3){
                getAds();
            }else if(frmOpt==4){
                getUser();
            }
            //Filter Value
            var txt = "<option value='0'>Search Field Name</option>";
            for(i in searchField[frmOpt]){
                // txt +="<option value='+i+'>"+searchField[0][i]+"</option>";
                txt +=`<option value=${i}>${searchField[frmOpt][i]}</option>`;
            }
            $('#txt-search-field').html(txt);
        });
        //Close Form
        body.on('click','.frm .btn-close-frm',function(){
            $('.popup').remove();
            
        });
        //Search Feild
        $('.btnSearch').click(function(){
            s=0;
            searchOpt =1;
            if(frmOpt==1){
                getMenu();
            }else if(frmOpt==2){
                getNew();
            }else if(frmOpt==3){
                getAds();
            }

        });
        //get autoID
        function getAutoId(){
            // body.find('.frm #txt-id').val(5);
            $.ajax({
            url : 'action/get-id.php',
            type : 'POST',
            data : {'frm':frmOpt} ,
            cache : false,
            dataType : "json",
            beforeSend :function(){
            },
            success : function(data){
                body.find('.frm #txt-id').val(parseInt(data.id) + 1);
                body.find('.frm #txt-od').val(parseInt(data.id) + 1);
            }
         });
        }
        //save data
         body.on('click','.frm .btn-post',function(){
            var eThis = $(this);
            if(frmOpt==1){
                saveMenu(eThis);
            }else if(frmOpt==2){
                saveNews(eThis);
            }
            else if(frmOpt==3){
                saveAds(eThis);
            }
            else if(frmOpt==4){
                saveUser(eThis);
            }
        });
        //save menu
        function saveMenu(eThis){
            tinymce.triggerSave();
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var title = Parent.find('#txt-title');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var file = Parent.find('#txt-file');
            var photo = Parent.find('#txt-photo');
            var array = Object.values(photo);
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            if(title.val()==''){
                alert("Please input title");
                title.focus();
                return;
            }
            $.ajax({
            url : 'action/save-menu.php',
            type : 'POST',
            data : frm_data ,
            contentType : false,
            cache : false,
            processData : false,
            dataType : "json",
            beforeSend :function(){
                eThis.html("<i class='fa fa-spinner fa-spin'></i> wait...");
                eThis.css({"pointer-events": "none"});
            },
            success : function(data){
                eThis.html("<i class='fa fa-save'></i> Save");
                eThis.css({"pointer-events": "auto"});  
                if(data.dpl == true){
                    title.focus();
                    error();
                    return;
                }
                if(data.edit==false){
                    var tr = "<tr>"+
                        "<td>"+data.id+"</td>"+ 
                        "<td>"+title.val()+"</td>"+
                        "<td><img width ='50' height='50' alt="+photo.val()+" src=img/"+photo.val()+"></td>"+
                        "<td>"+od.val()+"</td>"+
                        "<td>"+status.val()+"</td>"+
                        "<td>"+btnEdit+"</td>"+
                        "<td>"+array.val()+"</td>"+
                        "</tr>"
                    tblData.find('tr:eq(0)').after(tr);
                    title.val('');
                    id.val(data.id+1);
                    od.val(data.id+1);
                    file.val('');
                    photo.val('');
                    imgBox.css({"background-image":"url(img/icon/Picture.png)"});
                    title.focus();
                    success();
                }else{
                    tblData.find("tr:eq("+trInd+") td:eq(1)").text(title.val());
                    tblData.find("tr:eq("+trInd+") td:eq(2) img").attr("src","img/"+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(2) img").attr("alt",""+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(3)").text(od.val());
                    tblData.find("tr:eq("+trInd+") td:eq(4)").text(status.val());
                    tblData.find('tr:eq('+trInd+')').addClass("bg");    
                    update();
                    $('.popup').remove();
                }    
            }
         });
        } 
        //get menu-json
        function getMenu(){
            var th = "<tr> "+
            "<th width='50' height='50'>ID</th>"+
            "<th>Title</th>"+
            "<th width='50' height='50' h>Picture</th>"+
            "<th width='50' height='50'>Oder</th>"+
            "<th width='50' height='50'>Status</th>"+
            "<th width='50' height='50'>Action</th>"+
            "<th width='50' height='50'>Text</th>"+
            "</tr>";
            var txt = "";
            $.ajax({
            url : 'action/get-menu-json.php', 
            type : 'POST',
            data : {'s':s,'e':e,'search':searchOpt,'searchText':searchText.val(),'searchFld':searchFld.val()},
            // contentType : false,
            cache : false,
            // processData : false,
            dataType : "json",
            beforeSend :function(){
                body.append(waiting); 
            },
            success : function(data){
                if(data.length==0){
                        $('.waiting').remove();
                        tblData.html(th);
                        // return;
                    }
                totalData.text(data[0]['total']);
                totalPage.text(Math.ceil(data[0]['total'] /e ));
                for (i in data){
                    var img = data[i]['img'].split(" ");
                    // alert(img[1]);
                    txt+="<tr> "+
                            "<td>"+data[i]['id']+"</td>"+
                            "<td>"+data[i]['title'] +"</td>"+
                            "<td><img width='50' height='50' alt="+img[0]+" src=img/"+img[0]+"></td>"+
                            "<td>"+data[i]['od']+"</td>"+  
                            // "<td>"+data[i]['name_link']+"</td>"+
                            "<td>"+data[i]['status']+"</td>"+
                            "<td>"+btnEdit+"</td>"+
                            "<td>"+data[i]['img']+"</td>"+
                        "</tr>";
                }
                    $('.waiting').remove();
                    tblData.html(th+txt);
            }
            
         });
        }
        //get edit data
        body.on("click",".tblData tr td .btnEdit",function(){
            var eThis = $(this);
            if(frmOpt==1){
                getEditMenu(eThis);
            }else if(frmOpt==2){
                getEditNews(eThis);
            }else if(frmOpt==3){
                getEditAds(eThis);
            }else if(frmOpt==4){
                getEditUser(eThis);
            }
        });
        //get edit menu
        function getEditMenu(eThis){
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var title = Parent.find('td:eq(1)').text();
            // var img = Parent.find('td:eq(2) img').attr('alt');
            var od = Parent.find('td:eq(3)').text();
            var status = Parent.find('td:eq(4)').text();
            var img = Parent.find('td:eq(6)').text();
            alert(img);
            var imgList = img.split(" ");
            trInd = Parent.index();
            body.append(popup);
            $(".popup").load("frm/"+frm[frmOpt], function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
            body.find(".frm #txt-edit-id").val(id);
            body.find(".frm #txt-id").val(id);
            body.find(".frm #txt-title").val(title);
            // body.find(".frm #txt-img-name").val(img);
            body.find(".frm #txt-od").val(od);
            body.find(".frm #txt-status").val(status);
            // body.find(".frm .img-box").css({"background-image":"url('img/"+img+"')"});
            imgList.forEach((e,i)=>{
                body.find(".frm .img-box2").eq(i).css({"background-image":"url('img/"+e+"')"});
                body.find(".frm .txt-photo").eq(i).val(e);
            });
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //tbl_news------------------------------------------
        //save new
        function saveNews(eThis){
            tinymce.triggerSave();
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var menu = Parent.find('#txt-menu');
            var title = Parent.find('#txt-title');
            var od = Parent.find('#txt-od');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var file = Parent.find('#txt-file');
            var photo = Parent.find('#txt-img-name');
            var des = Parent.find('#txt-des');
            if(title.val()==''){
                alert("Please input title");
                title.focus();
                return;
            }
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            frm_data.append('uid',uid);
            $.ajax({
            url : 'action/save-news.php',
            type : 'POST',
            data : frm_data ,
            contentType : false,
            cache : false,
            processData : false,
            dataType : "json",
            beforeSend :function(){
                eThis.html("<i class='fa fa-spinner fa-spin'></i> wait...");
                eThis.css({"pointer-events": "none"});
            },
            success : function(data){
                if(data.dpl == true){
                    title.focus();
                    error();
                    return;
                }
                if(data.edit==false){
                var tr = "<tr>"+
                    "<td>"+data.id+"</td>"+ 
                    "<td>"+data.datePost+"</td>"+
                    "<td>"+menu.find("option:selected").text()+"</td>"+
                    "<td>"+title.val()+"</td>"+
                    "<td><img width ='50' height='50' alt="+photo.val()+" src=img/"+photo.val()+"></td>"+
                    "<td>"+od.val()+"</td>"+
                    "<td>0</td>"+
                    "<td>1</td>"+
                    "<td>"+status.val()+"</td>"+
                    "<td>"+btnEdit+"</td>"+
                    "</tr>"
                tblData.find('tr:eq(0)').after(tr);
                title.val('');
                menu.val('');
                id.val(data.id+1);
                od.val(data.id+1);
                file.val('');
                tinyMCE.activeEditor.setContent('');
                photo.val('');
                des.val('');
                imgBox.css({"background-image":"url(img/icon/Picture.png)"});
                title.focus();
                success();
            }else{
                tblData.find("tr:eq("+trInd+") td:eq(2)").text(menu.find("option:selected").text());
                tblData.find("tr:eq("+trInd+") td:eq(3)").text(title.val());
                // tblData.find("tr:eq("+trInd+") td:eq(3)").text(des.val());
                tblData.find("tr:eq("+trInd+") td:eq(4) img").attr("src","img/"+photo.val()+"");
                tblData.find("tr:eq("+trInd+") td:eq(4) img").attr("alt",""+photo.val()+"");
                tblData.find("tr:eq("+trInd+") td:eq(5)").text(od.val());
                tblData.find("tr:eq("+trInd+") td:eq(8)").text(status.val());

                tblData.find('tr:eq('+trInd+')').addClass("bg");
                update();
                $('.popup').remove();
            }
                eThis.html("<i class='fa fa-save'></i> Save");
                eThis.css({"pointer-events": "auto"});
            }
         });
         
        } 
        //get new
        function getNew(){ 
            var txt = "";
            var th =    `<tr> 
                        <th width="20">ID</th>
                        <th width="50">Post Date</th>
                        <th width="80">Meun</th>
                        <th width="400">Title</th>
                        <th width="50">Photo</th>
                        <th width="20">OD</th>
                        <th width="20">Click</th> 
                        <th width="20">UID</th>
                        <th width="20">Status</th>
                        <th width="20">Action</th>
                        </tr>`;       
            $.ajax({
                url : 'action/get-news-json.php', 
                type : 'POST',
                data : {'s':s,'e':e,'search':searchOpt,'searchText':searchText.val(),'searchFld':searchFld.val()},
                // contentType : false,
                cache : false,
                // processData : false,
                dataType : "json",
                beforeSend :function(){
                    body.append(waiting); 
                },
                success : function(data){
                    if(data.length==0){
                        $('.waiting').remove();
                        tblData.html(th);
                        return;
                    }
                    for (i in data){
                        totalData.text(data[0]['total']);
                        totalPage.text(Math.ceil(data[0]['total'] /e ));
                        txt+="<tr> "+
                                "<td>"+data[i]['id']+"</td>"+
                                "<td>"+data[i]['date_post'] +"</td>"+
                                "<td>"+data[i]['mid']+"</td>"+
                                "<td>"+data[i]['title'] +"</td>"+
                                "<td><img width='50' height='50' alt="+data[i]['img']+" src=img/"+data[i]['img']+"></td>"+
                                "<td>"+data[i]['od']+"</td>"+ 
                                "<td>"+data[i]['click']+"</td>"+  
                                "<td>"+data[i]['uid']+"</td>"+
                                "<td>"+data[i]['status']+"</td>"+
                                "<td>"+btnEdit+"</td>"+
                            "</tr>";
                    }
                    tblData.html(th+txt);
                    $('.waiting').remove();
                }
                
            });
        }
        //get edit News
        function getEditNews(eThis){
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            trInd = Parent.index();
            body.append(popup);
            $(".popup").load("frm/"+frm[frmOpt], function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
            body.find(".frm #txt-edit-id").val(id);
            $.ajax({
                url : 'action/get-news-edit.php',
                type : 'POST',
                data : {'id':id} ,
                // contentType : false,
                cache : false,
                // processData : false,
                dataType : "json",
                beforeSend :function(){
                    body.append(waiting); 
                },
                success : function(data){
                    body.find(".frm #txt-id").val(id);
                    body.find(".frm #txt-title").val(data.title);
                    body.find(".frm #txt-menu").val(data.mid);
                    body.find(".frm #txt-des").val(data.detail);
                    body.find(".frm #txt-od").val(data.od);
                    body.find(".frm #txt-status").val(data.status);
                    body.find(".frm #txt-img-name").val(data.img);
                    body.find(".frm .img-box").css({"background-image":"url('img/"+data.img+"')"});
                    calleditor();
                    $('.waiting').remove();
                }
            });
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //tbl_ads------------------------------------------
        //save ads
        function saveAds(eThis){
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var url = Parent.find('#txt-url');
            var type = Parent.find('#txt-type');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var file = Parent.find('#txt-file');
            var photo = Parent.find('#txt-img-name');
            if(url.val()==''){
                alert("Please input Url");
                url.focus();
                return;
            }
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
            url : 'action/save-ads.php',
            type : 'POST', 
            data : frm_data ,
            contentType : false,
            cache : false,
            processData : false,
            dataType : "json",
            beforeSend :function(){
                eThis.html("<i class='fa fa-spinner fa-spin'></i> wait...");
                eThis.css({"pointer-events": "none"});
            },
            success : function(data){
                eThis.html("<i class='fa fa-save'></i> Save");
                eThis.css({"pointer-events": "auto"});
                if(data.dpl == true){
                    url.focus();
                    error();
                    return;
                }
                if(data.edit==false){
                var tr = "<tr>"+
                    "<td>"+data.id+"</td>"+ 
                    "<td>"+url.val()+"</td>"+
                    "<td>"+type.val()+"</td>"+
                    "<td>"+status.val()+"</td>"+
                    "<td><img width ='50' height='50' alt="+photo.val()+" src=img/"+photo.val()+"></td>"+
                    "<td>"+btnEdit+"</td>"+
                    "</tr>"
                tblData.find('tr:eq(0)').after(tr);
                url.val('');
                id.val(data.id+1);
                file.val('');
                photo.val('');
                imgBox.css({"background-image":"url(img/icon/Picture.png)"});
                url.focus();
                success();
            }else{
                    tblData.find("tr:eq("+trInd+") td:eq(1)").text(url.val());
                    tblData.find("tr:eq("+trInd+") td:eq(4) img").attr("src","img/"+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(4) img").attr("alt",""+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(2)").text(type.val());
                    tblData.find("tr:eq("+trInd+") td:eq(3)").text(status.val());
                    tblData.find('tr:eq('+trInd+')').addClass("bg");
                    update();
                    $('.popup').remove();
                } 
            }
         });
        } 
        //get new
        function getAds(){ 
            var txt = "";
            var th =    `<tr> 
                        <th width="10">ID</th>
                        <th width="300">Url</th>
                        <th width="5">Type</th>
                        <th width="5">Status</th> 
                        <th width="10">Picture</th>
                        <th width="10">Action</th>
                        </tr>`; 
                        tblData.html(th);      
            $.ajax({
                url : 'action/get-ads-json.php', 
                type : 'POST',
                data : {'s':s,'e':e,'search':searchOpt,'searchText':searchText.val(),'searchFld':searchFld.val()},
                cache : false,
                dataType : "json",
                beforeSend :function(){
                    
                    // body.append(waiting); 
                },
                success : function(data){
                    if(data.length==0){
                        $('.waiting').remove();
                        tblData.html(th);
                        return;
                    }
                    for (i in data){
                        totalData.text(data[0]['total']);
                        totalPage.text(Math.ceil(data[0]['total'] /e ));
                        txt+="<tr> "+
                                "<td>"+data[i]['id']+"</td>"+
                                "<td>"+data[i]['url'] +"</td>"+
                                "<td>"+data[i]['type']+"</td>"+ 
                                "<td>"+data[i]['status']+"</td>"+
                                "<td><img width='50' height='50' alt="+data[i]['img']+" src=img/"+data[i]['img']+"></td>"+
                                "<td>"+btnEdit+"</td>"+
                            "</tr>";
                    }
                        tblData.html(th+txt);
                        $('.waiting').remove();
                }
                
            });
        }
        //get edit News
        function getEditAds(eThis){
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var url = Parent.find('td:eq(1)').text();
            var type = Parent.find('td:eq(2)').text();
            var status = Parent.find('td:eq(4)').text();
            var img = Parent.find('td:eq(3) img').attr('alt');
            trInd = Parent.index();
            body.append(popup);
            $(".popup").load("frm/"+frm[frmOpt], function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
            body.find(".frm #txt-edit-id").val(id);
            $.ajax({
                url : 'action/get-ads-edit.php',
                type : 'POST',
                data : {'id':id} ,
                // contentType : false,
                cache : false,
                // processData : false,
                dataType : "json",
                beforeSend :function(){
                    body.append(waiting); 
                },
                success : function(data){
                    body.find(".frm #txt-id").val(id);
                    body.find(".frm #txt-url").val(data.url);
                    body.find(".frm #txt-type").val(data.type);
                    body.find(".frm #txt-status").val(data.status);
                    body.find(".frm #txt-img-name").val(data.img);
                    body.find(".frm .img-box").css({"background-image":"url('img/"+data.img+"')"});
                    $('.waiting').remove();
                }
            });
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //tbl_user------------------------------------------
        //save user
        function saveUser(eThis){
            var Parent = eThis.parents('.frm');
            var id = Parent.find('#txt-id');
            var name = Parent.find('#txt-name');
            var email = Parent.find('#txt-email');
            var pass = Parent.find('#txt-password');
            var u_type = Parent.find('#txt-u-type');
            var status = Parent.find('#txt-status');
            var imgBox = Parent.find('.img-box');
            var file = Parent.find('#txt-file');
            var photo = Parent.find('#txt-img-name');
            if(name.val()==''){
                alert("Please input Url");
                name.focus();
                return;
            }
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
            url : 'action/save-user.php',
            type : 'POST', 
            data : frm_data ,
            contentType : false,
            cache : false,
            processData : false,
            dataType : "json",
            beforeSend :function(){
                eThis.html("<i class='fa fa-spinner fa-spin'></i> wait...");
                eThis.css({"pointer-events": "none"});
            },
            success : function(data){
                eThis.html("<i class='fa fa-save'></i> Save");
                eThis.css({"pointer-events": "auto"});
                if(data.dpl == true){
                    name.focus();
                    error();
                    return;
                }
                if(data.edit==false){
                var tr = "<tr>"+
                    "<td>"+data.id+"</td>"+ 
                    "<td>"+name.val()+"</td>"+
                    "<td>"+email.val()+"</td>"+
                    // "<td>"+pass.val()+"</td>"+ 
                    "<td>"+u_type.val()+"</td>"+
                    "<td>"+000+"</td>"+
                    "<td>"+123+"</td>"+
                    "<td>"+status.val()+"</td>"+
                    "<td>"+data.timelogin+"</td>"+
                    "<td><img width ='50' height='50' alt="+photo.val()+" src=img/"+photo.val()+"></td>"+
                    "<td>"+btnEdit+"</td>"+
                    "</tr>"
                tblData.find('tr:eq(0)').after(tr);
                name.val('');
                id.val(data.id+1);
                email.val('');
                u_type.val('');
                file.val('');
                photo.val('');
                imgBox.css({"background-image":"url(img/icon/Picture.png)"});
                name.focus();
                success();
            }else{
                    tblData.find("tr:eq("+trInd+") td:eq(1)").text(name.val());
                    tblData.find("tr:eq("+trInd+") td:eq(8) img").attr("src","img/"+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(8) img").attr("alt",""+photo.val()+"");
                    tblData.find("tr:eq("+trInd+") td:eq(2)").text(email.val());
                    tblData.find("tr:eq("+trInd+") td:eq(3)").text(u_type.val());
                    tblData.find("tr:eq("+trInd+") td:eq(6)").text(status.val());
                    tblData.find('tr:eq('+trInd+')').addClass("bg");
                    update();
                    $('.popup').remove();
                } 
            }
         });
        } 
        //get user
        function getUser(){ 
            var txt = "";
            var th =    `<tr> 
                        <th width="5">ID</th>
                        <th width="100">UserName</th>
                        <th width="200">Email</th>
                        <th width="5">UserType</th> 
                        <th width="200">IP</th>
                        <th width="200">VerifyCode</th>
                        <th width="10">Status</th>
                        <th width="100">Time Login</th>
                        <th width="100">Image</th>
                        <th width="10">Action</th>
                        </tr>`; 
                        tblData.html(th);      
            $.ajax({
                url : 'action/get-user-json.php', 
                type : 'POST',
                data : {'s':s,'e':e,'search':searchOpt,'searchText':searchText.val(),'searchFld':searchFld.val()},
                cache : false,
                dataType : "json",
                beforeSend :function(){
                    
                    // body.append(waiting); 
                },
                success : function(data){
                    if(data.length==0){
                        $('.waiting').remove();
                        tblData.html(th);
                        return;
                    }
                    for (i in data){
                        totalData.text(data[0]['total']);
                        totalPage.text(Math.ceil(data[0]['total'] /e ));
                        txt+="<tr> "+
                                "<td>"+data[i]['id']+"</td>"+
                                "<td>"+data[i]['u_name'] +"</td>"+
                                "<td>"+btnPermission+data[i]['u_email']+"</td>"+ 
                                // "<td>"+data[i]['u_pass']+"</td>"+
                                "<td>"+data[i]['u_type']+"</td>"+
                                "<td>"+data[i]['u_ip'] +"</td>"+
                                "<td>"+data[i]['code']+"</td>"+ 
                                "<td>"+data[i]['status']+"</td>"+
                                "<td>"+data[i]['timelogin'] +"</td>"+
                                "<td><img width='50' height='50' alt="+data[i]['img']+" src=img/"+data[i]['img']+"></td>"+
                                "<td>"+btnEdit+"</td>"+
                            "</tr>";
                    }
                        tblData.html(th+txt);
                        $('.waiting').remove();
                }
                
            });
        }
        //get edit User
        function getEditUser(eThis){
            var Parent = eThis.parents('tr');
            var id = Parent.find('td:eq(0)').text();
            var u_name = Parent.find('td:eq(1)').text();
            var u_email = Parent.find('td:eq(2)').text();
            var u_type = Parent.find('td:eq(3)').text();
            var status = Parent.find('td:eq(6)').text();
            var img = Parent.find('td:eq(8) img').attr('alt');
            trInd = Parent.index();
            body.append(popup);
            $(".popup").load("frm/"+frm[frmOpt], function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
            body.find(".frm #txt-edit-id").val(id);
            $.ajax({
                url : 'action/get-user-edit.php',
                type : 'POST',
                data : {'id':id} ,
                // contentType : false,
                cache : false,
                // processData : false,
                dataType : "json",
                beforeSend :function(){
                    body.append(waiting); 
                },
                success : function(data){
                    body.find(".frm #txt-id").val(id);
                    body.find(".frm #txt-name").val(data.u_name);
                    body.find(".frm #txt-email").val(data.u_email);
                    // body.find(".frm #txt-password").val(data.pass);
                    body.find(".frm #txt-u-type").val(data.u_type)
                    body.find(".frm #txt-status").val(data.status);
                    body.find(".frm #txt-img-name").val(data.img);
                    body.find(".frm .img-box").css({"background-image":"url('img/"+data.img+"')"});
                    $('.waiting').remove();
                }
            });
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        }
        //btnPermission
        body.on("click",".btn-permission",function(){
            var eThis = $(this);
            uid = eThis.parents("tr").find('td:eq(0)').text();
            body.append(popup);
            $(".popup").load("frm/frm-permission.php", function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success")
                body.find('.frm .header p').text("User Permission");
                $.ajax({
                    url : 'action/get-user-permission.php',
                    type : 'POST',
                    data : {'uid':uid} ,
                    // contentType : false,
                    cache : false,
                    // processData : false,
                    dataType : "json",
                    success : function(data){
                        // alert(data);
                        for(i=0; i<data.length; i++){
                            body.find("#tblPermission tr:eq("+(parseInt(data[i].mid))+") td select").val(data[i].aid);
                        }
                    }
                    });
            if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
            });
        });
        //Set Permission
        body.on('change','#tblPermission tr td select' ,function(){
            var eThis = $(this);
            var Parent = eThis.parents("tr");
            var mid = Parent.find('td:eq(0) span').text();
            var actionID = eThis.val();
            // alert(actionID);
            $.ajax({   
                    url : 'action/set-permission.php',
                    type : 'POST',
                    data : {'uid':uid,'mid':mid,'aid':actionID} ,
                    // contentType : false,
                    cache : false,
                    // processData : false,
                    dataType : "json",
                    success : function(data){
                    }
                    });
        });
         // Change Picture
        body.on('change','.frm .img-box .txt-file',function(){
            var eThis = $(this);
            var Parent = eThis.parents('.frm');
            var imgBox = Parent.find('.img-box');
            var photos = Parent.find('#txt-img-name'); 
            var frm = eThis.closest('form.upl');
            var frm_data = new FormData(frm[0]);
            $.ajax({
                url : 'action/upl-img.php',
                type : 'POST',
                data : frm_data ,
                contentType : false,
                cache : false,
                processData : false,
                dataType : "json",
                beforeSend :function(){
                    imgBox.append(loading);
                },
                success : function(data){
                    imgBox.css({
                        "background-image":"url('img/"+data.imgName+"')"
                    })
                    imgBox.find('.loading').remove();
                    photos.val(data.imgName);
                }
            });
        });
        //upload photo to server img-box2
        body.on('change','.frm .img-box2 .txt-file',function(){
        var eThis = $(this);
        var Parent = eThis.parent();
        var frm = eThis.closest('form.upl');
        var frm_data = new FormData(frm[0]);
        // var imgBox = Parent.find('.img-box2');
        // var photo = Parent.find('#txt-photo');
        var photo = Parent.find('.txt-photo');
        frm_data.append("file", eThis[0].files[0]); 
        $.ajax({
            url:'action/upl-img-3.php',
            type:'POST',
            data:frm_data,
            contentType:false,
            cache:false,
            processData:false,
            dataType:"json",
            beforeSend:function(){
                body.append(popup);
            },
            success:function(data){     
            photo.val(data.imgPath);
            $('.popup').last().remove();      
                Parent.css({"background-image":"url(img/"+data.imgPath+")"});     
            }				
        }); 
        });
        //Next Page
        $('.btnNext').click(function(){
                if(parseInt(curPage.text())==parseInt(totalPage.text())){
                    return; 
                };
                curPage.text(parseInt(curPage.text())+1);
                s = s + parseInt(e);
                if(frmOpt==1){
                getMenu();
                }else if(frmOpt==2){
                    getNew();
                }else if(frmOpt==3){
                    getAds();
                }
            });
        //Back Page
        $('.btnBack').click(function(){
            if(parseInt(curPage.text())== 1){
                return; 
            };
            curPage.text(parseInt(curPage.text())-1);
            s = s - parseInt(e);
            if(frmOpt==1){
                getMenu();
            }else if(frmOpt==2){
                getNew();
            }else if(frmOpt==3){
                getAds();
            }
        });
        //Limit Data
        $('#txtLimit').change(function(){
            e = $(this).val();
            curPage.text(1);
            s=0;
            if(frmOpt==1){
                getMenu();
            }else if(frmOpt==2){
                getNew();
            }else if(frmOpt==3){
                getAds();
            }
        });
        //calleditor
        function calleditor(){
            tinymce.remove();
            tinymce.init({selector:"textarea",theme: "modern",width: "760",height:"500",relative_urls: false, remove_script_host: false,
            file_browser_callback:function(field_name, url, type, win){
            var filebrowser = "js/filebrowser.php";
            filebrowser += (filebrowser.indexOf("?") < 0) ? "?type=" + type : "&type=" + type;
            tinymce.activeEditor.windowManager.open({
            title : "Insert Photo",
            width : 660,
            height : 500,
            url : filebrowser
            }, {
            window : win,
            input : field_name
            });
            return false;
            },
            plugins: [
                    "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                    "searchreplace wordcount visualblocks visualchars code fullscreen",
                    "insertdatetime media nonbreaking save table contextmenu directionality",
                    "emoticons template paste textcolor colorpicker textpattern imagetools media code",	
            ],
            menubar:true,toolbar1: "undo redo | insert | sizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image ",
            toolbar2:"fontselect | fontsizeselect | forecolor media code",
            });
        }
            // Sweet Alert success
        function success(){
                toastr.success("Insert Success","Data Insert",{timeOut:1000});
            }
        function update(){
            toastr.success("update Success","Data update",{timeOut:100});
        }
        function info(){
            toastr.info("Value Duplicate");
        }
        function warning(){
            toastr.warning("warning Message");
        }
        function error(){
            toastr.error("Value Duplicate","Duplicate",{timeOut:100});
        }
});
             
</script>

</html>
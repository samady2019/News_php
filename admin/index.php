<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- <link rel="stylesheet" href="css/all.min.css"> -->
    <link rel="stylesheet" href="css/style.css">
    <script src="js/jquery-3.6.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    a{
        cursor:pointer;
        padding:10px;
        display:block;
        float:left;
    }
    a:hover{
        color:red;
    }
    .center{
        width: 100%;
        margin-top: 50px;
    }
    h1{
        text-align: center;
        
    }
    img{
        margin: 0px auto;
        display: block;
        height: 50px;
        width: 50px;
        filter: drop-shadow(1px 1px 2px #555);
    }
</style>
<body>
    <div class="center">
        <h1></h1>
        <img src="../home/img/samady.png" alt="">
    </div>
<div class="frm">
    <div class="header" >
        <span>Login</span>  
    </div>
    <form action="" class="upl">
    <div class="body">
            <label for="">Email</label>
            <input type="text" name="txt-email" id="txt-email" class="frm-control">
            <label for="">Password</label>
            <input type="password" name='txt-pass' id="txt-pass" class="frm-control">
    <div class="footer">
        <a id="btnNewPass">Reset Password</a>
        <div class="btn btn-login" style="float:right; background-color:#B6121A; color:white;">
        <i class="fa-solid fa-floppy-disk"></i>&nbsp; Login
        </div>
    </div>
    </form>
        
</div>
</body>
</html>
<script>
    $(document).ready(function(){
        //new password
        // $('#btnNewPass').click(function(){
        //     var email = $('#txt-email');
        //     if(email.val()==''){
        //         alert('Please input email');
        //         email.focus();
        //         return;
        //     }
        //     $.ajax({
        //         url:'action/new-pass.php',
        //         type:'POST',
        //         data:{uemail:email.val()},
        //         cache:false,
        //         dataType:"json",
        //         beforeSend:function(){
        //             // body.append(popup);  
        //         },
        //         success:function(data){
        //            alert(data.dpl);
        //            if(data.dpl==true){
        //             alert("Check email get new password");
        //            }else{
        //                alert("try again.");
        //            }
        //         },
        //     });
        // });
        $('.btn-login').click(function(){
            var email = $('#txt-email');
            var pass = $('#txt-pass');
            if(email.val()==''){
                alert('Please input email');
                email.focus();
                return;
            }else if(pass.val()==''){
                alert("Please input passworrd");
                pass.focus();
                return;
            }
            $.ajax({
                url:'action/login.php',
                type:'POST',
                data:{uemail:email.val(),upass:pass.val()},
                cache:false,
                dataType:"json",
                beforeSend:function(){
                    // body.append(popup);  
                },
                success:function(data){
                   alert(data.dpl);
                   if(data.dpl==true){
                        
                        window.location.href = "admin.php";
                        success();
                   }
                },
            });
        });
        // Sweet Alert success
        function success(){
                toastr.success("Login Success","Data Insert",{timeOut:1000});
            }
        function warning(){
            toastr.success("Login Faild","Data Insert",{timeOut:1000});
        }
   
    });
</script>
<div class="frm" style="width: 80%;">
    <div class="header">
        <p>News</p>
        <div class="btn-close-frm">
            <i class="fas fa-times"></i>
        </div>
        
    </div>
    
    
    <form action="" class="upl">
    <div class="body">
            <div class="frm2" style="width: 30%;">
            <input type="text" value="0" hidden class="txt-edit-id" id="txt-edit-id" name="txt-edit-id">
                <label for="">ID</label>
                <input type="text" name="txt-id" id="txt-id" class="frm-control">
                <label for="">Menu</label>
                <select name="txt-menu" id="txt-menu" class="frm-control">
                    <option value="0​"></option>
                    <?php 
                        $cn = new mysqli("localhost","root","","db_sabay");
                        $sql = "SELECT id, title FROM tbl_menu WHERE status=1";
                        $rs = $cn->query($sql);
                        if($rs->num_rows>0){
                            while($row = $rs->fetch_array()){
                                ?>
                                    <option value="<?php echo $row[0] ?>"><?php echo $row[1] ?></option>
                                <?php
                            }
                        }
                    ?>
                </select>
                <label for="">Oder</label>
                <input type="text" name="txt-od" id="txt-od" class="frm-control">
                <label for="">Status</label>
                <select type="text" name="txt-status" id="txt-status" class="frm-control">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select>
                <label for="">Title</label>
                <input type="text" name="txt-title" id="txt-title" class="frm-control">
                <label for="">Photo</label>
                <div class="img-box">
                    <input type="file" name="txt-file" class="txt-file" id="txt-file">
                    <input type="text" class="txt-img-name" name="txt-img-name" id="txt-img-name">
                </div>
                
            </div>
            <div class="frm2" style="width: 68%; margin-left:2%;">
                <label for="">Description</label>
                <textarea name="txt-des" id="txt-des" class="frm-control"></textarea>
            </div>
    </div>
    
    <div class="footer">
        <div class="btn-post swalDefaultSuccess​">
            <i class="fas fa-save" ></i> Save
        </div>
    </div>
    </form>
</div>
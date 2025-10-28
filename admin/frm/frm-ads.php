<div class="frm">
    <div class="header">
        <p>Ads</p>
        <div class="btn-close-frm">
            <i class="fas fa-times"></i>
        </div>
        
    </div>
    <form action="" class="upl">
    <div class="body">
            <input type="text" value="0" hidden class="txt-edit-id" id="txt-edit-id" name="txt-edit-id">
            <label for="">ID</label>
            <input type="text" name="txt-id" readonly id="txt-id" class="frm-control">
            <label for="">url</label>
            <!-- <small id="Ar-title" style="color: red;">Aleady Exit!</small> -->
            <input type="text" name='txt-url' id="txt-url" class="frm-control">
            <label for="">Type(1=Photo,2=Video)</label>
            <select name="txt-type" id="txt-type" class="frm-control">
                <option value="1"> 1</option>
                <option value="2">2</option>
            </select> 
            <label for="">Status</label>
            <select name="txt-status" id="txt-status" class="frm-control">
                <option value="1"> 1</option>
                <option value="2">2</option>
            </select>
            <label for="">Photo</label>
            <div class="img-box">
            <input type="file" name="txt-file" class="txt-file"  id="txt-file">
        <input type="text" class="txt-img-name" name="txt-img-name" id="txt-img-name">
            </div>
        </div>
    <div class="footer">
        <div class="btn-post swalDefaultSuccess">
            <i class="fas fa-save" > </i> Save
        </div>
    </div>
    </form>
        
</div>
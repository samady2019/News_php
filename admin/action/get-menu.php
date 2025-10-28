<?php 
    $cn = new mysqli("localhost","root","","db_sabay");
    $cn -> set_charset("utf8");
    $sql = "SELECT * FROM tbl_menu ORDER BY id DESC";
    $rs = $cn->query($sql);
        while ( $row = $rs->fetch_array() ){
?>
            <tr>
                <td><?php echo $row[0]; ?></td>
                <td><?php echo $row[1]; ?></td>
                <td><img width="50" height="50" src="img/<?php echo $row[2]; ?>" alt=""></td>
                <td><?php echo $row[3]; ?></td>
                <td><?php echo $row[4]; ?></td>
                <td><?php echo $row[5]; ?></td>
            </tr>
<?php
    }
?>



<!DOCTYPE html>
<html>
    
<body>
    <?php 
    include('dbconfig.php');
    $file_sel="select * from 3dprint";
    $file_c=mysqli_query($conn,$file_sel);
    $fetch_file=mysqli_fetch_array($file_c);

    
    ?>
        <div>
            <img src="files_uploads/<?php echo $fetch_file['model'];?>" alt="">
        </div>

</body>
</html>
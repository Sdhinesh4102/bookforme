<?php
include('./config.php');
if(!empty($_POST['countryname'])){
    $sql = "SELECT * FROM states WHERE countryname = '". $_POST['countryname']."'";
    $result = mysqli_query($conn, $sql);?>
    <option selected = "selected">--Select State--</option>
<?php
while($row = mysqli_fetch_array($result)){?>
<option value="<?php echo htmlentities($row['statename']);?>">
    <?php echo htmlentities($row['statename']);?>
</option>
<?php
}
}

if(!empty($_POST['statename'])){
    $sql1 = "SELECT * FROM city WHERE statename = '". $_POST['statename'] ."'";
    $result1 = mysqli_query($conn, $sql1);?>
    <option selected = "selected">--Select City--</option>
<?php while($row1 = mysqli_fetch_array($result1)){?>
    <option value="<?php echo htmlentities($row1['cityname'])?>">
        <?php echo htmlentities($row1['cityname']);?>
    </option>
<?php
} 
}

if(!empty($_POST['cityname'])){
    $sql2 = "SELECT * FROM hotel WHERE city = '". $_POST['cityname'] ."'";
    $result2 = mysqli_query($conn, $sql2);?>
    <option selected = "selected">--Select Hotel--</option>
    <?php while($row2 = mysqli_fetch_array($result2)){?>
        <option value="<?php echo htmlentities($row2['id']);?>">
            <?php echo htmlentities($row2['hotelname']);?>
        </option>
<?php
    }
}
?>
<?php include('header.php'); ?>
<?php
session_start();
if (!isset($_SESSION['uname'])) {

    header("Location: login.php?err_msg=you must login first");
}
?>
<?php include('dbcon.php'); ?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM `patients` WHERE `patientid` = '$id'";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("query failed" . mysqli_error($conn));
    } else {

        $row = mysqli_fetch_assoc($result);

    }
} ?>

<?php
if (isset($_POST["update_patients"])) {

    if (isset($_GET["id_new"])) {
        $idnew = $_GET["id_new"];
    }

    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $dob = $_POST['dob'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];

    $query = "UPDATE `patients` SET `first_name` = '$fname', `last_name` ='$lname', `date_of_birth` = '$dob',
     `sex` = '$sex', `address` = '$address', `city` = '$city', `phone` = '$phone' WHERE `patientid` = '$idnew' ";


    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("query failed" . mysqli_error($conn));
    } else {
        header("Location: index.php?update_msg=Patient updated successfully");

    }

}

?>
<div class="container" style="width:500px;
                                border:3px solid red;
                                border-radius: 10px;
                                padding: 10px;
                                ">
    <form action="update_page_1.php?id_new=<?php echo $id; ?>" method="post">
        <div style="padding:10px;">
            <div class="mb-3">
                <label for="f_name">First Name</label>
                <input type="text" class="form-control" name="f_name" value="<?php echo $row['first_name'] ?>"
                    maxlength="15">
            </div>

            <div class="mb-3">
                <label for="l_name">Last Name</label>
                <input type="text" class="form-control" name="l_name" value="<?php echo $row['last_name'] ?>"
                    maxlength="15">
            </div>

            <div class="mb-3">
                <label for="dob">DOB</label>
                <input type="date" class="form-control" name="dob" value="<?php echo $row['date_of_birth'] ?>">
            </div>

            <div class="mb-3">
                <label for="sex">Sex</label>
                <select class="form-select" name="sex" value="<?php echo $row['sex'] ?>">
                    <option selected>Choose...</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="address">Address</label>
                <input type="text" class="form-control" name="address" value="<?php echo $row['address'] ?>"
                    maxlength="15">
            </div>

            <div class="mb-3">
                <label for="city">City</label>
                <input type="text" class="form-control" name="city" value="<?php echo $row['city'] ?>" maxlength="15">
            </div>

            <div class="mb-3">
                <label for="phone">Phone</label>
                <input type="text" class="form-control" name="phone" value="<?php echo $row['phone'] ?>" maxlength="15">
            </div>
        </div>
        <button type="submit" class="btn btn-success" name="update_patients">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>
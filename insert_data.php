<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("Location: login.php?err_msg=you must login first");
}
?>


<?php include('dbcon.php'); ?>

<?php
if (isset($_POST['add_patients'])) {


    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $dob = $_POST['dob'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];

    if ($fname == "" || empty($fname)) {
        header("Location:index.php?message=You must provide your first name");
    } else {
        $query = "INSERT INTO `patients` (first_name, last_name, date_of_birth, sex, address, city, phone)  VALUES('$fname','$lname','$dob','$sex','$address','$city','$phone')";

        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location:index.php?message=Patient added successfully");
        } else {
            die("Error" . mysqli_error($conn));
        }
    }
}

?>
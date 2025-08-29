<?php include('header.php'); ?>
<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("Location: login.php?err_msg=you must login first");
}
?>

<?php include('dbcon.php'); ?>

<?php
$id = $_GET['id'];

$query = "SELECT * FROM `patients` WHERE `patientid` = '$id'";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("query failed" . mysqli_error($conn));
} else {

    $row = mysqli_fetch_assoc($result);

}


if (isset($_GET['id'])) {
    ?>
    <div class="container-md">
        <h2>Delete this record?</h2>
        <table class="table table-striped table-hover">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">First name</th>
                <th scope="col">Last name</th>
                <th scope="col">DOB</th>
                <th scope="col">Sex</th>
                <th scope="col">Address</th>
                <th scope="col">City</th>
                <th scope="col">Phone</th>
            </tr>
            <tr>
                <td><?php echo $row['patientid'] ?></td>
                <td><?php echo $row['first_name'] ?></td>
                <td><?php echo $row['last_name'] ?></td>
                <td><?php echo $row['date_of_birth'] ?></td>
                <td><?php echo $row['sex'] ?></td>
                <td><?php echo $row['address'] ?></td>
                <td><?php echo $row['city'] ?></td>
                <td><?php echo $row['phone'] ?></td>
        </table>
        <form method="post">
            <button type="submit" class="btn btn-success" name="delete_patients">Delete</button>
        </form>

    </div>



    <?php
    if (isset($_POST['delete_patients'])) {


        $query = "DELETE FROM `patients` WHERE `patientid` = '$id'";

        $result = mysqli_query($conn, $query);

        if (!$result) {
            die("Query Failed" . mysqli_error($conn));
        } else {
            header("Location: index.php?delete_msg=Patient deleted successfully");
        }
    }

    ?>


<?php }
?>

<?php include('footer.php'); ?>
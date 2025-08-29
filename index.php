<?php include('header.php'); ?>
<?php session_start();
if (!isset($_SESSION['uname'])) {
  header("Location: login.php?err_msg=you must login first");
}
?>


<?php include('dbcon.php'); ?>

<br>
<div class="box1" style="margin: 5px;">
  <h2>Patients</h2><br><br>

  <form action="index.php" method="GET">
    <label for="sort">
      <h4>Sort by:</h4>
    </label>
    <select class="form-select" name="sort" id="sort" style="width:400px;">
      <option value="username_asc">Username (A-Z)</option>
      <option value="username_desc">Username (Z-A)</option>
      <option value="id_asc">PatientID (Aescending)</option>
      <option value="id_desc">PateientID (Descending)</option>
    </select> <input type="submit" class="btn btn-warning  mt-1" value="Sort">
  </form>
  <button class="btn btn-danger mb-1" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Add
    patients</button>
</div>





<div>
  <table class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">First name</th>
        <th scope="col">Last name</th>
        <th scope="col">DOB</th>
        <th scope="col">Sex</th>
        <th scope="col">Address</th>
        <th scope="col">City</th>
        <th scope="col">Phone</th>
        <th scope="col">Edit</th>
        <th scope="col">Delete</th>
      </tr>
    </thead>
    <tbody class="table-group-divider">
      <?php

      $sortQuery = "ORDER BY `first_name` ASC";


      if (isset($_GET['sort'])) {
        $sortOption = $_GET['sort'];


        switch ($sortOption) {
          case 'username_asc':
            $sortQuery = "ORDER BY `first_name` ASC";
            break;
          case 'username_desc':
            $sortQuery = "ORDER BY `first_name` DESC";
            break;
          case 'id_asc':
            $sortQuery = "ORDER BY `patientid` ASC";
            break;
          case 'id_desc':
            $sortQuery = "ORDER BY `patientid` DESC";
            break;
        }
      }

      $query = "SELECT * FROM `patients` $sortQuery";

      $result = mysqli_query($conn, $query);

      if (!$result) {
        die("query failed" . mysqli_error($conn));
      } else {

        while ($row = mysqli_fetch_assoc($result)) {
          ?>
          <tr>

            <td><?php echo $row['patientid']; ?></td>
            <td><?php echo $row['first_name']; ?></td>
            <td><?php echo $row['last_name']; ?></td>
            <td><?php echo $row['date_of_birth']; ?></td>
            <td><?php echo $row['sex']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><a href="update_page_1.php?id=<?php echo $row['patientid']; ?>" class="btn btn-success">Edit</a></td>
            <td><a href="delete_page.php?id=<?php echo $row['patientid']; ?>" class="btn btn-danger">Delete</a></td>
          </tr>

          <?php


        }
      }
      ?>

    </tbody>
  </table>
</div>



<?php
if (isset($_GET['insert_msg'])) {
  echo "<h6>" . $_GET['insert_msg'] . "</h6>";
}
?>

<?php
if (isset($_GET['message'])) {
  echo "<h6>" . $_GET['message'] . "</h6>";
}
?>

<?php
if (isset($_GET['update_msg'])) {
  echo "<h6>" . $_GET['update_msg'] . "</h6>";
}
?>

<?php
if (isset($_GET['delete_msg'])) {
  echo "<h6>" . $_GET['delete_msg'] . "</h6>";
}
?>

<form action="insert_data.php" method="POST">

  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Add patients</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="f_name">First Name</label>
            <input type="text" class="form-control" name="f_name" maxlength="15">
          </div>

          <div class="mb-3">
            <label for="l_name">Last Name</label>
            <input type="text" class="form-control" name="l_name" maxlength="15">
          </div>

          <div class="mb-3">
            <label for="dob">DOB</label>
            <input type="date" class="form-control" name="dob">
          </div>

          <div class="mb-3">
            <label for="sex">Sex</label>
            <select class="form-select" name="sex">
              <option selected>Choose...</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="address">Address</label>
            <input type="text" class="form-control" name="address" maxlength="15">
          </div>

          <div class="mb-3">
            <label for="city">City</label>
            <input type="text" class="form-control" name="city" maxlength="15">
          </div>

          <div class="mb-3">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" name="phone" maxlength="15">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success" name="add_patients">Add</button>
        </div>
      </div>
    </div>
  </div>
</form>
<a href="home.php" class="btn btn-primary">Home</a>
<a href="logout.php" class="btn btn-danger">Logout</a>

<?php include('footer.php'); ?>
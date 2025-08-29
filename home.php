<?php include('header.php'); ?>
<?php
session_start();
if (isset($_SESSION['uname'])) {
  echo "<h2>Hello " . $_SESSION['uname'] . "!</h2>";
} else {
  header("Location: login.php?err_msg=you must login first");
}
?>
<a href="index.php" class="btn btn-primary">View patients</a>
<button class="btn btn-danger mb-1" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">Add
    patients</button>
<a href="logout.php" class="btn btn-danger">Logout</a>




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

<?php include('footer.php'); ?>
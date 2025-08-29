<?php
// Start the session
session_start();
require 'dbcon.php'; // Include your database connection file

// Check if form was submitted


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['uname'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM authorized_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Determine response format (JSON vs browser)
    $isApiRequest = isset($_POST['api']) && $_POST['api'] == '1';

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION["uname"] = $username;

            if ($isApiRequest) {
                http_response_code(200);
                echo json_encode(["message" => "Login successful"]);
            } else {
                header("Location: home.php");
            }
            exit();
        } else {
            if ($isApiRequest) {
                http_response_code(401);
                echo json_encode(["message" => "Invalid password"]);
            } else {
                header("Location: login.php?message=Invalid password");
            }
            exit();
        }
    } else {
        if ($isApiRequest) {
            http_response_code(404);
            echo json_encode(["message" => "User not found"]);
        } else {
            header("Location: login.php?message=User not found");
        }
        exit();
    }
} 
?>


<?php include('header.php'); ?>
<?php if (isset($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>
<div class="container">
    <?php
    if (isset($_GET['message'])) {
        echo "<h6>" . $_GET['message'] . "</h6>";
    }

    ?>
    <form action="login.php" method="post">
        <div class="mb-3">
            <label for="uname" class="form-label"> Username</label>
            <input type="text" class="form-control" name="uname">
        </div>
        <div class="mb-3">
            <label for="Password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password">
        </div>
        <button type="submit" class="btn btn-primary" name="login">Submit</button>
    </form>
    <?php
    if (isset($_GET['err_msg'])) {
        echo "<h6>" . $_GET['err_msg'] . "</h6>";
    }
    ?>
</div>



<?php include('footer.php'); ?>
<?php

define("HOSTNAME", "localhost");
define("USERNAME", "webauth");
define("PASSWORD", "webauth");
define("DATABASE", "gp_clinic");

$conn = mysqli_connect(HOSTNAME, USERNAME, PASSWORD, DATABASE);

if (!$conn) {
    die("Connection failed: " . mysql_error());
}



?>
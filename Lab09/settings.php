<?php
    $host = "localhost";
    $user = "root";
    $pwd = "";
    $sql_db="exhibition_db";

    $dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);

    if (!$dbconn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

?>
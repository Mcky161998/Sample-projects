<?php
require_once 'connect.php';

if (isset($_POST['edit_account'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $admin_id = $_REQUEST['admin_id'];

    if ($password != $confirm_password) {
        echo "<center><label style = 'color:red;'>Passwords do not match</center></label>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // hash password
        $stmt = $conn->prepare("UPDATE `admin` SET `name` = ?, `username` = ?, `password` = ? WHERE `admin_id` = ?");
        $stmt->bind_param("sssi", $name, $username, $hashed_password, $admin_id);

        if ($stmt->execute()) {
            header("Location: account.php");
            exit();
        } else {
            die("Query Failed: " . $stmt->error);
        }

        $stmt->close();
    }
}
?>
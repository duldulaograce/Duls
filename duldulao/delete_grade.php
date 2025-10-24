<?php
require_once "connection.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM `grades` WHERE `id`=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Delete success";
        header("location: index.php");
    } else {
        echo "Delete fail";
    }
}
?>
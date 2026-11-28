<?php
session_start();
include("config.php");

if(isset($_GET['id']) && isset($_SESSION['nim'])){
    $stmt = mysqli_prepare($db, "DELETE FROM krs WHERE id_krs=? AND nim=?");
    mysqli_stmt_bind_param($stmt, "is", $_GET['id'], $_SESSION['nim']);
    mysqli_stmt_execute($stmt);
}
header('Location: tampilan-krs.php');
?>
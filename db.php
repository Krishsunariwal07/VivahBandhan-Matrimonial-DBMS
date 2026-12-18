<?php
$conn = mysqli_connect("localhost", "root", "", "matrimonial_db");
if (!$conn) { die("Connection Failed: " . mysqli_connect_error()); }
session_start();
?>
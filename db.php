<?php
$conn = new mysqli("localhost", "root", "", "excel_db");
if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
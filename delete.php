<?php
include('db_connect.php');
if(isset($_GET['id']) && isset($_GET['table']) && isset($_GET['page'])){
$id = $_GET['id'];
$table = $_GET['table'];
$page = $_GET['page'];
$conn->query("DELETE FROM $table WHERE Id = $id");
header("Location: $page");
}
?>
<?php

include "config.php";
$id = $_GET['id'];
$connect->query("DELETE FROM crud WHERE id = $id");
header("Location: read.php");
exit;
?>
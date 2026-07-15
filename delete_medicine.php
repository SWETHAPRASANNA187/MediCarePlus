<?php

session_start();

include 'includes/db.php';

$id=$_GET['id'];

$stmt=$conn->prepare("DELETE FROM medicines WHERE medicine_id=?");

$stmt->bind_param("i",$id);

if($stmt->execute()){

header("Location:view_medicines.php?deleted=1");

}else{

echo "Delete Failed";

}

?>
<?php
session_start();

include 'includes/db.php';

$user_id=$_SESSION['user_id'];

$blood=$_POST['blood_group'];
$height=$_POST['height'];
$weight=$_POST['weight'];
$bp=$_POST['blood_pressure'];
$sugar=$_POST['sugar_level'];
$allergy=$_POST['allergies'];
$medical=$_POST['medical_conditions'];
$contact=$_POST['emergency_contact'];

$check=$conn->prepare("SELECT record_id FROM health_records WHERE user_id=?");
$check->bind_param("i",$user_id);
$check->execute();
$result=$check->get_result();

if($result->num_rows>0){

$stmt=$conn->prepare("UPDATE health_records SET
blood_group=?,
height=?,
weight=?,
blood_pressure=?,
sugar_level=?,
allergies=?,
medical_conditions=?,
emergency_contact=?
WHERE user_id=?");

$stmt->bind_param(
"sddsssssi",
$blood,
$height,
$weight,
$bp,
$sugar,
$allergy,
$medical,
$contact,
$user_id
);

}else{

$stmt=$conn->prepare("INSERT INTO health_records
(user_id,blood_group,height,weight,blood_pressure,sugar_level,allergies,medical_conditions,emergency_contact)
VALUES(?,?,?,?,?,?,?,?,?)");

$stmt->bind_param(
"isddsssss",
$user_id,
$blood,
$height,
$weight,
$bp,
$sugar,
$allergy,
$medical,
$contact
);

}

if($stmt->execute()){
header("Location:health_record.php?success=1");
}else{
echo "Error: ".$stmt->error;
}
?>
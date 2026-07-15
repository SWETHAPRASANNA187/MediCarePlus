<?php
session_start();

include 'includes/db.php';

$id=$_POST['medicine_id'];
$medicine=$_POST['medicine_name'];
$dosage=$_POST['dosage'];
$frequency=$_POST['frequency'];
$time=$_POST['reminder_time'];
$start=$_POST['start_date'];
$end=$_POST['end_date'];
$doctor=$_POST['doctor_name'];
$notes=$_POST['notes'];

$stmt=$conn->prepare("UPDATE medicines SET
medicine_name=?,
dosage=?,
frequency=?,
reminder_time=?,
start_date=?,
end_date=?,
doctor_name=?,
notes=?
WHERE medicine_id=?");

$stmt->bind_param(
"ssssssssi",
$medicine,
$dosage,
$frequency,
$time,
$start,
$end,
$doctor,
$notes,
$id
);

if($stmt->execute()){
header("Location:view_medicines.php?updated=1");
}else{
echo "Update Failed";
}
?>
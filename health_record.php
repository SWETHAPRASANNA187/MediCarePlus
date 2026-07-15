<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$user_id=$_SESSION['user_id'];

$stmt=$conn->prepare("SELECT * FROM health_records WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result=$stmt->get_result();
$data=$result->fetch_assoc();
?>

<div class="container">

<div class="form-card">

<h2>Health Record</h2>
<?php
if(isset($_GET['success'])){
    echo "<div class='success-msg'>Health Record Saved Successfully!</div>";
}
?>
<form action="health_record_process.php" method="POST">

<label>Blood Group</label>

<select name="blood_group">

<option value="">Select</option>

<option <?=($data['blood_group']??'')=="A+"?"selected":""?>>A+</option>
<option <?=($data['blood_group']??'')=="A-"?"selected":""?>>A-</option>
<option <?=($data['blood_group']??'')=="B+"?"selected":""?>>B+</option>
<option <?=($data['blood_group']??'')=="B-"?"selected":""?>>B-</option>
<option <?=($data['blood_group']??'')=="AB+"?"selected":""?>>AB+</option>
<option <?=($data['blood_group']??'')=="AB-"?"selected":""?>>AB-</option>
<option <?=($data['blood_group']??'')=="O+"?"selected":""?>>O+</option>
<option <?=($data['blood_group']??'')=="O-"?"selected":""?>>O-</option>

</select>

<label>Height (cm)</label>
<input type="number" step="0.01" name="height" value="<?= $data['height'] ?? '' ?>">

<label>Weight (kg)</label>
<input type="number" step="0.01" name="weight" value="<?= $data['weight'] ?? '' ?>">

<label>Blood Pressure</label>
<input type="text" name="blood_pressure" value="<?= $data['blood_pressure'] ?? '' ?>">

<label>Sugar Level</label>
<input type="text" name="sugar_level" value="<?= $data['sugar_level'] ?? '' ?>">

<label>Allergies</label>
<textarea name="allergies"><?= $data['allergies'] ?? '' ?></textarea>

<label>Medical Conditions</label>
<textarea name="medical_conditions"><?= $data['medical_conditions'] ?? '' ?></textarea>

<label>Emergency Contact</label>
<input type="text" name="emergency_contact" value="<?= $data['emergency_contact'] ?? '' ?>">

<button type="submit">Save Health Record</button>

</form>

</div>

</div>

<?php include 'includes/footer.php'; ?>
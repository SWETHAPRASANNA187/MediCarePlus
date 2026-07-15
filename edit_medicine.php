<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM medicines WHERE medicine_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<div class="container">
<div class="form-card">

<h2>Edit Medicine</h2>

<form action="edit_medicine_process.php" method="POST">

<input type="hidden" name="medicine_id" value="<?= $row['medicine_id']; ?>">

<label>Medicine Name</label>
<input type="text" name="medicine_name" value="<?= htmlspecialchars($row['medicine_name']); ?>" required>

<label>Dosage</label>
<input type="text" name="dosage" value="<?= htmlspecialchars($row['dosage']); ?>" required>

<label>Frequency</label>
<input type="text" name="frequency" value="<?= htmlspecialchars($row['frequency']); ?>" required>

<label>Reminder Time</label>
<input type="time" name="reminder_time" value="<?= $row['reminder_time']; ?>">

<label>Start Date</label>
<input type="date" name="start_date" value="<?= $row['start_date']; ?>">

<label>End Date</label>
<input type="date" name="end_date" value="<?= $row['end_date']; ?>">

<label>Doctor Name</label>
<input type="text" name="doctor_name" value="<?= htmlspecialchars($row['doctor_name']); ?>">

<label>Notes</label>
<textarea name="notes"><?= htmlspecialchars($row['notes']); ?></textarea>

<button type="submit">Update Medicine</button>

</form>

</div>
</div>

<?php include 'includes/footer.php'; ?>
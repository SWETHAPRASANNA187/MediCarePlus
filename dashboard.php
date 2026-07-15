<?php

session_start();

if(!isset($_SESSION['user_id'])){

header("Location:login.php");

exit();

}

include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$medicineCount = 0;
$healthCount = 0;

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM medicines WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$medicineCount = $result->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM health_records WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$healthCount = $result->fetch_assoc()['total'];
?>

<div class="dashboard">

<h1>

Welcome,

<?php echo $_SESSION['name']; ?>

👋

</h1>

<p>

You have successfully logged into MediCare+.

</p>

<div class="dashboard-cards">

<div class="dash-card">
    <h2>💊 Medicines</h2>
    <h1><?= $medicineCount ?></h1>
</div>

<div class="dash-card">
    <h2>❤️ Health Record</h2>
    <h1><?= $healthCount ?></h1>
</div>

</div>

</div>

<?php

include 'includes/footer.php';

?>
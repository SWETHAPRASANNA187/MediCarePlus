<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5">

    <div class="card shadow-lg mx-auto" style="max-width:700px;">
        <div class="card-header bg-primary text-white text-center">
            <h2>💊 Add New Medicine</h2>
        </div>

        <div class="card-body">

            <form action="add_medicine_process.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Medicine Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="medicine_name"
                        placeholder="Enter Medicine Name"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dosage</label>
                    <input
                        type="text"
                        class="form-control"
                        name="dosage"
                        placeholder="Example: 500 mg"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Frequency</label>

                    <select
                        class="form-select"
                        name="frequency"
                        required>

                        <option value="">Select Frequency</option>
                        <option>Once a Day</option>
                        <option>Twice a Day</option>
                        <option>Three Times a Day</option>
                        <option>Weekly</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reminder Time</label>

                    <input
                        type="time"
                        class="form-control"
                        name="reminder_time"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Doctor Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="doctor_name"
                        placeholder="Doctor Name">
                </div>

                <div class="text-center">

                    <button
                        type="submit"
                        class="btn btn-primary px-5">

                        ➕ Add Medicine

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<?php
include 'includes/footer.php';
?>
<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$user_id = $_SESSION['user_id'];

// Search Functionality
if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search = "%".trim($_GET['search'])."%";

    $stmt = $conn->prepare("SELECT * FROM medicines WHERE user_id=? AND medicine_name LIKE ? ORDER BY medicine_id DESC");
    $stmt->bind_param("is",$user_id,$search);

}else{

    $stmt = $conn->prepare("SELECT * FROM medicines WHERE user_id=? ORDER BY medicine_id DESC");
    $stmt->bind_param("i",$user_id);

}

$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-5 mb-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h3 class="mb-0">
                💊 My Medicines
            </h3>

            <a href="add_medicine.php" class="btn btn-light fw-bold">
                ➕ Add Medicine
            </a>

        </div>

        <div class="card-body">

            <?php if(isset($_GET['success'])){ ?>

                <div class="alert alert-success text-center">
                    Medicine Added Successfully.
                </div>

            <?php } ?>

            <?php if(isset($_GET['updated'])){ ?>

                <div class="alert alert-success text-center">
                    Medicine Updated Successfully.
                </div>

            <?php } ?>

            <?php if(isset($_GET['deleted'])){ ?>

                <div class="alert alert-danger text-center">
                    Medicine Deleted Successfully.
                </div>

            <?php } ?>

            <!-- Search -->

            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Medicine..."
                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-primary w-100">

                        🔍 Search

                    </button>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-striped align-middle text-center">

                    <thead class="table-primary">

                        <tr>

                            <th>ID</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Reminder Time</th>
                            <th>Doctor</th>
                            <th>Edit</th>
                            <th>Delete</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    if($result->num_rows>0){

                        while($row=$result->fetch_assoc()){

                    ?>

                        <tr>

                            <td><?= $row['medicine_id']; ?></td>

                            <td><?= htmlspecialchars($row['medicine_name']); ?></td>

                            <td><?= htmlspecialchars($row['dosage']); ?></td>

                            <td><?= htmlspecialchars($row['frequency']); ?></td>

                            <td><?= htmlspecialchars($row['reminder_time']); ?></td>

                            <td><?= htmlspecialchars($row['doctor_name']); ?></td>

                            <td>

                                <a
                                href="edit_medicine.php?id=<?= $row['medicine_id']; ?>"
                                class="btn btn-warning btn-sm">

                                ✏ Edit

                                </a>

                            </td>

                            <td>

                                <a
                                href="delete_medicine.php?id=<?= $row['medicine_id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this medicine?');">

                                🗑 Delete

                                </a>

                            </td>

                        </tr>

                    <?php

                        }

                    }else{

                    ?>

                        <tr>

                            <td colspan="8">

                                <h5 class="text-muted mt-3">

                                    No medicines found.

                                </h5>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php
include 'includes/footer.php';
?>
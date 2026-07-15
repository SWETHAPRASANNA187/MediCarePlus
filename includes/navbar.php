<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<nav class="navbar navbar-expand-lg custom-navbar shadow-sm">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <span style="font-size:30px;">💊</span>
            <div class="ms-2">
                <div style="font-size:24px;font-weight:700;color:#2563eb;">
                    MediCare+
                </div>
                <small style="font-size:12px;color:#6b7280;">
                    Medicine Reminder & Health Records
                </small>
            </div>
        </a>

        <!-- Mobile Menu -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item mx-2">
                    <a class="nav-link" href="dashboard.php">
                        🏠 Dashboard
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a class="nav-link" href="add_medicine.php">
                        ➕ Add Medicine
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a class="nav-link" href="view_medicines.php">
                        💊 Medicines
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a class="nav-link" href="health_record.php">
                        ❤️ Health Record
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a class="nav-link" href="profile.php">
                        👤 Profile
                    </a>
                </li>

                <li class="nav-item ms-3">
                    <a class="btn btn-danger rounded-pill px-4"
                       href="logout.php">
                        🚪 Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>
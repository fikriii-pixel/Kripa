<?php
session_start();
// Query untuk mengambil data user berdasarkan username dari session
$query = "SELECT * FROM tb_user WHERE username = '$user'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
} else {
    echo "Data tidak ditemukan!";
}
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-primary elevation-4">
    <!-- Brand Logo -->
    <a href="?qwrqyHGASjhsjwojsdbnwk=home" class="brand-link">
        <img src="../image/logo/icon.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light"><b>KRIPA</b></span>
    </a>

    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739592239/male-user-avatar-icon-in-flat-design-style-person-signs-illustration-png_mprc9k.webp"
                    class="img-circle elevation-2" alt="User Image" width="160" height="160">

            </div>
            <div class="info">
                <a href="#" class="d-block"><?= $data['nama'] ?></a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="?qwrqyHGASjhsjwojsdbnwk=home" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <!-- User -->
                <li class="nav-item">
                    <a href="?qwrqyHGASjhsjwojsdbnwk=user" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>User</p>
                    </a>
                </li>
                <!-- Artikel -->
                <li class="nav-item">
                    <a href="?qwrqyHGASjhsjwojsdbnwk=artikel" class="nav-link">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Artikel</p>
                    </a>
                </li>
                <li class="nav-header">Settings</li>
                <!-- Profil -->
                <li class="nav-item">
                    <a href="?qwrqyHGASjhsjwojsdbnwk=profil" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil</p>
                    </a>
                </li>
                <!-- Logout -->
                <li class="nav-item">
                    <a href="logout.php" class="nav-link" onclick="return confirmLogout();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

                <script>
                function confirmLogout() {
                    return confirm("Yakin akan logout?");
                }
                </script>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<?php

session_start();

include "../config/database.php";

/* ================================
   CEK LOGIN CUSTOMER
================================ */

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit;

}


/* ================================
   AMBIL ID CUSTOMER
================================ */

$user_id = $_SESSION['user_id'] ?? $_SESSION['id'] ?? 0;


/* ================================
   DATA CUSTOMER
================================ */

$user = null;


/*
   Menyesuaikan kemungkinan nama tabel
   customer / users.

   Jika tabel kamu bernama users,
   gunakan query users di bawah.
*/

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id = '$user_id' LIMIT 1"
);


if ($query && mysqli_num_rows($query) > 0) {

    $user = mysqli_fetch_assoc($query);

}


/* ================================
   DATA DEFAULT
================================ */

$nama = $user['nama'] ?? $user['name'] ?? $_SESSION['nama'] ?? 'Customer';

$email = $user['email'] ?? $_SESSION['email'] ?? '-';

$username = $user['username'] ?? '-';

$no_hp = $user['no_hp'] ?? $user['nomor_hp'] ?? $user['phone'] ?? '-';

$alamat = $user['alamat'] ?? '-';

?>


<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Profil - ChocoLush
    </title>


    <!-- CSS PROFIL -->

    <link
        rel="stylesheet"
        <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">
    >

</head>


<body>


<!-- ========================================
     NAVBAR
======================================== -->

<nav class="navbar">


    <div class="logo">

        🍫 ChocoLush

    </div>


    <div class="menu">

        <a href="user.php">
            Home
        </a>

        <a href="user.php#produk">
            Produk
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

        <a href="pesanan.php">
            📦 Pesanan Saya
        </a>

        <a
            href="profil.php"
            class="active"
        >
            👤 Profil
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>

</nav>



<!-- ========================================
     CONTAINER
======================================== -->

<main class="profile-container">


    <!-- ====================================
         HEADER
    ==================================== -->

    <div class="profile-header">

        <h1>
            Profil Saya 👤
        </h1>

        <p>
            Kelola informasi akun ChocoLush kamu.
        </p>

    </div>



    <!-- ====================================
         PROFILE CARD
    ==================================== -->

    <section class="profile-card">


        <!-- FOTO PROFIL -->

        <div class="profile-photo">


            <div class="avatar">

                👤

            </div>


            <h2>

                <?php echo htmlspecialchars($nama); ?>

            </h2>


            <p>
                Customer ChocoLush
            </p>


        </div>



        <!-- INFORMASI -->

        <div class="profile-info">


            <div class="info-item">

                <span>
                    👤 Nama Lengkap
                </span>

                <strong>
                    <?php echo htmlspecialchars($nama); ?>
                </strong>

            </div>



            <div class="info-item">

                <span>
                    📧 Email
                </span>

                <strong>
                    <?php echo htmlspecialchars($email); ?>
                </strong>

            </div>



            <div class="info-item">

                <span>
                    🔑 Username
                </span>

                <strong>
                    <?php echo htmlspecialchars($username); ?>
                </strong>

            </div>



            <div class="info-item">

                <span>
                    📱 Nomor HP
                </span>

                <strong>
                    <?php echo htmlspecialchars($no_hp); ?>
                </strong>

            </div>



            <div class="info-item address">

                <span>
                    📍 Alamat
                </span>

                <strong>
                    <?php echo htmlspecialchars($alamat); ?>
                </strong>

            </div>


        </div>


    </section>



    <!-- ====================================
         MENU PROFIL
    ==================================== -->

    <section class="profile-menu">


        <a
            href="edit_profil.php"
            class="profile-menu-card"
        >

            <div class="menu-icon">
                ✏️
            </div>

            <div>

                <h3>
                    Edit Profil
                </h3>

                <p>
                    Ubah nama, email, nomor HP,
                    dan alamat.
                </p>

            </div>

            <span class="arrow">
                →
            </span>

        </a>



        <a
            href="ubah_password.php"
            class="profile-menu-card"
        >

            <div class="menu-icon">
                🔒
            </div>

            <div>

                <h3>
                    Ubah Password
                </h3>

                <p>
                    Ganti password akun kamu.
                </p>

            </div>

            <span class="arrow">
                →
            </span>

        </a>



        <a
            href="pesanan.php"
            class="profile-menu-card"
        >

            <div class="menu-icon">
                📦
            </div>

            <div>

                <h3>
                    Riwayat Pesanan
                </h3>

                <p>
                    Lihat pesanan yang pernah kamu buat.
                </p>

            </div>

            <span class="arrow">
                →
            </span>

        </a>



        <a
            href="../logout.php"
            class="profile-menu-card logout-card"
        >

            <div class="menu-icon">
                🚪
            </div>

            <div>

                <h3>
                    Logout
                </h3>

                <p>
                    Keluar dari akun ChocoLush.
                </p>

            </div>

            <span class="arrow">
                →
            </span>

        </a>


    </section>


</main>



<!-- ========================================
     FOOTER
======================================== -->

<footer class="footer">

    <h3>
        ChocoLush
    </h3>

    <p>
        Dessert cokelat dengan buah segar
        dan kunafa crispy.
    </p>

    <p>
        © 2026 ChocoLush
    </p>

</footer>


</body>

</html>
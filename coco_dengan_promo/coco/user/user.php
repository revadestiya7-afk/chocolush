<?php

session_start();

include "../config/database.php";


// Cek login customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit;

}


// Ambil semua produk
$products = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC"
);

// ========================================
// MENU FAVORIT
// ========================================

$query_menu_favorit = mysqli_query(
    $conn,
    "SELECT 
        p.id,
        p.nama_produk,
        p.harga,
        p.gambar,
        SUM(od.jumlah) AS total_terjual
     FROM order_details od
     INNER JOIN products p
        ON od.product_id = p.id
     INNER JOIN orders o
        ON od.order_id = o.id
     WHERE o.status != 'Dibatalkan'
     GROUP BY p.id
     ORDER BY total_terjual DESC
     LIMIT 4"
);


?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ChocoLush - Home</title>

    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">


    <div class="logo">
        🍫 ChocoLush
    </div>


    <div class="menu">
        <a href="blog.php">
        📰 Blog & Berita
        </a>

        <a href="tentang_kami.php">
        Tentang Kami
        </a>

        <a href="user.php">
            Home
        </a>

        <a href="#produk">
            Produk
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

        <a href="pesanan.php">
            📦 Pesanan Saya
        </a>

        <a href="profil.php">
            Profile
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>


</nav>



<!-- =========================
     PESAN BERHASIL
========================= -->

<?php if (isset($_GET['berhasil'])) { ?>

    <div class="success-message">

        ✓ Produk berhasil ditambahkan ke keranjang!

    </div>

<?php } ?>



<!-- =========================
     PROMO & IKLAN
========================= -->

<section class="promo-banner">

    <div class="promo-content">
        <span class="promo-badge">🔥 PROMO TERBATAS</span>

        <h2>Sweet Deal Hari Ini!</h2>

        <p>
            Nikmati dessert favorit ChocoLush dengan promo spesial.
            Cocok untuk nemenin kuliah, nongkrong, atau waktu santai kamu.
        </p>

        <div class="promo-highlight">
            <strong>DISKON 20%</strong>
            <span>untuk pembelian menu pilihan</span>
        </div>

        <a href="#produk" class="promo-button">
            Lihat Promo & Produk →
        </a>
    </div>

    <div class="promo-visual">
        <div class="promo-circle promo-circle-one"></div>
        <div class="promo-circle promo-circle-two"></div>

        <div class="promo-card-main">
            <span>🍓</span>
            <b>CHOCOLATE<br>FRUIT</b>
            <small>Fresh • Creamy • Crunchy</small>
        </div>
    </div>

</section>

<section class="promo-section">

    <div class="promo-section-heading">
        <div>
            <span class="promo-mini-title">✨ KHUSUS HARI INI</span>
            <h2>Promo ChocoLush</h2>
        </div>
        <p>Jangan sampai kelewatan promo favorit kamu!</p>
    </div>

    <div class="promo-grid">

        <div class="promo-card promo-card-pink">
            <div class="promo-icon">🍫</div>
            <div>
                <span class="promo-label">HEMAT 20%</span>
                <h3>Chocolate Favorite</h3>
                <p>Dapatkan diskon hingga 20% untuk menu cokelat pilihan.</p>
                <a href="#produk">Belanja Sekarang →</a>
            </div>
        </div>

        <div class="promo-card promo-card-cream">
            <div class="promo-icon">🍓</div>
            <div>
                <span class="promo-label">BEST SELLER</span>
                <h3>Fresh Fruit + Choco</h3>
                <p>Buah segar, cokelat leleh, dan kunafa crispy dalam satu sajian.</p>
                <a href="#produk">Lihat Menu →</a>
            </div>
        </div>

        <div class="promo-card promo-card-brown">
            <div class="promo-icon">🎁</div>
            <div>
                <span class="promo-label">SPECIAL DEAL</span>
                <h3>Teman Nongkrong</h3>
                <p>Pilih dessert favorit untuk menemani waktu santai kamu.</p>
                <a href="#produk">Pilih Sekarang →</a>
            </div>
        </div>

    </div>

</section>

<!-- =========================
     HERO
========================= -->

<section class="hero">

    <div>

        <h1>
            Sweet Chocolate
            For Every Moment 🍫
        </h1>


        <p>
            Nikmati berbagai macam produk
            cokelat lezat dari ChocoLush.
        </p>


        <a
            href="#produk"
            class="hero-button"
        >
            Belanja Sekarang
        </a>

    </div>

</section>



<!-- =========================
     PRODUK
========================= -->

<section
    class="products"
    id="produk"
>


    <h2>
        Produk ChocoLush
    </h2>


    <p class="product-subtitle">
        Pilihan cokelat lezat untuk menemani
        setiap momen kamu.
    </p>



    <div class="product-container">


        <?php

        if (mysqli_num_rows($products) > 0) {

            while ($product = mysqli_fetch_assoc($products)) {

        ?>


            <!-- PRODUCT CARD -->

            <div class="product-card">


                <!-- GAMBAR -->

                <div class="product-image">


                    <?php if (!empty($product['gambar'])) { ?>

                        <img
                            src="../assets/img/produk/<?php echo htmlspecialchars($product['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                        >

                    <?php } else { ?>

                        <span>
                            🍫
                        </span>

                    <?php } ?>


                </div>



                <!-- NAMA -->

                <h3>

                    <?php echo htmlspecialchars(
                        $product['nama_produk']
                    ); ?>

                </h3>



                <!-- DESKRIPSI -->

                <p>

                    <?php

                    $deskripsi =
                        $product['deskripsi'];

                    if (strlen($deskripsi) > 80) {

                        echo htmlspecialchars(
                            substr($deskripsi, 0, 80)
                        ) . "...";

                    } else {

                        echo htmlspecialchars(
                            $deskripsi
                        );

                    }

                    ?>

                </p>



                <!-- HARGA -->

                <h4>

                    Rp <?php echo number_format(
                        $product['harga'],
                        0,
                        ',',
                        '.'
                    ); ?>

                </h4>



                <!-- STOK -->

                <p class="stock">

                    Stok:
                    <?php echo $product['stok']; ?>

                </p>



                <!-- BUTTON -->

                <div class="product-buttons">


                    <a
                        href="detail_produk.php?id=<?php echo $product['id']; ?>"
                        class="btn-detail"
                    >
                        Lihat Detail
                    </a>


                    <?php if ($product['stok'] > 0) { ?>

                        <a
                            href="detail_produk.php?id=<?php echo $product['id']; ?>"
                            class="btn-buy"
                        >
                            🛒 Tambah
                        </a>

                    <?php } else { ?>

                        <button
                            class="btn-disabled"
                            disabled
                        >
                            Stok Habis
                        </button>

                    <?php } ?>


                </div>


            </div>


        <?php

            }

        } else {

        ?>


            <div class="empty-product">

                <h3>
                    Belum ada produk
                </h3>

                <p>
                    Produk ChocoLush belum tersedia.
                </p>

            </div>


        <?php

        }

        ?>


    </div>

</section>


<!-- ========================================
     MENU FAVORIT
======================================== -->

<section class="menu-favorit">

    <div class="menu-favorit-container">

        <div class="menu-favorit-title">

            <h2>⭐ Menu Favorit</h2>

            <p>
                Produk yang paling banyak disukai customer
            </p>

        </div>


        <div class="favorit-container">

            <?php if (mysqli_num_rows($query_menu_favorit) > 0) { ?>

                <?php while ($favorit = mysqli_fetch_assoc($query_menu_favorit)) { ?>

                    <div class="favorit-card">

                        <div class="favorit-image">

                            <?php if (!empty($favorit['gambar'])) { ?>

                                <img
                                    src="../assets/img/produk/<?php echo htmlspecialchars($favorit['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($favorit['nama_produk']); ?>"
                                >

                            <?php } else { ?>

                                🍫

                            <?php } ?>

                        </div>


                        <div class="favorit-info">

                            <h3>
                                <?php echo htmlspecialchars($favorit['nama_produk']); ?>
                            </h3>

                            <p class="favorit-terjual">
                                ⭐ <?php echo $favorit['total_terjual']; ?>
                                terjual
                            </p>

                            <h4>
                                Rp <?php echo number_format(
                                    $favorit['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </h4>

                            <a
                                href="detail_produk.php?id=<?php echo $favorit['id']; ?>"
                                class="btn-favorit"
                            >
                                Lihat Produk
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="favorit-empty">

                    <p>
                        Belum ada produk favorit.
                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</section>



<!-- =========================
     FOOTER
========================= -->



<!-- FLOATING FAQ -->
<a href="faq.php" class="floating-faq">
    <span>❓</span>
    <span>FAQ</span>
</a>


<!-- FOOTER CHOCOLUSH -->
<footer class="footer-chocolush">

    <div class="footer-container">

        <div class="footer-brand">
            <h2>🍫 ChocoLush</h2>
            <p>Sweet Chocolate For Every Moment.</p>
            <p>Nikmati kelezatan dessert cokelat
            untuk setiap momen spesialmu.</p>
        </div>

        <div class="footer-menu">
            <h3>Informasi</h3>
            <a href="tentang_kami.php">Tentang Kami</a>
            <a href="blog.php">Blog & Berita</a>
            <a href="faq.php">FAQ</a>
        </div>

        <div class="footer-menu">
            <h3>Bantuan & Kebijakan</h3>
            <a href="syarat_ketentuan.php">
                Syarat & Ketentuan
            </a>
            <a href="kebijakan_privasi.php">
                Kebijakan Privasi
            </a>
            <a href="kebijakan_pengiriman.php">
                Kebijakan Pengiriman
            </a>
            <a href="kebijakan_pembatalan.php">
                Kebijakan Pembatalan
            </a>
        </div>

        <div class="footer-menu">
            <h3>Hubungi Kami</h3>
            <p>✉ chocolush@gmail.com</p>
            <p>☎ 087772209130</p>
            <p>💗 Customer Service ChocoLush</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 ChocoLush. All Rights Reserved.</p>
    </div>

</footer>

<style>
.footer-chocolush {
    background: #754343;
    color: white;
    padding: 45px 6% 20px;
    margin-top: 60px;
}

.footer-container {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1.5fr 1.2fr;
    gap: 35px;
    max-width: 1400px;
    margin: auto;
}

.footer-brand h2 {
    font-size: 27px;
    margin-top: 0;
}

.footer-brand p,
.footer-menu p {
    color: #f5dfe2;
    line-height: 1.7;
    font-size: 14px;
}

.footer-menu h3 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 17px;
}

.footer-menu a {
    display: block;
    color: #f5dfe2;
    text-decoration: none;
    margin-bottom: 13px;
    font-size: 14px;
}

.footer-menu a:hover {
    color: #ffb6c8;
    text-decoration: underline;
}

.footer-bottom {
    border-top: 1px solid #a77a7a;
    margin-top: 35px;
    padding-top: 15px;
    text-align: center;
    color: #f5dfe2;
    font-size: 13px;
}

@media(max-width: 768px) {
    .footer-container {
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
}

@media(max-width: 480px) {
    .footer-container {
        grid-template-columns: 1fr;
    }
}
</style>
</body>
</html>

</body>

</html>
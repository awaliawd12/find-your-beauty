<?php
require('../../../components/header.php');
require('../../../components/navbar.php');
require_once __DIR__ . '/../../../function/function.php';

if (!isset($_GET["id_produk"])) {
    header("Location: ../../produk/index.php");
    exit;
}

$id_produk = intval($_GET["id_produk"]);
$result = query("SELECT * FROM produk WHERE id_produk = '$id_produk'")[0];
$idUser = $_SESSION["id_user"] ?? null;

// Tambah ke Wishlist
if (isset($_POST["submit"])) {
    if (!$idUser) {
        $_SESSION['msg'] = 'Silakan login terlebih dahulu untuk menambahkan wishlist!';
        header("Location: /find-your-beauty/pages/register/login.php");
        exit;
    }

    $wishlist = mysqli_query($koneksi, "SELECT * FROM wishlist WHERE id_user = '$idUser' AND id_produk = '$id_produk'");
    if (mysqli_num_rows($wishlist) == 0) {
        mysqli_query($koneksi, "INSERT INTO wishlist (id_user, id_produk) VALUES ('$idUser', '$id_produk')");
        if (mysqli_affected_rows($koneksi) > 0) {
            header("Location: ../../wishlist/wishlist.php");
            exit;
        }
    } else {
        $_SESSION['msg'] = 'Produk sudah ada di wishlist!';
        header("Location: detail-product.php?id_produk=$id_produk");
        exit;
    }
}

// Tambah Review
if (isset($_POST["submit_review"])) {
    if ($idUser) {
        $cekReview = mysqli_query($koneksi, "SELECT * FROM review WHERE id_user = '$idUser' AND id_produk = '$id_produk'");
        if (mysqli_num_rows($cekReview) > 0) {
            $_SESSION['msg'] = 'Kamu sudah memberikan review untuk produk ini!';
            header("Location: detail-product.php?id_produk=$id_produk");
            exit;
        }

        $rating = intval($_POST["rating"]);
        $komentar = mysqli_real_escape_string($koneksi, $_POST["komentar"]);
        $tanggal = date("Y-m-d");

        if ($rating > 0 && !empty($komentar)) {
            mysqli_query($koneksi, "INSERT INTO review (id_user, id_produk, rating, komentar, tanggal_review) 
                VALUES ('$idUser', '$id_produk', '$rating', '$komentar', '$tanggal')");
            if (mysqli_affected_rows($koneksi) > 0) {
                $_SESSION['msg'] = 'Review berhasil ditambahkan!';
                header("Location: detail-product.php?id_produk=$id_produk");
                exit;
            } else {
                $_SESSION['msg'] = 'Gagal menambahkan review!';
            }
        }
    }
}

// Ambil Review & Statistik
$review = query("SELECT review.*, user.username, user.foto, user.jenis_kulit FROM review
                INNER JOIN user ON review.id_user = user.id_user
                WHERE review.id_produk = '$id_produk'");

$jumlahReview = count($review);
$totalRating = array_sum(array_column($review, 'rating'));
$rataRating = $jumlahReview > 0 ? round($totalRating / $jumlahReview, 1) : 0;
$rekomendasi = count(array_filter($review, fn($r) => $r['rating'] >= 4));
$persenRekomendasi = $jumlahReview > 0 ? round(($rekomendasi / $jumlahReview) * 100) : 0;
?>

<main class="flex-grow max-w-5xl mx-auto px-4 sm:px-6 md:px-10 py-6">

    <a href="javascript:history.back()" class="inline-block mb-4 bg-[#4a503d] text-[#d9d9c3] text-xs font-semibold rounded-full px-4 py-1 hover:bg-[#3a3a2e] hover:scale-105 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md">
        ← Back
    </a>

    <!-- Info Produk -->
    <section class="flex flex-col md:flex-row md:space-x-10">
        <div class="flex-shrink-0 w-40 sm:w-48 md:w-56">
            <img src="../../admin/foto_produk/<?= $result['foto_produk'] ?>" class="w-full h-auto object-contain rounded-3xl shadow-md bg-white p-2" alt="Foto Produk" />
        </div>
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                <div>
                    <h2 class="text-xl font-semibold"><?= $result["brand_produk"] ?></h2>
                    <p class="text-sm"><?= $result["nama_produk"] ?></p>
                    <p class="text-sm text-[#6b7143] italic"><?= $result["sub_kategori"] ?></p>
                </div>
                <form action="" method="POST">
                    <button type="submit" name="submit" class="mt-4 sm:mt-0 bg-[#4a503d] text-[#d9d9c3] text-xs rounded-full px-4 py-1 hover:bg-[#3a3a2e] hover:scale-105 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md">
                        + Add To Wishlist
                    </button>
                </form>
            </div>

            <!-- Statistik Rating -->
            <div class="flex flex-col sm:flex-row sm:space-x-8 mb-6">
                <div class="flex flex-col items-center justify-center border border-[#3a3a2e] rounded-lg w-20 h-20 mb-4 sm:mb-0">
                    <span class="text-2xl font-semibold"><?= number_format($rataRating, 1) ?></span>
                    <div class="flex space-x-1 mt-1 text-[#e91e63]">
                        <?php for ($i = 0; $i < round($rataRating); $i++): ?>
                            <i class="fas fa-heart animate-bounce"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="flex flex-col justify-center border border-[#3a3a2e] rounded-lg px-4 py-2 text-xs sm:text-sm leading-tight">
                    <p class="flex items-center mb-1"><i class="fas fa-user mr-2"></i> <?= $jumlahReview ?> users</p>
                    <p class="flex items-center mb-1"><i class="fas fa-check-circle mr-2"></i> Reviewed this</p>
                    <p class="flex items-center"><i class="fas fa-user-check mr-2"></i> <?= $persenRekomendasi ?>% users</p>
                    <p class="flex items-center"><i class="fas fa-thumbs-up mr-2"></i> Recommended this</p>
                </div>
            </div>

            <hr class="border-[#3a3a2e] mb-4"/>
            <h3 class="font-semibold mb-2">Description</h3>
            <p class="text-xs sm:text-sm"><?= $result["deskripsi_produk"] ?></p>
        </div>
    </section>

    <!-- Review Member -->
    <section class="mt-10">
        <h3 class="font-semibold text-sm sm:text-base mb-4">MEMBER'S REVIEW</h3>

        <?php if (empty($review)): ?>
            <div class="text-center text-sm text-[#4a4f2a] py-10">
                <i class="fas fa-comment-dots text-3xl mb-3 text-[#4a4f2a]/50"></i>
                <p class="font-semibold">Belum ada review untuk produk ini.</p>
                <p class="text-xs text-[#4a4f2a]/70">Jadilah yang pertama memberikan review dan bantu pengguna lain!</p>
            </div>
        <?php else: foreach ($review as $row): ?>
            <article class="review-card flex flex-col sm:flex-row sm:space-x-4 border border-[#3a3a2e] rounded-lg p-4 mb-6 transition duration-300 ease-in-out hover:shadow-md">
                <div class="flex-shrink-0 text-center sm:text-left mb-2 sm:mb-0">
                    <img src="<?= !empty($row['foto']) ? '../../admin/foto/' . $row['foto'] : '../../admin/foto/default-user.png' ?>" class="review-avatar rounded-full w-16 h-16 object-cover mb-2"/>
                </div>
                <div class="flex-1 text-xs sm:text-sm">
                    <div class="flex space-x-[2px] text-[#e74c3c] mb-2">
                        <?php for ($i = 0; $i < $row['rating']; $i++): ?>
                            <span class="love animate-pulse">❤️</span>
                        <?php endfor; ?>
                    </div>
                    <p><b><?= htmlspecialchars($row["username"]) ?></b> 
                        <span class="ml-2 text-[11px] italic text-[#6b705c]">(Jenis Kulit: <?= htmlspecialchars($row["jenis_kulit"] ?? 'Tidak diketahui') ?>)</span>
                    </p>
                    <p><?= htmlspecialchars($row["komentar"]) ?></p>
                </div>
            </article>
        <?php endforeach; endif; ?>
    </section>

    <!-- Form Review -->
    <div class="mt-8">
        <h3 class="font-semibold text-sm mb-2">Tulis Review Kamu</h3>
        <?php if (!$idUser): ?>
            <p class="text-sm text-red-600 mb-4">Silakan login terlebih dahulu untuk memberikan review.</p>
        <?php else: ?>
            <form method="POST" onsubmit="return validateReviewForm()">
                <label class="block text-sm mb-1">Rating:</label>
                <div class="flex items-center space-x-1 mb-4">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button type="button" class="rating-heart text-2xl transition-transform duration-200" data-value="<?= $i ?>" onclick="setRating(<?= $i ?>)">❤️</button>
                    <?php endfor; ?>
                    <span id="ratingValue" class="ml-2 text-sm font-semibold text-[#e91e63]">0/5</span>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="0">

                <label class="block text-sm mb-1">Komentar:</label>
                <textarea name="komentar" id="komentar" rows="3" class="w-full border rounded px-3 py-2 mb-4" placeholder="Tulis pengalamanmu..."></textarea>
                <button type="submit" name="submit_review" class="bg-[#4a503d] text-[#d9d9c3] px-6 py-2 rounded-full hover:bg-green-700 hover:text-white transform hover:scale-[1.03]">
                    Kirim Review
                </button>
            </form>
        <?php endif; ?>
    </div>
</main>

<script>
function setRating(value) {
    document.getElementById('ratingInput').value = value;
    document.getElementById('ratingValue').textContent = value + '/5';

    const hearts = document.querySelectorAll('.rating-heart');
    hearts.forEach((heart, index) => {
        heart.classList.toggle('text-[#e91e63]', index < value);
        heart.classList.toggle('scale-125', index < value);
    });
}

function validateReviewForm() {
    const rating = parseInt(document.getElementById('ratingInput').value);
    const komentar = document.getElementById('komentar').value.trim();

    if (rating === 0) {
        alert('Silakan pilih rating terlebih dahulu.');
        return false;
    }

    if (komentar === '') {
        alert('Komentar tidak boleh kosong.');
        return false;
    }

    return true;
}
</script>

<?php require('../../../components/footer.php'); ?>

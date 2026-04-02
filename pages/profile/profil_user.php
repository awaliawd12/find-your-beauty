<?php 
require('../../components/header.php');
require('../../components/navbar.php');
require_once __DIR__ . '/../../function/function.php';

if (!isset($_GET['id'])) {
  echo "<script>alert('User tidak ditemukan!'); window.history.back();</script>";
  exit;
}

$idUser = intval($_GET['id']);
$user = query("SELECT * FROM user WHERE id_user = '$idUser'");

if (!$user) {
  echo "<script>alert('User tidak ditemukan!'); window.history.back();</script>";
  exit;
}

$user = $user[0];

// Hitung statistik
$jumlahReview = query("SELECT COUNT(*) as total FROM review WHERE id_user = '$idUser'")[0]['total'];
$jumlahWishlist = query("SELECT COUNT(*) as total FROM wishlist WHERE id_user = '$idUser'")[0]['total'];
$jumlahForum = query("SELECT COUNT(DISTINCT id_forum) as total FROM komentar_forum WHERE id_user = '$idUser'")[0]['total'];
?>

<main class="flex-grow flex flex-col sm:flex-row max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
  <!-- Sidebar (opsional, bisa dihapus kalau tidak perlu) -->
  <aside class="bg-[#4a5523] w-full sm:w-48 text-[#f9f7f0] py-8 px-6 flex flex-col space-y-8">
    <button onclick="window.history.back();" class="flex items-center space-x-3 text-sm font-normal">
   <i class="fas text-lg"></i>
  <span>Back</span>
</button>

  </aside>

  <!-- Profile Info -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-6 sm:space-y-0">
  <div class="flex items-center space-x-6">
    <img 
      alt="User Photo" 
      class="rounded-full w-16 h-16 object-cover shadow-md transition duration-300 hover:scale-105" 
      src="<?= !empty($user['foto']) ? '../admin/foto/' . $user['foto'] : '../admin/foto/default-user.png' ?>"
    />
    <div>
      <p class="text-sm font-normal text-[#4a5523]"><?= $user["nama"] ?></p>
      <span class="inline-block bg-[#f9f7f0] text-xs text-[#4a5523] px-3 py-1 rounded-full font-normal mt-1">
        @<?= $user["username"] ?>
      </span>
      <?php if (!empty($user["jenis_kulit"])): ?>
      <div class="mt-1 text-xs text-[#4a5523]/80">
        Jenis Kulit: <span class="font-medium"><?= htmlspecialchars($user["jenis_kulit"]) ?></span>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

    <!-- Info Ringkasan -->
    <div class="mt-8 flex flex-wrap justify-start gap-10 max-w-3xl text-xs font-normal text-[#4a5523]">
      <div class="flex flex-col items-center px-4">
        <span>Reviews</span>
        <span class="mt-1"><?= $jumlahReview ?></span>
      </div>
      <div class="border-l border-[#4a5523] h-6"></div>
      <div class="flex flex-col items-center px-4">
        <span>Wishlist</span>
        <span class="mt-1"><?= $jumlahWishlist ?></span>
      </div>
      <div class="border-l border-[#4a5523] h-6"></div>
      <div class="flex flex-col items-center px-4">
        <span>Forum</span>
        <span class="mt-1"><?= $jumlahForum ?></span>
      </div>
    </div>
  </section>
</main>

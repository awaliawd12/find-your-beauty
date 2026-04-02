<?php 
require('../../components/header.php');
require('../../components/navbar.php');
require_once __DIR__ . '/../../function/function.php';

if (!isset($_SESSION['id_user']) || !isset($_SESSION['level'])) {
    header("Location: ../register/login.php");
    exit;
  }

$idUser = $_SESSION["id_user"];
$user = query("SELECT * FROM user WHERE id_user = '$idUser'")[0];
$jumlahReview = query("SELECT COUNT(*) as total FROM review WHERE id_user = '$idUser'")[0]['total'];
$jumlahWishlist = query("SELECT COUNT(*) as total FROM wishlist WHERE id_user = '$idUser'")[0]['total'];
$jumlahForum = query("SELECT COUNT(DISTINCT id_forum) as total FROM komentar_forum WHERE id_user = '$idUser'")[0]['total'];
?>

<main class="flex-grow flex flex-col sm:flex-row max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">

  <!-- Sidebar -->
  <aside class="bg-[#4a5523] w-full sm:w-48 text-[#f9f7f0] py-8 px-6 flex flex-col space-y-8">
    <?php 
    $menu = [
      ['href' => 'profile.php', 'icon' => 'fa-user', 'text' => 'My Profil'],
      ['href' => 'edit_profile.php', 'icon' => 'fa-edit', 'text' => 'Edit Profil'],
      ['href' => '../wishlist/wishlist.php', 'icon' => 'fa-heart', 'text' => 'Wishlist'],
    ];
    foreach ($menu as $item): ?>
      <a href="<?= $item['href'] ?>" class="flex items-center space-x-3 text-sm font-normal transition duration-200 hover:bg-[#f9f7f0] hover:text-[#4a5523] px-3 py-2 rounded-md">
        <i class="fas <?= $item['icon'] ?> text-lg"></i>
        <span><?= $item['text'] ?></span>
      </a>
    <?php endforeach; ?>
  </aside>

  <!-- Profile Content -->
  <section class="flex-grow py-8 px-6">

    <!-- Notifikasi Sukses -->
    <?php if (isset($_SESSION['message'])): ?>
      <div id="alert-box" class="mb-4 p-3 rounded-md bg-green-100 text-green-700 text-sm border border-green-300 transition-opacity duration-500">
        <?= $_SESSION['message']; unset($_SESSION['message']); ?>
      </div>
    <?php endif; ?>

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

    <!-- Summary Info -->
    <div class="mt-8 flex flex-wrap justify-start gap-10 max-w-3xl text-xs font-normal text-[#4a5523]">
      <?php 
        $summary = [
          ['label' => 'Reviews', 'value' => $jumlahReview],
          ['label' => 'Wishlist', 'value' => $jumlahWishlist],
          ['label' => 'Forum', 'value' => $jumlahForum],
        ];
        foreach ($summary as $i => $item): ?>
          <?php if ($i !== 0): ?>
            <div class="border-l border-[#4a5523] h-6"></div>
          <?php endif; ?>
          <div class="flex flex-col items-center px-4 hover:scale-105 transition-transform duration-300">
            <span><?= $item['label'] ?></span>
            <span class="mt-1 font-semibold text-base"><?= $item['value'] ?></span>
          </div>
      <?php endforeach; ?>
    </div>

  </section>
</main>

<!-- JavaScript untuk auto-hide alert -->
<script>
  setTimeout(() => {
    const alertBox = document.getElementById('alert-box');
    if (alertBox) {
      alertBox.style.opacity = '0';
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 3000);
</script>
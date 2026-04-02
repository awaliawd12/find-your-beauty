<?php 
include_once('../../components/header.php');
include_once('../../components/navbar.php'); 
include_once('../../function/function.php');

// Ambil semua review & user terkait
$query = "SELECT review.*, user.username, user.foto, produk.nama_produk, produk.foto_produk, produk.id_produk
          FROM review INNER JOIN user ON user.id_user = review.id_user
          INNER JOIN produk ON produk.id_produk = review.id_produk
          WHERE produk.id_produk IS NOT NULL";
$result = query($query);

// Ambil Top 3 Members
$topMembers = query("SELECT user.id_user, user.username, user.foto, COUNT(review.id_review) AS total_review
                     FROM user INNER JOIN review ON review.id_user = user.id_user
                     GROUP BY user.id_user ORDER BY total_review DESC 
                     LIMIT 3");
?>


<!-- Banner image full screen with animation -->
<section class="w-full mt-6 py-6 overflow-hidden">
  <img
  class="w-full h-[500px] object-cover rounded-xl shadow-md hover:shadow-xl transition-transform duration-1000 ease-in-out scale-100 hover:scale-105 animate-fade-in"
  src="../../assets/bannerreview.png"
  alt="Banner Review" />

</section>


<!-- Main content -->
<main class="flex flex-col md:flex-row gap-6 max-w-7xl mx-auto px-4 py-6">
  
  <!-- Left content: Trending Reviews -->
  <section class="w-full md:w-2/3">
    <h2 class="text-[15px] font-semibold italic font-serif mb-3 border-b border-gray-300 pb-1" style="font-family: 'Playfair Display', serif;">
      Trending Reviews
    </h2>

    <!-- Review cards -->
    <?php foreach ($result as $row) : ?>
      <article class="border border-gray-200 rounded-md p-4 mb-6 flex gap-4 transition-all duration-300 transform hover:shadow-md hover:scale-[1.015] bg-white animate-fade-in">
        <a href="../products/detail/detail-product.php?id_produk=<?= $row['id_produk'] ?>">
          <img alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="w-[100px] h-[100px] object-contain rounded"
               height="100" src="../admin/foto_produk/<?= $row['foto_produk'] ?>" width="100"/>
        </a>
        <div class="flex-1 text-[11px] font-sans text-gray-900">
          <div class="flex items-center gap-2 mb-1">
            <img class="w-7 h-7 rounded-full object-cover"
                 src="<?= !empty($row['foto']) ? '../admin/foto/' . $row['foto'] : '../admin/foto/default-user.png' ?>" 
                 height="30" width="30"/>
            <a href="../profile/profil_user.php?id=<?= $row['id_user'] ?>" class="font-semibold text-[12px] text-[#4f5730] hover:underline">
              @<?= htmlspecialchars($row['username']) ?>
            </a>
          </div>
          <p class="text-[12px] mb-1 text-red-600"><?= str_repeat('❤️', $row['rating']) ?></p>
          <p class="flex items-center gap-1 text-[11px] text-gray-700 mb-1">
            <i class="fas fa-check-circle text-[#4f5730]"></i>
            <em>Recommendation</em>
          </p>
          <p class="text-[11px]"><?= htmlspecialchars($row['komentar']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <!-- Right content: Top Members -->
  <aside class="w-full md:w-1/3 bg-white border border-gray-200 rounded-md p-4 text-[11px] font-sans text-gray-900">
    <h3 class="text-[13px] font-semibold italic font-serif mb-4" style="font-family: 'Playfair Display', serif;">
      Top Members
    </h3>
    <ul class="space-y-4">
      <?php foreach ($topMembers as $member): ?>
        <li class="flex items-center justify-between gap-3 transition-all duration-300 hover:scale-[1.02] hover:bg-gray-50 rounded-md p-2">

          <div class="flex items-center gap-2">
            <img class="w-7 h-7 rounded-full object-cover"
                 src="<?= !empty($member['foto']) ? '../admin/foto/' . $member['foto'] : '../admin/foto/default-user.png' ?>" 
                 width="30" height="30"
                 alt="Profile picture of <?= htmlspecialchars($member['username']) ?>" />
            <div class="flex flex-col">
              <a href="../profile/profil_user.php?id=<?= $member['id_user'] ?>" class="text-[#4f5730] hover:underline font-medium">
                @<?= htmlspecialchars($member['username']) ?>
              </a>
              <span class="text-[10px] text-gray-500"><?= $member['total_review'] ?> reviews</span>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </aside>
</main>

<?php include_once('../../components/footer.php'); ?>

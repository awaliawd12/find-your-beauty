<?php 
require('../../components/header.php'); 
require('../../components/navbar.php'); 
require_once __DIR__ . '/../../function/function.php';

// Ambil produk dengan rating tertinggi dan jumlah review terbanyak
$result = query("SELECT p.id_produk, p.nama_produk, p.jenis_kulit, p.foto_produk,
  COUNT(r.id_review) AS jumlah_review, AVG(r.rating) AS rata_rating
  FROM review r INNER JOIN produk p ON p.id_produk = r.id_produk
  GROUP BY p.id_produk HAVING jumlah_review >= 1 
  ORDER BY rata_rating DESC, jumlah_review DESC LIMIT 6");
?>

<main class="flex-grow max-w-7xl mx-auto px-3 py-6">
  <h2 class="font-playfair italic font-bold text-center text-sm sm:text-base text-[#3a3a3a] mb-6 border-t border-b border-[#3a3a3a] py-2">
    Best Recommendation Products This Month
  </h2>

  <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php foreach ($result as $row): ?>
      <a href="/find-your-beauty/pages/products/detail/detail-product.php?id_produk=<?= $row["id_produk"] ?>" 
        class="no-underline text-inherit group transition duration-500 ease-in-out transform hover:scale-[1.02] hover:rotate-[0.3deg]">
        <article class="bg-[#ede9d0] rounded-2xl p-4 flex flex-col items-center text-center shadow-sm hover:shadow-xl transition-shadow duration-300 animate-fade-in-down">
          <img class="mb-3 w-[100px] h-[130px] object-contain rounded-2xl bg-white p-2 transition duration-500 group-hover:scale-105 shadow" 
            src="../admin/foto_produk/<?= htmlspecialchars($row['foto_produk']) ?>" 
            alt="<?= htmlspecialchars($row['nama_produk']) ?>" 
            width="100" height="130" />

          <h3 class="font-bold text-xs leading-tight text-[#3a3a3a]">
            <?= htmlspecialchars($row["nama_produk"]) ?>
          </h3>

          <p class="text-[10px] mt-1 text-gray-700">
            Jenis Kulit:<br/>
            <b><?= htmlspecialchars($row["jenis_kulit"]) ?></b>
          </p>

          <p class="text-xs mt-1 text-red-500 font-medium">
            Rating: <?= number_format($row["rata_rating"], 1) ?> ❤️
          </p>

          <p class="text-[10px] text-gray-500 italic">
            <?= $row["jumlah_review"] ?> review
          </p>
        </article>
      </a>
    <?php endforeach; ?>
  </section>
</main>

<?php require('../../components/footer.php'); ?>

<?php 
  include_once('../../components/header.php'); 
  include_once('../../components/navbar.php'); 
  require_once __DIR__ . '/../../function/function.php';

  // Ambil kata kunci pencarian jika ada
  $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

  // Query data artikel (dengan atau tanpa filter)
  if (!empty($search)) {
    $query = "SELECT * FROM artikel 
              WHERE judul_artikel LIKE '%$search%' 
              OR penulis LIKE '%$search%' 
              OR konten LIKE '%$search%'
              OR kategori_artikel LIKE '%$search%' 
              ORDER BY id_artikel DESC";
  } else {
    $query = "SELECT * FROM artikel ORDER BY id_artikel DESC";
  }

  $result = query($query);
?>

<!-- Main content -->
<main class="flex-grow px-6 py-6 max-w-6xl mx-auto">
  <!-- latest article heading -->
  <div class="flex items-center justify-center space-x-3 mb-6">
    <hr class="border-t border-[#3a3b1a] w-24"/>
    <h2 class="italic-playfair text-[#3a3b1a] text-lg select-text">
      Latest Article
    </h2>
    <hr class="border-t border-[#3a3b1a] w-24"/>
  </div>

  <!-- Search Form -->
  <form method="GET" class="mb-6 flex items-center gap-3 flex-wrap justify-center">
    <input
      type="text"
      name="search"
      placeholder="Search article..."
      value="<?= htmlspecialchars($search) ?>"
      class="border border-[#3a3b1a] rounded-md px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-[#3a3b1a] min-w-[240px]"
    >
    <button
      type="submit"
      class="bg-[#3a3b1a] text-[#f3f0d7] text-sm font-semibold px-4 py-1 rounded-md"
    >
      Search
    </button>
    <?php if (!empty($search)) : ?>
      <a href="artikel.php" class="text-[#3a3b1a] underline text-sm ml-2">Reset</a>
    <?php endif; ?>
  </form>

  <!-- latest articles cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <?php if (count($result) > 0) : ?>
      <?php foreach($result as $row) : ?>
        <article class="bg-[#f3f0d7] rounded-xl p-4 max-w-md mx-auto sm:mx-0 
        transform transition duration-200 hover:scale-[1.03] hover:shadow-md cursor-pointer animate-fadeIn" style="min-width: 320px;">
          <img 
            alt="<?= htmlspecialchars($row['judul_artikel']) ?>" 
            class="rounded-xl mb-3 w-full object-cover" 
            height="180" 
            src="../admin/file_artikel/<?= $row['foto_artikel'] ?>" 
            width="320"
          />
          <a href="detail-article.php?id=<?= $row["id_artikel"] ?>">
            <h3 class="text-sm font-semibold text-[#000000cc] mb-1 leading-snug">
              <?= $row["judul_artikel"] ?>
            </h3>
          </a>
          <p class="text-[9px] text-[#3a3b1a] font-light">
            by <?= $row["penulis"] ?>
          </p>
        </article>
      <?php endforeach ?>
    <?php else : ?>
      <p class="text-sm text-center italic text-gray-500 col-span-full">No articles found for "<strong><?= htmlspecialchars($search) ?></strong>"</p>
    <?php endif; ?>
  </div>
</main>

<?php include_once('../../components/footer.php'); ?>

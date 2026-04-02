<?php 
  require('../../components/header.php'); 
  require_once __DIR__ . '/../../function/function.php';

  $produk = [];
  $limit = 9; // jumlah produk per halaman
  $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $offset = ($page - 1) * $limit;
  $total_produk = 0;
  $total_halaman = 1;
  $search = '';

  if (isset($_GET["category"])) {
    $category = mysqli_real_escape_string($koneksi, $_GET["category"]);
    $search = isset($_GET["search"]) ? mysqli_real_escape_string($koneksi, $_GET["search"]) : '';

    // Hitung total data
    $count_query = "SELECT COUNT(*) as total FROM produk WHERE kategori_produk = '$category'";
    if (!empty($search)) {
      $count_query .= " AND (
        nama_produk LIKE '%$search%' OR 
        brand_produk LIKE '%$search%' OR
        kategori_produk LIKE '%$search%' OR
        sub_kategori LIKE '%$search%' OR 
        jenis_kulit LIKE '%$search%' OR 
        deskripsi_produk LIKE '%$search%'
      )";
    }
    $result = mysqli_query($koneksi, $count_query);
    $row = mysqli_fetch_assoc($result);
    $total_produk = $row['total'];
    $total_halaman = ceil($total_produk / $limit);

    // Query produk
    $query = "SELECT * FROM produk WHERE kategori_produk = '$category'";
    if (!empty($search)) {
      $query .= " AND (
        nama_produk LIKE '%$search%' OR 
        brand_produk LIKE '%$search%' OR
        kategori_produk LIKE '%$search%' OR
        sub_kategori LIKE '%$search%' OR 
        jenis_kulit LIKE '%$search%' OR 
        deskripsi_produk LIKE '%$search%'
      )";
    }
    $query .= " LIMIT $limit OFFSET $offset";
    $produk = query($query);
  }
?> 

<style>
  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap');
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');
  *, *::before, *::after {
    box-sizing: border-box;
  }
  body {
    margin: 0;
    font-family: 'Outfit', sans-serif;
    background-color: #f3f0e7;
    color: #484a38;
    line-height: 1.5;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  a {
    color: inherit;
    text-decoration: none;
  }
  a:hover, a:focus {
    text-decoration: underline;
  }
  main {
    flex: 1 0 auto;
    max-width: 1440px;
    margin: 0 auto 3rem auto;
    padding: 0 1rem;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .section-title {
    background: #e6e2d6;
    padding: 12px 52px;
    border-radius: 28px;
    margin-bottom: 1rem;
    font-weight: 700;
    letter-spacing: 6px;
    font-family: 'Poppins', sans-serif;
    color: #484a38;
    user-select: none;
  }
  .product-grid {
    width: 100%;
    max-width: 1200px;
    display: grid;
    gap: 2rem 3rem;
  }
  @media(min-width: 768px) {
    .product-grid {
      grid-template-columns: 1fr 1fr 1fr;
    }
  }
  @media(max-width:767px){
    .product-grid {
      grid-template-columns: 1fr;
      gap: 2rem 2rem;
    }
  }
  .product-card {
    background: white;
    border-radius: 16px;
    padding: 1rem;
    box-shadow: 0 1px 5px rgb(0 0 0 / 0.1);
    display: flex;
    justify-content: center;
    align-items: center;
    transition: transform 0.2s ease;
  }
  .product-card:hover {
    transform: scale(1.03);
  }
  .product-card img {
    max-width: 140px;
    border-radius: 12px;
    max-height: 160px;
    object-fit: contain;
    user-select: none;
  }
  
</style>

<main>
  <h2 class="section-title" aria-label="Section Title <?= strtoupper($category) ?>" tabindex="0">
    <?= strtoupper($category) ?>
  </h2>

  <!-- Search Form -->
  <form method="GET" style="margin-bottom: 2rem; display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
    <input
      type="text"
      name="search"
      placeholder="Search product..."
      value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
      style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 8px; min-width: 250px;"
    >
    <button
      type="submit"
      style="background-color: #4a503d; color: #fff; border: none; border-radius: 8px; padding: 8px 16px; cursor: pointer;"
    >
      Search
    </button>
  </form>

  <!-- Tombol Back -->
  <div style="text-align: center; margin-bottom: 20px;">
    <a href="javascript:history.back()" class="inline-block mb-4 bg-[#4a503d] text-[#d9d9c3] 
    text-xs sm:text-sm font-semibold rounded-full px-4 py-1 hover:bg-[#3a3a2e] transition">Back</a>
  </div>

  <!-- Product Grid -->
  <div class="product-grid">
    <?php if (count($produk) > 0): ?>
      <?php foreach ($produk as $produk_item) : ?>
        <div class="product-card img">
          <a href="detail/detail-product.php?id_produk=<?= $produk_item['id_produk'] ?>">
            <img src="../admin/foto_produk/<?= $produk_item['foto_produk'] ?>" alt="<?= htmlspecialchars($produk_item['nama_produk']) ?>" loading="lazy" />
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align: center; font-style: italic; color: #777;">No products found.</p>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <?php if ($total_halaman > 1): ?>
    <div style="margin-top: 2rem; text-align: center;">
      <?php if ($page > 1): ?>
        <a href="?category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>" class="inline-block bg-[#4a503d] text-[#d9d9c3] text-sm rounded px-4 py-1 mx-1 hover:bg-[#3a3a2e] transition">Prev</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
        <a href="?category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&page=<?= $i ?>"
           class="inline-block text-sm rounded px-3 py-1 mx-1
           <?= $i == $page ? 'bg-[#4a503d] text-white font-bold' : 'bg-[#e6e2d6] text-[#4a503d]' ?>">
          <?= $i ?>
        </a>
      <?php endfor; ?>

      <?php if ($page < $total_halaman): ?>
        <a href="?category=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>" class="inline-block bg-[#4a503d] text-[#d9d9c3] text-sm rounded px-4 py-1 mx-1 hover:bg-[#3a3a2e] transition">Next</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</main>

<?php require('../../components/footer.php'); ?>

<?php 
include_once('../../components/header.php');
include_once('../../components/navbar.php');
include_once('../../function/function.php');

if (!isset($_SESSION['id_user']) || !isset($_SESSION['level'])) {
  header("Location: ../register/login.php");
  exit;
}

$idUser = $_SESSION["id_user"];

// Handle simpan/update catatan
if (isset($_POST['simpan_catatan'])) {
  $idWishlist = $_POST['id_wishlist'];
  $catatan = htmlspecialchars(trim($_POST['catatan']));

  // Update catatan berdasarkan ID wishlist
  $queryUpdate = "UPDATE wishlist SET catatan = '$catatan' WHERE id_wishlist = $idWishlist AND id_user = $idUser";
  mysqli_query($koneksi, $queryUpdate);
  
  $_SESSION['catatan_tersimpan'] = $idWishlist;
  header("Location: wishlist.php#catatan-$idWishlist");
  exit;
}

// Hapus wishlist
if (isset($_GET["delete"])) {
  $id = $_GET["delete"];
  $query = "DELETE FROM wishlist WHERE id_wishlist = $id AND id_user = $idUser";
  mysqli_query($koneksi, $query);
  header("Location: wishlist.php");
  exit;
}

// Ambil wishlist
$query = "SELECT wishlist.id_wishlist, wishlist.catatan, produk.* FROM wishlist
          INNER JOIN produk ON produk.id_produk = wishlist.id_produk
          WHERE wishlist.id_user = '$idUser'";
$result = mysqli_query($koneksi, $query);
$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
  $rows[] = $row;
}
$numRow = count($rows);
?>

<main class="flex-grow px-4 py-6 max-w-3xl mx-auto w-full">
  <div class="flex justify-center items-center mb-6 space-x-6">
    <h2 class="italic font-semibold text-base border-b border-[#4a4f2a] pb-1">My Wishlist</h2>
    <p class="text-xs">Total Produk : <?= $numRow ?></p>
  </div>

  <section class="space-y-6">
    <?php if ($numRow == 0): ?>
      <div class="text-center text-sm text-[#4a4f2a] py-12">
        <i class="fas fa-heart-broken text-3xl text-[#4a4f2a]/50 mb-4"></i>
        <p class="font-semibold">Wishlist kamu masih kosong</p>
        <p class="text-xs text-[#4a4f2a]/70">Yuk, tambahkan produk yang kamu suka ke wishlist!</p>
      </div>
    <?php else: foreach ($rows as $row): ?>
      <article id="catatan-<?= $row['id_wishlist'] ?>" class="bg-[#f0edd2] rounded-lg p-4 flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 border border-[#4a4f2a]/30 transition duration-200 transform hover:scale-[1.02] hover:shadow-md cursor-pointer animate-fadeIn">
        <div class="bg-white rounded-lg p-3 flex-shrink-0 w-20 h-20 flex items-center justify-center">
          <img alt="label" class="max-w-full max-h-full object-contain" height="80" src="../admin/foto_produk/<?= $row['foto_produk'] ?>" width="80"/>
        </div>
        <div class="flex-1 flex flex-col space-y-1 text-xs sm:text-sm">
          <strong class="text-[#4a4f2a]">
            <?= $row["nama_produk"] ?><br>
            <?= $row["brand_produk"] ?><br>
            <span><?= $row["jenis_kulit"] ?></span>
          </strong>

          <form method="post" class="mt-3 flex flex-col sm:flex-row items-start sm:items-center gap-2 relative">
            <input type="hidden" name="id_wishlist" value="<?= $row['id_wishlist'] ?>">
            <textarea name="catatan" placeholder="Tambahkan catatan..." class="w-full p-2 rounded border text-xs"><?= htmlspecialchars($row['catatan']) ?></textarea>

            <?php if (!isset($_SESSION['catatan_tersimpan']) || $_SESSION['catatan_tersimpan'] != $row['id_wishlist']): ?>
              <button type="submit" name="simpan_catatan" class="bg-[#4a4f2a] text-white rounded px-3 py-1 text-xs hover:bg-[#6b7143] transition-all duration-200">Simpan Catatan</button>
            <?php else: ?>
              <span class="text-green-700 text-xs font-medium animate-fade-in transition-opacity duration-500" id="notif-<?= $row['id_wishlist'] ?>">✓ Catatan disimpan</span>
              <script>
                setTimeout(() => {
                  const notif = document.getElementById('notif-<?= $row['id_wishlist'] ?>');
                  if (notif) notif.style.display = 'none';
                }, 2000);
              </script>
            <?php endif; ?>
          </form>

          <div class="flex space-x-4 mt-3">
            <a href="wishlist.php?delete=<?= $row["id_wishlist"] ?>" class="bg-[#4a4f2a] text-[#d9d9d9] rounded-full px-4 py-1 text-[10px] sm:text-xs font-light hover:bg-red-600 hover:text-white transform hover:scale-[1.02]" onclick="return confirm('Apakah Anda yakin ingin menghapus wishlist?')">Hapus</a>
            <a href="../products/detail/detail-product.php?id_produk=<?= $row['id_produk'] ?>" class="bg-[#4a4f2a] text-[#d9d9d9] rounded-full px-4 py-1 text-[10px] sm:text-xs font-light hover:bg-[#6b7143] hover:text-white transform hover:scale-[1.02]">Lihat Produk</a>
          </div>
        </div>
      </article>
    <?php endforeach; unset($_SESSION['catatan_tersimpan']); endif; ?>
  </section>
</main>

<?php include_once('../../components/footer.php'); ?>

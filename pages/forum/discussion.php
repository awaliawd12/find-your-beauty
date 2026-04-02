<?php 
  include_once('../../components/header.php'); 
  include_once('../../components/navbar.php'); 

  if (!isset($_SESSION['id_user']) || !isset($_SESSION['level'])) {
    header("Location: ../register/login.php");
    exit;
  }

  require_once __DIR__ . '/../../function/function.php';

  // Tangkap input pencarian
  $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

  // Query forum berdasarkan pencarian
  if (!empty($search)) {
    $forum = query("SELECT * FROM forum WHERE judul_forum LIKE '%$search%'");
  } else {
    $forum = query("SELECT * FROM forum");
  }
?>

</header>
<main class="flex-grow px-4 py-6 bg-white w-full">
  <h2 class="italic-playfair text-[#4a5523] text-lg mb-4 border-b border-[#4a5523] w-fit pb-1">
    Discussion Forum
  </h2>

  <!-- Search Form -->
<form method="GET" class="mb-6 flex flex-wrap items-center gap-2">
  <input
    type="text"
    name="search"
    value="<?= htmlspecialchars($search) ?>"
    placeholder="Search forum..."
    class="border border-[#4a5523] rounded-md px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-[#4a5523]"
    style="min-width: 220px;"
  >
  <button
    type="submit"
    class="bg-[#4a5523] text-[#f3f1e7] text-sm font-semibold px-4 py-1 rounded-md"
  >
    Search
  </button>

  <?php if (!empty($search)): ?>
    <a href="discussion.php" class="text-[#4a5523] underline text-sm ml-2">Batal</a>
  <?php endif; ?>
</form>


  <!-- Forum Grid -->
  <section aria-label="Discussion forum categories" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 max-w-full">
    <?php if (count($forum) > 0): ?>
      <?php foreach($forum as $row) : ?>
      <article class="bg-[#f3f1e7] rounded-xl p-4 flex flex-col items-center space-y-3 shadow-sm transform transition duration-200 hover:scale-105 hover:shadow-md">

        <img alt="Ilustrasi Forum" class="w-24 h-24 rounded-3xl object-cover" height="100" src="../admin/image/forum.png" width="100"/>
        <p class="text-[#4a5523] font-semibold text-sm text-center italic">
          <?= $row["judul_forum"] ?>
        </p>
        <a 
  href="chat-forum.php?id=<?= $row["id_forum"] ?>" 
  class="bg-[#4a5523] text-[#f3f1e7] text-xs font-semibold px-5 py-1 rounded-sm transform transition duration-150 ease-in-out hover:scale-105 active:scale-95 hover:bg-[#5d6b36] hover:shadow-md" 
  type="button"
>
  + Join
</a>

      </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-sm text-gray-500 col-span-full text-center italic">No forums found for "<?= htmlspecialchars($search) ?>"</p>
    <?php endif; ?>
  </section>
</main>

<?php include_once('../../components/footer.php'); ?>

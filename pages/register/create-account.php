<?php include_once('../../components/header.php'); ?>
<?php include_once('../../components/navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Find Your Glow App - Create Account</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Roboto&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  <style>
    *,
*::before,
*::after {
  box-sizing: border-box;
}

:root {
  --olive-green: #4a5533;
  --light-olive: #f7f6f1;
  --dark-olive: #3d461f;
}

body {
  margin: 0;
  font-family: 'Roboto', sans-serif;
  background: var(--dark-olive);
  color: var(--olive-green);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

main {
  flex-grow: 1;
  padding: 3rem 2rem 5rem;
  max-width: 900px;
  width: 100%;
  margin: 2rem auto;
  background: #f7f6f1;
  box-shadow: 0 10px 25px rgba(0,0,0,0.07);
  border-radius: 12px;
}

h1 {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  text-align: center;
  margin-bottom: 2rem;
  color: var(--olive-green);
}

form {
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

label {
  font-weight: 600;
  font-size: 0.9rem;
  margin-bottom: 0.4rem;
}

input[type="text"],
input[type="password"],
input[type="email"] {
  width: 100%;
  border: 1px solid #ccc;
  padding: 0.5rem 0.75rem;
  border-radius: 6px;
  font-size: 1rem;
  color: #333;
  font-family: inherit;
  background: white;
  outline: none;
  transition: border 0.2s;
}

input:focus {
  border-color: var(--olive-green);
}

.profile-picture-container {
  display: flex;
  justify-content: center;
  margin-bottom: 1.5rem;
  position: relative;
}

.profile-picture {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid var(--olive-green);
  background-color: transparent;
}

.profile-picture-label {
  position: absolute;
  bottom: 0;
  right: calc(50% - 45px);
  background-color: var(--olive-green);
  color: #fff;
  font-size: 0.75rem;
  padding: 0.2rem 0.6rem;
  border-radius: 999px;
  cursor: pointer;
  transform: translateY(50%);
  transition: background-color 0.3s ease;
}

.profile-picture-label:hover {
  background-color: var(--dark-olive);
}

#foto {
  display: none;
}

button[type="submit"] {
  background-color: var(--olive-green);
  color: #fff;
  font-weight: bold;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  padding: 0.8rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
  margin-top: 1rem;
}

button:hover {
  background-color: var(--dark-olive);
}

@media (max-width: 600px) {
  main {
    padding: 2rem 1rem;
    border-radius: 0;
    box-shadow: none;
  }
}

  </style>
</head>
<body>

<?php
require_once '../../function/function.php';

if (isset($_POST["submit"])) {
  if (register($_POST, $_FILES) > 0) {
    echo "<script>document.location.href = 'login.php';</script>";
  }
}
?>

<main>
  <h1>Create Account</h1>
  <form action="" method="POST" enctype="multipart/form-data" aria-label="Create Account Form" autocomplete="off">

    <!-- FOTO PREVIEW -->
    <div class="profile-picture-container">
      <img src="../../assets/default-profile.png" alt="Profile Preview" id="profilePreview" class="profile-picture" />
      <label for="foto" class="profile-picture-label">Pilih Foto</label>
    </div>
    <input type="file" name="foto" id="foto" accept="image/*" onchange="previewFoto()" required />

    <!-- FORM FIELDS -->
    <div class="form-group">
      <label for="name">Name</label>
      <input id="name" name="name" type="text" placeholder="Name" required />
    </div>

    <div class="form-group">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" placeholder="Username" required />
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" placeholder="Email" required />
    </div>

    <div class="form-group">
      <label for="jenis_kulit">Jenis Kulit</label>
      <input id="jenis_kulit" name="jenis_kulit" type="jenis_kulit" placeholder="jenis_kulit" required />
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="Password" required />
    </div>

    <div class="form-group">
      <label for="confirm_password">Confirm Password</label>
      <input id="confirm_password" name="confirm_password" type="password" placeholder="Confirm Password" required />
    </div>

    <button type="submit" name="submit">REGISTER</button>
  </form>
</main>

<script>
  function previewFoto() {
    const file = document.getElementById('foto').files[0];
    const preview = document.getElementById('profilePreview');
    const reader = new FileReader();

    reader.onloadend = function () {
      preview.src = reader.result;
    }

    if (file) {
      reader.readAsDataURL(file);
    }
  }
</script>

<?php include_once('../../components/footer.php'); ?>
</body>
</html>

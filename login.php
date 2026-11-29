<?php
// Public page. No session is created here; authenticate.php creates it only after a successful login.
$loginFailed = isset($_GET["error"]);

$pageTitle = "Login";
require_once __DIR__ . "/includes/header.php";
?>
  <main class="page narrow">
    <h1>Login</h1>

    <?php if ($loginFailed) { ?>
      <p class="error">Invalid username or password.</p>
    <?php } ?>

    <form action="authenticate.php" method="post">
      <label for="userName">Username</label>
      <input type="text" id="userName" name="userName" maxlength="100" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <div class="actions">
        <button type="submit">Login</button>
      </div>
    </form>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>

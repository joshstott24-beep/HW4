<?php require_once __DIR__ . "/authorization.php"; ?>
<?php if (isLoggedIn()) { ?>
  <nav>
    <a href="card-list.php">Gift Card List</a>
    <?php if (hasRole([ROLE_ADMIN])) { ?>
      <a href="card-add.php">Add Gift Card</a>
      <a href="cust-add.php">Add Customer</a>
    <?php } ?>
    <?php if (hasRole(REDEEM_ROLES)) { ?>
      <a href="redeem.php">Redeem Gift Card</a>
    <?php } ?>
    <?php if (hasRole([ROLE_CUSTOMER])) { ?>
      <a href="customer-profile.php">My Profile</a>
    <?php } ?>
    <a href="logout.php">Logout</a>
    <span class="nav-user">Logged in as <?= htmlspecialchars($_SESSION["userName"], ENT_QUOTES, "UTF-8") ?> (<?= htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8") ?>)</span>
  </nav>
<?php } ?>

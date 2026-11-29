<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";
require_once __DIR__ . "/includes/authorization.php";

// Admin only (Requirements Document use case 7).
requireRole([ROLE_ADMIN]);

$errors = [];
$created = null;
$firstName = "";
$lastName = "";
$userName = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    requireValidCsrfToken();

    $firstName = getPostValue("firstName");
    $lastName = getPostValue("lastName");
    $userName = getPostValue("userName");
    // Passwords are not trimmed: spaces are part of the password.
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    $errors = validateCustomer($firstName, $lastName, $userName, $password);

    // The username must not already be in use, ignoring upper/lower case
    // (the same rule as the UNIQUE index on USER.userName).
    if (count($errors) === 0) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM USER WHERE userName = :userName COLLATE NOCASE");
        $stmt->execute(["userName" => $userName]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors[] = "That username is already in use. Choose a different username.";
        }
    }

    if (count($errors) === 0) {
        try {
            // Create the USER and its ACCOUNT together: both are saved, or neither is.
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO USER (userName, password, firstName, lastName, role)
                 VALUES (:userName, :password, :firstName, :lastName, :role)"
            );
            $stmt->execute([
                "userName" => $userName,
                "password" => password_hash($password, PASSWORD_DEFAULT),
                "firstName" => $firstName,
                "lastName" => $lastName,
                "role" => ROLE_CUSTOMER
            ]);
            $newUserId = (int) $pdo->lastInsertId();

            // USER 1 --< ACCOUNT: a customer needs an account to hold reward points.
            $stmt = $pdo->prepare(
                "INSERT INTO ACCOUNT (userId, accountType, points) VALUES (:userId, :accountType, :points)"
            );
            $stmt->execute(["userId" => $newUserId, "accountType" => "Standard", "points" => 0]);
            $newAccountId = (int) $pdo->lastInsertId();

            $pdo->commit();
            newCsrfToken();

            // Requirements Document use case 7: upon submission, show the user information.
            $created = [
                "userId" => $newUserId,
                "userName" => $userName,
                "firstName" => $firstName,
                "lastName" => $lastName,
                "role" => ROLE_CUSTOMER,
                "accountId" => $newAccountId,
                "accountType" => "Standard",
                "points" => 0
            ];
            $firstName = "";
            $lastName = "";
            $userName = "";
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            // The UNIQUE rule on USER.userName also blocks a duplicate saved at the same moment.
            $errors[] = "The customer could not be created. The username may already be in use.";
        }
    }
}

$pageTitle = "Add Customer";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page narrow">
    <h1>Add Customer</h1>

    <?php if ($created) { ?>
      <p class="success"><strong>Customer created.</strong></p>
      <p><strong>User ID:</strong> <?= $created["userId"] ?></p>
      <p><strong>Username:</strong> <?= htmlspecialchars($created["userName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Name:</strong> <?= htmlspecialchars($created["firstName"] . " " . $created["lastName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Role:</strong> <?= htmlspecialchars($created["role"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Account ID:</strong> <?= $created["accountId"] ?> (<?= htmlspecialchars($created["accountType"], ENT_QUOTES, "UTF-8") ?>, <?= number_format($created["points"]) ?> points)</p>
      <h2>Add another customer</h2>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
      <ul class="errors">
        <?php foreach ($errors as $error) { ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
        <?php } ?>
      </ul>
    <?php } ?>

    <form action="cust-add.php" method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">

      <label for="firstName">First Name</label>
      <input type="text" id="firstName" name="firstName" maxlength="100" value="<?= htmlspecialchars($firstName, ENT_QUOTES, "UTF-8") ?>" required>

      <label for="lastName">Last Name</label>
      <input type="text" id="lastName" name="lastName" maxlength="100" value="<?= htmlspecialchars($lastName, ENT_QUOTES, "UTF-8") ?>" required>

      <label for="userName">Username</label>
      <input type="text" id="userName" name="userName" maxlength="50" value="<?= htmlspecialchars($userName, ENT_QUOTES, "UTF-8") ?>" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" minlength="8" maxlength="72" required>

      <div class="actions">
        <button type="submit">Add Customer</button>
        <a href="card-list.php" class="cancel">Cancel</a>
      </div>
    </form>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>

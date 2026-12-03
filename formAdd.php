<?php // open PHP block
    session_start(); // start/resume the session so we can read stored values
    $error = $_SESSION['form_error'] ?? ''; // get the error message from the session, or '' if none
    $old   = $_SESSION['form_old'] ?? []; // get the previously typed values, or an empty array
    unset($_SESSION['form_error'], $_SESSION['form_old']); // delete them so they show only once
/* close PHP block */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>add student</title>
  <style>
    body {
      width: 100%;
      display: flex;
      align-items: center;
      flex-direction: column;
    }
    form {
      display: flex;
      align-items: left;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 10px;
    }
    form .form_field {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    form .form_label {
      font-size: 16px;
      font-weight: 600;
    }
    .error { color: #c0392b; font-weight: 600; }
    .cancel_link,
    button {
      padding: 4px 8px;
      border: 1px solid #767676;
      border-radius: 3px;
      background: #efefef;
      color: #000;
      text-decoration: none;
      font-size: 13.33px;
    }
  </style>
</head>
<body>

  <form action="addPerson.php" method="POST">
    <?php if ($error !== ''): /* only if there is an error to show */ ?>
      <p class="error"><?= htmlspecialchars($error) /* print the error safely escaped */ ?></p>
    <?php endif; /* end of the error check */ ?>

    <div class="form_group">
      <label class="form_label" for="form_nom">Last Name:</label><br/>
      <input type="text" id="form_nom" class="form_field" name="nom" required
        value="<?= htmlspecialchars($old['nom'] ?? '') /* refill last name (escaped) */ ?>">
    </div>
    <div class="form_group">
      <label class="form_label" for="form_prenom">First Name:</label><br/>
      <input type="text" id="form_prenom" class="form_field" name="prenom" required
        value="<?= htmlspecialchars($old['prenom'] ?? '') /* refill first name (escaped) */ ?>">
    </div>
    <div class="form_group">
      <label class="form_label" for="form_points">Points:</label><br/>
      <input type="number" id="form_points" class="form_field" name="points" required
        value="<?= htmlspecialchars($old['points'] ?? '') /* refill points (escaped) */ ?>">
    </div>

    <div class="buttons">
      <button type="submit">Add</button>
      <a href="index.php" class="cancel_link">Annuler</a>
    </div>
  </form>

</body>
</html>
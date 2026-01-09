<?php
$flash = get_flash();
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= $title ?? "Application" ?></title>
</head>
<body style="font-family: Arial, sans-serif;">

<header style="padding:10px; border-bottom:1px solid #ddd; margin-bottom:15px;">
  <strong>Touche pas au klaxon</strong>

  <span style="margin-left:20px;">
    <?php if ($user): ?>
      Connecté en tant que <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
      (<?= htmlspecialchars($user['email']) ?>)
      — <a href="/logout">Déconnexion</a>
      <?php if ((int)$user['is_admin'] === 1): ?>
        — <a href="/admin">Espace admin</a>
      <?php endif; ?>
    <?php else: ?>
      <a href="/login">Connexion</a>
    <?php endif; ?>
  </span>
</header>

<?php if ($flash): ?>
  <div style="padding:10px; border:1px solid #ccc; margin:10px 0;">
    <?= htmlspecialchars($flash['message']) ?>
  </div>
<?php endif; ?>

<main>
  <?= $content ?>
</main>

</body>
</html>

<h1>Agences</h1>

<ul>
  <?php foreach ($agencies as $a): ?>
    <li><?= htmlspecialchars($a['name']) ?></li>
  <?php endforeach; ?>
</ul>

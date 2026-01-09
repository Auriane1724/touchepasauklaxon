<h1>Liste des trajets</h1>

<?php if ((int)($_SESSION['user']['is_admin'] ?? 0) === 1): ?>
  <p><a href="/trips/create">Créer un trajet</a></p>
<?php endif; ?>

<?php if (empty($trips)): ?>
  <p>Aucun trajet disponible pour le moment.</p>
<?php else: ?>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>Départ</th>
      <th>Arrivée</th>
      <th>Date départ</th>
      <th>Date arrivée</th>
      <th>Places</th>
      <th>Actions</th>
    </tr>

    <?php foreach ($trips as $t): ?>
      <tr>
        <td><?= htmlspecialchars($t['departure']) ?></td>
        <td><?= htmlspecialchars($t['arrival']) ?></td>
        <td><?= htmlspecialchars($t['departure_at']) ?></td>
        <td><?= htmlspecialchars($t['arrival_at']) ?></td>
        <td><?= (int)$t['available_seats'] ?> / <?= (int)$t['total_seats'] ?></td>
        <td><a href="/trips/<?= (int)$t['id'] ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

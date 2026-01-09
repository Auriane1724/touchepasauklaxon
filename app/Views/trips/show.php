<h1>Détails du trajet</h1>

<p><strong>Auteur :</strong>
  <?= htmlspecialchars($trip['first_name'] . ' ' . $trip['last_name']) ?>
</p>

<p><strong>Téléphone :</strong> <?= htmlspecialchars($trip['phone']) ?></p>
<p><strong>Email :</strong> <?= htmlspecialchars($trip['email']) ?></p>

<p><strong>Nombre total de places :</strong> <?= (int)$trip['total_seats'] ?></p>
<p><strong>Places disponibles :</strong> <?= (int)$trip['available_seats'] ?></p>

<p><a href="/trips">Retour</a></p>

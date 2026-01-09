<h1>Créer un trajet</h1>

<form method="post" action="/trips">
  <div style="margin-bottom:10px;">
    <label>Départ</label><br>
    <select name="departure_agency_id" required>
      <option value="">-- choisir --</option>
      <?php foreach ($agencies as $a): ?>
        <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div style="margin-bottom:10px;">
    <label>Destination</label><br>
    <select name="arrival_agency_id" required>
      <option value="">-- choisir --</option>
      <?php foreach ($agencies as $a): ?>
        <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div style="margin-bottom:10px;">
    <label>Date et heure de départ</label><br>
    <input type="datetime-local" name="departure_at" required>
  </div>

  <div style="margin-bottom:10px;">
    <label>Date et heure d'arrivée</label><br>
    <input type="datetime-local" name="arrival_at" required>
  </div>

  <div style="margin-bottom:10px;">
    <label>Nombre total de places</label><br>
    <input type="number" name="total_seats" min="1" max="8" required>
  </div>

  <div style="margin-bottom:10px;">
    <label>Auteur (contact)</label><br>
    <select name="author_user_id" required>
      <option value="">-- choisir --</option>
      <?php foreach ($users as $u): ?>
        <option value="<?= (int)$u['id'] ?>">
          <?= htmlspecialchars($u['last_name'] . ' ' . $u['first_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <button type="submit">Enregistrer</button>
  <a href="/trips">Annuler</a>
</form>

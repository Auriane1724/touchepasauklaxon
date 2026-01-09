<h1>Agences</h1>
<p><a href="/admin/agencies/create">Créer une agence</a></p>

<p><a href="/admin">← Retour admin</a></p>

<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>Nom</th>
    <th>Actions</th>
  </tr>

  <?php foreach ($agencies as $a): ?>
    <tr>
      <td><?= htmlspecialchars($a['name']) ?></td>
      <td>
        <form method="post" action="/admin/agencies/<?= (int)$a['id'] ?>/delete" style="display:inline;">
          <button type="submit" onclick="return confirm('Supprimer cette agence ?');">
            Supprimer
          </button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>


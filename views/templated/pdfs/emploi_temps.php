<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Emploi du Temps</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; margin: 20px; }
  h1 { color: #004080; text-align: center; }
  h2 { color: #333; margin-top: 20px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th, td { border: 1px solid #ccc; padding: 6px; text-align: center; font-size: 11px; }
  th { background-color: #f0f8ff; }
  .info { margin-bottom: 15px; }
</style>
</head>
<body>
  <h1>Emploi du Temps</h1>
  <div class="info">
    <p><strong>Étudiant :</strong> <?= htmlspecialchars($student_nom ?? '-') ?></p>
    <p><strong>Classe :</strong> <?= htmlspecialchars($classe ?? '-') ?> | <strong>Filière :</strong> <?= htmlspecialchars($filiere ?? '-') ?></p>
  </div>
  
  <?php foreach (['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'] as $jour): 
       if (!empty($emplois_du_temps[$jour])): ?>
    <h2><?= ucfirst($jour) ?></h2>
    <table>
      <thead>
        <tr>
          <th>Heure</th>
          <th>Matière</th>
          <th>Enseignant</th>
          <th>Salle</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($emplois_du_temps[$jour] as $seance): ?>
        <tr>
          <td><?= htmlspecialchars(substr($seance['heure_debut'] ?? '--', 0, 5)) ?> - <?= htmlspecialchars(substr($seance['heure_fin'] ?? '--', 0, 5)) ?></td>
          <td><?= htmlspecialchars($seance['libelle_matiere'] ?? '-') ?></td>
          <td><?= htmlspecialchars($seance['nom_enseignant'] ?? '-') ?></td>
          <td><?= htmlspecialchars($seance['libelle_salle'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; endforeach; ?>
  
  <?php if (empty($emplois_du_temps) || !array_filter($emplois_du_temps)): ?>
    <p>Aucun emploi du temps disponible pour votre classe.</p>
  <?php endif; ?>
</body>
</html>
<?php
require_once __DIR__ . '/../config/app.php';
requireLogin();
$currentUser = getCurrentUser();
$pageTitle   = 'Rapports — ' . APP_NAME;
$db = getDB();

$annee = (int)(isset($_GET['annee']) ? $_GET['annee'] : date('Y'));

$recettes = $db->prepare("
    SELECT MONTH(date_paiement) AS mois, SUM(montant_paye) AS total
    FROM quittances
    WHERE YEAR(date_paiement) = ? AND statut IN ('paye','partiel')
    GROUP BY mois ORDER BY mois
");
$recettes->execute(array($annee));
$recettesData = array_fill(1, 12, 0);
foreach ($recettes->fetchAll() as $r) $recettesData[$r['mois']] = (float)$r['total'];

$chargesType = $db->prepare("
    SELECT type, SUM(montant) AS total
    FROM charges WHERE YEAR(date_charge) = ?
    GROUP BY type ORDER BY total DESC
");
$chargesType->execute(array($annee));
$chargesType = $chargesType->fetchAll();

$tauxOcc = $db->query("
    SELECT COUNT(*) AS total,
           SUM(CASE WHEN statut='occupe' THEN 1 ELSE 0 END) AS occupes
    FROM logements
")->fetch();
$taux = $tauxOcc['total'] > 0 ? round($tauxOcc['occupes'] / $tauxOcc['total'] * 100) : 0;

$topImpayes = $db->query("
    SELECT CONCAT(l.prenom,' ',l.nom) AS locataire,
           SUM(q.montant_total - q.montant_paye) AS dette
    FROM quittances q
    JOIN contrats c ON q.contrat_id = c.id
    JOIN locataires l ON c.locataire_id = l.id
    WHERE q.statut IN ('retard','partiel','en_attente')
    GROUP BY l.id ORDER BY dette DESC LIMIT 5
")->fetchAll();

$totalRecettes = array_sum($recettesData);
$totalChargesQ = $db->prepare("SELECT COALESCE(SUM(montant),0) FROM charges WHERE YEAR(date_charge)=?");
$totalChargesQ->execute(array($annee));
$totalCharges = (float)$totalChargesQ->fetchColumn();
$benefice = $totalRecettes - $totalCharges;

$moisNoms = array('Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Rapports</h4>
  <form method="GET" class="d-flex gap-2">
    <select name="annee" class="form-select form-select-sm" style="width:auto">
      <?php for ($y = date('Y'); $y >= date('Y')-5; $y--): ?>
      <option value="<?php echo $y; ?>" <?php echo $annee==$y?'selected':''; ?>><?php echo $y; ?></option>
      <?php endfor; ?>
    </select>
    <button class="btn btn-outline-primary btn-sm">Filtrer</button>
  </form>
</div>

<!-- KPI -->
<div class="row g-4 mb-4">
  <div class="col-sm-4">
    <div class="card border-0 shadow-sm text-center">
      <div class="card-body">
        <div class="fs-4 fw-bold text-success"><?php echo formatMontant($totalRecettes); ?></div>
        <div class="text-muted small">Recettes <?php echo $annee; ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card border-0 shadow-sm text-center">
      <div class="card-body">
        <div class="fs-4 fw-bold text-danger"><?php echo formatMontant($totalCharges); ?></div>
        <div class="text-muted small">Charges <?php echo $annee; ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="card border-0 shadow-sm text-center">
      <div class="card-body">
        <div class="fs-4 fw-bold <?php echo $benefice >= 0 ? 'text-primary' : 'text-danger'; ?>"><?php echo formatMontant($benefice); ?></div>
        <div class="text-muted small">Bénéfice net <?php echo $annee; ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="fw-bold">Recettes mensuelles <?php echo $annee; ?></h6>
      </div>
      <div class="card-body">
        <canvas id="chartRecettes" height="120"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body text-center d-flex flex-column justify-content-center">
        <h6 class="fw-bold mb-3">Taux d'occupation</h6>
        <div class="display-1 fw-bold <?php echo $taux >= 75 ? 'text-success' : ($taux >= 50 ? 'text-warning' : 'text-danger'); ?>">
          <?php echo $taux; ?>%
        </div>
        <div class="text-muted mt-2"><?php echo $tauxOcc['occupes']; ?> / <?php echo $tauxOcc['total']; ?> logements occupés</div>
        <div class="progress mt-3" style="height:10px">
          <div class="progress-bar <?php echo $taux >= 75 ? 'bg-success' : ($taux >= 50 ? 'bg-warning' : 'bg-danger'); ?>"
               style="width:<?php echo $taux; ?>%"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="fw-bold">Top impayés</h6>
      </div>
      <div class="card-body">
        <?php if (empty($topImpayes)): ?>
          <p class="text-center text-muted py-3"><i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>Aucun impayé</p>
        <?php else: ?>
        <?php foreach ($topImpayes as $i): ?>
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <span><?php echo htmlspecialchars($i['locataire']); ?></span>
          <strong class="text-danger"><?php echo formatMontant($i['dette']); ?></strong>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="fw-bold">Charges par type — <?php echo $annee; ?></h6>
      </div>
      <div class="card-body">
        <?php if (empty($chargesType)): ?>
          <p class="text-center text-muted py-3">Aucune charge cette année</p>
        <?php else: ?>
        <?php foreach ($chargesType as $ch): ?>
        <?php $pct = $totalCharges > 0 ? round($ch['total']/$totalCharges*100) : 0; ?>
        <div class="mb-2">
          <div class="d-flex justify-content-between">
            <small><?php echo htmlspecialchars($ch['type']); ?></small>
            <small class="fw-bold"><?php echo formatMontant($ch['total']); ?> (<?php echo $pct; ?>%)</small>
          </div>
          <div class="progress" style="height:6px">
            <div class="progress-bar bg-danger" style="width:<?php echo $pct; ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
var ctx = document.getElementById('chartRecettes');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($moisNoms); ?>,
        datasets: [{
            label: 'Recettes (FCFA)',
            data: <?php echo json_encode(array_values($recettesData)); ?>,
            backgroundColor: 'rgba(13,110,253,0.7)',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: function(v) { return new Intl.NumberFormat('fr-FR').format(v); } } }
        }
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

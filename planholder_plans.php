<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_staff_page();

$id = (int)($_GET['id'] ?? 0);

// Planholder name for the heading
$phStmt = $pdo->prepare('SELECT first_name, middle_name, last_name FROM planholders WHERE id = ?');
$phStmt->execute([$id]);
$p = $phStmt->fetch();
if (!$p) {
    header('Location: planholder_plans.php');
    exit;
}
$fullName = trim($p['first_name'] . ' ' . $p['middle_name'] . ' ' . $p['last_name']);

// Plans come from the view
$stmt = $pdo->prepare('SELECT * FROM view_carts WHERE planholder_id = ? ORDER BY created_at DESC, id DESC');
$stmt->execute([$id]);
$plans = $stmt->fetchAll();

$pageTitle = 'Plans of ' . $fullName;
$activeNav = 'planholders';
include __DIR__ . '/includes/header.php';
?>

<header class="page-hero">
  <div class="container">
    <div class="eyebrow-gold mb-2">Planholder</div>
    <h1><?= h($fullName) ?> &ndash; Plans</h1>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="d-flex flex-wrap gap-3 mb-4">
      <a href="planholders.php" class="btn btn-outline-green"><i class="bi bi-arrow-left me-1"></i> Back to the list</a>
      <a href="planholder_view.php?id=<?= $id ?>" class="btn btn-gold">Full profile</a>
    </div>

    <?php if (!$plans): ?>
      <div class="auth-card"><p class="mb-0">This planholder hasn't reserved a plan yet.</p></div>
    <?php else: ?>
      <div class="auth-card p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead><tr><th>Plan</th><th>Term</th><th>Qty</th><th>Monthly payment</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
              <?php foreach ($plans as $a): ?>
                <tr>
                  <td><strong><?= h($a['plan_name']) ?></strong><br><span class="small"><?= h($a['material']) ?></span></td>
                  <td><?= (int)$a['term_years'] ?> years</td>
                  <td><?= (int)$a['quantity'] ?></td>
                  <td><?= peso($a['monthly_amount'] * $a['quantity']) ?></td>
                  <td><span class="status-pill <?= h(strtolower($a['status'])) ?>"><?= h($a['status']) ?></span></td>
                  <!-- <td><?= h(date('M j, Y', strtotime($a['created_at']))) ?></td> -->
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

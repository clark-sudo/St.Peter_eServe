<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_staff_page();

// All carts of all planholders, straight from the view
$plans = $pdo->query('SELECT * FROM view_carts ORDER BY id DESC')->fetchAll();

// Options for the filters
$planNames = [];
foreach ($plans as $a) {
    $planNames[$a['plan_name'] ?? 'Plan removed'] = true;
}
ksort($planNames);
$statuses = ['Pending', 'Approved', 'Cancelled'];

$pageTitle = 'Plans';
$activeNav = 'plans';
include __DIR__ . '/includes/header.php';
?>

<header class="page-hero">
  <div class="container">
    <div class="eyebrow-gold mb-2">Staff</div>
    <h1>Plans</h1>
    <p class="lead" style="max-width:70ch;">Every plan added to cart by the planholders. Search the list or filter by plan and status.</p>
  </div>
</header>

<section class="section">
  <div class="container">

    <div class="row g-3 align-items-end mb-3">
      <div class="col-md-5">
        <label for="plSearch" class="form-label">Search</label>
        <input type="search" id="plSearch" class="form-control" placeholder="Email, plan or material…">
      </div>
      <div class="col-md-3">
        <label for="plPlan" class="form-label">Plan</label>
        <select id="plPlan" class="form-select">
          <option value="">All plans</option>
          <?php foreach (array_keys($planNames) as $pn): ?>
            <option value="<?= h(strtolower($pn)) ?>"><?= h($pn) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label for="plStatus" class="form-label">Status</label>
        <select id="plStatus" class="form-select">
          <option value="">All statuses</option>
          <?php foreach ($statuses as $st): ?>
            <option value="<?= h(strtolower($st)) ?>"><?= h($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 text-md-end">
        <div id="plCount" class="fw-semibold" aria-live="polite"></div>
      </div>
    </div>

    <div class="auth-card p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 data-table" id="plTable">
          <thead>
            <tr><th>Planholder</th><th>Plan</th><th>Term</th><th>Qty</th><th>Monthly payment</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($plans as $a):
                $pname  = $a['plan_name'] ?? 'Plan removed';
                $search = strtolower($a['email'] . ' ' . $pname . ' ' . ($a['material'] ?? ''));
            ?>
              <tr data-search="<?= h($search) ?>" data-plan="<?= h(strtolower($pname)) ?>" data-status="<?= h(strtolower($a['status'])) ?>">
                <td><?= h($a['email']) ?></td>
                <td><strong><?= h($pname) ?></strong><br><span class="small"><?= h($a['material'] ?? '') ?></span></td>
                <td><?= (int)$a['term_years'] ?> years</td>
                <td><?= (int)$a['quantity'] ?></td>
                <td><?= peso($a['monthly_amount'] * $a['quantity']) ?></td>
                <td><span class="status-pill <?= h(strtolower($a['status'])) ?>"><?= h($a['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div id="plEmpty" class="p-4 text-center d-none"></div>
    </div>
  </div>
</section>

<?php
$extraScripts = <<<'JS'
<script>
$(function () {
  var $rows = $('#plTable tbody tr'), total = $rows.length;
  function apply() {
    var q = $.trim($('#plSearch').val()).toLowerCase(),
        plan = $('#plPlan').val(), status = $('#plStatus').val(), shown = 0;
    $rows.each(function () {
      var $r = $(this);
      var ok = (q === '' || String($r.data('search')).indexOf(q) !== -1)
            && (plan === '' || $r.data('plan') === plan)
            && (status === '' || $r.data('status') === status);
      $r.toggle(ok);
      if (ok) shown++;
    });
    $('#plCount').text('Showing ' + shown + ' of ' + total);
    $('#plEmpty')
      .text(total === 0 ? 'No plan applications yet.' : 'No plans match your search.')
      .toggleClass('d-none', shown !== 0);
  }
  $('#plSearch').on('input', apply);
  $('#plPlan, #plStatus').on('change', apply);
  apply();
});
</script>
JS;
include __DIR__ . '/includes/footer.php';

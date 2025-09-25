<?php require __DIR__ . '/db.php'; ?>
<?php include __DIR__ . '/header.php'; ?>

<h2>Oficina de artes</h2>
<?php
$about = $pdo->query("SELECT * FROM quem_somos ORDER BY id DESC LIMIT 1")->fetch();
if ($about):
?>
<h4>Arte mais recente</h4>
  <h5><?= e($about['titulo']) ?></h5>
  <p><?= nl2br(e($about['historia'])) ?></p>
  <?php if ($about['foto_path']): ?>
    <p><img src="<?= e($about['foto_path']) ?>" alt="Foto da empresa" width="150"></p>
  <?php endif; ?>
<?php else: ?>
  <p>Ainda não há conteúdo cadastrado”.</p>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>

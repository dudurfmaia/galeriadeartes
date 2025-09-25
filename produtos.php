<?php
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';

$galeria = $pdo->query("SELECT id, titulo, foto_path FROM quem_somos WHERE foto_path IS NOT NULL AND foto_path != '' ORDER BY id DESC")->fetchAll();
?>

<?php include __DIR__ . '/header.php'; ?>

<h2>Galeria de artes</h2>

<?php if (!$galeria): ?>
  <p>Nenhuma imagem cadastrada.</p>
<?php else: ?>
  <div style="display: flex; flex-wrap: wrap; gap: 15px;">
    <?php foreach ($galeria as $item): ?>
      <div style="width: 150px; border: 1px solid #ccc; padding: 5px; text-align: center;">
        <img src="<?= e($item['foto_path']) ?>" alt="<?= e($item['titulo']) ?>" style="width: 100%; height: 100px; object-fit: cover;">
        <p style="margin: 5px 0; font-size: 14px;"><?= e($item['titulo']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>


<?php $flashItems = flashes(); ?>
<?php if ($flashItems !== []): ?>
  <div class="flash-region container">
    <?php foreach ($flashItems as $flashItem): ?>
      <div class="flash flash--<?= e($flashItem['type']) ?>">
        <span><?= e($flashItem['message']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

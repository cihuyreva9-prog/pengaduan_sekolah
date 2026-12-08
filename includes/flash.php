<?php foreach (take_flashes() as $notice): ?>
    <div class="flash flash-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div>
<?php endforeach; ?>

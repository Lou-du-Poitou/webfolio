<?php require_once __DIR__ . '/../../configs/contents.php' ?>
<?php foreach (PARCOURS as $parcours): ?>
    <div class="card">
        <div class="card-inner">
            <div class="card-header">
                <h3 class="card-title">
                    <?= htmlspecialchars($parcours['title']) ?>
                </h3>
                <p class="card-subtitle">
                    <?= htmlspecialchars(join('-', $parcours['years'])) ?>
                </p>
            </div>

            <?php foreach ($parcours['text'] as $text): ?>
            <p class="card-text"><?= htmlspecialchars($text) ?></p>
            <?php endforeach; ?>
        </div>

        <a 
            class="card-anchor"
            target="_blank"
            href="<?= htmlspecialchars($parcours['link']) ?>"
            aria-label="<?= htmlspecialchars($parcours['title']) ?>"
        ></a>
    </div>
<?php endforeach; ?>
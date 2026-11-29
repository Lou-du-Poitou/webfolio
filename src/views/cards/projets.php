<?php require_once __DIR__ . '/../../configs/contents.php' ?>
<?php foreach (PROJETS as $projet): ?>
    <div class="flipcard" tabindex="0" data-item="flipcard">
        <div class="flipcard-front" data-face="front">
            <div class="flipcard-inner">
                <div class="flipcard-header">
                    <h3 class="flipcard-title">
                        <?= htmlspecialchars($projet['title']) ?>
                    </h3>
                    <p class="flipcard-subtitle">
                        <?= htmlspecialchars($projet['subtitle']) ?>
                    </p>
                </div>

                <?php foreach ($projet['text'] as $text): ?>
                <p class="flipcard-text"><?= htmlspecialchars($text) ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flipcard-back" data-face="back">
            <div class="flipcard-inner">
                <h4 class="flipcard-partitle">Outils utilisés</h4>
                <p class="flipcard-text"><?= htmlspecialchars(join(', ', $projet['tools'])) ?></p>

                <h4 class="flipcard-partitle">Objectifs</h4>
                <?php foreach ($projet['goals'] as $goal): ?>
                <p class="flipcard-text"><?= htmlspecialchars($goal) ?></p>
                <?php endforeach; ?>
                
                <a 
                    class="htlink"
                    href="<?= htmlspecialchars($projet['link']) ?>"
                >Voir le projet</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
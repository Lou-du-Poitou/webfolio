<?php require_once __DIR__ . '/../../configs/contents.php' ?>
<?php foreach (EXPERIENCES as $experience): ?>
    <div class="flipcard" tabindex="0" data-item="flipcard">
        <div class="flipcard-front" data-face="front">
            <div class="flipcard-inner">
                <div class="flipcard-header">
                    <h3 class="flipcard-title">
                        <?= htmlspecialchars($experience['title']) ?>
                    </h3>
                    <p class="flipcard-subtitle">
                        Durée: 
                        <?= htmlspecialchars($experience['duration']) ?>
                    </p>
                </div>

                <?php foreach ($experience['text'] as $text): ?>
                <p class="flipcard-text"><?= htmlspecialchars($text) ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flipcard-back" data-face="back">
            <div class="flipcard-inner">
                <h4 class="flipcard-partitle">Compétences mobilisées</h4>
                <ul class="flipcard-list">
                    <?php foreach ($experience['skills'] as $skill): ?>
                    <li><?= htmlspecialchars($skill) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a 
                    class="htlink"
                    href="<?= htmlspecialchars($experience['link']) ?>"
                >Plus d'informations</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
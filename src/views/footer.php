<?php
require_once __DIR__ . '/../configs/constants.php';
require_once __DIR__ . '/../configs/contents.php';
?>
    </main>
    <footer class="footer">
        <div class="footer-inner">
            <div>
                <span
                    class="footer-label"
                    id="footer-label-social"
                >Mes réseaux</span>
                <nav
                    class="footer-social"
                    aria-labelledby="footer-label-social"
                >
                    <?php foreach (RESEAUX as $reseau): ?>
                    <a
                        href="<?= htmlspecialchars($reseau["link"]) ?>"
                        title="<?= htmlspecialchars($reseau["title"]) ?>"
                        aria-label="<?= htmlspecialchars($reseau["label"]) ?>"
                    >
                        <?= iconElement(...$reseau["icon"]) ?>
                    </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div>
                <small class="footer-author">
                    <a 
                        href="<?= htmlspecialchars(SELF_SOURCE) ?>" 
                        class="htlink"
                    ><?= htmlspecialchars(SELF_TYPE) ?></a>, 
                    <?= htmlspecialchars(SELF_AUTHOR) ?>
                </small>

                <small class="footer-copyright">
                    &copy; <?= date('Y') ?> Tous droits réservés
                </small>
            </div>
        </div>
    </footer>
</body>
</html>
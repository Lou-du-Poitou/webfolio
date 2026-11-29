<?php
require_once __DIR__ . '/../../elements/icons.php';
?>
<!-- Boutons de navigation d'un carousel  -->
<div class="carousel-buttons">
    <button class="carousel-prev"
        type="button"
        aria-label="Précédent"
        tabindex="-1"
        data-prev
    >
        <?= iconElement('solid', 'arrow-left') ?>
    </button>

    <button class="carousel-next"
        type="button"
        aria-label="Suivant"
        tabindex="-1"
        data-next
    >
        <?= iconElement('solid', 'arrow-right') ?>
    </button>
</div>
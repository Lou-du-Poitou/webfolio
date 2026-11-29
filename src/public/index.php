<?php
require_once __DIR__ . '/../configs/constants.php';

require_once __DIR__ . '/../elements/icons.php';
?>
<?php require __DIR__ . '/../views/header.php'; ?>
<div class="main-container">
    <section class="hero">
        <div class="hero-text">
            <h1 class="hero-title"><?= htmlspecialchars(SELF_AUTHOR) ?></h1>

            <p class="hero-description">
                Étudiant en deuxième année de licence informatique à Tours, participant au 
                concours <a href="https://www.pepite-centre.fr/" class="htlink">Pépite</a> 2026.
                <br>
                Passionné d'informatique et de développement web.
            </p>

            <div class="hero-buttons">
                <a class="button-solid"
                    href="mailto:<?= htmlspecialchars(SELF_EMAIL) ?>"
                >
                    Me contacter
                </a>

                <a class="button-regular"
                    href="#parcours"
                >
                    Mon parcours
                </a>
            </div>
        </div>

        <img
            class="hero-image"
            alt="Photo de <?= htmlspecialchars(SELF_AUTHOR) ?>"
            src="assets/images/LouPepite.webp"
        >
    </section>

    <section class="section"
        id="parcours"
    >
        <div class="section-header">
            <h2 class="section-title">Mon parcours</h2>
            <p class="section-description">Decouvrez ci-dessous mon parcours d'étude du Lycée jusqu'à aujourd'hui</p>
        </div>

        <div class="section-cards">
            <!-- Cartes du parcours -->
            <?php require __DIR__ . '/../views/cards/parcours.php'; ?>
        </div>
    </section>

    <section id="experiences"
        class="section"
    >
        <div class="section-header">
            <h2 class="section-title">Mes expériences</h2>
            <p class="section-description">Decouvrez ci-dessous mes différentes expériences professionnelles/sportives</p>
        </div>

        <div class="carousel" tabindex="0" data-item="carousel">
            <div class="carousel-inner" data-inner>
                <!-- Cartes des expériences -->
                <?php require __DIR__ . '/../views/cards/experiences.php'; ?>
            </div>

            <?php require __DIR__ . '/../views/carousel/buttons.php'; ?>
        </div>
    </section>

    <section id="projets"
        class="section"
    >
        <div class="section-header">
            <h2 class="section-title">Mes projets</h2>
            <p class="section-description">Decouvrez ci-dessous les différents projets que j'ai développé ou auxquels j'ai contribué</p>
        </div>

        <div class="carousel" tabindex="0" data-item="carousel">
            <div class="carousel-inner" data-inner>
                <!-- Cartes des projets -->
                <?php require __DIR__ . '/../views/cards/projets.php'; ?>
            </div>

            <?php require __DIR__ . '/../views/carousel/buttons.php'; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>
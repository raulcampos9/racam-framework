<?php

require_once __DIR__ . '/../data/hero.php';

?>

<section class="hero">

    <div class="container">

        <div class="hero-content">

            <h1>
                <?= $hero['title']; ?>
            </h1>

            <p>
                <?= $hero['subtitle']; ?>
            </p>

            <div class="hero-buttons">

                <a
                    href="<?= $hero['button_link']; ?>"
                    class="btn btn-light btn-lg">

                    <?= $hero['button_text']; ?>

                </a>

            </div>

        </div>

    </div>

</section>
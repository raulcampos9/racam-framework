<?php

require_once __DIR__ . '/../data/services.php';

?>

<section class="services">

    <div class="container">

        <h2>Nuestros Servicios</h2>

        <div class="services-grid">

            <?php foreach ($services as $service): ?>

                <div class="service-card">

                    <h3>
                        <?= $service['title']; ?>
                    </h3>

                    <p>
                        <?= $service['description']; ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>
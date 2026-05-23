<?php

require_once __DIR__ . '/../data/services.php';

?>

<section
    class="services"
    id="services">

    <div class="container">

        <?php

        $title = 'Nuestros Servicios';

        $subtitle = 'Soluciones profesionales para tu negocio';

        include __DIR__ . '/../components/section-title.php';

        ?>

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
<?php

$title = $title ?? 'Título';

$subtitle = $subtitle ?? '';

?>

<div class="section-title">

    <h2>
        <?= $title; ?>
    </h2>

    <?php if ($subtitle): ?>

        <p>
            <?= $subtitle; ?>
        </p>

    <?php endif; ?>

</div>
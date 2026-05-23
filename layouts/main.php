<?php

include __DIR__ . '/../templates/header.php';

include __DIR__ . '/../templates/navbar.php';

if (isset($page_file)) {

    include $page_file;

}

include __DIR__ . '/../templates/footer.php';

?>
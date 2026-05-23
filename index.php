<?php

require_once __DIR__ . '/core/init.php';

$page = $_GET['page'] ?? 'home';

$page_file = __DIR__ . '/pages/' . $page . '.php';

if (!file_exists($page_file)) {

    $page_file = __DIR__ . '/pages/404.php';

}

include __DIR__ . '/layouts/main.php';

?>
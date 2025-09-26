<?php

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/aside.php';

?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1><?= isset($title) ? $title . ' Page' : '' ?></h1>
    </div><!-- End Page Title -->

    <?= $content ?? '' ?>
</main><!-- End #main -->

<?php

include __DIR__ . '/../includes/footer.php';
include __DIR__ . '/../includes/foot.php';

?>
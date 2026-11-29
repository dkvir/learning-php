<?php require base_path('views/partials/header.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<section class="p-10">
    <h1 class="text-lg font-semibold"><?= "$heading" ?></h1>
    <p class="mt-5"><?= htmlspecialchars($note['body']) ?></p>
</section>

<?php require  base_path('views/partials/footer.php') ?>
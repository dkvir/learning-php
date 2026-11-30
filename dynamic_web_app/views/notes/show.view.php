<?php require base_path('views/partials/header.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<section class="p-10">
    <h1 class="text-lg font-semibold"><?= "$heading" ?></h1>
    <p class="mt-5"><?= htmlspecialchars($note['body']) ?></p>

    <footer class="mt-6">
        <a href="/note/edit?id=<?= $note['id'] ?>" class="text-blue-500 text-sm border border-current px-4 py-2 rounded">Edit</a>
    </footer>


    <!-- <form method="POST">
        <input type="hidden" name="_method" value="DELETE">
        <input type="hidden" name="id" value="<?= $note['id'] ?>">
        <button class="text-sm text-red-500">Delete</button>
    </form> -->
</section>

<?php require  base_path('views/partials/footer.php') ?>
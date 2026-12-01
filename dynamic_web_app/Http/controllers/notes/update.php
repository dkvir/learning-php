<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$note = $db->query('select * from notes where id = :id', [
    'id' => $_POST['id']
])->findOrFail();

$currentUserId = 2;

authorize($note['user_id'] == $currentUserId);

$errors = [];

if(count($errors)) {
    view('notes/edit.view.php', [
        'heading' => 'Edit A Note',
        'errors' => $errors,
        'note' => $note
    ]); 
};

$db->query('update notes set body = :body where id = :id', [
    'id' => $_POST['id'],
    'body' => $_POST['body'],
]);

header('location: /notes');
die();

?>
<?php 

use Core\Database;

$config = require base_path('config.php');
$db = new DataBase($config['database']);

$note = $db->query('select * from notes where id = :id', [
    'id' => $_GET['id']
])->findOrFail();

$currentUserId = 2;

authorize($note['user_id'] == $currentUserId);

view('notes/show.view.php', [
    'heading' => 'Note',
    'note' => $note
]); 

?>
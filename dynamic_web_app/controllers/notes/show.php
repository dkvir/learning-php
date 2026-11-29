<?php 

$config = require 'config.php';
$db = new DataBase($config['database']);

$heading = 'Note';

$note = $db->query('select * from notes where id = :id', [
    'id' => $_GET['id']
])->findOrFail();

$currentUserId = 2;

authorize($note['user_id'] == $currentUserId);

require 'views/notes/show.view.php'; 

?>
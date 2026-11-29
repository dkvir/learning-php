<?php 
use Core\Database;

$config = require base_path('config.php');
$db = new DataBase($config['database']);

$notes = $db->query('select * from notes Where user_id = 2')->get();

view('notes/index.view.php', [
    'heading' => 'My Notes',
    'notes' => $notes
]); 

?>
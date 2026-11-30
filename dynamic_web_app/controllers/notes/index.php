<?php 

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$notes = $db->query('select * from notes Where user_id = 2')->get();

view('notes/index.view.php', [
    'heading' => 'My Notes',
    'notes' => $notes
]); 

?>
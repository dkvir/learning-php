<?php 

$email = $_SESSION['user']['email'] ?? 'Guest';

view('index.view.php', [
    'heading' => "hello, {$email}. welcome from home page",
]); 

?>
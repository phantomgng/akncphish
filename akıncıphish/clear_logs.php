<?php
if (file_exists('logs.json')) file_put_contents('logs.json', '[]');
header('Location: admin.php?pass=' . urlencode($_GET['pass'] ?? ''));
exit;
?>

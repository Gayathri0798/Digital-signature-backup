<?php
$password = 'MySafe$Pass1';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Hash: " . $hash . "\n";
echo "Verify: " . (password_verify($password, $hash) ? "YES" : "NO") . "\n";
?>

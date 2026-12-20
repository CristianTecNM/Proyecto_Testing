<?php
$ch = curl_init('http://localhost/barber/login_admin.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'usuario' => 'admin',
    'password' => 'admin123'
]));
$response = curl_exec($ch);
curl_close($ch);
echo "RESPONSE FROM SERVER:\n" . $response;
?>

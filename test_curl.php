<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-ap1.pusher.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CAINFO, "C:/curl/cacert.pem"); // Ganti dengan jalur lengkap ke file cacert.pem
$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    echo $response;
}
curl_close($ch);
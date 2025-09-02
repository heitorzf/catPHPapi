<?php
header("Content-Type: application/json");
header("Access-control-Allow-Origin: *");
header("Access-control-Allow-Methods: GET, POST, OPTIONS");
header("Access-control-Allow-Headers: Content-Type, Authorization");

$response = array(
    "success" => false,
    "id" => "",
    "url" => ""
);

$url = "https://api.thegatoapi.com/v1/images/search";

$curlHandle = curl_init();
curl_setopt($curlHandle, CURLOPT_URL, $url);
curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, false);
$apiResponse = curl_exec($curlHandle);
$httpcode = curl_getinfo($curlHandle, CURLINFO_HTTP_CODE);
curl_close($curlHandle);

if ($httpcode == 200) {
    $gatoData = json_decode($apiResponse, true);
    
    if (!empty($gatoData) && isset($gatoData[0])) {
        $response = array(
            "success" => true,
            "id" => $gatoData[0]['id'],
            "url" => $gatoData[0]['url']
        );
    }
}

echo json_encode($response);
?>
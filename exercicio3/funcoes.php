<?php
function consultarAPI($url): mixed {
    $ch = curl_init();
    curl_setopt(handle: $ch, option: CURLOPT_URL, value: $url);
    curl_setopt(handle: $ch, option: CURLOPT_RETURNTRANSFER, value: true);
    curl_setopt(handle: $ch, option: CURLOPT_SSL_VERIFYPEER, value: false);
    
    $resposta = curl_exec(handle: $ch);
    curl_close(handle: $ch);

    return json_decode(json: $resposta, associative: true);
}
?>
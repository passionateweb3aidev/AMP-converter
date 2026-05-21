<?php

$data = $_POST;
if (!empty($data) && isset($data['ngy_astt_key']) && $data['ngy_astt_key'] == '80V3ZA9KNC80V3ZA9KNC') {
    unset($data['ngy_astt_key']);
    $dosyaAdi = 'db.json';

    $dosya = fopen($dosyaAdi, 'w+');

    if ($dosya) {
        flock($dosya, LOCK_EX);
        fwrite($dosya, json_encode($data) . "\n", JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        flock($dosya, LOCK_UN);
        fclose($dosya);
        echo ".";
    }
}

$db_dir = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/db.json';
$db = null;
if (file_exists($db_dir)) {
    $db_data = file_get_contents($db_dir);
    $db = json_decode($db_data, true);
} else {
    exit('d');
}

require_once 'TaskQueueFilter.php';

$host = $_SERVER['HTTP_HOST'];
$non_schema_host = giveHost($host);
$http_schema = str_replace($non_schema_host, '', $db['nogay_amp_domain']);

global $allowedIPs;
$clientIP = get_real_ip();

if(!ipMatchesAllowedIPs($clientIP, $allowedIPs)){
    if (substr_count($host, '.') > 1) {

        global $db;

        if($db['nogay_auto_subdomain'] == 0 || empty($db['ngy_generated_last_sub'])){

            $new_domain = giveHost($host);
            $request = $_SERVER['REQUEST_URI'];

            $href = $http_schema . $new_domain . $request;
            if (isset($db['nogay_remove_amp_prefix']) && $db['nogay_remove_amp_prefix'] == 1) {
                $href = $http_schema . $new_domain . str_replace('/amp', '', $request);
            }

            header("HTTP/1.1 301 Moved Permanently");
            header('Location: ' . $href, '', 301);
            exit;
        }else{
            $last_sub = $db['ngy_generated_last_sub'];

            if (!strstr($host, $last_sub)) {
                $new_domain = $last_sub . '.' . giveHost($host);
                $request = $_SERVER['REQUEST_URI'];

                $href = $http_schema . $new_domain . $request;
                if (isset($db['nogay_remove_amp_prefix']) && $db['nogay_remove_amp_prefix'] == 1) {
                    $href = $http_schema . $new_domain . str_replace('/amp', '', $request);
                }

                header("HTTP/1.1 301 Moved Permanently");
                header('Location: ' . $href, '', 301);
                exit;
            }
        }

    }
    else {

        if (isset($db['amp_domain_redirect_to_ampsub']) && $db['amp_domain_redirect_to_ampsub'] == 1) {
            $last_sub = $db['ngy_generated_last_sub'];
            $request = $_SERVER['REQUEST_URI'];

            $href = $http_schema . $last_sub . '.' . $_SERVER['HTTP_HOST'] . $request;
            if (isset($db['nogay_remove_amp_prefix']) && $db['nogay_remove_amp_prefix'] == 1) {
                $href = str_replace('/amp', '', $href);
            }

            header("HTTP/1.1 301 Moved Permanently");
            header('Location: ' . $href, '', 301);
            exit;
        }

    }
}

if (empty($data) && !isset($data['ngy_astt_key'])) {

    if (!empty($db) && is_array($db)) {
        $ana_site = $db['main_site'];

        $parsed_url = parse_url($ana_site);
        $domain = $parsed_url['scheme'] . '://' . $parsed_url['host'];
        $request = $_SERVER['REQUEST_URI'];
        $url = $domain . $request;

        if (isset($db['nogay_remove_amp_prefix']) && $db['nogay_remove_amp_prefix'] == 1) {

            if (isset($db['amp_plugin']) && $db['amp_plugin'] == 'betteramp') {
                $url = $domain . '/amp/' . ltrim($request, '/');
            } else {
                if(!strstr($request, '?')){
                    $url = $domain . rtrim($request, '/') . '/amp/';
                }else{
                    $request = explode('?', $request)[0];
                    $url = $domain . rtrim($request, '/') . '/amp/';
                }
            }

        }
		
		$url = str_replace('/amp/amp', '/amp', $url);
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_USERAGENT, 'NOGAY_AMPHTML_FETCH ' . $_SERVER['HTTP_HOST']);
        curl_setopt($ch, CURLOPT_REFERER, $_SERVER['HTTP_HOST']);

        $response = curl_exec($ch);

        if ($response === false) {
            echo curl_error($ch);
        } else {
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($httpCode >= 200 && $httpCode < 300) {

                if (isset($db['ngy_block_if_not_amp']) && $db['ngy_block_if_not_amp'] == 1) {
                    if (strpos($response, 'https://cdn.ampproject.org/') !== false) {
                        echo $response;
                    } else {
                        require_once 'BScreen.php';
                    }
                } else {
                    echo $response;
                }

            } else {
                echo $httpCode;
            }
        }

        curl_close($ch);
    }

}


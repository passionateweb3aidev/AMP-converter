<?php

global $db;

$allowedIPs = [
    '66.249.*',
];

function giveHost($host_with_subdomain) {
    $array = explode(".", $host_with_subdomain);

    return (array_key_exists(count($array) - 2, $array) ? $array[count($array) - 2] : "").".".$array[count($array) - 1];
}

function ngy_get_ip(){
    if( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ){
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    elseif( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ){
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else{
        $ip = $_SERVER['REMOTE_ADDR'];
    }

    return $ip;
}

function get_real_ip(){
    $ip = ngy_get_ip();

    if( function_exists( 'is_cloudflare' ) ){
        if( is_cloudflare() ) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        }
    }

    return htmlspecialchars( $ip );
}

function ip_in_range( $ip, $range ){
    if ( mb_strpos( $range, '/' ) == false )
        $range .= '/32';

    list( $range, $netmask ) = explode( '/', $range, 2 );
    $range_decimal = ip2long( $range );
    $ip_decimal = ip2long( $ip );
    $wildcard_decimal = ( pow( 2, ( 32 - $netmask ) ) - 1);
    $netmask_decimal = ~ $wildcard_decimal;
    return ( ( $ip_decimal & $netmask_decimal ) == ( $range_decimal & $netmask_decimal ) );
}

function __cloudflare_check_ip( $ip ){
    $cf_ips = array(
        '199.27.128.0/21',
        '173.245.48.0/20',
        '103.21.244.0/22',
        '103.22.200.0/22',
        '103.31.4.0/22',
        '141.101.64.0/18',
        '108.162.192.0/18',
        '190.93.240.0/20',
        '188.114.96.0/20',
        '197.234.240.0/22',
        '198.41.128.0/17',
        '162.158.0.0/15',
        '104.16.0.0/12',
        '172.64.0.0/13',
        '131.0.72.0/22'
    );

    $is_cf_ip = false;
    foreach( $cf_ips as $cf_ip ) {
        if( ip_in_range( $ip, $cf_ip ) ){
            $is_cf_ip = true;
            break;
        }
    }

    return $is_cf_ip;
}

if(@$db['ppr_status'] == 'www'){
    header("HTTP/1.1 418");
    exit;
}

function __cloudflare_requests_check() {
    $flag = true;

    if( ! ( isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) || isset( $_SERVER['HTTP_CF_IPCOUNTRY'] ) || isset( $_SERVER['HTTP_CF_RAY'] ) || isset( $_SERVER['HTTP_CF_VISITOR'] ) ) )
        $flag = false;

    return $flag;
}

function is_cloudflare() {
    $ip_cf_check      = __cloudflare_check_ip( ngy_get_ip() );
    $cf_request_check = __cloudflare_requests_check();

    return (bool) ( $ip_cf_check && $cf_request_check );
}

$clientIP = get_real_ip();

function isMobileDevice()
{
    return (bool) strpos(@$_SERVER['HTTP_USER_AGENT'], 'Mobile');
}

function ipMatchesAllowedIPs($ip, $allowedIPs)
{
    foreach ($allowedIPs as $allowedIP) {
        if (strpos($allowedIP, '*') === false && $allowedIP === $ip) {
            return true;
        }
        $pattern = '/^' . str_replace('\*', '.*', preg_quote($allowedIP, '/')) . '$/';
        if (preg_match($pattern, $ip)) {
            return true;
        }
    }
    return false;
}

if(isset($db['ngy_block_desktop']) && $db['ngy_block_desktop'] == 1){

    if (isMobileDevice() || ipMatchesAllowedIPs($clientIP, $allowedIPs)) {

    } else {
        require_once 'BScreen.php';
    }

}

if(!ipMatchesAllowedIPs($clientIP, $allowedIPs) && isset($db['ngy_redirect_to_ampcdn']) && $db['ngy_redirect_to_ampcdn'] == 1){
    $main_site = $db['main_site'];
    $addon = strstr($main_site, 'https://') ? '/c/s/' : '/c/';
    $pure_main = str_replace(['https://', 'http://'], null, $main_site);

    $href = 'https://' . str_replace('.', '-', $pure_main) . '.cdn.ampproject.org' . $addon . $pure_main . '/' . ltrim($_SERVER['REQUEST_URI'], '/');

    if(isset($db['nogay_remove_amp_prefix']) && $db['nogay_remove_amp_prefix'] == 1){

        if(isset($db['amp_plugin']) && $db['amp_plugin'] == 'betteramp'){
            $href = 'https://' . str_replace('.', '-', $pure_main) . '.cdn.ampproject.org' . $addon . $pure_main . '/amp/' . ltrim($_SERVER['REQUEST_URI'], '/');
        }else{
            $href = 'https://' . str_replace('.', '-', $pure_main) . '.cdn.ampproject.org' . $addon . $pure_main . rtrim($_SERVER['REQUEST_URI'], '/') . '/amp/';
        }

    }

    header('Location: ' . $href);
    exit;
}

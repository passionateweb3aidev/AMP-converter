<?php

/**
 * @author emrenogay.com
 */


if (!function_exists('GetIonCubeLoaderVersion')) {
    function GetIonCubeLoaderVersion()
    {
        if (function_exists('ioncube_loader_iversion')) {
            $version = ioncube_loader_iversion();
            $version = sprintf('%d.%d.%d', $version / 10000, ($version / 100) % 100, $version % 100);
            return $version;
        }
        return false;
    }
}

$versionOfPhp = phpversion();
if(GetIonCubeLoaderVersion() < 14 || (!strstr($versionOfPhp, '7.4') && !strstr($versionOfPhp, '8.1') && !strstr($versionOfPhp, '8.2') && !strstr($versionOfPhp, '8.3'))) {
    ?>
	<!doctype html>
	<html amp lang="tr">
	  <head>
		<meta charset="utf-8">
		<title></title>
		<link rel="canonical" href="/">
		<meta name="viewport" content="width=device-width">
		<script type="application/ld+json">
		  {
			"@context": "http://schema.org",
			"@type": "NewsArticle",
			"headline": "Open-source framework for publishing content",
			"datePublished": "2015-10-07T12:02:41Z",
			"image": [
			  "logo.jpg"
			]
		  }
		</script>
		<style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style><noscript><style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style></noscript>
		<script async src="https://cdn.ampproject.org/v0.js"></script>
	  </head>
	  <body>
		<div class="notice notice notice-error">
            <p>AMP & DMCA eklentisinin çalışabilmesi için <strong>iOncube v14 ve PHP 7.4 veya üzeri gereklidir.</strong> </p>
            <p>Sizin PHP sürümü: <?php echo phpversion() ?></p>
            <p>Sizin ionCube sürümü: <?php var_dump(GetIonCubeLoaderVersion()) ?></p>
        </div>
	  </body>
	</html>
    
    <?php
} else {
    require_once 'vendor/autoload.php';
}
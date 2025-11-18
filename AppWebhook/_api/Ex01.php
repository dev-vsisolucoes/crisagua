<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once 'dompdf/lib/html5lib/Parser.php';
require_once 'dompdf/lib/php-font-lib/src/FontLib/Autoloader.php';
//require_once 'dompdf/lib/php-svg-lib/src/autoload.php';
require_once 'dompdf/src/Autoloader.php';

Dompdf\Autoloader::register();

//use \Dompdf;

$dompdf = new \Dompdf\Dompdf();

//

$html = <<<EOD
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-15">
<link href='http://fonts.googleapis.com/css?family=Give+You+Glory&v2' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Wallpoet&v2' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Love+Ya+Like+A+Sister&v2' rel='stylesheet' type='text/css'>
<style type="text/css">
	body {
		font-family: sans-serif;
	}
	p {
		font-size: 2em;
		background: #eee;
		padding: 1em;
	}
	
	h2 {
		color: #999;
	}
        
        .style1 {font-family: CoreSansMW01-35Light}
        
    @font-face {
      font-family: 'CoreSansMW01-35Light';
      font-style: normal;
      font-weight: normal;
      src: url(http://www.sotisolutions.com/clientes/csi/tmp/Core Sans M W01 35 Light.ttf) format('truetype');
    }        
</style>
</head>
<body>

<span class="style1">teste</span>
        
<h2>Give You Glory</h2>
<p style="font-family: 'Give You Glory', sans-serif;">
  Grumpy wizards make toxic brew for the evil Queen and Jack
</p>

<h2>Wallpoet</h2>
<p style="font-family: 'Wallpoet', sans-serif;">
  Grumpy wizards make toxic brew for the evil Queen and Jack
</p>

<h2>Love Ya Like A Sister</h2>
<p style="font-family: 'Love Ya Like A Sister', sans-serif;">
  Grumpy wizards make toxic brew for the evil Queen and Jack
</p>

</body>
</html>      
EOD;

$dompdf->loadHtml('<div style="page-break-after: always;"></div>hello world');

$dompdf->loadHtml($html);

//$dompdf->loadHtml('');

$dompdf->set_paper('A4','portrait');
//$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

$dompdf->stream();


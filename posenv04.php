<?
	include ('../sisgen/sisg000a.php');
	include ('../sisgen/genct000.php');
	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=$prg";
	
	// variables del reporte
	$cio = recogeDato('cio');
	$nit = recogeDato('nit');
	$repo= recogeDato('repo');
	$zipf= recogeDato('zipf');
	$cufe= recogeDato('cufe');
	$prf = recogeDato('prf');
	$csc = recogeDato('csc');
	$cdp = recogeDato('cdp');
	$arf = recogeDato('arf');
	$clf = recogeDato('clf');
	$em1 = recogeDato('em1');

    $StatusMessage="";
    
    $nomf= "RODRIGUEZ FRANCO Y CIA S C S ORGANIZACION NACIONAL DE COMERCIO ONLY";
    $tit1= " FACTURACION ELECTRONICA - CORREO ELECTRONICO AL ADQUIRIENTE - DIAN VERSION 2 ";
    
	include ('../sisgen/sisg000b.php');
	
    // Datos del documento a enviar
	//$xml = file_get_contents("/Info/www/con/firma/trackid.xml");
	$xml = "/Info/www/con/firma/dianenviv2".$c1.".xml";
	$xml = file_get_contents($xml);
	$DOM = new DOMDocument('1.0', 'utf-8');
	$DOM->loadXML($xml);
    
    $fact = $DOM->getElementsByTagName('Body');
    foreach($fact as $fac) 
        {
        $StatusMessage=$fac->getElementsByTagName("StatusMessage")->item(0)->nodeValue;
        $repo         =$fac->getElementsByTagName("XmlFileName")->item(0)->nodeValue;
        $cufe         =$fac->getElementsByTagName("XmlDocumentKey")->item(0)->nodeValue;
        }
        
//$clf="tel";    

    // Datos del documento a enviar
	$xml = file_get_contents($arf);
	$DOM = new DOMDocument('1.0', 'utf-8');
	$DOM->loadXML($xml);
    
    $fact = $DOM->getElementsByTagName('Invoice');
    foreach($fact as $fac) 
        {
        $prf   =$fac->getElementsByTagName("Prefix")->item(0)->nodeValue;
        $numfac=$fac->getElementsByTagName("ID")->item(0)->nodeValue;
        $nomf  =$fac->getElementsByTagName("RegistrationName")->item(1)->nodeValue;
        $cio   =$fac->getElementsByTagName("RegistrationName")->item(2)->nodeValue;
        $nit   =$fac->getElementsByTagName("CompanyID")->item(2)->nodeValue;
        $em1   =$fac->getElementsByTagName("ElectronicMail")->item(1)->nodeValue;
        }

    $lgt=strlen($prf);
    $csc=strlen($numfac);
    $csc=substr($numfac,$lgt,$csc);
    $em1=trim(strtolower($em1));
    $nit=trim($nit);
    
	// datos del cliente
	$que = "select * from prv00001 where f3='$nit'";
	$res = @pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$cdp= $row['f1'];
		}
		
    //
    $asunto="Factura Electronica # ".$prf."-".$csc." DE ".$nomf;

    $html = '
    <html>
        <head>
            <title>Factura Electronica</title>
        </head>
    <body>
        <table align=left>
            <tr><td align=left>Senores</td></tr>
            <tr><th align=left>'.$cio.'</th></tr>
            <tr><td align=left>Atn. Departamento Contabilidad</td></tr>
            <tr><td><p style='.'height:25px;'.'></p></td></tr>
            <tr><td align=left>Estimados senores:</td></tr>
            <tr><th align=left>Adjunto estamos enviando la Factura Electronica '.$prf.' '.$csc.'.</th></tr>
            <tr><th align=left>CUFE: '.$cufe.'</th></tr>
            <tr><td><p style='.'height:25px;'.'></p></td></tr>
            <tr><td><font size=2><a href=http://pvd.almacenesonly.com/aceptar.php?cdp='.$cdp.'&prf='.$prf.'&csc='.$csc.'>ACEPTAR</a></font></td></tr>
            <tr><td><p style='.'height:10px;'.'></p></td></tr>
            <tr><td align=left>Cordialmente,</td></tr>
            <tr><td align=left>Departamento de Contabilidad</td></tr>
            <tr><td align=left>Almacenes Only</td></tr>
            <tr><td>PBX (57 1) 2127777  Fax (57 1) 2545420</td></tr>
            <tr><td align=left>Bogota D.C. - Colombia.</td></tr>
            <tr><td><p style='.'height:10px;'.'></p></td></tr>
            <tr><td><font size=2><a href=http://pvd.almacenesonly.com/noaceptar.php?cdp='.$cdp.'&prf='.$prf.'&csc='.$csc.'>RECHAZAR</a></font></td></tr>
        </table>
    </body>
    </html>
    ';    

    $ar2="PDF".$clf."/".$repo.".pdf";
    $ar3="WS".$clf."/ad".substr($repo,2).".xml";
    $mensaje=""; // adicional - retirar si definitivamente no se usa
    sendmail($em1,$asunto,$mensaje,$arf,$ar2,$ar3,$html);
    
    // provisional al correo de Doris Gomez
    //$em1  ="mario@almacenesonly.com"; ////// retirar
    $em1  ="contabilidad@almacenesonly.com";
    sendmail($em1,$asunto,$mensaje,$arf,$ar2,$ar3,$html);

	echo "<div id=contenido>";
        echo "<div id=contenido1>";
            echo "<br>";
            echo "<font color=black face=Helvetica>";
            echo "<h2><center>".$tit1."</center></h2>";
            echo "</font>";
            echo "<br>";
        
            $tmp1="<form name=forma action=\"../con/con00000.php?$vag&op=1\" method=\"POST\">\n";
            print $tmp1;
            echo "<table width=90% border=0 align=center>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>CIO # </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$cio." - ".$nit."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>FACTURA ENVIADA </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$numfac."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DOCUMENTO (1) ENVIADO </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$repo.".xml </b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DOCUMENTO (2) ENVIADO </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$arf." </b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>CUFE </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$cufe."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>ESTADO-MENSAJE </b></font></td>";
                    echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$StatusMessage."</b></font></td>";
                echo "</tr>";
            echo "</table>";
            echo "<br>";
            
            echo "<table width=90% border=0 align=center>";
                echo "<tr>";
                    echo "<td width=50% align=center>";
                        echo "<input type=submit name=bot class=boton1 value=SALIR> ";
                    echo "</td>";
                echo "</tr>";
            echo "</table>";
            echo "</form>";
        echo "</div>";
    echo "</div>";
    
	pg_close($connection);
	include ('../sisgen/sisg0001.php');
?>

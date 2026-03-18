<?php
function acceso($a,$b)
	{
	$connection = @pg_connect ("host=localhost dbname=ctrl user=in01 password=3107777");
	$que = "select * from ctgnex02 where f1=$a and f2=$b";
	$res = pg_query($connection, $que) or die("No tiene acceso a esta informacion ".$que);
	$rows = pg_num_rows($res);
	if($rows==0)
		{return FALSE;}
	else
		{return TRUE;}
	}

function acceso1($a,$b)
	{
	$hos="localhost";
	$dbn="par";
	$use="postgres";
	$pas="postgres";
	$connection2 = @pg_connect ("host=$hos dbname=$dbn user=$use password=$pas");
	if($b!="")
		{
		//$que = "select * from control10 where f2=$b and f3=$a and f4='1'";
		//$res = pg_query($connection2, $que) or die("No tiene acceso a esta informacion ".$que);
		//$rows = pg_num_rows($res);
		//if($rows==0)
		//	{return FALSE;}
		//else
		//	{return TRUE;}
		return TRUE;
		}
	else
		{
		$t=" LA SESSION HA EXPIRADO, POR FAVOR PULSE (SALIR) Y VUELVA A INGRESAR NUEVAMENTE";
		impmess($t,3);
		exit();
		}
	}
	
function user($t)
	{
	$h="h";
	if(is_numeric($t))
		{$h="postgres";}
	return $h;
	}

function impdat($t,$f)
	{
	echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
        echo "<table width=95% cellpading=2 cellspacing=2 align=center>";
            echo "<tr>";
                echo "<td align=center>";
                    echo "<font color=white face=helvetica size=".$f."><b>".$t."</b></font>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
        echo "<br>";
    echo "</div>";
	}

function impdat1($tit1,$tit)
	{
	echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
        echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
            echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
            echo "<tr>";
                echo "<td align=center>";
                    echo "<font color=black face=Helvetica><i><b>".$tit."</i></b></font>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
        echo "<br>";
    echo "</div>";
	}
	
function sinacceso($ruta)
	{
	$lo=100;
	$tmp1="<form action=\"$ruta"."\" method=\"POST\">\n";
	print $tmp1;
		echo "<table width=70% border=0 align=center>";
			echo "<tr>";
				echo "<td width=".$lo."% align=center>";
					echo "<input type=submit name=bot class=boton value=SALIR></center>";
					//echo "<input type=image src='../sisglemur/imagenes/Salir.gif' name=bot height=20px value=SALIR>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
	echo "</form>";
	}
	
	
function datos1($cdn,$can,$nme,$cdc,$d6)
	{
	global $tco,$tve,$tco1,$tco2,$tco3,$tve1,$tve2,$tve3,$col,$ttco,$ttve,$ttco1,$ttco2,$ttco3,$ttve1,$ttve2,$ttve3;
	if($cdn==3)
		{
		if($nme==$d6){$tco1=$tco1+$can;$ttco1=$ttco1+$can;}
		if($nme==$d6+1){$tco2=$tco2+$can;$ttco2=$ttco2+$can;}
		if($nme==$d6+2){$tco3=$tco3+$can;$ttco3=$ttco3+$can;}
		$tco=$tco+$can;$ttco=$ttco+$can;
		}
	if($cdn==4 or $cdn==6)
		{
		if($nme==$d6){$tve1=$tve1+$can;$ttve1=$ttve1+$can;}
		if($nme==$d6+1){$tve2=$tve2+$can;$ttve2=$ttve2+$can;}
		if($nme==$d6+2){$tve3=$tve3+$can;$ttve3=$ttve3+$can;}
		$tve=$tve+$can;$ttve=$ttve+$can;
		}

	$hos1="localhost";
	$dbn1="invmk";
	$use1="postgres";
	$pas1="postgres";
	$connection2 = @pg_connect ("host=$hos1 dbname=$dbn1 user=$use1 password=$pas1");

	$que1 = "select * from tbl00010 where f1=$cdc";
	$res1 = pg_query($connection2, $que1);
	$row1 = pg_fetch_array($res1, 0, PGSQL_ASSOC);
		$col=$row1['f2'];
	//pg_close($connection2);
	}
	
function getUltimoDiaMes($anx,$mex) 
	{return date("d",(mktime(0,0,0,$mex+1,1,$anx)-1));}
	
function recogeDato($campo)
	{return isset($_REQUEST[$campo])?$_REQUEST[$campo]:'';}
	
function alfabetico($campo)
	{
	$permitidos = '/^[A-Z üÜáéíóúÁÉÍÓÚñÑ]{1,200}$/i';
	if(empty($campo))
		{return false;}
	else
		{
		if (preg_match($permitidos,$campo))
			{
			// campo permitido
			return false;
			} 
		else
			{
			// Error uno de los caracteres no hace parte de la expresión regular 
			return true; 
			} 
		}
	}

function numerico($campo)
	{
	if(empty($campo))
	    {return false;}
	else
		{
		if(is_numeric($campo))
			{
			return false; // Si es un número
			}
		else
			{
			return true; // Error no es un número
			}
		} 
	}
	
function numerico1($campo)
	{
	$permitidos = '/^[0-9 .]$/i';
	if(empty($campo))
	    {return false;}
	else
		{
		if (preg_match($permitidos,$campo))
			{return false;}
		else
			{return true;}
		} 
	}
	
function printer()
	{
	global $imp1,$imp2;
	$arch=file("/Info/www/sisgen/planos/printer");
	for($a=0;$a<count($arch);$a++)
		{
		$pos = strrpos($arch[$a],',');
		$imp2[$a]=trim(substr($arch[$a],$pos+1));
		$imp1[$a]=substr($arch[$a],0,$pos);
		}
	}
	
function ceros($numero, $ceros=2)
	{
	return sprintf("%0".$ceros."s", $numero );
	}
	
function ctaceros($campo)
	{
	$cta=$campo;
	if(strlen($cta)>10 and substr($cta,10,4)=='0000'){$cta=substr($cta,0,10);}
	if(strlen($cta)==10 and substr($cta,6,4)=='0000'){$cta=substr($cta,0,6);}
	return $cta;
	}
	
function url_exists($url) 
	{
	$hdrs = @get_headers($url);
	return is_array($hdrs) ? preg_match('/^HTTP\\/\\d+\\.\\d+\\s+2\\d\\d\\s+.*$/',$hdrs[0]) : false;
	} 

function sendmail($recipient, $subject, $message, $attachment = '',$file2,$html)
    {
    require_once "Mail.php";
    require_once "Mail/mime.php";
    $from = "Facturacion Almacenes Only<factura@almacenesonly.com>";
    $host = "mail.almacenesonly.com";
    $port = "25";
    $username = "mario";
    $password = "5274615";

    $headers = array ('From' => $from, 'To' => $recipient, 'Subject' => $subject);
    
    if ($attachment != '') 
        {
        $crlf = "\n";
        $mime = new Mail_mime($crlf);
        $mime->setTXTBody($message);
        $mime->setHTMLBody($html);
        $mime->addAttachment($attachment,'application/pdf');
        $mime->addAttachment($file2,'application/pdf');
        
        $body = $mime->get();
        $headers = $mime->headers($headers);
        }
    else {$body = $message;}

    $smtp = Mail::factory('smtp',
    array ('host' => $host,
        'port' => $port,
        'auth' => true,
        'username' => $username,
        'password' => $password));

    $smtp->send($recipient, $headers, $body);
    }
    
function random() 
    {
    if (function_exists('random_int')) return random_int(0x10000000, 0x7FFFFFFF);
    return mt_rand(10000000000,99999999999);
    }
    
function depura_campo($string)
    {
    $string = trim($string);
 
    $string = str_replace(
        array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
        array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
        $string
    );
 
    $string = str_replace(
        array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
        array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
        $string
    );
 
    $string = str_replace(
        array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
        array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
        $string
    );
 
    $string = str_replace(
        array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
        array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
        $string
    );
 
    $string = str_replace(
        array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
        array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
        $string
    );
 
    $string = str_replace(
        array('ñ', 'Ñ', 'ç', 'Ç'),
        array('n', 'N', 'c', 'C',),
        $string
    );
 
    //Esta parte se encarga de eliminar cualquier caracter extraño
    $string = str_replace(
        array("?", "º", "-", "~",
             "#", "@", "|", "!", '"',
             "·", "$", "%", "&", "/",
             "(", ")", "?", "'", "¡",
             "¿", "[", "^", "<code>", "]",
             "+", "}", "{", "?", "?",
             ">", "< ", ";", ",", ":",
             "."),
        ' ',
        $string
    );
    return $string;
    }    
    
?>
<script language="javascript" type="text/javascript">
	function cambiarColor (foco_si)
		{foco_si.style.background="#faffbd";}
		
	function defectoColor (foco_no)
		{foco_no.style.background="white";}
		
	function defectoColor1(foco_no)
		{foco_no.style.background="#e6e6e6";}
	      
	function Solo_Numerico(variable)
		{
		Numer=parseInt(variable);
		if (isNaN(Numer))
			{return "";}
		return Numer;
		}
		
	function ValNumero(Control)
		{Control.value=Solo_Numerico(Control.value);}
		
	function comeBack()
		{
		document.forma.d2.focus();
		}
		
	function ingnum()
		{
		var k=null;
		k = (document.all) ? event.keyCode : event.which;
//document.writeln(k); 		
		//(event.keyCode) ? k=event.keyCode : k=event.which;
		if (k < 45 || k > 57) event.returnValue = false;
		if (k==13) event.returnValue = true;
		}
		
	function ingnumx()
		{
		var k=null;
		k = (document.all) ? event.keyCode : event.which;
		if (k < 45 || k > 57) event.returnValue = false;
		}
		
	function ingalf()
		{
		if (event.keyCode < 32 || event.keyCode > 173) event.returnValue = false;
		}
		
	function A(e,t)
		{
		var k=null;
		(e.keyCode) ? k=e.keyCode : k=e.which;
		if(k==13) (!t) ? B() : t.focus();
		}
		
	function B()
		{
		document.forms[0].submit();
		return true;
		}
</script>

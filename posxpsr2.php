<?
include('func.php');
define('FPDF_FONTPATH','font/');
require('fpdf.php');
$cargo=array("ADMINISTRADOR","ARCHIVO","ASEADORA","AUXILIAR","CAJERA","CARPINTERO","CELADOR","COMPRAS","CONDUCTOR","CONTADOR",
"DECORADOR","EMPACADORA","GERENTE DE COMPRAS","GERENTE GENERAL","INTENDENTE","JEFE DEPOSITO","JEFE PERSONAL","JEFE SECCION",
"JEFE TIPOGRAFIA","MANTENIMIENTO","MENSAJERO","OPERARIO","PUBLICIDAD","RECEPCION","REVISORA","SECRETARIA","SISTEMAS","SUPERVISORA",
"VIGILANTE","JEFE TELAS","SUBJEFE","SENA2","OBRERO","VENDEDOR","JEFE DECORADOR","JEFE MANTENIM.","ASISTENTE","ELECTRICISTA");
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CONSULTA DE PERSONAL ALMACEN ".$alm;
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$tm1="<META http-equiv=\"refresh\" content=\"10; URL=posxpsr1.php?sid=".$sid."\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	$d8=$_POST["d8"];
	if($d8==1)
	{
		$d1=$_POST["d1"];//0 ALFABETICO - 1 POR CARGO - 2 POR SECCION - 3 POR PISO
		$d2=$_POST["d2"];//CARGO
		$d3=$_POST["d3"];//SECCION
		$d4=$_POST["d4"];//PISO
		$d5=$_POST["d5"];//CODIGO
		$d6=$_POST["d6"];//FIJOS
		$d7=$_POST["d7"];//EXTRAS
	}else{
		$d1=$_GET["d1"];//0 ALFABETICO - 1 POR CARGO - 2 POR SECCION - 3 POR PISO
		$d2=$_GET["d2"];//CARGO
		$d3=$_GET["d3"];//SECCION
		$d4=$_GET["d4"];//PISO
		$d5=$_GET["d5"];//CODIGO
		$d6=$_GET["d6"];//FIJOS
		$d7=$_GET["d7"];//EXTRAS
	}
	$a=0;
	if(($d6==1)or($d7==1))
	{
		if($d5=="")//NO POR CODIGO
		{
			switch($d1)
			{
				case 0:
					$a=1;
					$tit="CONSULTA PERSONAL ALMACEN ".$alm." - ORDEN ALFABETICO";
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm ORDER BY pvpr0001.f3";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f1<2000 ORDER BY pvpr0001.f3";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f1>2000 ORDER BY pvpr0001.f3";
					}
					break;
				case 1:
					$a=1;
					$tit="CONSULTA PERSONAL ALMACEN ".$alm." - ".$cargo[$d2-1];
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 ORDER BY pvpr0001.f1";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f1";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f1";
					}
					break;
				case 2:
					$a=1;
					$tit="CONSULTA PERSONAL ALMACEN ".$alm." - SECCION ".$d3;
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 ORDER BY pvpr0001.f1";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f1";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f1";
					}
					break;
				case 3:
					$a=1;
					$tit="CONSULTA PERSONAL ALMACEN ".$alm." - ".$d4." PISO";
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 ORDER BY f3";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f3";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f3";
					}
					break;
			}
		}else{
			if(is_numeric($d5)and($d5>0))
			{
				$a=1;
				$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f1 ='$d5' AND pvpr0001.f6=$alm ";
				$tit="CONSULTA PERSONAL";
			}
		}
	}
	if($a==1)
	{
		tabla($query,$connection,$tit,$d5,$c2,$cargo);
	}else{
		impdat("NO DIGITO UN DATO VALIDO",5,0);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
function tabla($query,$connection,$tit,$d5,$c2,$cargo)
{
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$rows = pg_num_rows($result);
	if($rows>0)
	{
		$bat="rm /srv/www/htdocs/pos/reportes/personal.pdf";
		exec($bat);
		$t=$tit;
		$rep= new PDF();
		$rep->Open();
		$rep->AliasNbPages();
		$tmpu=strtoupper($c2);
		$rep->SetAuthor($tmpu);
		$rep->SetTitle($t);
		$rep->AddPage();
		$rep->SetFont('Times','',8);
		$rep->headcol();
		$rep->Cell(25,4,"CODIGO",0,0,'C',1);
		$rep->Cell(65,4,"NOMBRE",0,0,'C',1);
		$rep->Cell(46,4,"CARGO",0,0,'C',1);
		$rep->Cell(30,4,"SECCION",0,0,'C',1);
		$rep->Cell(30,4,"PISO",0,1,'C',1);
		$rep->Cell(0,0,'',1,1);
		$rep->Ln(1);
		$rep->Cell(0,0,'',1,1);
		$rep->Ln(1);
		$rep->bodycol();
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$ccar=$row['f5'];
			if( ($row['f7']=="")or($row['f7']==0) )
			{
				$sec="-";
			}else{
				$sec=$row['f7'];
			}
			if( ($row['f8']=="")or($row['f8']==0) )
			{
				$pis="-";
			}else{
				$pis=$row['f8'];
			}
			$rep=cambcol($g,$rep);
			$g=($g==1)?0:1;
			$rep->Cell(25,4,$row['f1'],0,0,'C',1);
			$rep->Cell(65,4,rtrim($row['f3'])." ".rtrim($row['f2']),0,0,'L',1);
			$rep->Cell(46,4,$cargo[$ccar-1],0,0,'C',1);
			$rep->Cell(30,4,$sec,0,0,'C',1);
			$rep->Cell(30,4,$pis,0,1,'C',1);
		}
		impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
		$rep->Output("reportes/personal.pdf");
		$tmp="lpr -P lp reportes/personal.pdf";
		exec($tmp);
	}else{
		impdat("NO HAY RESULTADOS EN SU BUSQUEDA $query",5,0);
	}
}
function cambcol($g,$rep)
{
	if($g==1)
	{
		$rep->SetFillColor(255,255,255);
	}
	else
	{
		$rep->SetFillColor(212,212,212);
	}
	return $rep;
}
?>

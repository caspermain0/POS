<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);

$connection = pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$tmp="<META http-equiv=\"refresh\" content=\"5; URL=posxrlr1.php?sid=".$sid."\">";
echo $tmp;


?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/reprl.pdf";
	exec($bat);
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$d4=$_POST["d4"];
	$d5=$_POST["d5"];
	$d6=$_POST["d6"];
	$d7=$_POST["d7"];
	$d8=$_POST["d8"];
	$d9=$_POST["d9"];
	$t="ENTRADAS Y SALIDAS DEL EDIFICIO - ALMACEN ".$alm;
	$rep= new PDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',7);
	vinculos($t);
	$fh1=$d2."-".$d1."-".$d3;
	$fh2=$d2."-".$d1."-".$d4;
	if($d8==0)
	{
		$fh=date("Y-m-d",time());
		if($d5=="")
		{
			$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 ORDER BY f5";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
			$rows = pg_num_rows($result);
			tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$result,$rows,$connection,$rep);
		}
		else
		{
			$z=0;
			$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2='$fh' AND NOT f7 ORDER BY f2,f5";
			if(!is_numeric($d5))
			{
				$z=1;
				$d5=strtoupper($d5);
				$h1=substr($d5,0,1);
				$h2=substr($d5,1);
				$d5=0;
				if(($h1=='I')and(is_numeric($h2)))
				{
					$d5=$h2;
					$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2='$fh' AND f8='I' ORDER BY f2,f5";
				}
			}
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
			}
			else
			{
				$n=busqueda($z,$d5,$connection);
				$rep=etabla2($rep,$n);
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$rep=ctabla2($row,$rep,$g);
				$g=($g==0)?1:0;
				cierra($rep);
			}
		}
	}
	elseif($d5=="")
	{
		$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' ORDER BY f2,f5";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
		$rows = pg_num_rows($result);
		tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$result,$rows,$connection,$rep);
	}
	else
	{
		$z=0;
		$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' ORDER BY f2,f5";
		if(!is_numeric($d5))
		{
			$z=1;
			$d5=strtoupper($d5);
			$h1=substr($d5,0,1);
			$h2=substr($d5,1);
			$d5=0;
			if(($h1=='I')and(is_numeric($h2)))
			{
				$d5=$h2;
				$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' AND f8='I' ORDER BY f2,f5";
			}
		}
		$result = pg_query($connection, $query) or die("Noooooooo ".$user.$query);
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
		}
		else
		{
			$n=busqueda($z,$d5,$connection);
			$rep=etabla2($rep,$n);
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$rep=ctabla2($row,$rep,$g);
			}
			cierra($rep);
		}
	}
	pg_close($connection);
}
include('footer.html');
function cierra($rep)
{
	impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
	$rep->Output("reportes/reprl.pdf");
	$tmp="lpr -P lp reportes/reprl.pdf";
	exec($tmp);
}
function tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$result,$rows,$connection,$rep)
{
	if(($d6==1)or($d7==1)or($d9==1))
	{
		if($rows==0)
		{
			impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
		}
		else
		{
			$rep->headcol();
			$rep->SetX($rep->GetX()+5);
			$rep->Cell(25,4,"FECHA",1,0,'C',1);
			$rep->Cell(20,4,"C.COSTO",1,0,'C',1);
			$rep->Cell(25,4,"IDENT.",1,0,'C',1);
			$rep->Cell(60,4,"NOMBRE",1,0,'C',1);
			$rep->Cell(20,4,"H. ENTRADA",1,0,'C',1);
			$rep->Cell(20,4,"H.SALIDA",1,0,'C',1);
			$rep->Cell(20,4,"COD. GRABO",1,1,'C',1);
			$g=1;
			$rep->bodycol();
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$t=$row['f8'];
				$id=$row['f3'];
				$a=0;
				switch($t)
				{
					case 'O':
						if($d6==1)
						{
							$query2 = "SELECT * FROM pvpr0001 WHERE f1='$id'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=rtrim($row2['f2'])." ".rtrim($row2['f3']);
							$cc=$row2['f6'];
							$a=1;
						}
						break;
					case 'V':
						if($d7==1)
						{
							$query2 = "SELECT * FROM pvpr0003 WHERE f1='$id'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=rtrim($row2['f2'])." ".rtrim($row2['f3']);
							$cc="-";
							$a=1;
						}
						break;
					case 'I':
						if($d9==1)
						{
							$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$id AND pvpr0004.f3=pvprov01.f1";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0);
							$n=rtrim($row2[1])." ".rtrim($row2[2])." - ".rtrim($row2[6]);
							$cc="-";
							$a=1;
							$id="I-".$id;
						}
						break;
				}
				if($a==1)
				{
					if($g==1)
					{
						$rep->SetFillColor(255,255,255);
						$g=0;
					}
					else
					{
						$rep->SetFillColor(212,212,212);
						$g=1;
					}
					$rep->SetX($rep->GetX()+5);
					$rep->Cell(25,4,$row['f2'],1,0,'L',1);
					$rep->Cell(20,4,$cc,1,0,'L',1);
					$rep->Cell(25,4,$row['f3'],1,0,'L',1);
					$rep->Cell(60,4,$n,1,0,'L',1);
					$rep->Cell(20,4,$row['f5'],1,0,'L',1);
					$rep->Cell(20,4,$row['f6'],1,0,'L',1);
					$rep->Cell(20,4,$row['f4'],1,1,'L',1);
				}
			}
			cierra($rep);
		}
	}
}
function etabla2($rep,$n)
{
	$rep->SetFont('Times','U',8);
	$rep->Cell(0,5,$n,0,1,'C');
	$rep->Ln(1);
	$rep->SetFont('Times','',7);
	$rep->headcol();
	$rep->SetX($rep->GetX()+45);
	$rep->Cell(25,4,"FECHA",1,0,'C',1);
	$rep->Cell(25,4,"H. ENTRADA",1,0,'C',1);
	$rep->Cell(25,4,"H.SALIDA",1,0,'C',1);
	$rep->Cell(25,4,"COD. GRABO",1,1,'C',1);
	$rep->bodycol();
	return $rep;
}
function ctabla2($row,$rep,$g)
{
	if($g==1)
	{
		$rep->SetFillColor(255,255,255);
	}
	else
	{
		$rep->SetFillColor(212,212,212);
	}
	$rep->SetX($rep->GetX()+45);
	$rep->Cell(25,4,$row['f2'],1,0,'L',1);
	$rep->Cell(25,4,$row['f5'],1,0,'L',1);
	$rep->Cell(25,4,$row['f6'],1,0,'L',1);
	$rep->Cell(25,4,$row['f4'],1,1,'L',1);
	return $rep;
}
function busqueda($z,$d5,$connection)
{
	if($z==0)
	{
		if(strlen($d5)<=4)
		{
			$query2 = "SELECT * FROM pvpr0001 WHERE f1='$d5'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
			$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
			$n=rtrim($row2['f2'])." ".rtrim($row2['f3'])."  -  ".$d5;
		}
		else
		{
			$query2 = "SELECT * FROM pvpr0003 WHERE f1='$d5'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
			$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
			$n=rtrim($row2['f2'])." ".rtrim($row2['f3'])."  -  ".$d5;
		}
	}
	else
	{
		$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$d5 AND pvpr0004.f3=pvprov01.f1";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
		$row2 = pg_fetch_array($result2, 0);
		$n=rtrim($row2[1])." ".rtrim($row2[2])." - ".rtrim($row2[6])."  -  ".$d5;
	}
	return $n;
}
?>

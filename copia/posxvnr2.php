<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="REPORTE IMPRESO DE VENTAS";
vinculos($t);
$d1=$_POST["d1"];//SECCIONES  O EMPLEADOS
if($d1=="")
{
	$d1=$_GET["d1"];//DIARIAS O MENSUALE
	$d2=$_GET["d2"];//DIARIAS O MENSUALE
	$d3=cadena($_GET["d3"],2);//DIA
	$d4=cadena($_GET["d4"],2);//MES
	$d5=cadena($_GET["d5"],2);//ANO
	$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxvnc1.php?sid=".$sid."\">";
}else{
	$d2=$_POST["d2"];//DIARIAS O MENSUALE
	$d3=cadena($_POST["d3"],2);//DIA
	$d4=cadena($_POST["d4"],2);//MES
	$d5=cadena($_POST["d5"],2);//ANO
	$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxvnr1.php?sid=".$sid."\">";
}
print $tm1;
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
	$bat="rm /srv/www/htdocs/pos/reportes/repventas.pdf";
	exec($bat);
	if($d2==1)//DIARIAS
	{
		$f1=$d5.$d4.$d3;
		$f2=date("Ymd",time());
		$fh=$d5."-".$d4."-".$d3;
		$fven=$d4.$d3.substr($d5,2,2);
		$tit2=$mes[$d4-1]." ".$d3." DE ".$d5;
		$tp="DIARIAS";
	}
	else
	{
		$fh1=$d5."-".$d4."-1";
		$fh2=$d5."-".$d4."-31";
		$f1=$d5.$d4;
		$f2=date("Ym",time());
		$fven=$d4."__".substr($d5,2,2);
		$tit2=$mes[$d4-1]." DE ".$d5;
		$tp="MENSUALES";
	}
	if($f1<=$f2)
	{
		switch($d1)
		{
			case 1:// ----------------  SECCIONES --------------------------
				$dato="____".$fven;
				$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$dato' ORDER BY f6";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$nsec = $row['f6'];
						$vsec[$nsec]+=$row['f8'];
						$vtot += $row['f8'];
					}
					$tit="VENTAS ".$tp." POR SECCION - ALMACEN ".$alm;
					inicia($tit);
					muevex(85);
					$rep->Cell(20,4,$tit2,0,1,'C');
					muevex(50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					muevex(50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					$rep->headcol();
					muevex(50);
					$rep->Cell(12,4,"SC. No.",0,0,'C',1);
					$rep->Cell(43,4,"DESCRIPCION",0,0,'L',1);
					$rep->Cell(25,4,"VALOR VENTA",0,0,'C',1);
					$rep->Cell(15,4,"% PART.",0,1,'C',1);
					$rep->bodycol();
					$query = "SELECT * FROM pvsc0001 ORDER BY f1";
					$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
					$rows = pg_num_rows($result);
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						cambcol();
						muevex(50);
						$rep->Cell(12,4,$row['f1'],0,0,'C',1);
						$rep->Cell(43,4,$row['f2'],0,0,'L',1);
						$rep->Cell(25,4,number_format($vsec[$row['f1']],2),0,0,'R',1);
						$rep->Cell(15,4,number_format(($vsec[$row['f1']]*100)/$vtot,2),0,1,'C',1);
					}
					$rep->SetFillColor(205,255,213);
					$rep->SetFont('Times','B',10);
					muevex(50);
					$rep->Cell(10,4,"",0,0,'C',1);
					$rep->Cell(40,4,"TOTAL",0,0,'R',1);
					$rep->Cell(30,4,"$ ".number_format($vtot,2),0,0,'R',1);
					$rep->Cell(15,4,"",0,1,'C',1);
					$rep->SetFont('Times','',8);
					cierra();
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
			case 2:// ----------------  EMPLEADOS --------------------------
				$dato="____".$fven;
				$query = "SELECT pvmv0002.f4 AS f1, pvmv0002.f8 AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvmv0002,pvpr0001 WHERE pvmv0002.f1 LIKE '$dato' AND pvmv0002.f4=pvpr0001.f1 ORDER BY pvmv0002.f4";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$tit="VENTAS ".$tp." POR EMPLEADOS - ALMACEN ".$alm;
					inicia($tit);
					muevex(85);
					$rep->Cell(20,4,$tit2,0,1,'C');
					muevex(50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					muevex(50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					$rep->headcol();
					muevex(50);
					$rep->Cell(8,4,"COD.",0,0,'C',1);
					$rep->Cell(57,4,"NOMBRE",0,0,'L',1);
					$rep->Cell(22,4,"VENTAS",0,0,'R',1);
					$rep->Cell(8,4,"%",0,1,'C',1);
					$rep->bodycol();
					$vtot = 0;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$vtot += $row['f2'];
					}
					$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
					$cod=$row['f1'];
					$nombres=rtrim($row['f3'])." ".rtrim($row['f4']);
					$vemp[$cod]= 0;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						if($cod==$row['f1'])
						{
							$vemp[$cod]+=$row['f2'];
						}else{
							cambcol();
							muevex(50);
							$rep->Cell(8,4,$cod,0,0,'C',1);
							$rep->Cell(57,4,$nombres,0,0,'L',1);
							$rep->Cell(22,4,number_format($vemp[$cod],2),0,0,'R',1);
							$rep->Cell(8,4,number_format(($vemp[$cod]*100)/$vtot,2),0,1,'C',1);
							$cod=$row['f1'];
							$nombres=rtrim($row['f3'])." ".rtrim($row['f4']);
							$vemp[$cod]=$row['f2'];
						}
					}
					cambcol();
					muevex(50);
					$rep->Cell(8,4,$cod,0,0,'C',1);
					$rep->Cell(57,4,$nombres,0,0,'L',1);
					$rep->Cell(22,4,number_format($vemp[$cod],2),0,0,'R',1);
					$rep->Cell(8,4,number_format(($vemp[$cod]*100)/$vtot,2),0,1,'C',1);
					$rep->SetFillColor(205,255,213);
					$rep->SetFont('Times','B',10);
					muevex(50);
					$rep->Cell(8,4,"",0,0,'C',1);
					$rep->Cell(49,4,"TOTAL",0,0,'R',1);
					$rep->Cell(30,4,"$ ".number_format($vtot,2),0,0,'R',1);
					$rep->Cell(8,4,"",0,1,'R',1);
					$rep->SetFont('Times','',8);
					cierra();
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
		}
	}else{
		impdat("NO ES UNA FECHA VALIDA",5,1);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
function cambcol()
{
	global $g,$rep;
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
}
function inicia($t)
{
	global $rep,$c2;
	$rep= new MPDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
}
function cierra()
{
	global $rep;
	impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
	$rep->Output("reportes/repventas.pdf");
	$tmp="lpr -P lp reportes/repventas.pdf";
	exec($tmp);
}
?>

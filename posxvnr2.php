<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
pg_set_client_encoding($connection, "LATIN1");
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
	$tm1="<META http-equiv=\"refresh\" content=\"10; URL=posxvnc1.php?sid=".$sid."\">";
}else{
	$d2=$_POST["d2"];//DIARIAS O MENSUALE
	$d3=cadena($_POST["d3"],2);//DIA
	$d4=cadena($_POST["d4"],2);//MES
	$d5=cadena($_POST["d5"],2);//ANO
	$tm1="<META http-equiv=\"refresh\" content=\"10; URL=posxvnr1.php?sid=".$sid."\">";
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
		$q = " AND t1.f3='$fh'";
	}
	else
	{
		$fh1=$d5."-".$d4."-1";
		$dd=31;
		while(!checkdate($d4,$dd,$d5))
		{
			$dd--;
		}
		$fh2=$d5."-".$d4."-".$dd;
		$f1=$d5.$d4;
		$f2=date("Ym",time());
		$fven=$d4."__".substr($d5,2,2);
		$tit2=$mes[$d4-1]." DE ".$d5;
		$tp="MENSUALES";
		$q = " AND t1.f3 BETWEEN '$fh1' AND '$fh2' ";
	}
	if($f1<=$f2)
	{
		switch($d1)
		{
			case 1:// ----------------  SECCIONES --------------------------
				$dato="____".$fven;
				$query = "SELECT f6,sum(f8) as val FROM pvmv0002 WHERE f1 LIKE '$dato' GROUP BY f6 ORDER BY f6";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$nsec = $row['f6'];
						$vsec[$nsec]+=$row['val'];
						$vtot += $row['val'];
					}
				}
				$query2 = "SELECT f4,sum(f8) as val FROM pvvn0003 WHERE f1 IN (SELECT f1 from pvvn0002 WHERE f2 LIKE '$dato')  GROUP BY f4 ORDER BY f4";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				if($rows2!=0)
				{
					for($i=0;$i<$rows2;$i++)
					{
						$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
						$nsec = $row2['f4'];
						$vsec[$nsec]+=$row2['val'];
						$vtot += $row2['val'];
					}
				}
				$totrows = $rows + $rows2;
				//Cambios Mercancia
				$query2 = "SELECT t2.f4 as sec,sum(t2.f8) as val FROM pvvncm01 as t1, pvvncm02 as t2 WHERE t1.f1=t2.f1 $q GROUP BY t2.f4 ORDER BY t2.f4";
				$result2 = pg_query($connection, $query2) or die("ERROR $query2");
				$rows2 = pg_num_rows($result2);
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$nsec = $row2['sec'];
					$vsec[$nsec]-=$row2['val'];
					$vtot -= $row2['val'];
				}
				if($totrows>0)
				{
					$tit="VENTAS ".$tp." POR SECCION - ALMACEN ".$alm;
					$rep=inicia($tit,$c2);
					$rep->SetX($rep->GetX()+85);
					$rep->Cell(20,4,$tit2,0,1,'C');
					$rep->SetX($rep->GetX()+50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					$rep->SetX($rep->GetX()+50);
					$rep->Cell(95,0,'',1,1);
					$rep->Ln(1);
					$rep->headcol();
					$rep->SetX($rep->GetX()+50);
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
						$rep=cambcol($g,$rep);
						$g=($g==0)?1:0;
						$rep->SetX($rep->GetX()+50);
						$rep->Cell(12,4,$row['f1'],0,0,'C',1);
						$rep->Cell(43,4,$row['f2'],0,0,'L',1);
						$rep->Cell(25,4,number_format($vsec[$row['f1']],2),0,0,'R',1);
						$rep->Cell(15,4,number_format(($vsec[$row['f1']]*100)/$vtot,2),0,1,'C',1);
					}
					$rep->SetFillColor(205,255,213);
					$rep->SetFont('Times','B',10);
					$rep->SetX($rep->GetX()+50);
					$rep->Cell(10,4,"",0,0,'C',1);
					$rep->Cell(40,4,"TOTAL",0,0,'R',1);
					$rep->Cell(30,4,"$ ".number_format($vtot,2),0,0,'R',1);
					$rep->Cell(15,4,"",0,1,'C',1);
					$rep->SetFont('Times','',8);
					cierra($rep);
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
			case 2:// ----------------  EMPLEADOS --------------------------
				$dato="____".$fven;
				$nemp = array("");
				$aemp = array("");
				$query = "SELECT pvmv0002.f4 AS f1, sum(pvmv0002.f8) AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvmv0002,pvpr0001 WHERE pvmv0002.f1 LIKE '$dato' AND pvmv0002.f4=pvpr0001.f1 GROUP BY pvmv0002.f4,pvpr0001.f2,pvpr0001.f3 ORDER BY pvmv0002.f4";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$cod = $row['f1'];
						$vemp[$cod]+=$row['f2'];
						$nemp[$cod] = $row['f3'];
						$aemp[$cod] = $row['f4'];
						$vtot += $row['f2'];
					}
				}
				$query2 = "SELECT pvvn0003.f3 AS f1, sum(pvvn0003.f8) AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvvn0003,pvpr0001 WHERE pvvn0003.f1 IN (SELECT f1 from pvvn0002 WHERE f2 LIKE '$dato') AND pvvn0003.f3=pvpr0001.f1 AND pvvn0003.f4>0 GROUP BY pvvn0003.f3,pvpr0001.f2,pvpr0001.f3 ORDER BY pvvn0003.f3";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$cod = $row2['f1'];
					$vemp[$cod]+=$row2['f2'];
					$nemp[$cod] = $row2['f3'];
					$aemp[$cod] = $row2['f4'];
					$vtot += $row2['f2'];
				}
				$totrows = $rows + $rows2;
				//Cambios Mercancia
				$query2 = "SELECT t2.f3 as cod,sum(t2.f8) as val FROM pvvncm01 as t1, pvvncm02 as t2 WHERE t1.f1=t2.f1 $q GROUP BY t2.f3 ORDER BY t2.f3";
				$result2 = pg_query($connection, $query2) or die("ERROR $query2");
				$rows2 = pg_num_rows($result2);
				$vemp[0]=0;
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$cod = $row2['cod'];
					if(array_key_exists($cod,$nemp))
					{
					  $vemp[$cod]-=$row2['val'];
					}else {
					  $vemp[0]-=$row2['val'];
					}
					$vtot -= $row2['val'];
				}
				if($vemp[0]<0)
				{
				  $nemp[0] = "EMPLEADOS VARIOS -";
				  $aemp[0] = "OTROS ALMACENES";
				}
				
				if($totrows>0)
				{
				    $tit="VENTAS ".$tp." POR EMPLEADOS - ALMACEN ".$alm;
				    $rep=inicia($tit,$c2);
				    $rep->SetX($rep->GetX()+85);
				    $rep->Cell(20,4,$tit2,0,1,'C');
				    $rep->SetX($rep->GetX()+50);
				    $rep->Cell(95,0,'',1,1);
				    $rep->Ln(1);
				    $rep->SetX($rep->GetX()+50);
				    $rep->Cell(95,0,'',1,1);
				    $rep->Ln(1);
				    $rep->headcol();
				    $rep->SetX($rep->GetX()+50);
				    $rep->Cell(8,4,"COD.",0,0,'C',1);
				    $rep->Cell(57,4,"NOMBRE",0,0,'L',1);
				    $rep->Cell(22,4,"VENTAS",0,0,'R',1);
				    $rep->Cell(8,4,"%",0,1,'C',1);
				    $rep->bodycol();
				    $emp = array_keys($vemp);
				    asort($emp);
				    foreach ($emp as $e)
				    {
					$nombres = $nemp[$e]." ".$aemp[$e];
					$rep=cambcol($g,$rep);
					$g=($g==0)?1:0;
					$rep->SetX($rep->GetX()+50);
					$rep->Cell(8,4,$e,0,0,'C',1);
					$rep->Cell(57,4,$nombres,0,0,'L',1);
					$rep->Cell(22,4,number_format($vemp[$e],0,',','.'),0,0,'R',1);
					$rep->Cell(8,4,number_format(($vemp[$e]*100)/$vtot,2),0,1,'C',1);
				    }
				    $rep->SetFillColor(205,255,213);
				    $rep->SetFont('Times','B',10);
				    $rep->SetX($rep->GetX()+50);
				    $rep->Cell(8,4,"",0,0,'C',1);
				    $rep->Cell(49,4,"TOTAL",0,0,'R',1);
				    $rep->Cell(30,4,"$ ".number_format($vtot,0,',','.'),0,0,'R',1);
				    $rep->Cell(8,4,"",0,1,'R',1);
				    $rep->SetFont('Times','',8);
				    cierra($rep);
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
function inicia($t,$c2)
{
	$rep= new MPDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	return $rep;
}
function cierra($rep)
{
	impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
	$rep->Output("reportes/repventas.pdf");
	$tmp="lpr -P lp reportes/repventas.pdf";
	exec($tmp);
}
?>

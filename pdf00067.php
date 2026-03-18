<?
	include ('funcion.php');
	include ('funcion01.php');

	$sid=$HTTP_GET_VARS["sid"];
	session_id($sid);
	session_start();
	$c1=$HTTP_SESSION_VARS["c1"];
	$user=user($c1);
	$mn=0;$secm=0;$sopc=0;
	$meta="";

	include ("genct000.php");

	date_default_timezone_set('America/Bogota');
	$mes=array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
	$dia=array(31,29,31,30,31,30,31,31,30,31,30,31);
	
/*	$op  =$_GET['op'];
	$mn  =$_GET['mn'];
	$secm=$_GET['secm'];
	$sopc=$_GET['sopc'];
	$prg =$_GET['prg'];
	$d1=$_GET['d1'];	
	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=136";
*/
	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=67";
	$d1=$_GET['d1'];
	$d2=$_GET['d2'];
	$d3=$_GET['d3'];
	$d4=$_GET['d4'];
	$d5=$_GET['d5'];
	$d6=$_GET['d6'];
	$d7=$_GET['d7'];

	$arp="reportes/cajamcia.pdf";
	if (file_exists($arp)){unlink($arp);}
	
	$sg=0;
	$tmp = "../pos/pos00067.php?$vag&op=5&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7&bot=$vac";
	$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";

	$q1="";$q2="";$q3="";$q7="";
	$anx=$d3;$mex=$d4;
	if($d1==2){$q1=" and f9=0 ";}
	if($d2>0){$q2=" and f3=$d2 ";}
	if($d3>0){$d3=$anx."-01-01";$d3a=$anx."-12-31";$q3=" and f5>='$d3' and f5<='$d3a'";}
	if($d4>0)
		{
		$udm=getUltimoDiaMes($anx,$mex);
		$d4 =$anx."-".$mex."-01";
		$d4a=$anx."-".$mex."-".$udm;
		$q3 =" and f5>='$d4' and f5<='$d4a'";
		}
	if($d7!=""){$q7=" and f3='$d7' ";}
					
	$tit="CONSULTA DETALLADA DE CAJAS DE MERCANCIA GUARDADA";

	$que = "select * from pvmg0001 where f1>=$d5 and f1<=$d6 $q1 $q2 $q3 order by f1";
	$res = @pg_query($connection, $que);
	$rows= @pg_num_rows($res);

	if($rows>0)
		{
		define('FPDF_FONTPATH','font/');
		require('fpdf.php');
		
		$rep= new MCIAGUAR();
		$rep->Open();
		$rep->AliasNbPages();
		$tmpu=$c1;
		$rep->SetAuthor($tmpu);
		$rep->setvar($tit);
		$rep->AddPage();
		$rep->Ln(1);
		$rep->bodycol();

		$tdb=0;$tcr=0;
		for($a=0;$a<$rows;$a++)
			{
			$row = pg_fetch_array($res, $a, PGSQL_ASSOC);
			$caj=$row['f1'];
			$sec=$row['f3'];
			$cdr=$row['f4'];
			$feg=$row['f5'];
			$cdg=$row['f6'];
			$feg=$mes[substr($feg,5,2)-1]."/".substr($feg,8,2)."/".substr($feg,0,4);
			
			$que1 = "select * from pvmg0002 where f8=$caj $q7";
			$res1 = @pg_query($connection, $que1);
			$rows1= pg_num_rows($res1);
			if($rows1>0)
				{
				for($x=0;$x<$rows1;$x++)
					{
					$row1= pg_fetch_array($res1, $x, PGSQL_ASSOC);
					$cdp = $row1['f2'];
					$ref = $row1['f3'];
					$des = $row1['f4'];
					$can = $row1['f5'];
					$prc = $row1['f6'];
					$tal = $row1['f7'];
					
					$nop="";
					if($cdp>0)
						{
						$que2 = "select * from pvprov01 where f1=$cdp";
						$res2 = @pg_query($connection, $que2);
						$row2= pg_fetch_array($res2, 0, PGSQL_ASSOC);
						$nop = substr($row2['f2'],0,20);
						}
					
					$rep->SetFont('Helvetica','',7);
					$rep->Cell(10,4,$caj,0,0,'C',1);
					$rep->Cell(10,4,$sec,0,0,'C',1);
					$rep->Cell(10,4,$cdr,0,0,'C',1);
					$rep->Cell(15,4,$feg,0,0,'C',1);
					$rep->Cell(10,4,$cdg,0,0,'C',1);
					$rep->Cell(10,4,$cdp,0,0,'C',1);
					$rep->Cell(30,4,$nop,0,0,'L',1);
					$rep->Cell(15,4,$ref,0,0,'C',1);
					$rep->Cell(40,4,$des,0,0,'L',1);
					$rep->Cell(10,4,$tal,0,0,'C',1);
					$rep->Cell(20,4,number_format($prc,2),0,0,'R',1);
					$rep->Cell(15,4,number_format($can,0),0,1,'R',1);
					}
				}
			}
		$rep->Cell(195,0,'',1,1);
		$rep->Ln(4);

		$rep->Output($arp);
		$tmp="lpr -P lp $arp";
		exec($tmp);
		}
	else
		{impdat("ESTA INFORMACION NO SE PUEDE GENERAR",3);}
	
	pg_close($connection);
?>
<html>
	<head>
		<title>Punto de Venta</title>
		<?echo $meta;?>
	</head>
	<body>
	</body>
</html>

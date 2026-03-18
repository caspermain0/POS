<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$c4=$HTTP_SESSION_VARS["c4"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="VOLANTE DE VENTAS";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$d1=$_GET["d1"];//FECHA
	almacen();
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/volventas.pdf";
	exec($bat);
	$t="VENTAS DIARIAS DE ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)." -- ALMACEN ".$alm;
	$rep= new MPDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	$vtot1=0;
	$vtot2=0;
	muevex(50);
	$rep->Cell(20,4,"* Provisional",0,1,'L');
	$query = "SELECT pvmv0001.f3 AS f1,pvmv0001.f6 AS f2,pvmv0001.f7 AS f3,pvmv0001.f8 AS f4,pvmv0001.f9 AS f5,pvmv0001.f10 AS f6,
	pvmv0001.f11 AS f7,pvmv0001.f12 AS f8,pvpr0001.f2 AS f9,pvpr0001.f3 AS f10 FROM pvmv0001,pvpr0001 WHERE pvmv0001.f4='$d1' AND pvmv0001.f12=pvpr0001.f1 ORDER BY pvmv0001.f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		muevex(50);
		$rep->Cell(20,4,"> CAJAS P.O.S.",0,1,'C');
		muevex(50);
		$rep->Cell(95,0,'',1,1);
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->SetFont('Times','',7);
		muevex(50);
		$rep->Cell(6,4,"CAJ",B,0,'C',1);
		$rep->Cell(18,4,"VENTA",B,0,'C',1);
		$rep->Cell(6,4,"#REP",B,0,'C',1);
		$rep->Cell(10,4,"HrINI",B,0,'C',1);
		$rep->Cell(10,4,"HrCIE",B,0,'C',1);
		$rep->Cell(7,4,"Tran",B,0,'C',1);
		$rep->Cell(7,4,"ApCj",B,0,'C',1);
		$rep->Cell(8,4,"CdCAJ",B,0,'C',1);
		$rep->Cell(23,4,"NOMBRES",B,1,'C',1);
		$rep->bodycol();
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot1+=$row['f6'];
			cambcol();
			muevex(50);
			$rep->Cell(6,4,$row['f1'],0,0,'C',1);
			$rep->Cell(18,4,"$ ".number_format($row['f6'],2),0,0,'R',1);
			$rep->Cell(6,4,$row['f7'],0,0,'C',1);
			$rep->Cell(10,4,$row['f2'],0,0,'C',1);
			$rep->Cell(10,4,$row['f3'],0,0,'C',1);
			$rep->Cell(7,4,$row['f4'],0,0,'C',1);
			$rep->Cell(7,4,$row['f5'],0,0,'C',1);
			$rep->Cell(8,4,$row['f8'],0,0,'C',1);
			$nom=rtrim($row['f10'])." ".rtrim($row['f9']);
			$rep->Cell(23,4,substr($nom,0,15),0,1,'L',1);
		}
		$rep->SetFillColor(205,255,213);
		muevex(50);
		$rep->SetFont('Times','',8);
		$rep->Cell(6,4,"SbT ",0,0,'L',1);
		$rep->SetFont('Times','B');
		$rep->Cell(30,4,"$ ".number_format($vtot1,2),0,1,'R',1);
		$rep->Ln(2);
		$rep->SetFont('Times','',7);
	}
	$query = "SELECT pvmv0003.f3 AS f1,pvmv0003.f5 AS f2,pvmv0003.f6 AS f3,pvmv0003.f7 AS f4,pvpr0001.f2 AS f5,pvpr0001.f3 AS f6 FROM pvmv0003,pvpr0001 WHERE pvmv0003.f4='$d1' AND pvmv0003.f7=pvpr0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		muevex(50);
		$rep->SetFont('Times','',8);
		$rep->Cell(20,4,"> CAJAS MECANICAS",0,1,'L');
		muevex(50);
		$rep->Cell(95,0,'',1,1);
		$g=1;
		$rep->SetFont('Times','',7);
		$rep->SetFillColor(145,207,255);
		muevex(50);
		$rep->Cell(10,4,"CAJ",B,0,'C',1);
		$rep->Cell(20,4,"VENTA",B,0,'C',1);
		$rep->Cell(10,4,"REPOS",B,0,'C',1);
		$rep->Cell(10,4,"CdCAJ",B,0,'C',1);
		$rep->Cell(45,4,"NOMBRES",B,1,'C',1);
		$rep->bodycol();
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot2+=$row['f2'];
			cambcol();
			muevex(50);
			$rep->Cell(10,4,$row['f1'],0,0,'C',1);
			$rep->Cell(20,4,"$ ".number_format($row['f2'],2),0,0,'R',1);
			$rep->Cell(10,4,$row['f3'],0,0,'C',1);
			$rep->Cell(10,4,$row['f4'],0,0,'C',1);
			$nom=rtrim($row['f5'])." ".rtrim($row['f6']);
			$rep->Cell(45,4,substr($nom,0,28),0,1,'L',1);
		}
		$rep->SetFillColor(205,255,213);
		$rep->SetFont('Times','',8);
		muevex(50);
		$rep->Cell(6,4,"SbT ",0,0,'L',1);
		$rep->SetFont('Times','B');
		$rep->Cell(30,4,"$ ".number_format($vtot2,2),0,1,'R',1);
		$rep->Ln(2);
		$rep->SetFont('Times','',7);
	}
	$vtot=$vtot1+$vtot2;
	muevex(50);
	$rep->SetFont('Times','B',10);
	$rep->Cell(20,4,"> TOTAL GENERAL : ".number_format($vtot,2),0,1,'L');
	muevex(50);
	$rep->SetFont('Times','',8);
	$rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
	$rep->Ln(3);
	muevex(50);
	$rep->Cell(35,8,">> TOTAL RECTIFICADO ",0,0,'L');
	$rep->Cell(45,8,"",1,1,'L');
	$rep->Ln(1);
	$rep->Output("reportes/volventas.pdf");
	$tmp="lpr -P lp reportes/volventas.pdf";
	exec($tmp);
	$tmp="lpr -P lp reportes/volventas.pdf";
	exec($tmp);
	$query = "UPDATE pvct0002 SET f6=$vtot,f7=1 WHERE f1='$d1'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	//------------------DEVOLUCIONES DE VENTAS -------------------------------------------------
	$idv="____".substr($d1,5,2).substr($d1,8,2).substr($d1,2,2);
	$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$idv' AND f9=1 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$bat="rm /srv/www/htdocs/pos/reportes/devventas.pdf";
		exec($bat);
		$t="DEVOLUCIONES VENTAS DE ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)." -- ALMACEN ".$alm;
		$rep= new MPDF();
		$rep->Open();
		$rep->AliasNbPages();
		$tmpu=strtoupper($c2);
		$rep->SetAuthor($tmpu);
		$rep->SetTitle($t);
		$rep->AddPage();
		$rep->SetFont('Times','',8);
		$rep->headcol();
		muevex(50);
		$rep->Cell(25,4,"CAJA No.",B,0,'C',1);
		$rep->Cell(25,4,"TRANS. No.",B,0,'C',1);
		$rep->Cell(45,4,"VALOR",B,1,'C',1);
		$rep->bodycol();
		$vtot3=0;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot3+=$row['f8'];
			muevex(50);
			$rep->Cell(25,4,substr($row['f1'],2,2),0,0,'C',1);
			$rep->Cell(25,4,$row['f2'],0,0,'C',1);
			$rep->Cell(45,4,"$ ".number_format($row['f8'],2),0,1,'R',1);
		}
		$rep->Ln(2);
		muevex(50);
		$rep->SetFont('Times','B',10);
		$rep->Cell(20,4,"> TOTAL DEVOLUCIONES : ".number_format($vtot3,2),0,1,'L');
		$rep->SetFont('Times','',8);
		muevex(50);
		$rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
		$rep->Ln(3);
		muevex(50);
		$rep->Cell(35,8,">> FIRMA APROBADO ",0,0,'L');
		$rep->Cell(45,8,"",B,1,'L');
		$rep->Ln(1);
		$rep->Output("reportes/devventas.pdf");
		$tmp="lpr -P lp reportes/devventas.pdf";
		exec($tmp);
		$tmp="lpr -P lp reportes/devventas.pdf";
		exec($tmp);
	}
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxtrif1.php?sid=".$sid."&d1=$d1\">";
	echo $tmp;
	?></HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR><BR><BR><BR><BR>
	<?
	impdat("LOS VOLANTES DE VENTAS FUERON IMPRESOS SATISFACTORIAMENTE",5,1);
	pg_close($connection);
	include('footer.html');
}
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
?>


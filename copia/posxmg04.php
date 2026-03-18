<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$c4=$HTTP_SESSION_VARS["c4"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxmg01.php?sid=".$sid."\">";
echo $tmp;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT pvmg0001.f1,pvmg0001.f2,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvmg0001,pvsc0001,pvpr0001 WHERE pvmg0001.f1=(SELECT max(f1) FROM pvmg0001) AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$caj = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$num=$caj['f1'];
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/cajabdg.pdf";
	exec($bat);
	$t="";
	$rep= new CAJA2PDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=rtrim($c2)." ".rtrim($c4);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Courier','',57);
	$rep->Ln(1);
	$rep->Cell(200,25,'ONLY '.$caj['f2'].' SECCION '.$caj['f3'],0,1,'C');
	$rep->SetFont('Courier','',78);
	$rep->Cell(200,25,'CAJA # '.$caj['f1'],0,1,'C');
	$rep->SetFont('Courier','',18);
	$rep->Ln(5);
	$rep->Cell(200,8,' * RESPONSABLE : '.$caj['f4'].' - '.rtrim($caj['f14']).' '.rtrim($caj['f15']),'TLR',1,'L');
	$rep->Cell(200,8,' * ENVIO       : '.$mesm[substr($caj['f5'],5,2)-1].'/'.substr($caj['f5'],8,2).'/'.substr($caj['f5'],0,4),'BLR',1,'L');
	$rep->Ln(3);
	$rep->SetFont('Courier','',16);
	$rep->SetFillColor(235,235,235);
	$rep->Cell(18,8,"CdPrv",TBL,0,'C',1);
	$rep->Cell(41,8,"Proveedor",TB,0,'L',1);
	$rep->Cell(20,8,"Refer",TB,0,'C',1);
	$rep->Cell(55,8,"Descripcion",TB,0,'L',1);
	$rep->Cell(20,8,"Talla",TB,0,'C',1);
	$rep->Cell(20,8,"Cantd",TB,0,'C',1);
	$rep->Cell(26,8,"Precio",TBR,1,'R',1);
	$rep->bodycol();
	$rep->SetFont('Courier','',14);
	$query = "SELECT pvmg0002.f1,pvmg0002.f2,pvmg0002.f3,pvmg0002.f4,pvmg0002.f5,pvmg0002.f6,pvmg0002.f7,pvprov01.f2 AS f8 FROM pvmg0002,pvprov01 WHERE pvmg0002.f8='$num' AND pvmg0002.f2=pvprov01.f1 ORDER BY pvmg0002.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	$rep->SetFillColor(255,255,255);
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$rep->Cell(18,8,$row['f2'],L,0,'C',1);
		$rep->SetFont('Courier','',10);
		$rep->Cell(41,8,substr($row['f8'],0,18),0,0,'L',1);
		$rep->SetFont('Courier','',16);
		$rep->Cell(20,8,$row['f3'],0,0,'C',1);
		$rep->Cell(55,8,$row['f4'],0,0,'L',1);
		$rep->Cell(20,8,$row['f7'],0,0,'C',1);
		$rep->Cell(20,8,$row['f5'],0,0,'C',1);
		$rep->Cell(26,8,number_format($row['f6'],0),R,1,'R',1);
	}
	$rep->Cell(200,0,'',1,1);
	$rep->Output("reportes/cajabdg.pdf");
	$tmp="lpr -P lp reportes/cajabdg.pdf";
	exec($tmp);
	$tmp="lpr -P lp reportes/cajabdg.pdf";
	exec($tmp);
	?><BR><BR><BR><BR><?
	$query = "UPDATE pvmg0001 SET f7='1' WHERE f1=(SELECT max(f1) FROM pvmg0001)";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	pg_close($connection);
}
include('footer.html');
?>

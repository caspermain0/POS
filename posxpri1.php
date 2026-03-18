<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$c4=$_SESSION["c4"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="PAGOS A PROVEEDORES";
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
?></HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/pagoprov.pdf";
	exec($bat);
	$d=date("d",time());
	$m=date("m",time());
	$a=date("Y",time());
	$t="PAGOS A PROVEEDORES ALMACEN ".$alm." -- ".$mesm[$m-1]."/".$d."/".$a;
	$tmes=date("m",time())-1;
	$tano=date("Y",time());
	if($tmes==0)
	{
		$tmes=12;
		$tano=$tano-1;
	}
	$fec=$tano."-".$tmes."-23";
	$query = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>='$fec' ORDER BY f5";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep= new MPDF();
		$rep->Open();
		$rep->AliasNbPages();
		$tmpu=strtoupper($c2);
		$rep->SetAuthor($tmpu);
		$rep->SetTitle($t);
		$rep->AddPage();
		$rep->SetFont('Times','',8);
		$rep->SetX($rep->GetX()+50);
		$rep->Ln(1);
		$rep->SetX($rep->GetX()+50);
		$rep->Cell(95,0,'',1,1);
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->SetFont('Times','',7);
		$rep->SetX($rep->GetX()+50);
		$rep->Cell(14,4,"FECHA",B,0,'C',1);
		$rep->Cell(9,4,"#VALE",B,0,'C',1);
		$rep->Cell(6,4,"T.P.",B,0,'C',1);
		$rep->Cell(18,4,"VALOR",B,0,'C',1);
		$rep->Cell(48,4,"PROVEEDOR",B,1,'C',1);
		$rep->bodycol();
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$rep=cambcol($g,$rep);
			$g=($g==0)?1:0;
			$rep->SetX($rep->GetX()+50);
			$rep->Cell(14,4,$row['f5'],0,0,'C',1);
			$rep->Cell(9,4,$row['f2'],0,0,'C',1);
			$rep->Cell(6,4,$row['f7'],0,0,'C',1);
			$rep->Cell(18,4,"$ ".number_format($row['f4'],2),0,0,'R',1);
			$rep->Cell(48,4,substr($row['f3'],0,20),0,1,'L',1);
		}
		$rep->Ln(2);
		impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
		$rep->Output("reportes/pagoprov.pdf");
		$tmp="lpr -P lp reportes/pagoprov.pdf";
		exec($tmp);
	}
	else
	{
		impdat("NO HAY PAGOS PENDIENTES");
	}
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
?>


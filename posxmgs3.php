<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$c4=$_SESSION["c4"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxmgc1.php?sid=".$sid."\">";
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
	$fec=date("Y-m-d",time());
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/solcajas.pdf";
	exec($bat);
	$m=date("m",time())-1;
	$t="SOLICITUD DE PAQUETES A BODEGA - ALMACEN ".$alm;
	$rep= new MGPDF();
	$rep->Open();
	$rep->AliasNbPages();
	$rep->SetAuthor('');
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvsc0001,pvmg0003,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1)  WHERE pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f7 AND pvmg0001.f9=1 AND pvmg0001.f10=pvmg0003.f1 AND (pvmg0003.f3='$fec' OR pvmg0003.f3='2000-01-01') ORDER BY pvmg0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	$rep->SetFillColor(145,207,255);
	$rep->Cell(12,4,"NCaj",'LTB',0,'C',1);
	$rep->Cell(20,4,"FecElab",'TB',0,'C',1);
	$rep->Cell(10,4,"CdSec",'TB',0,'C',1);
	$rep->Cell(40,4,"Seccion",'TB',0,'L',1);
	$rep->Cell(10,4,"CdRes",'TB',0,'C',1);
	$rep->Cell(50,4,"Responsable",'TB',0,'L',1);
	$rep->Cell(10,4,"TtUn",'TB',0,'C',1);
	$rep->Cell(20,4,"Valor Total",'TB',0,'C',1);
	$rep->Cell(24,4,"Vto.Recibido",'TBR',1,'C',1);
	$rep->bodycol();
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$g=1;
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$caj=$row['f1'];
		$query2 = "SELECT * FROM pvmg0002 WHERE f8=$caj";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
		$rows2 = pg_num_rows($result2);
		$un=0;
		$vtot=0;
		for($j=0;$j<$rows2;$j++)
		{
			$row2 = pg_fetch_array($result2, $j, PGSQL_ASSOC);
			$un+=$row2['f5'];
			$tmp=$row2['f5']*$row2['f6'];
			$vtot+=$tmp;
		}
		$rep=cambcol($g,$rep);
		$g=($g==1)?0:1;
		$rep->Cell(12,4,$row['f1'],0,0,'C',1);
		$rep->Cell(20,4,$mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4),0,0,'C',1);
		$rep->Cell(10,4,$row['f3'],0,0,'C',1);
		$rep->Cell(40,4,substr($row['f13'],0,25),0,0,'L',1);
		$rep->Cell(10,4,$row['f4'],0,0,'C',1);
		$rep->Cell(50,4,substr(rtrim($row['f15'])." ".rtrim($row['f14']),0,25),0,0,'L',1);
		$rep->Cell(10,4,$un,0,0,'C',1);
		$rep->Cell(20,4,number_format($vtot,2),0,0,'R',1);
		$rep->Cell(24,4,'________________',0,1,'L',1);
	}
	$rep->Ln(1);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(3);
	$rep->Cell(100,4,">> Total Cajas Solicitadas : ".$rows,0,1,'L');
	$rep->Ln(3);
	$rep->Cell(100,4,">> Firma Quien Solicito : ________________________________",0,0,'L');
	$rep->Cell(100,4,">> Recibido Por : _______________________________",0,1,'L');
	$rep->Cell(150,4,"                                        ".$c1." - ".rtrim($c4)." ".rtrim($c2),0,1,'L');
	$rep->Output("reportes/solcajas.pdf");
	
	
	$query = "SELECT * FROM pvmg0003 WHERE f3='$fec'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		$query = "INSERT INTO pvmg0003 VALUES(nextval('pvmg0003_f1_seq'),$c1,'$fec')";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	}
	//$query = "UPDATE pvmg0001 SET f9=1,f10=(SELECT max(f1) FROM pvmg0003) WHERE pvmg0001.f7 AND pvmg0001.f9=1 AND pvmg0001.f10=pvmg0003.f1 AND (pvmg0003.f3='$fec' OR pvmg0003.f3='2000-01-01')";
	$query = "UPDATE pvmg0001 SET f9=1,f10=(SELECT max(f1) FROM pvmg0003) WHERE f7 AND f9=1 AND f10 IN (SELECT f1 FROM pvmg0003 WHERE f3='$fec' OR  f3='2000-01-01')";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	
	
	$tmp="lpr -P lp reportes/solcajas.pdf";
	exec($tmp);
	$tmp="lpr -P lp reportes/solcajas.pdf";
	exec($tmp);
	
	impdat("SOLICITUD DE PAQUETES IMPRESO SATISFACTORIAMENTE",5,1);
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
		$rep->SetFillColor(225,225,225);
	}
	return $rep;
}
?>

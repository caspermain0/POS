<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$d1=$HTTP_GET_VARS["d1"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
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
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxpsl1.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/listatmp.pdf";
	exec($bat);
	$t="LISTA DE EMPLEADOS";
	$rep= new PDF();
	$rep->Open();
	$rep->AliasNbPages();
	$rep->SetAuthor("");
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	if($d1==1)
	{
		$query = "SELECT * FROM listatmp ORDER BY f1";
	}else{
		$query = "SELECT * FROM listatmp ORDER BY f3";
	}
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	$rep->Cell(15,4,"CODIGO",0,0,'C');
	$rep->Cell(60,4,"NOMBRE",0,0,'C');
	$rep->Cell(20,4,"CEDULA",0,0,'C');
	$rep->Cell(50,4,"FIRMA",0,1,'C');
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$rep->Cell(15,4,$row['f1'],0,0,'L');
		$rep->Cell(60,4,rtrim($row['f3'])." ".rtrim($row['f2']),0,0,'L');
		$rep->Cell(20,4,$row['f4'],0,0,'C');
		$rep->Cell(50,4,"_________________________________",0,1,'C');
	}
	impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
	$rep->Output("reportes/listatmp.pdf");
	$tmp="lpr -P lp reportes/listatmp.pdf";
	exec($tmp);
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

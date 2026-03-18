<?
include('func.php');
$mesm = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxal01.php?sid=".$sid."\">";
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
	$bat="rm /srv/www/htdocs/pos/reportes/listaalm.pdf";
	exec($bat);
  $fh=date("Y-m-d",time());
  $tmes=date("m",time());
  $tdia=date("d",time());
  $tano=date("Y",time());
  
  vinculos($t);
  $query = "SELECT * FROM pvcm0003 WHERE f1 ='$fh' ORDER BY f7";
  $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
  $rows = pg_num_rows($result);
  ?>
  </head>
  <body>
  <?
  $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
  
  $t=number_format($row['f2']/1000,2)." LISTA DE EMPLEADOS DE ".$mesm[$tmes-1].". ".$tdia." DE ".$tano." - ALMACEN ".$alm;
	$rep= new LISPDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
  $rep->setTot(($rows*$row['f2'])/1000);
	$rep->AddPage();
	$rep->SetFont('Times','',8);

	$rep->Cell(10,4,"No.",0,0,'L');
	$rep->Cell(15,4,"CODIGO",0,0,'L');
	$rep->Cell(60,4,"NOMBRE",0,0,'L');
	//$rep->Cell(20,4,"VALOR",0,0,'C');
	$rep->Cell(50,4,"FIRMA",0,1,'C');
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$tot=0;
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$cod=$row['f7'];
		$query2 = "SELECT * FROM pvpr0001 WHERE f1='$cod'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
		$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
		$n=rtrim($row2['f2'])." ".$row2['f3'];
		$rep->Cell(10,4,$i+1,0,0,'L');
		$rep->Cell(15,4,$cod,0,0,'L');
		$rep->Cell(60,4,$n,0,0,'L');
		//$rep->Cell(20,4,number_format($row['f2']),0,0,'C');
		$rep->Cell(50,4,"_________________________________",0,1,'C');
	}
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(1);
	$rep->SetFont('Times','B',10);
	//$vtot=$row['f2']*$rows;
	//$rep->Cell(85,4,"TOTAL  ",0,0,'R');
	//$rep->Cell(20,4,number_format($vtot),0,1,'C');
	impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
	$rep->Output("reportes/listaalm.pdf");
	$tmp="lpr -P lp reportes/listaalm.pdf";
	exec($tmp);
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

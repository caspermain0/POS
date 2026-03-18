<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
almacen();
$t="IMPRIMIR CAJA MENOR";
vinculos($t);
$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxcm01.php?sid=".$sid."\">";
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
	$bat="rm /srv/www/htdocs/pos/reportes/cajamenor.pdf";
	exec($bat);
	$t="CAJA MENOR - ALMACEN ".$alm;
	$rep= new PDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=strtoupper($c2);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	vinculos($t);
	?>
	</head>
	<body>
	<?
	$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HAY NINGUN GASTO EN ESTA CAJA",5,1);
	}
	else
	{
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$cc=$row['f1'];
		$query2 = "SELECT * FROM pvcm0002 WHERE f2='$cc'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
		$rows2 = pg_num_rows($result2);
		$rep->headcol();
		$rep->Cell(21,4,"FECHA.",0,0,'L',1);
		$rep->Cell(51,4,"BENEFICIARIO",0,0,'L',1);
		$rep->Cell(51,4,"IDENTIFICACION",0,0,'L',1);
		$rep->Cell(51,4,"CONCEPTO",0,0,'L',1);
		$rep->Cell(22,4,"VALOR",0,1,'C',1);
		$rep->Cell(0,0,'',1,1);
		$rep->Ln(1);
		$rep->Cell(0,0,'',1,1);
		$rep->Ln(1);
		$g=1;
		$tot=0;
		$rep->bodycol();
		for ($i=0; $i<$rows2; $i++)
		{
			$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
			$tot+=$row2['f7'];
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
			$rep->Cell(21,4,$row2['f3'],0,0,'L',1);
			$rep->Cell(51,4,$row2['f4'],0,0,'L',1);
			$rep->Cell(51,4,$row2['f5'],0,0,'L',1);
			$rep->Cell(51,4,$row2['f6'],0,0,'L',1);
			$rep->Cell(22,4,number_format($row2['f7']),0,1,'R',1);
		}
		$rep->SetFillColor(201,255,211);
		$rep->Cell(174,4,"TOTAL",0,0,'R','1');
		$rep->Cell(22,4,number_format($tot),0,1,'R','1');
		impdat("REPORTE IMPRESO SATISFACTORIAMENTE",5,1);
		$rep->Output("reportes/cajamenor.pdf");
		$tmp="lpr -P lp reportes/cajamenor.pdf";
		exec($tmp);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

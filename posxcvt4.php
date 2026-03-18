<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$c4=$_SESSION["c4"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
$alm=$_SESSION["alm"];
$b1=$_POST['b1'];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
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
	$d1 = 443;
	
	$query = "SELECT * FROM pvcv0001 WHERE f1 =$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$cv = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$feci=$cv['f3'];
	$fecf=$cv['f4'];
	
	$an = substr($feci,0,4);
	$me = substr($feci,5,2);
	$di = substr($feci,8,2);
	
	
	define('FPDF_FONTPATH','font/');
	require('fpdf.php');
	$bat="rm /srv/www/htdocs/pos/reportes/cuadrevn.pdf";
	exec($bat);
	$t="CUADRE DE VENTAS ".$mesm[$me-1]."/".$an." DESDE EL ".substr($feci,8,2)." HASTA EL ".$di." -- ALMACEN ".$alm;
	$rep= new PDF();
	$rep->Open();
	$rep->AliasNbPages();
	$tmpu=substr(rtrim($c4)." ".rtrim($c2),0,15);
	$rep->SetAuthor($tmpu);
	$rep->SetTitle($t);
	$rep->AddPage();
	$rep->SetFont('Times','',8);
	$g=1;
	$vcaj=0;
	
	$query = "SELECT * FROM pvmv0001 WHERE f13=$d1 ORDER BY f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	$j=0;
	if($rows!=0)
	{
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$ncaj[$j]=$row['f3'];
	}
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$vcaj+=$row['f10'];
		if($row['f3']!=$ncaj[$j])
		{
			$j++;
			$ncaj[$j]=$row['f3'];
		}
		$caja[$j]+=$row['f10'];
	}
	
	$query = "SELECT * FROM pvmv0003 WHERE f8=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$vcaj+=$row['f5'];
		if($row['f3']!=$ncaj[$j])
		{
			$j++;
			$ncaj[$j]=$row['f3'];
		}
		$caja[$j]+=$row['f5'];
	}
	
	$query = "SELECT * FROM pvvn0001 WHERE f19=$d1 ORDER BY f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$ncaj[$j]=$row['f3'];
	}
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$vcaj+=$row['f15']-$row['f18'];
		if($row['f3']!=$ncaj[$j])
		{
			$j++;
			$ncaj[$j]=$row['f3'];
		}
		$caja[$j]+=$row['f15']-$row['f18'];
	}
	
	$rep->Ln(1);
	$rep->Cell(30,4,"> VENTAS POR CAJAS",0,1,'L');
	$g=1;
	$rep->SetFillColor(145,207,255);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(8,4,"CJ",TB,0,'C',1);
	$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
	$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
	$rep->Ln(1);
	$rep->bodycol();
	$rep=cambcol($g,$rep);
	$g=($g==0)?1:0;
	$j++;
	for($i=1;$i<=$j;$i++)
	{
		$mod=$i%6;
		if($mod==0)
		{
			$rep->Cell(8,4,$ncaj[$i-1],0,0,'C',1);
			$rep->Cell(20,4,number_format($caja[$i-1],2),0,1,'C',1);
			$rep=cambcol($g,$rep);
			$g=($g==0)?1:0;
		}else{
			$rep->Cell(8,4,$ncaj[$i-1],0,0,'C',1);
			$rep->Cell(20,4,number_format($caja[$i-1],2),0,0,'C',1);
		}
	}
	$rep->SetX(178);
	$rep->Cell(27,4,number_format($vcaj,2),0,1,'R',1);
	$g0=$vcaj;
	$stot=0;
	$cons=0;
	$query = "SELECT * FROM pvcv0006 WHERE f4=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> CONSIGNACIONES",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$cons+=$row['f2'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,0,'C',1);
			}
		}
		$stot+=$cons;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($cons,2),0,1,'R',1);
	}
	$pprov=0;
	$query = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6=$d1 AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> PAGOS DE RECIBOS A PROVEEDORES",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$pprov+=$row['f3'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,0,'C',1);
			}
		}
		$stot+=$pprov;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($pprov,2),0,1,'R',1);
	}
	$bndo=0;
	
	$query = "SELECT * FROM pvcv0008 WHERE f6=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> BONOS - DOLARES Y OTROS",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(15,4,"Descripcion",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(15,4,"Descripcion",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(15,4,"Descripcion",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(15,4,"Descripcion",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(15,4,"Descripcion",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(20,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$bndo+=$row['f3'];
			$mod=$i%5;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(15,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(15,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,0,'C',1);
			}
		}
		$stot+=$bndo;
		$rep->SetX(185);
		$rep->Cell(20,4,number_format($bndo,2),0,1,'R',1);
	}
	$rmult=0;
	$query = "SELECT * FROM pvcv0009 WHERE f4=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> RED MULTICOLOR",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$rmult+=$row['f2'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,0,'C',1);
			}
		}
		$stot+=$rmult;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($rmult,2),0,1,'R',1);
	}
	$g1=$stot;
	$stot=0;
	$recp=0;

	$tmdi=$di+1;
	$tmme=$me;
	$tman=$an;
	if(!checkdate($tmme,$tmdi,$tman))
	{
		$tmdi=1;
		$tmme++;
		if(!checkdate($tmme,$tmdi,$an))
		{
			$tmme=1;
			$tman++;
		}
	}
	$fecf2=$tman."-".$tmme."-".$tmdi;


	$query = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>'$feci' AND f5<='$fecf2'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> RECIBOS PENDIENTES",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$recp+=$row['f4'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f4'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f4'],2),0,0,'C',1);
			}
		}
		$stot+=$recp;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($recp,2),0,1,'R',1);
	}
	$camp=0;
	$query = "SELECT * FROM pvcv0005 WHERE f3 AND f5=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> CAMBIO PENDIENTE",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$camp+=$row['f2'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,0,'C',1);
			}
		}
		$stot+=$camp;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($camp,2),0,1,'R',1);
	}
	$g2=$stot;
	$stot=0;
	$recqp=0;
	$query = "SELECT pvcv0002.f2 AS f2,pvcv0004.f3 AS f3 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f2>='$feci' AND pvcv0004.f2<='$fecf' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> RECIBOS QUE ESTABAN PENDIENTES",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"NoRec",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$recqp+=$row['f3'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$row['f2'],0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f3'],2),0,0,'C',1);
			}
		}
		$stot+=$recqp;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($recqp,2),0,1,'R',1);
	}
	$camqp=0;
	$query = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f4>='$feci' AND f4<='$fecf'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$rep->Ln(1);
		$rep->Cell(30,4,"> CAMBIO QUE ESTABA PENDIENTE",0,1,'L');
		$g=1;
		$rep->SetFillColor(145,207,255);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(8,4,"No",TB,0,'C',1);
		$rep->Cell(20,4,"--VALOR--",TB,0,'C',1);
		$rep->Cell(27,4,"TOTAL",TB,1,'R',1);
		$rep->Ln(1);
		$rep->bodycol();
		$rep=cambcol($g,$rep);
		$g=($g==0)?1:0;
		for ($i=1; $i<=$rows; $i++)
		{
			$row = pg_fetch_array($result, $i-1, PGSQL_ASSOC);
			$camqp+=$row['f2'];
			$mod=$i%6;
			if(($mod==0)and($i!=$rows))
			{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,1,'C',1);
				$rep=cambcol($g,$rep);
				$g=($g==0)?1:0;
			}else{
				$rep->Cell(8,4,$i,0,0,'C',1);
				$rep->Cell(20,4,number_format($row['f2'],2),0,0,'C',1);
			}
		}
		$stot+=$camqp;
		$rep->SetX(178);
		$rep->Cell(27,4,number_format($camqp,2),0,1,'R',1);
	}
	$stot+=$camqp;
	$g3=$stot;
	$rep->Ln(6);
	$rep->Cell(0,0,'',1,1);
	$rep->Ln(2);
	$cd=$g0-($g1+$g2);
	$tm = $d1-1;
	$query = "SELECT * FROM pvcv0001 WHERE f1=$tm";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$cv = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if(substr($cv['f3'],5,2)!=$me)
	{
		$cv=array('0');
	}
	$df=$cv['f5']+$cd;
	$dr=$cv['f6']+$recp-$recqp;
	$dc=$cv['f7']+$camp-$camqp;
	$rep->Cell(60,4,"> CUADRE DEL DIA (G0 - ( G1 + G2 ) )          : ",0,0,'L');
	$rep->Cell(30,4,"$ ".number_format($cd,2),0,1,'R');
	$rep->Cell(60,4,"> DIF / ACUMULADA                                       : ",0,0,'L');
	$rep->Cell(30,4,"$ ".number_format($df,2),0,1,'R');
	$rep->Cell(60,4,"> REC.PENDIENTES - REC.Q.PENDIENTES : ",0,0,'L');
	$rep->Cell(30,4,"$ ".number_format($dr,2),0,1,'R');
	$rep->Cell(60,4,"> CAM.PENDIENTE - CAM.Q.PENDIENTE   : ",0,0,'L');
	$rep->Cell(30,4,"$ ".number_format($dc,2),0,1,'R');
	$rep->Cell(60,4,"> ELABORADO POR                     : ",0,0,'L');
	$rep->Cell(60,4,$c1." - ".rtrim($c4)." ".rtrim($c2),0,1,'L');
	
	$rep->Output("reportes/cuadrevn.pdf");
	$tmp="lpr -P lp reportes/cuadrevn.pdf";
	exec($tmp);
	$tmp="lpr -P lp reportes/cuadrevn.pdf";
	exec($tmp);
	
	$tm="REPORTE ENVIADO A LA IMPRESORA SATISFACTORIAMENTE";	
	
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
}
?>

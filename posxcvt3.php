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
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	if($b1=="ACEPTAR")
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<?
		$query = "SELECT * FROM pvcv0001 WHERE f1 =(SELECT max(f1) FROM pvcv0001)";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$cv = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$feci=$cv['f3'];
		$di = str_pad($di, 2, "0", STR_PAD_LEFT);
		$fecf=$an."-".$me."-".$di;
		if(str_replace("-","",$fecf)>=str_replace("-","",$feci))
		{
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
			$query = "UPDATE pvmv0001 SET f13=(SELECT max(f1) FROM pvcv0001) WHERE f4>='$feci' AND f4<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvmv0001 WHERE f4>='$feci' AND f4<='$fecf' ORDER BY f3";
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
			$query = "UPDATE pvmv0003 SET f8=(SELECT max(f1) FROM pvcv0001) WHERE f4>='$feci' AND f4<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvmv0003 WHERE f4>='$feci' AND f4<='$fecf'";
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
			$query = "UPDATE pvvn0001 SET f19=(SELECT max(f1) FROM pvcv0001) WHERE f4>='$feci' AND f4<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvvn0001 WHERE f4>='$feci' AND f4<='$fecf' ORDER BY f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$rows = pg_num_rows($result);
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
			$query = "UPDATE pvcv0006 SET f4=(SELECT max(f1) FROM pvcv0001) WHERE f3>='$feci' AND f3<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvcv0006 WHERE f3>='$feci' AND f3<='$fecf'";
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
			$query = "UPDATE pvcv0004 SET f6=(SELECT max(f1) FROM pvcv0001) WHERE f2>='$feci' AND f2<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f2>='$feci' AND pvcv0004.f2<='$fecf' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci'";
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
			$query = "UPDATE pvcv0008 SET f6=(SELECT max(f1) FROM pvcv0001) WHERE f5>='$feci' AND f5<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvcv0008 WHERE f5>='$feci' AND f5<='$fecf'";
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
			$query = "UPDATE pvcv0009 SET f4=(SELECT max(f1) FROM pvcv0001) WHERE f3>='$feci' AND f3<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvcv0009 WHERE f3>='$feci' AND f3<='$fecf'";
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
			$query = "UPDATE pvcv0005 SET f5=(SELECT max(f1) FROM pvcv0001) WHERE f4>='$feci' AND f4<='$fecf'";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT * FROM pvcv0005 WHERE f3 AND f4>='$feci' AND f4<='$fecf'";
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
			$query = "SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001)-1";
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
			$query = "UPDATE pvcv0001 SET f4='$fecf',f5=$df,f6=$dr,f7=$dc,f8='1' WHERE f1 =(SELECT max(f1) FROM pvcv0001)";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			filecuadre($me,$di,$an,$alm,$connection);
			$di++;
			if(!checkdate($me,$di,$an))
			{
				$di=1;
				if($me==12){
					$me=1;
					$an++;
				}else{
					$me++;
				}
			}
			$f=$an."-".$me."-".$di;
			$query = "INSERT INTO pvcv0001 VALUES(nextval('pvcv0001_f1_seq'),(SELECT max(f1) FROM pvct0000),'$f','2000-01-01','0','0','0','0')";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$rep->Output("reportes/cuadrevn.pdf");
			$tmp="lpr -P lp reportes/cuadrevn.pdf";
			exec($tmp);
			$tmp="lpr -P lp reportes/cuadrevn.pdf";
			exec($tmp);
			$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcv01.php?sid=".$sid."\">";
			$tm="REPORTE ENVIADO A LA IMPRESORA SATISFACTORIAMENTE";
		}else{
			$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcvin.php?sid=".$sid."\">";
			$tm="";
		}
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcvin.php?sid=".$sid."\">";
		$tm="";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat($tm,5,1);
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
function filecuadre($me,$di,$an,$alm,$connection,$f1,$f2)
{
	$f1=$an."-".$me."-1";
	$f2=$an."-".$me."-".$di;
	$tm  = substr($an,2,2);
	$alm = str_pad($alm,2,"0",STR_PAD_LEFT);
	$file= "Onlyrec/pvcv".$me.$tm.".".$alm;
	$bat = "rm ".$file;
	exec($bat);
	$query = "SELECT * FROM pvcv0001 WHERE f3>='$f1' AND f3<='$f2' ORDER BY f1 ";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result,$i, PGSQL_ASSOC);
		$idcv=$row['f1'];
		$dini=cadena(substr($row['f3'],8,2),2);
		$dfin=cadena(substr($row['f4'],8,2),2);
		if($dini<=$dfin)
		{
			$feci=$row['f3'];
			$fecf=$row['f4'];
			$tmp="S,".$dini.",".$dfin;
			$query2 = "SELECT * FROM pvmv0001 WHERE f13=$idcv ORDER BY f1";
            $result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
            $rows2 = pg_num_rows($result2);
            $query3 = "SELECT * FROM pvmv0003 WHERE f8=$idcv ORDER BY f1";
            $result3 = pg_query($connection, $query3) or die("Error in query: $query." . pg_last_error($connection));
            $rows3 = pg_num_rows($result3);
            $query4 = "SELECT * FROM pvvn0001 WHERE f19=$idcv ORDER BY f1";
            $result4 = pg_query($connection, $query4) or die("Error in query: $query." . pg_last_error($connection));
            $rows4 = pg_num_rows($result4);
            
            
            $totcaj = 0;
            for($j=0;$j<$rows2;$j++) {
                $row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
                $totcaj+= $row2['f10'];
            }
            for($j=0;$j<$rows3;$j++) {
                $row3 = pg_fetch_array($result3,$j,PGSQL_ASSOC);
                $totcaj+= $row3['f5'];
            }
            for($j=0;$j<$rows4;$j++) {
                $row4 = pg_fetch_array($result4,$j,PGSQL_ASSOC);
                $totcaj+= $row4['f15']-$row4['f18'];
            }
            $tmp.=",".number_format($totcaj,0,"","");
            
            for($j=1;$j<30;$j++)
            {
                $tmp.=",0";
            }
	
            $query2 = "SELECT * FROM pvcv0006 WHERE f4='$idcv'";
			$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<25;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f2'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$idcv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<25;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f3'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			for($j=0;$j<25;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".$row2['f2'];
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='B'";
			$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<20;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$desc=str_replace(","," ",$row2['f2']);
					$tmp.=",".$desc;
				}else{
					$tmp.=",";
				}
			}
			for($j=0;$j<20;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f3'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='O'";
			$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<5;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f3'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT * FROM pvcv0009 WHERE f4='$idcv'";
			$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<30;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f2'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$tmdi=substr($fecf,8,2)+1;
			$tmme=substr($fecf,5,2);
			$tman=substr($fecf,0,4);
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
	
			$query2 = "SELECT * FROM pvcv0002 WHERE f5>'$feci' AND f5<='$fecf2' ORDER BY f5";
			//$query2 = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>'$feci' AND f5<='$fecf2'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			$j=0;
			$k=0;
			while($j<5)
			{
				if($k<$rows2)
				{
					$row2 = pg_fetch_array($result2,$k,PGSQL_ASSOC);
					if($row2['f6']==0)
					{
						$id=$row2['f1'];
						$query3 = "SELECT * FROM pvcv0004 WHERE f5='$id' AND NOT f6='$idcv'";
						$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
						$rows3 = pg_num_rows($result3);
						if($rows3!=0)
						{
							$tmp.=",".number_format($row2['f4'],0,"","");
							$j++;
						}
					}else{
						$tmp.=",".number_format($row2['f4'],0,"","");
						$j++;
					}
					$k++;
				}else{
					$tmp.=",0";
					$j++;
				}
			}
			$query2 = "SELECT * FROM pvcv0005 WHERE f3 AND f5='$idcv'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<10;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f2'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$idcv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<20;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f3'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			for($j=0;$j<20;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".$row2['f2'];
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f5='$idcv'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<10;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f2'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='D'";
			$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
			$rows2 = pg_num_rows($result2);
			for($j=0;$j<5;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$desc=str_replace(","," ",$row2['f2']);
					$tmp.=",".$desc;
				}else{
					$tmp.=",";
				}
			}
			for($j=0;$j<5;$j++)
			{
				if($j<$rows2)
				{
					$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
					$tmp.=",".number_format($row2['f3'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$env="N";
			if($row['f8']==2)
			{
				$env="S";
			}
			$tmp.=",".number_format($row['f5'],0,"","").",".number_format($row['f6'],0,"","").",".number_format($row['f7'],0,"","").",".$env.",\n";
			$h = fopen ($file,"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}
	$tmp = "ping -c 1 -w 1 www.almacenesonly.com";
	$bat = shell_exec($tmp);
	$lineas = explode("\n",$bat);
	if(count($lineas)==7)
	{
		$uspc= userpc($alm);
		$bat = "sudo -u ".$uspc." scp ".$file." cm01@cm01.almacenesonly.com:/home/cm01/Onlyrec/Dia/";
		exec($bat);
		$query = "UPDATE pvcv0001 SET f8='2' WHERE f3>='$f1' AND f3<='$f2' AND NOT f1 = (SELECT max(f1) FROM pvcv0001)";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	}
}
?>

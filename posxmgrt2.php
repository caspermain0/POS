<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$c4=$_SESSION["c4"];
$alm=$_SESSION["alm"];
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
	//$d1 
	//$d2 
	
	$d1=$_POST["d1"];//seccion
	$d2=$_POST["d2"];//cod responsable
	
	for($j=3;$j<=63;$j++)
	{
		$k = "d".$j;
		$$k=$_POST["$k"];//dato
	}
	
	$a = 0;
	if( (is_numeric($d1)) and  (is_numeric($d2)) )
	{
		$query = "SELECT * FROM pvsc0001 WHERE f1=$d1";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$query = "SELECT * FROM pvpr0001 WHERE f1=$d2";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows!=0)
			{
				$a = 1;
			}
		}
	}
	if($a==0)
	{
		$tm="";
		for($j=1;$j<=63;$j++)
		{
			$k = "d".$j;
			$tm.="&$k=".$$k;
		}
		$tmp="<META http-equiv=\"refresh\" content=\"3; URL=posxmgrt1.php?sid=$sid$tm\">";
		echo $tmp;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<?
		impdat("LA SECCION O EL CODIGO DEL RESPONSABLE NO ES CORRECTO",5,1);
	}else{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<?
		define('FPDF_FONTPATH','font/');
		require('fpdf.php');
		$bat="rm /srv/www/htdocs/pos/reportes/cajabdglc.pdf";
		exec($bat);
		$t="";
		$rep= new CAJA2PDF();
		$rep->Open();
		$rep->AliasNbPages();
		$tmpu=rtrim($c2)." ".rtrim($c4);
		$rep->SetAuthor($tmpu);
		$rep->SetTitle($t);
		$rep->AddPage();
		$rep->SetFont('Courier','',68);
		$rep->Ln(1);
		$rep->Cell(200,25,'ONLY '.$alm,0,1,'C');
		$rep->SetFont('Courier','',68);
		$rep->Cell(200,25,'SECCION '.$d1,0,1,'C');
		$rep->Ln(5);
		$rep->SetFont('Courier','',32);
		$rep->Cell(200,10,'ELABORADA EN : '.$mesm[date("m",time())-1].'/'.date("d",time()).'/'.date("Y",time()),'TLR',1,'L');
		$rep->SetFont('Courier','',20);
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$rep->Cell(200,8,'RESPONSABLE : '.$d2.' - '.substr($row['f2']." ".$row['f3'],0,25),'BLR',1,'L');
		
		$rep->Ln(3);
		$rep->SetFont('Courier','',16);
		$rep->SetFillColor(235,235,235);
		$rep->Cell(40,8,"Proveedor",TBL,0,'C',1);
		$rep->Cell(20,8,"Refer",TB,0,'C',1);
		$rep->Cell(75,8,"Descripcion",TB,0,'L',1);
		$rep->Cell(20,8,"Talla",TB,0,'C',1);
		$rep->Cell(20,8,"Cantd",TB,0,'C',1);
		$rep->Cell(25,8,"Precio",TBR,1,'R',1);
		$rep->bodycol();
		$rep->SetFont('Courier','',14);
		$rep->SetFillColor(255,255,255);
		$i=3;
		for ($j=0; $j<=10; $j++)
		{
			$k="d".$i;
			$prov = ($$k=="")?0:$$k;
			$query = "SELECT * FROM pvprov01 WHERE f1=$prov";
			$result = @pg_query($connection, $query);
			$rows = pg_num_rows($result);
			if($rows>0)
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$tm=$$k." - ".$row['f2'];
			}else{
				$tm="";
			}
			
			$rep->SetFont('Courier','',10);
			$rep->Cell(40,8,$tm,L,0,'L',1);$i++;
			$rep->SetFont('Courier','',16);
			$k="d".$i;$rep->Cell(20,8,strtoupper($$k),0,0,'C',1);$i++;
			$k="d".$i;$rep->Cell(75,8,strtoupper($$k),0,0,'L',1);$i++;
			$k="d".$i;$rep->Cell(20,8,strtoupper($$k),0,0,'C',1);$i++;
			$k="d".$i;$rep->Cell(20,8,strtoupper($$k),0,0,'C',1);$i++;
			$k="d".$i;
			if(is_numeric($$k))
			{
				$rep->Cell(25,8,number_format($$k,0),R,1,'R',1);
			}else{
				$rep->Cell(25,8,$$k,R,1,'R',1);
			}
			$i++;
		}
		$rep->Cell(200,0,'',1,1);
		$rep->Output("reportes/cajabdglc.pdf");
		$tmp="lpr -P lp reportes/cajabdglc.pdf";
		exec($tmp);
		$tmp="lpr -P lp reportes/cajabdglc.pdf";
		exec($tmp);
		?><BR><BR><BR><BR><?
			impdat("SE IMPRIMIO CORRECTAMENTE",5,1);
		
	
	}
	
	pg_close($connection);
}
include('footer.html');
?>

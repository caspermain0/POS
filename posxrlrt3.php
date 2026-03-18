<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$dias = array("Mon"=>"Lunes","Tue"=>"Martes","Wed"=>"Miercoles","Thu"=>"Jueves","Fri"=>"Viernes","Sat"=>"Sabado","Sun"=>"Domingo");
$mes = array("","ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
if(!$connection)
{
	?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}else{
	$d1=$_POST["d1"];//CODIGO
	$d2=$_POST["d2"];//MES
	$d3=$_POST["d3"];//ANO
	$t="RETARDOS DE EMPLEADOS";
	vinculos($t);
	$fh1=$d3."-".$d2."-01";
	$tmd = 31;
	while(!checkdate($d2,$tmd,$d3))
	{
		$tmd--;
	}
	$fh2=$d3."-".$d2."-".$tmd;
	
	$query = "SELECT * FROM pvpr0002 WHERE f3=$d1 AND f2 BETWEEN '$fh1' AND '$fh2'  ORDER BY f2,f5";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	$i=0;
	$e=0;
	while(($i<$rows)and($e==0))
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$id = $row['f1'];
		$k ="e".$id;
		$l ="f".$id;
		$tm="&".$k."=".$$k."&".$l."=".$$l;
		$e =(($$k==1)and(!is_numeric($$l)))?1:0;
		$i++;
	}
	if($e==1)
	{
		echo "<META http-equiv=\"refresh\" content=\"0; URL=posxrlrt2.php?sid=".$sid."&d1=$d1&d2=$d2&d3=$d3&d4=$d4$tm\">";
	}else{
		echo "<META http-equiv=\"refresh\" content=\"0; URL=posxrlrt1.php?sid=".$sid."\">";
		$query2 = "INSERT INTO pvret000 VALUES (default,$d1,$d2,$d3,$d4)";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$query2 = "SELECT * FROM pvret000 WHERE f2=$d1 AND f3=$d2 AND f4=$d3";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
		$idct = $row2['f1'];
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$id = $row['f1'];
			$k ="e".$id;
			if($$k==1)
			{
				$l ="f".$id;
				$fec = $row['f2'];
				$hor1= $$l;
				$hor2= $row['f5'];
				$query2 = "INSERT INTO pvret001 VALUES (default,$d1,'$fec','$hor1','$hor2',$c1,$idct)";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			}
		}
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
?>
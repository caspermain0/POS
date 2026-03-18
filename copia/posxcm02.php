<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="GASTO - CAJA MENOR";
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
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$d4=$_POST["d4"];
	$d5=$_POST["d5"];//mes
	$d6=$_POST["d6"];//dia
	$d7=$_POST["d7"];//ano
	$d1=strtoupper($d1);
	$d2=strtoupper($d2);
	$d3=strtoupper($d3);
	$d4=strtoupper($d4);
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcm01.php?sid=".$sid."\">";
	echo $tmp;
	$w=checkdate($d5,$d6,$d7);
	if(($d1=="")or($d2=="")or($d3=="")or(!is_numeric($d4))or($d3=="ALMUERZOS")or(!$w))
	{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO".$w;
	}
	else
	{
		$fecha=$d7."-".$d5."-".$d6;
		$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "INSERT INTO pvcm0002 VALUES (nextval('pvcm0002_f1_seq'),'$f1','$fecha','$d1','$d2','$d3','$d4')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		}
		else
		{
			$query = "SELECT * FROM pvct0000";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$al=$row['f1'];
			$query = "INSERT INTO pvcm0001 VALUES (nextval('pvcm0001_f1_seq'),'$al','n')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "INSERT INTO pvcm0002 VALUES (nextval('pvcm0002_f1_seq'),'$f1','$fecha','$d1','$d2','$d3','$d4')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		}
		$tm="SE INSERTO CORRECTAMENTE EL GASTO A LA CAJA MENOR";
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?impdat($tm,4,1)?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

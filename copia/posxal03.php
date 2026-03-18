<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="AGREGAR EMPLEADO A LA LISTA DE ALMUERZOS";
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
	$b1=$_POST["b1"];
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxal01.php?sid=".$sid."\">";
	echo $tmp;
	if($b1==ACEPTAR)
	{
		$fecha=date("Y-m-d",time());
		$query = "SELECT * FROM pvct0000";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$al=$row['f1'];
		$sub=$row['f4'];
		$ben="ONLY No. ".$al." ".$fecha;
		$ide="DOCUMENTO ADJUNTO";
		$con="ALMUERZOS";
		$query = "SELECT * FROM pvcm0003 WHERE f1='$fecha' AND f7='$d1'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			$query = "INSERT INTO pvcm0003 VALUES ('$fecha','$sub','0:0:0','0:0:0','y','0','$d1')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		}
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

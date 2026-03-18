<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$me=$HTTP_SESSION_VARS["mes"];
$di=$HTTP_SESSION_VARS["dia"];
$an=$HTTP_SESSION_VARS["ano"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CANCELACION DE PAGO A PROVEEDOR";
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
	$d1=$_POST["d1"];//id pvcv0002
	$d2=$_POST["d2"];//forma de pago
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$query = "SELECT * FROM pvcv0002 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($b1=="ACEPTAR")
	{
		$fec=$an."-".$me."-".$di;
		$val=$row['f4'];
		$query = "INSERT INTO pvcv0004 VALUES(nextval('pvcv0004_f1_seq'),'$fec','$val','$d2','$d1','0')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE INSERTO CORRECTAMENTE EL PAGO";
	}else{
		$tm="";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxpr01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


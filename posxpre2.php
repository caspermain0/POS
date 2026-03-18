<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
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
  $b1=$_POST["b1"];//BOTON DE ACEPTAR
	if($b1=="ACEPTAR")
	{
			$query = "DELETE FROM pvcv0002 WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$tm="SE ELIMINO CORRECTAMENTE EL PAGO";
	}else{
		$tm="NO SE REALIZO NINGUN CAMBIO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxprc1.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


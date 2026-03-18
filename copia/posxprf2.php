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
	$d2=$_POST["d2"];//mes
	$d3=$_POST["d3"];//dia
	$d4=$_POST["d4"];//ano
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	if($b1=="ACEPTAR")
	{
		$tm="LA FECHA NO ES VALIDA";
		if(checkdate($d2,$d3,$d4))
		{
			$fec=$d4."-".$d2."-".$d3;
			$query = "UPDATE pvcv0002 set f5='$fec' WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$tm="SE MODIFICO CORRECTAMENTE EL PAGO".$query."---";
		}
	}else{
		$tm="NO SI REALIZO NINGUN CAMBIO";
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


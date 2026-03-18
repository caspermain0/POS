<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="PAGOS A PROVEEDORES";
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
	$d1=$_POST["d1"];//id pvcv0004
	$d2=$_POST["d2"];//mes
	$d3=$_POST["d3"];//dia
	$d4=$_POST["d4"];//ano
	$d5=$_POST["d5"];//forma de pago
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$query = "SELECT pvcv0004.f1,pvcv0004.f2,pvcv0004.f3,pvcv0004.f4,pvcv0004.f5,pvcv0002.f4 AS f6,pvcv0002.f6 AS f7,
	pvcv0002.f12 AS f8 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f1=$d1 AND pvcv0004.f5=pvcv0002.f1";
	$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$tm="";
	switch($b1)
	{
		case 'GUARDAR CAMBIOS':
			$fec=$d4."-".$d2."-".$d3;
			$query = "UPDATE pvcv0004 SET f2='$fec',f4='$d5' WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$tm="SE ACTUALIZO CORRECTAMENTE EL PAGO";
			break;
		case 'ELIMINAR PAGO':
			$id02=$row['f5'];
			$query = "DELETE FROM pvcv0004 WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			if($row['f8']=="t")
			{
				$query = "UPDATE pvcv0002 SET f6=f4 WHERE f1=$id02";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			}else{
				$query = "DELETE FROM pvcv0002 WHERE f1=$id02";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			}
			$tm="SE ELIMINO CORRECTAMENTE EL PAGO";
			break;
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxpr01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


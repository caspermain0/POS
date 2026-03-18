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
	$d1=$_POST["d1"];//id pvcv0005
	$d2=$_POST["d2"];//mes
	$d3=$_POST["d3"];//dia
	$d4=$_POST["d4"];//ano
	$d5=$_POST["d5"];//valor
	$d6=$_POST["d6"];//tipo
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$tm="";
	if((is_numeric($d5))and($d5>0))
	{
		switch($b1)
		{
			case 'GUARDAR CAMBIOS':
				$fec=$d4."-".$d2."-".$d3;
				$query = "UPDATE pvcv0005 SET f2='$d5',f4='$fec' WHERE f1=$d1";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ACTUALIZO CORRECTAMENTE EL CAMBIO";
				break;
			case 'ELIMINAR CAMBIO':
				$query = "DELETE FROM pvcv0005 WHERE f1=$d1";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ELIMINO CORRECTAMENTE EL CAMBIO";
				break;
		}
	}else{
		$tm="EL VALOR NO ES CORRECTO";
	}
	if($d6=="t")
	{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcbp1.php?sid=".$sid."\">";
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcqp1.php?sid=".$sid."\">";
	}
	pg_close($connection);
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


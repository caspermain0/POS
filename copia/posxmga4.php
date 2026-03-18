<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CAMBIO MERCANCIA GUARDADA";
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
	$d1=$_POST["d1"];//ID PVMG0002
	$d2=$_POST["d2"];//PRECIO
	$d3=$_POST["d3"];//CONSECUTIVO
	$d4=$_POST["d4"];//ID PVMG0001
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$tm="";
	if( (is_numeric($d2)) and ($d2>0) and (is_numeric($d3)) and ($d3>0) )
	{
		switch($b1)
		{
			case 'GUARDAR CAMBIOS':
				$query = "UPDATE pvmg0002 SET f6='$d2',f9='$d3' WHERE f1=$d1";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$query = "UPDATE pvmg0001 SET f13='y' WHERE f1=$d4";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ACTUALIZO CORRECTAMENTE ESTE ITEM";
				break;
		}
	}else{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmga2.php?sid=".$sid."&d1=".$d4."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


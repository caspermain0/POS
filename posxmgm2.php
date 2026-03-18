<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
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
	$query = "SET client_encoding ='LATIN1';";
        $result = pg_query($connection, $query);
	
	$d1=$_POST["d1"];//PROVEEDOR
	$d2=$_POST["d2"];//REFERENCIA
	$d3=$_POST["d3"];//DESCRIPCION
	$d4=$_POST["d4"];//TALLA
	$d5=$_POST["d5"];//CANTIDAD
	$d6=$_POST["d6"];//PRECIO
	$d7=$_POST["d7"];//ID PVMG0002
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$tm="";
	if( (is_numeric($d1)) and ($d2!="") and ($d3!="") and (is_numeric($d5)) and ($d5>0) and (is_numeric($d6)) and ($d6>0) )
	{
		switch($b1)
		{
			case 'GUARDAR CAMBIOS':
				$query = "UPDATE pvmg0002 SET f2='$d1',f3='$d2',f4='$d3',f5='$d5',f6='$d6',f7='$d4' WHERE f1=$d7";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ACTUALIZO CORRECTAMENTE ESTE ITEM";
		break;
			case 'ELIMINAR ITEM':
				$query = "DELETE FROM pvmg0002 WHERE f1=$d7";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ELIMINO CORRECTAMENTE EL ITEM";
				break;
		}
	}else{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmg03.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


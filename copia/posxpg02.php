<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CAMBIO SUBSIDIO DE ALMUERZO";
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
	$d1=$_POST["d1"];//VALOR
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	if( ($b1=="ACEPTAR") and (is_numeric($d1)) and ($d1>0) )
	{
		$query = "UPDATE pvct0000 SET f4='$d1'";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE ACTUALIZO CORRECTAMENTE EL VALOR DEL SUBSIDIO";
	}else{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxal01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


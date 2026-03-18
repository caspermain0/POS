<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="ELIMINAR SOLICITUD DE CAJA";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgs1.php?sid=".$sid."\">";
echo $tmp;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_GET["d1"];//ID pvmg0002
	$query = "UPDATE pvmg0001 SET f9=0,f10=0 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	pg_close($connection);
}
include('footer.html');
?>


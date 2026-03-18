<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="MODIFICAR ITEM CAJA No. ";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm1.php?sid=".$sid."\">";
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
	$d1=$_GET["d1"];//ID pvvncm01
	$d2=$_GET["d2"];//ID pvvncm02
	$query = "DELETE FROM pvvncm02 WHERE f1=$d1 AND f2=$d2";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$query = "UPDATE pvvncm02 SET f2=f2-1 WHERE f1=$d1 AND f2>$d2";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	pg_close($connection);
}
include('footer.html');
?>


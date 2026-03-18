<?php
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="SISTEMA ONLY";
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR><BR><BR><BR><BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	impdat("SISTEMA DE INFORMACION - ALMACEN ".$alm,5,0);
	pg_close($connection);
}
include('footer.html');
?>

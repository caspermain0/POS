<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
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
	almacen();
	impdat("SISTEMA DE INFORMACION - ALMACEN ".$alm,5,0);
	pg_close($connection);
}
include('footer.html');
?>

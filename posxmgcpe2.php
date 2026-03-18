<?php
include('func.php');
$sid=$_GET["sid"];
$t="CAMBIO DE PRECIO DE MERCANCIA ALMACEN";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm = "<META http-equiv=\"refresh\" content=\"3; URL=posxmgcp1.php?sid=".$sid."\">";
echo $tm;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	if($b1=="ELIMINAR")
	{
		$query = "DELETE FROM pvcp0001 WHERE f1=$d1";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		impdat("SE ELIMINO EL CAMBIO DE PRECIO",5,1);
	}
	pg_close($connection);
}
include('footer.html');
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
?>

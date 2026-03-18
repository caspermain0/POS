<?php
include('func.php');
$sid=$_GET["sid"];
$t="CAMBIO DE PRECIO DE MERCANCIA ALMACEN";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm = ($b1=="GRABAR")?"<META http-equiv=\"refresh\" content=\"3; URL=posxmgcp1.php?sid=".$sid."\">":"<META http-equiv=\"refresh\" content=\"0; URL=posxmgcp1.php?sid=".$sid."&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7\">";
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
	$b1=$_POST["b1"];
	if($b1=="GRABAR")
	{
		
		$d1=$_GET["d1"];
		$d2=$_GET["d2"];
		$d3=$_GET["d3"];
		$d4=$_GET["d4"];
		$d5=$_GET["d5"];
		$d6=$_GET["d6"];
		$d7=$_GET["d7"];
		$query = "INSERT INTO pvcp0001 VALUES (default,$alm,$d1,'$d2','$d3',$d4,$d5,$d6,$d7,$c1,now())";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		impdat("SE GRABO EL CAMBIO DE PRECIO",5,1);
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

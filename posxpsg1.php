<?php
include('func.php');
$sid=$_GET["sid"];
$d1=$_POST["d1"];
$d2=$_POST["d2"];
$d3=$_POST["d3"];
$d4=$_POST["d4"];
$b1=$_POST["b1"];
$t="CAMBIO DE CONTRASE&#209;A";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$a=0;
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A ENTRAR");
}
else
{
	files($connection,$ldaprdn,$ldappass);
	$e1=$_GET["e1"];//FECHA
	if($e1==1)
	{
		$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxpsw1.php?sid=".$sid."\">";
        	print $tm1;
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("Se generaron los archivos de personal correctamente",4,0);
	pg_close($connection);
}
?>
</BODY>
</HTML>

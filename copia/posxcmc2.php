<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="CERRAR CAJA MENOR";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$b1=$_POST['b1'];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxcm01.php?sid=".$sid."\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	if($b1=="ACEPTAR")
	{
		$fec=date("Y-m-d",time());
		$query = "UPDATE pvcm0001 SET f3='1',f4='$fec' WHERE f1=(SELECT max(f1) FROM pvcm0001);";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	}
	pg_close($connection);
}
include('footer.html');
?>

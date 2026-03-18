<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="TERMINAR CUADRE DE VENTAS";
vinculos($t);
if(!$connection)
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=salir.php?sid=".$sid."\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	<?
}
else
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR><BR>
	<?
	$tmp1="<FORM ACTION=\"posxcvt3.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	impdat("ESTA SEGURO QUE DESEA TERMINAR ESTE CUADRE ?",5,0);
	impdat("UNA VEZ HAYA IMPRESO EL CUADRE NO PODRA HACER CAMBIOS",3,0);
	?>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" name="b1" value="ACEPTAR">
	<INPUT TYPE="submit" name="b1" value="CANCELAR">
	</P>
	</FORM>
	<?
	pg_close($connection);
}
?>
</HTML>

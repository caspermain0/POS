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
$t="CERRAR CAJA MENOR";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,0);
}
else
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR><BR>
	<?
	$tmp1="<FORM ACTION=\"posxcmc2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	impdat("ESTA SEGURO QUE DESEA CERRAR ESTA CAJA MENOR ?",5,0);
	impdat("RECUERDE IMPRIMIR ANTES DE CERRAR",3,0);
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

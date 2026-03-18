<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="PROCESAR INFORMACION";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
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
	impdat("ESTA SEGURO QUE DESEA PROCESAR LA INFORMACION RECIBIDA DE LA OFICINA ?",5,0);
	$tmp1="<FORM ACTION=\"posxtri2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
	<?
	pg_close($connection);
}
include('footer.html');
?>

<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
?>
<HTML>
  <HEAD>
  <TITLE>SISTEMA ONLY</TITLE>
  </HEAD>
<!-- frames -->
<?
if(!$connection)
{
	?>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat("NO HAY CONEXION CON LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,0);
	?>
	</BODY>
	<?
}
else
{
	if(acceso($c3,11))
	{
		$tm1="<frame name=\"barra\" src=\"barltmg.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"no\" frameborder=\"0\" noresize>";
		$tm2="<frame name=\"central\" src=\"posxmgc1.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
		?>
		<frameset FRAMESPACING=0 BORDER=0 cols="80,*">
		<?
		echo $tm1;
		echo $tm2;
		?>
		</frameset>
		<?
	}
	else
	{
		?>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<?
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
		?>
		</BODY>
		<?
	}
	pg_close($connection);
}
?>
</HTML>

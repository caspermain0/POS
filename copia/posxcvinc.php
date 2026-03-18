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
<!-- frames -->
<?
if(!$connection)
{
	 ?>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,0);
}
else
{
	$cv=$_POST["d1"];//id pvcv0001
	if($cv!="")
	{
		$_SESSION["cv"]=$cv;
	}
	$tm1="<frame name=\"cuadro0\" src=\"posxcvtc1.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
	$tm2="<frame name=\"cuadro1\" src=\"posxcvcc1.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
	?>
	</HEAD>
	<frameset FRAMESPACING=0 BORDER=0 cols="200,200">
		<?
		echo $tm1;
		echo $tm2;
		?>
	</frameset>
	<?
	pg_close($connection);
}
?>
</HTML>

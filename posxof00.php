<?
include('func.php');
$sid=$_GET['sid'];
//$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
//$c3=$HTTP_SESSION_VARS["c3"];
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
	if(acceso($c3,12,$connection))
	{
		$tm1="<frame name=\"barra\" src=\"barltofi.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"no\" frameborder=\"0\" noresize>";
		$tm2="<frame name=\"central\" src=\"posxcn00.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
		?>
		</HEAD>
			<frameset FRAMESPACING=0 BORDER=0 cols="150,*">
			<?
			echo $tm1;
			echo $tm2;
			?>
			</frameset>
		<?
	}
	else
	{
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
	}
	pg_close($connection);
}
?>
</HTML>

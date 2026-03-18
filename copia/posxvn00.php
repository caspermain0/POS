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
	if(acceso($c3,5))
	{
		$tm1="<frame name=\"opciones\" src=\"headervn.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"no\" frameborder=\"0\" noresize>";
		$tm2="<frame name=\"principal\" src=\"posxvnc1.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
		?>
		</HEAD>
			<frameset FRAMESPACING=0 BORDER=0 rows="80,*">
			<?
			echo $tm1;
			echo $tm2;
			?>
			</frameset>
		<?
	}
	else
	{
		$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxin01.php?sid=".$sid."\">";
		print $tm1;
		?>
		</HEAD>
		<?
		impdat("NO TIENE ACCESO A  ESTE MODULO",5,1);
	}
	pg_close($connection);
}
?>
</HTML>

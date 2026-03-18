<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$c2=$_SESSION["c2"];
$c1=$_SESSION["c1"];
$user=user($c3);
$connection = pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
?>
<HTML>
  <HEAD>
  <TITLE>SISTEMA ONLY</TITLE>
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
	?>
	</HEAD>
	<?
	$tm1="<frame name=\"opciones\" src=\"header.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"no\" frameborder=\"0\" noresize>";
	$tm2="<frame name=\"principal\" src=\"posxtr00.php?sid=".$sid."\" marginwidth=\"10\" marginheight=\"10\" scrolling=\"auto\" frameborder=\"0\" noresize>";
	?>
	<frameset FRAMESPACING=0 BORDER=0 rows="70,*">
	<?
		echo $tm1;
		echo $tm2;
	?>
	</frameset>
<?
}
?>
</HTML>

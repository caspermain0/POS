<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="AGREGAR PERSONA";
vinculos($t);
if(!$connection)
{
?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxpsl1.php?sid=".$sid."\">";
	print $tm1;
	if(is_numeric($d1))
	{
		$query = "UPDATE pvprub01 SET f4='y' WHERE f1='$d1'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
	}
	pg_close($connection);
}
include('footer.html');
?>

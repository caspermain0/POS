<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$r1=$HTTP_GET_VARS["r1"];
$r2=$HTTP_GET_VARS["r2"];
$r3=$HTTP_GET_VARS["r3"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_GET["d1"];
$t="LLEGADA DE CAJA DE LA BODEGA";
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
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxmgl1.php?sid=".$sid."&d1=".$row['f1']."&r1=".$r1."&r2=".$r2."&r3=".$r3."\">";
	print $tm1;
	$fec1=$r3."-".$r2."-".$r1;
	$fec2=date("Y-m-d",time());
	$query = "SELECT * FROM pvmg0004 WHERE f3='$fec1' AND f4='$fec2'";
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		$query = "INSERT INTO pvmg0004 VALUES(nextval('pvmg0004_f1_seq'),$c1,'$fec1','$fec2')";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	}
	$query = "UPDATE pvmg0001 SET f9=2,f11=(SELECT f1 FROM pvmg0004 WHERE f3='$fec1' AND f4='$fec2'),f13='t' WHERE f1='$d1'";
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	pg_close($connection);
}
include('footer.html');
?>

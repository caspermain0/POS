<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="INGRESO NUEVO VISITANTE";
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
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrl01.php?sid=".$sid."\">";
	echo $tmp;
	?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	$d1=$_POST["d1"];
	$b1=$_POST["b1"];
	if($b1==ACEPTAR)
	{
		$hora=date("H:i:s",time());
		$fecha=date("Y-m-d",time());
		$query = "INSERT INTO pvpr0002 VALUES (nextval('pvpr0002_f1_seq'),'$fecha', '$d1', '$c1', '$hora','0:0:0','n','V')";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$query = "UPDATE pvpr0003 SET f4=f4+1 WHERE f1 = '$d1' ";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	}
	else
	{
		$pc=userpc($alm);
		$bat="sudo -u ".$pc." rm /srv/www/htdocs/pos/fotos/".$d1.".jpeg";
		exec($bat);
		$query = "DELETE FROM pvpr0003 WHERE f1 = '$d1' ";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	}
	pg_close($connection);
}
include('footer.html');
?>

<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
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
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$b1=$_POST["b1"];
	$d1=strtoupper($d1);
	$d2=strtoupper($d2);
	$t="ACTUALIZACION DE DATOS";
	vinculos($t);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrla1.php?sid=".$sid."\">";
	echo $tmp;
	if($b1==ACEPTAR)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrla1.php?sid=".$sid."\">";
		echo $tmp;
		$query3 = "UPDATE pvpr0003 SET f2='$d1',f3='$d2',f5='$d3' WHERE f1 = $g1";
		$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
		$pc=userpc($alm);
		$s=shell_exec("sudo -u ".$pc." ls /home/".$pc."/snap*");
		if($s!="")
		{
			$bat="sudo -u ".$pc." mv /home/".$pc."/snap* /srv/www/htdocs/pos/fotos/".$g1.".jpeg";
			exec($bat);
		}
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

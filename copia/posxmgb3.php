<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="ANULAR CAJAS DE MERCANCIA";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$d1=$_POST["d1"];//ID PVMG0001
	$b1=$_POST["b1"];//BOTON
	if($b1=="ACEPTAR")
	{
		$fec=date("Y-m-d",time());
		$query = "SELECT * FROM pvmg0004 WHERE f3='$fec' AND f4='$fec'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			$query = "INSERT INTO pvmg0004 VALUES(nextval('pvmg0004_f1_seq'),$c1,'$fec','$fec')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		}
		$query = "UPDATE pvmg0001 SET f9=2,f11=(SELECT f1 FROM pvmg0004 WHERE f3='$fec' AND f4='$fec'),f13='t' WHERE f1='$d1'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		$tm="SE ANULO CORRECTAMENTE LA CAJA";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgb1.php?sid=".$sid."&d1=".$d1."\">";
	print $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
	include('footer.html');
}
?>

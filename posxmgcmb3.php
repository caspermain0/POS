<?
include('func.php');
include ('genct001.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
	$d1=$_POST["d1"];//ID PVvncm01
	$b1=$_POST["b1"];//BOTON
	if($b1=="ACEPTAR")
	{
	  $query = "UPDATE pvvncm01 SET f7=0,f8=0,f9=0 WHERE f1=$d1";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esta informacion $query");
	  $query = "UPDATE pvvncm02 SET f8=0 WHERE f1=$d1";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esta informacion $query");
	  $query = "INSERT INTO pvvncm03 VALUES ($d1,$c1)";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esta informacion $query");
	  $query2 = "UPDATE cbdevmec SET f26=0 WHERE f29='$d1'";
	  $result2 = pg_query($connection1, $query2) or die("No se pudo desactivar el bono en la oficina $query2");
	  $tm="SE ANULO CORRECTAMENTE EL BONO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcmb1.php?sid=".$sid."&d1=".$d1."\">";
	print $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
	include('footer.html');
}
?>

<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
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
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm1.php?sid=".$sid."\">";
	$d1=$_GET["d1"];//bono
	$d2=$_POST["d2"];//factura
	$d3=$_POST["d3"];//fecha compra
	$d4=$_POST["d4"];//alm compra
	if(checkdate(substr($d3,4,2),substr($d3,6,2),substr($d3,0,4))and is_numeric($d4))
	{
	  $fecfac = substr($d3,0,4)."-".substr($d3,4,2)."-".substr($d3,6,2);
	  $query = "UPDATE pvvncm01 SET f4='$d2',f5='$fecfac',f6=$d4 WHERE f1=$d1";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");	  
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>


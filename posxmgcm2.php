<?
include('func.php');
include ('genct001.php');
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm1.php?sid=".$sid."\">";
	$d1=$_POST["d1"];//No Fac Pref
	$d2=$_POST["d2"];//No Fac
	$d3=$_POST["d3"];//Fecha comrpa
	$d4=$_POST["d4"];//Almacen compra
	
	if(checkdate(substr($d3,4,2),substr($d3,6,2),substr($d3,0,4))and is_numeric($d4))
	{
	  $fec=date("Y-m-d",time());
	  $fecfac = substr($d3,0,4)."-".substr($d3,4,2)."-".substr($d3,6,2);
	  $nfac = $d1."-".$d2;
	  $query = "INSERT INTO pvvncm01 VALUES(nextval('pvvncm01_f1_seq'),(SELECT max(f1) FROM pvct0000),'$fec','$nfac','$fecfac',$d4,0,0,0,$c1,'n')";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	  $tmp="<META http-equiv=\"refresh\" content=\"2; URL=posxmgcm3.php?sid=".$sid."\">";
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


<?
include('func.php');
include ('genct001.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="INSERCION DE RED MULTICOLOR";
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}	
	$b1=$_POST["b1"];//BOTON
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm3.php?sid=".$sid."\">";
	if($b1=="GRABAR")
	{
		$sec=$_GET["sec"];//SECUENCIA
		$id=$_GET["id"];//SECCION
		$d1=$_GET["d1"];//SECCION
		$d2=$_POST["d2"];//VENDEDOR
		$d3=$_POST["d3"];//CANTIDAD
		$d4=$_POST["d4"];//PRODUCTO
		$d5=$_POST["d5"];//VALOR UNITARIO
		$vtot = $d5*$d3;
		$tm="NO DIGITO CORRECTAMENTE ALGUN VALOR";
		if( (is_numeric($d2)) and ($d2!="") and (is_numeric($d3)) and ($d3>0) and (is_numeric($d5)) and ($d5>0) )
		{
			$query = "SET client_encoding ='LATIN1';";
			$result = pg_query($connection, $query);
			$query = "INSERT INTO pvvncm02 VALUES($id,$sec,$d2,$d1,$d3,$d4,$d5,$vtot)";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$tm="SE INSERTO CORRECTAMENTE UN CONTENIDO A ESTE CAMBIO DE MERCANCIA";			
		}
		pg_close($connection);
		$tmp="<META http-equiv=\"refresh\" content=\"2; URL=posxmgcm3.php?sid=".$sid."&d1=$d1\">";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>



<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="AGREGAR CAJAS MECANICAS";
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
	$d1=$_POST["d1"];//FECHA
	$d2=$_POST["d2"];//NO. CAJA
	$d3=$_POST["d3"];//VALOR VENTA TOTAL
	$d4=$_POST["d4"];//NO. REPOSICION
	$d5=$_POST["d5"];//CAJERA
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	if($b1=="ACEPTAR")
	{
		$query = "INSERT INTO pvmv0003 VALUES(nextval('pvmv0003_f1_seq'),(SELECT max(f1) FROM pvct0000),'$d2','$d1','$d3','$d4','$d5')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE INSERTO CORRECTAMENTE LA CAJA MECANICA";
	}else{
		$tm="";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxvvm1.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>

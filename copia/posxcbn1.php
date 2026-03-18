<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="NUEVO CAMBIO";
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
	$d1=$_POST["d1"];//MES
	$d2=$_POST["d2"];//DIA
	$d3=$_POST["d3"];//ANO
	$d4=$_POST["d4"];//VALOR
	$d5=$_POST["d5"];//BOOLEANO
	if((is_numeric($d4))and($d4>0))
	{
		$fec=$d3."-".$d1."-".$d2;
		$query = "INSERT INTO pvcv0005 VALUES(nextval('pvcv0005_f1_seq'),'$d4','$d5','$fec','0')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE INSERTO CORRECTAMENTE EL CAMBIO";
	}else{
		$tm="EL VALOR NO ES CORRECTO";
	}
	pg_close($connection);
	if($d5==1)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcbp1.php?sid=".$sid."\">";
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcqp1.php?sid=".$sid."\">";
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


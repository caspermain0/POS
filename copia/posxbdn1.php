<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="NUEVO BONO-DOLARES";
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
	$d4=$_POST["d4"];//DENOMINACION
	$d5=$_POST["d5"];//VALOR
	$d6=$_POST["d6"];//TIPO
	if(($d4!="")and (is_numeric($d5))and($d5>0))
	{
		$fec=$d3."-".$d1."-".$d2;
		$query = "INSERT INTO pvcv0008 VALUES(nextval('pvcv0008_f1_seq'),'$d4','$d5','$d6','$fec','0')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE INSERTO CORRECTAMENTE EL BONO - DOLARES";
	}else{
		$tm="EL VALOR NO ES CORRECTO";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcvb1.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


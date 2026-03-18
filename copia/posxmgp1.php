<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="LISTA TEMPORAL DE EMPLEADOS";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$HTTP_POST_VARS["d1"];
	if(is_numeric($d1))
	{
		$query = "SELECT * FROM pvprov01 where f1=$d1";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			impdat("EL PROVEEDOR CONSULTADO ES :",5,1);
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			impdat($d1." - ".$row['f2'],4,0);
		}else{
			?><BR><BR><?
			impdat("EL CODIGO ".$d1." NO EXISTE",4,0);
		}
	}
	?><BR><BR><BR><?
	$tmp1="<FORM ACTION=\"posxmgp1.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	impdat("CODIGO DE PROVEEDOR",5,1);
	?>
		<P ALIGN=CENTER>
			<INPUT TYPE=TEXT NAME="d1" SIZE=7 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			<BR><BR><BR>
			<INPUT TYPE="submit" value="CONSULTAR">
		</P>
	</form>
	<?
	pg_close($connection);
}
include('footer.html');
?>

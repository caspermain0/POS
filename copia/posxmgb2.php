<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="ANULAR CAJAS DE MERCANCIA";
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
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
	if(is_numeric($d1))
	{
		$query = "SELECT * FROM pvmg0001 WHERE f1='$d1' AND f8=1 AND f9=0";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$tmp1="<FORM ACTION=\"posxmgb3.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			impdat("ESTA SEGURO QUE DESEA ANULAR LA CAJA No. ".$d1." ?",5,0);
			impdat("UNA VEZ LA ANULE NO PODRA SOLICITARLA",3,0);
			$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
			print $tmp1;
			?>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" name="b1" value="ACEPTAR">
			<INPUT TYPE="submit" name="b1" value="CANCELAR">
			</P>
			</FORM>
			<?
		}else{
			impdat("ESTA CAJA NO EXISTE O YA LLEGO",5,0);
		}
	}
	pg_close($connection);
}
include('footer.html');
?>

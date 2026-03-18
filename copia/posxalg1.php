<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="GENERAR GASTO DE ALMUERZOS";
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
	impdat($t,5,0);
	$query = "SELECT * FROM pvcm0003 WHERE f6=0 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HAY NINGUN DIA PENDIENTE POR GENERAR GASTO",5,1);
	}
	else
	{
		$tmp1="<FORM ACTION=\"posxalg2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				SELECCIONE EL DIA A ELABORAR :
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
		$f1=0;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$f2=$row['f1'];
			if($f1!=$f2)
			{
				$tmp="<OPTION VALUE=".$f2." >".$f2;
				print $tmp;
				$f1=$f2;
			}
		}
			?>
				</SELECT>
			</TD>
		</TR>
	</TABLE>
		<?
	}
	?>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<?
	pg_close($connection);
}
include('footer.html');
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
?>

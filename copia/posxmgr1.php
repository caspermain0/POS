<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="REPORTE DE MERCANCIA GUARDADA EN BODEGA";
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
	$query = "SELECT f1 FROM pvmg0001 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxmgr2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center >
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				SECCION A IMPRIMIR :
				<INPUT TYPE=TEXT NAME="d1" SIZE=4 MAXLENGTH=2 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
				</FONT>
			</TD>
		</TR>
	</TABLE>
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

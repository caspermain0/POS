<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="CAMBIO DE PRECIO DE MERCANCIA GUARDADA";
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
	$query = "SELECT f6 FROM pvct0000";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f6']=='t')
	{
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxmga2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=35% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=center>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					CAJA No. :
					<INPUT TYPE=TEXT NAME="d1" SIZE=8 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</FONT></FONT></FONT>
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
	}else{
		impdat("ESTAMOS EN INVENTARIO Y NO PUEDE ACTUALIZAR CAJAS",5,1);
	}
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

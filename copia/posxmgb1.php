<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="ANULAR CAJAS DE MERCANCIA";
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
		?>
		<BR><BR>
		<?
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxmgb2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<BR><BR>
		<TABLE WIDTH=30% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER bgcolor=#91cfff>
				<TD WIDTH=100% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CODIGO DE CAJA A ANULAR
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=CENTER>
					<INPUT TYPE=TEXT NAME="d1" SIZE=8 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
				</TD>
			</TR>
		</TABLE>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="ACEPTAR">
		</P>
		</form>
		<?
	}else{
		impdat("ESTAMOS EN INVENTARIO Y NO PUEDE ANULAR CAJAS",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>

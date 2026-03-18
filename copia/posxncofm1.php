<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="CAJA MENOR";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm2="<A HREF=\"posxcmc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxcmr1.php?sid=".$sid."\" TARGET=\"central\">";
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR><BR><BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT t1.*,t2.f3 as f7 FROM pvncof02 as t1, pvnc0002 as t2 WHERE t1.f1=$d1 and t1.f3=t2.f1 ORDER BY t1.f5,t2.f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	impdat("MODIFICAR NECESIDAD",5,1);
	impdat2($row['f7'],3,0);
	
	$tmp1="<FORM ACTION=\"posxncofm2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	echo "<INPUT TYPE=hidden NAME=\"d1\" value=\"".$d1."\">";
	?>
	<TABLE WIDTH=20% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=50%>
				<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>CANTIDAD :</FONT></P>
			</TD>
			<TD WIDTH=50%>
				<?echo "<INPUT TYPE=TEXT NAME=\"d2\" value=".$row['f4']." SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";?>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" name="b1" value="MODIFICAR">
	<INPUT TYPE="submit" name="b1" value="ELIMINAR">
	<INPUT TYPE="submit" name="b1" value="CANCELAR">
	</form>
	<?
	pg_close($connection);
}
include('footer.html');
?>

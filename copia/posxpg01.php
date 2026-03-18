<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="CAMBIO SUBSIDIO DE ALMUERZO";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR><BR><BR><BR><BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	if(acceso($c3,14))
	{
		$query = "SELECT * FROM pvct0000";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$tmp1="<FORM ACTION=\"posxpg02.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=45% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER BGCOLOR=#D5D5D5>
				<TD WIDTH=100% align=center COLSPAN=3>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					MODIFICACION DEL VALOR DE SUBSIDIO ALMUERZO
					</FONT></FONT></FONT>
				</TD>
			</TR>
			<TR VALIGN=LEFT>
				<TD WIDTH=30% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR :
					</FONT>
				</TD>
				<TD WIDTH=70% align=LEFT>
					<?$tm="<INPUT TYPE=TEXT NAME=\"d1\" VALUE=\"".$row['f4']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
					echo $tm;
					?>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<BR>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" name=b1 value="ACEPTAR">
		<INPUT TYPE="submit" name=b1 value="CANCELAR">
		</P>
		</form>
		<BR>
		<BR>
		<BR>
		<BR>
		<BR>
		<BR>
		<?
	}
	else
	{
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>


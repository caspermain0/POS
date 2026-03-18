<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="ACTUALIZACION DE DATOS VISITANTES";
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
	if(acceso($c3,3))
	{
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxrla2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>IDENTIFICACION :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<INPUT TYPE=TEXT NAME="d1" SIZE=12 MAXLENGTH=11 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				</TD>
			</TR>
		</TABLE>
		<BR>
		<BR>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="ENVIAR">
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
		impdat("NO TIENE ACCESO A  ESTE MODULO",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>

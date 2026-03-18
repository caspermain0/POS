<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="TERMINAR CUADRE DE VENTAS";
vinculos($t);
if(!$connection)
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=salir.php?sid=".$sid."\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	<?
}
else
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR><BR>
	<?
	echo "<FORM ACTION=\"posxcvtc3.php?sid=".$sid."\" method=\"POST\">";?>
	<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP bgcolor=#fdffa0>
			<TD align=CENTER WIDTH=100%>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					AUTORIZAR REIMPRESION
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD align=CENTER>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<BR>
					CLAVE :
				</FONT>
				<INPUT TYPE=PASSWORD NAME="d1" SIZE=12 MAXLENGTH=11 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<BR>
			</TD>
		</TR>

	</TABLE>
	<P ALIGN=CENTER>
		<INPUT TYPE="submit" name="b1" value="ACEPTAR">
		<INPUT TYPE="submit" name="b1" value="CANCELAR">
	</P>
	</FORM>
	<?
	pg_close($connection);
}
?>
</HTML>

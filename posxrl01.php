<?php
include('func.php');
$sid=$_GET["sid"];
$t="CONTROL DE HORARIO";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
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
	$tmp1="<FORM NAME=\"form1\" ACTION=\"posxrl02.php?sid=".$sid."\" method=\"POST\">";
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
	<script type="text/javascript"><!--
	document.form1.d1.focus();
	//--></script>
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
?>

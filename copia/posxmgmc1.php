<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="MODIFICAR DATOS CAJA";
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
	$query = "SELECT * FROM pvmg0001 WHERE f1=(SELECT max(f1) FROM pvmg0001)";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxmgmc2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TH WIDTH=50%>
				<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				CAJA No.	  :
				</FONT></FONT></FONT>
				</P>
				</TH>
			<TH WIDTH=50%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				<?echo "        ".$row['f1']?>
				</FONT></FONT></FONT>
				</P>
			</TH>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=50%>
				<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				SECCION :
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=50%>
				<?$tm="<INPUT TYPE=TEXT NAME=\"d1\" VALUE=\"".$row['f3']."\"SIZE=4 MAXLENGTH=2 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				echo $tm;
				?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=50%>
				<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				COD. RESPONSABLE :
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=50%>
				<?$tm="<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$row['f4']."\"SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				echo $tm;
				?>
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
?>

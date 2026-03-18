<?php
include('func.php');
$sid=$_GET["sid"];
$t="NUEVA CAJA DE MERCANCIA EN BODEGA PROPIA";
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
	$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgrt2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=60% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=60%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				SECCION :
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=40%>
				<INPUT TYPE=TEXT NAME="d1" SIZE=4 MAXLENGTH=2 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=60%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				COD. RESPONSABLE :
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=40%>
				<INPUT TYPE=TEXT NAME="d2" SIZE=6 MAXLENGTH=4 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
	</TABLE>
	<BR>
	<H3><CENTER>CONTENIDO DE LA CAJA<CENTER></H3>
	<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=15%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				COD. PROV
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=15%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				REFERENCIA
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=25%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				DESCRIPCION
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=15%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				TALLA
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=15%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				CANTIDAD
				</FONT></FONT></FONT>
				</P>
			</TD>
			<TD WIDTH=15%>
				<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				PRECIO
				</FONT></FONT></FONT>
				</P>
			</TD>
		</TR>
		<?
		$i=3;
		for($j=1;$j<=10;$j++)
		{
			?>
			<TR VALIGN=CENTER>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\" VALUE=\"".$$k."\"  SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\" VALUE=\"".$$k."\" SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\"  VALUE=\"".$$k."\" SIZE=30 MAXLENGTH=30 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\" VALUE=\"".$$k."\" SIZE=6 MAXLENGTH=5 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\" VALUE=\"".$$k."\" SIZE=6 MAXLENGTH=5 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			<TD>
				<?
				$k="d".$i;
				echo "<INPUT TYPE=TEXT NAME=\"$k\" VALUE=\"".$$k."\" SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				$i++;
				?>
				
			</TD>
			</TR>
			<?
			
		}
		?>
	</TABLE>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="IMPRIMIR">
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

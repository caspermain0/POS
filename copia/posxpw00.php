<?
$t="CAMBIO DE CONTRASE&#209;A";
?>
<HTML>
<HEAD>
	<TITLE><?echo $t?></TITLE>
</HEAD>
<BODY BGCOLOR=#FFFFFF>
<BR>
<TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=0 >
	<TR>
		<TD WIDTH=100% VALIGN=TOP>
			<FONT COLOR="#d50000"><FONT FACE="Arial"><H1><P ALIGN=CENTER>
			<?echo $t?>
			</P></H1></FONT></FONT>
		</TD>
	</TR>
</TABLE>
<?
$tmp1="<FORM ACTION=\"posxpw01.php?v1=$v1&e1=$e1&ldapdn=$ldapdn\" method=\"POST\">";
print $tmp1;
?>
<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
DIGITE UNA CONTRASE&#209;A QUE CONTENGA ENTRE 4 Y 12 DIGITOS
</FONT></FONT></FONT></P>
<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Contrase&#241;a  Nueva    :<input type="password" maxlenght = 12 size=13 name="d1" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
</FONT></FONT></FONT></P>
<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Confirmar Contrase&#241;a :<input type="password" maxlenght = 12 size=13 name="d2" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
</FONT></FONT></FONT></P>
<BR>
<P ALIGN=CENTER><FONT COLOR="#d50000">
<input type="submit" name="b1" value="ACEPTAR">
<input type="submit" name="b1" value="CANCELAR">
</FONT></P>
</form>
</BODY>
</HTML>

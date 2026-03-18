<?php 
$t="SISTEMA POS ALMACENES ONLY";
?>
<HTML>
<HEAD>
	<TITLE><?php echo $t?></TITLE>
</HEAD>
<BODY BGCOLOR=#FFFFFF>
<TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=0 >
	<TH>
		<TR>
			<TD WIDTH=100 ALIGN=CENTER VALIGN=TOP>
				<IMG SRC="imagenes/logoonly.jpg" NAME="Imagen1" ALIGN=BOTTOM WIDTH=20% BORDER=0>
			</TD>
		</TR>
	</TH>
	<TBODY>
		<TR>
			<TD WIDTH=100% VALIGN=TOP>
				<FONT COLOR="#d50000"><FONT FACE="Arial"><H1><P ALIGN=CENTER>
				<?echo $t?>
				</P></H1></FONT></FONT>
			</TD>
		</TR>
	</TBODY>
</TABLE>
<form action="posxcx01.php" method="POST" name="form1">
<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Codigo          : <input type="text" maxlenght = 4 size=5 name="v1" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
</FONT></FONT></FONT></P>
<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Contrase&#241;a : <input type="password" maxlenght = 12 size=13 name="v2" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
</FONT></FONT></FONT></P>
<P ALIGN=CENTER><FONT COLOR="#d50000"><input type="submit" value="INGRESAR"></FONT></P>
</form>
<script type="text/javascript"><!--
document.form1.v1.focus();
//--></script>
<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Calle 59 No. 8 -47</FONT></FONT></FONT></P>
</BODY>
</HTML>

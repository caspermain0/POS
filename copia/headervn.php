<?
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$tm1="<A HREF=\"posxin01.php?sid=".$sid."\" TARGET=\"_top\">";
$tm2="<A HREF=\"posxvnc1.php?sid=".$sid."\" TARGET=\"principal\">";
$tm3="<A HREF=\"posxvnr1.php?sid=".$sid."\" TARGET=\"principal\">";
$tm4="<A HREF=\"posxvv00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm5="<A HREF=\"posxprc1.php?sid=".$sid."\" TARGET=\"principal\">";
$tm6="<A HREF=\"posxcv00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm7="<A HREF=\"posxcv01.php?sid=".$sid."\" TARGET=\"principal\">";
$tm8="<A HREF=\"salir.php?sid=".$sid."\" TARGET=\"_top\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BASE TARGET="_top">
<TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=0>
	<TR VALIGN=TOP>
		<TD WIDTH=10%>
			<IMG SRC="imagenes/logoonly.jpg" NAME="Imagen1" ALIGN=BOTTOM WIDTH=100% BORDER=0>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="BLUE">USUARIO :<BR>
			<?
                                $tmp = explode(" ",$c2);
                                print $tmp[0];
                        ?>
			</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/gohome.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm2;?><IMG SRC="imagenes/kappfinder.png" NAME="Imagen6" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm3;?><IMG SRC="imagenes/printer2.png" NAME="Imagen7" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm4;?><IMG SRC="imagenes/kwrite.png" NAME="Imagen5" ALIGN=BOTTOM WIDTH=40 HEIGHT=40 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm5;?><IMG SRC="imagenes/personal.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm6;?><IMG SRC="imagenes/kdf.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm7;?><IMG SRC="imagenes/kdict.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm8;?><IMG SRC="imagenes/salir.jpg" NAME="Imagen2" ALIGN=BOTTOM WIDTH=28 HEIGHT=32 BORDER=0></A></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=10% ALIGN=CENTER>
			<FONT COLOR="#d50000"><FONT FACE="LucidabRIGHT, serif"><FONT SIZE=3>
			VENTAS
			</FONT></FONT></FONT>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="BLUE">EN LINEA</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Volver al Menu Principal</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consulta<BR>Ventas</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Reporte<BR>Ventas</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Volante<BR>Ventas</FONT></A></P>
		</TD>
				<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm5;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consultar Pago<BR>Proveedores</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm6;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Crear Cuadre<BR>Ventas</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm7;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consultar Cuadre Ventas</FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm8;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Salir</FONT></A></P>
		</TD>
	</TR>
</TABLE>
</BODY>
</HTML>

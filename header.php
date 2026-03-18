<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$tm1="<A HREF=\"posxrl00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm2="<A HREF=\"posxcm00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm3="<A HREF=\"posxvn00.php?sid=".$sid."\" TARGET=\"_top\">";
$tm4="<A HREF=\"posxmg00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm5="<A HREF=\"posxtr00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm7="<A HREF=\"posxps00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm8="<A HREF=\"posxof00.php?sid=".$sid."\" TARGET=\"principal\">";
$tm6="<A HREF=\"salir.php?sid=".$sid."\" TARGET=\"_top\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BASE TARGET="_top">
<TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=0>
	<TR VALIGN=TOP>
		<TD WIDTH=12%>
			<IMG SRC="imagenes/logoonly.jpg" NAME="Imagen1" ALIGN=BOTTOM WIDTH=85% BORDER=0>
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
			<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/clock.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm7;?><IMG SRC="imagenes/kdmconfig.png" NAME="Imagen9" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm2;?><IMG SRC="imagenes/cajamenor.jpg" NAME="Imagen5" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm3;?><IMG SRC="imagenes/register.gif" NAME="Imagen6" ALIGN=BOTTOM WIDTH=40 HEIGHT=40 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm4;?><IMG SRC="imagenes/kthememgr.png" NAME="Imagen7" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm5;?><IMG SRC="imagenes/kfm_home.png" NAME="Imagen8" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm8;?><IMG SRC="imagenes/Ofiotros.jpg" NAME="Imagen8" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm6;?><IMG SRC="imagenes/salir.jpg" NAME="Imagen2" ALIGN=BOTTOM WIDTH=28 HEIGHT=32 BORDER=0></A></P>
		</TD>
	</TR>
	<TR VALIGN=TOP>
		<TD WIDTH=12% ALIGN=CENTER>
			<FONT COLOR="#d50000"><FONT FACE="LucidabRIGHT, serif"><FONT SIZE=3>
			SISTEMA P.O.S.<BR>
			ALMACEN <?echo $alm?>
			</FONT></FONT></FONT>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="BLUE">EN LINEA</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm1;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Reloj</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm7;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Personal</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm2;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Caja Menor</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm3;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Ventas</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm4;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Mercancias</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm5;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Oficina</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm8;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">OfiOtros</FONT></FONT></FONT></A></P>
		</TD>
		<TD WIDTH=10%>
			<P ALIGN=CENTER><?print $tm6;?><FONT SIZE=3><FONT FACE="LucidabRIGHT, serif"><FONT COLOR="GREY">Salir</FONT></FONT></FONT></A></P>
		</TD>
	</TR>
</TABLE>
</BODY>
</HTML>

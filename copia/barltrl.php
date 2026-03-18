<?
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$tm1="<A HREF=\"posxrl01.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxrlc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxrla1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxrlr1.php?sid=".$sid."\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">CONTROL DE HORARIO</FONT></P>
<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/package_utilities.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Nueva Entrada o Salida</FONT></A></P>
<P ALIGN=CENTER><?print $tm2;?><IMG SRC="imagenes/kappfinder.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consulta de Control de Horario</FONT></A></P>
<P ALIGN=CENTER><?print $tm3;?><IMG SRC="imagenes/recycler.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Actualizacion<BR>Visitantes</FONT></A></P>
<P ALIGN=CENTER><?print $tm4;?><IMG SRC="imagenes/printer2.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Reporte Control de Horario</FONT></A></P>
</BODY>
</HTML>

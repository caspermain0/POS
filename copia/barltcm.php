<?
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$tm1="<A HREF=\"posxcm01.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxal01.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxalc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxalg1.php?sid=".$sid."\" TARGET=\"central\">";
$tm5="<A HREF=\"posxpg01.php?sid=".$sid."\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY"><BR>CAJA MENOR</FONT></P>
<P ALIGN=CENTER>
<?print $tm1;?><IMG SRC="imagenes/icons.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Gastos Caja Menor</FONT></A>
<BR><BR>
<?print $tm2;?><IMG SRC="imagenes/apple-red.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">A&#241;adir a la Lista de Almuerzos</FONT></A>
<BR><BR>
<?print $tm3;?><IMG SRC="imagenes/kappfinder.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consultar Almuerzos</FONT></A>
<BR><BR>
<?print $tm4;?><IMG SRC="imagenes/3floppy_umount.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Guardar Almuerzos</FONT></A>
<BR><BR>
<?print $tm5;?><IMG SRC="imagenes/inetd.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm5;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Valor Almuerzo</FONT></A>
</P>
</BODY>
</HTML>


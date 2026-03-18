<?
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$tm1="<A HREF=\"posxvvm1.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxvva1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxvvi1.php?sid=".$sid."\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">VOLANTE DE VENTAS</FONT></P>
<BR>
<P ALIGN=CENTER>
<?print $tm1;?><IMG SRC="imagenes/register2.gif" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cajas Mecanicas</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm2;?><IMG SRC="imagenes/recycler.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Autorizacion Reimpresion</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm3;?><IMG SRC="imagenes/printer2.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Volante</FONT></A></P>
</BODY>
</HTML>


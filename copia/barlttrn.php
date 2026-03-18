<?
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c2=$HTTP_SESSION_VARS["c2"];
$tm1="<A HREF=\"posxtr01.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxtra1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxtri1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxncof1.php?sid=".$sid."\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">OFICINA</FONT></P>
<P ALIGN=CENTER>
<?print $tm2;?><IMG SRC="imagenes/recycler.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Retransmision Info</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm3;?><IMG SRC="imagenes/kdisknav.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Acople de Informacion</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm4;?><IMG SRC="imagenes/korganizer.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Necesidades</FONT></A></P>
</BODY>
</HTML>


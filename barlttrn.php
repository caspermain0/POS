<?
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c5=$_SESSION["c5"];
$alm=$_SESSION["alm"];
$tm1="<A HREF=\"posxtr01.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxtra1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxtri1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxncof1.php?sid=".$sid."\" TARGET=\"central\">";
$tm5="<a href=\"http://ss01.almacenesonly.com/intranet/varbonc01.php?alm=$alm&ced=$c5\" TARGET=\"central\">";
$tm9="<A HREF=\"posxar01.php?sid=".$sid."\" TARGET=\"central\">";
$tm10="<A HREF=\"posxncoftip.php?sid=".$sid."&op=1&alm=$alm\" TARGET=\"central\">";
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
<P ALIGN=CENTER>
<?print $tm10;?><IMG SRC="../imagenes/tipo.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm10;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Tipografia</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm9;?><IMG SRC="imagenes/documentation.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm9;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Documentos</FONT></A></P>
<P ALIGN=CENTER>
<?print $tm5;?><IMG SRC="imagenes/money.jpg" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm5;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Bonos ONLY</FONT></A></P>
</BODY>
</HTML>


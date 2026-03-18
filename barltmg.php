<?
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$tm1="<A HREF=\"posxmg01.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxmge1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxmgs1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxmgl0.php?sid=".$sid."\" TARGET=\"central\">";
$tm5="<A HREF=\"posxmga1.php?sid=".$sid."\" TARGET=\"central\">";
$tm6="<A HREF=\"posxmgc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm7="<A HREF=\"posxmgb1.php?sid=".$sid."\" TARGET=\"central\">";
$tm8="<A HREF=\"posxmgp1.php?sid=".$sid."\" TARGET=\"central\">";
$tm9="<A HREF=\"posxmgrt1.php?sid=".$sid."\" TARGET=\"central\">";
$tm10="<A HREF=\"posxmgcp1.php?sid=".$sid."\" TARGET=\"central\">";
$tm11="<a href=\"pos00067.php?sid=".$sid."\"&op=1 target=\"central\">";
$tm12="<A HREF=\"posxmgcm1.php?sid=".$sid."\" TARGET=\"central\">";
$tm13="<A HREF=\"posxmgcmc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm14="<A HREF=\"posxmgcmb1.php?sid=".$sid."\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">MERCANCIAS</FONT>
<BR>
<?print $tm1;?><IMG SRC="imagenes/ark.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Nueva Caja</FONT></A>
<BR>
<?print $tm2;?><IMG SRC="imagenes/furgon.jpg" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Envio</FONT></A>
<BR>
<?print $tm3;?><IMG SRC="imagenes/synaptic.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Solicitud</FONT></A>
<BR>
<?print $tm4;?><IMG SRC="imagenes/kthememgr.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Llegada</FONT></A>
<BR>
<?print $tm5;?><IMG SRC="imagenes/money4.gif" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm5;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cambio Precio Cajas</FONT></A>
<BR>
<?print $tm6;?><IMG SRC="imagenes/kappfinder.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm6;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consulta</FONT></A>
<BR>
<?print $tm11;?><IMG SRC="imagenes/bodega.jpg" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm11?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Detalle Mcia_Guardada</FONT></A>
<BR>
<?print $tm7;?><IMG SRC="imagenes/editdelete.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm7;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Anular</FONT></A>
<BR>
<?print $tm8;?><IMG SRC="imagenes/personal.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm8;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consultar Proveedor</FONT></A>
<BR>
<?print $tm9;?><IMG SRC="imagenes/edit.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm9;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Crear Rotulo</FONT></A>
<BR>
<?print $tm10;?><IMG SRC="imagenes/precio.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm10;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cambio Precio</FONT></A>
<BR>
<?print $tm12;?><IMG SRC="imagenes/devolucion.jpeg" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm12;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cambio Mercancia</FONT></A>
<BR>
<?print $tm13;?><IMG SRC="imagenes/devolucioncon.jpg" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm13;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consulta</FONT></A>
<BR>
<?print $tm14;?><IMG SRC="imagenes/devolucionanu.jpg" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm14;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Anulacion</FONT></A>
<BR>
</P>
</BODY>
</HTML>


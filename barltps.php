<?
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$tm1="<A HREF=\"posxpsc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm6="<A HREF=\"posxpsr1.php?sid=".$sid."\" TARGET=\"central\">";
$tm2="<A HREF=\"posxpsa1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxpsw1.php?sid=".$sid."\" TARGET=\"central\">";
$tm4="<A HREF=\"posxpsl1.php?sid=".$sid."\" TARGET=\"central\">";
$tm5="<A HREF=\"posxpsg1.php?sid=".$sid."&e1=0\" TARGET=\"central\">";
$tm6="<A HREF=\"http://192.168.2.101\" TARGET=\"central\">";
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<P ALIGN=CENTER><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">MANEJO DE PERSONAL</FONT>
<BR>
<?print $tm1;?><IMG SRC="imagenes/kappfinder.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Consulta Personal</FONT></A>
<BR>
<?print $tm6;?><IMG SRC="imagenes/printer2.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm6;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Reportes Personal</FONT></A>
<BR>
<?print $tm2;?><IMG SRC="imagenes/recycler.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Actualizacion<BR>Ubicacion</FONT></A>
<BR>
<?print $tm3;?><IMG SRC="imagenes/password.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cambio Contrase&ntilde;a</FONT></A>
<BR>
<?print $tm4;?><IMG SRC="imagenes/lista.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm4;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Lista Temporal de Personal</FONT></A>
<BR>
<?print $tm5;?><IMG SRC="imagenes/3floppy2.png" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm5;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Archivo de Personal</FONT></A>
<BR>
<?print $tm6;?><IMG SRC="imagenes/ipcam.gif" NAME="Imagen1" ALIGN=BOTTOM WIDTH=32 HEIGHT=32 BORDER=0><BR>
<?print $tm6;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Camara</FONT></A>

</P>
</BODY>
</HTML>

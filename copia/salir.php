<?php
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
session_destroy();
?>
<HTML>
<HEAD>
	<META http-equiv="refresh" content="0; URL=index.php">
	<TITLE>SISTEMA POS ALMACENES ONLY</TITLE>
</HEAD>
<BODY>
<P ALIGN=CENTER><FONT COLOR="#FF0000"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>GRACIAS POR UTILIZAR EL SISTEMA<br /></FONT></FONT></FONT></P>
<?
include('footer.html');
?>

<?php
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
  $d1=($_POST["d1"]=="")?$_GET["d1"]:$_POST["d1"];//BONO NO.
  $t="MODIFICAR DATOS CAMBIO DE MERCANCIA No $d1";
  $query = "SELECT * FROM pvvncm01 WHERE f1=$d1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
  impdat($t,5,0);
  $tmp1="<FORM ACTION=\"posxmgcme2.php?sid=".$sid."&d1=$d1\" method=\"POST\">";
  print $tmp1;
  ?>
  <TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
	  <TR VALIGN=CENTER>
		  <TH WIDTH=50%>
			  <P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
			  Consecutivo No.	  :
			  </FONT></FONT></FONT>
			  </P>
			  </TH>
		  <TH WIDTH=50%>
			  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
			  <?echo "        ".$row['f1']?>
			  </FONT></FONT></FONT>
			  </P>
		  </TH>
	  </TR>
	  <TR VALIGN=CENTER>
		  <TD WIDTH=50%>
			  <P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
			  No Factura :
			  </FONT></FONT></FONT>
			  </P>
		  </TD>
		  <TD WIDTH=50%>
			  <?$tm="<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$row['f4']."\"SIZE=20 MAXLENGTH=15 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
			  echo $tm;
			  ?>
		  </TD>
	  </TR>
	  <TR VALIGN=CENTER>
		  <TD WIDTH=50%>
			  <P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
			  FECHA COMPRA (AAAAMMDD) :
			  </FONT></FONT></FONT>
			  </P>
		  </TD>
		  <TD WIDTH=50%>
			  <?$tm="<INPUT TYPE=TEXT NAME=\"d3\" VALUE=\"".str_replace("-","",$row['f5'])."\" SIZE=10 MAXLENGTH=8 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
			  echo $tm;
			  ?>
		  </TD>
	  </TR>
	  <TR VALIGN=CENTER>
		  <TD WIDTH=50%>
			  <P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
			  ALMACEN COMPRA :
			  </FONT></FONT></FONT>
			  </P>
		  </TD>
		  <TD WIDTH=50%>
			  <?$tm="<INPUT TYPE=TEXT NAME=\"d4\" VALUE=\"".$row['f6']."\"SIZE=4 MAXLENGTH=2 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
			  echo $tm;
			  ?>
		  </TD>
	  </TR>
  </TABLE>
  <BR>
  <BR>
  <P ALIGN=CENTER>
  <INPUT TYPE="submit" value="ACEPTAR">
  </form>
  <BR>
  <BR>
  <BR>
  <BR>
  <BR>
  <BR>
  <?
  pg_close($connection);
}
include('footer.html');
?>

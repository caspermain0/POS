<?php
include('func.php');
include ('genct001.php');
$sid=$_GET["sid"];
$t="NUEVO CAMBIO DE MERCANCIA";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
  
  $query = "SELECT * FROM pvvncm01 WHERE NOT f11";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  $row = ($rows>0)?pg_fetch_array($result, 0, PGSQL_ASSOC):"";
  if($rows==0)
  {
	  $query = "SELECT max(f1) as f1 FROM pvvncm01";
	  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	  $rows = pg_num_rows($result);
	  $row = ($rows>0)?pg_fetch_array($result, 0, PGSQL_ASSOC):"";
	  $sec=$row['f1']+1;
	  ?>
	  </HEAD>
	  <BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	  <BR>
	  <?
	  impdat($t,5,0);
	  $tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgcm2.php?sid=".$sid."\" method=\"POST\">";
	  print $tmp1;
	  ?>
	  <TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		  <TR VALIGN=CENTER>
			  <TH WIDTH=100% COLSPAN=2>
				  <P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				  Consecutivo No. <?echo "        ".$sec?>
				  </FONT></FONT></FONT>
				  </P>
			  </TH>
		  </TR>
		  <TR VALIGN=CENTER>
			  <TD WIDTH=40%>
				  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				  No Factura :
				  </FONT></FONT></FONT>
				  </P>
			  </TD>
			  <TD WIDTH=60%>
				  <INPUT TYPE=TEXT NAME="d1" SIZE=4 MAXLENGTH=4 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				  
				  <INPUT TYPE=TEXT NAME="d2" SIZE=15 MAXLENGTH=12 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			  </TD>
		  </TR>
		  <TR VALIGN=CENTER>
			  <TD WIDTH=40%>
				  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				  FECHA COMPRA (AAAAMMDD) :
				  </FONT></FONT></FONT>
				  </P>
			  </TD>
			  <TD WIDTH=60%>
				  <INPUT TYPE=TEXT NAME="d3" SIZE=10 MAXLENGTH=8 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			  </TD>
		  </TR>
		  <TR VALIGN=CENTER>
			  <TD WIDTH=40%>
				  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				  ALM COMPRA :
				  </FONT></FONT></FONT>
				  </P>
			  </TD>
			  <TD WIDTH=60%>
				  <INPUT TYPE=TEXT NAME="d4" SIZE=10 MAXLENGTH=8 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			  </TD>
		  </TR>
	  </TABLE>
	  <BR>
	  <?
	  impdat3("RECUERDE ANULAR LOS BONOS QUE NO FUERON ENTREGADOS POR EL CLIENTE AL FINAL DEL DÍA, ES OBLIGATORIO QUE NO SE QUEDEN BONOS PENDIENTES POR ANULAR PARA EL DÍA SIGUIENTE",5,1);
	  ?>
	  <BR>
	  <P ALIGN=CENTER>
	  <INPUT TYPE="submit" value="ACEPTAR">
	  </form>
	  <script type="text/javascript"><!--
	  document.form1.d1.focus();
	  //--></script>
	  <BR>
	  <BR>
	  <BR>
	  <BR>
	  <BR>
	  <BR>
	  <?
  }
  else
  {
	  $tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm3.php?sid=".$sid."\">";
	  echo $tmp;
	  ?>
	  </HEAD>
	  <BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	  <BR>
	  <?
  }
  pg_close($connection);
}
include('footer.html');
?>

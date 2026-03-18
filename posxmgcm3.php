<?php
include('func.php');
include ('genct001.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="CAMBIO DE MERCANCIA EN ALMACEN";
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
  $d1=$_POST["d1"];
  $d1=($d1=="")?$_GET["d1"]:$d1;
      
  $query = "SET client_encoding ='LATIN1';";
  $result = pg_query($connection, $query);  
  impdat($t,4,1);
  $query = "SELECT t1.*,t2.f2 AS nom,t2.f3 AS ape FROM pvvncm01 as t1,pvpr0001 as t2 WHERE t1.f10=t2.f1 AND NOT t1.f11";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  $row = ($rows>0)?pg_fetch_array($result, 0, PGSQL_ASSOC):"";
  $id=$row['f1']+0;
  $query2 = "SELECT t1.*,t2.f3 as pro FROM pvvncm02 as t1,pvprsc01 as t2 WHERE t1.f1=$id AND t1.f6=t2.f2 AND t1.f4=t2.f1";
  $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
  $rows2 = pg_num_rows($result2);
  $sec =$rows2+1;
  $vtot = 0;
  for($i=0;$i<$rows2;$i++)
  {
	  $row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
	  $vtot+=$row2['f8'];
  }
  ?>
  <TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
	  <TR VALIGN=CENTER>
		  <TD WIDTH=20%>
			  <P ALIGN=CENTER>
			  <?print "<A HREF=\"posxmgcme1.php?sid=".$sid."&d1=$id\" TARGET=\"central\">";?>
			  <IMG SRC="imagenes/kate.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
			  <BR>
			  <FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">MODIFICAR</FONT>
			  </A></P>
		  </TD>
		  <TD WIDTH=60%>
			  <TABLE WIDTH=100% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				  <TR VALIGN=CENTER>
					  <TD WIDTH=100% COLSPAN=2>
						  <P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <B>Consecutivo No.    </B><?echo $id?>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
				  </TR>
				  <TR VALIGN=CENTER>
					  <TD WIDTH=30%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <B>No Factura    </B>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
					  <TD WIDTH=70%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <?echo $row['f4']?>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
				  </TR>
				  <TR VALIGN=CENTER>
					  <TD WIDTH=30%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <B>Fecha Compra  </B>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
					  <TD WIDTH=70%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <?
						  $m=substr($row['f5'],5,2);
						  $d=substr($row['f5'],8,2);
						  $a=substr($row['f5'],0,4);
						  echo $mes[$m-1]." ".$d." DE ".$a;
						  ?>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
				  </TR>
				  <TR VALIGN=CENTER>
					  <TD WIDTH=30%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <B>Almacen Compra  </B>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
					  <TD WIDTH=70%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <?echo $row['f6']?>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
				  </TR>
				  <TR VALIGN=CENTER>
					  <TD WIDTH=30%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <B>Total Bono  </B>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
					  <TD WIDTH=70%>
						  <P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						  <?echo number_format($vtot,0,',','.')?>
						  </FONT></FONT></FONT>
						  </P>
					  </TD>
				  </TR>
			  </TABLE>
		  </TD>
		  <TD WIDTH=20%>
			  <?
			  if($rows2!=0)
			  {
			  ?>
				  <P ALIGN=CENTER>
				  <?print "<A HREF=\"posxmgcm5.php?sid=".$sid."&d1=$id&d2=$vtot\" TARGET=\"central\">";?>
				  <IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
				  <BR>
				  <FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR</FONT>
				  </A></P>
			  <?
			  }
			  
			  ?>
		  </TD>
	  </TR>
  </TABLE>
  </BR></BR>
  <TABLE WIDTH=100% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
	  <TR VALIGN=TOP>
		  <TD WIDTH=40%>
		  <?
			  if($rows2!=0)
			  {
				  $vtot=0;
				  impdat2("MERCANCIA A CAMBIAR",4,0);
				  impdat2("HAGA CLICK EN EL ELEMENTO PARA ELIMINARLO",3,0);
				  ?>
				  <TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					  <TR VALIGN=TOP bgcolor=#decbad>
						  <TH WIDTH=10% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  VEN
							  </FONT>
						  </TH>
						  <TH WIDTH=10% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  SEC
							  </FONT>
						  </TH>
						  <TH WIDTH=10% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  CANT.
							  </FONT>
						  </TH>
						  <TH WIDTH=30% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  PRODUCTO
							  </FONT>
						  </TH>
						  <TH WIDTH=20% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  VALOR UNITARIO
							  </FONT>
						  </TH>
						  <TH WIDTH=20% align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  VALOR TOTAL
							  </FONT>
						  </TH>
					  </TR>
				  <?
				  $g=1;
				  $vtot = 0;
				  for($i=0;$i<$rows2;$i++)
				  {
					  $row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					  $vtot+=$row2['f8'];
					  $tm1="<A HREF=\"posxmgcmm1.php?sid=".$sid."&d1=".$row['f1']."&d2=".$row2['f2']."\" TARGET=\"central\">";
					  ?>
					  <TR VALIGN=TOP BGCOLOR=#FFFFFF>
						  <TD align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo $row2['f3'];?>
							  </A></FONT>
						  </TD>
						  <TD align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo $row2['f4'];?>
							  </A></FONT>
						  </TD>
						  <TD align=LEFT>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo $row2['f5'];?>
							  </A></FONT>
						  </TD>
						  <TD align=CENTER>
							  <P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo $row2['pro'];?>
							  </A></FONT></P>
						  </TD>
						  <TD align=CENTER>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo number_format($row2['f7'],0,',','.');?>
							  </A></FONT>
						  </TD>
						  <TD align=RIGHT>
							  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							  <?echo $tm1;
							  echo number_format($row2['f5']*$row2['f7'],0,',','.');?>
							  </A></FONT>
						  </TD>
					  </TR><?
				  }?>
				  </TABLE>
				  <BR>
				  <?
				  impdat("TOTAL $".number_format($vtot,0,',','.'),4,0);
			  }
		  ?>
		  </TD>
		  <TD WIDTH=60%>
			  <?
			  if($d1=="")
			  {
			    $tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgcm3.php?sid=".$sid."\" method=\"POST\">";
			  }else{
			    $tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgcm4.php?sid=".$sid."&id=".$id."&sec=".$sec."&d1=$d1\" method=\"POST\">";
			  }
			  print $tmp1;?>
			  <TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				  <TR VALIGN=CENTER bgcolor=#91cfff>
					  <TD WIDTH=100% align=CENTER COLSPAN=2>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						  REGISTRAR PRODUCTO A CAMBIAR
						  </FONT>
					  </TD>
				  </TR>
				  <?
				  if($d1=="")
				  {
				  ?>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  SECCION :
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <?
						  echo "<INPUT TYPE=TEXT NAME=\"d1\" SIZE=6 MAXLENGTH=5 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
						  ?>
					  </TD>
				  </TR>
				  <?
				  }else{
				  ?>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  SECCION :
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <?
						  echo $d1;
						  ?>
					  </TD>
				  </TR>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  VENDEDOR:
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <?echo "<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$d2."\" SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">";?>
					  </TD>
				  </TR>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  CANTIDAD:
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <INPUT TYPE=TEXT NAME="d3" SIZE=4 MAXLENGTH=2 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
					  </TD>
				  </TR>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  PRODUCTO :
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <SELECT NAME="d4">
						  <?
						  $query3 = "SELECT * FROM pvprsc01 WHERE f1=$d1";
						  $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
						  $rows3 = pg_num_rows($result3);    
						  for($i=0;$i<$rows3;$i++)
						  {
							  $row3 = pg_fetch_array($result3, $i, PGSQL_ASSOC);
							  $tm=(trim($row['f2'])==$d4)?"SELECTED":"";
							  echo "<OPTION VALUE=".$row3['f2']." $tm>".$row3['f2']." - ".$row3['f3'];
						  }
						  ?>
						  </SELECT>
					  </TD>
				  </TR>
				  <TR VALIGN=LEFT>
					  <TD WIDTH=30% align=LEFT>
						  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						  VALOR UNITARIO:
						  </FONT>
					  </TD>
					  <TD WIDTH=70% align=LEFT>
						  <INPUT TYPE=TEXT NAME="d5" SIZE=15 MAXLENGTH=12 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
					  </TD>
				  </TR>
				  <?
				  }
				  ?>
			  </TABLE>
			  <?
			  $tmp1="<input type=\"hidden\" name=\"d7\" value=".$paq." >\n";
			  print $tmp1;
			  ?>
			  <P ALIGN=CENTER>
			  <?
			  if($d1=="")
			  {
				  ?><INPUT TYPE="submit" value="CONSULTAR"><?
			  }else{
				  ?><INPUT TYPE="submit" name="b1" value="GRABAR"><?
				  ?><INPUT TYPE="submit" name="b1" value="CAMBIAR SECCION"><?
			  }
			  ?>
			  </P>
			  </form>
			  <script type="text/javascript"><!--
			  document.form1.d1.focus();
			  //--></script>
		  </TD>
	  </TR>
  </TABLE>
  <?
  pg_close($connection);
}
include('footer.html');
?>

<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="GUARDAR MERCANCIA EN BODEGA";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$connection2 = @pg_connect ("host=ss01 dbname=ped user=$user password=$pass");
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
	$d1=$_POST["d1"];
	$d1=($d1=="")?$_GET["d1"]:$d1;
	$query = "SET client_encoding ='LATIN1';";
        $result = pg_query($connection, $query);
	$query = "SET client_encoding ='UTF-8';";
        $result = pg_query($connection2, $query);
	impdat($t,4,1);
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvmg0001,pvsc0001,pvpr0001 WHERE pvmg0001.f1=(SELECT max(f1) FROM pvmg0001) AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$m=substr($row['f5'],5,2);
	$d=substr($row['f5'],8,2);
	$a=substr($row['f5'],0,4);
	$paq=$row['f1'];
	$sec=$row['f3'];
	$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($d1=="")
	{
		$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmg03.php?sid=".$sid."\" method=\"POST\">";
	}else{
		$query2 = "SELECT f3,f4 FROM pedrefer WHERE f1=$d1 AND f6=$sec group by f3,f4 ORDER BY f3,f4";
		$result2 = pg_query($connection2, $query2) or die("No tiene acceso a esto o datos duplicados");
		$rows2 = pg_num_rows($result2);
		if($rows2==0)
		{
			$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmg03.php?sid=".$sid."\" method=\"POST\">";
			$d1="";
		}else{
			$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgn1.php?sid=".$sid."&d1=$d1&sec=$sec\" method=\"POST\">";
		}
		
	}
	
	?>
	<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=20%>
				<P ALIGN=CENTER>
				<?print "<A HREF=\"posxmgmc1.php?sid=".$sid."\" TARGET=\"central\">";?>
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
							<B>CAJA No.    </B><?echo $paq?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>SECCION      </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f3']." - ".$row['f13']?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>RESPONSABLE  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f4']." - ".rtrim($row['f14'])." ".rtrim($row['f15'])?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA GRABACION  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $mes[$m-1]." ".$d." DE ".$a?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
				</TABLE>
			</TD>
			<TD WIDTH=20%>
				<?
				$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
				?>
					<P ALIGN=CENTER>
					<?print "<A HREF=\"posxmg04.php?sid=".$sid."\" TARGET=\"central\">";?>
					<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
					<BR>
					<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR E IMPRIMIR</FONT>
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
				if($rows!=0)
				{
					$vtot=0;
					impdat2("CONTENIDO DE LA CAJA",4,0);
					impdat2("HAGA CLICK EN EL ELEMENTO PARA MODIFICARLO",3,0);
					?>
					<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#decbad>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								PROV
								</FONT>
							</TH>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								REF
								</FONT>
							</TH>
							<TH WIDTH=36% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								DESCRIPCION
								</FONT>
							</TH>
							<TH WIDTH=12% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								TALLA
								</FONT>
							</TH>
							<TH WIDTH=12% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								CANT
								</FONT>
							</TH>
							<TH WIDTH=20% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								PRECIO
								</FONT>
							</TH>
						</TR>
					<?
					$g=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$tm1="<A HREF=\"posxmgm1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"central\">";
						?>
						<TR VALIGN=TOP BGCOLOR=#FFFFFF>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo $row['f2'];?>
								</A></FONT>
							</TD>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo $row['f3'];?>
								</A></FONT>
							</TD>
							<TD align=LEFT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo $row['f4'];?>
								</A></FONT>
							</TD>
							<TD align=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo $row['f7'];?>
								</A></FONT></P>
							</TD>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo $row['f5'];?>
								</A></FONT>
							</TD>
							<TD align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $tm1;
								echo number_format($row['f6'],2);?>
								</A></FONT>
							</TD>
						</TR><?
					}?>
					</TABLE>
					<BR>
					<?
				}
			?>
			</TD>
			<TD WIDTH=60%>
				<?
				print $tmp1;?>
				<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER bgcolor=#91cfff>
						<TD WIDTH=100% align=CENTER COLSPAN=2>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							REGISTRAR CONTENIDO DE LA CAJA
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
							COD. PROVEEDOR :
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
							COD. PROV:
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							$query3 = "SELECT * FROM pvprov01 WHERE f1=$d1";
							$result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
							$row3 = pg_fetch_array($result3, 0, PGSQL_ASSOC);
							echo $d1." - ".$row3['f2'];
							?>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							REF. :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<SELECT NAME="d2">
							<?
							for($i=0;$i<$rows2;$i++)
							{
								$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
								$tm=(trim($row['f3'])==trim($row2['f3']))?"SELECTED":"";
								echo "<OPTION VALUE=".$row2['f3']." $tm>".$row2['f3']." - ".$row2['f4'];
							}
							?>
							</SELECT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							TALLA:
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<INPUT TYPE=TEXT NAME="d4" SIZE=6 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							CANTIDAD:
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<INPUT TYPE=TEXT NAME="d5" SIZE=6 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							PRECIO PUBLICO:
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							echo "<INPUT TYPE=TEXT NAME=\"d6\" VALUE=\"".$row['f6']."\" SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
							?>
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
					?><INPUT TYPE="submit" name="b1" value="CAMBIAR PROVEEDOR"><?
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

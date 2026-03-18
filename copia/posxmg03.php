<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="GUARDAR MERCANCIA EN BODEGA";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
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
	impdat($t,4,1);
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvmg0001,pvsc0001,pvpr0001 WHERE pvmg0001.f1=(SELECT max(f1) FROM pvmg0001) AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$m=substr($row['f5'],5,2);
	$d=substr($row['f5'],8,2);
	$a=substr($row['f5'],0,4);
	$paq=$row['f1'];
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
	<BR><BR>
	<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP>
			<TD WIDTH=50%>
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
			<TD WIDTH=50%>
				<?
				if($row['f6']=="")
				{
					$row="";
				}
				$tmp1="<FORM ACTION=\"posxmgn1.php?sid=".$sid."\" method=\"POST\">";
				print $tmp1;?>
				<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER bgcolor=#91cfff>
						<TD WIDTH=100% align=CENTER COLSPAN=2>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							REGISTRAR CONTENIDO DE LA CAJA
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							COD. PROVEEDOR :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							echo "<INPUT TYPE=TEXT NAME=\"d1\" VALUE=\"".$row['f2']."\" SIZE=6 MAXLENGTH=5 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
							?>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							REFERENCIA :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							echo "<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$row['f3']."\" SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
							?>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							DESCRIPCION :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							echo "<INPUT TYPE=TEXT NAME=\"d3\" VALUE=\"".$row['f4']."\" SIZE=30 MAXLENGTH=30 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
							?>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							TALLA :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<INPUT TYPE=TEXT NAME="d4" SIZE=6 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							CANTIDAD :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<INPUT TYPE=TEXT NAME="d5" SIZE=6 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=30% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							PRECIO PUBLICO :
							</FONT>
						</TD>
						<TD WIDTH=70% align=LEFT>
							<?
							echo "<INPUT TYPE=TEXT NAME=\"d6\" VALUE=\"".$row['f6']."\" SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">"
							?>
						</TD>
					</TR>
				</TABLE>
				<?
				$tmp1="<input type=\"hidden\" name=\"d7\" value=".$paq." >\n";
				print $tmp1;
				?>
				<P ALIGN=CENTER>
				<INPUT TYPE="submit" value="GRABAR">
				</P>
				</form>
			</TD>
		</TR>
	</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>

<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="LISTA TEMPORAL DE EMPLEADOS";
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
	$query = "SELECT * FROM listatmp";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat($t,5,1);
		impdat("HAGA CLICK EN LA PERSONA PARA SACARLA DE LA LISTA",3,0);
		?>
	<TABLE WIDTH=60% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP>
			<TD WITDH=100%>
				<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP bgcolor=#91cfff>
						<TH WIDTH=15% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							CODIGO
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=65% ALIGN=LEFT>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							NOMBRE
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=20% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							CEDULA
							</FONT></FONT></FONT>
						</TH>
					</TR>
				<?
				$g=1;
				for($i=0;$i<$rows;$i++)
				{
					$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					$tm1="<A HREF=\"posxpsl2.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"central\">";
					if($g==1)
					{
						echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
						$g=0;
					}
					else
					{
						echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
						$g=1;
					}
					?>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo $row['f1'];?>
							</A></FONT>
						</TD>
						<TD ALIGN=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo $row['f2']." ".$row['f3'];?>
							</A></FONT>
						</TD>
						<TD ALIGN=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo $row['f4'];?>
							</A></FONT>
						</TD>
					</TR>
					<?
				}
				?>
					<TR VALIGN=TOP bgcolor=#cdffd5>
						<TD align=LEFT WIDTH=100% COLSPAN=3>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							TOTAL PERSONAS EN LISTA : <?echo $rows?>
							</FONT>
						</TD>
					</TR>
				</TABLE>
				<BR><BR>
			</TD>
		</TR>
		<TR VALIGN=TOP>
			<TD WITDH=100%>
				<TABLE WIDTH=100% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP>
						<TH WIDTH=33% align=center>
							<?print "<A HREF=\"posxpsl4.php?sid=".$sid."\" TARGET=\"central\">";?>
							<IMG SRC="imagenes/filenew.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
							</A>
						</TH>
						<TH WIDTH=33% align=center>
							<?print "<A HREF=\"posxpsl5.php?sid=".$sid."&d1=1\" TARGET=\"central\">";?>
							<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
							</A>
						</TH>
						<TH WIDTH=33% align=center>
							<?print "<A HREF=\"posxpsl5.php?sid=".$sid."&d1=2\" TARGET=\"central\">";?>
							<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
							</A>
						</TH>
					</TR>
					<TR VALIGN=TOP>
						<TD align=center>
							<?print "<A HREF=\"posxpsl4.php?sid=".$sid."\" TARGET=\"central\">";?>
							<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">NUEVA LISTA</FONT>
							</A>
							<BR><BR>
						</TD>
						<TD align=center>
							<?print "<A HREF=\"posxpsl5.php?sid=".$sid."&d1=1\" TARGET=\"CENTRAL\">";?>
							<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">IMPRIMIR POR CODIGO</FONT>
							</A>
							<BR><BR>
						</TD>
						<TD align=center>
							<?print "<A HREF=\"posxpsl5.php?sid=".$sid."&d1=2\" TARGET=\"CENTRAL\">";?>
							<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">IMPRIMIR EN ORDEN ALFABETICO</FONT>
							</A>
							<BR><BR>
						</TD>
					</TR>
				</TABLE>
			</TD>
		</TR>
	<?
	}
	?>
		<TR VALIGN=center>
			<TD WIDTH=100%>
				<?
				$tmp1="<FORM ACTION=\"posxpsl3.php?sid=".$sid."\" method=\"POST\">";
				print $tmp1;
				impdat("AGREGAR PERSONA A LA LISTA",5,1);
				?>
				<TABLE WIDTH=30% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER bgcolor=#91cfff>
						<TD WIDTH=100% align=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							CODIGO
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% align=CENTER>
							<INPUT TYPE=TEXT NAME="d1" SIZE=8 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						</TD>
					</TR>
				</TABLE>
				<P ALIGN=CENTER>
				<INPUT TYPE="submit" value="ACEPTAR">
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

<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="SOLICITUD DE CAJAS A BODEGA";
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
	$query = "SELECT f6 FROM pvct0000";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f6']=='t')
	{
		$fec=date("Y-m-d",time());
		$query = "SELECT * FROM pvct0002 WHERE f1='$fec'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$ftr=$row['f3'];
		if($ftr=="2000-01-01")
		{
			$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13 FROM pvmg0001,pvsc0001,pvmg0003 WHERE pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f7 AND pvmg0001.f9=1 AND pvmg0001.f10=pvmg0003.f1 AND (pvmg0003.f3='$fec' OR pvmg0003.f3='2000-01-01') ORDER BY pvmg0001.f1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat("AUN NO HA SOLICITADO NINGUNA CAJA A LA BODEGA",5,1);
			}else{
				impdat($t,5,1);
				impdat2("HAGA CLICK EN LA CAJA PARA SACARLA DE LA LISTA",3,0);
				?>
			<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WITDH=100% COLSPAN=2>
				<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP bgcolor=#91cfff>
						<TH WIDTH=6% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							NCaja
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=12% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							FecElab
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=6% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							CdSec
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=23% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Seccion
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=6% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Cd.Res
							</FONT></FONT></FONT>
						</TH>
					</TR>
				<?
				$g=1;
				for($i=0;$i<$rows;$i++)
				{
					$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					$tm1="<A HREF=\"posxmgs4.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"central\">";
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
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo $mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4);?>
							</A></FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo $row['f3'];?>
							</A></FONT>
						</TD>
						<TD ALIGN=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $tm1;
							echo substr($row['f13'],0,25);?>
							</A></FONT>
						</TD>
						<TD ALIGN=CENTER>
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
						<TD align=LEFT WIDTH=100% COLSPAN=5>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							TOTAL CAJAS SOLICITADAS : <?echo $rows?>
							</FONT>
						</TD>
					</TR>
				</TABLE>
			</TD>
			</TR>
			<TR VALIGN=center>
			<?
			}
			?>
				<TD WIDTH=50%>
					<?
					$tmp1="<FORM ACTION=\"posxmgs2.php?sid=".$sid."\" name=\"form1\" method=\"POST\">";
					print $tmp1;?>
					<BR><BR><BR>
					<TABLE WIDTH=30% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER bgcolor=#91cfff>
							<TD WIDTH=100% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								SOLICITAR CAJA A BODEGA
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
					<script type="text/javascript"><!--
					document.form1.d1.focus();
					//--></script>

				</TD>
				<TD WIDTH=50%>
					<P ALIGN=CENTER>
					<?
					if($rows!=0)
					{
						print "<A HREF=\"posxmgs3.php?sid=".$sid."\" TARGET=\"central\">";
					?>
						<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
						<BR>
						<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR E IMPRIMIR</FONT>
						</A>
					<?
					}
					?>
					</P>
				</TD>
			</TR>
			</TABLE>
			<?
		}else{
			impdat("YA PREPARO LA INFORMACION DE LA OFICINA Y POR LO TANTO NO PUEDE SOLICITAR NUEVAS CAJAS",5,0);
		}
	}else{
		impdat("ESTAMOS EN INVENTARIO Y NO PUEDE SOLICITAR CAJAS",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>

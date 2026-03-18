<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="AGREGAR CAJAS MECANICAS";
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
	impdat($t,5,0);
	$query = "SELECT * FROM pvct0002 WHERE NOT f7=1 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HAY NINGUN DIA PENDIENTE POR VOLANTE",5,1);
	}
	else
	{
		$tmp1="<FORM ACTION=\"posxvvm2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
	<TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FECHA :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
				for ($i=0; $i<$rows; $i++)
				{
					$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					$f2=$row['f1'];
					$tmp="<OPTION VALUE=".$f2." >".$f2;
					print $tmp;
				}
					?>
				</SELECT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				No. CAJA :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<INPUT TYPE=TEXT NAME="d2" SIZE=10 MAXLENGTH=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				VALOR VENTA TOTAL :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<INPUT TYPE=TEXT NAME="d3" SIZE=20 MAXLENGTH=20 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				No. REPOSICION :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<INPUT TYPE=TEXT NAME="d4" SIZE=10 MAXLENGTH=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CAJERA :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<INPUT TYPE=TEXT NAME="d5" SIZE=10 MAXLENGTH=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
	</TABLE>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
	<BR>
		<?
		$g=0;
		$d=0;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$fec=$row['f1'];
			$query2 = "SELECT * FROM pvmv0003 WHERE f4='$fec' ORDER BY f3";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$rows2 = pg_num_rows($result2);
			for ($j=0; $j<$rows2; $j++)
			{
				if($d==0)
				{
					impdat("CAJAS MECANICAS GRABADAS",5,0);
					impdat("PARA MODIFICAR UNA CAJA HAGA CLICK SOBRE ELLA ",3,0);
					?>
					<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=20% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								FECHA
								</FONT>
							</TH>
							<TH WIDTH=15% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								No. CAJA
								</FONT>
							</TH>
							<TH WIDTH=30% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								VALOR TOTAL VENTA
								</FONT>
							</TH>
							<TH WIDTH=20% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								No. REPOS
								</FONT>
							</TH>
							<TH WIDTH=15% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								CAJERA
								</FONT>
							</TH>
						</TR>
					<?
					$d=1;
				}
				$row2 = pg_fetch_array($result2, $j, PGSQL_ASSOC);
				$tm1="<A HREF=\"posxvve1.php?sid=".$sid."&d1=".$row2['f1']."\" TARGET=\"central\">";
				cambcol();
				?>
					<TD WIDTH=20% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $fec;?>
						</A></FONT>
					</TD>
					<TD WIDTH=15% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $row2['f3'];
						?></A></FONT>
					</TD>
					<TD WIDTH=30% align=RIGHT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo "$ ".number_format($row2['f5'],2);?>
						</A></FONT>
					</TD>
					<TD WIDTH=20% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $row2['f6'];?>
						</A></FONT>
					</TD>
					<TD WIDTH=15% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $row2['f7'];?>
						</A></FONT>
					</TD>
				</TR>
				<?
			}
		}?>
		</TABLE>
		<?
	}
	?>
	<BR>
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
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
function cambcol()
{
	global $g;
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
		$g=0;
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
		$g=1;
	}
}
?>

<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="BONOS - DOLARES Y OTROS";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	?>
	<TABLE WIDTH=95% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER VALIGN=TOP>
	<TR VALIGN=CENTER bgcolor=#91cfff>
		<TD WIDTH=100% align=CENTER>
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $t?>
			</FONT>
		</TD>
	</TR>
	<TR VALIGN=CENTER>
		<TD WIDTH=100% align=CENTER>
		<BR>
		<?
	$fecf=$an."-".$me."-".$di;
	$query = "SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001)-1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f4']==$fecf)
	{
		impdat2("ESTE CUADRE DE VENTAS YA FUE IMPRESO Y GUARDADO",5,1);
	}else{
		$query = "SELECT * FROM pvcv0008 WHERE f5>=(SELECT max(f3) FROM pvcv0001) AND f5<='$fecf' ORDER BY f4,f5,f3";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat2("NO HAY NINGUN BONOS - DOLARES - OTROS",4,1);
		}
		else
		{
			$vtot=0;
			$g=0;
			impdat2("HAGA CLICK EN EL QUE QUIERA MODIFICAR",3,0);
			?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#decbad>
					<TH WIDTH=25% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						FECHA
						</FONT>
					</TH>
					<TH WIDTH=15% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						TIPO
						</FONT>
					</TH>
					<TH WIDTH=30% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						DENOMINACION
						</FONT>
					</TH>
					<TH WIDTH=30% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						VALOR
						</FONT>
					</TH>
				</TR>
			<?
			$g=1;
			$bon=0;
			$dol=0;
			$otr=0;
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$vtot+=$row['f3'];
				$tm1="<A HREF=\"posxbdm1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"cuadro1\">";
				switch ($row['f4'])
				{
					case 'B':
						$bon++;
						echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
						break;
					case 'D':
						$dol++;
						echo "<TR VALIGN=TOP BGCOLOR=#c4fdff>";
						break;
					case 'O':
						$otr++;
						echo "<TR VALIGN=TOP BGCOLOR=#ffeddd>";
						break;
				}
				?>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $row['f5'];?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?
						echo $tm1;
						echo $row['f4'];
						?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo $row['f2'];?>
						</A></FONT>
					</TD>
					<TD align=RIGHT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo $tm1;
						echo "$ ".number_format($row['f3'],2);
						?>
						</A></FONT>
					</TD>
				</TR>
				<?
			}?>
			<TR VALIGN=TOP bgcolor=#cdffd5>
				<TD align=RIGHT COLSPAN=3>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					TOTAL
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($vtot,2);
					?>
					</FONT>
				</TD>
			</TR>
			</TABLE>
			<?
		}
		?>
		<BR>
		<?
		if($rows<30)
		{
			impdat2("REGISTRAR NUEVO",4,0);
			$tmp1="<FORM NAME=\"form1\" ACTION=\"posxbdn1.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						FECHA :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?
						$query2 = " SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001);";
						$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
						$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
						$fec1=$row2['f3'];
						$fec2=$an."-".$me."-".$di;?>
						<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$mes1=substr($fec1,5,2);
						$mes2=substr($fec2,5,2);
						for ($i=$mes1; $i<=$mes2; $i++)
						{
							$tmp="<OPTION VALUE=".$i." >".$nmes[$i-1];
							print $tmp;
						}?>
						</SELECT>
						<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$dia1=substr($fec1,8,2);
						$dia2=substr($fec2,8,2);
						if($dia1>$dia2)
						{
							for ($i=$dia1; $i<=31; $i++)
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
								print $tmp;
							}
							for ($i=1; $i<=$dia2; $i++)
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
								print $tmp;
							}
						}else{
							for ($i=$dia1; $i<=$dia2; $i++)
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
								print $tmp;
							}
						}?>
						</SELECT>
						DE
						<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$ano1=substr($fec1,0,4);
						$ano2=substr($fec2,0,4);
						for ($i=$ano1; $i<=$ano2; $i++)
						{
							$tmp="<OPTION VALUE=".$i." >".$i;
							print $tmp;
						}?>
						</SELECT>
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						DENOMINACION :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d4" SIZE=15 MAXLENGTH=15 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						VALOR :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d5" SIZE=15 MAXLENGTH=15 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						TIPO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<SELECT NAME="d6" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
							<?
							if($bon<20)
							{
								echo "<OPTION VALUE=B SELECTED>BONOS";
							}
							if($dol<5)
							{
								echo "<OPTION VALUE=D >DOLARES";
							}
							if($otr<5)
							{
								echo "<OPTION VALUE=O >OTROS";
							}
							?>
						</SELECT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" value="GRABAR">
			</P>
			</form>
			<script type="text/javascript"><!--
			document.form1.d4.focus();
			//--></script>
			<?
		}
	}
	?>
		</TD>
	</TR>
</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>

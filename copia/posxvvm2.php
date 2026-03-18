<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="AGREGAR CAJAS MECANICAS";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$w=0;
	$d1=$_POST["d1"];//FECHA
	$d2=$_POST["d2"];//NO. CAJA
	$d3=$_POST["d3"];//VALOR VENTA TOTAL
	$d4=$_POST["d4"];//NO. REPOSICION
	$d5=$_POST["d5"];//CAJERA
	if((is_numeric($d2))and(is_numeric($d3))and(is_numeric($d4))and(is_numeric($d5)))
	{
		$query = "SELECT * FROM pvmv0003 WHERE f3=$d2 AND f4=$d1";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$tm="ESTA CAJA YA ESTA CREADA EN ESTA FECHA";
		}else{
			$query = "SELECT * FROM pvpr0001 WHERE f1=$d5";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm="NO EXISTE ESTE CODIGO DE CAJERA";
			}else{
				$w=1;
			?></HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<BR>
				<?	$tm="";
					impdat($t,5,0);
					$tmp1="<FORM ACTION=\"posxvvm3.php?sid=".$sid."\" method=\"POST\">";
					print $tmp1;
				?>
				<TABLE WIDTH=60% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=LEFT>
						<TD WIDTH=35% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							FECHA :
							</FONT>
						</TD>
						<TD WIDTH=65% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $d1?>
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=35% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							No. CAJA :
							</FONT>
						</TD>
						<TD WIDTH=65% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $d2?>
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=35% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							VALOR VENTA TOTAL :
							</FONT>
						</TD>
						<TD WIDTH=65% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo "$ ".number_format($d3,2)?>
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=35% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							No. REPOSICION :
							</FONT>
						</TD>
						<TD WIDTH=65% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $d4?>
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=LEFT>
						<TD WIDTH=35% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							CAJERA :
							</FONT>
						</TD>
						<TD WIDTH=65% align=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?
							$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
							echo $d5." - ".rtrim($row['f2'])." ".rtrim($row['f3']);
							?>
							</FONT>
						</TD>
					</TR>
				</TABLE>
				<BR>
				<BR>
				<P ALIGN=CENTER>
				<?
				$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d4\" value=".$d4." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d5\" value=".$d5." >\n";
				print $tmp1;
				?>
				<INPUT TYPE="submit" name ="b1" value="ACEPTAR">
				<INPUT TYPE="submit" name ="b1" value="CANCELAR">
				</form>
				<?
			}
		}
	}else{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
	}
	pg_close($connection);
	if($w==0)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxvvm1.php?sid=".$sid."\">";
		echo $tmp;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
		<?impdat($tm,4,1);?>
		</BODY>
		</HTML>
		<?
	}else
	{
		include('footer.html');
	}
}
?>

<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="CONSULTA DE VENTAS";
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
	if(acceso($c3,6))
	{
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxvnc2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=55% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=center COLSPAN=3>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					ORGANIZADO POR --
					<INPUT type = radio name="d1" value=1 CHECKED> TOTAL CAJAS
					<INPUT type = radio name="d1" value=2 > SECCIONES
					<INPUT type = radio name="d1" value=3 > EMPLEADOS
					<INPUT type = radio name="d1" value=4 > DETALLADA
					</FONT></FONT></FONT>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=center COLSPAN=3>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif">
					<FONT SIZE=3>VENTAS :</FONT><FONT SIZE=3>
					<INPUT type = radio name="d2" value=1 CHECKED> DIARIAS
					<INPUT type = radio name="d2" value=2 > MENSUALES
					</FONT></FONT></FONT>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=33% align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					* DIA :
					<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
					<?
						$d = date("d",time());
						for ($i=1; $i<=31; $i++)
						{
							if($i==$d)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							}
							else
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
							}
							print $tmp;
						}
					?>
					</SELECT>
					</FONT>
				</TD>
				<TD WIDTH=33% align=center >
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					MES :
					<SELECT NAME="d4" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
					<?
						$m = date("m",time());
						for ($i=1; $i<=12; $i++)
						{
							$t=mes($i);
							if($t==$m)
							{
								$tmp="<OPTION VALUE=".$t." SELECTED>".$t;
							}
							else
							{
								$tmp="<OPTION VALUE=".$t." >".$t;
							}
							print $tmp;
						}
					?>
					</SELECT>
					</FONT>
				</TD>
				<TD WIDTH=33% align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					A&#209;O :
					<SELECT NAME="d5" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
					<?
						$m = date("Y",time());
						for ($i=2003; $i<=$m; $i++)
						{
							if($i==$m)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							}
							else
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
							}
							print $tmp;
						}
					?>
					</SELECT>
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=center COLSPAN=3>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					* CONSULTA DETALLADA -- CAJA No.
					<SELECT NAME="d6" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
						<?
						$query = "SELECT * FROM pvct0001 ORDER BY f1";
						$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
						$rows = pg_num_rows($result);
						for ($i=0; $i<$rows; $i++)
						{
							$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
							if($i==0)
							{
								$tmp="<OPTION VALUE=".$row['f1']." SELECTED>".$row['f1'];
							}
							else
							{
								$tmp="<OPTION VALUE=".$row['f1']." >".$row['f1'];
							}
							print $tmp;
						}
						?>
					</SELECT>
					</FONT></FONT></FONT>
				</TD>
			</TR>
		</TABLE>
		<TABLE WIDTH=55% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=3 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=right COLSPAN=3>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					*  CAMPOS OPCIONALES
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<BR>
		<P ALIGN=CENTER>
			<?echo "<input type=\"hidden\" name=\"d7\" value=".$rows.">"?>
		<INPUT TYPE="submit" value="ACEPTAR">
		</form>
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
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
	}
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
?>

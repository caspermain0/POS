<?php
include('func.php');
$sid=$_GET["sid"];
$t="CONSULTA DE BONOS DE CAMBIO DE MERCANCIA";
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
	$query = "SELECT f1 FROM pvvncm01 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxmgcmc2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=70% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=50% align=center BGCOLOR=#e3ffe6>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
				<INPUT type = radio name="d1" value=1 CHECKED> GENERAL
				</FONT></FONT></FONT>
			</TD>
			<TD WIDTH=50% align=center BGCOLOR=#e0f0ff>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
				<INPUT type = radio name="d1" value=2 > ESPECIFICO
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD align=center BGCOLOR=#e3ffe6>
				<TABLE WIDTH=100% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=2 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% align=center>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							DESDE BONO # :
							<INPUT TYPE=TEXT NAME="d2" SIZE=8 VALUE=1 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
							</FONT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							<BR>
							HASTA BONO # :
							<?
							$hcaj=$rows;
							echo "<INPUT TYPE=TEXT NAME=\"d3\" SIZE=8 VALUE=".$hcaj." MAXLENGTH=6 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">";
							?>
							</FONT>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% align=center>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif">
							<FONT SIZE=3>BONOS :</FONT><FONT SIZE=3>
							<INPUT type = radio name="d4" value=1 CHECKED> TODOS
							<INPUT type = radio name="d4" value=2 > SOLO HOY
							</FONT></FONT></FONT>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% align=center >
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							* FECHA EMISION  -   Dia :
							<SELECT NAME="d5" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
								<OPTION VALUE=0 SELECTED>--
							<?
								for ($i=1; $i<=31; $i++)
								{
									$t=mes($i);
									$tmp="<OPTION VALUE=".$t." >".$t;
									print $tmp;
								}
							?>
							</SELECT> -   Mes :
							<SELECT NAME="d6" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
								<OPTION VALUE=0 SELECTED>--
							<?
								for ($i=1; $i<=12; $i++)
								{
									$t=mes($i);
									$tmp="<OPTION VALUE=".$t." >".$t;
									print $tmp;
								}
							?>
							</SELECT>
							- A&ntilde;o :
							<SELECT NAME="d7" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
								<OPTION VALUE=0 SELECTED>--
							<?
								$m = date("Y",time());
								for ($i=2003; $i<=$m; $i++)
								{
									$tmp="<OPTION VALUE=".$i." >".$i;
									print $tmp;
								}
							?>
							</SELECT>
							</FONT>
						</TD>
					</TR> 
				</TABLE>
			</TD>
			<TD align=center BGCOLOR=#e0f0ff>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
				BONO No. :
				<INPUT TYPE=TEXT NAME="d8" SIZE=8 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
				</FONT></FONT></FONT>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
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
?>

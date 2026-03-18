<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="AUTORIZACION DE REIMPRESION DE VOLANTE";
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
	$tmp1="<FORM ACTION=\"posxvva2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				DIA :
				<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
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
				</FONT></FONT></FONT>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				MES :
				<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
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
				A&#209;O :
				<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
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
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=100% COLSPAN=3 align=CENTER>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<BR>CLAVE <INPUT TYPE=PASSWORD NAME="d4" SIZE=15 MAXLENGTH=15 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				</FONT>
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

<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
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
	$t="LISTA DE EMPLEADOS DE ".$d1;
	vinculos($t);
	$query = "SELECT * FROM pvcm0003 WHERE f1 ='$d1' ORDER BY f7";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	?>
	</head>
	<body>
	<?
	if($rows==0)
	{
		impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
	}
	else
	{
		impdat("LISTA DE EMPLEADOS DE ".$d1,5,1);
		$tmp1="<FORM ACTION=\"posxalg3.php?sid=".$sid."&d1=$d1\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=5%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>No.</B></FONT></FONT></FONT
					</P>
				</TH>
				<TH WIDTH=9%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>CODIGO</B></FONT></FONT></FONT
					</P>
				</TH>
				<TH WIDTH=38%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>NOMBRE</B></FONT></FONT></FONT>
					</P>
				</TH>
				<TH WIDTH=9%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>RECIBIO</B></FONT></FONT></FONT>
					</P>
				</TH>
				<TH WIDTH=13%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.SALIDA</B></FONT></FONT></FONT>
					</P>
				</TH>
				<TH WIDTH=13%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.ENTRADA</B></FONT></FONT></FONT>
					</P>
				</TH>
				<TH WIDTH=13%>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B> </B></FONT></FONT></FONT>
					</P>
				</TH>
			</TR>
	<?
		$g=1;
		$tot=0;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f2'];
			$cod=$row['f7'];
			$query2 = "SELECT * FROM pvpr0001 WHERE f1='$cod'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
			$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
			$n=$row2['f2']." ".$row2['f3'];
			$query3 = "SELECT * FROM pvpr0002 WHERE f3 ='$cod' AND f2='$d1' ORDER BY f1";
			$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
			$rows3 = pg_num_rows($result3);
			$rojo=0;
			if($rows3<=1)
			{
				$rojo=1;
			}else{
				$row3 = pg_fetch_array($result3, 0, PGSQL_ASSOC);
				$h1=substr($row3['f6'],0,2)*60+substr($row3['f6'],3,2);
				$row3 = pg_fetch_array($result3, 1, PGSQL_ASSOC);
				$h2=substr($row3['f5'],0,2)*60+substr($row3['f5'],3,2);
				if($h2-$h1>50)
				{
					$rojo=1;
				}
			}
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
			if($rojo==1)
			{
				echo "<TR VALIGN=TOP BGCOLOR=#f9caca>";
				$g=1;
			}
			?>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $i+1?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $cod?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $n?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
				<?
					$tmp="<SELECT NAME=\"r".$cod."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\" >";
					echo $tmp;
				$r=$row['f5'];
				if($r=="t")
				{
					$tmp="<OPTION VALUE=1 SELECTED>SI";
					echo $tmp;
					$tmp="<OPTION VALUE=0>NO";
					echo $tmp;
				}
				else
				{
					$tmp="<OPTION VALUE=1>SI";
					echo $tmp;
					$tmp="<OPTION VALUE=0 SELECTED>NO";
					echo $tmp;
				}
				?>
						</OPTION>
					</SELECT>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?
					if($rows3<=1)
					{
						$tmp1="<input type=\"hidden\" name=\"hs".$cod."\" value=".$row['f3']." >\n";
						print $tmp1;
						echo $row['f3'];
					}
					else
					{
						$tmp="<SELECT NAME=\"hs".$cod."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\" >";
						echo $tmp;
						for ($j=0; $j<$rows3-1; $j++)
						{
							$row3 = pg_fetch_array($result3, $j, PGSQL_ASSOC);
							$tmp="<OPTION VALUE=\"".$row3['f6']."\">".$row3['f6'];
							echo $tmp;
						}
						?>
							</OPTION>
						</SELECT>
						<?
					}
					?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?
					if($rows3<=1)
					{
						$tmp1="<input type=\"hidden\" name=\"he".$cod."\" value=".$row['f4']." >\n";
						print $tmp1;
						echo $row['f4'];
					}
					else
					{
						$tmp="<SELECT NAME=\"he".$cod."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\" >";
						echo $tmp;
						for ($j=1; $j<$rows3; $j++)
						{
							$row3 = pg_fetch_array($result3, $j, PGSQL_ASSOC);
							$tmp="<OPTION VALUE=\"".$row3['f5']."\">".$row3['f5'];
							echo $tmp;
						}
						?>
							</OPTION>
						</SELECT>
						<?
					}
					?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $row['f2']?>
					</FONT></FONT></FONT></P>
				</TD>
			</TR>
			<?
		}
		?>
		</TABLE>
		<P ALIGN=CENTER><FONT COLOR="#d50000">
		<?
		$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
		print $tmp1;
		?>
		<input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
		<input type="submit" name="b1" value="CANCELAR"></FONT></P>
		</form>
		<?
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

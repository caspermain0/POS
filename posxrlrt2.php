<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$dias = array("Mon"=>"Lunes","Tue"=>"Martes","Wed"=>"Miercoles","Thu"=>"Jueves","Fri"=>"Viernes","Sat"=>"Sabado","Sun"=>"Domingo");
$mes = array("","ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}else{
	$d1=$_POST["d1"];//CODIGO
	$d2=$_POST["d2"];//MES
	$d3=$_POST["d3"];//ANO
	$t="RETARDOS DE EMPLEADOS";
	vinculos($t);
	$fh1=$d3."-".$d2."-01";
	$tmd = 31;
	while(!checkdate($d2,$tmd,$d3))
	{
		$tmd--;
	}
	$fh2=$d3."-".$d2."-".$tmd;
	
	$query = "SELECT * FROM pvret000 WHERE f2=$d1 AND f3=$d2 AND f4=$d3";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		$query = "SELECT * FROM pvpr0002 WHERE f3=$d1 AND f2 BETWEEN '$fh1' AND '$fh2'  ORDER BY f2,f5";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat("NO HAY RESULTADOS EN SU CONSULTA",4,0);
		}else{
			$query2 = "SELECT * FROM pvpr0001 WHERE f1=$d1";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
			$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
			$tm = $d2 + 0;
			impdat("GRABAR RETARDOS DE ".$mes[$tm]." DE ".$d3."<BR>".$d1." - ".$row2['f2']." ".$row2['f3'],4,0);
			echo "<FORM ACTION=\"posxrlrt3.php?sid=".$sid."\" method=\"POST\">";
			?>
			<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#91cfff>
					<TH WIDTH=10%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B> Retardo</B></FONT></FONT></FONT></P>
					</TH>
					<TH WIDTH=20%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>Dia</B></FONT></FONT></FONT></P>
					</TH>
					<TH WIDTH=20%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>Hora Ingres&oacute;</B></FONT></FONT></FONT></P>
					</TH>
					<TH WIDTH=20%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>Hora Entrada</B></FONT></FONT></FONT></P>
					</TH>
				</TR>
			<?
			$g=1;
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$id = $row['f1'];
				$time = strtotime($row['f2']);
				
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
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?
						$k="e".$id;
						$tm=($$k==1)?"CHECKED":"";
						echo "<input type=\"checkbox\" name=\"".$k."\" value=1 $tm>\n";?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=CENTER>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $dias[date("D",$time)]." ".substr($row['f2'],8,2)?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=CENTER>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $row['f5']?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=CENTER>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?
						$k="f".$id;
						echo "<input type=\"text\" name=\"".$k."\" value=\"".$$k."\" size=6 maxlength=4 >\n";?>
						</FONT></FONT></FONT></P>
					</TD>
				</TR>
				<?
			}
			?>
			</TABLE>
			<P ALIGN=CENTER><FONT COLOR="#d50000">
			DIAS DE SUSPENSION SUGERIDOS<br>
			<?
			$d4=($d4=="")?0:$d4;
			echo "<input type=\"text\" name=\"d4\" value=\"".$d4."\" size=4 maxlength=2 ><BR><BR>";
			$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
			print $tmp1;
			$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
			print $tmp1;
			$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
			print $tmp1;
			?>
			<input type="submit" name="b1" value="GRABAR">
			</form>
			<?
		}
	}else{
		$tm=$d2+0;
		impdat("ESE CODIGO YA TIENE RETARDOS GRABADOS EN ".$mes[$tm]." DE ".$d3,4,0);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
?>
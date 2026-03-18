<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="AGREGAR A LA LISTA DE ALMUERZOS A";
vinculos($t);
almacen();
if(!$connection)
{
?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	if(is_numeric($d1))
	{
		if(strlen($d1)<=4)
		{
			$query = "SELECT * FROM pvpr0001 WHERE f1='$d1'";
			$result = @pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxal01.php?sid=".$sid."\">";
				print $tm1;
				?>
				</HEAD>
				<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<BR>
				<?
			}
			else
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$fh=date("Y-m-d",time());
				$query2 = "SELECT * FROM pvcm0003 WHERE f1='$fh' AND f7='$d1'";
				$result2 = @pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				if($rows2==0)
				{
					?>
					</HEAD>
					<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
					<BR>
					<?
					impdat($t,5,0);
					$b1=$row['f2']." ".$row['f3'];
					$fecha=date("Y-m-d",time());
					impdat($b1,5,1);
					$tmp1="<FORM ACTION=\"posxal03.php?sid=".$sid."\" method=\"POST\">\n";
					print $tmp1;
					$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
					print $tmp1;
					if($row['f6']!=$alm)
					{
						?>
						<TABLE BORDER="0" WIDTH="700" align=center>
						<tr><td>
						<BLOCKQUOTE>
						<P align=center>
						<FONT COLOR="RED" FACE="LucidabRIGHT, serif" SIZE=4>
						<U>ATENCION !!! ESTE EMPLEADO NO PERTENECE A ESTE ALMACEN</U>
						</FONT></FONT></FONT></P>
						</BLOCKQUOTE>
						</td></TR>
						</TABLE>
						<?
					}
					?>
					<P ALIGN=CENTER><FONT COLOR="#d50000">
					<input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
					<input type="submit" name="b1" value="CANCELAR"></FONT></P>
					</form>
					<?
				}
				else
				{
					$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxal01.php?sid=".$sid."\">";
					print $tm1;
					?>
					</HEAD>
					<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
					<BR>
					<?
					impdat("ESE CODIGO YA ESTA INSCRITO EN ESTA LISTA",5,1);
				}
			}
		}
		else
		{
			$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxal01.php?sid=".$sid."\">";
			print $tm1;
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
		}
	}
	else
	{
		$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxal01.php?sid=".$sid."\">";
		print $tm1;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
	}
	pg_close($connection);
}
include('footer.html');
?>

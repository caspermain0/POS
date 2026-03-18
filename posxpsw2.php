<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="ACTUALIZACION DE DATOS";
vinculos($t);
$a=0;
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
			$query = "SELECT * FROM fijos WHERE f1='$d1'";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows!=0)
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$cc=$row['f4'];
				$nom=$row['f2'];
				$ape=$row['f3'];
				$g=0;
				$h=0;
				if($cc==$alm){
					$g=1;
				}elseif( user($c3)!="h"){
					$g=1;
					$h=1;
				}
				if($g==1)
				{
					$a=1;
					?>
					</HEAD>
					<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
					<BR>
					<?
					if($h==1)
					{
						?>
						<P align=center>
						<FONT COLOR="RED" FACE="LucidabRIGHT, serif" SIZE=5>
						<U>ATENCION !!! ESTE EMPLEADO NO PERTENECE A ESTE ALMACEN</U>
						</FONT></FONT></FONT></P>
						<?
					}
					$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
					$ldapconn = ldap_connect("localhost") or die("No hay conexion al servidor LDAP.");
					$ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass);
					$search=ldap_search($ldapconn, $ldapbase,"(postalCode=$d1)");
					$info = ldap_get_entries($ldapconn, $search);
					$count=$info["count"];
					$ldapdn = "";
					if($count>0)
					{
						$ldapdn=$info[0]["dn"];
						$uspass=$info[0]["userpassword"][0];
					}
					if(password_check( $uspass, "ONLY" ) or ($count==0))
					{
						impdat("CONTRASE&#209;A  INICIAL",5,0);
						impdat($nom." ".$ape,4,0);
						$tmp1="<FORM ACTION=\"posxpsw3.php?sid=$sid&e=0&ldapdn=$ldapdn\" method=\"POST\">";
						print $tmp1;
						?>
						<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						DIGITE UNA CONTRASE&#209;A QUE CONTENGA ENTRE 4 Y 12 DIGITOS
						</FONT></FONT></FONT></P>
						<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Contrase&#241;a  Nueva    :<input type="password" maxlenght = 12 size=13 name="d2" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
						</FONT></FONT></FONT></P>
						<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Confirmar Contrase&#241;a :<input type="password" maxlenght = 12 size=13 name="d3" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
						</FONT></FONT></FONT></P>
						<BR>
						<?
						$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
						print $tmp1;
						?>
						<P ALIGN=CENTER><FONT COLOR="#d50000">
						<input type="submit" name="b1" value="ACEPTAR">
						<input type="submit" name="b1" value="CANCELAR">
						</FONT></P>
						</form>
						<?
					}else{
						impdat("CAMBIO DE CONTRASE&#209;A",5,0);
						impdat($nom." ".$ape,4,0);
						$tmp1="<FORM ACTION=\"posxpsw3.php?sid=$sid&e=1&ldapdn=$ldapdn\" method=\"POST\">";
						print $tmp1;
						?>
						<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Contrase&#241;a  Anterior :<input type="password" maxlenght = 12 size=13 name="d4" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
						</FONT></FONT></FONT></P>
						<P ALIGN=CENTER><FONT COLOR="#d50000"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						DIGITE UNA CONTRASE&#209;A QUE CONTENGA ENTRE 4 Y 12 DIGITOS
						</FONT></FONT></FONT></P>
						<P ALIGN=CENTER><FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Contrase&#241;a  Nueva    :<input type="password" maxlenght = 12 size=13 name="d2" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br>
						</FONT></FONT></FONT></P>
						<P ALIGN=CENTER>
						<FONT COLOR="grey"><FONT FACE="Lucidabright, serif"><FONT SIZE=5>Confirmar Contrase&#241;a :<input type="password" maxlenght = 12 size=13 name="d3" STYLE="color: #000080; font-family: 'Lucidabright', serif; font-size: 14pt"><br></FONT></FONT></FONT>
						</P>
						<BR>
						<?
						$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
						print $tmp1;
						$tmp1="<input type=\"hidden\" name=\"uspass\" value=".$uspass." >\n";
						print $tmp1;
						?>
						<P ALIGN=CENTER><FONT COLOR="#d50000">
						<input type="submit" name="b1" value="ACEPTAR">
						<input type="submit" name="b1" value="CANCELAR">
						</FONT></P>
						</form>
						<?
					}
				}
			}
		}
	}
	if($a==0)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxpsw1.php?sid=".$sid."\">";
		echo $tmp;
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

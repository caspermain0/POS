<?php
include('func.php');
$sid=$_GET["sid"];
$d1=$_POST["d1"];
$d2=$_POST["d2"];
$d3=$_POST["d3"];
$d4=$_POST["d4"];
$b1=$_POST["b1"];
$t="CAMBIO DE CONTRASE&#209;A";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$a=0;
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A ENTRAR");
}
else
{
	if($b1=="ACEPTAR")
	{
		$query = "SELECT * FROM fijos WHERE f1='$d1'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		
		$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
		$tmp = "ping -c 1 -w 1 www.almacenesonly.com";
		$bat = shell_exec($tmp);
		$lineas = explode("\n",$bat);
		if(count($lineas)==7) // SI HAY LINEA
		{
			$ldapconn = ldap_connect("ldap.almacenesonly.com");
			$ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass2);
			$a = 0;
			$tm3="NO";
		}else{
			$ldapconn = @ldap_connect("localhost");
			$ldapbind = ldap_bind($ldapconn, $ldapudn, $ldapupas);
			$a = 1;
			$tm3="SI";
		}
		
		$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
		$search=ldap_search($ldapconn, $ldapbase,"(postalCode=$d1)");
		$info2 = ldap_get_entries($ldapconn, $search);
		$count=$info2["count"];
		$ldapdn = "";
		if($count>0)
		{
			$ldapdn=$info2[0]["dn"];
			$uspass=$info2[0]["userpassword"][0];
		}
		$b=1;
		$b=($d2!=$d3)?0:$b;
		$b=(($d2=="ONLY")or(strlen($d2)<4)or(strlen($d2)>12))?0:$b;
		//echo $b."** $uspass <br>";
		//$b=(($e==1)and(!password_check( $uspass, $d4 )))?0:$b;
		$b=(!password_check( $uspass, $d4 ))?0:$b;
		//echo $b."**<br>";
		if($b==1)//Se puede grabar
		{
			$info["userPassword"]= ssha_password($d2);
			
			if($ldapdn=="")//Usuario Nuevo
			{
				if($a==0)//Hay linea
				{
					// prepare datos
					$info["cn"]          = str_replace("Ñ","N",$row['f2']." ".$row['f3']);
					$info["sn"]          = str_replace("Ñ","N",$row['f3']);
					$info["objectClass"] = "inetOrgPerson";
					//$info["structuralObjectClass"] = "inetOrgPerson";
					$info["postalCode"]  = $d1;
					
					
					$b=0;
					$j=0;
					$nom = explode(" ",$row['f2']);
					$ape = explode(" ",$row['f3']);
					while($b==0)
					{
						switch($j)
						{
							case 0:
								$uid = strtolower($nom[0]).substr(strtolower($ape[0]),0,1);
								break;
							case 1:
								$uid = strtolower($nom[0]).substr(strtolower($ape[0]),0,2);
								break;
							case 2:
								$uid = strtolower($nom[0]).substr(strtolower($ape[0]),0,1).$d1;
								break;
						}
						
						$search=ldap_search($ldapconn, $ldapbase,"(uid=$uid)");
						$tmp = ldap_get_entries($ldapconn, $search);
						$count=$tmp["count"];
						$b=($count==0)?1:0;
						$j++;
					}
					$info["uid"] = $uid;
					// add data to directory
					$dn = "uid=$uid,ou=Empleados,dc=almacenesonly,dc=com";
					$r = ldap_add($ldapconn, $dn, $info);
					$tm2="NUEVO USUARIO CREADO CORRRECTAMENTE $tm3 ".$dn;
				}else{
					$tm2="EN ESTE MOMENTO NO HAY LINEA CON LA OFICINA Y POR LO TANTO NO SE PUEDEN CREAR USUARIOS NUEVOS";
				}
			}else{
				$r=ldap_modify($ldapconn, $ldapdn, $info);
				if($a==1)//NO esta en linea con la oficina
				{
					$tmp="dn: $ldapdn \n".
					     "changetype: modify\n".
					     "userPassword: ".$info["userPassword"]."\n\n";
					$h = fopen ('archivos/update.ldif',"a");
					fwrite($h,$tmp);
					fclose($h);
				}
				$tm2="LA CONTRASE&#209;A SE ESTABLECIO CORRECTAMENTE";
			}
		}else{
			$tm2="NO SE PUDO ESTABLECER UNA NUEVA CONTRASE&#209;A ";
		}
		files($connection,$ldaprdn,$ldappass);
	}
	$tm1="<META http-equiv=\"refresh\" content=\"5; URL=posxpsg1.php?sid=".$sid."&e1=1\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat($tm2,5,0);
	pg_close($connection);
}
?>
</BODY>
</HTML>

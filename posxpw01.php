<?php
include('func.php');
include('.users.php');
$d1=$_POST["d1"];
$d2=$_POST["d2"];
$b1=$_POST["b1"];
$t="CAMBIO DE CONTRASE&#209;A";
$connection = pg_connect ("host=$hdb dbname=$dbn user='aa01' password='3107777'");
if(!$connection)
{
	$tm1 = "<META http-equiv=\"refresh\" content=\"0; URL=index.php\">";
}else{
	if($b1=="ACEPTAR")
	{
		if(($d1==$d2)and($d1!="")and($d1!="ONLY")and(strlen($d1)>3)and(strlen($d1)<13))
		{
			
			$query = "SELECT * FROM pvpr0001 WHERE f1=$v1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion".$query."**".$v1);
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			@session_destroy();
			session_start();
			$sid=session_id();
			$c1=$v1;
			$c2=$row['f2'];
			$c3=$row['f5'];
			$c4=$row['f3'];
			$_SESSION["c1"]=$c1;
			$_SESSION["c2"]=$c2;
			$_SESSION["c3"]=$c3;
			$_SESSION["c4"]=$c4;
			$tm1="<META http-equiv=\"refresh\" content=\"5; URL=posxin01.php?sid=".$sid."\">";
			$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
			$tmp = "ping -c 1 -w 1 200.75.40.162";
			$bat = shell_exec($tmp);
			$lineas = explode("\n",$bat);
			if(count($lineas)==7) // SI HAY LINEA
			{
				$ldapconn = @ldap_connect("ldap.almacenesonly.com");
				$ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass);
				$a = 0;
			}else{
				$ldapconn = @ldap_connect("localhost");
				$ldapbind = ldap_bind($ldapconn, $ldapudn, $ldapupas);
				$a = 1;
				$tm3="SI";
			}
			$info["userPassword"]= ssha_password($d2);
			if($e1==0)//Crear Nuevo Usuario
			{
				if($a==0)
				{
					// prepare datos
					$info["cn"]          = str_replace("Ñ","N",$row['f2']." ".$row['f3']);
					$info["sn"]          = str_replace("Ñ","N",$row['f3']);
					$info["objectClass"] = "inetOrgPerson";
					//$info["structuralObjectClass"] = "inetOrgPerson";
					$info["postalCode"]  = $v1;
					
					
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
								$uid = strtolower($nom[0]).substr(strtolower($ape[0]),0,1).$v1;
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
					$r=ldap_add($ldapconn, $dn, $info);
					$tm2="NUEVO USUARIO CREADO CORRRECTAMENTE";
				}else{//NO esta en linea con la oficina
					session_destroy();
					$tm1 = "<META http-equiv=\"refresh\" content=\"2; URL=index.php\">";
					$tm2="EN ESTE MOMENTO NO HAY LINEA CON LA OFICINA Y POR LO TANTO NO SE PUEDEN CREAR USUARIOS NUEVOS";
					/*
					$tmp="dn: $dn\n".
					     "changetype: add\n".
					     "objectclass: inetOrgPerson\n".
					     "cn: ".$info["cn"]."\n".
					     "sn: ".$info["sn"]."\n".
					     "postalCode: ".$info["postalCode"]."\n".
					     "userPassword: ".$info["userPassword"]."\n\n";
					$h = fopen ('archivos/update.ldif',"a");
					fwrite($h,$tmp);
					fclose($h);
					*/
				}
			}else{//Cambiar Contrasena de Usuario
				$r=ldap_modify($ldapconn, $ldapdn, $info);
				$tm2="CAMBIO DE CONTRASEÑA EFECTUADO CORRECTAMENTE";
				if($a==1)//NO esta en linea con la oficina
				{
					$tmp="dn: $ldapdn \n".
					     "changetype: modify\n".
					     "userPassword: ".$info["userPassword"]."\n\n";
					$h = fopen ('archivos/update.ldif',"a");
					fwrite($h,$tmp);
					fclose($h);
				}
			}
			files($connection,$ldaprdn,$ldappass);
		}else{
			$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxpw00.php?sid=".$sid."\">";
			$tm2="NO ES UNA CONTRASE&#209;A VALIDA O LAS CONTRASE&#209;AS NO COINCIDEN";
		}
	}else{
		$tm1 = "<META http-equiv=\"refresh\" content=\"0; URL=index.php\">";
	}
	pg_close($connection);
}
vinculos($t);
print $tm1;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?impdat($tm2."         ".$tm3,5,1);?>
</BODY>
</HTML>

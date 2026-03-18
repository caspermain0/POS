<?php
include('func.php');
$v1=$_POST["v1"];
$v2=$_POST["v2"];
$tm1="<META http-equiv=\"refresh\" content=\"1; URL=index.php\">";
if(($v1!="")and($v2!=""))
{
	$connection = pg_connect ("host=$hdb dbname=$dbn user='aa01' password='3107777'");
	if($connection)
	{
		if((is_numeric($v1))and($v2!=""))
		{
			$query = "SELECT * FROM pvpr0001 WHERE f1=$v1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			if(acceso($row['f5'],1,$connection))
			{
				echo "si";
				$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
				$ldapconn = ldap_connect("192.168.1.2") or die("No hay conexion al servidor LDAP.");
				$search=ldap_search($ldapconn, $ldapbase,"(postalCode=$v1)");
				$info = ldap_get_entries($ldapconn, $search);
				$count=$info["count"];
				if($count>0)
				{
					//echo $count."***-*-*";
					$ldapdn=$info[0]["dn"];
					$ldapbind = ldap_bind($ldapconn, $ldapdn, $v2);
					if($ldapbind)
					{
						if($v2=="ONLY"){
							$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxpw00.php?v1=$v1&e1=1&ldapdn=$ldapdn\">";
						}else{
							$alm=almacen($connection);
							session_start();
							$sid=session_id();
							$c1=$v1;
							$c2=$row['f2'];
							$c3=$row['f5'];
							$c4=$row['f3'];
							$c5=$row['f4'];
							$_SESSION["c1"]=$c1;
							$_SESSION["c2"]=$c2;
							$_SESSION["c3"]=$c3;
							$_SESSION["c4"]=$c4;
							$_SESSION["c5"]=$c5;
							$_SESSION["alm"]=$alm;
							$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxin01.php?sid=".$sid."\">";
						}
					}
				}elseif($v2=="ONLY"){
					$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxpw00.php?v1=$v1&e1=0\">";
				}
				$dia=date("Y-m-d",time());
				$query = "SELECT * FROM pvct0002 WHERE f1='$dia'";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					$query = "INSERT INTO pvct0002 VALUES ('$dia',(SELECT max(f1) FROM pvct0000),'2000-01-01','0','0:0:0');";
					$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				}
			}
			
		}
	}
	pg_close($connection);
}
?>
<HTML>
<HEAD>
	<?
	print $tm1;
	?>
	<TITLE>SISTEMA POS ALMACENES ONLY<?echo $d?></TITLE>
</HEAD>
</HTML>

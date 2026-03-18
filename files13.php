#!/usr/local/bin/php
<?
include('./.users.php');
$pass="3107777";
$hdb ="localhost";
$dbn ="pos";

function cadena($cad, $con)
{
	$out="";
	$i=$con-strlen($cad);
	for($a=0;$a<$i;$a++)
	{
		$out.="0";
	}
	$out.=$cad;
	return $out;
}
	$ldapconn = ldap_connect("localhost");
	echo "ldaprdn ".$ldaprdn." ** ".$ldappass;
	$ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass);
	$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
	$justthese = array("sn", "cn", "postalCode","userPassword");
	$search=ldap_search($ldapconn, $ldapbase,"(postalCode=1183)",$justthese);	
	ldap_sort($ldapconn, $search, "postalCode");
	$info = ldap_get_entries($ldapconn, $search);
	$count=$info["count"];
	echo "registros ".$count."**".$info[0]["userPassword"][0]."<br>";
	$ii=0;
	for ($i=0; $ii<$info[$i]["count"]; $ii++){
		$data = $info[$i][$ii];
		echo $data.":&nbsp;&nbsp;".$info[$i][$data][0]."<br>";
	}
	
	
	
	for($i=0;$i<$count;$i++)
	{
		$cod = $info[$i]["postalcode"][0];
		echo "Codigo ".$cod."**<BR>";
		$pas = $info[$i]["userPassword"];
		echo $cod;
		while(($row['f1']<$cod)and($j<$rows))
		{
			$row = pg_fetch_array($result,$j , PGSQL_ASSOC);
			$j++;
		}
		if($row['f1']==$cod)
		{
			$tmp=$row['f1'].",".$row['f2'].",".$row['f3'].",".$row['f4'].",".$pas."\n";
			$h = fopen ('archivos/personal',"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}

?>

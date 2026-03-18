#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.7.1";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$arch=file("/home/on0700/pvmgct07.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ind1=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ind2=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$lleg=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$env=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$cresp=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$sec=substr($arch[$a],$pos+1);
	$ncaj=substr($arch[$a],0,$pos);
	$env=substr($env,4,4)."-".substr($env,0,2)."-".substr($env,2,2);
	if($ind1!="S")
	{
		if($lleg!="")
		{
			$lleg=substr($lleg,4,4)."-".substr($lleg,0,2)."-".substr($lleg,2,2);
			$query = "SELECT * FROM pvmg0004 WHERE f3='$lleg';";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$query = "INSERT INTO pvmg0004 VALUES (nextval('pvmg0004_f1_seq'),1183,'$lleg','$lleg');";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$query = "SELECT * FROM pvmg0004 WHERE f3='$lleg';";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			}
			$row = pg_fetch_array($result,0 , PGSQL_ASSOC);
			$idlleg=$row['f1'];
			$query = "UPDATE pvmg0001 SET f9=2,f11=$idlleg WHERE f1=$ncaj;";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		}
	}
}
pg_close($connection);
?>

#!/usr/local/bin/php
<?
include('/srv/www/htdocs/pos/func.php');
//------- Variables de Conexion
$host = "localhost";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
$uspc = "on1300";
//Conexion
$connection = @pg_connect ("host=$host dbname=$db user=$user password=$passw");
$query = "DROP TABLE pvmvtmp1;";
$result = @pg_query($connection, $query);
$query = "CREATE TABLE pvmvtmp1(
f1 varchar(12) PRIMARY KEY NOT NULL,
f2 smallint NOT NULL,
f3 smallint references pvct0001 NOT NULL,
f4 date NOT NULL,
f5 varchar(1) NOT NULL,
f6 time NOT NULL,
f7 time NOT NULL,
f8 smallint NOT NULL,
f9 smallint NOT NULL,
f10 numeric(13,2) NOT NULL,
f11 smallint NOT NULL,
f12 integer NOT NULL,
f13 integer DEFAULT 0,
f14 date
);";
$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
$extras=file("/home/$uspc/Dlo/bkpos2005-04-15");
$b=0;
$file = "/home/$uspc/Dlo/tempo";
$bat = "rm $file";
exec($bat);
for($a=0;$a<count($extras);$a++)
{
	if(trim($extras[$a])=="COPY pvmv0001 (f1, f2, f3, f4, f5, f6, f7, f8, f9, f10, f11, f12, f13, f14) FROM stdin;")
	{
		$b=1;
		$extras[$a]=str_replace("pvmv0001","pvmvtmp1",$extras[$a]);
	}
	if($b==1)
	{
		echo $a;
		$h = fopen ($file,"a");
		fwrite($h,$extras[$a]);
		fclose($h);
		if(trim($extras[$a])=="\.")
		{
			$b=0;
			$a=count($extras);
		}
	}
}
$bat = "psql -U postgres pos </home/$uspc/Dlo/tempo";
exec($bat);

// Generacion del archivo 
$query = "SELECT * FROM pvct0001 ORDER BY f1";
$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
$rows = pg_num_rows($result);
echo $query."**".$rows;
for($i=0;$i<$rows;$i++)
{
	echo $i;
	$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
	$caj=$row['f1'];
	$alm=$row['f2'];
	$caj=cadena($caj,2);
	$alm=cadena($alm,2);
	$file="/home/$uspc/Dlo/pv".$caj.$alm."05";
	$ftmp1="2005-01-01";
	$ftmp2="2005-12-31";
	$query2 = "SELECT * FROM pvmvtmp1 WHERE f3=$caj AND f4>='$ftmp1' AND f4<='$ftmp2' ORDER BY f4";
	echo $query2;
	$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
	$rows2 = pg_num_rows($result2);
	$k=0;
	for($j=1;$j<=372;$j++)
	{
		$tmp="0,0,0,N,,,0,0,0,0,0,\n";
		if($k<$rows2)
		{
			$row2 = pg_fetch_array($result2,$k,PGSQL_ASSOC);
			$d=substr($row2['f4'],8,2);
			$m=substr($row2['f4'],5,2);
			$a=substr($row2['f4'],2,2);
			$f=$m.$d.$a;
			$pos=(($m-1)*31)+$d;
			if($pos==$j)
			{
				$k++;
				$mar="C";
				if($row2['f7']=="00:00:00")
				{
					$mar="A";
				}
				$tmp=$alm.",".$caj.",".$f.",".$mar.",".$row2['f6'].",".$row2['f7'].",".$row2['f8'].",".$row2['f9'].",0,".number_format($row2['f10'],0,"","").",".$row2['f11'].",\n";
			}
		}
		$h = fopen ($file,"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$bat = "scp /home/$uspc/Dlo/pv* cm01@www.almacenesonly.com:/home/cm01/Dlo/restem1/";
exec($bat);
// Fin de generacion del archivo
$query = "DROP TABLE pvmvtmp1;";
//$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
pg_close($connection);
?>

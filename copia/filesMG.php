#!/usr/local/bin/php
<?
include('func.php');
$connection = @pg_connect ("host=$hdb dbname=$dbn user='aa01' password=$pass");
if(!$connection)
{
	echo "NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR\n";
}
else
{
	$query = "SELECT * FROM pvct0000";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$alm=$row['f1'];
	$alm=($alm<10)?"0".$alm:$alm;
	$file1="restem1/pvmgct".$alm;
	$file2="restem1/pvmgbd".$alm;
	
	$bat="rm restem1/pvmg*";
	exec($bat);
	
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvmg0001.f6,pvmg0001.f7,pvmg0001.f9,pvmg0004.f3 AS f10,pvmg0005.f3 AS f11,pvmg0004.f2 AS f12,pvmg0004.f4 AS f13 FROM pvmg0001,pvmg0004,pvmg0005 WHERE  pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f12=pvmg0005.f1 AND NOT pvmg0001.f1=0 ORDER BY pvmg0001.f1";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result, $i , PGSQL_ASSOC);
		$paq=$row['f1'];
		$r="N";
		if($row['f7']=="t")
		{
			$r="S";
		}
		$s="N";
		if($row['f9']=="1")
		{
			$r="S";
		}
		$flle=fecha($row['f10']);
		$fenv=fecha($row['f11']);
		$fglle=fecha($row['f13']);
		if($row['f10']=="2000-01-01")
		{
			$flle="";
		}
		if($row['f11']=="2000-01-01")
		{
			$fenv="";
		}
		if($row['f13']=="2000-01-01")
		{
			$fglle="";
		}
		$tmp1=$paq.",".$row['f3'].",".$row['f4'].",".$fenv.",".$flle.",".$r.",".$s.",\n";
		$h = fopen ($file1,"a");
		fwrite($h,$tmp1);
		fclose($h);
		$query2 = "SELECT * FROM pvmg0002 WHERE f8='$paq' ORDER BY f1";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<$rows2;$j++)
		{
			$row2 = pg_fetch_array($result2, $j , PGSQL_ASSOC);
			$fgrab=fecha($row['f5']);
			$ref=str_replace(","," ",$row2['f3']);
			$desc=str_replace(","," ",$row2['f4']);
			$talla=str_replace(","," ",$row2['f7']);
			$tmp2=$paq.",".$row['f3'].",".$row['f4'].",".$fenv.",".$fgrab.",".$row['f6'].",".$row2['f2'].",".$ref.",".$desc.",".$row2['f5'].",".number_format($row2['f6'],0,"","").",".$flle.",".$fglle.",".$row['f12'].",".$talla.",\n";
			$h = fopen ($file2,"a");
			fwrite($h,$tmp2);
			fclose($h);
		}
	}
}
function fecha($a)
{
	$h=substr($a,5,2).substr($a,8,2).substr($a,0,4);
	return $h;
}
?>

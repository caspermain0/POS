#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.2.1";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$arch=file("/home/pb01/pvcv010402.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$diapos=substr($arch[$a],$pos+1,2);
	$diapos=$diapos+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$difcam=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$difrec=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$difacu=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	for($i=1;$i<=5;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$valdol[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$valdol[6]=0;
	for($i=1;$i<=5;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$desdol[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	for($i=1;$i<=10;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$cambqpend[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$cambqpend[11]=0;
	for($i=1;$i<=20;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$nrecqpend[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	for($i=1;$i<=20;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$vrecqpend[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$vrecqpend[21]=0;
	for($i=1;$i<=10;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$cambpend[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$cambpend[11]=0;
	for($i=1;$i<=5;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$vrecpend[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$vrecpend[6]=0;
	for($i=1;$i<=30;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$redmult[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$redmult[31]=0;
	for($i=1;$i<=5;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$otros[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$otros[6]=0;
	for($i=1;$i<=20;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$vbonos[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$vbonos[21]=0;
	for($i=1;$i<=20;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$descbonos[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	for($i=1;$i<=25;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$nrecprov[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	for($i=1;$i<=25;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$vrecprov[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$vrecprov[26]=0;
	for($i=1;$i<=25;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$consigna[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$consigna[26]=0;
	for($i=1;$i<=30;$i++)
	{
		$pos = strrpos($arch[$a],',');
		$vcajas[$i]=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
	}
	$pos = strrpos($arch[$a],',');
	$diaf=substr($arch[$a],$pos+1);
	$diaf=$diaf+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$diai=substr($arch[$a],$pos+1);
	$ind=substr($arch[$a],0,$pos);
	if($ind=="S")
	{
		if($diaf==$diapos)
		{
			$fechai="2004-01-".$diai;
			$fechaf="2004-01-".$diaf;
			$query = "INSERT INTO pvcv0001 VALUES (nextval('pvcv0001_f1_seq'),2,'$fechai','$fechaf','$difacu','$difrec','$difcam',2);";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$query = "SELECT max(f1) AS f1 FROM pvcv0001;";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$row = pg_fetch_array($result,0 , PGSQL_ASSOC);
			$idcv=$row['f1'];

			$i=1;
			while($consigna[$i]!=0)
			{
				$valor=$consigna[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0006 VALUES (nextval('pvcv0006_f1_seq'),'$valor','$fecha','$idcv');";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($vrecprov[$i]!=0)
			{
				$valor=$vrecprov[$i];
				$nrec-$nrecprov[$i];
				$fecha="2004-01-".$diaf;
				$tmdia=$diaf+1;
				$fechap="2004-01-".$tmdia;
				$query = "INSERT INTO pvcv0002 VALUES (nextval('pvcv0002_f1_seq'),'$nrec','XXX','$valor','$fechap',0,'','','','y');";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$query = "INSERT INTO pvcv0004 VALUES (nextval('pvcv0004_f1_seq'),'$fecha','$valor','E',(SELECT max(f1) FROM pvcv0002),'$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));

				$i++;
			}
			$i=1;
			while($vbonos[$i]!=0)
			{
				$valor=$vbonos[$i];
				$desc-$descbonos[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0008 VALUES(nextval('pvcv0008_f1_seq'),'$desc','$valor','B','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($otros[$i]!=0)
			{
				$valor=$otros[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0008 VALUES(nextval('pvcv0008_f1_seq'),'XXX','$valor','O','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($redmult[$i]!=0)
			{
				$valor=$redmult[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0009 VALUES(nextval('pvcv0009_f1_seq'),'$valor','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($vrecpend[$i]!=0)
			{
				$valor=$vrecpend[$i];
				$tmdia=$diaf+1;
				$fechap="2004-01-".$tmdia;
				$query = "INSERT INTO pvcv0002 VALUES (nextval('pvcv0002_f1_seq'),'0','YYY','$valor','$fechap','$valor','','','','y');";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($cambpend[$i]!=0)
			{
				$valor=$cambpend[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0005 VALUES(nextval('pvcv0005_f1_seq'),'$valor','1','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($vrecqpend[$i]!=0)
			{
				$valor=$vrecqpend[$i];
				$nrec-$nrecqpend[$i];
				$fecha="2004-01-".$diaf;
				$query = "UPDATE pvcv0002 SET f2='$nrec',f3='XXX',f6=0 WHERE f2=0 AND f3='YYY' AND f4='$valor';";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$query = "INSERT INTO pvcv0004 VALUES (nextval('pvcv0004_f1_seq'),'$fecha','$valor','E',(SELECT f1 FROM pvcv0002 WHERE f2='$nrec' AND f4='$valor'),'$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($cambqpend[$i]!=0)
			{
				$valor=$cambqpend[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0005 VALUES(nextval('pvcv0005_f1_seq'),'$valor','0','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
			$i=1;
			while($valdol[$i]!=0)
			{
				$valor=$valdol[$i];
				$desc=$desdol[$i];
				$fecha="2004-01-".$diaf;
				$query = "INSERT INTO pvcv0008 VALUES(nextval('pvcv0008_f1_seq'),'$desc','$valor','D','$fecha','$idcv')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$i++;
			}
		}
	}
}
pg_close($connection);
?>

#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.7.1";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$arch=file("/home/on0700/pv010704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0701".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,1,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv020704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0702".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,2,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv030704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0703".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,3,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv040704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0704".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,4,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv050704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0705".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,5,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv060704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0706".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,6,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$arch=file("/home/on0700/pv070704.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$nrep=substr($arch[$a],$pos+1);
	$nrep=$nrep+0;
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$nape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ntra=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hcie=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$hape=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$marca=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$fec=substr($arch[$a],$pos+1);

	if($marca!="N")
	{
		$idven="0707".$fec;
		$fec2="20".substr($fec,4,2)."-".substr($fec,0,2)."-".substr($fec,2,2);
		$mc=2;
		if($marca=="A")
		{
			$mc=1;
			$hcie="0:0:0";
		}

		$tmp=$idven.",7,7,".$fec2.",".$mc.",".$hape.",".$hcie.",".$ntra.",".$nape.",".$valor.",".$nrep.",1183,0,'2000-01-01'\n";
		$h = fopen ('restem2/cajas',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
$query = "COPY pvmv0001 FROM '/srv/www/htdocs/pos/restem2/cajas' USING DELIMITERS ',';";
$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
pg_close($connection);
?>

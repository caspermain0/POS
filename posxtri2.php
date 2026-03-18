<?php
include('func.php');
$sid=$_GET["sid"];
$t="PROCESAR INFORMACION";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass options='--client_encoding=UTF8' ");
vinculos($t);
$e1=$_GET["e1"];//FECHA
if($e1==1)
{
	echo "<META http-equiv=\"refresh\" content=\"5; URL=posxin01.php?sid=".$sid."&e1=0\">";
}
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$uspc= userpc($alm);
	
	$alm=cadena($alm,2);

	$tmp = "ping -c 1 -w 1 cm01.almacenesonly.com";
	$bat = shell_exec($tmp);
	$lineas = explode("\n",$bat);
	if(count($lineas)==7)
	{
		$bat="rm /srv/www/htdocs/pos/Onlyenv/extras";
		exec($bat);
		$bat="rm /srv/www/htdocs/pos/Onlyenv/pvctmg";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/extras Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/impulsad Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/noac Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/prov Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/pvc* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/pvn* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/pvof*.$alm Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/sec* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/semana$alm Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@cm01.almacenesonly.com:/home/cm01/Onlyenv/sena Onlyenv/";
		exec($bat);
	}else{		
		$bat="rm /srv/www/htdocs/pos/Onlyenv/extras";
		exec($bat);
		$bat="rm /srv/www/htdocs/pos/Onlyenv/pvctmg";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/extras Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/impulsad Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/noac Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/prov Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/pvc* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/pvn* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/pvof*.$alm Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/sec* Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/semana$alm Onlyenv/";
		exec($bat);
		$bat = "sudo -u ".$uspc." scp cm01@fwl.almacenesonly.com:/home/cm01/Onlyenv/sena Onlyenv/";
		exec($bat);		
	}
	$bat="rm /srv/www/htdocs/pos/Onlyenv/seccion2";
	exec($bat);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/prov2";
	exec($bat);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/noac2";
	exec($bat);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/extras2";
	exec($bat);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/impu2";
	exec($bat);
        $query = "SET client_encoding ='LATIN1';";
        $result = pg_query($connection, $query);

	$query = "BEGIN;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvnc0002;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvnc0001;";
	$result = pg_query($connection, $query);
	$query = "COPY pvnc0001 FROM '/srv/www/htdocs/pos/Onlyenv/pvnc0001' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$a = ($result)?0:1;
	$query = "COPY pvnc0002 FROM '/srv/www/htdocs/pos/Onlyenv/pvnc0002' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$a = ($result)?$a:1;
	$tm = ($result)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	$tm = ($result)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	
	/*
	$query = "BEGIN;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvsc0001;";
	$result = pg_query($connection, $query);
	$arch=file("Onlyenv/seccion");
	for($a=0;$a<count($arch);$a++)
	{
		$pos = strrpos($arch[$a],',');
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$nombre=substr($arch[$a],$pos+1);
		$numero=substr($arch[$a],0,$pos);
		if($nombre!="")
		{
			$tmp=$numero.",".$nombre."\n";
			$h = fopen ('Onlyenv/seccion2',"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}
	$query = "COPY pvsc0001 FROM '/srv/www/htdocs/pos/Onlyenv/seccion2' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/seccion2";
	exec($bat);
	$tm = ($result)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	*/
	
	$query = "BEGIN;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvprov01;";
	$result = pg_query($connection, $query);
	$arch=file("Onlyenv/prov");
	for($a=0;$a<count($arch);$a++)
	{
		$pos = strrpos($arch[$a],',');
		$nombre=substr($arch[$a],$pos+1,40);
		$numero=substr($arch[$a],0,$pos);
		$nombre=rtrim($nombre);
		if($nombre!="@")
		{
			$tmp=$numero.",".$nombre."\n";
			$h = fopen ('Onlyenv/prov2',"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}
	$query = "COPY pvprov01 FROM '/srv/www/htdocs/pos/Onlyenv/prov2' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$bat="rm /srv/www/htdocs/pos/Onlyenv/prov2";
	exec($bat);
	$tm = ($result)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	
	$query = "BEGIN;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvpr0001;";
	$result = pg_query($connection, $query);
	$arch=file("Onlyenv/noac");
	for($a=0;$a<count($arch);$a++)
	{
		$pos = strrpos($arch[$a],',');
		$ficco=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$ficar=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$ficed=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$fiape=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$finom=substr($arch[$a],$pos+1);
		$ficod=substr($arch[$a],0,$pos);
		$ficco=$ficco+0;
		$tmp=$ficod.",".$finom.",".$fiape.",".$ficed.",".$ficar.",".$ficco."\n";
		$h = fopen ('Onlyenv/noac2',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
	$query = "COPY pvpr0001 FROM '/srv/www/htdocs/pos/Onlyenv/noac2' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$ab = ($result)?0:1;
/*
	$arch=file("Onlyenv/extras");
	for($a=0;$a<count($arch);$a++)
	{
		$pos = strrpos($arch[$a],',');
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$ccosto=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$ecargo=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$cedula=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$apellidos=substr($arch[$a],$pos+1);
		$tmp=substr($arch[$a],0,$pos);
		$arch[$a]=$tmp;
		$pos = strrpos($arch[$a],',');
		$nombres=substr($arch[$a],$pos+1);
		$codigo=substr($arch[$a],0,$pos);
		if(($nombres!="")and($apellidos!=""))
		{
			switch($ecargo)
			{
				case 'ASE':
					$cargo=3;
					break;
				case 'VEN':
					$cargo=34;
					break;
				case 'EMP':
					$cargo=12;
					break;
				case 'CAJ':
					$cargo=5;
					break;
				case 'VIG':
					$cargo=29;
					break;
			}
			$cedula=str_replace("-","",$cedula);
			$tmp=$codigo.",".$nombres.",".$apellidos.",".$cedula.",".$cargo.",".$ccosto."\n";
			$h = fopen ('Onlyenv/extras2',"a");
			fwrite($h,$tmp);
			fclose($h);
		}else{
			if($cedula!="")
			{
				$nombres="X";
				$apellidos="X";
				switch($ecargo)
				{
					case 'ASE':
						$cargo=3;
						break;
					case 'VEN':
						$cargo=34;
						break;
					case 'EMP':
						$cargo=12;
						break;
					case 'CAJ':
						$cargo=5;
						break;
					case 'VIG':
						$cargo=29;
						break;
				}
				$cedula=str_replace("-","",$cedula);
				$tmp=$codigo.",".$nombres.",".$apellidos.",".$cedula.",".$cargo.",".$ccosto."\n";
				$h = fopen ('Onlyenv/extras2',"a");
				fwrite($h,$tmp);
				fclose($h);
			}
		}
	}
*/
	if(file_exists("Onlyenv/extras"))
	{
		$query = "COPY pvpr0001 FROM '/srv/www/htdocs/pos/Onlyenv/extras' USING DELIMITERS ',';";
		$result = pg_query($connection, $query);
		$ab = ($result)?$ab:1;
		$bat="rm /srv/www/htdocs/pos/Onlyenv/extras2";
		//exec($bat);
	}
	if(file_exists("Onlyenv/sena"))
	{
		$query = "COPY pvpr0001 FROM '/srv/www/htdocs/pos/Onlyenv/sena' USING DELIMITERS ',';";
		$result = pg_query($connection, $query);
		$ab = ($result)?$ab:1;
	}
	$tm = ($ab==0)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	
	$query = "BEGIN;";
	$result = pg_query($connection, $query);
	$query = "DELETE FROM pvpr0004;";
	$result = pg_query($connection, $query);
	$query = "COPY pvpr0004 FROM '/srv/www/htdocs/pos/Onlyenv/impulsad' USING DELIMITERS ',';";
	$result = pg_query($connection, $query);
	$query = ($result)?"COMMIT":"ROLLBACK";
	$result = pg_query($connection, $query);
	
	if(file_exists("Onlyenv/semana".$alm))
	{
	  $arch=file("Onlyenv/semana".$alm);
	  for($a=0;$a<count($arch);$a++)
	  {
		  $pos = strrpos($arch[$a],',');
		  $fecha=substr($arch[$a],$pos+1,6);
		  $fecha=rtrim($fecha);
		  $tmp=substr($arch[$a],0,$pos);
		  $arch[$a]=$tmp;
		  $pos = strrpos($arch[$a],',');
		  $valor=substr($arch[$a],$pos+1);
		  $tmp=substr($arch[$a],0,$pos);
		  $arch[$a]=$tmp;
		  $pos = strrpos($arch[$a],',');
		  $benef=substr($arch[$a],$pos+1);
		  $benef=str_replace("'","",$benef);
		  $nvale=substr($arch[$a],0,$pos);
		  $d=date("d",time());
		  $m=date("m",time());
		  $ano=date("Y",time());
		  $dmax=$d+7;
		  $dmin=$d-7;
		  $fe=explode(" ",$fecha);
		  if($fe[1]>=$d)
		  {
			  if($fe[1]>$dmax)
			  {
				  $m--;
				  if($m==0)
				  {
					  $m=12;
					  $ano--;
				  }
			  }
		  }else{
			  if($fe[1]<$dmin)
			  {
				  $m++;
				  if($m==13)
				  {
					  $m=1;
					  $ano++;
				  }
			  }
		  }
		  $fec=$ano."-".$m."-".$fe[1];
		  $query = "SELECT date '$fec' - integer '7' AS f1 ;";
		  $result = pg_query($connection, $query);
		  $row = pg_fetch_array($result,0 , PGSQL_ASSOC);
		  $feci=$row['f1'];
		  $query = "SELECT date '$fec' + integer '7' AS f1 ;";
		  $result = pg_query($connection, $query);
		  $row = pg_fetch_array($result,0 , PGSQL_ASSOC);
		  $fecf=$row['f1'];

		  $query = "SELECT * FROM pvcv0002 WHERE f2=$nvale AND f3='$benef' AND f4=$valor AND f5>='$feci' AND f5<='$fecf';";
		  $result = pg_query($connection, $query);
		  $rows = pg_num_rows($result);
		  if($rows==0)
		  {
			  $query = "INSERT INTO pvcv0002 VALUES (nextval('pvcv0002_f1_seq'),$nvale,'$benef',$valor,'$fec',$valor,'E',0,'','','','y');";
			  $result = pg_query($connection, $query);
			  $a = ($result)?$a:1;
		  }
	  }
	}
	$arch=file("Onlyenv/pvctmg");
	$marca=substr($arch[0],0,1);
	$query = "UPDATE pvct0000 SET f6='$marca';";
	$result = pg_query($connection, $query);
	$tm = ($result)?"COMMIT":"ROLLBACK";
	$query = $tm;
	$result = pg_query($connection, $query);
	
	
	$query = "SELECT date_trunc('month',f3) AS f1 from pvcv0001 WHERE not f3='2000-01-01' group by 1;";
	$result = pg_query($connection, $query);
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$tmy = substr($row['f1'],2,2);
		$tmm = substr($row['f1'],5,2);
		$tmfile = "Onlyenv/pvof".$tmm.$tmy.".".$alm;
		$total = 0;
		if(file_exists($tmfile))
		{
			$arch=file($tmfile);
			for($a=0;$a<count($arch);$a++)
			{
				$pos = explode(",",$arch[$a]);
				$tm1 = substr($row['f1'],0,8).trim($pos[0]);
				$tm2 = substr($row['f1'],0,8).trim($pos[1]);
				$val = trim($pos[2]);
				$total += $val;
				$query2 = "UPDATE pvcv0001 SET f9=$val,f10=$total WHERE f3='$tm1' AND f4='$tm2';";
				$result2 = pg_query($connection, $query2);
			}
		}
		
	}
	
	$bat="rm /srv/www/htdocs/pos/archivos/seccion";
        exec($bat);

	$query = "SELECT * FROM pvsc0001 ORDER BY f1";
	$result = pg_query($connection, $query);
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
		$tmp=$row['f1'].",".$row['f2']."\n";
		$h = fopen ('archivos/seccion',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
	files($connection,$ldaprdn,$ldappass);
	pg_close($connection);
}
impdat("INFORMACION PROCESADA CORRECTAMENTE",5,0);
include('footer.html');
?>

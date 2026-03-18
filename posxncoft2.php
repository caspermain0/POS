<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="CERRAR CAJA MENOR";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$b1=$_POST['b1'];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxncof1.php?sid=".$sid."\">";
	//print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	if($b1=="ACEPTAR")
	{
		$alm = ($alm<10)?"0".$alm:$alm;
		$bat="rm /srv/www/htdocs/pos/Onlynec/pvnc*";
		exec($bat);
		
		$tm = date("Ymd",time());
		$file="posnc1/pvnc".$tm.".".$alm;
		
		$bat="rm /srv/www/htdocs/pos/".$file;
		exec($bat);
		
		$tmfile = "pvnc".$tm.".".$alm;
		$query = "SELECT * FROM pvncof01 WHERE NOT f3";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		$fecha=date("Y-m-d",time());
		if($rows!=0)
		{
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$cc=$row['f1'];
			$query2 = "SELECT * FROM pvncof02 WHERE f2='$cc' ORDER BY f5,f3";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
			$rows2 = pg_num_rows($result2);
			if($rows2!=0)
			{
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i , PGSQL_ASSOC);
					$tmp1=$row2['f1'].",".$row2['f2'].",".$row2['f3'].",".$row2['f4'].",".$row2['f5'].",".$row2['f6'].",".$alm.",".$fecha.",n,0,0\n";
					$h = fopen ($file,"a");
					fwrite($h,$tmp1);
					fclose($h);
				}
			}
		}
		$bat="cp /srv/www/htdocs/pos/".$file." /srv/www/htdocs/pos/Onlynec/";
		exec($bat);
		
		$fec=date("Y-m-d",time());
		$query = "UPDATE pvncof01 SET f3='y',f4='$fec' WHERE NOT f3;";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		impdat("LA SOLICITUD DE NECESIDADES SE CERRO CORRECTAMENTE.",5,1);
		
		$tmp = "ping -c 1 -w 1 cm01.almacenesonly.com";
		$bat = shell_exec($tmp);
		$lineas = explode("\n",$bat);
		if(count($lineas)==7)
		{
			$alm=$alm+0;
			$uspc= userpc($alm);
			$bat = "sudo -u ".$uspc." scp Onlynec/$tmfile cm01@cm01.almacenesonly.com:/home/cm01/Onlyrec/";
			exec($bat);
			$bat = "sudo -u ".$uspc." ssh cm01@cm01.almacenesonly.com scp /home/cm01/Onlyrec/$tmfile ss01@ss01.almacenesonly.com:/home/ss01/Onlynec/";
			exec($bat);
			$bat = "sudo -u ".$uspc." ssh cm01@cm01.almacenesonly.com ssh ss01@ss01.almacenesonly.com /home/ss01/Dlo/pvaxact2.php $tmfile";
			exec($bat);
			$bat = "sudo -u ".$uspc." ssh cm01@cm01.almacenesonly.com ssh ss01@ss01.almacenesonly.com cat /home/ss01/Dlo/rpvaxact2";
			$tm = shell_exec($bat);
			if(substr($tm,0,2) == "SI")
			{
				impdat("FUE ENVIADA A LA OFICINA Y SERA PROCESADA EN ".substr($tm,2),5,1);
			}else{
				impdat("PERO NO PUDO SER PROCESADA EN LA OFICINA",5,1);
			}	
		}else{
			impdat("PERO NO HAY CONEXION A LA OFICINA",5,1);
		}
	}
	pg_close($connection);
}
include('footer.html');
?>

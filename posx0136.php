<?
	include ('../pos/posx000a.php');
	include ('../pos/funcion02.php');
	include ('genct0000.php');
	include ('genct002.php');
	include ('genct005.php');

	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=136";
	$tit1=" SOLICITUD DE FACTURA ELECTRONICA PARA REEMPLAZO FACTURA POS ";
	$fea=date('Y-m-d');
	$sg=1;$ttf=0;$tuf=0;$ind=0;$fac="";$nitf="860036892";
	
	// tablas
    $ar0  ="prv00001";
	$ar2  ="cbcamfac";
	$ar2a ="t136".$c1;
	$ar3  ="cbdevfac";
    $ar8  ="pvvn0003";
    $ar9  ="pvvn0002";
    $ar46 ="prv00012";
    $ar100="prodsecc";
    $ar101="seccioniva";
    $ar102="pviv0001";
	
	// variables
	$d1 = recogeDato('d1'); // tipo de identificacion
	$d2 = recogeDato('d2'); // numero de identificacion
	$d2a= recogeDato('d2a'); // digito de verificacion si es nit
	$d3 = strtoupper(recogeDato('d3')); // razon social
	$d4 = strtoupper(recogeDato('d4')); // primer nombre
	$d5 = strtoupper(recogeDato('d5')); // segundo nombre
	$d6 = strtoupper(recogeDato('d6')); // primer apellido
	$d7 = strtoupper(recogeDato('d7')); // segundo apellido
	$d8 = recogeDato('d8'); // pais
	$d9 = recogeDato('d9'); // departamento
	$d10= recogeDato('d10'); // ciudad
	$d11= strtoupper(recogeDato('d11')); // direccion
	$d12= strtoupper(recogeDato('d12')); // telefono
	$d13= strtolower(recogeDato('d13')); // correo
	$d14= $nalm; // venta en almacen
	$d15= recogeDato('d15'); // numero de caja
	$d16= recogeDato('d16'); // numero de factura sin prefijo
	$d17= recogeDato('d17'); // calcula retencion 1-si 2-no
	$d18= recogeDato('d18');
	$d19= recogeDato('d19'); // factura con fecha actual 1-si 2-no
	$d20= recogeDato('d20'); // cio
	$d21= recogeDato('d21'); // total factura
	$dx = recogeDato('dx');
	
	if($d1==0){$d1=13;}
	
	//$d2a=$d2a+0;
    $vag1="&d1=$d1&d2=$d2&d2a=$d2a&d3=".urlencode($d3)."&d4=$d4&d5=$d5&d6=$d6&d7=$d7&d8=$d8&d9=$d9&d10=$d10&d11=".urlencode($d11)."&d12=".urlencode($d12)."&d13=$d13&d14=$d14&d15=$d15&d16=$d16&d17=$d17&d18=$d18&d19=$d19&d20=$d20&d21=$d21";
    if($d8==0){$d8=169;$d9=23;$d10=256;}
	
	$algunerror = FALSE;
	$error_d2 = "";
	$error_d3 = "";
	$error_d4 = "";
	$error_d5 = "";
	$error_d6 = "";
	$error_d7 = "";
	$error_d8 = "";
	$error_d9 = "";
	$error_d10= "";
	$error_d11= "";
	$error_d12= "";
	$error_d13= "";
	$error_d15= "";
	$error_d16= "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	// tablas
    $que ="create table $ar2 (f1 serial primary key,f2 int2,f3 varchar(15),f4 varchar(1),f5 text,f6 text,f7 text,f8 text,f9 text,f10 int2,f11 int2,f12 int2,f13 text,f14 text,f15 text,f16 int2,f17 int2,f18 numeric(10,0),f19 int2,f20 date,f21 varchar(15),f22 date,f23 varchar(15),f24 numeric(10,0),f25 int2,f26 int2,f27 numeric(12,2))";
    $res = @pg_query($connection0, $que);
    
    $que ="create table $ar3 (f1 serial primary key,f2 int2,f3 varchar(15),f4 varchar(1),f5 text,f6 text,f7 text,f8 text,f9 text,f10 int2,f11 int2,f12 int2,f13 text,f14 text,f15 text,f16 int2,f17 int2,f18 numeric(10,0),f19 int2,f20 date,f21 varchar(15),f22 date,f23 varchar(15),f24 numeric(10,0),f25 int2,f26 int2,f27 numeric(12,2),f28 int4,f29 varchar(25))";
    $res = @pg_query($connection0, $que);
	
	function factura($ar2a)
        {
        global $connection;
        
        $que = "drop table ".$ar2a;
        $res = @pg_query($connection, $que);
        
		$que ="create table $ar2a (f1 serial primary key,f2 float4,f3 varchar(110),f4 numeric(12,2),f5 varchar(4),f6 numeric(10,0),f7 numeric(6,2))";
		$res = @pg_query($connection, $que);
        }
	
	function incluirfactura($ar2,$ar9,$ar46,$nalm,$fea,$d8,$d9,$d10,$nitf)
        {
        global $connection,$connection0;
        
        $vac="";$cero=0;
        
        $que = "select * from $ar9 where f20='1' and f8>0 order by f1,f3";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            for ($i=0;$i<$rows;$i++)
                {
                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                $fac= $row['f1'];
                $csd= $row['f3'];
                $vlr= $row['f8']+0;
                $tpi= $row['f21'];
                $ide= trim($row['f22']);
        
                $caj=substr($fac,1,2)+0;$nfa=substr($fac,3,12)+0;$ind=0;

                $cio=0;$nop="";$pra="";$sga="";$prn="";$sgn="";$dgv="";$drc="";$cel="";$em1="";$x2="";$indl=0;
                if($ide!='22')
                    {
                    list($cio,$nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$pra,$sga,$prn,$sgn,$aut,$reg,$tpc,$cel,$tpd)=cionit($ide);
                    if($cio==0){list($x2,$nit,$nop,$pra,$sga,$prn,$sgn,$pai,$dep,$ciu,$drc,$cel,$em1,$dgv)=clientet($ide);}
                    }
                else
                    {
                    $ide="222222222222";$nop="CONSUMIDOR FINAL";$tpi="31";$dgv="0";$drc="CL 59 8 47";$cel="6012127777";$em1="contabilidad@almacenesonly.com";
                    }
                
                if($pai==0){$pai=$d8;$dep=$d9;$ciu=$d10;}
                if($x2>0){$tpi=$x2;}
                
                $drc=direccion($drc);
                if(strlen($nop)>0){$nop=depura_campo($nop);$indl=1;}
                if(strlen($pra)>0){$nop=depura_campo($pra);}
                if(strlen($sga)>0){$nop=depura_campo($sga);}
                if(strlen($prn)>0){$nop=depura_campo($prn);$indl=1;}
                if(strlen($sgn)>0){$nop=depura_campo($sgn);}
                
                
                $que1= "insert into $ar2 values (default,$tpi,'$ide','$dgv','$nop','$prn','$sgn','$pra','$sga',$pai,$dep,$ciu,'$drc','$cel','$em1',$nalm,$caj,$nfa,2,'$fea','$nitf',null,'$vac',$cero,$indl,$cio,$vlr)";
                $res1= pg_query($connection0, $que1) or die ('No se pudo '.$que1);
                if(!$res1){$ind=1;}

                if($ind==0)
                    {
                    $que1= "update $ar9 set f20='2' where f1='$fac' and f3=$csd";
                    $res1= pg_query($connection, $que1);
                    }
                }
            }
        }
        
	function incluirdevolucion($ar2,$ar3,$ar9,$ar46,$nalm,$fea,$d8,$d9,$d10,$nitf)
        {
        global $connection,$connection0;
        
        $que = "select * from $ar9 where f20='1' and f8<0 order by f1,f3";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            for ($i=0;$i<$rows;$i++)
                {
                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                $fac= $row['f1'];
                $csd= $row['f3'];
                $vlr= abs($row['f8']+0);
                $tpi= $row['f21'];
                $ide= trim($row['f22']);
        
                $indd=substr($fac,0,1);
                if($indd=="A"){$loi=2;}
                if($indd=="N"){$loi=3;}
        
                $caj=substr($fac,$loi,2)+0;$nfa=substr($fac,$loi+3,12)+0;$ind=0;$cero=0;$vac="";
                
                $que1 = "select * from $ar2 where f16=$nalm and f17=$caj and f18=$nfa";
                $res1 = pg_query($connection0, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $x1=$row1['f1'];$x2=$row1['f2'];$x3=$row1['f3'];$x4=$row1['f4'];$x5=$row1['f5'];$x6=$row1['f6'];$x7=$row1['f7'];$x8=$row1['f8'];$x9=$row1['f9'];$x10=$row1['f10'];
                    $x11=$row1['f11'];$x12=$row1['f12'];$x13=$row1['f13'];$x14=$row1['f14'];$x15=$row1['f15'];$x16=$row1['f16'];$x17=$row1['f17'];$x18=$row1['f18'];$x19=$row1['f19'];$x20=$row1['f20'];
                    $x21=$row1['f21'];$x22=$row1['f22'];$x23=$row1['f23'];$x24=$row1['f24'];$x25=$row1['f25'];$x26=$row1['f26'];$x27=$row1['f27'];
                    
                    $que2= "insert into $ar3 values (default,$x2,'$x3','$x4','$x5','$x6','$x7','$x8','$x9',$x10,$x11,$x12,'$x13','$x14','$x15',$x16,$x17,$x18,$x19,'$fea','$nitf',null,'$vac',$x24,1,$x26,$vlr,$cero,'$fac')";
                    $res2= pg_query($connection0, $que2) or die ('No se pudo '.$que2);
                    if(!$res2){$ind=1;}
                    
                    if($ind==0)
                        {
                        $que2= "update $ar9 set f20='2' where f1='$fac' and f3=$csd";
                        $res2= pg_query($connection, $que2);
                        }
                    }
                }
            }
        }
        
    // incluyendo facturas nuevas y devoluciones
    incluirfactura($ar2,$ar9,$ar46,$nalm,$fea,$d8,$d9,$d10,$nitf);
    incluirdevolucion($ar2,$ar3,$ar9,$ar46,$nalm,$fea,$d8,$d9,$d10,$nitf);
	
	if($bot=="REGRESAR")
		{
		if($op==2)
            {
            factura($ar2a);
            $op=1;
            }
        if($op==8)
            {
            $d1=13;$d2 = "";$d2a= "";$d3 = "";$d4 = "";$d5 = "";$d6 = "";$d7 = "";$d8=169;$d9=23;$d10=256;$d11= "";$d12= "";$d13= "";$d14= "";$d15= "";$d16= "";$d17= "";$d20= "";$d21= "";            
            $op=1;
            }
		$bot="";
		}

	if($bot=="CONFIRMAR")
		{
		list($idg,$nog)=usuario($c1);
		
		$d20=$d20+0;
		if($d1<>31){$d3=trim($d6." ".$d7." ".$d4." ".$d5);}
		
        $ind=0;
        $que= "BEGIN";
        $res= pg_query($connection, $que);
        
            $que1= "insert into $ar2 values (default,$d1,'$d2','$d2a','$d3','$d4','$d5','$d6','$d7',$d8,$d9,$d10,'$d11','$d12','$d13',$nalm,$d15,$d16,$d17,'$fea','$idg',null,'$vac',$cero,$cero,$d20,$d21)";
            $res1= pg_query($connection0, $que1);
            if(!$res1){$ind=1;}
            
            if($d20==0)
                {
                $que1 = "select * from $ar46 where f3='$d2'";
                $res1 = pg_query($connection0, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1==0)
                    {
                    $que2= "insert into $ar46 values (default,$d1,'$d2','$d3','$d6','$d7','$d4','$d5',$d8,$d9,$d10,'$d11','$d12','$d13','$d2a')";
                    $res2= @pg_query($connection0, $que2);
                    if(!$res2){$ind=1;}
                    }
                }
            
            $fac=$lalm.ceros($d15,2).ceros($d16,12);
            $que1= "update $ar9 set f20='2',f21='$d1',f22='$d2' where f1='$fac'";
            $res1= pg_query($connection, $que1);
            if(!$res1){$ind=1;}
        
        $que= ($ind==0)?"COMMIT":"ROLLBACK";
        $res= pg_query($connection, $que);
        $bot="SALIR";
		}
		
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($op==1 and strlen($d2)==0)
		{
		factura($ar2a);
		
        $que = "select * from $ar100";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows==0)
            {
            $que = "drop table ".$ar100;
            $res = @pg_query($connection, $que);
            
            $que = "drop table ".$ar101;
            $res = @pg_query($connection, $que);
            
            $que= "create table $ar100 (f1 int2,f2 int2,f3 varchar(60))";  // prodsecc 
            $res = pg_query($connection, $que);
            
            $que= "create table $ar101 (f1 int2,f2 varchar(100),f3 int2)"; // seccioniva
            $res = pg_query($connection, $que);
            
            $arp="archivos/".$ar100;
            if(file_exists($arp))
                {
                $fp = fopen($arp, "r");
                while(($datos = fgetcsv($fp, 0, ';')) !== FALSE)
                    {
                    $x0=$datos[0];
                    $x1=$datos[1];
                    $x2=$datos[2];
                    
                    $que2= "insert into $ar100 values ($x0,$x1,'$x2')";
                    $res2= pg_query($connection, $que2) or die ('No ha sido posible importar la informacion '.$que2);
                    if(!$res2){$ind=1;}
                    }
                    
                fclose($fp);
                }
                
            $arp="archivos/".$ar101;
            if(file_exists($arp))
                {
                $fp = fopen($arp, "r");
                while(($datos = fgetcsv($fp, 0, ';')) !== FALSE)
                    {
                    $x0=$datos[0];
                    $x1=$datos[1];
                    $x2=$datos[2];
                    
                    $que2= "insert into $ar101 values ($x0,'$x1',$x2)";
                    $res2= pg_query($connection, $que2) or die ('No ha sido posible importar la informacion '.$que2);
                    if(!$res2){$ind=1;}
                    }
                    
                fclose($fp);
                }
            }
		}
		
    if($op==1 and strlen($d2)>0)
        {
		$que = "select * from $ar46 where f3='$d2'";
		$res = pg_query($connection0, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
			if(strlen($d1)==0) {$d1 = $row['f2'];}
			if(strlen($d3)==0) {$d3 = trim($row['f4']);}
			if(strlen($d4)==0) {$d4 = trim($row['f7']);}
			if(strlen($d5)==0) {$d5 = trim($row['f8']);}
			if(strlen($d6)==0) {$d6 = trim($row['f5']);}
			if(strlen($d7)==0) {$d7 = trim($row['f6']);}
			if(strlen($d8)==0) {$d8 = $row['f9'];}
			if(strlen($d9)==0) {$d9 = $row['f10'];}
			if(strlen($d10)==0){$d10= $row['f11'];}
			if(strlen($d11)==0){$d11= trim($row['f12']);}
			if(strlen($d12)==0){$d12= trim($row['f13']);}
			if(strlen($d13)==0){$d13= trim($row['f14']);}
			//if(strlen($d2a)==0){$d2a= trim($row['f15']);}
			$d2a= trim($row['f15']);
			}
        else
            {
            $que = "select * from $ar0 where f3='$d2'";
            $res = pg_query($connection0, $que);
            $rows= @pg_num_rows($res);
            if($rows>0)
                {
                $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                if(strlen($d1)==0) {$d1 = $row['f32'];}
                if(strlen($d3)==0) {$d3 = trim($row['f2']);}
                if(strlen($d4)==0) {$d4 = trim($row['f15']);}
                if(strlen($d5)==0) {$d5 = trim($row['f16']);}
                if(strlen($d6)==0) {$d6 = trim($row['f13']);}
                if(strlen($d7)==0) {$d7 = trim($row['f14']);}
                if(strlen($d8)==0) {$d8 = $row['f5'];}
                if(strlen($d9)==0) {$d9 = $row['f6'];}
                if(strlen($d10)==0){$d10= $row['f7'];}
                if(strlen($d11)==0){$d11= trim($row['f8']);}
                if(strlen($d12)==0){$d12= trim($row['f9']);}
                if(strlen($d13)==0){$d13= trim($row['f11']);}
                if(strlen($d2a)==0){$d2a= trim($row['f4']);}
                if(strlen($d20)==0){$d20= trim($row['f1']);}
                }
            }
        }

	if($bot=="ACEPTAR")
		{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
			if($op==1 or $op==8)
				{
                if($ind==0 and strlen($d2)<6)
                    {
					$algunerror = TRUE;$error_d2=$error_rq;$ind=1;
					$tie="EL NUMERO DE IDENTIFICACION NO ES VALIDO, POR FAVOR REVISAR!";
                    }
                if($ind==0)
                    {
                    if(strlen($d3)==0 and strlen($d4)==0 and strlen($d6)==0)
                        {
                        $algunerror=TRUE;$error_d3=$error_rq;$error_d4=$error_rq;$error_d6=$error_rq;$ind=1;
                        $tie="NO HA REGISTRADO UNA RAZON SOCIAL Y/O NOMBRE VALIDO, POR FAVOR REVISAR!";
                        }
                    }
                if($ind==0 and filter_var($d13, FILTER_VALIDATE_EMAIL) === FALSE)
                    {
                    $algunerror=TRUE;$error_d13=$error_rq;$ind=1;
                    $tie="EL FORMATO DEL CORREO ELECTRONICO (".$d13.") NO ES VALIDO, POR FAVOR REVISAR!";
                    }
                if($ind==0 and ($d15<1 or $d15>20))
                    {
					$algunerror = TRUE;$error_d15=$error_rq;$ind=1;
					$tie="EL NUMERO DE CAJA DEBE ESTAR ENTRE 1 Y 20, POR FAVOR REVISAR!";
                    }
                
                $prf="";
                if($d14==2){$prf="B";}
                if($d14==3){$prf="C";}
                if($d14==4){$prf="D";}
                if($d14==5){$prf="E";}
                if($d14==6){$prf="F";}
                if($d14==7){$prf="G";}
                if($d14==8){$prf="H";}
                if($d14==9){$prf="I";}
                if($d14==10){$prf="J";}
                if($d14==11){$prf="K";}
                if($d14==12){$prf="L";}
                if($d14==13){$prf="M";}
                $prf=$prf.ceros($d15,2);
                $fac=$prf.ceros($d16,12);
                    
                if($ind==0)
                    {
                    $que = "select f2,f6,f7,sum(f3*f5) as f5 from facva001 where f6='$prf' and f7=$d16 group by f2,f6,f7";
                    $res = pg_query($connection0, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                        $fct= $row['f2'];
                        $vlr= $row['f5'];
                        
                        $algunerror = TRUE;$error_d16=$error_rq;$ind=1;
                        $tie="LA FACTURA POS # ".$d16." POR VALOR DE $".number_format($vlr,0)." (antes de Iva) YA HA SIDO REEMPLAZADA CON LA FACTURA ELECTRONICA (BONOS) # ".$fct.", POR FAVOR REVISAR!";
                        }
                    }
                    
                if($ind==0 and $op==1)
                    {
                    $que = "select * from $ar2 where f16=$nalm and f17=$d15 and f18=$d16";
                    $res = pg_query($connection0, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        $algunerror = TRUE;$error_d16=$error_rq;$ind=1;
                        $tie="LA FACTURA POS # ".$d16." DE LA CAJA ".$d15." YA ESTA GRABADA Y LISTA PARA SER REEMPLAZADA POR UNA FACTURA ELECTRONICA, POR FAVOR REVISAR!";
                        }
                    }
                    
                if($ind==0)
                    {
                    $que = "select * from $ar8 where f1='$fac' order by f2";
                    $res = pg_query($connection, $que);
                    $rows= @pg_num_rows($res);
                    if($rows==0)
                        {
                        $algunerror = TRUE;$error_d16=$error_rq;$ind=1;
                        $tie="EL NUMERO DE FACTURA INGRESADO NO ES VALIDO, POR FAVOR REVISAR!";
                        }
                    else
                        {
                        for($i=0;$i<$rows;$i++)
                            {
                            $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $vde= $row['f3'];
                            $sec= $row['f4'];
                            $can= $row['f5'];
                            $des= $row['f6'];
                            $prc= $row['f7'];
                            
                            $que1 = "select * from $ar100 where f1=$sec and f2=$des";
                            $res1 = pg_query($connection, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $des = $row1['f3'];
                                }
                            
                            $iva=0;
                            $que1 = "select * from $ar101 where f1=$sec";
                            $res1 = pg_query($connection, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $iva = $row1['f3'];
                                }
                            
                            $que1 = "select * from $ar102 where f1=$iva";
                            $res1 = pg_query($connection8, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $iva = $row1['f2'];
                                }
                                
                            $que1= "insert into $ar2a values (default,$can,'$des',$prc,'$prf',$d16,$iva)";
                            $res1= @pg_query($connection, $que1);
                            }
                        }
                    }
				}
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==2)
					{
					}
				if($op==1){$op=2;}
				if($op==8)
                    {
                    $que = "update $ar2 set f2=$d1,f3='$d2',f4='$d2a',f5='$d3',f6='$d4',f7='$d5',f8='$d6',f9='$d7',f10=$d8,f11=$d9,f12=$d10,f13='$d11',f14='$d12',f15='$d13',f19=$d17 where f1=$dx";
                    $res = pg_query($connection0, $que) or die ('No ha sido posible actualizar en '.$que);
                    
                    $dx="";$d1=13;$d2 = "";$d2a= "";$d3 = "";$d4 = "";$d5 = "";$d6 = "";$d7 = "";$d8=169;$d9=23;$d10=256;$d11= "";$d12= "";$d13= "";$d14= "";$d15= "";$d16= "";$d17= "";$d20= "";$d21= "";            
                    $op=1;
                    }
				}
			}
		}
		
	if($op==2)
		{
		$nop="";$nit="";$rgm="";$tip="";$alm="";$csc="";
		
        if($d17==1){$mrt="SI";}else{$mrt="NO";}
        
        $tip="VENTA ALMACEN";
        $alm="ONLY ".$d14;
			
		$que = "select sum(f2) as f2,sum(f2*f4) as f4 from $ar2a";
		$res = pg_query($connection, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
			$tuf= $row['f2'];
			$ttf= $row['f4'];
			}
		}
/*    
	// resolucion de facturacion
	$que = "select * from cbtab002 where f2=3 and f12='A'";
	$res = pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$nrs= $row['f1'];
		$rsl= $row['f3'];
		$fer= $row['f4'];
		$lmi= $row['f5'];
		$lms= $row['f6'];
		$prf= $row['f9'];
		$ffr= $row['f10'];
		
		if($fea>$ffr or $ffr=="" or $ffr==null){$op=98;}
		$an=substr($fer,0,4);$me=substr($fer,5,2);$di=substr($fer,8,2);
		$fer=$mes[$me-1]."-".$di."-".$an;
		$an=substr($ffr,0,4);$me=substr($ffr,5,2);$di=substr($ffr,8,2);
		$ffr=$mes[$me-1]."-".$di."-".$an;
		$rsl=" # ".$rsl." ".$fer." HASTA ".$ffr." ".$prf.$lmi."-".$prf.$lms;
		
		$que1 = "select * from $ar1 order by f1 desc limit 1";
		$res1 = @pg_query($connection, $que1);
		$rows1= @pg_num_rows($res1);
		if($rows1>0)
			{
			$row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
			$ucsc= $row1['f1']+1;
		
			if($ucsc<$lmi or $ucsc>$lms){$op=98;}
			}
		if($op==98){$tit="LA RESOLUCION DE FACTURACION SE ENCUENTRA VENCIDA, POR FAVOR REVISAR!";}
		}
    else
        {$op=98;$tit="NO EXISTE UNA RESOLUCION DE FACTURACION PARA FACTURAS DE REEMPLAZOS O BONOS, POR FAVOR REVISAR!";}
*/

    if($op==7)
        {
        $que = "select * from $ar2 where f1=$dx";
        $res = pg_query($connection0, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
            $d1 = $row['f2']; // tipo de identificacion
            $d2 = $row['f3']; // numero de identificacion
            $d2a= $row['f4']; // digito de verificacion si es nit
            $d3 = $row['f5']; // razon social
            $d4 = $row['f6']; // primer nombre
            $d5 = $row['f7']; // segundo nombre
            $d6 = $row['f8']; // primer apellido
            $d7 = $row['f9']; // segundo apellido
            $d8 = $row['f10']; // pais
            $d9 = $row['f11']; // departamento
            $d10= $row['f12']; // ciudad
            $d11= $row['f13']; // direccion
            $d12= $row['f14']; // telefono
            $d13= $row['f15']; // correo
            $d14= $row['f16']; // venta en almacen
            $d15= $row['f17']; // numero de caja
            $d16= $row['f18']; // numero de factura sin prefijo
            $d17= $row['f19']; // calcula retencion 1-si 2-no
            $d20= $row['f26']; // cio
            $d21= $row['f27']; // total factura
            
            $igr= $row['f21']; // identificacion quien grabo 
            }
        $op=8;
        }
        
	include ('../pos/posx000b.php');
	
	if($op<>911)
        {
        $menu=718;
        //if(acceso($menu,$c1))
        //    {
            if($op>=1 and $op<911)
                {
                echo "<div id=contenido>";
                    include('../pos/posx0136a.php');
                echo "</div>";
                }
            else
                {echo $op;}
        //    }
        //else
        //    {noautoriza("con","con",$vag,$tit1,$co4a);}
        }
    
	pg_close($connection0);
	pg_close($connection2);
	pg_close($connection5);
	include('../pos/posx0001.php');
	
?>

<?
	include ('../pos/posx000a.php');
	include ('../pos/funcion02.php');
	include ('genct0000.php');
	include ('genct002.php');
	include ('genct005.php');

	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=140";
	$tit1=" NOTAS EN ALMACENES - ONLY ".$nalm;
	$fea=date('Y-m-d');
	$sg=0;$ttf=0;$tuf=0;$ind=0;

	// tablas
	$ar0 = "cbtab002";
	$ar1 = "factrebo";
	$ar2 = "tmpnot".$c1;
	$ar3 = "cbdevfac";
	$ar4 = "cbcamfac";
	$ar5 = "notaspen";
    $ar8 = "pvvn0003";
    $ar100="prodsecc";
    $ar101="seccioniva";
    $ar102="pviv0001";
	
	$d1 = recogeDato('d1'); // serial en cbdevfac
	$d2 = recogeDato('d2'); // numero de factura
	$d3 = recogeDato('d3'); // cantidad
	$d4 = recogeDato('d4'); // costo unidad
	$d5 = recogeDato('d5'); // tipo de nota
	$d6 = strtoupper(recogeDato('d6')); // observaciones
	$dx = recogeDato('dx');
    $vag1="&d1=$d1&d2=$d2";
	
	$algunerror = FALSE;
	$error_d2 = "";
	$error_d3 = "";
	$error_d4 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	// parametros generales iva, retefte, etc
	$iva="";$rtf="";$rtic="";$rtis="";
	list($iva,$rtf,$rti,$bsm,$ivax)=parametroscontables();
	
	if($bot=="REGRESAR")
        {
        if($op==2){$op=1;$d1="";$d2="";}
        if($op==5){$op=2;}
        $d3="";$d4="";$bot="";
        }
	
    if($bot=="GRABAR")
        {
        $ind=0;
        $que= "BEGIN";
        $res= pg_query($connection, $que);
        
            $que1 = "select * from $ar2 order by f1";
            $res1 = pg_query($connection, $que1);
            $rows1= @pg_num_rows($res1);
            if($rows1>0)
                {
                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                $x2  = $row1['f2'];
                $x3  = $row1['f3'];
                $x4  = $row1['f4'];
                $x5  = $row1['f5'];
                $x6  = $row1['f6'];
                $x7  = $row1['f7'];
                $x8  = $row1['f8'];
                $x9  = $row1['f9'];
                $x10 = $row1['f10'];
                $x11 = $row1['f11'];
                $x12 = $row1['f12'];
                $x13 = $row1['f13'];
                $x14 = $row1['f14'];
                $x15 = $row1['f15'];
                $x16 = $row1['f16'];
                
                $que2= "insert into $ar5 values (default,$x2,$x3,'$x4',$x5,$x6,'$x7',$x8,$x9,$x10,$x11,'$x12',$x13,$x14,$x15,$x16)";
                $res2= pg_query($connection0, $que2);
                if(!$res2){$ind=1;}
                
                $que2= "update $ar3 set f25=1 where f1=$d1";
                $res2= pg_query($connection0, $que2);
                if(!$res2){$ind=1;}
                }
        
        $que= ($ind==0)?"COMMIT":"ROLLBACK";
        $res= pg_query($connection, $que);
        
        $op=1;$d1=0;$bot="";
        }
        
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($op==1 and $d1==0)
		{
		$que= "drop table ".$ar2;
		$res= @pg_query($connection, $que);
		$que= "create table $ar2 (f1 serial primary key,f2 int2,f3 int4,f4 varchar(5),f5 numeric(12,0),f6 int4,f7 text,f8 numeric(12,2),f9 int2,f10 int2,f11 int2,f12 text,f13 int2,f14 int2,f15 int2,f16 numeric(6,2))";
		$res= @pg_query($connection, $que);
		$que= "create table $ar5 (f1 serial primary key,f2 int2,f3 int4,f4 varchar(5),f5 numeric(12,0),f6 int4,f7 text,f8 numeric(12,2),f9 int2,f10 int2,f11 int2,f12 text,f13 int2,f14 int2,f15 int2,f16 numeric(6,2))";
		$res= @pg_query($connection0, $que);
		
		revisageneral($ar3,$ar4,$nalm);
		}

    if($bot=="CONFIRMAR")
        {
        $que = "delete from $ar2 where f10<>1";
        $res = @pg_query($connection, $que);
        $op=3;
        }
		
	if($bot=="ACEPTAR")
		{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
            if($op==5)
                {
                if($d3<1 or $d3>100)
                    {
					$algunerror = TRUE;$error_d3 = $error_rq;$ind=1;
					$tie=" LA CANTIDAD NO PUEDE SER INFERIOR A UNO NI SUPERIOR A 100 UNIDADES, POR FAVOR REVISAR! ";
                    }
                if($d4<100)
                    {
					$algunerror = TRUE;$error_d4 = $error_rq;$ind=1;
					$tie=" EL PRECIO UNITARIO NO PUEDE SER INFERIOR A $100, POR FAVOR REVISAR! ";
                    }
                }
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==5)
					{
					$que= "update $ar2 set f6=$d3,f8=$d4,f10=1,f11=$d5,f12='$d6' where f1=$dx";
					$res= @pg_query($connection, $que);
					if(!$res)
						{$tit=" NO HA SIDO POSIBLE ACTUALIZAR ESTA INFORMACION, POR FAVOR REVISAR ";}
					else
						{$tit=" LOS DATOS HAN SIDO ACTUALIZADOS SATISFACTORIAMENTE ";}
					$op=99;$tmp = "../pos/posx0140.php?$vag&op=2&d1=$d1&d2=$d2";
					$meta= "<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
					}
				if($op==1){$op=2;}
				}
			}
		}
		
    if($op==8)
        {
        $op=5;$d5=2;
        }
	
    if($op==9)
        {
        $que = "update $ar2 set f10=0,f11=0,f12='$vac' where f1=$dx";
        $res = pg_query($connection, $que);
        $dx="";$op=2;
        }
		
	if($op==2 or $op==3 or $op==5)
		{
		$vlrn=0;
		
        $que = "select * from $ar1 where f1=$d2";
        $res = pg_query($connection0, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
            $ffa = $row['f2'];
            $cdp = $row['f3'];
            $ide = $row['f4'];
            $vlr = $row['f5'];
            $ivaf= $row['f6'];
            $rtf = $row['f7'];
            $alm = $row['f13'];
            $facv= $row['f14'];
            }
            
        if($cdp>0){list($nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$reg,$tpp,$tpd)=ciomedio($cio);}
        if($cdp==0){list($tpi,$nit,$nop,$pra,$sga,$prn,$sgn,$pai,$dpt,$ciu,$dir,$tel,$em1,$dgv)=clientet($ide);}
        
		$ind=0;
        $que = "select * from $ar2";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows==0){$ind=1;}
		
        $que = "select * from $ar3 where f1=$d1";
        $res = pg_query($connection0, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
            $alm = $row['f16'];
            $caj = $row['f17'];
            $ser = $row['f18'];
            $vlrn= $row['f27'];
            }
        
        $nfac=ceros($alm,2).ceros($caj,2).ceros($ser,10);
        $pref=ceros($caj,2);
        //$nfac="J".ceros($caj,2).ceros($ser,12); // pruebas only 10
        //$pref="J".ceros($caj,2);
        
		$que = "select * from $ar8 where f1='$nfac'";
		$res = pg_query($connection, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			for($i=0;$i<$rows;$i++)
                {
                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                $x1 = $row['f1'];// identificacion completa
                $x2 = $row['f2'];// secuencia dentro de la factura
                $x3 = $row['f3'];// codigo vendedor
                $x4 = $row['f4'];// seccion
                $x5 = $row['f5'];// cantidad
                $x6 = $row['f6'];// codigo descripcion (en asocio con seccion)
                $x7 = $row['f7'];// valor unitario (con iva) excepto bonos
                $x8 = $row['f8'];// valor total (con iva) excepto bonos
                
                $que1 = "select * from $ar100 where f1=$x4 and f2=$x6";
                $res1 = pg_query($connection, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $desc= $row1['f3'];
                    }
                
                $iva=0;
                $que1 = "select * from $ar101 where f1=$x4";
                $res1 = pg_query($connection, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $iva = $row1['f3'];
                    }
                
                $que1 = "select * from $ar102 where f1=$iva";
                $res1 = pg_query($connection, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $iva = $row1['f2'];
                    }
                
                if($ind==1)
                    {
                    $que1= "insert into $ar2 values (default,3,$d2,'$pref',$ser,$x5,'$desc',$x7,$alm,$cero,$cero,'$vac',$x3,$x4,$x6,$iva)";
                    $res1= pg_query($connection, $que1) or die('No ha sido posible grabar en '.$que1);
                    }
                }
			}
        
		$que = "select sum(f6) as f6,sum(f6*f8) as f7 from $ar2 where f10=1";
		$res = pg_query($connection, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
			$tuf= $row['f6'];
			$ttf= $row['f7'];
			}
		}
		
    if($op==5)
        {
        $que = "select * from $ar2 where f1=$dx";
        $res = @pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
            $d3 = $row['f6'];
            $dea= $row['f7'];
            $d4 = $row['f8'];
            $x5 = $row['f11'];
            $d6 = $row['f12'];

            if($d5==0){$d5=$x5;}
            
            if($d5==3)
                {
                $que = "select * from $ar3 where f1=$d1";
                $res = pg_query($connection0, $que);
                $rows= @pg_num_rows($res);
                if($rows>0)
                    {
                    $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                    $d3 =1;
                    $d4 = $row['f27'];
                    }
                }
            }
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
                    include('../pos/posx0140a.php');
                echo "</div>";
                }
        //    }
        //else
        //    {noautoriza("con","con",$vag,$tit1,$co4a);}
        }
        
    function revisageneral($ar3,$ar4,$nalm)
        {
        global $connection0;
        
        $que = "select * from $ar3 where f16=$nalm and f22 is null and f25=0 and (f15 is null or f24=0) order by f1";
        $res = pg_query($connection0, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            for ($i=0; $i<$rows; $i++)
                {
                $row = pg_fetch_array($res, $i, PGSQL_ASSOC);
                $rgx= $row['f1'];
                $alm= $row['f16'];
                $caj= $row['f17'];
                $sec= $row['f18'];
                $idn= $row['f29'];
                
                $ind=0;
                if(substr($idn,0,1)=="A"){$ind=1;}
                
                $que1 = "select * from $ar4 where f16=$alm and f17=$caj and f18=$sec and f24>0";
                $res1 = pg_query($connection0, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $ema = $row1['f15'];
                    $nfe = $row1['f24'];
                
                    if($nfe>0)
                        {
                        $que2 = "update $ar3 set f15='$ema',f24=$nfe,f25=$ind where f1=$rgx";
                        $res2 = pg_query($connection0, $que2);
                        }
                    }
                }
            }
        }
    
	pg_close($connection0);
	pg_close($connection2);
	pg_close($connection5);
	include('../pos/posx0001.php');
?>

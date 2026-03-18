#!/usr/bin/php
<?
	include ('genct000.php');
	include ('funcion.php');
	include ('funcion01.php');
	include ('funcion02.php');
	include ('genct0000.php');
	include ('genct002.php');
	include ('genct005.php');
    

	$tit1=" SOLICITUD DE FACTURA ELECTRONICA PARA REEMPLAZO FACTURA POS ";
	$fea=date('Y-m-d');
    $mm=substr($fea,5,2);$an=substr($fea,2,2);$mesc=0;
	$nitf="19339199";
	$nalm="";
	if($mm==1 or $mm==11 or $mm==12){$mesc=$mm;}


    $que = "select * from pvct0000";
    $res = pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
        $nalm= $row['f1'];
        }
	
	// tablas
	$ar2  = "cbcamfac";
	$ar3  = "cbdevfac";
	$ar3a = "cbdevmec";
    $ar4  = "devnofac";
    $ar5  = "prodsecc";
    $ar8  = "pvvn0003";
    $ar9  = "pvvn0002";
    $ar10 = "pvvn0001";
    $ar201= "cbcamfacfallido.sql";
    $ar202= "devoluciones.sql";
    
    if($mm==$mesc)
        {
        tablas1();
        $ar11 = "pvvnff01";
        $ar12 = "pvvnff02";
        $ar13 = "pvvnff03";
        $ar15 = "pvpv".$mm.$an;
        }

    $d8=169;$d9=23;$d10=256;
	list($iva,$rtf,$rti,$bsm,$ivax)=parametroscontables();
	
    /// funciones
    ///
	function incluirfactura($ar2,$ar8,$ar9,$ar11,$ar12,$ar13,$ar15,$ar201,$nalm,$fea,$d8,$d9,$d10,$nitf,$bsm,$mm,$an,$mesc)
        {
        global $connection,$connection0,$ar10;
        
        $vac="";$cero=0;
        $var1="____".substr($fea,5,2).substr($fea,8,2).substr($fea,2,2);
        
        $ind=0;
        $que0= "BEGIN";
        $res0= pg_query($connection, $que0);

            $que = "select * from $ar9 where f20='1' and f8>0 order by f4";
            $res = pg_query($connection, $que);
            $rows= @pg_num_rows($res);
            if($rows>0)
                {
                for ($i=0;$i<$rows;$i++)
                    {
                    $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                    $fac= $row['f1'];
                    $avd= $row['f2'];
                    $csd= $row['f3'];
                    $vlr= $row['f8']+0;
                    $ivv= $row['f9']+0;

                    $efe= $row['f10']+0;
                    $trj= $row['f11']+0;
                    $bo1= $row['f12']+0;
                    $bo2= $row['f13']+0;

                    $tpi= $row['f21'];
                    $ide= trim($row['f22']);

                    if($ind==0)
                        {
                        $caj=substr($fac,2,2)+0;$nsc=substr($fac,4,10)+0;
                        $indf=0;
                        if($efe>0 and $trj==0 and $bo1==0 and $bo2==0 and $ide=="22"){$indf=1;}

                        $cio=0;$nop="";$pra="";$sga="";$prn="";$sgn="";$dgv="";$drc="";$cel="";$em1="";$x2="";$indl=0;
                        if($ide!='22')
                            {
                            list($cio,$nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$pra,$sga,$prn,$sgn,$aut,$reg,$tpc,$cel,$tpd)=cionit($ide);
                            if($cio==0){list($x2,$nit,$nop,$pra,$sga,$prn,$sgn,$pai,$dep,$ciu,$drc,$cel,$em1,$dgv)=clientet($ide);}
                            }
                        else
                            {
                            $ide="222222222222";$prn="CONSUMIDOR";$pra="FINAL";$tpi="13";$dgv="";$drc="CL 59 8 47";$cel="601 4320505";$em1="contabilidad@almacenesonly.com";
                            }

                        if($pai==0){$pai=$d8;$dep=$d9;$ciu=$d10;}
                        if($x2>0){$tpi=$x2;}

                        $drc=direccion($drc);
                        if(strlen($nop)>0)
                            {$nop=depura_campo($nop);$indl=1;}
                        else
                            {
                            $nop=trim($pra." ".$sga." ".$prn." ".$sgn);
                            if(strlen($nop)>0){$nop=depura_campo($nop);$indl=1;}
                            }

                        $frv=$fea;
                        $que1 = "select * from $ar10 where f1='$avd'";
                        $res1 = pg_query($connection,$que1);
                        $rows1= @pg_num_rows($res1);
                        if($rows1>0)
                            {
                            $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                            $frv = $row1['f4'];
                            }


                        // cbcamfac especial
                        if($mm==$mesc)
                            {
                            $al=substr($avd,0,2);
                            list($vrc,$rg8,$rg9)=totalcontrol($ar15,$fea,$al);

                            $que1= "insert into $ar12 select * from $ar9 where f1='$fac' and f2='$avd' and f3=$csd and not exists(select * from $ar12 where f1='$fac' and f2='$avd' and f3=$csd);";
                            $res1= pg_query($connection, $que1);
                            if(!$res1){$ind=1;}

                            if($ind==0)
                                {
                                $que1= "insert into $ar13 select * from $ar8 where f1='$fac' and not exists(select * from $ar13 where f1='$fac');";
                                $res1= pg_query($connection, $que1);
                                if(!$res1){$ind=1;}

                                if($indf==1 and $rg8==0 and $rg9==100){$indf=0;}

                                if($ind==0 and $indf==1 and $rg8>0)
                                    {
                                    $que1 = "select * from $ar13 where f1='$fac'";
                                    $res1 = pg_query($connection,$que1);
                                    $rows1= @pg_num_rows($res1);
                                    if($rows1>$rg8)
                                        {
                                        $que2 = "delete from $ar13 where f1='$fac' and f2>$rg8;";
                                        $res2 = pg_query($connection, $que2);
                                        if(!$res2){$ind=1;}

                                        $vlr=0;$ntr=0;$ivv=0;$vrp=0;$dev=0;$vrs=0;

                                        if($ind==0)
                                            {
                                            $que3 = "select count(f1) as f1,sum(f8) as f8 from $ar13 where f1='$fac'";
                                            $res3 = pg_query($connection,$que3);
                                            $rows3= @pg_num_rows($res3);
                                            if($rows3>0)
                                                {
                                                $row3= pg_fetch_array($res3, 0, PGSQL_ASSOC);
                                                $ntr = $row3['f1'];
                                                $vlr = $row3['f8'];

                                                $ivv = $vlr-(round($vlr/1.19));
                                                $vrp = round(($vlr/1000)+.5)*1000;
                                                $dev = $vrp-$vlr;
                                                $vrs = $vlr-$ivv;

                                                $que4= "update $ar12 set f8=$vlr,f9=$ivv,f10=$vrp,f14=$dev,f16=$vrs,f17=$ntr,f23=$indf where f1='$fac';";
                                                $res4= pg_query($connection, $que4);
                                                if(!$res4){$ind=1;}
                                                }
                                            }
                                        }
                                    }

                                // totales
                                if($ind==0)
                                    {
                                    $vt1=0;$iv1=0;$x19=0;

                                    $que1 = "select f8,f9 from $ar12 where f1='$fac'";
                                    $res1 = pg_query($connection,$que1);
                                    $rows1= @pg_num_rows($res1);
                                    if($rows1>0)
                                        {
                                        $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                        $vt1 = $row1['f8']+0;
                                        $iv1 = $row1['f9']+0;
                                        }

                                    // revisa venta
                                    $que1 = "select sum($ar13.f8) as ttv from $ar13,$ar12 where $ar13.f1=$ar12.f1 and $ar12.f1='$fac'";
                                    $res1 = pg_query($connection,$que1);
                                    $rows1= @pg_num_rows($res1);
                                    if($rows1>0)
                                        {
                                        $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                        $ttv = $row1['ttv'];

                                        if($vt1<>$ttv){$ind=1;}
                                        }

                                    if($ind==0)
                                        {
                                        $que1 = "select * from $ar11 where f1='$avd'";
                                        $res1 = pg_query($connection,$que1);
                                        $rows1= @pg_num_rows($res1);
                                        if($rows1==0)
                                            {
                                            $que2 = "insert into $ar11 (f1,f2,f3,f4,f5,f6,f7,f8,f9,f10,f11,f12,f13,f14,f15,f16,f17,f18,f19,f20,f21,f22,f23,f24,f25) select f1,f2,f3,f4,f5,f6,f7,f8,f9,f10,f11,f12,f13,f14,$vt1,$iv1,f17,f18,f19,f20,f21,f22,f23,$vt1,$iv1 from $ar10 where f1='$avd';";
                                            $res2= pg_query($connection, $que2);
                                            if(!$res2){$ind=1;}
                                            }
                                        else
                                            {
                                            $que1 = "select * from $ar10 where f1='$avd'";
                                            $res1 = pg_query($connection,$que1);
                                            $rows1= @pg_num_rows($res1);
                                            if($rows1>0)
                                                {
                                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                                $x1  = $row1['f1'];
                                                $x7  = $row1['f7'];
                                                $x8  = $row1['f8'];
                                                $x9  = $row1['f9'];
                                                $x14 = $row1['f14'];
                                                $x17 = $row1['f17']+0;
                                                $x18 = $row1['f18']+0;
                                                $x19 = $row1['f19'];
                                                $x20 = $row1['f20'];
                                                $x21 = $row1['f21'];
                                                $x22 = $row1['f22'];
                                                $x23 = $row1['f23'];

                                                $que2= "update $ar11 set f7='$x7',f8=$x8,f9=$x9,f14='$x14',f15=f15+$vt1,f16=f16+$iv1,f17=$x17,f18=$x18,f19=$cero,f20='$x20',f21='$x21',f22=$x22,f23=$x23,f24=f24+$vt1,f25=f25+$iv1 where f1='$avd';";
                                                $res2= pg_query($connection, $que2);
                                                if(!$res2){$ind=1;}
                                                }
                                            }

                                        $que1= "update $ar15 set f6=f6+$vt1 where f3='$fea';";
                                        $res1= pg_query($connection, $que1);
                                        if(!$res1){$ind=1;}
                                        }
                                    }
                                }
                            }


                        // cbcamfac normal y especial
                        if($ind==0)
                            {
                            $rtv=2;

                            $que2 = "select * from $ar2 where f16=$nalm and f17=$caj and f18=$nsc and f20='$frv'";
                            $res2 = pg_query($connection0,$que2);
                            $rows2= @pg_num_rows($res2);
                            if($rows2==0)
                                {
                                //$vtn=$vlr-$ivv;
                                //if(($vtn>=$bsm) and $tpi==31){$rtv=1;}
                                if($ide=='860020370' or $ide=='860007398'){$rtv=1;}

                                $que1= "insert into $ar2 values (default,$tpi,'$ide','$dgv','$nop','$prn','$sgn','$pra','$sga',$pai,$dep,$ciu,'$drc','$cel','$em1',$nalm,$caj,$nsc,$rtv,'$frv','$nitf',null,'$vac',$cero,$indl,$cio,$vlr)";
                                $res1= pg_query($connection0, $que1);
                                if(!$res1){$ind=1;procesos1($ar201,$que1);}

                                if($ind==0)
                                    {
                                    $que1= "update $ar9 set f20='2' where f1='$fac' and f2='$avd' and f3=$csd";
                                    $res1= pg_query($connection, $que1);
                                    if(!$res1){$ind=1;}
                                    }
                                }
                            }
                        }
                    }
                }
            
        $que0= ($ind==0)?"COMMIT":"ROLLBACK";
        $res0= pg_query($connection, $que0);


        // anulaciones y devoluciones en $ar12=pvvnff02 y $ar13=pvvnff03 $ar9=pvvn0002
        if($mm==$mesc)
            {
            $que= "insert into $ar12 select * from $ar9 as emi where emi.f2 like '$var1' and emi.f8<0 and not exists(select * from $ar12 as rec where rec.f1=emi.f1)";
            $res= pg_query($connection,$que);

            $ind=0;
            $que0= "BEGIN";
            $res0= pg_query($connection, $que0);

                //$que1= "insert into $ar12 select * from $ar9 as emi where emi.f2 like '$var1' and emi.f8<0 and not exists(select * from $ar12 as rec where rec.f1=emi.f1)";
                //$res1= pg_query($connection,$que1);
                //if(!$res1){$ind=1;}

                if($ind==0)
                    {
                    $que = "select f1,f2,f8 from $ar12 where f2 like '$var1' and f8<0 and not (f23='2' or f23='3')";
                    $res = pg_query($connection,$que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        for($ii=0;$ii<$rows;$ii++)
                            {
                            $row = pg_fetch_array($res, $ii, PGSQL_ASSOC);
                            $nnt = $row['f1'];
                            $avd = $row['f2'];

                            $que1= "update $ar12 set f23='2' where f1='$nnt' and f2 like '$var1';";
                            $res1= pg_query($connection, $que1);
                            if(!$res1){$ind=1;}

                            $que1= "insert into $ar13 select * from $ar8 where f1='$nnt' and not exists (select * from $ar13 where f1='$nnt');";
                            $res1= pg_query($connection, $que1);
                            if(!$res1){$ind=1;}

                            // totales
                            if($ind==0)
                                {
                                $vt1=0;$iv1=0;$x19=0;

                                $que1 = "select f8,f9 from $ar12 where f1='$nnt'";
                                $res1 = pg_query($connection,$que1);
                                $rows1= @pg_num_rows($res1);
                                if($rows1>0)
                                    {
                                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                    $vt1 = $row1['f8'];
                                    $iv1 = $row1['f9'];
                                    }

                                $que1 = "select * from $ar11 where f1='$avd'";
                                $res1 = pg_query($connection,$que1);
                                $rows1= @pg_num_rows($res1);
                                if($rows1==0)
                                    {
                                    $que2 = "insert into $ar11 (f1,f2,f3,f4,f5,f6,f7,f8,f9,f10,f11,f12,f13,f14,f15,f16,f17,f18,f19,f20,f21,f22,f23,f24,f25) select f1,f2,f3,f4,f5,f6,f7,f8,f9,f10,f11,f12,f13,f14,$vt1,$iv1,f17,f18,f19,f20,f21,f22,f23,$vt1,$iv1 from $ar10 where f1='$avd';";
                                    $res2= pg_query($connection, $que2);
                                    if(!$res2){$ind=1;}
                                    }
                                else
                                    {
                                    $que2 = "select * from $ar10 where f1='$avd'";
                                    $res2 = pg_query($connection,$que2);
                                    $rows2= @pg_num_rows($res2);
                                    if($rows2>0)
                                        {
                                        $row2= pg_fetch_array($res2, 0, PGSQL_ASSOC);
                                        $x1  = $row2['f1'];
                                        $x7  = $row2['f7'];
                                        $x8  = $row2['f8'];
                                        $x9  = $row2['f9'];
                                        $x14 = $row2['f14'];
                                        $x17 = $row2['f17'];
                                        $x18 = $row2['f18'];
                                        $x19 = $row2['f19'];
                                        $x20 = $row2['f20'];
                                        $x21 = $row2['f21'];
                                        $x22 = $row2['f22'];
                                        $x23 = $row2['f23'];

                                        $que3= "update $ar11 set f7='$x7',f8=$x8,f9=$x9,f14='$x14',f15=f15+$vt1,f16=f16+$iv1,f17=$x17,f18=$x18,f19=$cero,f20='$x20',f21='$x21',f22=$x22,f23=$x23 where f1='$avd';";
                                        $res3= pg_query($connection, $que3);
                                        if(!$res3){$ind=1;}
                                        }
                                    }

                                $que1= "update $ar15 set f6=f6+$vt1 where f3='$fea';";
                                $res1= pg_query($connection, $que1);
                                if(!$res1){$ind=1;}
                                }
                            }
                        }
                    }

            $que0= ($ind==0)?"COMMIT":"ROLLBACK";
            $res0= pg_query($connection, $que0);
            }
        }
        

    /// prepara devoluciones en cbdevfac y cbdevmec para envio a la DIAN
    ///
	function incluirdevolucion($ar2,$ar3,$ar3a,$ar4,$ar5,$ar8,$ar9,$ar10,$nalm,$fea,$nitf,$ar202,$mm,$an)
        {
        global $connection,$connection0;

        $cero=0;$vac="";

        $que = "select * from $ar9 where f20='1' and f8<0 order by f1,f3";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            for ($i=0;$i<$rows;$i++)
                {
                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                $nnt= $row['f1'];
                $avd= $row['f2'];
                $csd= $row['f3'];
                $vlr= abs($row['f8']+0);
                $tpi= $row['f21'];
                $ide= trim($row['f22']);
                $inx= trim($row['f23']);

                $indd=substr($nnt,0,1);$est=0;
                if($indd=="A"){$loi=3;$est=1;}
                if($indd=="N"){$loi=4;}

                $caj=substr($nnt,$loi,2)+0;$cscc=substr($nnt,$loi+2,10)+0;
                $ind=0;

                $frv=$fea;
                $que1 = "select f4 from $ar10 where f1='$avd'";
                $res1 = pg_query($connection,$que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $frv = $row1['f4'];
                    }

                $que1 = "select * from $ar2 where f16=$nalm and f17=$caj and f18=$cscc and f20='$frv'";
                $res1 = pg_query($connection0, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $x1=$row1['f1'];$x2=$row1['f2'];$x3=$row1['f3'];$x4=$row1['f4'];$x5=$row1['f5'];$x6=$row1['f6'];$x7=$row1['f7'];$x8=$row1['f8'];$x9=$row1['f9'];$x10=$row1['f10'];
                    $x11=$row1['f11'];$x12=$row1['f12'];$x13=$row1['f13'];$x14=$row1['f14'];$x15=$row1['f15'];$x16=$row1['f16'];$x17=$row1['f17'];$x18=$row1['f18'];$x19=$row1['f19'];$x20=$row1['f20'];
                    $x21=$row1['f21'];$x22=$row1['f22'];$x23=$row1['f23'];$x24=$row1['f24'];$x25=$row1['f25'];$x26=$row1['f26'];$x27=$row1['f27'];

                    $nombre=trim($x5.$x6.$x7.$x8.$x9);
                    $correo=trim($x15);
                    if($indd=='N' or ($indd=='A' and strlen($nombre)>0 and strlen($correo)>0))
                        {
                        $ar3x=$ar3;
//$ar3x=$ar3a; ////////////////////////////////////////////////////// borrarrrrrr
                        if($inx==3){$ar3x=$ar3a;$x26=1;}

                        $que2= "insert into $ar3x values (default,$x2,'$x3','$x4','$x5','$x6','$x7','$x8','$x9',$x10,$x11,$x12,'$x13','$x14','$x15',$x16,$x17,$x18,$x19,'$fea','$nitf',null,'$vac',$x24,$est,$x26,$vlr,$cero,'$nnt')";
                        $res2= pg_query($connection0, $que2);
                        if(!$res2){$ind=1;procesos1($ar202,$que2);}

                        if($ind==0 and $inx=='333')
                            {
                            $que2 = "select * from $ar3a where f16=$nalm and f17=$caj and f18=$cscc and f20='$fea'";
                            $res2 = pg_query($connection0, $que2);
                            $rows2= @pg_num_rows($res2);
                            if($rows2>0)
                                {
                                $row2= pg_fetch_array($res2, 0, PGSQL_ASSOC);
                                $cscd= $row2['f1'];
                                }

                            $que2 = "select $ar8.*,$ar5.f3 as des from $ar8,$ar5 where $ar8.f1='$nnt' and $ar8.f4=$ar5.f1 and cast($ar8.f6 as integer)=$ar5.f2 order by $ar8.f2";
                            $res2 = pg_query($connection, $que2);
                            $rows2= @pg_num_rows($res2);
                            if($rows2>0)
                                {
                                for($ii=0;$ii<$rows2;$ii++)
                                    {
                                    $row2= pg_fetch_array($res2, $ii, PGSQL_ASSOC);
                                    $x2  = $row2['f2'];
                                    $x3  = $row2['f3'];
                                    $x4  = $row2['f4'];
                                    $x5  = $row2['f5'];
                                    $x6  = $row2['f6'];
                                    $x7  = -$row2['f7'];
                                    $x8  = -$row2['f8'];
                                    $des = $row2['des'];

                                    $que3= "insert into $ar4 values (default,$cscd,$x2,$x4,$x5,$x7,$x8,'$des')";
                                    $res3= pg_query($connection0, $que3);
                                    }
                                }
                            }

                        if($ind==0)
                            {
                            $que2= "update $ar9 set f20='2' where f1='$nnt' and f3=$csd";
                            $res2= pg_query($connection, $que2);
                            }
                        }
                    }
                }
            }
        }

    function actualiza_info_cliente($ar2,$nalm,$fea)
        {
        global $connection0;

        $que="select * from $ar2 where f16=$nalm and f20='$fea' and f22 is null and f25=0";
        $res=pg_query($connection0,$que);
        $rows= pg_num_rows($res);
        if($rows>0)
            {
            for ($i=0;$i<$rows;$i++)
                {
                $row = pg_fetch_array($res, $i, PGSQL_ASSOC);
                $reg= $row['f1'];
                $tpi= $row['f2'];
                $ide= $row['f3'];
                $raz= trim($row['f5']);
                $prn= trim($row['f6']);
                $sgn= trim($row['f7']);
                $pra= trim($row['f8']);
                $sga= trim($row['f9']);
                $ema= $row['f15'];
                $alm= $row['f16'];
                $caj= $row['f17'];
                $fac= $row['f18'];
                $ret= $row['f19'];
                $fgr= $row['f20'];
                $nfe= $row['f24'];
                $nfe_v= $row['f24'];
                $est= $row['f25'];
                $cio= $row['f26'];
                $vlr= $row['f27'];

                if($raz=="" and $prn=="" and $sgn=="" and $pra=="" and $sga=="")
                    {
                    $nit="";
                    
                    $que2 = "select * from prv00012 where f3='$ide'";
                    $res2 = @pg_query($connection0, $que2);
                    $rows2= @pg_num_rows($res2);
                    if($rows2>0)
                        {
                        $row2= pg_fetch_array($res2, 0, PGSQL_ASSOC);
                        $tpi= $row2['f2'];
                        $nit= trim($row2['f3']);
                        $nop= trim($row2['f4']);
                        $pra= trim($row2['f5']);
                        $sga= trim($row2['f6']);
                        $prn= trim($row2['f7']);
                        $sgn= trim($row2['f8']);
                        $pai= trim($row2['f9']);
                        $dpt= trim($row2['f10']);
                        $ciu= trim($row2['f11']);
                        $dir= trim($row2['f12']);
                        $tel= trim($row2['f13']);
                        $em1= trim($row2['f14']);
                        $dgv= $row2['f15'];

                        if($tpi==13){$nop=trim($prn." ".$sgn." ".$pra." ".$sga);}
                        if($nit!='')
                            {
                            $que1= "update $ar2 set f5='$nop',f6='$prn',f7='$sgn',f8='$pra',f9='$sga',f15='$em1' where f1=$reg";
                            $res1= pg_query($connection0, $que1);
                            }
                        }
                    }            
                }    
            }
        }
        
    function tablas1()
        {
        global $connection,$connection0;

        $que= "create table pvvnff01 (like pvvn0001 including ALL)";
        $res= @pg_query($connection, $que);	
        
        $que= "create table pvvnff02 (like pvvn0002 including ALL)";
        $res= @pg_query($connection, $que);	
        
        $que= "create table pvvnff03 (like pvvn0003 including ALL)";
        $res= @pg_query($connection, $que);	
        }
    
    function totalcontrol($ar15,$fea,$al)
        {
        global $connection;
        
        $vrc=0;$rg8=0;$rg9=100;
        $que1 = "select * from $ar15 where f3='$fea'";
        $res1 = pg_query($connection,$que1);
        $rows1= @pg_num_rows($res1);
        if($rows1>0)
            {
            $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
            $rg4 = $row1['f4'];
            $rg5 = $row1['f5'];
            $rg6 = $row1['f6'];
            $rg8 = $row1['f8'];
            $rg9 = $row1['f9'];
            
            $vrc=round($rg4+($rg4*($rg5/100)));
            }
        else
            {
            $que1= "insert into $ar15 values (default,$al,'$fea',$vrc,$vrc,$vrc,'$fea',$vrc,$rg9,$vrc);";
            $res1= pg_query($connection, $que1);
            }
        
        return array($vrc,$rg8,$rg9);
        }
        
    function procesos1($ar201,$ide)
        {
        $tmp = $ide.","."a,"."\n";
        $h = fopen ($ar201,"a");
        fwrite($h,$tmp);
        fclose($h);
        }

	function revisarfacturas($ar9,$ar12)
        {
        global $connection;

        $ind=0;
        $que0= "BEGIN";
        $res0= pg_query($connection, $que0);

            $que = "select $ar12.* from $ar9,$ar12 where $ar9.f20='1' and $ar9.f8>0 and $ar9.f1=$ar12.f1;";
            $res = pg_query($connection, $que);
            $rows= @pg_num_rows($res);
            if($rows>0)
                {
                for ($i=0;$i<$rows;$i++)
                    {
                    $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                    $fac= $row['f1'];

                    $que1= "update $ar9 set f20='2' where f1='$fac'";
                    $res1= pg_query($connection, $que1);
                    if(!$res1){$ind=1;}
                    }
                }

        $que0= ($ind==0)?"COMMIT":"ROLLBACK";
        $res0= pg_query($connection, $que0);
        }


    // revisar facturas no marcadas
	if($mm==$mesc){revisarfacturas($ar9,$ar12);}


    // incluyendo facturas nuevas y devoluciones
    incluirfactura($ar2,$ar8,$ar9,$ar11,$ar12,$ar13,$ar15,$ar201,$nalm,$fea,$d8,$d9,$d10,$nitf,$bsm,$mm,$an,$mesc);
    
    //if($mm<>$mesc){incluirdevolucion($ar2,$ar3,$ar3a,$ar4,$ar5,$ar8,$ar9,$ar10,$nalm,$fea,$nitf,$ar202,$mm,$an);}
    //if($mm==$mesc){incluirdevolucion($ar2,$ar3,$ar3a,$ar4,$ar5,$ar13,$ar12,$ar11,$nalm,$fea,$nitf,$ar202,$mm,$an);}
    //incluirdevolucion($ar2,$ar3,$ar3a,$ar4,$ar5,$ar8,$ar9,$ar10,$nalm,$fea,$nitf,$ar202,$mm,$an);
    
	actualiza_info_cliente($ar2,$nalm,$fea);

	pg_close($connection);
	pg_close($connection0);
	pg_close($connection2);
	pg_close($connection5);
?>

<?php
///
/// direcciones
function direccion($drc)
    {
    $drc=trim(strtoupper($drc));
    
    $niv=array("CALLE ","CLL ","CAL ");
    $drc=str_replace($niv,"CL ",$drc);
    
    $niv=array("CARRERA ","CAR ","CRR ","KR ","CRA ");
    $drc=str_replace($niv,"CR ",$drc);
    
    $niv=array("AVENIDA ","AVE ");
    $drc=str_replace($niv,"AV ",$drc);
    
    $niv=array("NUMERO ","NO ","NO. ");
    $drc=str_replace($niv,"# ",$drc);
    
    $niv=array("TRASVERSAL ","TRAN ");
    $drc=str_replace($niv,"TV ",$drc);
    return $drc;
    }
    
// auxiliar de cuentas contables
function tabaux($aux)
    {
    global $connection;
    
    $desa="";$cta="";
    $que = "select * from cbtab004 where f1=$aux";
    $res = pg_query($connection, $que);
    $rows= pg_num_rows($res);
    if($rows>0)
        {
        $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
        $desa= $row['f2'];
        $cta = $row['f3'];
        }
    return array($desa,$cta);
    }
    
// parametros generales de contabilidad
function parametroscontables()
    {
    global $connection0;
    
    $iva="";$rtf="";$rti="";$bsm="";$ivax="";
	$que = "select * from cbtab001";
	$res = @pg_query($connection0, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$iva= $row['f2'];
		$rtf= $row['f3'];
		$rti= $row['f4'];
		$bsm= $row['f8'];
		$ivax=1+($iva/100);
		}
    return array($iva,$rtf,$rti,$bsm,$ivax);
    }

// datos de quien esta trabajando
function usuario($c1)
    {
    global $connection5;
    
    $idg="";$nog="";
	$que = "select * from noem0001 where f1=$c1";
	$res = @pg_query($connection5, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$idg= $row['f2'];
		$nog= trim($row['f5'].' '.$row['f6']);
		}
    return array($idg,$nog);
    }
    
// datos de quien esta trabajando
function usuarioid($ide)
    {
    global $connection5;
    
    $idg="";$nog="";
	$que = "select * from noem0001 where f2='$ide'";
	$res = @pg_query($connection5, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$idg= $row['f2'];
		$nog= trim($row['f5'].' '.$row['f6']);
		}
    return array($idg,$nog);
    }
    
// datos de empleado retirado (ultimo codigo)
function empleadoretirado($cde)
    {
    global $connection5;

    $nit="";$nop="";$ciu="";$drc="";$tel="";
    $que = "select noem0000.* from nocodem1,noem0000 where nocodem1.f2=$cde and nocodem1.f1=noem0000.f1";
    $res = @pg_query($connection5, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $nit= $row['f1'];
        $nop= trim($row['f4']." ".$row['f5']." ".$row['f2']." ".$row['f3']);
        $ciu= $row['f7'];
        $drc= $row['f12'];
        $tel= $row['f15'];
        }
    
    return array($nit,$nop,$ciu,$drc,$tel);
    }
    
// nombre e identificacion CIO
function ciobasico($cio)
    {
    global $connection;
    
    $que = "select * from prv00001 where f1=$cio";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $nop= $row['f2'];
        $nit= $row['f3'];
        $dgv= $row['f4'];
        }
    return array($nop,$nit,$dgv);
    }

// nombre e identificacion CIO
function ciomedio($cio)
    {
    global $connection;
    
    $nop="";$nit="";$dgv="";$pai="";$dep="";$ciu="";$drv="";$tel="";$em1="";$em2="";$reg="";$tpp="";$tpd="";
    
	$que = "select * from prv00001 where f1=$cio";
	$res = pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$nop= $row['f2'];
		$nit= $row['f3'];
		$dgv= $row['f4'];
		$pai= $row['f5'];
		$dep= $row['f6'];
		$ciu= $row['f7'];
		$drc= $row['f8'];
		$tel= $row['f9'];
		$em1= $row['f11'];
		$em2= $row['f12'];
		$reg= $row['f18'];
		$tpp= $row['f23'];
		$tpd= $row['f32'];
		}
        
    return array($nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$reg,$tpp,$tpd);
    }
    
///
/// nombre e identificacion CIO
function cionit($nitp)
    {
    global $connection0;
    
    $cio=0;$nop="";$nit="";$dgv="";$pai="";$dep="";$ciu="";$drc="";$tel="";$em1="";$em2="";$pra="";$sga="";$prn="";$sgn="";$aut="";$reg="";$tpc="";$cel="";$tpd="";
    
    $que = "select * from prv00001 where f3='$nitp'";
    $res = pg_query($connection0, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $cio= $row['f1'];
		$nop= $row['f2'];
		$nit= $row['f3'];
		$dgv= $row['f4'];
		$pai= $row['f5'];
		$dep= $row['f6'];
		$ciu= $row['f7'];
		$drc= $row['f8'];
		$tel= $row['f9'];
		$em1= $row['f11'];
		$em2= $row['f12'];
		$pra= $row['f13'];
		$sga= $row['f14'];
		$prn= $row['f15'];
		$sgn= $row['f16'];
		$aut= $row['f17'];
		$reg= $row['f18'];
		$tpc= $row['f23'];
		$cel= $row['f28'];
		$tpd= $row['f32'];
		
        }
        
    return array($cio,$nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$pra,$sga,$prn,$sgn,$aut,$reg,$tpc,$cel,$tpd);
    }

///
/// base de clientes
function clientet($ide)
    {
    global $connection0;
    
    $tpi="";$nit="";$nop="";$pra="";$sga="";$prn="";$sgn="";$pai="";$dpt="";$ciu="";$dir="";$tel="";$em1="";$dgv="";
    
    $que = "select * from prv00012 where f3='$ide'";
    $res = @pg_query($connection0, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $tpi= $row['f2'];
        $nit= trim($row['f3']);
        $nop= trim($row['f4']);
        $pra= trim($row['f5']);
        $sga= trim($row['f6']);
        $prn= trim($row['f7']);
        $sgn= trim($row['f8']);
        $pai= trim($row['f9']);
        $dpt= trim($row['f10']);
        $ciu= trim($row['f11']);
        $dir= trim($row['f12']);
        $tel= trim($row['f13']);
        $em1= trim($row['f14']);
        $dgv= $row['f15'];
        
        if($tpi==13){$nop=trim($prn." ".$sgn." ".$pra." ".$sga);}
        }
    return array($tpi,$nit,$nop,$pra,$sga,$prn,$sgn,$pai,$dpt,$ciu,$dir,$tel,$em1,$dgv);
    }

    
// informacion para contabilizar un proveedor (notas)
function contabilizaproveedor($cio,$tpn)
    {
    global $connection;
    
    $tp=0;  // compras o devoluciones mcia
    $tp1=0; // proveedores mcia, mat/prima, otros
    $tp2=0; // iva - devolucion de iva
    $tp3=0; // retefuente mcias, mat/prima, otros
    $tp4=0; // reteiva
    $tp5=86;// reteica cuenta mayor (236801)
    //$tpn ==> (1-sobrante) (2-faltante) (3-devolucion)
    
	$que = "select * from prv00001 where f1=$cio";
	$res = @pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $rgm= $row['f18'];
        $prv= $row['f19'];
        $tip= $row['f20'];
        $esp= $row['f21'];
        $rtic=$row['f25'];
        $rtiv=$row['f26'];
		
        // proveedores
        if($prv=="S")
            {
            $tp1=10; // 220501
            $tp3=7;  // 2365400001
        
            if($rtic==0.00414){$tp5=195;}
            if($rtic==0.01104){$tp5=196;}
            if($rtic==0.00966){$tp5=197;}
            if($rtic==0.0138) {$tp5=198;}
            
            if($tpn==1)
                {
                if($rgm=="C")
                    {
                    $tp =1; // 14350100010001 (59 para notas sobrantes)
                    $tp2=4; // 2408010001 
                    if($rtiv==15){$tp4=301;}// 2367050004
                    }
                if($rgm=="S")
                    {
                    $tp =222; // 14350100010002
                    $tp2=251; // 2408030001
                    $tp4=298; // 2367020005
                    }
                }
                
            if($tpn==2 or $tpn==3)
                {
                if($rgm=="C")
                    {
                    $tp =14;  // 14350200010001 (14 para notas faltantes y devoluciones)
                    $tp2=244; // 24080100500001
                    if($rtiv==15){$tp4=301;}// 2367050004
                    }
                if($rgm=="S")
                    {
                    $tp =224; // 14350200010002
                    $tp2=248; // 24080100500005
                    $tp4=298; // 2367020005
                    }
                }
            }
            
        // tipografia    
        if($tip=="S" and $esp=="N")
            {
            $tp1=11; // 220502
            $tp3=8;  // 2365400002
            
            if($rtic==0.00414){$tp5=199;}
            if($rtic==0.01104){$tp5=200;}
            if($rtic==0.00966){$tp5=201;}
            if($rtic==0.0138) {$tp5=202;}
                
            if($tpn==1)
                {
                if($rgm=="C")
                    {
                    $tp =3; // 1405010001
                    $tp2=5; // 2408010002
                    if($rtiv==15){$tp4=302;}// 2367050005
                    }
                if($rgm=="S")
                    {
                    $tp =223; // 1405010002
                    $tp2=252; // 2408030002
                    $tp4=299; // 2367020006
                    }
                }
                
            if($tpn==2 or $tpn==3)
                {
                if($rgm=="C")
                    {
                    $tp =15;  // 1405020001
                    $tp2=342; // 24080200500003
                    if($rtiv==15){$tp4=302;}// 2367050005
                    }
                if($rgm=="S")
                    {
                    $tp =225; // 1405020002
                    $tp2=250; // 24080100500006
                    $tp4=299; // 2367020006
                    }
                }
            }
            
        // otros proveedores
        if($esp=="S")
            {
            $tp1=12; // 220503
            $tp3=9;  // 2365400003
            
            if($rtic==0.00414){$tp5=203;}
            if($rtic==0.01104){$tp5=204;}
            if($rtic==0.00966){$tp5=205;}
            if($rtic==0.0138) {$tp5=206;}
            if($rtic==0.0069) {$tp5=257;}
                
            if($tpn==1 and $esp=="S")
                {
                if($rgm=="C")
                    {
                    $tp =1; // 14350100010001
                    $tp2=5; // 2408010003  ///// cuenta no existe en auxiliares
                    if($rtiv==15){$tp4=303;}// 2367050006
                    }
                if($rgm=="S")
                    {
                    $tp =223; // 1405010002
                    $tp2=252; // 2408030002
                    $tp4=299; // 2367020006
                    }
                }

            if(($tpn==2 or $tpn==3) and $esp=="S")
                {
                if($rgm=="C")
                    {
                    $tp =14; // 14350200010001
                    $tp2=5 ; // 2408010003  ///// cuenta no existe en auxiliares
                    if($rtiv==15){$tp4=303;}// 2367050006
                    }
                if($rgm=="S")
                    {
                    $tp =225; // 1405020002
                    $tp2=252; // 2408030002
                    $tp4=299; // 2367020006
                    }
                }
            }
    
        return array($tp,$tp1,$tp2,$tp3,$tp4,$tp5);
        }
    }
    
// informacion para contabilizar un pago proveedor facturas
function contabilizaproveedorfact($cio)
    {
    global $connection;
    
    $tp0=0; // compras mcia, mat/prima, otros
    $tp1=0; // proveedores mcia, mat/prima, otros
    $tp2=0; // iva - devolucion de iva
    $tp3=0; // retefuente mcias, mat/prima, otros
    $tp4=0; // reteiva
    $tp5=86; // reteica
    
	$que = "select * from prv00001 where f1=$cio";
	$res = @pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $rgm= $row['f18'];
        $prv= $row['f19'];
        $tip= $row['f20'];
        $esp= $row['f21'];
        $rtic=$row['f25'];
        $rtiv=$row['f26'];
		
        // proveedores
        if($prv=="S")
            {
            $tp0=1;    // 14350100010001
            $tp1=10;   // 220501
            $tp2=4;    // 2408010001
            $tp3=7;    // 2365400001
            $tp4=301;  // 2367050004
            $tp5=86;
        
            if($rtic==0.00414){$tp5=195;} // 2368010001
            if($rtic==0.01104){$tp5=196;} // 2368010002
            if($rtic==0.00966){$tp5=197;} // 2368010003
            if($rtic==0.0138) {$tp5=198;} // 2368010004
            
            if($rgm=="S"){$tp0=222;} // 14350100010002
            }
            
        // materias primas y tipografia    
        if($tip=="S" and $esp=="N")
            {
            $tp0=3;   // 1405010001
            $tp1=11;  // 220502
            $tp2=5;   // 2408010002
            $tp3=8;   // 2365400002
            $tp4=302; // 2367050005
            $tp5=103; // 236802
            
            if($rtic==0.00414){$tp5=199;} // 2368020001
            if($rtic==0.01104){$tp5=200;} // 2368020002
            if($rtic==0.00966){$tp5=201;} // 2368020003
            if($rtic==0.0138) {$tp5=202;} // 2368020004
            
            if($rgm=="S"){$tp0=223;} // 1405010002
            }
            
        // otros proveedores
        if($esp=="S")
            {
            $tp0=2;   // 1435010002
            $tp1=12;  // 220503
            $tp2=52;  // 5215700001
            if($cio==963) {$tp2=267;} // Telesentinel
            if($cio==1333){$tp2=256;} // Cointelco
            $tp3=53;  // 236525
            $tp4=303; // 2367050006
            $tp5=104; // 236803
            
            if($rtic==0.00414){$tp5=203;} // 2368030001
            if($rtic==0.01104){$tp5=204;} // 2368030002
            if($rtic==0.00966){$tp5=205;} // 2368030003
            if($rtic==0.0138) {$tp5=206;} // 2368030004
            if($rtic==0.0069) {$tp5=257;} // 2368030007
            }
    
        return array($tp1,$tp2,$tp3,$tp4,$tp5,$tp0);
        }
    }
    
// elimina duplicidad de pedidos para enviar al sistema anterior (dos)
function borrarduppedido($ped)
    {
    global $connection6;
    
    $que = "BEGIN";
    $res = pg_query($connection6, $que);

        $ar2 ="/Info/Yaz/Implanos/p1newold.csv"; // Pedido actualizado
        $ar2a="/Info/Yaz/Implanos/p1newoldx.csv"; // Pedido actualizado
        $ar3="/Info/Yaz/Implanos/p2newold.csv"; // Contenido de Pedido Actualizado
        $ar3a="/Info/Yaz/Implanos/p2newoldx.csv"; // Contenido de Pedido Actualizado
                
        // verifica que no exista informacion del pedido en los archivos a exportar
        // si encuentra el pedido lo borra (para no dejar mas de una vez la informacion de un pedido)
        $fptemp = fopen($ar2a, "a+"); 
        if (($handle = fopen($ar2, "r")) !== FALSE) 
            {
            while (($data= fgetcsv($handle)) == true) 
                {
                if ($ped!=$data[0] )
                    {
                    fputcsv($fptemp, $data);
                    }
                }
            fclose($handle);
            fclose($fptemp); 
            unlink($ar2); 
            rename($ar2a,$ar2);
            }
        
        $fptemp = fopen($ar3a, "a+"); 
        if (($handle = fopen($ar3, "r")) !== FALSE) 
            {
            while (($data= fgetcsv($handle)) == true) 
                {
                if ($ped!=$data[1] )
                    {
                    fputcsv($fptemp, $data);
                    }
                }
            fclose($handle);
            fclose($fptemp); 
            unlink($ar3); 
            rename($ar3a,$ar3);
            }
            
    $que = ($ind==0)?"COMMIT":"ROLLBACK";
    $res = pg_query($connection6, $que);
    }
    
// graba informacion de pedido a exportar
function exportapedido($ped)
    {
    global $connection4;
    
	$fea=date('Y-m-d');$pfc="N";
    $ar2 ="/Info/Yaz/Implanos/p1newold.csv"; // Pedido actualizado
    $ar3="/Info/Yaz/Implanos/p2newold.csv"; // Contenido de Pedido Actualizado
	
    $que2 = "select * from ped00002 where f2=$ped and f12!='S'";
    $res2 = @pg_query($connection4, $que2);
    $rows2= @pg_num_rows($res2);
    if($rows2==0)
        {
        $pfc="S";
        $que3= "update ped00001 set f12='$pfc' where f1=$d3"; // Pedido facturado completamente
        $res3= @pg_query($connection4, $que3);
        }
	
    $que = "BEGIN";
    $res = pg_query($connection4, $que);

        $tmp = $ped.",".$fea.",".$pfc.","."a,"."\n";
        $h = fopen ($ar2,"a");
        fwrite($h,$tmp);
        fclose($h);

        $que1 = "select * from ped00002 where f2=$ped order by f1";
        $res1 = @pg_query($connection4, $que1);
        $rows1= @pg_num_rows($res1);
        if($rows1>0)
            {
            for($i=0;$i<$rows1;$i++)
                {
                $row1= pg_fetch_array($res1, $i, PGSQL_ASSOC);
                $x1 = $row1['f1'];$x2 = $row1['f2'];$x3 = $row1['f3'];$x4=trim($row1['f4']);$x5=trim($row1['f5']);$x6=$row1['f6'];
                $x7 = $row1['f7']+0;
                $x8 = $row1['f8']+0;
                $x9 = $row1['f9'];$x10= $row1['f10'];$x11= $row1['f11'];$x12= $row1['f12'];
                $x13 = $row1['f13'];$x14= $row1['f14'];$x15= $row1['f15'];$x16= $row1['f16'];$x17= $row1['f17'];$x18= $row1['f18'];
                $x19 = $row1['f19'];$x20= $row1['f20'];$x21= $row1['f21'];$x22= $row1['f22'];$x23= $row1['f23'];$x24= $row1['f24'];$x25= $row1['f25'];$x26= $row1['f26'];
        
                $tmp = $x1.",".$x2.",".$x3.",".$x4.",".$x5.",".$x6.",".$x7.",".$x8.",".$x9.",".$x10.",".$x11.",".$x12.",".$x13.",".$x14.",".$x15.",".$x16.",".$x17.",".$x18.",".$x19.",".$x20.",".$x21.",".$x22.",".$x23.",".$x24.",".$x25.",".$x26.","."a,"."\n";
                $h = fopen ($ar3,"a");
                fwrite($h,$tmp);
                fclose($h);
                }
            }
        
        $bat="chmod 777 ".$ar2;
        exec($bat);
            
        $bat="chmod 777 ".$ar3;
        exec($bat);
        
    $que = ($ind==0)?"COMMIT":"ROLLBACK";
    $res = pg_query($connection4, $que);
    }
    
function estadocuentaprovfact($arx,$cio,$tpc)
    {
    global $connection;
    
    $t1=0;$q1="";$q2="";
    if($tpc==0){$q1=" and f16!='Y' and f7 is not null and f17!='P' and f17!='D' and f17!='Y'";$q2="and f2=$cio";}
    if($tpc==1){$q1=" and f17='A'";$q2="and f2=$cio";}
    if($tpc==2){$q1=" and f16!='Y' and f7 is null and f17!='P' and f17!='D' and f17!='Y'";$q2="and f2=$cio";}
    if($tpc==3){$q1=" and f18!='Y' and f7 is not null and f20!='P' and f20!='D'";$q2="and f3=$cio";}
    if($tpc==4){$q1=" and f20='A'";$q2="and f3=$cio";}
    
	$que = "select * from $arx where f1>0 $q2 $q1";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        for ($i=0; $i<$rows; $i++)
            {
            $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
            $x9 = $row['f9'];
            $x10= $row['f10'];
            $x11= $row['f11'];
            $x12= $row['f12'];
            $x13= $row['f13'];
            $x14= $row['f14'];
            
            if($tpc<=2)
                {
                $x9=round($x9/(1+($x11/100)));
                if($x11<>0){$x11=round($x9*($x11/100));}
                if($x12<>0){$x12=round($x9*($x12/100));}
                if($x14<>0){$x14=round($x11*($x14/100));}
                if($x13<>0){$x13=round($x9*$x13);}
                $t1=$t1+($x9+$x11-$x12-$x14-$x13);
                }
            if($tpc==3 or $tpc==4)
                {
                $x10=round($x10/(1+($x11/100)));
                if($x11<>0){$x11=round($x10*($x11/100));}
                if($x12<>0){$x12=round($x10*($x12/100));}
                if($x13<>0){$x13=round($x11*($x13/100));}
                if($x14<>0){$x14=round($x10*$x14);}
                $t1=$t1+($x10+$x11-$x12-$x14-$x13);
                }
            }
        }
        
    return $t1;
    }
    
function estadocuentaprovtela($arx,$ary,$cio,$tpc)
    {
    global $connection;
    
    $t2=0;
    $que = "select sum($arx.f5+$arx.f6-$arx.f7-$arx.f8-$arx.f9) as f1 from $arx,$ary where $arx.f3=$cio and $arx.f1=$ary.f4 and $ary.f3=$tpc and $ary.f5='A'";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t2 = round($row['f1']);
        }
    
    return $t2;
    }
    
function estadocuentaprovtipo($arx,$ary,$cio,$tpc)
    {
    global $connection;
    
    $t5=0;
    $que = "select sum($arx.f6+$arx.f7-$arx.f8-$arx.f9) as f1 from $arx,$ary where $arx.f3=$cio and $arx.f1=$ary.f4 and $ary.f3=$tpc and $ary.f5='A'";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t5 = round($row['f1']);
        }
    
    return $t5;
    }
    
function estadocuentaprovnt($arx,$ary,$cio,$tpc)
    {
    global $connection;
    
    $t3=0;
    $que = "select sum($arx.f5) as f1 from $arx,$ary where $arx.f2=$cio and $arx.f6!='S' and $arx.f1=$ary.f4 and $ary.f3=$tpc and $ary.f5='A'";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t3 = round($row['f1']);
        }
    
    return $t3;
    }
    
function estadocuentaprov($cio)
    {
    global $connection,$connection10;
    
    $t2=0;$t3=0;$t4=0;$t5=0;
			
    $que = "select sum(f5+f6-f7-f8-f9) as f1 from facvario where f3=$cio and f11 is null";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t2 = round($row['f1'],0);
        }
        
    $que = "select sum(f6+f7-f8-f9) as f1 from tipograf where f3=$cio and f11 is null";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t5 = $row['f1'];
        }
        
    $que = "select sum(f5) as f5 from cbct0008 where f2=$cio and f6!='S' and f7 is null";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t3 = $row['f5'];
        }
				
    $que = "select sum(f5) as f5 from cbct0009 where f2=$cio and f6!='S' and f7 is null";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $t4 = $row['f5'];
        }
        
    //$sld=$t1-$t2-$t5-$t3+$t4;
    return array($t2,$t3,$t4,$t5);
    }
    
function tiponota($tpn)
    {
    if($tpn==1){$tpn="SOBRANTE";}
    if($tpn==2){$tpn="FALTANTE";}
    if($tpn==3){$tpn="DEVOLUCION";}
    if($tpn==4){$tpn="DESCUENTO COMERCIAL COMPLETO";}
    if($tpn==5){$tpn="DESCUENTO COMERCIAL SIMPLE";}
    if($tpn==6){$tpn="REINTEGRO DE TELAS";}
    if($tpn==7){$tpn="GASTOS VARIOS";}
    if($tpn==8){$tpn="POR CUENTA CONTABLE (AUXILIAR)";}
    if($tpn==9){$tpn="CREDITO DIFERENCIA EN PRECIOS";}
    if($tpn==10){$tpn="DEBITO DIFERENCIA EN PRECIOS";}
    if($tpn==11){$tpn="ANULACION DE FACTURAS";}
    if($tpn==12){$tpn="ANULACION NOTA CREDITO ELECTRONICA";}
    
    return $tpn;
    }
    
function grabamvtocontable($ar0,$x2,$x3,$x4,$x5,$x6,$x7,$x8,$x9,$x10,$x11,$x12,$x13,$x14,$x15)
    {
    global $connection;
    
    $ind=0;
    $que = "BEGIN";
    $res = pg_query($connection, $que);
    
        $que1= "insert into $ar0 values (default,'$x2','$x3','$x4',$x5,$x6,$x7,$x8,$x9,$x10,$x11,$x12,'$x13','$x14',$x15)";
        $res1= pg_query($connection, $que1) or die("Error grave en insercion de movimiento ".$que1);
        if(!$res1){$ind=1;}
        
    $que = ($ind==0)?"COMMIT":"ROLLBACK";
    $res = pg_query($connection, $que);
    }
    
function grabamvtonota($ar0,$x2,$x3,$x4,$x5,$x6,$x7,$x8,$x9,$x10,$x11,$x12,$x13)
    {
    global $connection;
    
    $ind=0;
    $que = "BEGIN";
    $res = pg_query($connection, $que);
    
        $que1= "insert into $ar0 values(default,'$x2',$x3,$x4,$x5,'$x6',$x7,'$x8',$x9,'$x10',$x11,'$x12',$x13)";
        $res1= pg_query($connection, $que1) or die("Error grave en insercion de registro en nota ".$ar0." ".$que1);
        if(!$res1){$ind=1;}
        
    $que = ($ind==0)?"COMMIT":"ROLLBACK";
    $res = pg_query($connection, $que);
    }
?>

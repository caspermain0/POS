<?
	include ('../pos/posx000a.php');
	
	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=132";
	$sg=1;
	$tit1="ACTUALIZA RESOLUCIONES DIAN PUNTOS DE VENTA";
	$caj="";
	$ar1="pvct0005";
	$an=date('Y');$me=date('m');$di=date('d');
	
	// usuario
/*	$que = "select * from control0 where f1=$c1";
	$res = pg_query($connection1, $que);
	$row = pg_fetch_array($res, 0, PGSQL_ASSOC);
	$usu = $row['f3'];
*/	
	//
	$d1 = recogeDato('d1');
	$d2 = recogeDato('d2');
	$d3 = recogeDato('d3');
	$d4 = recogeDato('d4');
	$d5 = strtoupper(recogeDato('d5'));
	$d6 = recogeDato('d6');
	$d7 = recogeDato('d7');
	$d8 = recogeDato('d8');
	$d9 = strtoupper(recogeDato('d9'));
	$d10= recogeDato('d10');
	$dx = recogeDato('dx');
	$algunerror = FALSE;
	$d1=$nalm;
	
    $vag1="&d1=$d1&d2=$d2&d10=$d10";
	$error_d1 = "";
	$error_d2 = "";
	$error_d3 = "";
	$error_d4 = "";
	$error_d5 = "";
	$error_d6 = "";
	$error_d7 = "";
	$error_d8 = "";
	$error_d9 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	// ultima caja generada para un almacen determinado $d1
    if($d1>0)
        {
        $que = "select f2 from $ar1 where f9=$d1 group by f2 order by f2 desc limit 1;";
        $res = @pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
            $caj= $row['f2'];
            }
        }
                    
	$ind=0;
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
    if($bot=="ACEPTAR")
        {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
            {
            if($op==1)
                {
                if($d2<>0)
                    {
                    if($d2<1 or $d2>$caj)
                        {
                        $algunerror = TRUE;$error_d2 = $error_rq;$ind=1;
                        $tie="EL NUMERO DE CAJA (".$d2.") NO ES VALIDO, POR FAVOR REVISAR!";
                        }
                    }
                else
                    {$d2=$caj+1;}
                }
            if($op==2)
                {
                if(strlen($d3<14))
                    {
                    $algunerror = TRUE;$error_d3 = $error_rq;$ind=1;
                    $tie="EL NUMERO DE RESOLUCION DEBE CONTENER MINIMO 14 CARACTERES, POR FAVOR REVISAR!";
                    }
                if($ind==0 and strlen($d4==0))
                    {
                    $algunerror = TRUE;$error_d4 = $error_rq;$ind=1;
                    $tie="NO HA SELECCIONADO UNA FECHA VALIDA, POR FAVOR REVISAR!";
                    }
                if($ind==0)
                    {
                    $aa=substr($d4,0,4);$mm=substr($d4,4,2);$dd=substr($d4,6,2);
                    if($aa<$an-1 or $aa>$an or $mm<1 or $mm>12 or $dd<1 or $dd>31)
                        {
                        $algunerror = TRUE;$error_d4 = $error_rq;$ind=1;
                        $tie="LA FECHA NO ES VALIDA, POR FAVOR REVISAR!";
                        }
                    }
                if($ind==0 and strlen($d5)<3)
                    {
                    $algunerror = TRUE;$error_d5 = $error_rq;$ind=1;
                    $tie="LA LONGUITUD DEL PREFIJO DEBE SER DE 3 CARACTERES (".$d5."), POR FAVOR REVISAR!";
                    }
                if($ind==0 and $d6<1)
                    {
                    $algunerror = TRUE;$error_d6 = $error_rq;$ind=1;
                    $tie="EL CONSECUTIVO INICIAL DEBE SER MINIMO 1, POR FAVOR REVISAR!";
                    }
                if($ind==0 and $d7<$d6)
                    {
                    $algunerror = TRUE;$error_d7 = $error_rq;$ind=1;
                    $tie="EL CONSECUTIVO FINAL DEBE SER SUPERIOR AL CONSECUTIVO INICIAL, POR FAVOR REVISAR!";
                    }
                if($ind==0 and $d8<1)
                    {
                    $algunerror = TRUE;$error_d8 = $error_rq;$ind=1;
                    $tie="LA VIGENCIA (EN MESES) NO PUEDE SER INFERIOR A UN MES, POR FAVOR REVISAR!";
                    }
                if($ind==0 and strlen($d9)<5)
                    {
                    $algunerror = TRUE;$error_d9 = $error_rq;$ind=1;
                    $tie="LA IDENTIFICACION DEL ESTABLECIMIENTO DEBE CONTENER MINIMO 5 CARACTERES, POR FAVOR REVISAR!";
                    }
                }
            if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
            if(!$algunerror)
                {
                if($op==2)
                    {
                    $aa=substr($d4,0,4);$mm=substr($d4,4,2);$dd=substr($d4,6,2);
                    $d4=$aa."-".$mm."-".$dd;
                    $d6=ceros($d6,8);
                    $d7=ceros($d7,8);
                    $d8=strtotime('+'.$d8.' month',strtotime($d4)) ;
                    $d8=date('Y-m-d', $d8);
                    
                    if($d2<=$caj and $d10==1)
                        {
                        $que = "update $ar1 set f1='$d3',f3='$d4',f4='$d5',f5='$d6',f6='$d7',f7='$d8',f8='$d9' where f2=$d2 and f9=$d1 and f10='t';";
                        $res = @pg_query($connection, $que);
                        }
                    else
                        {
                        if($d2<=$caj and $d10==2)
                            {
                            $que = "update $ar1 set f10='f' where f2=$d2 and f9=$d1 and f10='t';";
                            $res = @pg_query($connection, $que);
                            }
                        $que = "insert into $ar1 values ('$d3',$d2,'$d4','$d5','$d6','$d7','$d8','$d9',$d1,'t');";
                        $res = @pg_query($connection, $que);
                        }
                    $op=3;
                    
                    }
                if($op==1){$op=2;}
                if($op==3){$op=1;$d2="";$d3="";$d4="";$d5="";$d6="";$d7="";$d8="";$d9="";}
                }
            }
        }
        
    if($bot=="REGRESAR"){$bot="";}
    
    if($op==2)
        {
        $ltr="";$est="";
        if($d1==2){$ltr="B";$est="CARRERA 7 No 12 - 80";}
        if($d1==3){$ltr="C";$est="CALLE 53 No 27A - 06";}
        if($d1==4){$ltr="D";$est="CARRERA 19 No 17 - 45 SUR";}
        if($d1==5){$ltr="E";$est="CARRERA 7 No 21 - 37";}
        if($d1==6){$ltr="F";$est="CALLE 72 No 75 - 89";}
        if($d1==7){$ltr="G";$est="CARRERA 13 No 62 - 02";}
        if($d1==8){$ltr="H";$est="CALLE 60 No 9A - 61";}
        if($d1==9){$ltr="I";$est="CARRERA 78B No 36 - 76";}
        if($d1==10){$ltr="J";$est="AV CALLE 68 No 69 - 05";}
        if($d1==11){$ltr="K";$est="TV 91 135 32";}
        if($d1==12){$ltr="L";$est="CARRERA 19 No 16 - 37 SUR";}
        if($d1==13){$ltr="M";$est="CARRERA 100 No 20 - 25";}
        if($d5==""){$d5=$ltr.ceros($d2,2);}
        if($d8==""){$d8=6;}
        if($d9==""){$d9=$est;}
        
        if($d2<=$caj and $d10==1 and $d3=="")
            {
            $que = "select * from $ar1 where f2=$d2 and f9=$d1 and f10='t';";
            $res = @pg_query($connection, $que);
            $rows= @pg_num_rows($res);
            if($rows>0)
                {
                $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                $d3 = $row['f1'];
                $d4 = $row['f3'];
                $d5 = $row['f4'];
                $d6 = $row['f5'];
                $d7 = $row['f6'];
                $d8 = $row['f7'];
                $d9 = $row['f8'];
                
                $fei=new DateTime($d4);
                $fef=new DateTime($d8);
                $dif=$fei->diff($fef);
                $d8=($dif->y * 12 ) + $dif->m;
                
                $aa=substr($d4,0,4);$mm=substr($d4,5,2);$dd=substr($d4,8,2);
                $d4=$mm."/".$dd."/".$aa;
                }
            }
        }
		
			
	$nopc=$sopc;
	include ('../pos/posx000b.php');
	
	if(acceso1($nopc,$c1))
		{
		if($op>=1 and $op<999 and ($c1==681 or $c1==263 or $c1==811 or $c1==1183))
			{
			echo "<div id=contenido>";
				include('../pos/posx0132a.php');
			echo "</div>";
			}
		}
	else
		{
		echo "<div id=contenido>";
			impdat("NO TIENE ACCESO A ESTE MODULO",2,1);
		echo "</div>";
		}
		
	include('../pos/posx0001.php');
?>

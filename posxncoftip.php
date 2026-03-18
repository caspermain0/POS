<?
    include ('../pos/posx000a.php');
	include ('../pos/funcion02.php');
	include ('genct000.php');
    $sid=$_GET["sid"];
    session_id($sid);
    session_start();
    $c3=$_SESSION["c3"];
    $user=user($c3);

?>
<style>
body{
    background-color:white;
    height:100%;
    width:99%;
}
#container {
    width: 100%;
    height: 100%;
    background-color: #D5D3D3;
    margin: auto;
}
#header{
    width: 100%;
    height: 10%;
    border:1px solid black;
}
#first {
    width: 25%;
    height: 90%;
    float: left;
}
#above_first{
    width: 100%;
    height: 50%;
    float: left;
}
#below_first{
    width:100%;
    height: 50%;
    float: left;
    background-color: #D5D3D3;
    overflow: scroll;
}
#second {
    width: 75%;
    height: 90%;
    float: left;
    overflow: scroll;
}

</style>
<?
	
	$vag="sid=$sid";

    $d1=recogeDato('d1');//CATEGORIA A PEDIR (Aviso, Talla, Consumible)
    $x=recogeDato('d1');//ARTÍCULO A PEDIR Y HABILITA CANTIDADES EN TALLAS Y AVISOS
    $d2=recogeDato('d2');//SECCIÓN (si es aviso) || TIPO TALLA (si es una talla) || CANTIDAD (si es papel,colbon...)
    $d3=recogeDato('d3');//TIPO AVISO || NÚMERO TALLA
    $d4=recogeDato('d4');//CANTIDAD AVISO O TALLA
    $d10=recogeDato('d10');//CANTIDAD MODIFICADA EN LA TABLA TEMPORAL
    $dx=recogeDato('dx');//DIFERENCIADOR ENTRE AVISO,TALLA u OTROS
    $sc=recogeDato('sc');//CONSECUTIVO DEL ÍTEM EN LA TABLA TEMPORAL
//     $ird=recogeDato('ird');//ÍNDICE PARA RECIBIR O VER PEDIDOS EN EL ALMACÉN
    $unidad=recogeDato('uni');//UNIDADES DE MEDIDA-->CONSUMIBLES
    $num_ped=recogeDato('num_ped');//NUMERO DE PEDIDO A SER MOSTRADO EN EL ALMACEN
    $nov=recogeDato('nov');//NOVEDADES E LOS ITEMS
    $csc=recogeDato('csc');//CONSECUTIVO DEL ITEM DENTRO DEL PEDIDO
    $ird=recogeDato('ird');
    $irdc=recogeDato('irdc');
    $alm=recogeDato('alm');
    $crt=recogeDato('ctr');
    
    $tit1="QU&Eacute; ART&Iacute;CULO EST&Aacute; BUSCANDO?";
	$tit2="PEDIDO TEMPORAL SIN ENVIAR A TIPOGRAF&Iacute;A";
	$tit3="PEDIDOS REALIZADOS POR EL ALMAC&Eacute;N";
	$tit4="EST&Aacute; VIENDO LA INFORMACI&Oacute;N DETALLADA DEl PEDIDO ".$num_ped;
	$tit5="EST&Aacute; RECIBIENDO EL PEDIDO ".$num_ped;
	$tit6="ART&Iacute;CULOS DENTRO DEL PEDIDO ACTUAL";
    
	$articulo=array(1=>'AVISOS',2=>'TALLAS',3=>'ROLLO PAPEL BOND',4=>'ROLLO CARTULINA',5=>'NYLON',6=>'COLBON',7=>'CARTULINA AMARILLA',8=>'INVENTARIO-EMILIANOS',9=>'INVENTARIO-PAPELETAS');
	$sub_art1=array(1=>'EMILIANOS',2=>'TARIMA',3=>'CUADRADOS',4=>'BRASIER',5=>'PRECIOS PRENDA',6=>'PRECIOS CALZADO',7=>'MEDIAS');
	
	
//----------------------------FUNCIONES----------------//
function sendmail2($recipient, $subject, $message, $attachment = '',$html)
    {
    require_once "Mail.php";
    require_once "Mail/mime.php";
    $from = "ALMACÉN 02 <only02@almacenesonly.com>";
    $host = "mail.almacenesonly.com";
    $port = "25";
    $username = "only02";
    $password = "3107777";

    $headers = array ('From' => $from, 'To' => $recipient, 'Subject' => $subject);
    
    if ($attachment != '') 
        {
        $crlf = "\n";
        $mime = new Mail_mime($crlf);
        $mime->setTXTBody($message);
        $mime->setHTMLBody($html);
        $mime->addAttachment($attachment,'application/zip');
        
        $body = $mime->get();
        $headers = $mime->headers($headers);
        }
    else {$body = $message;}

    $smtp = Mail::factory('smtp',
    array ('host' => $host,
        'port' => $port,
        'auth' => true,
        'username' => $username,
        'password' => $password));

    $smtp->send($recipient, $headers, $body);
    }

    $hos_ofi="192.168.1.1";
    $dbn_ofi="ped";
    $use_ofi="postgres";
    $pas_ofi="postgres";
    $conectaped = @pg_connect ("host=$hos_ofi dbname=$dbn_ofi user=$use_ofi password=$pas_ofi");
    
    if (!$conectaped)
        {
        $tie="NO TIENE CONEXION CON EL SERVIDOR PRINCIPAL. REVISE QUE EL SERVIDOR TENGA COMUNICACION CON LA OFICINA, SI NO POR FAVOR CONTACTESE CON SISTEMAS.";
        $indp=1;
        }
    else
        {
        if($bot=="SALIR")
            {
            $sg=0;$tmp = "posx0000.php?$vag&alm=$alm";
            $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
            $op=999;$bot="";
            }
        
        if ($bot=='REGRESAR')
            {
            if ($op==3 and $ird==3 and $irdc==''){$ird='';}
            if ($op==3 and $ird!=3){$ird='';}
            if ($op==3 and $irdc==998){$num_ped=0;$ird='';}
            if ($op==1 and $irdc==998){}
            }
            
        if ($bot=='ATRAS')
            {
            if ($op==1 and $ird==2){$ird=1;}
            }
            

        if ($bot=='ACTUALIZAR')
            {
            if ($d10=='' or $d10==0)
                {
                $tie="NO PUEDE DEJAR LA CANTIDAD DEL ARTICULO NULA";$ind=1;
                }
            else
                {
                $d10.=" ".$unidad;
                
                $que="update tmptipo".$c1." set f5='$d10' where f1=$sc";
                $res=@pg_query($connection,$que);
                if($res){$tie="EL ARTICULO FUE ACTUALIZADO CORRECTAMENTE";}
                $ird=1;
                }
                
            if($ind==1)
                {
                ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                $tmp = "posxncoftip.php?$vag&op=1&ird=$ird&d10=$d10&sc=$sc&uni=$unidad"; 
                $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                }
                else
                {
                ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                $tmp = "posxncoftip.php?$vag&op=1&ird=$ird&alm=$alm"; 
                $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                }
            }
        
        if ($bot=='ACEPTAR')
            {
            if ($op==3)//ACTUALIZA ESTADO DEL PEDIDO DESDE EL ALMACÉN
                {
                $k=0;

                if(!$conectaped)
                    {
                    $t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE SU CONEXINO Y VUELVA A INGRESAR";
                    impmess($t,3);
                    exit();
                    }
                    
                for ($x=0;$x<count($csc);$x++)
                    {
                    $csc_ped=$csc[$x];
                    $nov_ped=$nov[$x];

                    if ($nov_ped=='')
                        { 
                        $tie="LA NOVEDAD NO HA SIDO SELECCIONADA";$ind=1;
                        }
                    else
                        {
                        $que12="update det_ped_tipo set f7='$nov_ped' where f1=$csc_ped";
                        $res12=@pg_query($conectaped,$que12);
                        if ($nov_ped=='SN'){$k+=1;}
                        }
                    }
                if (count($csc)==$k)//PEDIDO SIN NOVEDADES
                    {
                    $estado=2;
                    $que13="update ped_tipo set f5=$estado where f1=$num_ped";
                    $res13=@pg_query($conectaped,$que13);
                    }
                else if (count($csc)>$k and $ind!=1)
                    {
                    $estado=3;
                    $que13="update ped_tipo set f5=$estado where f1=$num_ped";
                    $res13=@pg_query($conectaped,$que13);
                    }
                        
                if($ind==1)
                    {
                    ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                    $tmp = "posxncoftip.php?$vag&op=3&ird=$ird&num_ped=$num_ped&nalm=$alm&cantidad_ped=$cantidad_ped&alm=$alm";
                    }
                    else
                    {
                    $tmp = "posxncoftip.php?$vag&op=3&alm=$alm";
                    $ird='';
                    }
                    $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                }
            }
                
        if ($bot=='INCLUIR')
            {//ENVIA EL PEDIDO DE LA TABLA TEMPORAL AL SERVIDOR PARA SER RECIBIDO POR TIPOGRAFÍA
            $que="create table tmptipo".$c1." (f1 serial primary key, f2 varchar(35), f3 varchar(35),f4 text,f5 varchar(35))";
            $res = @pg_query($connection, $que);
            
            if (($d1>=3 and $d2=='') or ($d1<3 and $d4==''))
                {
                $tie="LA CANTIDAD NO HA SIDO DILIGENCIADA POR EL USUARIO";$ind=1;
                }
            else
                {
                if ($d1>=3 and $d1<=7)
                    {
                    $que = "select * from otros_tipo where f4='".strtolower($articulo[$x])."'";
                    $res = @pg_query($conectaped, $que);
                    $row = pg_fetch_array($res,0, PGSQL_ASSOC);
                    $unidad=$row['f6'];

                    $art_f=$articulo[$x];
                    $x=3;
                    $que1="insert into tmptipo".$c1." values (default,'$x','Consumibles Tipograf&iacute;a','$art_f','".$d2." ".$unidad."')";
                    $res1 = @pg_query($connection, $que1);
                    $x='';
                    $ind=0;
                    }
                else if ($d1==8 or $d1==9)
                    {
                    $que = "select * from otros_tipo where f4='".strtolower($articulo[$x])."'";
                    $res = @pg_query($conectaped, $que);
                    $row = pg_fetch_array($res,0, PGSQL_ASSOC);
                    $unidad=$row['f6'];
                    
                    $art_f=$articulo[$x];
                    $x=3;
                    $que1="insert into tmptipo".$c1." values (default,'$x','Consumibles Tipograf&iacute;a','$art_f','".$d2." ".$unidad."')";
                    $res1 = @pg_query($connection, $que1);
                    $x='';
                    $ind=0;
                    }
                else
                    {
                    $art_keys=array_keys($d4);
                    
                    for ($k=0;$k<count($art_keys);$k++)
                        {
                        
                        $key=$art_keys[$k];
                        
                        if ($d4[$key]!=0)
                            {
                            
                            $d4_f=$d4[$key];

                            if ($d3=='' and $d1==1)
                                {
                                $que="select * from aviso_tipo where f1=$key";
                                $res=pg_query($conectaped,$que);
                                $row=pg_fetch_array($res,0,PGSQL_ASSOC);
                                $d3=$row['f4'];
                                $d2=$row['f5'];
                                }

                            if ($d3=='' and $d1==2)
                                {
                                $que="select * from talla_tipo where f1=$key";
                                $res=pg_query($conectaped,$que);
                                $row=pg_fetch_array($res,0,PGSQL_ASSOC);
                                $d2=$row['f4'];
                                $d3=$row['f3'];
                                }
                            
                            $quer="insert into tmptipo".$c1." values (default,'$x','$d2','$d3','$d4_f')";
                            $resr = @pg_query($connection, $quer);
                            $d3='';
                            $d2='';
                            }
                        }
                    }
                }
                
            if($ind==1)
                {
                ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                $tmp = "posxncoftip.php?$vag&op=1";
                }
                else
                {
                $x='';
                $d1='';
                $d2='';
                $d3='';
                $d4='';
                $tmp = "posxncoftip.php?$vag&op=$op&alm=$alm";
                }
                
            $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                
            }
            
        
        if ($ird==2)//EDITAR CANTIDADES DE UN ARTÍCULO EN EL ALMACÉN
            {
            $que6="select * from tmptipo".$c1." where f1=$sc";
            $res6= @pg_query($connection, $que6);
            $row6= pg_fetch_array($res6,0, PGSQL_ASSOC);
            $sc=$row6['f1'];
            $categoria=$row6['f2'];
            $seccion2=$row6['f3'];
            $articulo2=$row6['f4'];
            $d10=$row6['f5'];
            if (substr($d10,-10,11)=='unidad(es)')
                {
                $d10=substr($d10,0,2);
                $unidad='unidad(es)';
                }
            elseif (substr($d10,-8,8)=='rollo(s)')
                {
                $d10=substr($d10,0,2);
                $unidad='rollo(s)';
                }
            elseif (substr($d10,-10,10)=='paquete(s)')
                {
                $d10=substr($d10,0,2);
                $unidad='paquete(s)';
                }
            }
        
        if ($ird==3)//BORRAR ARTÍCULO DEL PEDIDO
            {
            $que="delete from tmptipo".$c1." where f1=$sc";
            $que=@pg_query($connection, $que);
            }
        
        if ($op==1)//CARGA TABLA TEMPORAL DEL PEDIDO || NOMBRE DE LAS SECCIONES
            {
            $que5="select * from tmptipo".$c1;
            $res5 = @pg_query($connection, $que5);    
            $rows5= @pg_num_rows($res5);
            
            if ($d2==41)
                {
                $seccion='AVISOS ALMAC&Eacute;N';
                }
            else
                {
                $que1 = "select f2 from seccion where f1=$d2";
                $res1 = @pg_query($conectaped, $que1);
                $rows1= @pg_num_rows($res1);
                if($rows1>0)
                    {
                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                    $seccion=$row1['f2'];
                    }
                }
            }
        
        if ($op==3)//VER PEDIDO DESDE EL ALMACÉN
            {
            if(!$conectaped)
                {
                $t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE SU CONEXION Y VUELVA A INGRESAR";
                impmess($t,3);
                exit();
                }
                
            $que5="select * from ped_tipo where f4=$alm order by f1 desc";
            $res5 = @pg_query($conectaped, $que5);    
            $rows5= @pg_num_rows($res5);
            
            if ($ird==1 or $ird==3)
                {
                $que6="select * from det_ped_tipo where f2=$num_ped order by f1";
                $res6=@pg_query($conectaped,$que6);
                $rows6=@pg_num_rows($res6);
                }
            
            if ($ird==2 or $ird==4)
                {
                $que6="select * from det_ped_tipo where f2=$num_ped and f7!='SN' order by f1";
                $res6=@pg_query($conectaped,$que6);
                $rows6=@pg_num_rows($res6);
                }
            }
        
        if ($bot=='DESPACHAR')//ENVIAR PEDIDO DESDE EL ALMACÉN A TIPO
            {
            if(!$conectaped)
                {
                $t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE SU CONEXION Y VUELVA A INGRESAR";
                impmess($t,3);
                exit();
                }
            else
                {
                $que_ctrl_1="select * from ped_tipo where f4=$alm order by f1 desc limit 1";
                $res_ctrl_1=@pg_query($conectaped,$que_ctrl_1);
                $row_ctrl_1=@pg_fetch_array($res_ctrl_1, 0, PGSQL_ASSOC);
                $state=$row_ctrl_1['f5'];

		$que_ctrl_2="select * from tmptipo".$c1;
                $res_ctrl_2=@pg_query($connection,$que_ctrl_2);
                $rows_ctrl_2=@pg_num_rows($res_ctrl_2);

                if ($state==2 and $rows_ctrl_2>0)
                {
                        $que6 ="insert into ped_tipo values (default, '".date("Y-m-d")."', $c1 , $alm, 0 )";
                        $res6 = @pg_query($conectaped, $que6);
                        $rows6= @pg_num_rows($res6);
                        
                        $que7 ="select f1 from ped_tipo order by f1 desc limit 1";
                        $res7 = @pg_query($conectaped, $que7);
                        $row7= pg_fetch_array($res7, 0, PGSQL_ASSOC);
                        $ped_id=$row7['f1'];
                        
                        for($r=0;$r<$rows5;$r++)
                            {
                            $row5= pg_fetch_array($res5, $r, PGSQL_ASSOC);
                            $categoria=$row5['f2'];
                            $seccion2=$row5['f3'];
                            $articulo2=$row5['f4'];
                            $cantidad=$row5['f5'];
                            
                            switch ($categoria)
                                {
                                case 1:
                                    $que7="select * from aviso_tipo where f4='$articulo2' and f5=$seccion2";
                                    $res7= @pg_query($conectaped, $que7);
                                    $row7= pg_fetch_array($res7, 0, PGSQL_ASSOC);
                                    $arti=$row7['f1'];
                                    $num_cat=$row7['f2'];
                                break;
                                
                                case 2:
                                            
                                    $que8="select * from talla_tipo where f4='$seccion2' and f3='$articulo2'";
                                    $res8= @pg_query($conectaped, $que8);
                                    $row8= pg_fetch_array($res8, 0, PGSQL_ASSOC);
                                    $arti=$row8['f1'];
                                    $num_cat=$row8['f2'];
                                break;
                                
                                case 3:
                                    $que7="select * from otros_tipo where f4='".strtolower($articulo2)."'";
                                    $res7= @pg_query($conectaped, $que7);
                                    
                                    $row7= pg_fetch_array($res7, 0, PGSQL_ASSOC);
                                    $arti=$row7['f1'];
                                    $num_cat=$row7['f2'];
                                    if (substr($cantidad,-2,2)=='cm'){$cantidad=substr($cantidad,0,2);}
                                    if (substr($cantidad,-10,10)=='unidad(es)'){$cantidad=substr($cantidad,0,2);}
                                    if (substr($cantidad,-6,6)=='unidad'){$cantidad=substr($cantidad,0,1);}
                                    if (substr($cantidad,-8,8)=='rollo(s)'){$cantidad=substr($cantidad,0,2);}
                                    if (substr($cantidad,-10,10)=='paquete(s)'){$cantidad=substr($cantidad,0,2);}
                                break;
                                }
                            $que9="insert into det_ped_tipo values (default,$ped_id,$num_cat,$arti,$cantidad)";  
                            $res9= @pg_query($conectaped, $que9);
                            }
                        
                        $que11 = "DROP TABLE tmptipo".$c1."";
                        $res11 = @pg_query($connection,$que11);
                        $rows5='';
                        $tie="PEDIDO # $ped_id - ALMACÉN $alm";
                        $message="EL PEDIDO NUMERO $ped_id FUE ENVIADO DESDE ALMACÉN $alm. PUEDE ENCONTRAR LOS DETALLES DE ESTE EN EL SISTEMA GENERAL A TRAVÉS DEL NAVEGADOR (http://192.168.1.1/sisgen).";
                        $html='';
                        $attachment = '';
                        sendmail2('anamariac@almacenesonly.com',$tie,$message,$attachment,$html);
                        //---------------------------------------------------------//
                        
                        ?><script type="text/javascript">alert('<?=$tie?>');</script><?

                        $tmp = "posxncoftip.php?$vag&op=1&alm=$alm";
                        $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                }
                else
                {
		$tie='DEBE ACTUALIZAR EL ESTADO DEL PEDIDO ANTERIOR ANTES DE ENVIAR EL PEDIDO ACTUAL Y/O DEBE AGREGAR ARTICULOS AL PEDIDOS ANTES DE ENVIARLO';
                ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                                
                $tmp = "posxncoftip.php?$vag&op=1&alm=$alm";
                $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
                }
		        }
            }
            
        if($d1==1)
            {
            $que = "select f5 from aviso_tipo group by f5 order by f5";
            $res = @pg_query($conectaped, $que);
            $rows= @pg_num_rows($res);
            
            $que1 = "select * from aviso_tipo order by f5";
            $res1 = @pg_query($conectaped, $que1);
            $rows1= @pg_num_rows($res1);

            $que2 = "select * from aviso_tipo where f5=$d2 order by f1";
            $res2 = @pg_query($conectaped, $que2);
            $rows2= @pg_num_rows($res2);
            }
        
        if($d1==2)
            {
            $que = "select f3 from talla_tipo group by f3 order by f3";
            $res = @pg_query($conectaped, $que);
            $rows= @pg_num_rows($res);
            
            $que1 = "select * from talla_tipo order by f3";
            $res1 = @pg_query($conectaped, $que1);
            $rows1= @pg_num_rows($res1);
            
            $que3 = "select * from talla_tipo where f3='$d2' order by f4" ;
            $res3 = @pg_query($conectaped, $que3);
            $rows3= @pg_num_rows($res3);
            }
        
        if ($d1>=3 and $d1<=7)
            {
            switch($d1)
                {
                case 3:
                $uni='Paquete por 20 Unidades';
                break;
                
                case 4:
                $uni='Paquete por 20 Unidades';
                break;
                
                case 5:
                $uni='Rollo por 100 metros';
                break;
                
                case 6:
                $uni='Tarro por 250ml';
                break;
                
                case 7:
                $uni='Paquete por 20 octavos';
                break;
                }
            }
        
        if ($x==1 or $x==2)
            {
            $z=$x;
            }
        
        if ($z==1 or $z==2)
            {
            if ($x==1){echo "";}
            if ($x==2){echo "";}
            $t=$z;        
            }
        
        if ($t==1)
            {
            $que4 = "select f8 from aviso_tipo where f4='$d3'";
            $res4 = @pg_query($conectaped, $que4);
            $rows4= @pg_num_rows($res4);
            }
        
        if ($t==2)
            {
            $que4 = "select f5 from talla_tipo where f4='$d3' and f3='$d2'";
            $res4 = @pg_query($conectaped, $que4);
            $rows4= @pg_num_rows($res4);
            }
            
        $current_date=date('d-M-Y');
        $month=substr($current_date,3,3);
        $fecha_limite=date('d-M-Y',strtotime("first friday of $month +5 day"));
        $fecha_sig=date('d-M-Y',strtotime("first day of $month +1 month"));
        $fecha_sig_lim=date('d-M-Y',strtotime("first friday $month +1 month"));
           
            
        if(!$connection)
        {
            ?>
            </HEAD>
            <BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
            </BODY>
            <?
            impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,0);
        }
        else
        {
            if($op>=1 and $op<911)
                {
                echo "<BODY>";
                echo "<div id='container'>";
                if (($current_date<=$fecha_limite) or ($irdc==998 and $op==3) or $c1==67)
                    {
                    include('posxncoftipa.php');
                    }
                else
                    {
                    echo "<div style='text-align:center;padding-top:100px;'>";
                    echo "<font><strong>EL PLAZO DE ENV&Iacute;O DEL PEDIDO PARA EL MES DE $month YA VENCI&Oacute;.</font></strong><br>EL PLAZO DE ESTE MES FUE: $fecha_limite<br><br><br>";	
                    echo "<font><strong>EL PLAZO DEL SIGUIENTE MES VA DESDE EL $fecha_sig HASTA EL $fecha_sig_lim</font></strong>";
                    echo "<a align=center title='VER PEDIDOS HECHOS ANTERIORMENTE' href=posxncoftip.php?$vag&irdc=998&op=3&alm=$alm><img src=..//imagenes/historial.png  width=30 height=30 border=0><br> VER HISTORIAL DE PEDIDOS REALIZADOS</a>";
                    echo "</div>"; 
                    }
                echo "</div>";
                echo "</body>";
                echo "</html>";
                }
        }
    }
    if($indp==1)
        {
        ?><script type="text/javascript">alert('<?=$tie?>');</script><?
        exit();
        }
pg_close($conectaped);
pg_close($connection);
?>

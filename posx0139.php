<?
include ('../pos/posx000a.php');
include ('../pos/funcion02.php');
include ('genct0000.php');//con
include ('genct002.php');//par
include ('genct005.php');//nom

date_default_timezone_set('America/Bogota');
$mes=array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
$dia=array(31,29,31,30,31,30,31,31,30,31,30,31);
$dias=array("Vac","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado","Domingo");

$tit1="ACTUALIZAR CLIENTES REGISTRADOS - FACTURACI&Oacute;N ELECTR&Oacute;NICA";
$tit2="INFORMACIÓN DEL CLIENTE";

$ar1="prv00012";

$vag="sid=$sid";

$apuntador=recogeDato('apuntador');//serial-f1 prv00012
$d1=recogeDato('d1');//# DOCUMENTO CLIENTE
$d11=recogeDato('d11');//TIPO DOCUMENTO IDENTIDAD
$d3=recogeDato('d3');//nombre completo cliente
$d4=recogeDato('d4');//email cliente
$d5=recogeDato('d5');//pais
$d6=recogeDato('d6');//departamento
$d7=recogeDato('d7');//ciudad
$d8=recogeDato('d8');//direccion
$d9=recogeDato('d9');//telefono
$d10=recogeDato('d10');//calcula retención 0=no/1=si

$vag1="&apuntador=$apuntador&d1=$d1&d11=$d11&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7&d8=$d8&d9=$d9&d10=$d10";

$ind=0;//control de errores

if($bot=="BUSCAR")
    {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
        if($op==1)
            {
            if ($d1=='' or $d1==0)
                {
                $tie="NO HA DIGITADO UN NUMERO DE IDENTIFICACION VALIDO (".$d1."), POR FAVOR REVISAR!";$ind=1;
                $d1='';
                $d11='';
                $d3='';
                $d4='';
                $d5='';
                $d6='';
                $d7='';
                $d8='';
                $d9='';
                $d10='';
                }

            if($ind==1)
                {
                ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                }
            else
                {
                $que = "select * from $ar1 where f3='$d1'";
                $res = @pg_query($connection0,$que);
                $rows = @pg_num_rows($res);
                if ($rows>0)
                    {
                    $row = pg_fetch_array($res,0,PGSQL_ASSOC);
                    $apuntador=$row['f1'];
                    $ti_doc=$row['f2'];//tipo documento cliente
                    $d11=$ti_doc;
                    $num_doc=$row['f3'];//numero documento
                    $d1=$num_doc;
                    $nom_clt=$row['f4'];//nombre compelto cliente
                    $d3=$nom_clt;
                    $pais=$row['f9'];//pais del cliente
                    $d5=$pais;
                    $dpto=$row['f10'];//departamento cliente
                    $d6=$dpto;
                    $ciud=$row['f11'];//ciudad cliente
                    $d7=$ciud;
                    $dir_clt=$row['f12'];//direccion cliente
                    $d8=$dir_clt;
                    $tel_clt=$row['f13'];//telefono cliente
                    $d9=$tel_clt;
                    $email_clt=$row['f14'];//email address cliente
                    $d4=$email_clt;
                    $retencion=$row['f16'];//calcula retencion 1-si 0-no
                    }
                else
                    {
                    $tie="NO SE HA REGISTRADO NINGUN CLIENTE CON ESE NUMERO DE DOCUMENTO!";
                    $ind=1;
                    $d1='';
                    $d11='';
                    $d3='';
                    $d4='';
                    $d5='';
                    $d6='';
                    $d7='';
                    $d8='';
                    $d9='';
                    $d10='';
                    }
                if($ind==1)
                    {
                    ?><script type="text/javascript">alert('<?=$tie?>');</script><?
                    }
                }
                }
            }
        }
    

if($bot=="ACTUALIZAR")
    {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            
        if ($d11==0 or $d1==0 or $d1==='')
        {
        $tie="VERIFIQUE LA INFORMACION DEL DOCUMENTO DE IDENTIDAD!";
        $ind=1;
        }
        if ($d3==='')
        {
        $tie="VERIFIQUE EL NOMBRE O LA RAZON SOCIAL!";
        $ind=1;
        }
        if ($d4=='')
        {
        $tie="VERIFIQUE LA DIRECCION DE CORREO ELECTRONICO";
        $ind=1;
        }
        if ($d5!=169 and $d8=='')
        {
        $tie="COMO EL CLIENTE ES EXTRANJERO, POR FAVOR DILIGENCIE EN EL ESPACIO DE DIRECCION COLOCANDO LA CIUDAD DONDE RESIDE";
        $ind=1;
        }

        if($ind==1)
            {
            ?><script type="text/javascript">alert('<?=$tie?>');</script><?
            }
        else
            {
            if ($op==1)
                {
                $d3=strtoupper($d3);
                $d8=strtoupper($d8);
                $d9=strtoupper($d9);

                if ($d11==13)
                    {
                    $delimiter=' ';
                    $nom_com_array=explode($delimiter,$d3);

                    $pri_ape=$nom_com_array[0];
                    $seg_ape=$nom_com_array[1];
                    $pri_nom=$nom_com_array[2];
                    $seg_nom=$nom_com_array[3];
                    }
                
                if ($d5!=169){$d6=0;$d7=0;}

                $que_doc="SELECT * FROM $ar1 where f1=$apuntador";
                $res_doc=@pg_query($connection0,$que_doc) or die ('No se pudo encontrar el apuntador en prv00012 '. $que_doc);
                $row_doc= pg_fetch_array($res_doc,0,PGSQL_ASSOC);

                
                if ($row_doc["f3"]==$d1)
                {
                    $que="update $ar1 set f2=$d11,f3='$d1',f4='$d3',f5='$pri_ape',f6='$seg_ape',f7='$pri_nom',f8='$seg_nom',f9=$d5,f10=$d6,f11=$d7,f12='$d8',f13='$d9',f14='$d4' where f1=$apuntador";  
                    $res=@pg_query($connection0,$que) or die ('No se pudo insertar/actualizar en prv00012 '. $que);
                }
                else
                {
                    $que_v="SELECT * FROM prv00012 where f3='$d1'";
                    $res_v=@pg_query($connection0,$que_v) or die ('No se pudo encontrar duplicados en prv00012 '. $que_V);
                    $rows_v=pg_num_rows($res_v);
                    
                    if ($rows_v<1)
                    {
                        $que="INSERT INTO $ar1 VALUES (default,$d11,'$d1','$d3','$pri_ape','$seg_ape','$pri_nom','$seg_nom',$d5,$d6,$d7,'$d8','$d9','$d4')";
                        $res=@pg_query($connection0,$que) or die ('No se pudo insertar/actualizar en prv00012 '. $que);
                    }
                    else
                    {
                        $tie="EL CLIENTE $d3 YA EXISTE EN LA BASE DE DATOS, POR FAVOR RECTIFIQUE LA INFORMACION Y VUELVA A INGRESARLA.";
                        ?><script type="text/javascript">alert('<?=$tie?>');</script><?  
                        $d1='';
                        $d11='';
                        $d3='';
                        $d4='';
                        $d5='';
                        $d6='';
                        $d7='';
                        $d8='';
                        $d9='';
                        $d10='';
                        $ind_e=1;
                    }
                }
                
                if ($res and $ind_e<>1)
                    {
                    $tie="EL CLIENTE $d3 FUE ACTUALIZADO EXITOSAMENTE!";
                    ?><script type="text/javascript">alert('<?=$tie?>');</script><?  
                    $d1='';
                    $d11='';
                    $d3='';
                    $d4='';
                    $d5='';
                    $d6='';
                    $d7='';
                    $d8='';
                    $d9='';
                    $d10='';
                    }
                }
            }
        }
    }


include ('../pos/posx000b.php');
	
if($op>=1 and $op<999) 
    {
    echo "<div id=contenido>";
        include('../pos/posx0139a.php');
    echo "</div>";
    }

include('../pos/posx0001.php');
pg_close($connection);

?>

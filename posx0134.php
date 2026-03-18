<?
	include ('../pos/posx000a.php');
	include ('genct005.php');
	include ('genct006.php');
	include ('funcion02.php');
	
	$tit1="ACTUALIZA SOLICITUD DE VENTAS A DISTANCIA ";
	
	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=134";
	$sg=1;$ulr=0;
	$an=date('Y');
	$me=date('m');
	$di=date('d');
	
	//
	$d1 = recogeDato('d1');
	$d1a= recogeDato('d1a');
	$d2 = recogeDato('d2');
	$d3 = recogeDato('d3');
	$d4 = recogeDato('d4');
	$d5 = recogeDato('d5');
	$d6 = recogeDato('d6');
	$d7 = recogeDato('d7');
	$d8 = recogeDato('d8');
	$d9 = recogeDato('d9');
	$dx = recogeDato('dx');
    $vag1="&d1=$d1&d1a=$d1a&d2=$d2&d3=$d3";
	$algunerror = FALSE;

	$error_d2 = "";
	$error_d3 = "";
	$error_d4 = "";
	$error_d5 = "";
	$error_d6 = "";
	$error_d7 = "";
	$error_d8 = "";
	$error_d9 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	// Tablas
	$ar1="ventdist";
    
	$ind=0;
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($bot=="REGRESAR")
        {
        if($op==2){$op=1;}
        if($op==4){$op=2;$d3="";$d4="";$d5="";$d6="";$d7="";$d8="";$d9="";}
        if($op==18){$op=2;}
        $bot=$vac;
        }
		
	if($bot=="IMPRIMIR"){$op=18;$bot=$vac;}
        
	if($bot=="ACEPTAR")
		{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
            if($op==1)
                {
                $que = "select * from $ar1 where f1=$d1 and f10=$nalm";
                $res = @pg_query($connection6, $que);
                $rows= @pg_num_rows($res);
                if($rows==0)
                    {
                    $algunerror = TRUE;$error_d1=$error_rq;$ind=1;
                    $tie="EL ITEM (".$d1.") NO ES VALIDO O NO LE PERTENECE A ESTE ALMACEN, POR FAVOR REVISAR!";
                    }
                else
                    {
                    $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                    $mrc= $row['f12'];
                    if($mrc<>2)
                        {
                        $algunerror = TRUE;$error_d1=$error_rq;$ind=1;
                        $tie="LA SOLICITUD (".$d1.") NO ESTA EN PROCESO, VERIFICAR SI AUN NO HA SIDO ASIGNADA O YA TERMINO SU CICLO!";
                        }
                    }
                }
            if($op==2)
                {
                if(strlen($d4)<5)
                    {
                    $algunerror = TRUE;$error_d4=$error_rq;$ind=1;
                    $tie="LA LONGUITUD DEL NOMBRE NO PUEDE SER INFERIOR A 5 CARACTERES, POR FAVOR REVISAR!";
                    }
				if($ind==0)
					{
					if(filter_var($d5, FILTER_VALIDATE_EMAIL) === FALSE)
						{
						$algunerror = TRUE;$error_d5=$error_rq1;$ind=1;
						$tie="EL FORMATO DEL CORREO ELECTRONICO (".$d5.") NO ES VALIDO, POR FAVOR REVISAR!";
						}
					}
                if($ind==0 and strlen($d6)<>10)
                    {
                    $algunerror = TRUE;$error_d6=$error_rq;$ind=1;
                    $tie="EL NUMERO CELULAR SE COMPONE DE 10 DIGITOS, POR FAVOR REVISAR!";
                    }
                if($ind==0 and strlen($d7)<5)
                    {
                    $algunerror = TRUE;$error_d7=$error_rq;$ind=1;
                    $tie="LA LONGUITUD DE LA DIRECCION NO PUEDE SER INFERIOR A 5 CARACTERES, POR FAVOR REVISAR!";
                    }
                if($ind==0 and strlen($d8)<5)
                    {
                    $algunerror = TRUE;$error_d8=$error_rq;$ind=1;
                    $tie="LA SOLICITUD NO PUEDE SER INFERIOR A 5 CARACTERES, POR FAVOR REVISAR!";
                    }
                }
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==2)
                    {
                    $ind=0;
                    $que = "BEGIN";
                    $res = pg_query($connection6, $que);
                    
                        $que1= "update $ar1 set f5='$d4',f6='$d5',f7='$d6',f8='$d7',f10=$d9,f11='$d8' where f1=$dx";
                        $res1= pg_query($connection6, $que1) or die ('No ha sido posible actualizar la informacion '.$que1);
                        if(!$res1){$ind=1;}
                        
                    $que = ($ind==0)?"COMMIT":"ROLLBACK";
                    $res = pg_query($connection6, $que);
                    $op=3;
                    }
				if($op==1)
                    {
                    $que = "select * from $ar1 where f1=$d1";
                    $res = @pg_query($connection6, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
                        $csc= $row['f2'];
                        $fes= $row['f3'];
                        $hor= $row['f4'];
                        $d4 = $row['f5'];
                        $d5 = $row['f6'];
                        $d6 = $row['f7'];
                        $d7 = $row['f8'];
                        $d8 = $row['f11'];
                        $d9 = $row['f10'];
                        }
                    $op=2;
                    }
                if($op==3){$op=1;$d3="";$d4="";$d5="";$d6="";$d7="";$d8="";$d9="";}
				}
			}
		}
	
    if($op==8 or $op==9)
        {
        $q1="";
        if($op==8){$q1="3";}
        if($op==9){$q1="4";}
        
        $ind=0;
        $que = "BEGIN";
        $res = pg_query($connection6, $que);
        
            $que1= "update $ar1 set f12=$q1 where f1=$dx";
            $res1= pg_query($connection6, $que1);
            if(!$res1){$ind=1;}
            
        $que = ($ind==0)?"COMMIT":"ROLLBACK";
        $res = pg_query($connection6, $que);
		$op=1;$d1="";$d3="";$d4="";$d5="";$d6="";$d7="";$d8="";$d9="";
        }
    
    if($op==10)
        {
        $que = "select * from $ar1 where f1=$dx";
        $res = @pg_query($connection6, $que);
        $rows= @pg_num_rows($res);
		if($rows>0)
			{
            $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
            $csc= $row['f2'];
            $fes= $row['f3'];
            $hor= $row['f4'];
            $d4 = $row['f5'];
            $d5 = trim($row['f6']);
            $d6 = $row['f7'];
            $d7 = $row['f8'];
            $d8 = $row['f11'];
            $d9 = $row['f10'];
            }
        
        $asunto="Respuesta a solicitud ID #".$csc." - Fecha: ".$fes." - Hora: ".$hor;

        $html = '
        <html>
            <head>
                <title>SOlicitud de Ventas a Distancia</title>
            </head>
        <body>
            <table width=100% cellspacing=0 style='.'font-size:0.7vw;'.'>
                <tr><td align=left>Estimado Cliente:</td></tr>
                <tr><th align=left>'.$d4.'</th></tr>
                <tr><td><p style='.'height:25px;'.'></p></td></tr>
                <tr><th align=left>Como primera medida queremos agradecerle su interes y apoyo.</th></tr>
                <tr><td><p style='.'height:5px;'.'></p></td></tr>
                <tr><th align=left>La informacion que tenemos registrada es la siguiente:</th></tr>
                <tr><th align=left>Celular:  '.$d6.'</th></tr>
                <tr><th align=left>Direccion: '.$d7.'</th></tr>
                <tr><th align=left>Desafortunadamente nos ha sido imposible contactarnos al Celular '.$d6.'</th></tr>
                <tr><td><p style='.'height:25px;'.'></p></td></tr>
                <tr><td align=left>Cordialmente,</td></tr>
                <tr><td align=left>Ventas a Domicilio</td></tr>
                <tr><td align=left>Almacenes Only</td></tr>
                <tr><td>PBX (57 1) 2127777 Ext 1026-1027</td></tr>
                <tr><td align=left>Bogot&aacute; D.C. - Colombia.</td></tr>
                <tr><td><p style='.'height:25px;'.'></p></td></tr>
                <tr><td align=left><font face=Helvetica size=2>AVISO DE CONFIDENCIALIDAD</font></td></tr>
                <tr><td align=left>
                    <font face=Helvetica size=1>
                    Los datos contenidos en este documento y/o sus archivos adjuntos son de car&aacute;cter confidencial, especialmente en lo que respecta a los datos personales, por lo tanto son para uso exclusivo de la persona natural o jur&iacute;dica a la que se encuentra dirigido. Si usted no es el destinatario de este correo y lo ha recibido por error, agradecemos avisar al remitente y proceder a borrar el presente mensaje al igual que cualquiera de sus anexos, y que en todo caso se abstenga de utilizar, reproducir, alterar, archivar o comunicar a terceros el presente mensaje y ficheros anexos, todo ello bajo advertencia de poder incurrir en responsabilidades legales. Manifiestamos que los anexos han sido revisados y estimamos que se encuentran sin virus. El emisor no garantiza la integridad, rapidez o seguridad del presente correo, ni se responsabiliza de posibles perjuicios derivados de la captura, incorporaciones de virus o cualesquiera otras manipulaciones efectuadas por terceros.
                    </font>
                </td></tr>            
            </table>
        </body>
        </html>
        ';
        
        $html='
Estimado cliente:
'.$d4.'

Primero queremos agradecele su interes en nuestros productos.

La informacion que tenemos registrada es la siguiente:
Celular: '.$d6.'
Direccion: '.$d7.'

Desafortunadamente nos ha sido imposible contactarnos a su numero celular '.$d6.'

Muy respetuosamente le solicitamos nos envie un nuevo numero al correo ventasadistancia@almacenesonly.com para poder establecer comunicacion
y satisfacer sus requerimientos adecuadamente.

Estamos trabajando para implementar nuestras ventas por este medio, le agradecemos su valiosa colaboracion.


Cordialmente,

Ventas a Distancia 
Almacenes Only
PBX(57 1) 2127777
Bogota, D.C.
            

AVISO DE CONFIDENCIALIDAD

Los datos contenidos en este documento y/o sus archivos adjuntos son de car&aacute;cter confidencial, especialmente en lo que respecta a los datos personales, por lo tanto son para uso exclusivo de la persona natural o jur&iacute;dica a la que se encuentra dirigido. Si usted no es el destinatario de este correo y lo ha recibido por error, agradecemos avisar al remitente y proceder a borrar el presente mensaje al igual que cualquiera de sus anexos, y que en todo caso se abstenga de utilizar, reproducir, alterar, archivar o comunicar a terceros el presente mensaje y ficheros anexos, todo ello bajo advertencia de poder incurrir en responsabilidades legales. Manifiestamos que los anexos han sido revisados y estimamos que se encuentran sin virus. El emisor no garantiza la integridad, rapidez o seguridad del presente correo, ni se responsabiliza de posibles perjuicios derivados de la captura, incorporaciones de virus o cualesquiera otras manipulaciones efectuadas por terceros.
            ';
        
        //$mensaje=""; // adicional - retirar si definitivamente no se usa
        //sendmail($em1,$asunto,$mensaje,$arp,$vac,$vac,$html);
        
        // provisional al correo de Doris Gomez
        $em1  ="miguel@almacenesonly.com"; ////// retirar
        //$em1  ="doris@almacenesonly.com";
        //sendmail($em1,$asunto,$mensaje,$html);
        $cabeceras="From: ventasadistancia@almacenesonly.com";
        mail($d5,$asunto,$html,$cabeceras);
        $op=1;
        }
    
	$nopc=$sopc;
	include ('../pos/posx000b.php');
	
	//$menu=82;
	//if(acceso($menu,$c1))
	//	{
		if($op>=1 and $op<911)
			{
			echo "<div id=contenido>";
				include('../pos/posx0134a.php');
			echo "</div>";
			}
	//	}
	//else
	//	{noautoriza("bod","bod",$vag,$tit1,$co4a);}
		
	pg_close($connection5);
	pg_close($connection6);
	include('../pos/posx0001.php');
?>

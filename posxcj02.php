#!/usr/local/bin/php
<?
include('emuhash_functions.php');
//Inicializacion de Variables
define("ESCAPE_KEY", 27);
define("ENTER_KEY", 13);
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesmin = array("en","fb","mr","ab","my","jn","jl","ag","sp","oc","nv","dc");
$mesab = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
$ctrl = array("@","~","!","#","%","&",chr(184),chr(187),chr(188),chr(177),chr(189),chr(190),chr(191),chr(192),chr(198),chr(199),chr(202),chr(207),chr(208),chr(214),chr(180),chr(216),"+",chr(222),chr(223),chr(227),chr(230),chr(231),chr(240),chr(241),chr(247));
$file01 = "pvct01"; //Archivo con datos de almacen y caja
$file02 = "pvct02"; //Archivo con datos de ultima transaccion
$file03 = "pvct03"; //Archivo con datos de Numero de Reposicion
$w1=1;
$w2=0;
$ct=0;
//Fin de Variables
while(1)
{
	if(file_exists($file01))//Verifica si la caja esta creada
	{
		if(file_exists($file03))//Verifica el numero de Reposicion
		{
			
			//---Extraccion de informacion del archivo con datos de almacen y caja  1 --------------------
			$info = file_get_contents($file01);
			$alm=substr($info,0,2);
			$caj=substr($info,2,4);
			$tmp=substr($caj,0,2);
			$caj=$tmp;

			//------- Variables de Conexion
			$nalm=$alm+0;
			$host = "192.168.".$nalm.".1";
			$db = "pos";
			$user = "cj01";
			$passw = "3107777";
			$fecha=date("mdy",time());

			//---Extraccion de informacion del archivo con datos de ultima transaccion  2 --------------------
			$info=@file_get_contents($file02);
			$enlin=substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
			$fechf=substr($info,1,6);//Fecha ultima transaccion
			$t=substr($info,7);//Numero de transaccion
			//----Extraccion de informacion del archivo de Numero de Reposicion  3 ------------------
			$info = file_get_contents($file03);
			$nrep=substr($info,0,5);
			$fecnrep=rtrim(substr($info,5,11));

			//---Extraccion de informacion del archivo con datos de APERTURA  4 --------------------
			if($nrep!=0)
			{
				$fultdia="a".$fechf.$alm.".".$caj;//Archivo con los datos de apertura del ultimo dia que se trabajo la caja
				datosape($fultdia);
				$fectm1=substr($fecha,4,2).substr($fecha,0,4);
				$fectm2=substr($fechf,4,2).substr($fechf,0,4);
				if($fectm1<$fectm2)
				{
					//LA FECHA ACTUAL ES INFERIOR A LA ULTIMA VEZ UTILIZADA
					bloqcaja(3);
				}
				if( ($fecha!=$fechf) and ($estado==1) )
				{
					//LA CAJA NO FUE TOTALIZADA LA FECHA ANTERIOR
					$ncurse = ncurses_init();
					color();
					$fullscreen = ncurses_newwin (0, 0, 0, 0);
					ncurses_border(0,0, 0,0, 0,0, 0,0);
					ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
					$t1 = ncurses_newwin(6, 40, 1, 20);
					ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
					$t2 = ncurses_newwin(4, 50, 2, 15);
					ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
					ncurses_wcolor_set($t2,2);
					ncurses_wattron($t2,NCURSES_A_BOLD);
					ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
					ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj);
					ncurses_wattroff($t2,NCURSES_A_BOLD);
					ncurses_attron(NCURSES_A_BOLD);
					$me=$mesab[substr($fechf,0,2)-1];
					ncurses_mvaddstr (9, 22, "LA CAJA NO FUE TOTALIZADA EN ".$me."/".substr($fechf,2,2)."/".substr($fechf,4,2));
					ncurses_mvaddstr (10, 26, "POR FAVOR TOTALIZARLA AHORA");
					ncurses_mvaddstr (13, 18, "CODIGO DE SEGURIDAD");
					$small = ncurses_newwin(3, 20, 12, 38);
					ncurses_wcolor_set($small,3);
					ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
					ncurses_mvwaddstr($small,1, 1,"                  ");
					ncurses_refresh();
					ncurses_wrefresh($t1);
					ncurses_wrefresh($t2);
					ncurses_wrefresh($small);
					ncurses_timeout(10);
					$cx=1;
					$cy=1;
					$q1=1;
					$clave1="";
					$inv="";
					while($q1==1)
					{
						ncurses_move($cy+12,$cx+39);
						if($c == 1){ //Ingresaron una letra o numero
							$clave1.=chr($pressed);
							$c=0;
							$cx++;
							ncurses_mvwaddstr ($small,1, 1,"                  ");
							$inv.="#";
							ncurses_attron(NCURSES_A_BOLD);
							ncurses_mvwaddstr ($small,1, 2, $inv);
							ncurses_attroff(NCURSES_A_BOLD);
						}
						$pressed = ncurses_getch($small);
						if(($pressed >= 48) and ($pressed <= 57 )and ($cx < 13))
						{
							$c=1;
						}elseif( ($pressed == ENTER_KEY) and ($cx > 1) ){
							$clave2=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
							if($clave1==$clave2)
							{
								ncurses_mvaddstr ($cy+15,2,"                                                                           ");
								ncurses_attron(NCURSES_A_BOLD);
								ncurses_mvaddstr ($cy+15,20,"PRESIONE NUEVAMENTE ENTER PARA CERRAR");
								ncurses_attroff(NCURSES_A_BOLD);
								$cx=60;
								$v=1;
								while($v==1)
								{
									$pressed = ncurses_getch();
									if ($pressed == ENTER_KEY)
									{
										$v=0;
										$horacie=date("H:i:s",time());
										$h = fopen ($fultdia, "w");
										fwrite($h,"2".$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
										fclose($h);
										conexion();
										$id=$alm.$caj.$fechf;
										if($conectado==1)
										{
											cierrecjbd($horacie,$id);
										}else{
											cierredia($id);
										}
										$fp=popen("/usr/bin/lpr -P lp","w");
										$tmphoraape=substr($horaape,0,5);
										$tmphoracie=substr($horacie,0,5);
										$tm1=$ctrl[date("d",time())-1].$alm.$caj.$ntran.substr($fechf,2,2).substr($fechf,0,2).substr($fechf,4,2).$tmphoraape."-".$tmphoracie."--$".number_format($vtotal)."\n";
										fputs($fp,$tm1);
										fputs($fp,chr(27));
										fputs($fp,chr(113));
										pclose ($fp);
										ncurses_clear();
										ncurses_end();
										$q1=0;
									}
								}
							}
							else
							{
								ncurses_mvwaddstr ($small,1, 1,"                  ");
								$cx=1;
								$cy=1;
								$clave1="";
								$inv="";
							}
						}if($pressed == NCURSES_KEY_BACKSPACE){
							if($cx>1)
							{
								$tmp=substr($clave1,0,(strlen($clave1)-1));
								$clave1=$tmp;
								ncurses_mvwaddstr ($small,1, 1,"                  ");
								$tmp=substr($inv,0,(strlen($inv)-1));
								$inv=$tmp;
								ncurses_color_set(7);
								ncurses_mvwaddstr ($small,1,2, $inv);
								ncurses_color_set(1);
								$cx=$cx-1;
							}
						}
						ncurses_refresh();
						ncurses_wrefresh($t1);
						ncurses_wrefresh($t2);
						ncurses_wrefresh($small);
					}
				}elseif( ($fecha==$fechf) and ($estado==2) )
				{
					//LA CAJA YA FUE TOTALIZADA
					bloqcaja(2);
				}	
			}
			//  FIN DE ARCHIVOS
			
			//------- Identificacion de Fecha de Ventas

			$fileven="v".date("mdy",time()).$alm.".".$caj;//Archivo con datos de ventas fuera de linea
			$fileape="a".date("mdy",time()).$alm.".".$caj;//Archivo con datos de apertura diaria
			$filedia=date("mdy",time()).$alm.".".$caj;//Archivo con todas las transacciones de la caja en esta fecha
			$idven=$alm.$caj.$fecha;

			if( $fechf == date("mdy",time()) )
			{
				$numtran=0;
				if(file_exists($filedia))
				{
					$ventas=file($filedia);
					$numtran=count($ventas);
				}
				$info=@file_get_contents($file02);
				$enlin=substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
				$fechf=substr($info,1,6);//Fecha ultima transaccion
				$tf=substr($info,7);//Numero de transaccion
				$tf=$tf+0;
				$numtran=$numtran+0;
				if($tf!=$numtran)
				{
					$tranf=cadena($numtran,6);
					$h = fopen ($file02, "w");
					fwrite($h,$enlin.$fechf.$tranf);
					fclose($h);
				}
				datosape($fileape);
				$ntran=$ntran+0;
				if($ntran!=$numtran)
				{
					$ntran=cadena($numtran,4);//Numero de transaccion
					$h = fopen ($fileape, "w");
					fwrite($h,$estado.$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
					fclose($h);
				}
			}

			conexion(0);

			if($conectado==1)
			{
				$query = "SELECT * FROM pvmv0001 WHERE f1 = '$idven' ";
				$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$nt=pg_fetch_result($result, 0, 'f8');
					if($nt!=$numtran)
					{
						$query = "UPDATE pvmv0001 SET f8=$numtran WHERE f1 = '$idven' ";
						$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
					}
				}
				if($fecnrep!=$fecha)
				{
					$query = "SELECT * FROM pvct0001 WHERE f1 = '$caj' ";
					$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
					$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
					if( $row['f5'] != $nrep )
					{
						if( ($row['f5']+1) == $nrep )
						{
							$m=substr($fecnrep,0,2);
							$d=substr($fecnrep,2,2);
							$a=substr($fecnrep,4,2);
							$tmp=date("Y-m-d",mktime(0,0,0,$m,$d,$a));
							$query = "UPDATE pvct0001 SET f5='$nrep',f6='$tmp' WHERE f1 = '$caj' ";
							$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
							//ENVIO DE INFORMACION ANTERIOR
							envinf($d,$m,$a);
						}
						else
						{
							bloqcaja(1);
						}
					}
				}
				revisa();
				revcierre($idven);
			}
			datper();



			while(1)
			{
				//Extraccion de informacion del archivo de Transacciones
				$info=@file_get_contents($file02);
				$enlin=substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
				$fechf=substr($info,1,6);//Fecha ultima transaccion
				$tranf=substr($info,7);//Numero de transaccion
				//Inicializa la pantalla
				$fp=popen("/usr/bin/lpr -P lp","w");
				fputs($fp,chr(27));
				fputs($fp,chr(113));
				fclose($fp);
				$ncurse = ncurses_init();
				color();
				$fullscreen = ncurses_newwin (0, 0, 0, 0);
				ncurses_border(0,0, 0,0, 0,0, 0,0);
				ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
				$t1 = ncurses_newwin(6, 40, 1, 20);
				ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
				$t2 = ncurses_newwin(4, 50, 2, 15);
				ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
				ncurses_wcolor_set($t2,2);
				ncurses_wattron($t2,NCURSES_A_BOLD);
				ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
				ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj);
				ncurses_wattron($t2,NCURSES_A_BOLD);
				$posx=($columnas-50)/2;
				$posy=($lineas-12)/2;
				$small = ncurses_newwin(3, 40, 11, 20);
				ncurses_wcolor_set($small,3);
				ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
				$menu= array("CODIGO     :_________","CONTRASENA :_________","EFECTIVO   :__         ","            0-No Usar 1-Usarlo");
				pantini();
				conexion();
				menu0();
				ncurses_timeout(10);
//------------------------------------- INGRESO A LA OPERACION DE LA CAJA --------------------------------------------------
				while($w1==1)
				{
					hora(8,30);
					ncurses_move($cy+15,$cx);
					if($c == 1){ //Ingresaron una letra o numero
						$dato1[$cy].=chr($pressed);
						$c=0;
						$cx++;
						switch($cy)
						{
							case 0:
								ncurses_attron(NCURSES_A_BOLD);
								ncurses_mvaddstr ($cy+15, 41, "_________");
								ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
								ncurses_attroff(NCURSES_A_BOLD);
								break;
							case 1:
								ncurses_attron(NCURSES_A_BOLD);
								ncurses_mvaddstr ($cy+15, 41, "_________");
								ncurses_attroff(NCURSES_A_BOLD);
								$inv.="#";
								ncurses_color_set(7);
								ncurses_mvaddstr ( $cy+15, 41, $inv);
								ncurses_color_set(1);
								break;
							case 2:
								ncurses_attron(NCURSES_A_BOLD);
								ncurses_mvaddstr ($cy+15, 41, "__       ");
								ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
								ncurses_attroff(NCURSES_A_BOLD);
								break;
							case 3:
								ncurses_attron(NCURSES_A_BOLD);
								ncurses_mvaddstr ($cy+15, 41, "_________");
								ncurses_attroff(NCURSES_A_BOLD);
								$inv2.="#";
								ncurses_color_set(7);
								ncurses_mvaddstr ($cy+15, 41, $inv2);
								ncurses_color_set(1);
								break;
							case 7:
								$inv.="#";
								ncurses_color_set(7);
								ncurses_mvaddstr ( $cy+15, 25, $inv);
								ncurses_color_set(1);
								break;
						}
					}
					$pressed = ncurses_getch();
					if(($pressed >= 48) and ($pressed <= 57 )and ( (($cx < 46)and($cy==0)) or (($cx < 50)and($cy==1)) or (($cx < 34)and($cy==7)) or (($cx < 42)and($cy==2)) ))
					{
						$c=1;
					}elseif(((($pressed >= 65) and ($pressed <= 90 ))or (($pressed >= 97) and ($pressed <= 122 )))and ($cx < 50) and (($cy == 1) or ($cy == 3)) ){
						$c=1;
					}elseif( ($pressed == ENTER_KEY) and ( (($cy==7)and ($cx > 24)) or (($cy!=7)and ($cx > 41)) ) ){
						switch($cy)
						{
							case 0:
								$x=0;
								$b=0;
								$key=array_search($dato1[0], $codigo);
								if($codigo[$key]==$dato1[0])
								{
									$pass=rtrim($password[$key]);
									if(($pass=="ONLY")or(($cargo[$key]!=1)and($cargo[$key]!=5)and($cargo[$key]!=27)and($cargo[$key]!=28)and($cargo[$key]!=15)and($cargo[$key]!=46)and($activo[$key]=="n")))
									{
										$pass="";
										pantini();
									}else{
										$nom=rtrim($nombres[$key]);
										$nombre=$nom." ".rtrim($apellidos[$key]);
										$x=1;
										ncurses_mvaddstr ( $cy+15, 41, "                 ");
										ncurses_attron(NCURSES_A_BOLD);
										ncurses_mvaddstr ( $cy+15, 41, $dato1[$cy]);
										ncurses_attroff(NCURSES_A_BOLD);
										$z=(40-strlen($nombre))/2;
										ncurses_mvwaddstr ($small,1, $z, $nombre);
										$cy++;
										$cx=41;
									}
								}else{
									pantini();
								}
								break;
							case 1:
								$cx=41;
								if(password_check($pass,$dato1[1]))
								{
									$cy++;
								}
								else
								{
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15,41, "_________");
									ncurses_attroff(NCURSES_A_BOLD);
									$dato1[1]="";
									$inv="";
								}
								break;
							case 2:
								if( ($dato1[2]==0) or ($dato1[2]==1) )
								{
									$ef=$dato1[2];
									ncurses_wrefresh($small);
									$w1=0;
									$w2=1;
								}
								else
								{
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15,41, "__       ");
									ncurses_attroff(NCURSES_A_BOLD);
									$dato1[$cy]="";
									$cx=41;
								}
								break;
							case 3:
								if("SYS"==$dato1[$cy])
								{
									ncurses_end();
									exit;
								}else{
									pantini();
								}
								break;
							case 7:
								$clave1=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
								if($dato1[$cy]==$clave1)
								{
									ncurses_mvaddstr ($cy+15,2,"                                                                           ");
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15,20,"ENTER - CERRAR     O      ESC - DEVOLVER");
									ncurses_attroff(NCURSES_A_BOLD);
									$cx=60;
									$v=1;
									while($v==1)
									{
										hora(8,30);
										ncurses_move($cy+15,$cx);
										$pressed = ncurses_getch();
										if ($pressed == ENTER_KEY)
										{
											apcajon();
											$v=0;
											datosape($fileape);
											$horacie=date("H:i:s",time());
											$h = fopen ($fileape, "w");
											fwrite($h,"2".$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
											fclose($h);
											conexion();
											if($conectado==1)
											{
												cierrecjbd($horacie,$idven);
											}else{
												cierredia($idven);
											}
											$fp=popen("/usr/bin/lpr -P lp","w");
											$tmphoraape=substr($horaape,0,5);
											$tmphoracie=substr($horacie,0,5);
											$tm1=$ctrl[date("d",time())-1].$alm.$caj.$ntran.date("dmy",time()).$tmphoraape."-".$tmphoracie."--$".number_format($vtotal)."\n";
											fputs($fp,$tm1);
											fputs($fp,chr(27));
											fputs($fp,chr(113));
											pclose ($fp);
											ncurses_end();
											bloqcaja(2);
										}elseif( $pressed == ESCAPE_KEY){
											pantini();
										}
									}
								}
								else
								{
									pantini();
								}
								break;
						}
					}elseif( $pressed == NCURSES_KEY_F9 ){
						pantini();
						ncurses_attron(NCURSES_A_BOLD);
						ncurses_mvaddstr (18, 29, "CLAVE      :_________           ");
						ncurses_attroff(NCURSES_A_BOLD);
						$cy=3;
						$cx=41;
					}
					if( $pressed == NCURSES_KEY_BACKSPACE){
						if( ( ($cy==7) and ($cx>25) ) or ( ($cx>41) and ($cy!=7) ) )
						{
							$tmp=substr($dato1[$cy],0,(strlen($dato1[$cy])-1));
							$dato1[$cy]=$tmp;
							switch($cy)
							{
								case 0:
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15, 41, "_________");
									ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
									ncurses_attroff(NCURSES_A_BOLD);
									break;
								case 1:
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15, 41, "_________");
									ncurses_attroff(NCURSES_A_BOLD);
									$tmp=substr($inv,0,(strlen($inv)-1));
									$inv=$tmp;
									ncurses_color_set(7);
									ncurses_mvaddstr ($cy+15, 41, $inv);
									ncurses_color_set(1);
									break;
								case 2:
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15, 41, "__       ");
									ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
									ncurses_attroff(NCURSES_A_BOLD);
									break;
								case 3:
									ncurses_attron(NCURSES_A_BOLD);
									ncurses_mvaddstr ($cy+15, 41, "_________");
									ncurses_attroff(NCURSES_A_BOLD);
									$tmp=substr($inv2,0,(strlen($inv2)-1));
									$inv2=$tmp;
									ncurses_color_set(7);
									ncurses_mvaddstr ($cy+15, 41, $inv2);
									ncurses_color_set(1);
									break;
								case 7:
									ncurses_mvaddstr ($cy+15, 25, "         ");
									$tmp=substr($inv,0,(strlen($inv)-1));
									$inv=$tmp;
									ncurses_color_set(7);
									ncurses_mvaddstr ($cy+15, 25, $inv);
									ncurses_color_set(1);
									break;
							}
							$cx=$cx-1;
						}
					}elseif( ($pressed == ESCAPE_KEY) or ( ($cy==1) and ( ($pressed == NCURSES_KEY_F5) or ($pressed == NCURSES_KEY_UP) ) ) ){
						pantini();
					}elseif( ($cy==0) and ($pressed == NCURSES_KEY_F5) and (file_exists($fileape)) ){
						ncurses_attron(NCURSES_A_BOLD);
						ncurses_mvaddstr (22,2,"* CODIGO DE SEGURIDAD :               ");
						ncurses_attroff(NCURSES_A_BOLD);
						$cy=7;
						$cx=25;
					}elseif($pressed == NCURSES_KEY_F7){
					//--------------------------------TRAE ARCHIVOS -------------------------------------
						datper();
					}
					ncurses_wrefresh($t1);
					ncurses_wrefresh($t2);
					ncurses_wrefresh($small);
					ncurses_refresh();
				}
				ncurses_delwin($small);
				ncurses_delwin($t1);
				ncurses_delwin($t2);
    				ncurses_clear();
				ncurses_border(0,0, 0,0, 0,0, 0,0);
				//ENTRADA A LA CAJA
				conexion();
				if ($conectado==0)
				{
					if(($fecnrep!=$fecha)or($nrep==0))
					{
						$nrep++;
						$fecnrep=$fecha;
						$h = fopen ($file03, "w");
						$tmp=cadena($nrep,5);
						$nrep=$tmp;
						fwrite($h,$tmp.$fecnrep);
						fclose($h);
					}
					if($fechf==$fecha)
					{
						$h = fopen ($file02, "w");
						fwrite($h,"0".$fechf.$tranf);
						fclose($h);
						$t=$tranf+1;
					}
					else
					{
						$h = fopen ($file02, "w");
						fwrite($h,"0".$fecha."000000");
						fclose($h);
						$t=1;
						$hora=date("H:i:s",time());
						$h = fopen ($fileape, "w");
						$cj=cadena($dato1[0],4);
						fwrite($h,"1".$hora."00:00:00000000000000000000000".$nrep.$cj);
						fclose($h);
					}
				}
				else
				{
					$query = "SELECT * FROM pvct0001 WHERE f1 = '$caj' ";
					$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
					$rows = pg_num_rows($result);
					if($rows==0)
					{
						//Inicializar la caja por primera vez
					}
					else
					{
						$query = "SELECT * FROM pvmv0001 WHERE f1 = '$idven' ";
						$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
						$rows = pg_num_rows($result);
						if($rows==0) //Inicializar la caja
						{
							$fec=date("Y-m-d",time());
							$hora=date("H:i:s",time());
							if(($fecnrep!=$fecha)or($nrep==0))
							{
								$nrep++;
								$fecnrep=$fecha;
								$h = fopen ($file03, "w");
								$tmp=cadena($nrep,5);
								fwrite($h,$tmp.$fecnrep);
								fclose($h);
								$nrep=$tmp;
							}
							revcierre($idven);
							$query = "INSERT INTO pvmv0001 values ('$idven','$alm','$caj','$fec','1','$hora','0:0:0','0','0','0','$nrep','$dato1[0]','0' )";
							$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
							$query = "UPDATE pvct0001 SET f5='$nrep',f6='$fec' WHERE f1='$caj' ";
							$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
							if($fechf==$fecha)
							{
        							$t=$tranf+1;
								if($enlin==0)
								{
									revisa();
								}
							}
							else
							{
								$h = fopen ($file02, "w");
								fwrite($h,"1".$fecha."000000");
								fclose($h);
								$t=1;
							}
							$h = fopen ($fileape, "w");
							$cj=cadena($dato1[0],4);
							fwrite($h,"1".$hora."00:00:00000000000000000000000".$nrep.$cj);
							fclose($h);
						}
						else
						{
							if($enlin==0)
							{
        							$t=$tranf;
								//Transmitir informacion que no se ha enviado
								revisa();
								$t=$tranf+1;
							}
							else
							{
								$t=pg_fetch_result($result, 0, f8);
								$t++;
							}
						}
					}
					revcierre($idven);
				}
				//PINTA PANTALLA
				$t1 = ncurses_newwin(5, 40, 0, 20);
				ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
				$t2 = ncurses_newwin(3, 36, 1, 22);
				ncurses_wcolor_set($t2,2);
				ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
				ncurses_wattron($t2,NCURSES_A_BOLD);
				ncurses_mvwaddstr ($t2, 1, 1, "ALMACENES ONLY # ".$alm." -  CAJA No.".$caj);
				ncurses_wattroff($t2,NCURSES_A_BOLD);
				$sum = ncurses_newwin(8, 27, 16, 52);
				ncurses_wcolor_set($sum,9);
				ncurses_wborder($sum,0,0, 0,0, 0,0, 0,0);
				ncurses_wattron($sum,NCURSES_A_UNDERLINE);
				ncurses_wattron($sum,NCURSES_A_BOLD);
				ncurses_mvwaddstr($sum,1,1,"No.");
				ncurses_mvwaddstr($sum,1,5,"SEC.");
				ncurses_mvwaddstr($sum,1,10,"VEND.");
				ncurses_mvwaddstr($sum,1,21,"VALOR");
				ncurses_wattroff($sum,NCURSES_A_UNDERLINE);
				ncurses_wattroff($sum,NCURSES_A_BOLD);
				ncurses_mvwaddstr($sum,1,4," ");
				ncurses_mvwaddstr($sum,1,9," ");
				ncurses_mvwaddstr($sum,1,15,"      ");
				ncurses_wcolor_set($sum,1);
				$d1 = ncurses_newwin(8, 51, 16, 1);
				ncurses_wcolor_set($d1,1);
				ncurses_wborder($d1,0,0, 0,0, 0,0, 0,0);
				$tot = ncurses_newwin(12, 78, 4, 1);
				ncurses_wcolor_set($tot,2);
				ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
				ncurses_wattron($tot,NCURSES_A_BOLD);
				$tm="SIN CAMBIO";
				if($ef==1)
				{
					$tm="CON CAMBIO";
				}
				ncurses_color_set(3);
				ncurses_mvaddstr(3,64,$tm);
				ncurses_color_set(1);
				totcero();
				pantmov();
				menu1();
				$s=0;//Indicador si esta en modo de suma
				$dev=0;//Indicador si esta en modo de devolucion
				$rs=0;//Numero de registros en suma actual
				$totsum=0;//Total de la suma
//------------------------------------- REALIZACION DE TRANSACCIONES --------------------------------------------------
				while($w2==1)
				{
					hora(1,61);
					ncurses_move($cy+18,$cx+8);
					if($c == 1){ //Ingresaron una letra o numero
						$dato2[$cy].=chr($pressed);
						$c=0;
						$cx++;
						switch($cy)
						{
							case 0:
								ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
								break;
							case 1:
								ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
								break;
							case 2:
								ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
								break;
						}
						ncurses_mvwaddstr ($d1, $cy+2, 7,$dato2[$cy]);
					}
					$pressed = ncurses_getch($d1);
					bloqtec();
					if(($pressed >= 48) and ($pressed <= 57 )and ($cx >= 0) and ( ( ($cx < 2) and ($cy == 0) ) or ( ($cx < 4) and ($cy == 1) ) or ( ($cx < 8) and ($cy == 2) )  ))
					{
						$c=1;
					}elseif( ($pressed == ENTER_KEY) and ($cx > 0) ){
						ncurses_mvwaddstr ($d1,$cy+2, 7,"        ");
						switch($cy)
						{
							case 0:
								$key=array_search($dato2[0], $numsec);
								if($numsec[$key]==$dato2[0])
								{
									if($s==0)
									{
										totcero();
									}
									ncurses_wattron($d1,NCURSES_A_BOLD);
									ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[0]),$dato2[0]);
									ncurses_wattroff($d1,NCURSES_A_BOLD);
									ncurses_wcolor_set($d1,3);
									ncurses_mvwaddstr ($d1,$cy+2, 17,strtoupper(rtrim($nomsec[$key])));
									ncurses_wcolor_set($d1,1);
									$cy++;
									$cx=0;
								}
								else
								{
									pantmov();
								}
								break;
							case 1:
								$x=0;
								$key=array_search($dato2[1], $codigo);
								if($codigo[$key]==$dato2[1])
								{
									if(($ccosto[$key]==$alm)or($ccosto[$key]==11))
									{
										$x=1;
										$vend=rtrim($nombres[$key])." ".rtrim($apellidos[$key]);
									}
								}
								if($x==1)
								{
									ncurses_wattron($d1,NCURSES_A_BOLD);
									ncurses_mvwaddstr ($d1, $cy+2, 15-strlen($dato2[1]), $dato2[1]);
									ncurses_wattroff($d1,NCURSES_A_BOLD);
									ncurses_wcolor_set($d1,3);
									ncurses_mvwaddstr ($d1,$cy+2, 17, $vend);
									ncurses_wcolor_set($d1,1);
									$cy++;
									$cx=0;
								}
								else
								{
									ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
									$dato2[1]="";
									$cx=0;
								}
								break;
							case 2:
								if($dato2[2]>99)
								{
									$idev="0";
									$cdev="0";
									if($dev==1)
									{
										$dato2[2]=-$dato2[2];
										$idev="1";
										$cdev=$dato1[0];
									}
									totcero();
									if($s==1)
									{
										$totsum=$totsum+$dato2[2];
										numg($totsum);
									}
									else
									{
										numg($dato2[2]);
									}
									$datsum1[$rs]=$dato2[0];
									$datsum2[$rs]=$dato2[1];
									$datsum3[$rs]=$dato2[2];
									$rs++;
									pantreg();
									ncurses_wattron($d1,NCURSES_A_BOLD);
									ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[2]), $dato2[2]);
									ncurses_mvwaddstr ($d1,$cy+4, 6,"ENTER PARA CONFIRMAR O ESC PARA CANCELAR");
									ncurses_wattroff($d1,NCURSES_A_BOLD);
									ncurses_refresh();
									ncurses_wrefresh($d1);
									ncurses_wrefresh($tot);
									$v=1;
									$g=0;
									while($v==1)
									{
										hora(1,61);
										ncurses_move(22,47);
										$pressed = ncurses_getch($d1);
										if ($pressed == ENTER_KEY)
										{
											$horat=date("H:i:s",time());
											$iva=$dato2[2]*0.15967;
											$iva=round($iva/1)*1;
											$info = file_get_contents($file02); //Extraccion de informacion del archivo
											$enlin = substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
											$sec=cadena($dato2[0],2);
											$ven=cadena($dato2[1],4);
											$tran=cadena($t,6);
											$fp=popen("/usr/bin/lpr -P lp","w");
											$tm1=$ctrl[date("d",time())-1].$alm.$caj.$sec.$ven.$tran.date("dmy",time())."-IV".$iva."-$".number_format($dato2[2])."\n";
											fputs($fp,$tm1);
											fputs($fp,chr(27));
											fputs($fp,chr(113));
											pclose ($fp);
											$g=1;
											if(($s==0)and($dev==0))
											{
												$rs=0;
												$efec=$dato2[2];
												bolsas(1);
											}else{
												$efec=0;
												$nbol=0;
												$vbol=0;
												intransaccion();
											}
										}
										elseif( $pressed == ESCAPE_KEY){
											totcero();
											if($s==1)
											{
												$totsum=$totsum-$dato2[2];
												numg($totsum);
												ncurses_wrefresh($tot);
												$datsum1[$rs]="";
												$datsum2[$rs]="";
												$datsum3[$rs]="";
												$rs--;
												pantreg();
												ncurses_refresh();
											}
											else
											{
												$rs=0;
											}
											$g=1;
										}
										if($g==1)
										{
											if($dev==1)
											{
												$rs=0;
												menu3();
												ncurses_refresh();
												ncurses_wrefresh($d1);
											}
											$v=0;
											pantmov();
										}
									}
								}
								break;
						}
					}elseif( ($pressed == NCURSES_KEY_F6) and ($cy==0) ){
					//--------------------------------CALCULADORA-------------------------------------
						totcero();
						calcula();
						pantmov();
						totcero();
						numg($totsum);
						ncurses_wrefresh($tot);
						pantreg();
						ncurses_refresh();
					}elseif($pressed == NCURSES_KEY_F7){
					//--------------------------------TRAE ARCHIVOS -------------------------------------
						datper();
					}elseif( ($pressed == NCURSES_KEY_F8) and ($cy==0) ){
					//--------------------------------MUESTRA ULTIMOS 5 REGISTROS------------------------------------
						totcero();
						registros();
						pantmov();
						totcero();
						numg($totsum);
						ncurses_wrefresh($tot);
						pantreg();
						ncurses_refresh();
					}elseif( ($pressed == NCURSES_KEY_F9) and ($cy==0) ){
						$w1=1;
						$w2=0;
						ncurses_clear();
						ncurses_end();
					}elseif( ($pressed == NCURSES_KEY_F10) and ($cy==0) ){
						apcajon();
					}elseif( ($pressed == ESCAPE_KEY) and ($cy==0) and ($s==0) ){
						if($dev==1){
							$dev=0;
							$rs=0;
							menu1();
							ncurses_refresh();
							ncurses_wrefresh($d1);
						}
						totcero();
						pantmov();
					}elseif( ($pressed == NCURSES_KEY_F3) and ($s==1) ){  //---------------FIN DE LA SUMA
						if($rs!=0)
						{
							$efec=$totsum;
							bolsas(2);
							for($a=1;$a<=$rs;$a++)
							{
								$datsum1[$a]="";
								$datsum2[$a]="";
								$datsum3[$a]="";
							}
							$rs=0;
						}
						$s=0;
						$totsum=0;
						menu1();
						ncurses_refresh();
						ncurses_wrefresh($d1);
						pantmov();
					}
					if( $pressed == NCURSES_KEY_BACKSPACE){
						if ($cx>0)
						{
							$tmp=substr($dato2[$cy],0,(strlen($dato2[$cy])-1));
							$dato2[$cy]=$tmp;
							switch($cy)
							{
								case 0:
									ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
									break;
								case 1:
									ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
									break;
								case 2:
									ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
									break;
							}
							ncurses_mvwaddstr ($d1,$cy+2, 7,$dato2[$cy]);
							$cx=$cx-1;
						}
					}elseif($pressed == NCURSES_KEY_UP){
						switch($cy)
						{
							case 1:
								pantmov();
								break;
							case 2:
								ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
								$dato2[$cy]="";
								$cy--;
								ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
								ncurses_mvwaddstr ($d1,$cy+2, 17,"                                 ");
								$dato2[$cy]="";
								$cx=0;
								break;
						}
					}elseif(($pressed == NCURSES_KEY_F5)and($cy==0)and($dev==0)and($s==0)){

						$s=1;
						$totsum=0;
						$rs=0;
						totcero();
						pantmov();
						menu2();
						ncurses_refresh();
					}elseif(($pressed == NCURSES_KEY_F2)and($cy==0)and($s==0)and($dev==0)){
						menu4();
						ncurses_color_set(1);
						if($check==1)
						{
							$dev=1;
							$rs=0;
							totcero();
							pantmov();
							menu3();
							ncurses_refresh();
						}else{
							totcero();
							pantmov();
							menu1();
							ncurses_refresh();
						}
					}
					ncurses_wrefresh($tot);
					ncurses_wrefresh($t1);
					ncurses_wrefresh($t2);
					ncurses_wrefresh($d1);
					ncurses_wrefresh($sum);
					ncurses_refresh();
				}
			}
		}
		else
		{
			//NO EXISTE EL ARCHIVO DEL NUMERO DE REPOSICION
		}
	}
// -----------------------------------INICIALIZACION DEL PUNTO DE VENTA -------------------------------------------------------------
	else //No existe el archivo de inicializacion de la caja
	{
		$w1=1;
		$w=1;
		while($w==1)
		{
			$ncurse = ncurses_init();
			color();
			$fullscreen = ncurses_newwin ( 0, 0, 0, 0);
			ncurses_border(0,0, 0,0, 0,0, 0,0);
			ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
			$posx=($columnas-50)/2;
			$posy=($lineas-12)/2;
			$small = ncurses_newwin(12, 50, $posy, $posx);
			ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
			ncurses_attron(NCURSES_A_REVERSE);
			ncurses_attron(NCURSES_A_BOLD);
			ncurses_mvaddstr($posy-2,($columnas-40)/2,"INICIALIZACION PUNTO DE VENTA ALMACENES ONLY");
			ncurses_attron(NCURSES_A_BOLD);
			ncurses_attroff(NCURSES_A_REVERSE);
			ncurses_refresh();
			ncurses_wrefresh($small);
			ncurses_attron(NCURSES_A_UNDERLINE);
			ncurses_mvwaddstr($small,3,4,"CENTRO DE COSTO No :__");
			ncurses_mvwaddstr($small,4,4,"PASSWORD ADMON.    :_______________  ");
			ncurses_attroff(NCURSES_A_UNDERLINE);
			ncurses_wrefresh($small);
			ncurses_timeout(10);
			$cx=0;
			$cy=0;
			$c=0;
			$dato1[0]="";
			$dato1[1]="";
			$inv="";
			while($w1==1)
			{
				ncurses_move($cy+$posy+3,$cx+$posx+24);
				if($c==1)
				{
					$dato1[$cy].=chr($pressed);
					$c=0;
					$cx++;
					if($cy==0)
					{
						ncurses_mvwaddstr ($small,$cy+3, 24, "__");
						ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
					}
					else
					{
						$inv.="#";
						ncurses_mvwaddstr ($small, $cy+3, 24, "_______________  ");
						ncurses_wcolor_set($small, 7);
						ncurses_mvwaddstr ($small, $cy+3, 24, $inv);
						ncurses_wcolor_set($small, 1);
					}
				}
				ncurses_wrefresh($small);
				$pressed = ncurses_getch($small);
				if(($pressed >= 48) and ($pressed <= 57 )and ((($cy == 0) and ($cx < 2))or(($cy == 1) and ($cx < 10))))
				{
					$c=1;
				}elseif(((($pressed >= 65) and ($pressed <= 90 ))or (($pressed >= 97) and ($pressed <= 122 )))and ($cx < 10) and ($cy > 0)){
					$c=1;
				}elseif( ($pressed == ENTER_KEY)and ($cx > 0)){
					if($cy==0)
					{
						ncurses_mvwaddstr ($small, $cy+3, 24, "__");
						ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
						$cy++;
						$cx=0;
					}
					else
					{
						$w1=0;
					}
				}elseif( $pressed == ESCAPE_KEY){
					ncurses_end();
					exit;
				}
				if( $pressed == NCURSES_KEY_BACKSPACE){
					if ($cx>0)
					{
						$tmp=substr($dato1[$cy],0,(strlen($dato1[$cy])-1));
						$dato1[$cy]=$tmp;
						if($cy==0)
						{
							ncurses_mvwaddstr ($small, $cy+3, 24, "__");
							ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
						}
						else
						{
							$tmp=substr($inv,0,(strlen($inv)-1));
							$inv=$tmp;
							ncurses_mvwaddstr ($small, $cy+3, 24, "_______________  ");
							ncurses_wcolor_set($small, 7);
							ncurses_mvwaddstr ($small, $cy+3, 24, $inv);
							ncurses_wcolor_set($small, 1);
						}
						$cx=$cx-1;
					}
					else
					{
						$inv="";
					}
				}
			}
			$host = "192.168.".$dato1[0].".1";
			$db = "pos";
			$user = "as01";
			$pass = $dato1[1];
			$connection=pg_connect("host=$host dbname=$db user=$user password=$pass");
			$w1=1;
			if ($connection)
			{
				$a="SI SE CONECTO";
				$fecha=date("Y-m-d",time());
				$query = "INSERT INTO pvct0001 VALUES (nextval('id_caja'),'$dato1[0]','$fecha','1183','0','$fecha')";
				$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
				$query = "SELECT max(f1) FROM pvct0001";
				$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
				$row = pg_fetch_array($result, 0);
				$d1=cadena($dato1[0],2);
				$d2=cadena($row[0],2);
				$h = fopen ($file01 , "w");
				fwrite($h,$d1.$d2);
				fclose($h);
				$fecha=date("mdy",time());
				$h = fopen ($file02, "w");
				fwrite($h,"1".$fecha."000000");
				fclose($h);
				$h = fopen ($file03, "w");
				fwrite($h,"00000".$fecha);
				fclose($h);
				$h = fopen ("va" , "w");
				fwrite($h," ");
				fclose($h);
				$w=0;
			}
			else
			{
				$a="NO HAY CONEXION";
			}
			ncurses_mvwaddstr ($small, 5, 24, $a);
			ncurses_wrefresh($small);
		}
		ncurses_clear();
		ncurses_end();
	}
}
function datper()
{
	global $codigo,$host,$password,$ccosto,$apellidos,$nombres,$nomsec,$numsec,$conectado,$cargo,$activo;
	if($conectado==1)
	{
		copy("http://$host/pos/archivos/personal","archivos/personal");
		copy("http://$host/pos/archivos/seccion","archivos/seccion");
	}
	$personal=file("archivos/personal");
	for($a=0;$a<count($personal);$a++)
	{
		$tmp = explode(",",$personal[$a]);
		$codigo[$a]    = $tmp[0];
		$nombres[$a]   = $tmp[1];
		$apellidos[$a] = $tmp[2];
		$ccosto[$a]    = $tmp[3];
		$password[$a]  = $tmp[4];
		$cargo[$a]  = $tmp[5];
		$activo[$a]  = $tmp[6];
	}
	$seccion=file("archivos/seccion");
	for($a=0;$a<count($seccion);$a++)
	{
		$pos = strrpos($seccion[$a],',');
		$nomsec[$a]=substr($seccion[$a],$pos+1);
		$numsec[$a]=substr($seccion[$a],0,$pos);
	}

}
function conexion($a = 1)
{
	global $conectado,$connection,$host,$db,$user,$passw,$file02,$w2,$alm;
	$c=0;
	if($a == 1)
	{
		ncurses_mvaddstr(1,3,"              ");
	}
	$nalm=$alm+0;
	//if($conectado==1)
	//{
	//	$s=shell_exec("ping -c 1 192.168.".$nalm.".1");
	//}else{
	$s=shell_exec("/bin/ping2 -U -w 1 -c 1 192.168.".$nalm.".1");
	//}
	$ls =  split("\n", $s);
	if(count($ls)==7)
	{
		if ($conectado==1)
		{
			pg_close($connection);
		}
		$connection=@pg_connect("host=$host dbname=$db user=$user password=$passw");
		if ($connection)
		{
			$c=1;
			$conectado=1;
			if($a == 1)
			{
				ncurses_mvaddstr(1,3,"              ");
				ncurses_color_set(3);
				ncurses_mvaddstr(1,3,"EN LINEA");
				ncurses_color_set(1);
			}
			$info = file_get_contents($file02); //Extraccion de informacion del archivo
			$enlin = substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
			if($enlin==0)
			{
				revisa();
			}
		}
	}
	if($c==0)
	{
		$conectado=0;
		if($a == 1)
		{
			ncurses_color_set(6);
			ncurses_mvaddstr(1,3,"FUERA DE LINEA");
			ncurses_color_set(1);
		}
	}
}
function hora($a,$b)
{
	global $columnas,$mes;
	$tmp=date("n",time());
	$fecha=$mes[$tmp-1]."/".date("j/Y",time());
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr($a,$b,$fecha);
	ncurses_mvaddstr($a+1,$b+3,date("h:i:s A",time()));
	ncurses_attroff(NCURSES_A_BOLD);
}
function cadena($cad, $con)
{
	$out="";
	$i=$con-strlen($cad);
	for($a=0;$a<$i;$a++)
	{
		$out.="0";
	}
	$out.=$cad;
	return $out;
}
function pantini()
{
	global $menu, $dato1, $small, $cy, $cx, $inv, $inv2;
	$cy=0;
	$cx=41;
	$inv="";
	$inv2="";
	ncurses_mvwaddstr ($small,1,1,"                                      ");
	ncurses_mvaddstr (22,2,"                                                                           ");
	for($a=0;$a<count($menu);$a++)
	{
		$out = $menu[$a];
		$dato1[$a]="";
		ncurses_attron(NCURSES_A_BOLD);
		ncurses_mvaddstr (15+$a, $cx-12, $out);
		ncurses_attroff(NCURSES_A_BOLD);
	}
	$dato1[7]="";
}
function pantmov()
{
	global $tot,$cy,$cx,$dato2,$t,$d1,$s,$dev,$vbol;
	ncurses_wborder($d1,0,0, 0,0, 0,0, 0,0);
	$cy=0;
	$cx=0;
	$vbol=0;
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(3,2,"No. TRANS :  ".$t);
	ncurses_attroff(NCURSES_A_BOLD);
	for($a=0;$a<3;$a++)
	{
		$dato2[$a]="";
		ncurses_mvwaddstr ($d1,$a+2, 17,"                                 ");
	}
	ncurses_wcolor_set($d1,9);
	ncurses_wattron($d1,NCURSES_A_BOLD);
	if(($s==0)and($dev==0)){
		ncurses_mvwaddstr($d1,1,1,"> OP - VENTA NORMAL     ");
	}elseif($s==1){
		ncurses_mvwaddstr($d1,1,1,"> OP - SUMA DE FACTURAS ");
	}elseif($dev==1){
		ncurses_wcolor_set($d1,10);
		ncurses_mvwaddstr($d1,1,1,"> OP - DEVOLUCION       ");
	}
	ncurses_wattroff($d1,NCURSES_A_BOLD);
	ncurses_wcolor_set($d1,1);
	ncurses_mvwaddstr($d1,2,1,"SEC. :__      ");
	ncurses_mvwaddstr($d1,3,1,"VEN. :____    ");
	ncurses_mvwaddstr($d1,4,1,"VALOR:________");
	ncurses_mvwaddstr($d1,6, 6,"                                           ");
}
function totcero()
{
	global $tot,$sum;
	ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
	ncurses_mvwaddstr($tot,1,1, "                                                                    ######  ");
	ncurses_mvwaddstr($tot,2,1, "                                                                   #      # ");
	ncurses_mvwaddstr($tot,3,1, "                                                                   #      # ");
	ncurses_mvwaddstr($tot,4,1, "                                                                   #      # ");
	ncurses_mvwaddstr($tot,5,1, "                                                                   #      # ");
	ncurses_mvwaddstr($tot,6,1, "                                                                   #      # ");
	ncurses_mvwaddstr($tot,7,1, "                                                                    ######  ");
	ncurses_mvwaddstr($tot,8,1, "                                                                            ");
	ncurses_mvwaddstr($tot,9,1, "                                                        TOTAL :          0= ");
	ncurses_mvwaddstr($tot,10,1,"                                                          IVA :          0= ");
	for($a=1;$a<=5;$a++)
	{
		ncurses_mvwaddstr($sum,$a+1,2,"                        ");
	}
}
function color()
{
	ncurses_start_color();
	ncurses_init_pair(1,NCURSES_COLOR_WHITE,NCURSES_COLOR_BLACK);
	ncurses_init_pair(2,NCURSES_COLOR_WHITE,NCURSES_COLOR_BLUE);
	ncurses_init_pair(3,NCURSES_COLOR_BLUE,NCURSES_COLOR_WHITE);
	ncurses_init_pair(4,NCURSES_COLOR_YELLOW,NCURSES_COLOR_BLUE);
	ncurses_init_pair(5,NCURSES_COLOR_GREEN,NCURSES_COLOR_BLUE);
	ncurses_init_pair(6,NCURSES_COLOR_RED,NCURSES_COLOR_WHITE);
	ncurses_init_pair(7,NCURSES_COLOR_BLUE,NCURSES_COLOR_BLACK);
	ncurses_init_pair(8,NCURSES_COLOR_BLACK,NCURSES_COLOR_WHITE);
	ncurses_init_pair(9,NCURSES_COLOR_WHITE,NCURSES_COLOR_YELLOW);
	ncurses_init_pair(10,NCURSES_COLOR_WHITE,NCURSES_COLOR_GREEN);
	ncurses_init_pair(11,NCURSES_COLOR_BLUE,NCURSES_COLOR_GREEN);
	ncurses_init_pair(12,NCURSES_COLOR_YELLOW,NCURSES_COLOR_BLACK);
}
function numg($a)
{
	global $tot,$vbol;
	$b=0;
	$c=strlen($a);
	$t=0;
	$dat=preg_split('//', $a, -1, PREG_SPLIT_NO_EMPTY);
	for($i=1;$i<8;$i++)
	{
		$num[$i]="";
		ncurses_mvwaddstr($tot,$i,1, "                                                                           ");
	}
	for($i=$c-1;$i>=0;$i--)
	{
		if($b==3)
		{
			//Pinta un Punto
			$num[1]="  ".$num[1];
			$num[2]="  ".$num[2];
			$num[3]="  ".$num[3];
			$num[4]="  ".$num[4];
			$num[5]="  ".$num[5];
			$num[6]="  ".$num[6];
			$num[7]="@ ".$num[7];
			$t+=2;
			$b=0;
		}
		switch($dat[$i])
		{
			case '-':
				$num[1]="         ".$num[1];
				$num[2]="         ".$num[2];
				$num[3]="         ".$num[3];
				$num[4]=" ######  ".$num[4];
				$num[5]="         ".$num[5];
				$num[6]="         ".$num[6];
				$num[7]="         ".$num[7];
				break;
			case 0:
				$num[1]=" ######  ".$num[1];
				$num[2]="#      # ".$num[2];
				$num[3]="#      # ".$num[3];
				$num[4]="#      # ".$num[4];
				$num[5]="#      # ".$num[5];
				$num[6]="#      # ".$num[6];
				$num[7]=" ######  ".$num[7];
				break;
			case 1:
				$num[1]="   ##    ".$num[1];
				$num[2]="  # #    ".$num[2];
				$num[3]="    #    ".$num[3];
				$num[4]="    #    ".$num[4];
				$num[5]="    #    ".$num[5];
				$num[6]="    #    ".$num[6];
				$num[7]="  #####  ".$num[7];
				break;
			case 2:
				$num[1]=" ######  ".$num[1];
				$num[2]="       # ".$num[2];
				$num[3]="       # ".$num[3];
				$num[4]=" ######  ".$num[4];
				$num[5]="#        ".$num[5];
				$num[6]="#        ".$num[6];
				$num[7]="#######  ".$num[7];
				break;
			case 3:
				$num[1]=" ######  ".$num[1];
				$num[2]="       # ".$num[2];
				$num[3]="       # ".$num[3];
				$num[4]="   ####  ".$num[4];
				$num[5]="       # ".$num[5];
				$num[6]="       # ".$num[6];
				$num[7]=" ######  ".$num[7];
				break;
			case 4:
				$num[1]="   #   # ".$num[1];
				$num[2]="  #    # ".$num[2];
				$num[3]=" #     # ".$num[3];
				$num[4]=" ####### ".$num[4];
				$num[5]="       # ".$num[5];
				$num[6]="       # ".$num[6];
				$num[7]="       # ".$num[7];
				break;
			case 5:
				$num[1]=" ######  ".$num[1];
				$num[2]="#        ".$num[2];
				$num[3]="#        ".$num[3];
				$num[4]="#######  ".$num[4];
				$num[5]="       # ".$num[5];
				$num[6]="       # ".$num[6];
				$num[7]=" ######  ".$num[7];
				break;
			case 6:
				$num[1]="  #      ".$num[1];
				$num[2]=" #       ".$num[2];
				$num[3]="#        ".$num[3];
				$num[4]="#######  ".$num[4];
				$num[5]="#      # ".$num[5];
				$num[6]="#      # ".$num[6];
				$num[7]=" ######  ".$num[7];
				break;
			case 7:
				$num[1]="######## ".$num[1];
				$num[2]="      #  ".$num[2];
				$num[3]="     #   ".$num[3];
				$num[4]="    #    ".$num[4];
				$num[5]="    #    ".$num[5];
				$num[6]="    #    ".$num[6];
				$num[7]="    #    ".$num[7];
				break;
			case 8:
				$num[1]=" ######  ".$num[1];
				$num[2]="#      # ".$num[2];
				$num[3]="#      # ".$num[3];
				$num[4]=" ######  ".$num[4];
				$num[5]="#      # ".$num[5];
				$num[6]="#      # ".$num[6];
				$num[7]=" ######  ".$num[7];
				break;
			case 9:
				$num[1]=" ######  ".$num[1];
				$num[2]="#      # ".$num[2];
				$num[3]="#      # ".$num[3];
				$num[4]=" ####### ".$num[4];
				$num[5]="       # ".$num[5];
				$num[6]="      #  ".$num[6];
				$num[7]="     #   ".$num[7];
				break;
		}
		$t+=9;
		$b++;
	}
	for($i=1;$i<8;$i++)
	{
		ncurses_mvwaddstr($tot,$i,77-$t,$num[$i]);
	}
	$n=number_format($a);
	ncurses_mvwaddstr($tot,9,75-strlen($n),$n);
	$iva=($a-$vbol)*0.15967;
	$iva=round($iva/1)*1;
	$tmp=number_format($iva);
	ncurses_mvwaddstr($tot,10,75-strlen($tmp),$tmp);
}
function pantreg()
{
	global $rs,$sum,$datsum1,$datsum2,$datsum3;
	$i=1;
	$j=$rs;
	if($rs>5)
	{
		$i=$rs-4;
		$j=5;
	}
	for($a=1;$a<=$j;$a++)
	{
		ncurses_mvwaddstr($sum,$a+1,2,$i);
		ncurses_mvwaddstr($sum,$a+1,8-strlen($datsum1[$i-1]),$datsum1[$i-1]);
		ncurses_mvwaddstr($sum,$a+1,14-strlen($datsum2[$i-1]),$datsum2[$i-1]);
		ncurses_mvwaddstr($sum,$a+1,26-strlen($datsum3[$i-1]),$datsum3[$i-1]);
		$i++;
	}
	ncurses_wrefresh($sum);
}
function menu0()
{
	global $fecnrep,$nrep;
	ncurses_color_set(4);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(24,2,"F5-CERRAR");
	$m=substr($fecnrep,0,2);
	$d=substr($fecnrep,2,2);
	$a=substr($fecnrep,4,2);
	ncurses_mvaddstr(24,52,"No. REP : ".$nrep." DE ".$d."/".$m."/".$a);
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(1);
}
function menu1()
{
	global $nom;
	ncurses_color_set(3);
	ncurses_mvaddstr(24,1,"                                                                              ");
	ncurses_color_set(2);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(24,1,"ESC-CERO");
	ncurses_mvaddstr(24,10,"F2-DEVL");
	ncurses_mvaddstr(24,18,"F5-SUMA");
	ncurses_mvaddstr(24,26,"F6-CALC");
	ncurses_mvaddstr(24,34,"F7-ARCH");
	ncurses_mvaddstr(24,42,"F9-SALIDA");
	ncurses_mvaddstr(24,52,"F10-AbCAJ");
	ncurses_mvaddstr(24,78-strlen($nom),$nom);
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(1);
}
function menu2()
{
	global $nom;
	ncurses_color_set(3);
	ncurses_mvaddstr(24,1,"                                                                              ");
	ncurses_color_set(2);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(24,20,"F3 - FnSUM");
	ncurses_mvaddstr(24,34,"F9 - SALIDA");
	ncurses_mvaddstr(24,48,"F10 - AbCAJ");
	ncurses_mvaddstr(24,78-strlen($nom),$nom);
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(1);
}
function menu3()
{
	global $nom;
	ncurses_color_set(3);
	ncurses_mvaddstr(24,1,"                                                                              ");
	ncurses_color_set(2);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(24,20,"ESC - FnDEV");
	ncurses_mvaddstr(24,34,"F9 - SALIDA");
	ncurses_mvaddstr(24,48,"F10 - AbCAJ");
	ncurses_mvaddstr(24,78-strlen($nom),$nom);
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(1);
}
function menu4()
{
	global $nom,$check;
	$check=0;
	ncurses_color_set(3);
	ncurses_mvaddstr(24,1,"                                                                              ");
	ncurses_color_set(2);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr(24,2,"CODIGO DE SEGURIDAD : ");
	ncurses_mvaddstr(24,78-strlen($nom),$nom);
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(3);
	$cx=0;
	$q1=1;
	$clave1="";
	$inv="";
	while($q1==1)
	{
		ncurses_move(24,$cx+24);
		if($c == 1){ //Ingresaron una letra o numero
			$clave1.=chr($pressed);
			$c=0;
			$cx++;
			ncurses_mvaddstr (24, 24,"                  ");
			$inv.="#";
			ncurses_mvaddstr (24, 24, $inv);
		}
		$pressed = ncurses_getch();
		if(($pressed >= 48) and ($pressed <= 57 )and ($cx < 13))
		{
			$c=1;
		}elseif($pressed == ENTER_KEY){
			$clave2=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
			if($clave1==$clave2)
			{
				$check=1;
			}
			$q1=0;
		}elseif( $pressed == ESCAPE_KEY){
			$q1=0;
		}if($pressed == NCURSES_KEY_BACKSPACE){
			if($cx>0)
			{
				$tmp=substr($clave1,0,(strlen($clave1)-1));
				$clave1=$tmp;
				ncurses_mvaddstr (24, 24,"                  ");
				$tmp=substr($inv,0,(strlen($inv)-1));
				$inv=$tmp;
				ncurses_mvaddstr (24,24, $inv);
				$cx=$cx-1;
			}
		}
		ncurses_refresh();
	}
}
function datosape($fileape)
{
	global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj;
	$info = file_get_contents($fileape); //Extraccion de informacion del archivo
	$estado=substr($info,0,1);
	$horaape=substr($info,1,8);
	$horacie=substr($info,9,8);
	$ntran=substr($info,17,4);
	$nape=substr($info,21,4);
	$vtotal=substr($info,25,13);
	$nrepape=substr($info,38,5);
	$cj=substr($info,43,4);
}
function envinf($dia,$mes,$ano)
{
	global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$alm,$caj,$t,$file02;
	$mes=cadena($mes,2);
	$dia=cadena($dia,2);
	$ano=cadena($ano,2);
	$ven="v".$mes.$dia.$ano.$alm.".".$caj;
	$tran="t".$mes.$dia.$ano.$alm.".".$caj;
	$ape="a".$mes.$dia.$ano.$alm.".".$caj;
	if(file_exists($ven))
	{
		$nalm=$alm+0;
		$host="192.168.".$nalm.".1";
		$connection = pg_connect ("host=$host dbname='pos' user='as01' password='alfutbol'");
		if($connection)
		{
			$fecha1=$mes.$dia.$ano;
			$fecha2=date("mdy",time());
			$idven=$alm.$caj.$fecha1;
			$bat="chmod 777 ".$ven;
			exec($bat);
			$query = "SELECT * FROM pvmv0001 WHERE f1 = '$idven' ";
			$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
			$rows = pg_num_rows($result);
			datosape($ape);
			if($rows==0) //Inicializar la caja
			{
				$fec="20".$ano."-".$mes."-".$dia;
				revcierre($idven);
				datosape($ape);
				$query = "INSERT INTO pvmv0001 values ('$idven','$alm','$caj','$fec','1','$horaape','$horacie','0','0','0','$nrepape','$cj','0' )";
				$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
				$ftmp=date("Y-m-d",time());
				$query = "UPDATE pvct0001 SET f5='$nrepape',f6='$fec' WHERE f1='$caj' ";
				$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
			}
			datosape($ape);
			$fo = fopen($ven, 'r');
			$ftpuser="on".$alm."00";
			$conftp = ftp_connect($host);
			$logftp = ftp_login($conftp, $ftpuser, "3107777");
			if(ftp_fput($conftp, $ven, $fo, FTP_BINARY))
			{
				$query = "COPY pvmv0002 FROM '/home/on".cadena($alm,2)."00/$ven' USING DELIMITERS ','";
				$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
				$query = "UPDATE pvmv0001 SET f5='$estado',f7='$horacie',f8='$ntran',f9='$nape',f10='$vtotal' WHERE f1='$idven' ";
				$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
				$bat="rm ".$ven;
				exec($bat);
				if($fecha1==$fecha2)
				{
					$trans=cadena($t,6);
					$h = fopen ($file02, "w");
					fwrite($h,"1".$fecha1.$trans);
					fclose($h);
				}
				ftp_delete($conftp, $ven);
			}
			ftp_close($conftp);
			fclose($fo);
			pg_close($connection);
		}
	}
}
function revisa()
{
	global $alm,$caj;
	$s=shell_exec("ls v*");
	if($s!="")
	{
		$ls =  split("\n", $s);
		for($a=0;$a<count($ls)-1;$a++)
		{
			$pos = strrpos($ls[$a],'v');
			$archivo[$a]=substr($ls[$a],$pos+1);
			$m=substr($archivo[$a],0,2);
			$d=substr($archivo[$a],2,2);
			$an=substr($archivo[$a],4,2);
			envinf($d,$m,$an);
		}
	}
}
function bloqcaja($a)
{
	global $conectado,$calc,$di,$opeim,$arrim,$px,$pt;
	switch($a)
	{
		case 1:
			$t="   HAY UN ERROR CON EL NUMERO DE REPOSICION - COMUNIQUESE CON LA OFICINA     ";
			break;
		case 2:
			$t="                   ESTA CAJA YA ESTA CERRADA Y TOTALIZADA                    ";
			break;
		case 3:
			$t="             LA FECHA ACTUAL ES INFERIOR A LA ULTIMA VEZ UTILIZADA          ";
			break;
	}
	$ncurse = ncurses_init();
	color();
	$fullscreen = ncurses_newwin ( 0, 0, 0, 0);
	ncurses_border(0,0, 0,0, 0,0, 0,0);
	ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
	$t1 = ncurses_newwin(6, 40, 1, 20);
	ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
	$t2 = ncurses_newwin(4, 50, 2, 15);
	ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
	ncurses_wcolor_set($t2,2);
	ncurses_wattron($t2,NCURSES_A_BOLD);
	ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
	ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj);
	ncurses_wattron($t2,NCURSES_A_BOLD);
	$posx=($columnas-50)/2;
	$posy=($lineas-12)/2;
	conexion();
	ncurses_timeout(10);
	ncurses_color_set(6);
	ncurses_mvaddstr(12,1,"                            CAJA BLOQUEADA                                   ");
	ncurses_mvaddstr(13,1,$t);
	ncurses_color_set(1);
	ncurses_refresh();
	if($conectado==1)
	{
		revisa();
	}
	while(1)//Bloqueo de la caja
	{
		hora(8,30);
		$pressed = ncurses_getch();
		if($pressed == NCURSES_KEY_F6){
		//--------------------------------CALCULADORA DESPUES DEL CIERRE------------------
			calcula();
			ncurses_border(0,0, 0,0, 0,0, 0,0);
			ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
			$t1 = ncurses_newwin(6, 40, 1, 20);
			ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
			$t2 = ncurses_newwin(4, 50, 2, 15);
			ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
			ncurses_wcolor_set($t2,2);
			ncurses_wattron($t2,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
			ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj);
			ncurses_wattron($t2,NCURSES_A_BOLD);
			$posx=($columnas-50)/2;
			$posy=($lineas-12)/2;
			conexion();
			ncurses_timeout(10);
			ncurses_color_set(6);
			ncurses_mvaddstr(12,1,"                            CAJA BLOQUEADA                                   ");
			ncurses_mvaddstr(13,1,$t);
			ncurses_color_set(1);
			ncurses_mvaddstr(19,1,"                                                                       ");
			ncurses_refresh();
		}
		ncurses_wrefresh($t1);
		ncurses_wrefresh($t2);
		ncurses_refresh();
	}
}
function cierrecjbd($horacie,$idven)
{
	global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$alm,$caj,$host;
	$connection2 = pg_connect ("host=$host dbname='pos' user='as01'password='alfutbol'");
	$filedia=substr($idven,4,6).$alm.".".$caj;
	if(file_exists($filedia))
	{	
		$fileape="a".substr($idven,4,6).$alm.".".$caj;
		$query = "SELECT f2 FROM pvmv0002 WHERE f1='$idven' ";
		$result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
		$rows = pg_num_rows($result);
		$query = "SELECT count(f1) AS f1 FROM pvmv0002 WHERE f1='$idven' ";
		$result = pg_query($connection2, $query)or die("Error inquery: $query. " . pg_last_error($connection2));
		$nt=pg_fetch_result($result, 0, 'f1');
		$ventas=file($filedia);
		$tmp=count($ventas);
		if(($nt!=$rows)or($tmp!=$rows))
		{
			echo "LOS ARCHIVOS NO COINCIDEN SE CORRE PROCESO\n";
			$query = "BEGIN";
			$result = pg_query($connection2,$query) or die("Error in query: $query. " . pg_last_error($connection2));
			$a=0;
			$query = "DELETE FROM pvmv0002 WHERE f1='$idven' ";
			$result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
			if(!$result)
			{
				$a=1;
			}
			$fo = fopen($filedia, 'r');
			$alm = cadena($alm,2);
			$ftpuser="on".$alm."00";
			$conftp = ftp_connect($host);
			$logftp = ftp_login($conftp, $ftpuser, "3107777");
			if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia, $fo, FTP_BINARY))
			{
				$query = "COPY pvmv0002 FROM '/home/on".cadena($alm,2)."00/$filedia' USING DELIMITERS ','";
				$result = pg_query($connection2, $query);
				if(!$result)
				{
					$a=1;
				}
			}else{
				$a=1;
			}
			$query = ($a==0)?"COMMIT":"ROLLBACK";
			$result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
		}
		$query = "UPDATE pvmv0001 SET f5=2,f7='$horacie',f8=(SELECT count(f1) FROM pvmv0002 WHERE f1='$idven'),f10=(SELECT sum(f8) FROM pvmv0002 WHERE f1='$idven') WHERE f1='$idven' ";
		$result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
		$query = "SELECT f10 FROM pvmv0001 WHERE f1='$idven' ";
		$result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
		$ventatotal=pg_fetch_result($result, 0, f10);
		$ventatotal+=0;
		datosape($fileape);
		if($vtotal!=$ventatotal)
		{
			$vtotal=cadena($ventatotal,13);//Numero de transaccion
			$h = fopen ($fileape, "w");
			fwrite($h,$estado.$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
			fclose($h);
		}
	}
	pg_close($connection2);
}
function revcierre($i)
{
	global $connection,$alm,$caj,$horacie;
	$tm1 = substr($i,4);
	$s=shell_exec("ls /home/on".cadena($alm,2).cadena($caj,2)."/programa/a*");
	if($s!="")
	{
		$ls = split("\n", $s);
		for($a=count($ls)-1;$a>=0;$a--)
		{
			$tmp = explode("/",$ls[$a]);
			$fec2=substr($tmp[4],1,6);
			if($fec2==$tm1)
			{
				while($a!=0)
				{
					$tmp = explode("/",$ls[$a-1]);
                        		$fec1=substr($tmp[4],1,6);
					datosape($tmp[4]);
					$idven=$alm.$caj.$fec1;
					$query = "SELECT * FROM pvmv0001 WHERE f1='$idven' AND f5=2";
					$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
					$rows = pg_num_rows($result);
					if($rows==0)
					{
						cierrecjbd($horacie,$idven);
						$a--;
					}else{
						$a=0;
					}
				}
			}
		}
	}
}
function apcajon()
{
	global $fileape,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$connection,$conectado,$idven;
	$fp=popen("/usr/bin/lpr -P lp","w");
	fputs($fp,chr(27));
	fputs($fp,"p");
	fputs($fp,chr(0));
	fputs($fp,chr(25));
	fputs($fp,chr(250));
	pclose ($fp);
	datosape($fileape);
	$nape++;
	$nape=cadena($nape,4);
	$h = fopen ($fileape, "w");
	fwrite($h,$estado.$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
	fclose($h);
	conexion();
	if($conectado==1)
	{
		$query = "UPDATE pvmv0001 SET f9='$nape' WHERE f1='$idven'";
		$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	}
}
function intransaccion()
{
	global $idven,$tmp,$t,$horat,$dato1,$dato2,$iva,$idev,$cdev,$efec,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$filedia,$s,$fileape,$conectado,$file02,$fecha,$tran,$fileven,$enlin,$connection,$dev,$nbol,$vbol;
	$tmp=$idven.",".$t.",".$horat.",".$dato2[1].",".$dato1[0].",".$dato2[0].",".$iva.",".$dato2[2].",".$idev.",".$cdev.",".$efec.",".$nbol.",".$vbol."\n";
	$h = fopen ($filedia, "a");
	fwrite($h,$tmp);
	fclose($h);
	conexion();
	datosape($fileape);
	$ntran++;
	$ntran=cadena($ntran,4);
	$vtotal+=$dato2[2];
	$vtotal=cadena($vtotal,13);
	$h = fopen ($fileape, "w");
	fwrite($h,$estado.$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
	fclose($h);
	if(($s==0)and($dev==0))
	{
		apcajon();
	}
	if($conectado==0)
	{
		$h = fopen ($file02, "w");
		fwrite($h,"0".$fecha.$tran);
		fclose($h);
		$h = fopen ($fileven, "a");
		fwrite($h,$tmp);
		fclose($h);
	}
	else
	{
		$h = fopen ($file02, "w");
		fwrite($h,$enlin.$fecha.$tran);
		fclose($h);
		$query = "INSERT INTO pvmv0002 values ('$idven','$t','$horat','$dato2[1]','$dato1[0]','$dato2[0]','$iva','$dato2[2]','$idev','$cdev','$efec','$nbol','$vbol')";
		$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	}
	$t++;//numero de transaccion
}
function actsuma()
{
	global $idven,$tmp,$t,$horat,$dato1,$dato2,$iva,$idev,$cdev,$efec,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$filedia,$s,
	$fileape,$conectado,$file02,$fecha,$tran,$fileven,$enlin,$connection,$nbol,$vbol;
	$h = fopen ($filedia, "r+");
	fseek($h, -6, SEEK_END);
	$tm=$efec.",".$nbol.",".$vbol."\n";
	fwrite($h,$tm);
	fclose($h);
	if($conectado==0)
	{
		$h = fopen ($fileven, "r+");
		fseek($h, -6, SEEK_END);
		$tm=$efec.",".$nbol.",".$vbol."\n";
		fwrite($h,$tm);
		fclose($h);
	}else{
		if($conectado==1)
		{
			$n=$t-1;
			$query = "UPDATE pvmv0002  SET f11='$efec',f12='$nbol',f13='$vbol' WHERE f1='$idven' AND f2='$n'";
			$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
		}
	}
	apcajon();

}
function cambio($z)
{
	global $tot,$dato2,$efec,$totsum,$nbol,$vbol;
	//$valor=$dato2[2]+$vbol;
	$valor=$dato2[2];
	if($z==2)
	{
		//$valor=$totsum+$vbol;
		$valor=$totsum;
	}
	$u=1;
	$ux=0;
	$uc=0;
	$efec="";
	$cambio=0;
	ncurses_mvwaddstr($tot,10,2, "EFECTIVO : ");
	while($u==1)
	{
		hora(1,61);
		ncurses_move(26,20);
		if($uc==1)
		{
			$efec.=chr($pressed);
			ncurses_mvwaddstr ($tot,10,13,"                                               ");
			$tm=number_format($efec);
			ncurses_mvwaddstr ($tot,10,23-strlen($tm),$tm);
			$ux++;
			$uc=0;
		}
		$pressed = ncurses_getch($tot);
		if( $pressed == ENTER_KEY){
			$efec = ($ux==0)?$valor:$efec+0;
			if($efec>=$valor)
			{
				$cambio=$efec-$valor;
				if($ux==0)
				{
					$cambio=0;
					$efec=$valor;
				}
				ncurses_mvwaddstr ($tot,10,13,"                                               ");
				$tm=number_format($efec);
				ncurses_mvwaddstr ($tot,10,23-strlen($tm),$tm);
				ncurses_mvwaddstr ($tot,10,25,"CAMBIO   : ");
				$tm=number_format($cambio);
				ncurses_mvwaddstr ($tot,10,45-strlen($tm),$tm);
				$u=0;
				if($z==1)
				{
					intransaccion();
				}
				else
				{
					//MODIFICA EL ULTIMO REGISTRO DE LA SUMA
					actsuma();
				}
			}
		}elseif(($pressed >= 48) and ($pressed <= 57 )and ($ux < 12)){
			$uc=1;
		}elseif( $pressed == NCURSES_KEY_BACKSPACE){
			if ($ux>0)
			{
				$tmp=substr($efec,0,(strlen($efec)-1));
				$efec=$tmp;
				ncurses_mvwaddstr ($tot,10,13,"              ");
				$tm=number_format($efec);
				ncurses_mvwaddstr ($tot,10,23-strlen($tm),$tm);
				$ux--;
			}
		}
		ncurses_wrefresh($tot);
		ncurses_refresh();
	}
}
function bolsas($z)
{
	global $tot,$dato2,$totsum,$nbol,$rs,$ef,$s,$d1,$vbol,$d1;
	ncurses_wattron($d1,NCURSES_A_BOLD);
	ncurses_mvwaddstr ($d1,6, 6,"                                        ");
	ncurses_wattroff($d1,NCURSES_A_BOLD);
	ncurses_wrefresh($d1);
	$bolsa = 30;
	$tr=0;//Total de registros
	$valor=$dato2[2];
	if($z==2)
	{
		$tr=$ts;
		$valor=$totsum;
	}
	$u=1;
	$ux=0;
	$uc=0;
	$nbol="";
	ncurses_mvwaddstr($tot,9,2, "BOLSAS :                   ");
	while($u==1)
	{
		hora(1,61);
		ncurses_move(26,20);
		if($uc==1)
		{
			$nbol.=chr($pressed);
			ncurses_mvwaddstr ($tot,9,13,"              ");
			$tm=number_format($nbol);
			ncurses_mvwaddstr ($tot,9,23-strlen($tm),$tm);
			$ux++;
			$uc=0;
		}
		$pressed = ncurses_getch($tot);
		if( $pressed == ENTER_KEY){
			$nbol = ($ux==0)?0:$nbol+0;
			ncurses_mvwaddstr ($tot,9,13,"              ");
			$tm=number_format($nbol);
			ncurses_mvwaddstr ($tot,9,23-strlen($tm),$tm);
			if(($nbol>=0)and($nbol<=20))
			{
				$vbol=$bolsa*$nbol;
				$tmvalor = $valor + $vbol;
				numg($tmvalor);
				ncurses_wattron($d1,NCURSES_A_BOLD);
				ncurses_mvwaddstr ($d1,6, 6,"ENTER PARA CONFIRMAR O ESC PARA CANCELAR");
				ncurses_wattroff($d1,NCURSES_A_BOLD);
				ncurses_wrefresh($d1);
				ncurses_refresh();
				ncurses_wrefresh($tot);
				$v=1;
				$g=0;
				while($v==1)
				{
					hora(1,61);
					ncurses_move(22,47);
					$pressed = ncurses_getch($d1);
					if ($pressed == ENTER_KEY)
					{
						if($nbol>0)
						{
						  $fp=popen("/usr/bin/lpr -P lp","w");
						  $tm1="No. BOLSAS : $nbol - IMPUESTO: $ ".number_format($vbol,0,",",".")." \n";
						  fputs($fp,$tm1);
						  fputs($fp,chr(27));
						  fputs($fp,chr(113));
						  pclose ($fp);
						}
						$v=0;
						$u=0;
					}elseif( $pressed == ESCAPE_KEY){
						$v=0;
						$u=1;
						$ux=0;
						$uc=0;
						$nbol="";
						$vbol=0;
						numg($valor);
						ncurses_mvwaddstr($tot,9,2, "BOLSAS :                 ");
						ncurses_wrefresh($tot);
						ncurses_wattron($d1,NCURSES_A_BOLD);
						ncurses_mvwaddstr ($d1,6, 6,"                                        ");
						ncurses_wattroff($d1,NCURSES_A_BOLD);
						ncurses_wrefresh($d1);
					}
				}
				if($u==0)
				{
				    if($ef==0)
				    {
					if($z==1)
					{
						intransaccion();
					}
					else
					{
						//MODIFICA EL ULTIMO REGISTRO DE LA SUMA
						actsuma();
					}
				    }else{
					ncurses_wattron($d1,NCURSES_A_BOLD);
					ncurses_mvwaddstr ($d1,6, 6,"                                        ");
					ncurses_mvwaddstr ($d1,6, 6,"       DIGITE EFECTIVO ENTREGADO        ");
					ncurses_wattroff($d1,NCURSES_A_BOLD);
					ncurses_refresh();
					ncurses_wrefresh($d1);
					cambio($z);
				    }
				}
			}else{
			      $v=0;
			      $u=1;
			      $ux=0;
			      $uc=0;
			      $nbol="";
			      $vbol=0;
			      numg($valor);
			      ncurses_mvwaddstr($tot,9,2, "BOLSAS :                 ");
			      ncurses_wrefresh($tot);
			      ncurses_wattron($d1,NCURSES_A_BOLD);
			      ncurses_mvwaddstr ($d1,6, 6,"                                        ");
			      ncurses_wattroff($d1,NCURSES_A_BOLD);
			      ncurses_wrefresh($d1);
			}
		}elseif(($pressed >= 48) and ($pressed <= 57 )and ($ux < 12)){
			$uc=1;
		}elseif( $pressed == NCURSES_KEY_BACKSPACE){
			if ($ux>0)
			{
				$tmp=substr($nbol,0,(strlen($nbol)-1));
				$nbol=$tmp;
				ncurses_mvwaddstr ($tot,9,13,"              ");
				$tm=number_format($nbol);
				ncurses_mvwaddstr ($tot,9,23-strlen($tm),$tm);
				$ux--;
			}
		}
		ncurses_wrefresh($tot);
		ncurses_refresh();
	}
}
function bloqtec()
{
	global $pressed;
	if($pressed == NCURSES_KEY_PRINT){
		$gfd=0;
	}
}
function registros()
{
	global $regi,$filedia;
	if(file_exists($filedia))
	{
		$ls = shell_exec("tail -n 5 $filedia");
		$arr = explode("\n",$ls);
		$regi = ncurses_newwin(10, 31, 12, 20);
		ncurses_wcolor_set($regi,1);
		ncurses_wborder($regi,0,0, 0,0, 0,0, 0,0);
		ncurses_wcolor_set($regi,11);
		ncurses_wattron($regi,NCURSES_A_BOLD);
		ncurses_mvwaddstr ($regi,1,1,"     ULTIMOS 5 REGISTROS     ");
		ncurses_wattron($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,1,"No.");
		ncurses_wattroff($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,4," ");
		ncurses_wattron($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,5,"SEC.");
		ncurses_wattroff($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,9," ");
		ncurses_wattron($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,10,"VEND.");
		ncurses_wattroff($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,15,"          ");
		ncurses_wattron($regi,NCURSES_A_UNDERLINE);
		ncurses_mvwaddstr($regi,2,25,"VALOR");
		ncurses_wattroff($regi,NCURSES_A_UNDERLINE);
		ncurses_wattroff($regi,NCURSES_A_BOLD);
		ncurses_wcolor_set($regi,1);
		for($a=0;$a<count($arr)-1;$a++)
		{
			$tm = explode(",",$arr[$a]);
			ncurses_mvwaddstr($regi,$a+3,4-strlen($tm[1]),$tm[1]);
			ncurses_mvwaddstr($regi,$a+3,9-strlen($tm[5]),$tm[5]);
			ncurses_mvwaddstr($regi,$a+3,14-strlen($tm[3]),$tm[3]);
			ncurses_mvwaddstr($regi,$a+3,29-strlen($tm[7]),number_format($tm[7]));
		}
		ncurses_wcolor_set($regi,2);
		ncurses_wattron($regi,NCURSES_A_BOLD);
		ncurses_mvwaddstr ($regi,8,19,"ESC - SALIR");
		ncurses_wcolor_set($regi,1);
		ncurses_wattroff($regi,NCURSES_A_BOLD);
		ncurses_wrefresh($regi);
		$v=1;
		while($v==1)
		{
			hora(1,61);
			$pressed = ncurses_getch();
			if ($pressed == ESCAPE_KEY)
			{
				$v=0;
			}
		}
		ncurses_delwin($regi);
	}
	
}
function calcula()
{
	global $calc,$di,$opeim,$arrim,$px,$pt,$dt;
	$res=0;
	$calc = ncurses_newwin(16, 20, 7, 8);
	ncurses_wcolor_set($calc,1);
	ncurses_wborder($calc,0,0, 0,0, 0,0, 0,0);
	ncurses_wcolor_set($calc,11);
	ncurses_wattron($calc,NCURSES_A_BOLD);
	ncurses_mvwaddstr ($calc,1,1,"    CALCULADORA   ");
	ncurses_wcolor_set($calc,8);
	ncurses_mvwaddstr ($calc,12,1,">>                ");
	ncurses_wcolor_set($calc,12);
	ncurses_mvwaddstr ($calc,13,1,"SbTot>>           ");
	ncurses_mvwaddstr ($calc,13,8,"           ");
	ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
	ncurses_wcolor_set($calc,2);
	ncurses_mvwaddstr ($calc,14,8,"ESC - SALIR");
	ncurses_wcolor_set($calc,1);
	ncurses_wattroff($calc,NCURSES_A_BOLD);
	ncurses_wrefresh($calc);
	$v=1;//Indicador de ciclo
	$p=0;//Indicador de dato valido
	$px=0;//Posicion en X
	$pt=0;//Indicador de punto
	$dt=0;// Numero de datos en la calculadora
	$di=0;//Datos a imprimir en pantalla
	for($i=0;$i<=50;$i++)
	{
		$arrim[$i]="";
		$opeim[$i]="";
	}
	$dato="";
	$datotmp=0;
	$opertmp1=0;
	$opertmp2=0;
	pintacalc();
	while($v==1)
	{
		hora(1,61);
		ncurses_move(19,11+$px);
		if($p==1)
		{
			$p=0;
			if(($pressed==42) or ($pressed==43) or ($pressed==45) or ($pressed==47))
			{
				$di++;
				$opeim[$di]=chr($pressed);
				$opertmp2=$opertmp1;
				$opertmp1=$pressed;
				if(($dt!=0)and($px!=0))
				{
					$arrim[$di]=number_format($dato,2);
					if($dt==1)
					{
						$res=$dato;
					}else{
						switch($opertmp2)
						{
							case 42:
								$res=$res*$dato;
								break;
							case 43:
								$res=$res+$dato;
								break;
							case 45:
								$res=$res-$dato;
								break;
							case 47:
								$res=$res/$dato;
								break;
						}
					}
				}else{
					$dt++;
					if($dt==1)
					{
						$arrim[$di]=number_format($datotmp,2);
						$res=$datotmp;
					}elseif($dt==0){
						$arrim[$di]=number_format(0,2);
						$res=0;
					}else{
						$arrim[$di]=number_format(0,2);
					}
				}
				ncurses_wattron($calc,NCURSES_A_BOLD);
				ncurses_wcolor_set($calc,12);
				ncurses_mvwaddstr ($calc,13,8,"          ");
				ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
				ncurses_wattroff($calc,NCURSES_A_BOLD);
				ncurses_wcolor_set($calc,1);
				$dato="";
				pintacalc();
			}else{
				if($pressed==46)
				{
					$pt=1;
				}
				if($px==0)
				{
					$dt++;
				}
				$dato.=chr($pressed);
				ncurses_wcolor_set($calc,8);
				ncurses_mvwaddstr ($calc,12,3,"              ");
				ncurses_mvwaddstr ($calc,12,3,$dato);
				ncurses_wcolor_set($calc,1);
				$px++;
			}
		}
		$pressed = ncurses_getch();
		if( ($pressed >= 42) and ($pressed <= 57) and ($pressed != 44) and ($px<13) and ( ($pressed != 46)or(($pressed == 46)and($pt==0)) ) )
		{
			$p=1;
		}elseif (($pressed == 32)and($px==0))
		{
			$dato="";
			$datotmp=0;
			$opertmp1=0;
			$opertmp2=0;
			for($i=0;$i<=$dt;$i++)
			{
				$arrim[$i]="";
				$opeim[$i]="";
			}
			$dt=0;
			$di=0;
			$res=0;
			ncurses_wattron($calc,NCURSES_A_BOLD);
			ncurses_wcolor_set($calc,12);
			ncurses_mvwaddstr ($calc,13,8,"          ");
			ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
			ncurses_wattroff($calc,NCURSES_A_BOLD);
			pintacalc();
		}elseif ($pressed == ESCAPE_KEY)
		{
			$v=0;
		}elseif( $pressed == NCURSES_KEY_BACKSPACE){
			if ($px>0)
			{
				$tmp=substr($dato,0,strlen($dato)-1);
				$dato=$tmp;
				ncurses_wcolor_set($calc,8);
				ncurses_mvwaddstr ($calc,12,3,"              ");
				ncurses_mvwaddstr ($calc,12,3,$dato);
				ncurses_wcolor_set($calc,1);
				if($px==1)
				{
					$dt--;
				}
				$px--;
			}
		}elseif ($pressed == ENTER_KEY)
		{
			if($dt!=0)
			{
				if($px!=0)
				{
					$di++;
					$arrim[$di]=number_format($dato,2);
					$opeim[$di]=" ";
				}
				switch($opertmp1)
				{
					case 0:
						$res=$dato;
						break;
					case 42:
						$res=$res*$dato;
						break;
					case 43:
						$res=$res+$dato;
						break;
					case 45:
						$res=$res-$dato;
						break;
					case 47:
						$res=$res/$dato;
						break;
				}
				ncurses_wattron($calc,NCURSES_A_BOLD);
				ncurses_wcolor_set($calc,12);
				ncurses_mvwaddstr ($calc,13,8,"          ");
				ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
				ncurses_wattroff($calc,NCURSES_A_BOLD);
				ncurses_wcolor_set($calc,1);
				$di++;
				$arrim[$di]=number_format($res,2);
				$opeim[$di]="=";
				$iv=$res*0.15967;
				$iv=round($iv/1)*1;
				$ba=$res-$iv;
				$di++;
				$arrim[$di]=number_format($ba,2);
				$opeim[$di]="Base";
				$di++;
				$arrim[$di]=number_format($iv,2);
				$opeim[$di]="Iva";
				pintacalc();
				$datotmp=$res;
				$dato="";
				$opertmp1=0;
				$opertmp2=0;
				$dt=0;
				$res=0;
			}
		}
		ncurses_wrefresh($calc);
		ncurses_refresh();
	}
	ncurses_delwin($calc);
	$dato="";
	$datotmp=0;
	$opertmp1=0;
	$opertmp2=0;
	for($i=0;$i<=$dt;$i++)
	{
		$arrim[$i]="";
		$opeim[$i]="";
	}
}
function pintacalc()
{
	global $calc,$di,$opeim,$arrim,$px,$pt;
	$i=1;
	$j=$di;
	for($a=0;$a<10;$a++)
	{
		ncurses_mvwaddstr ($calc,$a+2,1,"                  ");
	}
	if($di>10)
	{
		$i=$di-9;
		$j=10;
	}
	for($a=0;$a<$j;$a++)
	{
		ncurses_wattron($calc,NCURSES_A_BOLD);
		if($opeim[$a+$i]=="=")
		{
			ncurses_wcolor_set($calc,5);
			ncurses_mvwaddstr($calc,2+$a,18-strlen($arrim[$a+$i]),$arrim[$a+$i].$opeim[$a+$i]);
		}elseif($opeim[$a+$i]=="Iva")
		{
			ncurses_wcolor_set($calc,4);
			ncurses_mvwaddstr($calc,2+$a,14-strlen($arrim[$a+$i]),$opeim[$a+$i]." ".$arrim[$a+$i]." ");
		}elseif($opeim[$a+$i]=="Base")
		{
			ncurses_wcolor_set($calc,4);
			ncurses_mvwaddstr($calc,2+$a,13-strlen($arrim[$a+$i]),$opeim[$a+$i]." ".$arrim[$a+$i]." ");
		}else{
			ncurses_wcolor_set($calc,2);
			ncurses_mvwaddstr($calc,2+$a,18-strlen($arrim[$a+$i]),$arrim[$a+$i].$opeim[$a+$i]);
		}
		ncurses_wattroff($calc,NCURSES_A_BOLD);
		ncurses_wcolor_set($calc,8);
		ncurses_mvwaddstr ($calc,12,3,"              ");
		ncurses_wcolor_set($calc,1);
	}
	$px=0;
	$pt=0;
}
function cierredia($idven)
{
	global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$alm,$caj;
	$filedia=substr($idven,4,6).$alm.".".$caj;
	$fileape="a".substr($idven,4,6).$alm.".".$caj;
	$ventas=file($filedia);
	$ventatotal=0;
	for($a=0;$a<count($ventas);$a++)
	{
		$pos = strrpos($ventas[$a],',');
		$tmp=substr($ventas[$a],0,$pos);
		$ventas[$a]=$tmp;
		$pos = strrpos($ventas[$a],',');
		$tmp=substr($ventas[$a],0,$pos);
		$ventas[$a]=$tmp;
		$pos = strrpos($ventas[$a],',');
		$tmp=substr($ventas[$a],0,$pos);
		$ventas[$a]=$tmp;
		$pos = strrpos($ventas[$a],',');
		$valtran=substr($ventas[$a],$pos+1);
		$ventatotal+=$valtran;
	}
	datosape($fileape);
	if($vtotal!=$ventatotal)
	{
		$vtotal=cadena($ventatotal,13);//Numero de transaccion
		$h = fopen ($fileape, "w");
		fwrite($h,$estado.$horaape.$horacie.$ntran.$nape.$vtotal.$nrepape.$cj);
		fclose($h);
	}
}
function password_check( $cryptedpassword, $plainpassword )
{
    if( preg_match( "/{([^}]+)}(.*)/", $cryptedpassword, $cypher ) ) {
        $cryptedpassword = $cypher[2];
        $_cypher = strtolower($cypher[1]);
    } else  {
        $_cypher = NULL;
    }

    switch( $_cypher )
    {
        // SSHA crypted passwords
        case 'ssha':
            $hash = base64_decode($cryptedpassword);
            $salt = substr($hash, -4);
            $new_hash = base64_encode( mhash( MHASH_SHA1, $plainpassword.$salt).$salt );
            if( strcmp( $cryptedpassword, $new_hash ) == 0 )
                return true;
            else
                return false;
            break;
        // Salted MD5
        case 'smd5':
            $hash = base64_decode($cryptedpassword);
            $salt = substr($hash, -4);
            $new_hash = base64_encode( mhash( MHASH_MD5, $plainpassword.$salt).$salt );
            if( strcmp( $cryptedpassword, $new_hash ) == 0)
                return true;
            else
                return false;
            break;
        // SHA crypted passwords
        case 'sha':
            if( 0 == strcasecmp( password_hash($plainpassword,'sha' ), "{SHA}".$cryptedpassword ) )
                return true;
            else
                return false;
            break;
        // MD5 cryped passwords
        case 'md5':
            if( 0 == strcasecmp( password_hash( $plainpassword,'md5' ), "{MD5}".$cryptedpassword ) )
                return true;
            else
                return false;
            break;
        // Crypt passwords
        case 'crypt':
            // Check if it's an crypted md5
            if( strstr( $cryptedpassword, '$1$' ) ) {
                list(,$type,$salt,$hash) = explode('$',$cryptedpassword);
                if( crypt( $plainpassword, '$1$' .$salt ) == $cryptedpassword )
                    return true;
                else
                    return false;
            }
            // Password is plain crypt
            else {
                if( crypt($plainpassword, $cryptedpassword ) == $cryptedpassword )
                    return true;
                else
                    return false;
            }
            break;
        // No crypt is given assume plaintext passwords are used
        default:
            if( $plainpassword == $cryptedpassword )
                return true;
            else
                return false;
            break;
    }
}

?>

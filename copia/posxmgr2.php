<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	almacen();
	$d1=$_POST["d1"];//No Seccion
	if(is_numeric($d1)and ($d1>0))
	{
		$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvmg0001,pvsc0001,pvpr0001,pvmg0004,pvmg0005 WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND NOT pvmg0001.f9=2 AND pvmg0001.f3=$d1 ORDER BY pvmg0001.f1";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
		}else{
			$t="CONSULTA DE MERCANCIA GUARDADA - ALMACEN ".$alm." SECCION No. ".$d1;
			$rep= new PDF();
			$rep->Open();
			$rep->AliasNbPages();
			$tmpu=strtoupper($c2);
			$rep->SetAuthor($tmpu);
			$rep->SetTitle($t);
			$rep->AddPage();
			$rep->SetFont('Times','U',8);
			$rep->Cell(0,5,$n,0,1,'C');
			$rep->Ln(1);
			$rep->SetFont('Times','',7);
			$rep->headcol();
			muevex(45);
			$rep->Cell(25,4,"FECHA",1,0,'C',1);
			$rep->Cell(25,4,"H. ENTRADA",1,0,'C',1);
			$rep->Cell(25,4,"H.SALIDA",1,0,'C',1);
			$rep->Cell(25,4,"COD. GRABO",1,1,'C',1);
			$rep->bodycol();
			impdat($t,5,1);
			impdat("Total Cajas en esta consulta : ".$rows,4,0);
		?>
		<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WITDH=100% COLSPAN=2>
					<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=5% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								NCaj
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=5% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								CdSc
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=20% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								Seccion
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=5% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								Cd.Rs
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=23% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								Responsable
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=11% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								FecEnv
								</FONT></FONT></FONT>
							</TH>
							<TH WIDTH=11% ALIGN=CENTER>
								<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								FecLleg
								</FONT></FONT></FONT>
							</TH>
						</TR>
					<?
					$g=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						if($g==1)
						{
							echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
							$g=0;
						}
						else
						{
							echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
							$g=1;
						}
						?>
							<TD ALIGN=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?echo $row['f1'];?>
								</FONT>
							</TD>
							<TD ALIGN=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?echo $row['f3'];?>
								</FONT>
							</TD>
							<TD ALIGN=LEFT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?echo substr($row['f13'],0,20);?>
								</FONT>
							</TD>
							<TD ALIGN=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?echo $row['f4'];?>
								</FONT>
							</TD>
							<TD ALIGN=LEFT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?echo substr(rtrim($row['f15'])." ".rtrim($row['f14']),0,20);?>
								</FONT>
							</TD>
							<TD ALIGN=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?
								if($row['f17']=="2000-01-01")
								{
									echo "-";
								}else{
									echo $mesm[substr($row['f17'],5,2)-1]."/".substr($row['f17'],8,2)."/".substr($row['f17'],0,4);
								}
								?>
								</FONT>
							</TD>
							<TD ALIGN=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
								<?
								if($row['f16']=="2000-01-01")
								{
									echo "-";
								}else{
									echo $mesm[substr($row['f16'],5,2)-1]."/".substr($row['f16'],8,2)."/".substr($row['f16'],0,4);
								}
								?>
								</FONT>
							</TD>
						</TR>
						<?
					}
					?>
					</TABLE>
				</TD>
			</TR>
		</TABLE>
		<BR><BR><BR><BR>
		<?
		}
	}else{
		impdat("NO DIGITO UN DATO VALIDO",5,1);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
function cambcol()
{
	global $g;
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
		$g=0;
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
		$g=1;
	}
}
?>

	<?
	
	// mensaje
	if($op==911)
		{
		echo "<div id=contenido1>";
			echo "<br><br>";
			echo "<table width=95% border=0 cellspacing=0 cellpadding=0 align=center>";
				echo "<tr>";
					echo "<td align=center><font color=$co4a face=Helvetica size=3><b>".$tit1."</b></font></td>";
				echo "</tr>";
			echo "</table>";
		
			echo "<br><br>";
			echo "<table width=95% border=0 align=center>";
				echo "<tr>";
					echo "<td align=center>";
						echo "<font color=$co4a face=Helvetica size=3><b><i>".$tit."</i></b></font>";
					echo "</td>";
				echo "</tr>";
			echo "</table>";
			echo "<br><br>";
		
			$tmp1="<form action=\"../pos/salir.php?$vag&op=1"."\" target=_top method=\"POST\">\n";
			print $tmp1;
				echo "<table width=40% border=0 align=center class=tabla1>";
					echo "<tr>";
						echo "<td align=center>";
							echo "<input type=submit class=boton1 name=bot value=SALIR>";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
			echo "</form>";
		echo "</div>";
		}
		
	echo "</div>";
	
/*	include ('../sisgen/genct001.php');
	
	$que = "select * from cbpr0001 order by f1 desc limit 1";
	$res = @pg_query($connection1, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row = pg_fetch_array($res, 0, PGSQL_ASSOC);
		$mm = substr ($row['f2'],5,2);$dd = substr ($row['f2'],8,2);$aa = substr ($row['f2'],0,4);
		$fec = $mes[$mm-1].'/'.$dd.'/'.$aa;
		$dol=number_format ($row['f3'],2);
		$igb=number_format ($row['f4'],2);
		$ind=" INDICADORES ECONOMICOS --- ".$fec." TRM ".$dol." --- COLCAP ".$igb;
		}
*/	
	echo "<div id=pie>";
		echo "<table width=100% border=0 align=center style='font-size:0.85vw;'>";
			echo "<tr>";
				echo "<td width=50% align=left>";
					echo "<font face=Helvetica color=black><b><i>USUARIO ACTIVO: ".$c1." - ".$c2."</i></font></b>";
				echo "</td>";
				echo "<td width=50% align=right>";
					echo "<font face=Helvetica color=black><b><i>".$ind."</i></font></b>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
		
	echo "</div>";

	pg_close($connection);
	?>
</body>
</html>

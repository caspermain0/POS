<?php
function impmess($t,$f)
	{
	$tit="ONLY SOFTWARE";
	
	echo "<br><br>";
	echo "<center><h3><font color=black face=Helvetica>".$tit."</font></h3></center>";
	echo "<br>";
		
	echo "<table width=70% border=1 bordercolor=black bgcolor=#2E97FF cellpading=2 cellspacing=2 align=center vspace=3>";
		echo "<tr>";
			echo "<th align=center>";
				echo "<font color=white face=helvetica size=".$f.">".$t."</font>";
			echo "</th>";
		echo "</tr>";
	echo "</table>";
	echo "<br>";
	
	$lo=100;
	$tmp1="<form action=\"../index.php"."\" method=\"POST\">\n";
	print $tmp1;
		echo "<table width=70% border=0 align=center>";
			echo "<tr>";
				echo "<td width=".$lo."% align=center>";
					echo "<input type=submit name=bot value=SALIR>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
	echo "</form>";
	}
	
function impmess1($t,$f)
	{
	echo "<div id=contenido>";
		echo "<br><br>";
		echo "<table width=70% border=1 bordercolor=black bgcolor=#2E97FF cellpading=2 cellspacing=2 align=center vspace=3>";
			echo "<tr>";
				echo "<th align=center>";
					echo "<font color=white face=helvetica size=".$f.">".$t."</font>";
				echo "</th>";
			echo "</tr>";
		echo "</table>";
		echo "<br>";
		
		$lo=100;
		$tmp1="<form action=\"../index.php"."\" method=\"POST\">\n";
		print $tmp1;
			echo "<table width=70% border=0 align=center>";
				echo "<tr>";
					echo "<td width=".$lo."% align=center>";
						echo "<input type=submit name=bot value=SALIR>";
					echo "</td>";
				echo "</tr>";
			echo "</table>";
		echo "</form>";
	echo "</div>";
	}
?>

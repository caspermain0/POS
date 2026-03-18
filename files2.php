#!/usr/local/bin/php
<?
$file1="restem1/m1112803.02";
$file2="restem1/m2112803.02";
$file3="restem1/m3112803.02";
$bat="cp /srv/www/htdocs/pos/".$file1." /srv/www/htdocs/pos/pos004/";
exec($bat);
$bat="cp /srv/www/htdocs/pos/".$file2." /srv/www/htdocs/pos/pos004/";
exec($bat);
$bat="cp /srv/www/htdocs/pos/".$file3." /srv/www/htdocs/pos/pos004/";
exec($bat);
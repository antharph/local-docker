<?php

	//GET SERVER LOADS
	$loadresult = @exec('uptime');
	preg_match("/averages?: ([0-9\.]+),[\s]+([0-9\.]+),[\s]+([0-9\.]+)/", $loadresult, $avgs);
	
	//GET SERVER UPTIME
	$uptime = explode(' up ', $loadresult);
	$uptime = explode(',', $uptime[1]);
	$uptime = $uptime[0];
	
	//GET OTHER DATA
	$hostname = gethostname();
	$localtime = date(DATE_RFC2822);
	$githash = @exec('git rev-parse HEAD');
	$gitdate = @exec('git rev-list --format=format:\'%ai\' --max-count=1 `git rev-parse HEAD`');
	
	//PREPARE OUTPUT
	$data = "Healthcheck <br />\n";
	$data .= "<br />\n";
	$data .= "Server Load Averages: $avgs[1], $avgs[2], $avgs[3] <br/>\n";
	$data .= "Server Time: $localtime <br/>\n";
	$data .= "Server Uptime: $uptime <br />\n";
	$data .= "Server Hostname: $hostname <br />\n";
	$data .= "<br />\n";
	$data .= "GIT HEAD Hash: $githash <br />\n";
	$data .= "GIT HEAD Commit Date: $gitdate <br />\n";
	
	//GO
	echo $data;

?>

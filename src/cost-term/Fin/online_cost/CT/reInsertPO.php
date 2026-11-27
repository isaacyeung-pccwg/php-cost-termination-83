<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once("Epicor/Po/POHandler.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;
use Epicor\Po\POHandler;

$ID = (isset($_REQUEST["ID"])? str_replace(" ", "", $_REQUEST["ID"]): 0);

if ($ID) {
	$IDs = explode(",", $ID);
	foreach ($IDs as $ID) {
		$logger->debug("create pub/sub message for $ID by $PHP_AUTH_USER");
		$epicorCloudPoHandler = new POHandler($ID, $PHP_AUTH_USER);
		$epicorCloudPoHandler->run();
	}
}


echo '<html><head><script>function check() { if (new RegExp("^\\\\d+( *, *\\\\d+)*$").test(document.getElementById("prid").value.trim())) { return true } else { alert("Please enter PR numbers in correct format."); return false } }</script></head>';
echo '<body style="font:14px monospace"><form action="reInsertPO.php" method="post" onsubmit="return check()">';
echo 'Please enter the CT number, saperate them by comma if more than one CT need to be processed.<br/><br/>';
echo '<i color="#444">( e.g. 13579,24680,98765 )</i><br/>';
echo '<input type="text" name="ID" id="ID" style="width:700px"/><br/>';
echo '<input type="submit" value="Submit"/>';
echo '</form></body></html>';
exit;


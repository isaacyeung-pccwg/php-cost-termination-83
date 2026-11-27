<?php

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");

//global $EPI_HOSTNAME;
//global $EPI_USERNAME;
//global $EPI_PASSWORD;

date_default_timezone_set("Asia/Hong_Kong");

function getFileLoc ($attachment, $originalFile, $nonDoubleEncode=false) {
	global $pct_common_url;
	$open_file_url = $pct_common_url."/open_file.php";
	if (isset($originalFile)) {	
		$file_hash = hash_file_name ('encode', "/inv_sttl_file/".$originalFile);
		if ($nonDoubleEncode)
			$encoded_original = rawurlencode($attachment);
		else
			$encoded_original = rawurlencode(rawurlencode($attachment));
		return $open_file_url."?preview=1&hash=".$file_hash."&originalFile=".$encoded_original;
	}	
	else {
		$file_hash = hash_file_name ('encode', "/inv_sttl_file/".$attachment);
		return $open_file_url."?preview=1&hash=".$file_hash;
	}
}

function mysql_result($res, $row=0, $col=0) { 
	$numrows = mysqli_num_rows($res); 
	if ($numrows && $row <= ($numrows-1) && $row >= 0) {
		mysqli_data_seek($res,$row);
		$resrow = (is_numeric($col)) ? mysqli_fetch_row($res) : mysqli_fetch_assoc($res);
		if (isset($resrow[$col]))
			return $resrow[$col];
	}
	return false;
}

function mysql_field_name($result, $field_offset) {
	$properties = mysqli_fetch_field_direct($result, $field_offset);
	return is_object($properties) ? $properties->name : null;
}

function connectEpicorByCompanyCode($epi_co_code) {
	global $EPI_HOSTNAME;
	$epi_db_name = "BTN".$epi_co_code;
	$connInfo = getEpicorDbConnectionInfo($epi_db_name);
	$conn = sqlsrv_connect($EPI_HOSTNAME, $connInfo);
	if ($conn)
		return $conn;
	else
		return false;
}
/*
function connectEpicor($signed_co) {
	global $EPI_HOSTNAME;
	$epi_db_name = getEpicorDbNameBySignedCo($signed_co); 
	if ($epi_db_name) {
		$connInfo = getEpicorDbConnectionInfo($epi_db_name);
		$conn = sqlsrv_connect($EPI_HOSTNAME, $connInfo);
		if ($conn)
			return $conn;
		else
			return false;
	}
	else
		false;
}

function getEpicorDbNameBySignedCo($signed_co) {	
	if (!$signed_co)
		return false;
	$companyCode = findEpicorCompanyCode($signed_co);
	if ($companyCode) {
		$db_name = "BTN" . $companyCode[0];
		return $db_name;
	}
	else
		return false;
}

function findEpicorCompanyCode($signed_co) {
	global $insightDBConn;
	$sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCo = tblRegisteredCo.ID WHERE ID = ".$signed_co;
	$query = mysqli_query($insightDBConn, $sql);
	if ($query) {
		$epi_co_code = mysqli_fetch_row($query);
		mysqli_free_result($query);		
		return $epi_co_code;
	}
	else
		return false;
}

function getEpicorDbConnectionInfo($db_name) {
	global $EPI_USERNAME;
	global $EPI_PASSWORD;
	$connectionInfo = array("Database"=>$db_name, "UID"=>$EPI_USERNAME, "PWD"=>$EPI_PASSWORD);
	return $connectionInfo;
}
*/


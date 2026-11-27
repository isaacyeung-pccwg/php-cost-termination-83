<?php
/*
 * This program include 3 main functions Normal search, My Action, View Only
 * Requester, Processor, Approver, Confirm Termination has two animals, View Only is one animal.
 * They are different animals, so they are in different functions
 * They only share same input and output utility, modify with care
 */
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");
include_once("common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once($insight_helper_path . "/db_helpers.php");
include_once("functions_ct.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");

global $insightDBLink;
global $logger;

$cost_type = _request_function('cost_type');
$vendor_type = _request_function( 'vendor_type');
$po_no = _request_function( 'po_no');
$sr_no = _request_function( 'sr_no');
$usn = _request_function( 'usn');
$vendor_name = _request_function( 'vendor_name');
$status = _request_function( 'status');
$ct_id = _request_function( 'ct_id');
$project_no = _request_function( 'project_no');
$cost_item_id = _request_function( 'cost_item_id');
$signed_co = _request_function( 'signed_co');
$current_step = _request_function( 'current_step');
$requester = _request_function( 'requester');
$buyer = _request_function( 'buyer');
$approver = _request_function( 'approver');

//$myaction = _request_if_not_set($myaction, 'myaction');
$myaction = _request_function('myaction');
$cur_role = _request_function('cur_role');
//$cur_role = _request_if_not_set($cur_role, 'cur_role');
// include_once ('../../../../phpInc/config.inc.php');
include_once('common.inc.php');
// include ('../../../../phpInc/encrypt.inc.php');
// include_once ('../../../../phpInc/auth.inc.php');



/* Searching Setting */
$whereClause = [];
if ($cost_type) 	$whereClause[] ="c.CostType = '$cost_type'";
if ($vendor_type) 	$whereClause[] ="c.VendorType = '$vendor_type'";
if ($po_no) 		$whereClause[] ="t.PONum like '%$po_no'";
if ($sr_no) {
	$sr_no = floor ( str_replace ( "sR", "", str_replace ( "Sr", "", (str_replace ( "sr", "", (str_replace ( "SR", "", $sr_no )) )) ) ) );
	$whereClause[] ="c.SRNum = '$sr_no'";
}
if ($usn)			$whereClause[] ="c.UniversalServiceNumber = '$usn'";
if ($vendor_name) 	$whereClause[] ="c.VendorCode = '$vendor_name'";
if ($status) 		$whereClause[] ="t.CurrentStep = '$status'";
if ($ct_id) 		$whereClause[] ="t.ID = '".numbers($ct_id)."'";
if ($project_no) 	$whereClause[] ="c.ProjectNum = '$project_no'";
if ($cost_item_id) 	$whereClause[] ="t.PrevCostItemID = '".numbers($cost_item_id)."'";
if ($signed_co) 	$whereClause[] ="c.SignedCo = '$signed_co'";
if ($current_step) 	$whereClause[] ="t.CurrentStep IN (" . $current_step . ")";
if ($requester) 	$whereClause[] ="r.ActionUser = '$requester' ";
if ($buyer) 		$whereClause[] ="p.ActionUser = '$buyer'";
if ($approver) 		$whereClause[] ="a.ActionUser = '$approver'";
$whereClause = implode(" AND ", $whereClause);

global $cur_role; global $sequence; global $groupID; global $myactionCurrentStep;
if ($cur_role == 0) { 				//Requester
	$sequence = 1;
	$groupID = 'PCC';
	$myactionCurrentStep = "1,7";
} else if ($cur_role == 1) { 		//Processor
	$sequence = 2;
	$groupID = 'PCB';
	$myactionCurrentStep = "2,4,6,8";
} else if ($cur_role == 2) {		//Approver
	$sequence = 3;
	$groupID = 'PCA';
	$myactionCurrentStep = "3,9";
} else if ($cur_role == 3) {		//Confirm Termination
	$sequence = 1;
	$groupID = 'PCC';
	$myactionCurrentStep = "5";
}

if ($myaction == 1) { 				//My Action
	$fullsql = genMyactionSql($PHP_AUTH_USER, $sequence, $myactionCurrentStep, $whereClause);
} else if ($cur_role == 4) { 		//View Only
	$fullsql = genViewOnlySql($PHP_AUTH_USER, $whereClause);
} else {							//Normal search
	$fullsql = genNormalSql($PHP_AUTH_USER, $sequence, $groupID, $whereClause);
	if ($cur_role == 2) {
		$fullsql = genPCANormalSql($PHP_AUTH_USER, $whereClause);
	}
}

$query = mysqli_query ( $insightDBLink, "SELECT CodeValue AS value, Description as name FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND ActiveFlag = 1" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$status_name [$value ['value']] = ($value ['name'] ?? "");
}

// $fullsql .= "ORDER BY t.CurrentStep, t.ID LIMIT $s, $QPerTime";
$query = mysqli_query ( $insightDBLink, $fullsql );
// echo $fullsql;
// exit ();
$datafirst = true;
echo '{ "sql": "' . addslashes ( preg_replace("/[\n\r]/"," ",$fullsql) ) . '", "data": [' . "\n";
if ($query) {
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		if ($datafirst) {
			$datafirst = false;
		} else {
			echo ",\n";
		}
		echo "\n\t\t" . '{';
			echo "\n\t\t\t" . '"ID":"' . ( $value ['ID'] ?? "" ) . '",';
			echo "\n\t\t\t" . '"CTID":"' . TRID ( ($value ['ID'] ?? "") ) . '",';
			echo "\n\t\t\t" . '"requester":"' . addslashes ( getFullName(($value ['Requester'] ?? "")) ) . '",';
			echo "\n\t\t\t" . '"cost_type":"' . ($value ['CostType'] ?? "") . '",';
			echo "\n\t\t\t" . '"vendor_name":"' . addslashes ( ($value ['VendorName'] ?? "") ) . '",';
			$desc_40 = str_replace ( "\r\n", "<br>", ($value ["Description"] ?? "") );
			$desc_40 = str_replace ( "\r", "", $desc_40 );
			$desc_40 = str_replace ( "\n", "", $desc_40 );
			echo "\n\t\t\t" . '"desc":"' . mynl2br ( addslashes ( $desc_40 ) ) . '",';
			echo "\n\t\t\t" . '"po_no":"' . addslashes ( ($value ['PONum'] ?? "")) . '",';
			echo "\n\t\t\t" . '"currency":"' . addslashes ( ($value ['Currency'] ?? "")) . '",';
			echo "\n\t\t\t" . '"total_amt":"' . number_format ( ($value ['TotalAmt'] ?? 0), 2 ) . '",';
			echo "\n\t\t\t" . '"total_amt_usd":"' . number_format ( ($value ['TotalAmt_USD'] ?? 0), 2 ) . '",';
			echo "\n\t\t\t" . '"approver":"' . addslashes ( getFullName(($value ['Approver'] ?? "")) ) . '",';
			echo "\n\t\t\t" . '"processor":"' . addslashes ( getFullName(($value ['Processor'] ?? "")) ) . '",';
			echo "\n\t\t\t" . '"status":"' . addslashes ( $status_name [($value ['CurrentStep'] ?? "")] ) . '",';
			echo "\n\t\t\t" . '"cur_role":"' . $cur_role . '"';
			echo "\n\t\t" . '}';
	}
} else {
	$logger->error(print_r(mysqli_error($insightDBLink), true));
}

echo "\n]}";

function getFullName($login) {
	global $BDM_FullName;
	return isset($BDM_FullName[$login]) ? $BDM_FullName[$login] : $login;
}

function genViewOnlySql($LoginName, $whereClause) {
	global $insightDBLink;
	$sqls = [];
	$sequence = 1;
	$groupID = 'PCC';
	$rv = mysqli_query ( $insightDBLink, "SELECT count(LoginName) as c FROM tblStaffGps s WHERE s.LoginName = '$LoginName' AND s.GroupID = '$groupID'" );
	$rv = mysqli_fetch_array ( $rv, MYSQLI_ASSOC );
	$pcc = (  $rv["c"] ?? "" );
	if ($pcc > 0) {
		$sqls[] = genNormalSql($LoginName, $sequence, $groupID, $whereClause, false);
	}
	$sequence = 2;
	$groupID = 'PCB';
	$rv = mysqli_query ( $insightDBLink, "SELECT count(LoginName) as c FROM tblStaffGps s WHERE s.LoginName = '$LoginName' AND s.GroupID = '$groupID'" );
	$rv = mysqli_fetch_array ( $rv, MYSQLI_ASSOC );
	$pcb = (  $rv["c"] ?? "" );
	if ($pcb > 0) {
		$sqls[] = genNormalSql($LoginName, $sequence, $groupID, $whereClause, false);
	}
	$sequence = 3;
	$groupID = 'PCA';
	$rv = mysqli_query ( $insightDBLink, "SELECT count(LoginName) as c FROM tblStaffGps s WHERE s.LoginName = '$LoginName' AND s.GroupID = '$groupID'" );
	$rv = mysqli_fetch_array ( $rv, MYSQLI_ASSOC );
	$pca = (  $rv["c"] ?? "" );
	if ($pca > 0) {
		$sqls[] = genNormalSql($LoginName, $sequence, $groupID, $whereClause, false);
	}
	$count = count($sqls);
	if ($count == 1) {
		return ($sqls[0] ?? "");
	}
	// else
	$fullsql = "SELECT * FROM (";
	$first = true;
	foreach ($sqls as $sql) {
		if($first == false) {
			$fullsql .= " UNION DISTINCT ";
		}
		$fullsql .= $sql;
		$first = false;
	}
	$fullsql .= ") x ORDER BY x.ID, x.Processor";
	return $fullsql;
}
function genMyactionSql($LoginName, $sequence, $myactionCurrentStep, $whereClause) { 
$fullsql = <<<EOF
SELECT distinct
t.ID AS ID,
SUBSTRING(t.Description, 1, 40) AS Description,
t.PONum,
t.Currency,
t.TotalAmt,
t.TotalAmt_USD,
t.CurrentStep,
r.ActionUser AS Requester,
a.ActionUser AS Approver,
p.ActionUser AS Processor,
y.Description AS CostType,
t.CurrentStep AS Status,
v.CoName AS VendorName
FROM tblPCTermReq t  
INNER JOIN tblPCActFlow f ON f.LevelInd = 'TRReq' AND f.ReferenceID = t.ID AND f.Sequence = $sequence AND f.ActionUser = '$LoginName' AND t.CurrentStep in ($myactionCurrentStep)
LEFT JOIN tblPCActFlow r ON r.ReferenceID = t.ID AND r.Sequence = '1' AND r.LevelInd = 'TRReq' 
LEFT JOIN tblPCActFlow a ON a.ReferenceID = t.ID AND a.Sequence = '3' AND a.LevelInd = 'TRReq'
LEFT JOIN tblPCActFlow p ON p.ReferenceID = t.ID AND p.Sequence = '4' AND p.LevelInd = 'TRReq'
LEFT JOIN tblPCCostItem c ON c.ID = t.PrevCostItemID
LEFT JOIN tblGenericCode y ON y.CodeType = 'CostType' AND y.CodeValue = c.CostType
LEFT JOIN tblVendor AS v ON v.EpicorCode = c.VendorCode
EOF;
if ($whereClause != '') {
	$fullsql .= " WHERE $whereClause";
	
	//Alan Ko  IT
	$fullsql .= " order by t.ID, p.actionUser ";
}
return $fullsql;
}
function genPCANormalSql($LoginName, $whereClause) {
$fullsql = <<<EOF
SELECT distinct
t.ID AS ID,
SUBSTRING(t.Description, 1, 40) AS Description,
t.PONum,
t.Currency,
t.TotalAmt,
t.TotalAmt_USD,
t.CurrentStep,
r.ActionUser AS Requester,
a.ActionUser AS Approver,
p.ActionUser AS Processor,
y.Description AS CostType,
t.CurrentStep AS Status,
v.CoName AS VendorName
FROM tblPCTermReq t  
INNER JOIN tblPCCostItem c ON c.ID = t.PrevCostItemID
INNER JOIN tblPCActFlow f ON f.LevelInd = 'TRReq' AND f.ReferenceID = t.ID AND f.Sequence = 3
INNER JOIN tblStaffGps s ON s.LoginName = '$LoginName' AND s.GroupID = 'PCA' AND s.SignedCo = c.SignedCo
LEFT JOIN tblPCActFlow r ON r.ReferenceID = t.ID AND r.Sequence = '1' AND r.LevelInd = 'TRReq' 
LEFT JOIN tblPCActFlow a ON a.ReferenceID = t.ID AND a.Sequence = '3' AND a.LevelInd = 'TRReq'
LEFT JOIN tblPCActFlow p ON p.ReferenceID = t.ID AND p.Sequence = '4' AND p.LevelInd = 'TRReq'
LEFT JOIN tblGenericCode y ON y.CodeType = 'CostType' AND y.CodeValue = c.CostType
LEFT JOIN tblVendor AS v ON v.EpicorCode = c.VendorCode
EOF;
if ($whereClause != '') {
	$fullsql .= " WHERE $whereClause";
	
	//Alan Ko  IT
	$fullsql .= " order by t.ID, p.actionUser ";
}
return $fullsql;
}
function genNormalSql ($LoginName, $sequence, $groupID, $whereClause, $orderBy = true) {
$fullsql = <<<EOF
SELECT distinct
t.ID AS ID,
SUBSTRING(t.Description, 1, 40) AS Description,
t.PONum,
t.Currency,
t.TotalAmt,
t.TotalAmt_USD,
t.CurrentStep,
r.ActionUser AS Requester,
a.ActionUser AS Approver,
p.ActionUser AS Processor,
y.Description AS CostType,
t.CurrentStep AS Status,
v.CoName AS VendorName
FROM tblPCTermReq t  
INNER JOIN tblPCActFlow f ON f.LevelInd = 'TRReq' AND f.ReferenceID = t.ID AND f.Sequence = $sequence
INNER JOIN tblStaffGps s ON s.LoginName = f.ActionUser AND s.GroupID = '$groupID'
INNER JOIN tblStaffGps m ON m.LoginName = '$LoginName' AND m.GroupID = '$groupID' AND m.Region = s.Region 
LEFT JOIN tblPCActFlow r ON r.ReferenceID = t.ID AND r.Sequence = '1' AND r.LevelInd = 'TRReq' 
LEFT JOIN tblPCActFlow a ON a.ReferenceID = t.ID AND a.Sequence = '3' AND a.LevelInd = 'TRReq'
LEFT JOIN tblPCActFlow p ON p.ReferenceID = t.ID AND p.Sequence = '4' AND p.LevelInd = 'TRReq'
LEFT JOIN tblPCCostItem c ON c.ID = t.PrevCostItemID
LEFT JOIN tblGenericCode y ON y.CodeType = 'CostType' AND y.CodeValue = c.CostType
LEFT JOIN tblVendor AS v ON v.EpicorCode = c.VendorCode
EOF;
if ($whereClause != '') {
	$fullsql .= " WHERE $whereClause";
	
	//Alan Ko  IT
	if ($orderBy) {
		$fullsql .= " order by t.ID, p.actionUser ";
	}
}
return $fullsql;
}
function numbers($str) {
    $result = '';

    // Check each character.
    for($i = 0, $len = strlen($str); $i < $len; $i++) {
        if(is_numeric($str[$i])) {
            $result .= $str[$i];
        }
    }
    return $result;
}

function mynl2br($text) {
	return strtr($text, ["\n" => '<br />', "\r\n" =>'<br />']);
}


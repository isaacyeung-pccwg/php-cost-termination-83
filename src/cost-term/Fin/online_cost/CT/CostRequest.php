<?php 
// File Holder Joseph ITR52914  02/2019 

// $GpsAuth = "'TMA', 'TMB', 'TMC'";
// kriz 22315: merge group ID to PCA, PCB, PCC respectively
$GpsAuth = "'PCA', 'PCB', 'PCC'";

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once('common.inc.php');
include_once( $_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");

include_once($insight_helper_path . "/db_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/getRequest.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

//include_once($insight_lib_path . "/common.inc.php");
include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/function.inc.php");
include_once($insight_phpInc_path . "/email.inc.php");

// include ("../../../../phpInc/config.inc.php");
// include ("../../../Lib/common.inc.php");
// include ("../../../../phpInc/encrypt.inc.php");
// include ("../../../../phpInc/auth.inc.php");
// include ("../../../../phpInc/function.inc.php");
// include ("../../../../phpInc/email.inc.php");
include ("suppliercost/handshake_function.php");

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/Budget/reCalculateBR.php");

// include ("../../../Fin/Budget/reCalculateBR.php");

include ("functions_unreceive.php");
// include ("../../../Lib/cicommon.php");
include_once($insight_lib_path . "/cicommon.php");
include ("functions_ct.php");
include ("inc_ct.php");

include_once("Epicor/Po/POHandler.php");
use Epicor\Po\POHandler;
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

global $insightDBLink;
//global $ID;
global $timestamp;
global $viewmode;

// migration variable
global $Lognum;
global $flag_vendor_log;
global $rows_1;	// cannot found
global $ReqDetail;	// cannot found
global $ReqInfo;
global $co_list;
global $ccc_list;
global $sr_num_list;
global $purchase_type;
global $action_type;
global $uom_list;
global $doc_type;
global $billing_list;
global $po_type_list;
global $reach_cost_list;
global $vendor_type_list;
global $log_list;
global $Logs;
global $PHP_AUTH_USER;
global $ID;
$logger->info("ID=$ID");

$viewmode = _request_function('viewmode');
$ID_budget = _request_function('ID_budget');
$valid_8045 = _request_function('valid_8045');
// $Logs = _request_if_not_set($Logs, 'Logs', null);
$EventType = _request_function('EventType', null);
$action = _request_function('action');

$GenericCode = [];
$query = mysqli_prepared_query_auto_param("SELECT CodeType, CodeValue, Description FROM tblGenericCode ORDER BY ID");
while ($value = mysqli_fetch_array($query)) {
    $GenericCode[strtolower($value["CodeType"])][$value["CodeValue"]] = ($value["Description"] ?? "");
}

// migration variable ..

if (! $ID) {
	$mode = "new";
	// $query = mysqli_query ( $insightDBLink, "SELECT CASE WHEN Staffnickname = ''
	// 						THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
	// 						ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
	// 						END AS FullStaffName
	// 						FROM tblStaffInfo WHERE LoginName = '$PHP_AUTH_USER' AND DateQuit is NULL" );
	// $PHP_AUTH_NAME = dbSelectColumnFromQuery ( $query, 0 );
	$PHP_AUTH_NAME = dbSelectColumn($insightDBLink, "SELECT CASE WHEN Staffnickname = ''
	THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
	ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
	END AS FullStaffName
	FROM tblStaffInfo WHERE LoginName = '$PHP_AUTH_USER' AND DateQuit is NULL", 0);
	
	$ReqInfo ['CreateDate'] = date ( "Y-m-j H:i:s", $timestamp );
	$ReqInfo ['CreateUser'] = $PHP_AUTH_USER;
	$ReqInfo ['CreateName'] = $PHP_AUTH_NAME;
	$ReqInfo ['LastDate'] = "N/A";
	$ReqInfo ['LastUser'] = "N/A";
	$ReqInfo ['RequestDate'] = "N/A";
	$ReqInfo ['Status'] = "New";
} else {
	
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCTermReq WHERE ID = '$ID'" );
	$ReqInfo = mysqli_fetch_array ( $query );
	// echo $ID." - ".$ReqInfo['EndDate'];
	
	//alert($ReqInfo["PrevCostItemID"]);
	
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCCostItem WHERE ID = " . ($ReqInfo ["PrevCostItemID"] ?? "") );
	$ReqOCItem = mysqli_fetch_array ( $query );
	
	//var_dump($ReqOCItem);
	
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID'" );
	while ( $value = mysqli_fetch_array ( $query ) ) {
		// print_r($value['Role']);
		// echo "<br>----------------------------<br>";
		
		if ($value ['Role'] ?? false)
			$ReqInfo [$value ['Role'] ?? ""] = $value ['ActionUser'] ?? "";
		
		$ReqInfo ['Role'] [$value ['Sequence'] ?? ""] = $value ['ActionUser'] ?? "";
	}
	
	$query = mysqli_query ( $insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND ActiveFlag = 1 AND CodeValue = '" . ($ReqInfo ['CurrentStep'] ?? "") . "'" );
	while ( $value = mysqli_fetch_array ( $query ) ) {
		$ReqInfo ["CurrentStep_FullName"] = $value ["Description"] ?? "";
	}
	
	$query = mysqli_query ( $insightDBLink, "SELECT CASE WHEN Staffnickname = '' THEN concat( StaffNameLast, ', ', StaffNameFirst ) ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) END AS FullStaffName FROM tblStaffInfo WHERE LoginName = '$ReqInfo[LastUpdUser]' AND DateQuit is NULL" );
	$ReqInfo ['LastUser'] = dbSelectColumnFromQuery ( $query, 0 );
	
	$query = mysqli_query ( $insightDBLink, "SELECT CASE WHEN Staffnickname = '' THEN concat( StaffNameLast, ', ', StaffNameFirst ) ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) END AS FullStaffName	FROM tblStaffInfo WHERE LoginName = '$ReqInfo[CreateUser]' AND DateQuit is NULL" );
	$ReqInfo ['CreateName'] = dbSelectColumnFromQuery ( $query, 0 );
	$ReqInfo ['CreateDate'] = date ( "Y-m-j H:i:s", strtotime ( $ReqInfo ['CreateDate'] ?? "" ) );
	$ReqInfo ['LastDate'] = date ( "Y-m-j H:i:s", strtotime ( $ReqInfo ['LastUpdDate'] ?? "" ) );
	
	$mode = getCostTermRequestFormMode ( $ID, $PHP_AUTH_USER );
	
	$Detailnum = $ReqDetail ? count ( $ReqDetail ) : 0;
	$Lognum = $Logs ? count ( $Logs ) : 0;
	
	$eventLogArr = getCTEventLog($ID);
	$log_list = $eventLogArr[0] ?? "";
	$flag_vendor_log = $eventLogArr[1] ?? "";
	$flag_pocopy_log = $eventLogArr[2] ?? "";

    $loc_list = getEpicorLocationMap();

	// create po in epicor by kavis
	if ($action == "Approve" && ($ReqInfo ["POFlag"] ?? "") == 1) {
        $logger->debug("create PO for [$ID]");
        $epicorCloudPoHandler = new POHandler($ID, $PHP_AUTH_USER);
        $epicorCloudPoHandler->run();
	}
	/*if ($action == "Approve" && $ReqInfo ["POFlag"] == 1) {
		
		$x = mssql_connect ( $EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD );
		$epicor_Conn = mssql_select_db ( $EPI_DB_NAME, $x );
		
		$sql = "SELECT home_currency FROM glco";
		$query = mssql_query ( $insightDBLink, $sql, $x );
		$home_curr = mssql_result ( $query, 0, "home_currency" );
		
		$sql = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '" . $ReqInfo ["Currency"] . "' AND CurrencyTo = '$home_curr'";
		$query = mysqli_query ( $insightDBLink, $sql );
		$po_home_curr = dbSelectColumnFromQuery ( $query, 0 );
		
		$sql = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '" . $ReqInfo ["Currency"] . "' AND CurrencyTo = 'USD'";
		$query = mysqli_query ( $insightDBLink, $sql );
		$po_usd_curr = dbSelectColumnFromQuery ( $query, 0 );
		
		$sql = "SELECT Description FROM tblGenericCode 
			WHERE CodeType = 'ParaDef' and CodeCat = 'POPosting' and CodeValue = '" . $ReqOCItem ["SignedCo"] . "'";
		$query = mysqli_query ( $insightDBLink, $sql );
		$post_code = dbSelectColumnFromQuery ( $query, 0 );
		
		$sql = "SELECT last_no+1 AS next_po_no FROM next_po_no";
		$query = mssql_query ( $insightDBLink, $sql, $x );
		$next_po_no = mssql_result ( $query, 0, "next_po_no" );
		
		$sql = "UPDATE next_po_no SET last_no = last_no + 1";
		$query = mssql_query ( $insightDBLink, $sql, $x );
		
		$sql = "INSERT INTO btnControl.dbo.impur 
			(status, po_type, printed, vendor_no, date_of_order, 
			date_order_due, ship_to_no, ship_name, ship_address1, ship_address2, 
			ship_address3, ship_address4, ship_address5, ship_city, ship_state, 
			ship_zip, ship_via, fob, tax_code, terms, 
			attn, blanket, who_entered, total_amt_order, date_to_pay, 
			discount, vend_inv_no, email, email_name, po_key, 
			po_ext, curr_key, curr_type, curr_factor, buyer, 
			location, prod_no, oper_factor, hold_reason, phone, 
			total_tax, rate_type_home, rate_type_oper, reference_code, posting_code, 
			part_no, type, vend_sku, account_no, description, 
			unit_cost, unit_measure, rel_date, qty_ordered, qty_received, 
			conv_factor, lb_tracking, line, taxable, weight_ea, 
			curr_cost, oper_cost, project1, project2, project3, 
			line_note, batch_no, dirty_flag, record_status_1, record_status_2, 
			process_status, company_code, record_type, user_id, 
			user_code, expedite_flag, vend_order_no, requested_by, approved_by, 
			user_category, blanket_flag, date_blnk_from, date_blnk_to, amt_blnk_limit, 
			tolerance_code, shipto_code, receiving_loc, shipto_name, addr1, 
			addr2, addr3, addr4, addr5, receipt_batch_no) 
			VALUES 
			('O', 'XX', 'N', '" . $ReqOCItem ["VendorCode"] . "', '$date_format', 
			'$date_format', '" . $ReqInfo ["ShipToLoc"] . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Name"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add1"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add2"] ) . "', 
			'" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add3"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add4"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add5"] ) . "', '', '', 
			'', 'na', 'na', 'na', '30', 
			'" . $ReqInfo ["VendorName"] . "', 'N', '$PHP_AUTH_USER', 0, '', 
			0, '', '', '', $next_po_no, 
			0, '" . $ReqInfo ["Currency"] . "', '', $po_home_curr, '', 
			'" . $ReqInfo ["POLoc"] . "', 0, $po_usd_curr, '', '', 
			0, 'BUY', 'BUY', '', '$post_code', 
			NULL, '', NULL, NULL, NULL, 
			0, NULL, '', 0, 0, 
			NULL, NULL, NULL, NULL, NULL, 
			NULL, NULL, NULL, NULL, NULL, 
			NULL, 0, 1, 1073741824, 0, 
			0, '$company_code', 1, NULL,
			NULL, NULL, NULL, NULL, NULL, 
			NULL, NULL, NULL, NULL, NULL, 
			NULL, NULL, NULL, NULL, NULL, 
			NULL, NULL, NULL, NULL, NULL)";
		$success = mssql_query ( $insightDBLink, $sql, $x );
		
		if ($success) {
			if (substr ( $ReqOCItem ["CostType"], 0, 3 ) == "COS") {
				$vend_sku = firstCharNumeric ( $ReqOCItem ["SRNum"] );
			} elseif (substr ( $ReqOCItem ["CostType"], 0, 3 ) == "NET") {
				$vend_sku = firstCharNumeric ( $ReqOCItem ["ProjectNum"] );
			} else {
				$vend_sku = "";
			}
			
			// if ($ReqOCItem["CostType"]=="NEW_GOODS") {
			// $item_code = "NRC";
			// } else {
			// if ($ReqInfo["UOM"]=="MM" && (substr($ReqOCItem["CostType"], 0, 3)=="COS" || substr($ReqOCItem["CostType"], 0, 3)=="NET")) {
			// $item_code = "MRC";
			// } else {
			$item_code = "NRC";
			// }
			// }
			
			// if ($ReqDetail[$i]["PartNum"]) {
			// $part_no = $item_code." - ".str_replace("'", "''", $ReqDetail[$i]["PartNum"]);
			// } else {
			$part_no = $item_code;
			// }
			
			$sql = "INSERT INTO btnControl.dbo.impur 
				(status, tax_code, 
				who_entered, po_key, 				
				location, 
				total_tax, reference_code, 
				part_no, type, vend_sku, account_no, description, 
				unit_cost, unit_measure, rel_date, qty_ordered, qty_received, 
				conv_factor, lb_tracking, line, taxable, weight_ea, 
				curr_cost, oper_cost, project1, project2, project3, 
				line_note, batch_no, dirty_flag, record_status_1, record_status_2, 
				process_status, company_code, record_type, 
				shipto_code, receiving_loc, shipto_name, addr1, 
				addr2, addr3, addr4, addr5, receipt_batch_no) 
				VALUES 
				('O', 'na', 
				'$PHP_AUTH_USER', $next_po_no, 
				'" . $ReqInfo ["ShipToLoc"] . "', 
				0, '', 
				'" . $part_no . "', 'M', '" . str_replace ( "'", "''", $vend_sku ) . "', '" . $ReqInfo ["GLCode"] . "', '" . str_replace ( "'", "''", $ReqInfo ["Description"] ) . "', 
				" . $ReqInfo ["UnitCost"] * $po_home_curr . ", 'EA', '$date_format', " . $ReqInfo ["Quantity"] . ", 0, 
				1, 'N', 1, 1, 0, 
				" . $ReqInfo ["UnitCost"] . ", " . $ReqInfo ["UnitCost"] * $po_usd_curr . ", '', '', '', 
				'', 0, 1, 1073741824, 0, 
				0, '$company_code', 16, 
				'" . $ReqInfo ["ShipToLoc"] . "', '" . $ReqInfo ["ShipToLoc"] . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Name"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add1"] ) . "', 
				'" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add2"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add3"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add4"] ) . "', '" . str_replace ( "'", "''", $ReqInfo ["ShipToLoc_Add5"] ) . "', 0)";
			mssql_query ( $insightDBLink, $sql, $x );
		}
		mssql_close ( $x );
		
		$new_po_no = "PO" . substr ( "$company_code", - 2 ) . str_pad ( "$next_po_no", 7, "0", STR_PAD_LEFT );
		$sql = "UPDATE tblPCTermReq SET PONum = '$new_po_no' WHERE ID = $ID";
		$success = mysqli_query ( $insightDBLink, $sql );
		if ($success)
			$ReqInfo ["PONum"] = $new_po_no;
	}*/
} 

if ($viewmode)
	$mode = "view";
$query = mysqli_query ( $insightDBLink, "SELECT GroupID, tblStaffGps.LoginName, 
	CASE WHEN Staffnickname = ''
	THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
	ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
	END AS FullStaffName, Region, SignedCo
	FROM tblStaffGps
	LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
	WHERE DateQuit is NULL ORDER BY FullStaffName ASC" );
while ( $value = mysqli_fetch_array ( $query ) ) {
	$name_list [$value ['GroupID']] [] = $value;
}
if ($mode != "view") {
	$thisyear = date ( "Y" );
	$trid = _TRID ( $ID );
	$sql = $mode == "view" ? "" : " WHERE Active = 1";
	$query = mysqli_query ( $insightDBLink, "SELECT CoName, ID From tblRegisteredCo where Active_Purchase = 1" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$co_list [] = $value;
	}
	
	// $query = mysqli_query("SELECT CCC FROM tblCCC $sql");
	$query = mysqli_query ( $insightDBLink, "SELECT CCC, Description FROM tblCCC WHERE Active_Cost = 1 order by CCC" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$ccc_list [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "Select ID from tblSale where SaleStatusID in ('CL','IM','OP','PD','PR')" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$sr_num_list [] = $value;
	}
	$sql = $mode == "view" ? "" : " AND ActiveFlag = 1";
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$purchase_type [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'ActionCode' AND CodeValue!='TERM' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$action_type [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'UOM' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$uom_list [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeCat = 'EventLogCT' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$doc_type [] = $value;
	}
	
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'BillPeriod' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$billing_list [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'POType' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$po_type_list [] = $value;
	}
	
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'ReachCost' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$reach_cost_list [] = $value;
	}
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'VendorType' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$vendor_type_list [] = $value;
	}
} else {
	$trid = _TRID ( $ID );
	$sql = $mode == "view" ? "" : " WHERE Active = 1";
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeCat = 'EventLogCT' $sql ORDER BY Sequence" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$doc_type [] = $value;
	}
}
// $query = mysqli_query ( $insightDBLink, "SELECT CoName From tblRegisteredCo where ID = " . $ReqOCItem ["SignedCo"] );
// $ReqInfo ["SignedCo_FullName"] = mysqli_result ( $query );
//global $ReqOCItem;
//$ReqInfo ["SignedCo_FullName"] = dbSelectColumn($insightDBLink, "SELECT CoName From tblRegisteredCo where ID = " . $ReqOCItem ["SignedCo"], 0);

// $query = mysqli_query ( $insightDBLink, "SELECT CoName FROM tblVendor WHERE EpicorCode = '" . $ReqOCItem ["VendorCode"] . "'" );
// $ReqInfo ["Vendor_FullName"] = mysqli_result ( $query );
//$ReqInfo ["SignedCo_FullName"] = dbSelectColumn($insightDBLink, "SELECT CoName FROM tblVendor WHERE EpicorCode = '" . $ReqOCItem ["VendorCode"] . "'", 0);

$query = mysqli_query ( $insightDBLink, "SELECT CodeType, CodeValue, Description FROM tblGenericCode ORDER BY ID" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$GenericCode [$value ["CodeType"]] [$value ["CodeValue"]] = $value ["Description"] ?? "";
}


for($i = 0; $i < $rows_1; $i ++) {
	if ($sendevent [$i]) {
		echo SendEmail ( "EventLog", $ID, "", "", $EventType [$i], $EventDetails [$i], ($_FILES["userfile"]["name"][$i] ?? "") );
	} else {
		echo $sendevent [$i] ?? "";
	}
}

//$processor_same_region =  isProcessorSameGroupAsLoggedInUser($ID, $PHP_AUTH_USER);
//alert("processorSameGroup: $processor_same_region; requesterSameGroup: $requester_same_region");

/*
 * functions
 */
function SendNotificationEmail($ID) {
	global $logger;
	$logger->info("SendNotificationEmail: ID=$ID");
	global $insightDBLink;
	global $webhynet_email;
	global $intranet_naming;
	global $BDM_FullName;
	global $Cc;
    $recipient = NULL;
	$SQL = "SELECT email FROM tblScheduleJobs SJ, tblJobsRecipients JR WHERE SJ.id = JR.jobid AND module = 'CT' AND jobname = 'Notification Email'";
	$rs = mysqli_query ( $insightDBLink, $SQL );
//	$row = mysqli_fetch_object ( $rs );
//	$recipient [0] = $row->email ?? "";
	while ( $row = mysqli_fetch_object ( $rs ) ) {
		if ($row->email != "")
			$recipient [] = $row->email ?? "";
	}
	$recipientStr = json_encode($recipient);
	$logger->info("SendNotificationEmail: recipientStr=$recipientStr");
	$Subject = "Cost Termination Request Notification Email for ID: " . $ID;
	$headers = $webhynet_email;
	$FromTitle = "$intranet_naming System";
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCTermReq WHERE ID = '$ID'" );
	$ReqInfo = mysqli_fetch_array ( $query );
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID'" );
	while ( $value = mysqli_fetch_array ( $query ) ) {
		if ($value ['Role'] ?? false)
			$ReqInfo [$value ['Role']] = $value ['ActionUser'] ?? "";
		$ReqInfo ['Role'] [$value ['Sequence']] = $value ['ActionUser'] ?? "";
	}
	$message = "Cost Termination Request with Require Signed Disconnect Form has been submitted by " . ($BDM_FullName [$ReqInfo ['Role'] ['1']] ?? "") . ".\r\n\n";
	$logger->info("SendNotificationEmail: message=$message");
	if (! smtp_mail ( $recipient, $Subject, $message, $headers, $FromTitle )) {
		$logger->info("SendNotificationEmail: email sent failed for ID=$ID");
		echo "<br>could not send email";
	}
	else
		$logger->info("SendNotificationEmail: email sent successfully for ID=$ID");
}
function SendSignedDisconnectFormEmail($ID) {
	global $logger;
	$logger->info("SendSignedDisconnectFormEmail: ID=$ID");
	global $insightDBLink;
	global $webhynet_email;
	global $intranet_naming;
	global $BDM_FullName;
	global $PHP_AUTH_USER;
    $recipient = NULL;
	$Subject = "Cost Termination Request Signed Disconnect Form Email for ID: " . $ID;
	$headers = $webhynet_email;
	$FromTitle = "$intranet_naming System";
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCTermReq WHERE ID = '$ID'" );
	$ReqInfo = mysqli_fetch_array ( $query );
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID'" );
	while ( $value = mysqli_fetch_array ( $query ) ) {
		if ($value ['Role'] ?? false)
			$ReqInfo [$value ['Role']] = $value ['ActionUser'] ?? "";
		$ReqInfo ['Role'] [$value ['Sequence']] = $value ['ActionUser'] ?? "";
	}
	$SQL = "SELECT Email FROM tblStaffInfo WHERE LoginName = '" . $ReqInfo ['Role'] ['1'] . "'";
	$rs = mysqli_query ( $insightDBLink, $SQL );
	$row = mysqli_fetch_object ( $rs );
	$recipient [0] = $row->Email ?? "";
//	$message = "Cost Termination Request with Cost Request Log/Supporting of Event/Doc Type Require Signed Disconnect Form has been submitted by " . ($BDM_FullName [$ReqInfo ['Role'] ['4']] ?? "") . ".\r\n\n";
	$message = "Cost Termination Request with Cost Request Log/Supporting of Event/Doc Type Require Signed Disconnect Form has been submitted by " . ($BDM_FullName [$PHP_AUTH_USER] ?? "") . ".\r\n\n";
	$recipientStr = json_encode($recipient);
	$logger->info("SendSignedDisconnectFormEmail: recipientStr=$recipientStr, user=$PHP_AUTH_USER");
	if (! smtp_mail ( $recipient, $Subject, $message, $headers, $FromTitle )) {
		$logger->info("SendSignedDisconnectFormEmail: email sent failed for ID=$ID");
		echo "<br>could not send email";
	}
	else
		$logger->info("SendSignedDisconnectFormEmail: email sent successfully for ID=$ID");
}
function SendEmail($DocType, $ID, $newStep, $action, $EventType, $EventDetails, $fname, $subject = '', $firstLine = '', $lastLine = '') {
	global $insightDBLink;
	global $webhynet_email;
	global $intranet_naming;
	$FromTitle = "$intranet_naming System";
	$headers = $webhynet_email;
    $recipient = NULL;
	$ToTitle = NULL;
	global $PHP_AUTH_USER;
	global $BDM_FullName;
	global $server_path;
global $insight_root;
	
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCTermReq WHERE ID = '$ID'" );
	$ReqInfo = mysqli_fetch_array ( $query );
	$query = mysqli_query ( $insightDBLink, "SELECT * FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID'" );
	while ( $value = mysqli_fetch_array ( $query ) ) {
		if ($value ['Role'] ?? false)
			$ReqInfo [$value ['Role']] = $value ['ActionUser'] ?? "";
		$ReqInfo ['Role'] [$value ['Sequence']] = $value ['ActionUser'] ?? "";
	}
	$trid = _TRID ( $ID );
	if ($DocType == 'Status') {
		if ($newStep == 2 || $newStep == 4)
			$actionuser = $ReqInfo ['Role'] ['2'] ?? "";
		else if ($newStep == 3)
			$actionuser = $ReqInfo ['Role'] ['3'] ?? "";
		else
			$actionuser = $ReqInfo ['Role'] ['1'] ?? "";
	} else {
		if (in_array ( $ReqInfo ['CurrentStep'], [2, 4, 8, 10] ))
			$actionuser = $ReqInfo ['Role'] ['2'];
		else if (in_array ( $ReqInfo ['CurrentStep'], [3, 9] ))
			$actionuser = $ReqInfo ['Role'] ['3'] ?? "";
		else
			$actionuser = $ReqInfo ['Role'] ['1'] ?? "";
	}
	$SQL = "select Email from tblStaffInfo where LoginName = '" . $actionuser . "'";
	$rs = mysqli_query ( $insightDBLink, $SQL );
	$row = mysqli_fetch_object ( $rs );
	$recipient [0] = $row->Email ?? "";
	$ToTitle [0] = ($row->Email ?? "") . "";
	
	if ($ReqInfo ["CurrentStep"] == 3) {
		$SQL = "select Email from tblStaffInfo 
			where LoginName in ('" . $ReqInfo ['Role'] ['1'] . "','" . $ReqInfo ['Role'] ['2'] . "','" . $ReqInfo ['Role'] ['3'] . "','$PHP_AUTH_USER') and LoginName not in ('$actionuser')";
	} else {
		$SQL = "select Email from tblStaffInfo 
			where LoginName in ('" . $ReqInfo ['Role'] ['1'] . "','" . $ReqInfo ['Role'] ['2'] . "','$PHP_AUTH_USER') and LoginName not in ('$actionuser')";
	}
	global $Cc;
	// echo $SQL;
	$rs = mysqli_query ( $insightDBLink, $SQL );
	while ( $row = mysqli_fetch_object ( $rs ) ) {
		if ($row->Email != "") {
			$Cc [] = $row->Email ?? "";
		}
	}
	// $query = mysqli_query ( $insightDBLink, "SELECT PrevCostItemID FROM tblPCTermReq WHERE ID = '$ID'" );
	// $oldcostid = dbSelectColumnFromQuery ( $query, 0 );
	$oldcostid = dbSelectColumn($insightDBLink, "SELECT PrevCostItemID FROM tblPCTermReq WHERE ID = '$ID'", 0);
	if ($oldcostid == 0)
		echo "<br>Old Cost Item not found";
	$query = mysqli_query ( $insightDBLink, "SELECT SignedCo, CostType, Description, VendorCode FROM tblPCCostItem WHERE ID = '$oldcostid'" );
	$value = mysqli_fetch_array ( $query, MYSQLI_ASSOC );
	$ReqInfo ["SignedCo"] = $value ["SignedCo"] ?? "";
	$ReqInfo ["CostType"] = $value ["CostType"] ?? "";
	$ReqInfo ["CIDescription"] = $value ["Description"] ?? "";
	$ReqInfo ["VendorCode"] = $value ["VendorCode"] ?? "";
	// $query = mysqli_query ( $insightDBLink, "SELECT PONum FROM tblPCTermReq WHERE ID = '$ID'" );
	// $ReqInfo ["PONum"] = dbSelectColumnFromQuery ( $query, 0 );
	$ReqInfo["PONum"] = dbSelectColumn($insightDBLink, "SELECT PONum FROM tblPCTermReq WHERE ID = '$ID'", 0);
	$query = mysqli_query ( $insightDBLink, "SELECT CoName, ID From tblRegisteredCo where ID = " . $ReqInfo ["SignedCo"] );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) )
		$ReqInfo ["SignedCo_FullName"] = $value ["CoName"] ?? "";
	
	$query = mysqli_query ( $insightDBLink, "SELECT CoName FROM tblVendor WHERE EpicorCode = '" . $ReqInfo ["VendorCode"] . "'" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) )
		$ReqInfo ["Vendor_FullName"] = $value ["CoName"] ?? "";
	$query = mysqli_query ( $insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='CurrCode' and CodeValue = '" . $ReqInfo ['Currency'] . "'" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) )
		$ReqInfo ["Currency_FullName"] = $value ["Description"] ?? "";
	
	$query = mysqli_query ( $insightDBLink, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' and CodeValue = '" . $ReqInfo ['CostType'] . "'" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$ReqInfo ["CostType_FullName"] = $value ["Description"] ?? "";
	}

	$query = mysqli_query ( $insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND ActiveFlag = 1 AND CodeValue = '" . $ReqInfo ['CurrentStep'] . "'" );
	while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
		$ReqInfo ["CurrentStep_FullName"] = $value ["Description"] ?? "";
	}
	
	if ($DocType == "Status") {
		if ($ReqInfo ["UrgentFlag"] ?? false)
			$Subject .= "(URGENT)";
		$pasttense = ["Submit" => "Submitted", "ReSubmit" => "ReSubmitted", "Cancel" => "Cancelled", "Verify" => "Verified", "Approve" => "Approved", "Process" => "Processed", "Hold" => "Held", "Deny" => "Denied", "Confirm" => "Confirmed", "Void" => "Voided", "Unconfirm" => "Unconfirmed"];
		
		$futureaction = ["Submit" => "Verification", "ReSubmit" => "Verification", "Verify" => "Approval", "Approve" => "Processing", "Deny" => "ReSubmit"];
		if ($subject != '') {
			$Subject = $subject;
		}else {
		$Subject = "Cost Termination Request : " . _TRID ( $ID ) . " " . $pasttense[$action];
		}
		if ($firstLine != '') {
			$message = $firstLine;
		}
		else if ($pasttense [$action] ?? false)
			$message = "Cost Termination Request " . $trid . " has been " . $pasttense [$action] . ".\r\n\n";
		$message .= "Requester : " . ($BDM_FullName [$ReqInfo ['Role'] ['1']] ?? "") . "\r\n\n";
		$message .= "Request Date :  " . date ( "d-M-Y H:i:s", strtotime ( $ReqInfo ['RequestDate'] ?? "" ) ) . "\r\n\n";
		$message .= "Record Creation Date : " . date ( "d-M-Y H:i:s", strtotime ( $ReqInfo ['CreateDate'] ?? "") ) . "\r\n\n";
		$message .= "Signed Company:  " . ($ReqInfo ['SignedCo_FullName'] ?? "") . "\r\n\n";
		$message .= "Cost Type :  " . ($ReqInfo ["CostType_FullName"] ?? ""). "\r\n\n";
		$message .= "Vendor Name :  " . ($ReqInfo ['Vendor_FullName'] ?? ""). "\r\n\n";
		if (! isset ( $NewPO )) {
			$query = mysqli_query ( $insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'" );
			$NewPO = dbSelectColumnFromQuery ( $query, 0 );
		}
		if ($NewPO == 0) {
			$ReqInfo ['Description'] = "NIL";
			$ReqInfo ['Currency'] = "NIL";
			$ReqInfo ['TotalAmt'] = "NIL";
			$ReqInfo ['TotalAmt_USD'] = "NIL";
			$BDM_FullName [$ReqInfo ['Role'] ['3']] = "NIL";
		}
		$message .= "CI Description :  " . ($ReqInfo ['CIDescription'] ?? ""). "\r\n\n";
		$message .= "PR Description :  " . ($ReqInfo ['Description'] ?? ""). "\r\n\n";
		$message .= "PR Amount (Local Curr) : " . ($ReqInfo ['Currency'] ?? ""). " ";
		// $message .= ($NewPO?number_format($ReqInfo["TotalAmt"],2):"")."\r\n\n";
		$message .= ($ReqInfo ["Currency"] == "JPY" || $ReqInfo ["Currency"] == "KRW") ? ($NewPO ? number_format ( $ReqInfo ["TotalAmt"] ?? 0, 0 ) : "") : ($NewPO ? number_format ( $ReqInfo ["TotalAmt"] ?? 0, 2 ) : "");
		$message .= "\r\n\n";
		$message .= "PR Amount (USD) : " . ($NewPO ? number_format ( $ReqInfo ['TotalAmt_USD'] ?? 0, 2 ) : "NIL") . "\r\n\n";
		$message .= "PO Number : " . ($ReqInfo ['PONum'] ?? "") . "\r\n\n";
		$message .= "Processor : " . ($BDM_FullName [$ReqInfo ['Role'] ['2'] ?? ""] ?? "") . "\r\n\n";
		$message .= "Approver : " . ($BDM_FullName [$ReqInfo ['Role'] ['3'] ?? ""] ?? "") . "\r\n\n";
		if ($ReqInfo ["CurrentStep"] >= 6 && $ReqInfo ["CurrentStep"] <= 10) {
			$reason_count = 1;
			for($i = 0; $i < count ( $EventType ); $i ++) {
				if (strcasecmp ( $EventType [$i], $action ) == 0) {
					if (count ( $EventType ) == 1) {
						$message .= "$action Reason : " . stripslashes ( $EventDetails [$i] ?? "" ) . "\r\n\n";
					} else {
						$message .= "$action Reason $reason_count : " . stripslashes ( $EventDetails [$i] ?? "") . "\r\n\n";
						$reason_count ++;
					}
				}
			}
		}
		if ($futureaction [$action] ?? false)
			$message .= "Your request has been routed to " . $BDM_FullName [$actionuser] . " for " . $futureaction [$action] . ".\r\n\n";
		if ($lastLine != '') {
			$message .= $lastLine;
		}
		$message .= "Please click below for request $trid details.\r\n\n";
		$message .= "************************************************************\r\n\n";
		$message .= "Please Note: If clicking on the URL does not work,\r\n\n";
		$message .= "please copy and paste the entire URL in your browser window\r\n\n";
		$message .= "************************************************************\r\n\n";
//		$message .= "$server_path" . preg_replace ( '/.*htdocs/', '', getcwd () ) . "/CostRequest.php?ID=" . $ID . "";
		$message .= "$server_path"."$insight_root"."/cost-term/Fin/online_cost/CT/CostRequest.php?ID=".$ID;
		
		// echo "<br>".$recipient." ".$ToTitle." ".$Subject." ".$message." ".$headers." ".$FromTitle;
		// echo "<br><br>";
		// echo "<br> R1 ".$recipient[0];
		// echo "<br> R2 ".$recipient[1];
		// echo "<br> R3 ".$recipient[2];
		// echo "<br> R4 ".$recipient[3];
		// echo "<br> R5 ".$recipient[4];
		// echo "<br><br>";
		// echo "<br> CC 1 ".$Cc[0];
		// echo "<br> CC 2 ".$Cc[1];
		// echo "<br> CC 3 ".$Cc[2];
		// echo "<br> CC 4 ".$Cc[3];
		// echo "<br><br>";
		// echo "<br> totitle 1 ".$ToTitle[0];
		// echo "<br> totitle 2 ".$ToTitle[1];
		// echo "<br> totitle 3 ".$ToTitle[2];
		// echo "<br> totitle 4 ".$ToTitle[3];
		// echo "<br> totitle 5 ".$ToTitle[4];
		
		if (! smtp_mailcc ( $recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc ))
			echo "<br>could not send email";
	} else {
        $query = mysqli_query ( $insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeValue = '$EventType' AND CodeCat = 'EventLogCT'" );
        while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
            $ReqInfo ["EventType_FullName"] = $value ["Description"] ?? "";
        }

		$Subject = "Cost Termination Request Event Log: " . $trid;
		$message = "Event Log has been added for Cost Termination Request $trid. Please note the change to the Termination Request and proceed on actions when appropriate.\r\n\n";
		$message .= "Event Log Type :  " . ($ReqInfo ["EventType_FullName"] ?? ""). "\r\n\n";
		if ($EventDetails ?? false)
			$message .= "Event Log Description :  " . stripslashes ( $EventDetails ) . "\r\n\n";
		if ($fname ?? false)
			$message .= "File Attachment :  " . $fname . "\r\n\n";
		$message .= "Current CT status :  " . ($ReqInfo ['CurrentStep_FullName'] ?? ""). "\r\n\n";
		$message .= "Signed Company:  " . ($ReqInfo ['SignedCo_FullName'] ?? ""). "\r\n\n";
		$message .= "Cost Type :  " . ($ReqInfo ["CostType_FullName"] ?? ""). "\r\n\n";
		$message .= "Vendor Name :  " . ($ReqInfo ['Vendor_FullName'] ?? ""). "\r\n\n";
		if (! isset ( $NewPO )) {
			// $query = mysqli_query ( $insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'" );
			// $NewPO = dbSelectColumnFromQuery ( $query, 0 );
			$NewPO = dbSelectColumn($insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'", 0);
		}
		if ($NewPO == 0) {
			$ReqInfo ['Description'] = "NIL";
			$ReqInfo ['Currency'] = "NIL";
			$ReqInfo ['TotalAmt'] = "NIL";
			$ReqInfo ['TotalAmt_USD'] = "NIL";
			$BDM_FullName [$ReqInfo ['Role'] ['3']] = "NIL";
		}
		$message .= "PR Description :  " . ($ReqInfo ['Description'] ?? ""). "\r\n\n";
		$message .= "PR Amount (Local Curr) : " . ($ReqInfo ['Currency'] ?? ""). " ";
		// $message .= ($NewPO ? number_format($ReqInfo['TotalAmt'],2):"")."\r\n\n";
		$message .= (isset($ReqInfo ["Currency"]) && ($ReqInfo ["Currency"] == "JPY" || $ReqInfo ["Currency"] == "KRW")) ? ($NewPO ? number_format ( $ReqInfo ["TotalAmt"] ?? 0, 0 ) : "") : ($NewPO ? number_format ( $ReqInfo ["TotalAmt"], 2 ) : "");
		$message .= "\r\n\n";
		$message .= "PR Amount (USD) : " . ($NewPO ? number_format ( $ReqInfo ['TotalAmt_USD'], 2 ) : "NIL") . "\r\n\n";
		$message .= "PO Number : " . ($ReqInfo ['PONum'] ?? "") . "\r\n\n";
		$message .= "Processor : " . ($BDM_FullName [$ReqInfo ['Role'] ['2']] ?? "") . "\r\n\n";
		$message .= "Approver : " . ($BDM_FullName [$ReqInfo ['Role'] ['3']] ?? "") . "\r\n\n";
		$message .= "Please click below for request $trid details.\r\n\n";
		$message .= "************************************************************\r\n\n";
		$message .= "Please Note: If clicking on the URL does not work,\r\n\n";
		$message .= "please copy and paste the entire URL in your browser window\r\n\n";
		$message .= "************************************************************\r\n\n";
//		$message .= "$server_path"."/Fin/online_cost/CT"."/CostRequest.php?ID=".$ID;
		$message .= "$server_path"."$insight_root"."/cost-term/Fin/online_cost/CT"."/CostRequest.php?ID=".$ID;
		if ($PHP_AUTH_USER != $actionuser) {
			
			// echo "<br>".$recipient." ".$ToTitle." ".$Subject." ".$message." ".$headers." ".$FromTitle." ".$Cc;
			// echo "<br><br>";
			// echo "<br> R1 ".$recipient[0];
			// echo "<br> R2 ".$recipient[1];
			// echo "<br> R3 ".$recipient[2];
			// echo "<br> R4 ".$recipient[3];
			// echo "<br> R5 ".$recipient[4];
			// echo "<br><br>";
			// echo "<br> CC ".$Cc[0];
			// echo "<br> CC ".$Cc[1];
			// echo "<br> CC ".$Cc[2];
			// echo "<br> CC ".$Cc[3];
						
			if (! smtp_mailcc ( $recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc ))
				echo "<br>could not send email";
		}
	}
}
function findSignedCoFromOCI($ct_id) {
	global $insightDBLink;
	/* get signed company of old cost item by cost termination id */
	$sql = "SELECT PrevCostItemID FROM tblPCTermReq WHERE ID = $ct_id";
	// $query = mysqli_query ( $insightDBLink, $sql );
	$ci_id = dbSelectColumn($insightDBLink, $sql, 0);
	if (isset($ci_id)) {
		// $ci_id = dbSelectColumnFromQuery ( $query, 0 );
		$sql = "SELECT SignedCo FROM tblPCCostItem WHERE ID = $ci_id";
		$signed_co = dbSelectColumn($insightDBLink, $sql, 0);
		// $query = mysqli_query ( $insightDBLink, $sql );
        return $signed_co ?? false;
	} else {
		return false;
	}
}
function findSignedCoFromNCI($ci_id) {
	global $insightDBLink;
	/* get signed company of new cost item by cost termination id */
	$sql = "SELECT SignedCo FROM tblPCCostItem WHERE ID = $ci_id";
	// $query = mysqli_query ( $insightDBLink, $sql );
	// $signed_co = dbSelectColumnFromQuery ( $query, 0 );
	$signed_co = dbSelectColumn($insightDBLink, $sql, 0);
    return $signed_co ?? false;
}
function findPONumFromNCI($ci_id) {
	global $insightDBLink;
	/* get po num of new cost item by cost termination id */
	// $sql = "SELECT PONum FROM tblPCCostItem WHERE ID = $ci_id";
	// $query = mysqli_query ( $insightDBLink, $sql );
	$po_num = dbSelectColumn($insightDBLink, $sql, 0);
    return $po_num ?? false;
}
function findNewCostItemId($ct_id) {
	global $insightDBLink;
	/* find new cost item id by cost termination id */
	$sql = "SELECT ID FROM tblPCCostItem WHERE TermReqID = $ct_id";
	// $query = mysqli_query ( $insightDBLink, $sql );
	$new_ci_id = dbSelectColumn($insightDBLink, $sql, 0);
    return $new_ci_id ?? false;
}
//function findEpicorCompanyCode($signed_co) {
//	global $insightDBLink;
//	$sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCo = tblRegisteredCo.ID
//		WHERE ID = " . $signed_co;
//	// $query = mysqli_query ( $insightDBLink, $sql );
//	$epi_co_code = dbSelectColumn($insightDBLink, $sql, 0);
//	if (isset($epi_co_code)) {
//		// $epi_co_code = dbSelectColumnFromQuery ( $query, 0 );
//		return $epi_co_code;
//	} else {
//		return false;
//	}
//}
function firstCharNumeric($str_chk) {
	if (strlen ( $str_chk )) {
		$int_len = strlen ( $str_chk );
		
		for($i = 0; $i < $int_len; $i ++) {
			$chr_chk = substr ( $str_chk, 0, 1 );
			if (is_numeric ( $chr_chk )) {
				if ($chr_chk != 0) {
					return $str_chk;
				} else {
					$str_chk = substr ( $str_chk, 1 );
				}
			} else {
				$str_chk = substr ( $str_chk, 1 );
			}
		}
	}
}
function unformatAccCode($code) {
	if ($code) {
		$code = str_replace ( "-", "", $code );
	}
	return $code;
}
function formatAccCode($code) {
	if ($code) {
		$code = unformatAccCode ( $code );
		
		$seg1 = substr ( $code, 0, 5 );
		$seg2 = substr ( $code, 5, 4 );
		$seg3 = substr ( $code, 9, 4 );
		$seg4 = substr ( $code, 13 );
		
		$code = $seg1 . "-" . $seg2 . "-" . $seg3 . "-" . $seg4;
	}
	return $code;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
	<LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">
		<LINK REL="STYLESHEET" TYPE="text/css" HREF="style.css">
			<script>
var sr_corr = [];
var ServEndDay = <?php global $ReqOCItem; echo $ReqOCItem["EndDate"] ?? "" == "" ? 0 : date("j", strtotime($ReqOCItem["EndDate"]))?>; //day 
var ServEndYear = <?php global $ReqOCItem;  echo $ReqOCItem["EndDate"] ?? "" == "" ? 0 : date("Y", strtotime($ReqOCItem["EndDate"]))?>; //year
var ServEndMonth = <?php global $ReqOCItem;  echo $ReqOCItem["EndDate"] ?? "" == "" ? 0 : date("n", strtotime($ReqOCItem["EndDate"]))?>; //month
var TermNoticeDay = <?php global $ReqOCItem;  echo $ReqOCItem["TermNoticeDay"] ?? "" == "" ? 0 : $ReqOCItem["TermNoticeDay"]?>;
var d = document;
// var xmlDoc;

function ShowSel(file, width){
	width = width ? width: 800;
	var height = 600;
	var status = 0;
	var scroll = 1;
	window.open(file,'',"toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
}

function reset(){
	this.Input.reset();
}

function clearOptions(selectObj) {
	selectObj.length = 0; 
}

/* LOADJSONDOC OPERATION - MUST RETURN THE DERFERRER IN THE FUNCTION */
function renewApproverList(k) { 
	if (window.XMLHttpRequest)
		xmlhttp = new XMLHttpRequest();
	else if (window.ActiveXObject)
		xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
	else xmlhttp = null;
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking the status of old cost item.');
	
	var T_T = document.Input.Approver;
	clearOptions(T_T);
	T_T.options[0] = new Option('- Please Select -',"");
	disableALLbtn(true);
	
	var url='responsexml.php?type=approver&signedco='+k;
	// xmlhttp.onreadystatechange = function change() {};
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) {
		var xmlDoc = xmlhttp.responseXML;
		
		for (i = 0; i < xmlDoc.getElementsByTagName('approver').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('approver')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('approver')[i].childNodes[0].childNodes[0].nodeValue);
		}
		disableALLbtn(false);
		
		checkPeople(document.Input.Approver.value, document.Input.Approver);
		checkPeople(document.Input.Buyer.value, document.Input.Buyer);
		checkPeople(document.Input.Requester.value, document.Input.Requester);
		// checkRegion(1);
	}
}

function renew_curr_options(k) { 
	var T_T = document.Input.Ccy;
	clearOptions(T_T);
	T_T.options[0] = new Option(' - Please Select - ', '');
	if (!k) return false;
	
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	var url = 'responsexml.php';
	url = url+'?codecat='+k+'&type=curr';
	
	xmlhttp.open('GET', url, false);
	// xmlhttp.onreadystatechange = changeCurrOptions;
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		// var T_T = document.Input.Ccy;
		var xmlDoc = xmlhttp.responseXML; 
		for (var i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) { 
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
		}
	}	
}

function addCommas(nStr) { 
  nStr += ''; 
  x = nStr.split('.'); 
  x1 = x[0]; 
  x2 = x.length > 1 ? '.' + x[1] : ''; 
  var rgx = /(\d+)(\d{3})/; 
  while (rgx.test(x1)) { 
    x1 = x1.replace(rgx, '$1' + ',' + '$2'); 
  } 
  return x1 + x2; 
}

function stripNonNumeric(str) { 
  str += ''; 
  var rgx = /^\d|\.|-$/; 
  var out = ''; 
  for( var i = 0; i < str.length; i++ ) 
  { 
    if( rgx.test( str.charAt(i) ) ){ 
      if( !( ( str.charAt(i) == '.' && out.indexOf( '.' ) != -1 ) || 
             ( str.charAt(i) == '-' && out.length != 0 ) ) ){ 
        out += str.charAt(i); 
      } 
    } 
  } 
  return out; 
}

function submitForm(submitmode) {
	document.Input.action.value = submitmode;
	temp = '';
	if (submitmode=='Confirm') {
		var m = [document.Input.TermYear,
				 document.Input.TermMon,
				 document.Input.TermDay,
				];
		var m_n = ['Termination Year',
				   'Termination Month',
				   'Termination Day',
					];
		var comma = '';
		for (var i=0, o; o=m[i]; i++) { 
			if (!o.value && o.style.display != 'none' && (o.length == undefined || o.length > 1)) {
				if (!comma) {
					temp += 'Missing in the Termination Confirmation part:\n';
				}
				if (o.style) o.style.background = '#FDD';
				temp += comma + m_n[i];
				comma = ', ';
			} else {
				if (o.style) o.style.background = '#FFF';
			}
		}
		if (comma) temp += '.\n';
	}
	if (submitmode=='Deny' || submitmode=='Cancel' || submitmode=='Hold' || submitmode=='Void') {
		okLog = 0; 
  		for (i=0;i<log_num;i++) {
   			if (!getObject('EventType', i).value) continue;
	   		if (getObject('EventType', i).value == submitmode.toUpperCase()) {
 	   			if (!getObject('EventDetails', i).value) {
	     				temp += '\nPleae input '+submitmode+' Reason in Line '+(i+1)+' Event/Log Details. \n';
 	    				continue;
	    			}
	    			okLog++;
   			}
	  	}
	  	if (!okLog && <?php echo (!$Lognum ? 'true' : 'false') ?> && temp=='') temp += 'Please select '+submitmode+' Reason in Event/Log Type.\n';
		<?php $NewPO = dbSelectColumn($insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'", 0); if ($NewPO): { ?>
		if (submitmode == 'Void') {
			if (!checkcanVoid(document.Input.ID.value)) {
				temp += '\nError! Cost Item already paid beyond termination date!';
			}
		}
		<?php } endif; ?>
 	}
	
	if(submitmode=="Save")	{
		<?php if ($mode=='new' || $mode=='edit'): { ?>
		
		// budget_no = document.Input.BRBudget_ID.value;
		// budget_no = budget_no.substring(0,2);

		// if(budget_no != 'BR') temp += "The Budget No format is not correct.\n";
		
		// if (document.Input.elements['NewPO'].value == 1) {
		// var BRvalid = checkBRNum(document.Input.BRBudget_ID.value, '', document.Input.Requester.value); 
		// if (! BRvalid)  return;
		// }
		
		if(!document.Input.Requester.value) temp += "Missing Requester.\n";
		document.Input.hidtotal.value = stripNonNumeric(document.Input.total.value);
		document.Input.hidtotal_usd.value = stripNonNumeric(document.Input.total_usd.value);
		<?php
		} endif;
		if ((($ReqInfo ['CurrentStep'] ?? "") == 3 && ! $viewmode && ($requester_same_region || $PHP_AUTH_USER == $ReqInfo ['Role'] ['3']))): {
			?>
			if(!document.Input.Approver.value) temp += "Missing Approver.\n";
		<?php }elseif ((($ReqInfo ['CurrentStep'] ?? "") == 2 && ! $viewmode && ($requester_same_region || $PHP_AUTH_USER == $ReqInfo ['Role'] ['2']))): {
			?>
			if(!document.Input.Buyer.value) temp += "Missing Processor.\n";
		<?php } endif; ?>

		<?php #REGION task 22315: Allow processor to amend actual termination date if the CT status is confirmed. ?>
		<?php if (($ReqInfo ['CurrentStep'] ?? "") == 11 && ! $viewmode && ($PHP_AUTH_USER == $ReqInfo ['Role'] ['2'] || $processor_same_region)): {?>
				var m = [document.Input.TermYear,
						 document.Input.TermMon,
						 document.Input.TermDay,
						 document.Input.StopYear,
						 document.Input.StopMon,
						 document.Input.StopDay,
						];
				var m_n = ['Termination Year',
						   'Termination Month',
						   'Termination Day',
						   'Billing Stop Year',
						   'Billing Stop Month',
						   'Billing Stop Day',
							];
				var comma = '';
				for (var i=0, o; o=m[i]; i++) { 
					if (!o.value && o.style.display != 'none' && (o.length == undefined || o.length > 1)) {
						if (!comma) {
							temp += 'Missing in the Termination Confirmation part:\n';
						}
						if (o.style) o.style.background = '#FDD';
						temp += comma + m_n[i];
						comma = ', ';
					} else {
						if (o.style) o.style.background = '#FFF';
					}
				}
		<?php } endif; ?>
		<?php #ENDREGION task 22315: ?>
	}
	
	if (submitmode=="Approve"){
		<?php if((($ReqInfo['CurrentStep'] ?? "") ==3 && !$viewmode && ($requester_same_region || $PHP_AUTH_USER==$ReqInfo['Role']['3']))):{ ?>
		if(!document.Input.Approver.value) temp += "Missing Approver.\n";
		<?php } endif; ?>
	}
	if (submitmode=="Verify"){
		<?php if((($ReqInfo['CurrentStep'] ?? "") == 2 && !$viewmode &&($requester_same_region|| $PHP_AUTH_USER==$ReqInfo['Role']['2']))):{ ?>
		if(!document.Input.Buyer.value) temp += "Missing Processor.\n";
		<?php } endif; ?>
	}
	<?php
	
	// $query = mysqli_query ( $insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'" );
	// $NewPO = dbSelectColumnFromQuery ( $query, 0 );
	$NewPO = dbSelectColumn($insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'", 0);
	$RequireForm = dbSelectColumn($insightDBLink, "SELECT NoticeFlag FROM tblPCTermReq WHERE ID = '$ID'", 0);
	if ($NewPO): {
		?>
		if (submitmode == "Process") {
			var m = [document.Input.PoNum,
						document.Input.POIssueYear, 					
						document.Input.POIssueMon, 					
						document.Input.POIssueDay, 					
						document.Input.VenderContact];
			var m_n = ["PO Number",
						"PO Issue Year", 
						"PO Issue Month", 
						"PO Issue Day", 
						"Vendor Contact Name"];

			var comma = '';
			for(var i=0, o; o=m[i]; i++) {
				if(!o.value && o.style.display != 'none' && !o.disabled && (o.length == undefined || o.length > 1)) {
					if(!comma) {
						temp += "Missing in the Process Request part:\n";
					}
					if(o.style) o.style.background = "#FDD";
					temp += comma + m_n[i];
					comma = ', ';
				} else {
					if(o.style) o.style.background = "#FFF";
				}
			}
			if(comma)	temp += ".\n";
			<?php if (!$flag_pocopy_log): { ?>
				if (temp == '')	{
					<?php if ($ReqInfo["InternalPOFlag"] == "1"): { ?>
					okLog = 0; 
					for (i=0;i<log_num;i++){
						if (!getObject("EventType", i).value) continue;
						if (getObject("EventType", i).value == 'POCOPY'){
							if (!getObject("EventDetails", i).value && !getObject("userfile", i).value) {
								temp += "\nPlease upload Signed PO copy in Line "+(i+1)+" Event/Log File Attachment. \n";
								continue;
							}
							okLog++;
						}
					}
					if (!okLog && <?php echo (!$Lognum ? "true" : "false")?> && temp=="") temp += "Please select Signed PO copy in Event/Log Type.\n";
					<?php } endif; ?>
				}
			<?php } endif; ?>
		}
	<?php } elseif ($RequireForm): { ?>
		if (submitmode == "Process") {
			okLog = 0; 
			for (i = 0; i < log_num; i++) {
				if (!getObject('EventType', i).value) continue;
				if (getObject('EventType', i).value == "SIGNEDFORM") {
					if (!getObject('EventDetails', i).value) {
	     				temp += '\nPleae input Signed Disconnect Form Details in Line ' + (i+1) + ' Event/Log Details. \n';
 	    				continue;
	    			}
	    			okLog++;
				}
			}
			if (!okLog && <?php echo (!$Lognum ? 'true' : 'false') ?> && temp=='') temp += 'Please select Signed Disconnect Form in Event/Log Type.\n';
		}
	<?php } endif; ?>
	
	if (submitmode == 'Submit' || submitmode == 'ReSubmit') {
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
		if (document.Input.elements['NewPO'][0].checked) {
			var m = [document.Input.Requester,
						document.Input.CostItem,
						document.Input.TarTermDate_year,
						document.Input.TarTermDate_month,
						document.Input.TarTermDate_day,						
						document.Input.Buyer, 					
						document.Input.Approver, 
						document.Input.optPOLoc, 
						document.Input.optShipToLoc, 
						document.Input.BillingPeriod,
						document.Input.Description,
						document.Input.gl,
						document.Input.VenderContact,
						document.Input.Ccy,
						document.Input.UnitPrice,
						document.Input.UnitOfMeasure,					
						document.Input.Qty];
			var m_n = ['Requester',
						'Old Cost Item',
						'Target Term Date Year',
						'Target Term Date Month',
						'Target Term Date Day',						
						'Processor', 
						'Approver', 					
						'PO Location', 					
						'Ship-to Location', 
						'Bill Period',
						'Description',
						'GL Account Code',
						'Vendor Contact Name',
						'Currency',
						'Unit Price',
						'UOM',						
						'Qty'];
		} else {
<?php } else { ?>
			if (!document.Input.elements['RequireForm'][0].checked && !document.Input.elements['RequireForm'][1].checked)
				temp += "Please select Yes or No in \"Require Signed Disconnect Form\" option\n";
<?php } ?>
			$('gl').value = '';
			var m = [document.Input.Requester,
						document.Input.Buyer, 					
						document.Input.CostItem,
						document.Input.TarTermDate_year,
						document.Input.TarTermDate_month,
						document.Input.TarTermDate_day];
			var m_n = ['Requester',
						'Processor', 
						'Old Cost Item',
						'Target Term Date Year',
						'Target Term Date Month',
						'Target Term Date Day'];		
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
		}						
<?php } ?>

		var comma = '';
		for(var i=0, o; o=m[i]; i++) { 
			if((!o.value || (o.value == 99 && m_n[i] == 'Bill Period') || (o.value==0 && m_n[i] == 'Qty')) && o.style.display != 'none' && (o.length == undefined || o.length > 1)) {
				if(!comma) {
					temp += "Missing in the Termination Request part:\n";
				}
				if(o.style) o.style.background = "#FDD";
				temp += comma + m_n[i];
				comma = ', ';
			} else {
				if(o.style) o.style.background = "#FFF";
			}
		}
		if(comma)	temp += ".\n";

		if (window.XMLHttpRequest)
			xmlhttp = new XMLHttpRequest();
		else if (window.ActiveXObject)
			xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
		else xmlhttp = null;
		if (xmlhttp == null) alert ('Your Browswer does not support real time checking the status of old cost item.');

		var url='responsexml.php?type=checkold&id='+document.Input.CostItem.value;
		// xmlhttp.onreadystatechange = function change() {};
		xmlhttp.open('GET', url, false);
		xmlhttp.send(null);
		
		if (xmlhttp.readyState==4) {
			if (xmlhttp.responseText == -1) temp += 'The old cost item is occupied by other request.';
			else if (xmlhttp.responseText == -2) temp += 'The old cost item is not active.';
		}		

		document.Input.hidtotal.value = stripNonNumeric(document.Input.total.value);
		document.Input.hidtotal_usd.value = stripNonNumeric(document.Input.total_usd.value);
		if (document.Input.hidtotal_usd.value > 999999999999999) temp += "\nTotal Amount in USD Overflow!\n";
		if (document.Input.hidtotal.value > 999999999999999) temp += "\nTotal Amount in Local Currency Overflow!\n";

		if (!document.Input.elements['BudgetAppvFlag'][0].checked) temp += "\nPlease get budget approval before do the CT submission!\n";
		//alert(document.Input.elements['BudgetAppvFlag'][0].checked);
		
		<?php if (!$flag_vendor_log): { ?>
			if (temp == "" && stripNonNumeric(document.Input.total_usd.value) > 50000)
			{
				okLog = 0; 
				for (i=0;i<log_num;i++){
					if (!getObject("EventType", i).value) continue;
					if (getObject("EventType", i).value == 'VENDOR'){
						if (!getObject("EventDetails", i).value && !getObject("userfile", i).value) {
							temp += "\nTotal Amount in USD > 50K, please input Justification for the vendor in Ref "+(i+1)+" Event/Log Details. \n";
							continue;
						}
						okLog++;
					}
				}
				if (!okLog && <?php echo (!$Lognum ? "true" : "false")?> && temp=="") temp += "Total Amount in USD > 50K, please select Justification for the vendor in Event/Log Type.\n";
			}
		<?php } endif; ?>
	}
	
	if (submitmode == 'Submit' || submitmode == 'ReSubmit') {
	
	//alert(document.Input.BRBudget_ID.value);
	//alert(document.Input.CostItem.value);
	//alert(document.Input.gl.value);
	//alert(document.Input.hidtotal_usd.value);

	
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
	if (document.Input.elements['NewPO'][0].checked && document.Input.BRBudget_ID.value != '') {
		
		if (!checkBRNumValid(document.Input.BRBudget_ID.value, document.Input.ID.value, document.Input.Requester.value)) {
			temp += 'Invalid Budget ID! Please Input Again!';
		}
	}
<?php } ?>
	
	};
	
	
	
	

		
		
		
		
		
	
	
	
	
	if (temp) {
		alert(temp);
		return;
	} else {
		if (submitmode == 'Submit' || submitmode == 'ReSubmit') { if (!confirm('Are you sure want to submit?'))	return; }
		if (submitmode == 'Unconfirm') {
			if (!confirm('Are you sure want to unconfirm?'))
				return;
		}
		document.Input.submit();
	}

}
function print_month_options() {
	var month_List = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
	temp = '<option value="">- - -</option>';
	for(i=0;i<12;i++)	temp += '<option value="' + (i+1) + '">' + month_List[i] + '</option>';
	return temp;
}
/* Modified by JM add more prev years to selection */
function print_year_options() {
	temp = '<option value="">- - -</option>';
	for(i=<?php echo (date("Y")-15)?>;i<=<?php echo (date("Y")+50)?>;i++)	temp += '<option value="' + i + '">' + i + '</option>';
	return temp;
}

function print_day_options() {
	temp = '<option value="">- - -</option>';
	for(i=1;i<=28;i++)	temp += '<option value="' + i + '">' + i + '</option>';
	return temp;
}

function renew_day_options_1(a) {
	console.log("renew_day_options_1 called with a [" + a + "]");
	if (a == 2) var d = document.Input.TermDay
	else if (a == 3) var d = document.Input.StopDay
	else var d = document.Input.POIssueDay;
	
	if (a == 2) var y = document.Input.TermYear
	else if (a == 3) var y = document.Input.StopYear
	else var y = document.Input.POIssueYear;
	
	if (a == 2) var m = document.Input.TermMon
	else if (a == 3) var m = document.Input.StopMon
	else var m = document.Input.POIssueMon;
	
	var m_d = new Array(31,28,31,30,31,30,31,31,30,31,30,31);
	console.log("renew_day_options_1 before");
	if (!y || !m || !d)
		return;
	console.log("renew_day_options_1 NOT return");
	m_d[1] += (y.value % 4) == 0 ? 1 : 0;
	console.log("renew_day_options_1 after");
	var tempvalue = 0;
	if(d.value) tempvalue = d.value;
	clearOptions(d); 
	d.options[0] = new Option('- - -',"");
	for(i=1;i<=m_d[m.value-1];i++)	d.options[i] = new Option(i, i);
	if(tempvalue && tempvalue<=m_d[m.value-1]) d.value = tempvalue;

}

function isInteger(s) {
	return (s.toString().search(/^-?[0-9]+$/) == 0);
}

function PONum(){
	var q = document.Input.PoNum;
	if (isInteger(q.value) && q.value.length == 9 && q.value != 0)
				q.value = "PO" + q.value;
	
}
function brnumformat() {
	var q = document.Input.BRBudget_ID;
	q.value = q.value.replace(/\D/g,'');
	if (q.value == '') {
		document.getElementById("a_budget_usage").style.display = "none";
		
	}else {
	q.value = 'BR' + Array(8 + 1 - q.value.length).join('0') + q.value;
	}
}
function ocnumformat() {
	var q = document.Input.CostItem;
	q.value = q.value.replace(/CI|Ci|cI|ci/, '');
	if (isInteger(q.value)){
		if (q.value.length <= 8){
			if (q.value != 0)
				q.value = "CI" + Array(8 + 1 - q.value.length).join('0') + q.value;
			else q.value = "";
		} else q.value = "";
	} else q.value = "";
}

function checkoldcost(v, noalert, updaterate) {  
	if (window.XMLHttpRequest)
		xmlhttp = new XMLHttpRequest();
	else if (window.ActiveXObject)
		xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
	else xmlhttp = null;
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking the status of old cost item.');

	var url='responsexml.php?type=checkold&id='+v;
	// xmlhttp.onreadystatechange = function change() {};
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);

	if (xmlhttp.readyState==4) {
		if (!noalert) {
			if (xmlhttp.responseText == 0) {
				alert('Old Cost Item not found!');
				document.Input.CostItem.value = '';
				
			} else if (xmlhttp.responseText == -1) {
				alert('The old cost item is occupied by other request.');
				// document.Input.CostItem.value = '';
				
			} else if (xmlhttp.responseText == -2) {
				alert('The old cost item is not active.');
				// document.Input.CostItem.value = '';
			}			
		}
		getoldcostitem(v,xmlhttp.responseText,updaterate);
	}	
}

function getoldcostitem(v, showflag, updaterate) { 
	if (window.XMLHttpRequest)
		xmlhttp = new XMLHttpRequest();
	else if (window.ActiveXObject)
		xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
	else xmlhttp = null;
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking the status of old cost item.');

	var url='responsexml.php?type=fillin&id='+v; 
	// xmlhttp.onreadystatechange = function change() {};
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		xmlDoc = xmlhttp.responseXML;
		fillintable(xmlDoc, showflag, updaterate);
	}	
}

function fillintable(xml, showflag, updaterate) { 
	var m = ['OCIssuePO',
			'OCSignedCo',
			'OCIssuePODate',
			'OCVendorType',
			'OCPONum',
			'OCVendor',
			'OCPOItemNum',
			'OCVendorContact',
			'OCLISPONum',
			'OCBillPeriod',
			'OCVendorCircuitID',
			'OCTermNoticePeriod',
			'OCCostType',
			'OCCurrency',
			'OCCostCat',
			'OCUnitPrice',
			'OCCostSubcat',
			'OCQty',
			'OCReachCostType',
			'OCSRNum',
			'OCUSN',
			'OCTotalAmtUSD',
			'OCPrjNum',
			'OCStartDate',
			'OCEndDate',
			'OCGLCode',
			'OCCCC',
			'OCWONum',
			'OCDesc',
			'OCAEndAddr',
			'OCBEndAddr',
			'OCVendorOrderNum'];
	var n = ['POFlag',
			'SignedCo',
			'PODate',
			'VendorType',
			'PONum',
			'VendorCode',
			'POLineNum',
			'VendorContact',
			'LISPONum',
			'BillingPeriod',
			'VendorCircuitID',
			'TermNoticeDay', 
			'CostType',
			'Currency',
			'CostCat',
			'UnitCost',
			'CostSubcat',
			'Quantity',
			'ReachCost',
			'SRNum',
			'UniversalServiceNumber',
			'USDAmount',
			'ProjectNum',
			'nfStartDate',
			'nfEndDate',
			'GLCode',
			'CCC',
			'WONum',
			'Description',
			'AendAddr',
			'BendAddr',
			'VendorDocNum'];
	if (showflag != 0) {
		for (var i = 0,j,k; j=m[i],k=n[i]; i++) {	

			if (xmlDoc && xmlDoc.getElementsByTagName(k)[0].childNodes[0]) {
				$(j).innerHTML = rawurldecode(xmlDoc.getElementsByTagName(k)[0].childNodes[0].nodeValue);
				if (k=='GLCode' && $('gl')){
					//alert("hello k="+k);
					 $('gl').value = formatAccCode(xmlDoc.getElementsByTagName(k)[0].childNodes[0].nodeValue);
				}
			} else {
				$(j).innerHTML = '';
				if (k=='GLCode' && $('gl')) {
					//alert("world k="+k);
					 $('gl').value = '';
				}
			}
		}
	} else {
		for (var i = 0,j; j=m[i]; i++) {
			$(j).innerHTML = '';
		}
		$('OCTotalAmt').innerHTML = '';
		$('OCBillToAddr').innerHTML = '';
		document.Input.SignedCo.value = '';
		renewLocation();
		disable_glac();
		return;
	}
	$('OCTotalAmt').innerHTML = $('OCQty').innerHTML * $('OCUnitPrice').innerHTML; 
	$('OCTotalAmt').innerHTML = addCommas(round2ByCurr($('OCTotalAmt').innerHTML, xmlDoc.getElementsByTagName('Currencyshort')[0].childNodes[0].nodeValue));
	$('OCUnitPrice').innerHTML = addCommas($('OCUnitPrice').innerHTML); 
	
	$('OCTotalAmtUSD').innerHTML = addCommas(Math.round($('OCTotalAmtUSD').innerHTML*100)/100);
	if ($("OCTermNoticePeriod").innerHTML == 0 ||$("OCTermNoticePeriod").innerHTML == 1)$("OCTermNoticePeriod").innerHTML += ' day';
	else $("OCTermNoticePeriod").innerHTML += ' days';
	
	if (document.Input.Ccy && xmlDoc.getElementsByTagName('SignedCoNum')[0].childNodes[0]) { 
		renewApproverList(xmlDoc.getElementsByTagName('SignedCoNum')[0].childNodes[0].nodeValue);
		renew_curr_options(xmlDoc.getElementsByTagName('SignedCoNum')[0].childNodes[0].nodeValue);		
		OptionSelector(document.Input.Ccy, xmlDoc.getElementsByTagName('Currencyshort')[0].childNodes[0].nodeValue); 
		checkNum(updaterate, true);
	}
	
	if (xmlDoc.getElementsByTagName("EndDate")[0].childNodes[0]) {
		var strDate = xmlDoc.getElementsByTagName("EndDate")[0].childNodes[0].nodeValue;
		var splitDate = strDate.split('-'); 
		ServEndYear = splitDate[0]; 
		ServEndMonth = splitDate[1];
		ServEndDay = splitDate[2];
	} else {
		ServEndYear = 0; 
		ServEndMonth = 0;
		ServEndDay = 0;	
	}
	
	var strPeriod = xmlDoc.getElementsByTagName('TermNoticeDay')[0].childNodes[0] ? xmlDoc.getElementsByTagName('TermNoticeDay')[0].childNodes[0].nodeValue : "";
	var splitPeriod = strPeriod.split(' '); 	
	TermNoticeDay = parseInt(splitPeriod[0]);
	
	if (document.Input.TarTermDate_year) chkEarlyTerm();
	
	// show bill to address
	var signed_co; 
	if (xmlDoc.getElementsByTagName('SignedCoNum')[0].childNodes[0]) {
		signed_co = xmlDoc.getElementsByTagName('SignedCoNum')[0].childNodes[0].nodeValue;
		document.Input.SignedCo.value = signed_co;
		showBillToAddr(signed_co);
	} else {
		signed_co = '';
		document.Input.SignedCo.value = '';
	}
	if (document.Input.optPOLoc && document.Input.optShipToLoc) renewLocation(signed_co);
	if (document.Input.gl) {
		disable_glac(signed_co);
	}
	
	// set sr link
	if (xmlDoc.getElementsByTagName('SRNum')[0].childNodes[0]) {
		var str_srnum = xmlDoc.getElementsByTagName('SRNum')[0].childNodes[0].nodeValue;
		var int_srnum = parseInt(str_srnum.replace(/sr/i, ''), 10); 
		$('OCSRNum').innerHTML = '<a href="javascript:openWindow(\'/sales8/sas/salesBusiness/BusDevelop/Sales/salesDetails.php?ID='+int_srnum+'&Act=view\', 790, 550, \'yes\')">'+$('OCSRNum').innerHTML+'</a>';
	}
}

function checkDate() {

	//var OCStartD = getObject("OCStartDate").value;
	
	//var OCEndD = getObject("OCEndDate").value;
	var smonthNames = [ "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec" ];
	
	var OCStartD=document.getElementById("OCStartDate").innerHTML;
	var OCEndD=document.getElementById("OCEndDate").innerHTML;
	
	var OCStartDd=OCStartD.substring(0,2);
	var OCStartDm=OCStartD.substring(3,6);
	var OCStartDy=OCStartD.substring(7,11);
	var dOCStartD=new Date(OCStartDm + " " + OCStartDd + "," + OCStartDy);
	//var vdOCStartD = Date.parse(OCStartDm + " " + OCStartDd + "," + OCStartDy);
	//alert(vdOCStartD);	

	var OCEndDd=OCEndD.substring(0,2);
	var OCEndDm=OCEndD.substring(3,6);
	var OCEndDy=OCEndD.substring(7,11);
	var dOCEndD=new Date(OCEndDm + " " + OCEndDd + "," + OCEndDy);
	//var vdOCEndD = Date.parse(OCEndDm + " " + OCEndDd + "," + OCEndDy);
	//alert(vdOCEndD);	
	
	var y1 = getObject("TermYear").value;
	var m1 = getObject("TermMon").value;
	var d1 = getObject("TermDay").value;
	var y2 = getObject("StopYear").value;
	var m2 = getObject("StopMon").value;
	var d2 = getObject("StopDay").value;
	if(!y1) return true;
	if(!m1) return true;
	if(!d1) return true;
	//if(!y2) return true;
	//if(!m2) return true;
	//if(!d2) return true;

	if( isNaN(dOCStartD.getDate()) || isNaN(dOCEndD.getDate()) )	{
		//var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
		alert("Vendor Billing Start Date / Stop Date cannot be empty or NULL !") ;
		getObject("TermDay").value = "";
		return false;
	}
	
	
	var vActualTermdate = new Date(y1, m1-1, d1);	
	var diff = 0;
//	if (vActualTermdate <  dOCStartD || vActualTermdate > dOCEndD) { diff = 1;}
	if (vActualTermdate > dOCEndD) { diff = 1;}
	//alert(vActualTermdate);
	//alert(dOCStartD);
	//alert(dOCEndD);
	
	//var date1 = new Date(y1, m1-1, d1);	
	//var date2 = new Date(y2, m2-1, d2);
	//var milli_d1 = date1.getTime();
	//var milli_d2 = date2.getTime();
	//var diff = milli_d2 - milli_d1;
	if(diff > 0)	{
		var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
//		var message = "Actual termination date must >= StartDate and <= EndDate.\n" + 
		var message = "Actual termination date must <= EndDate.\n" + 
		"Actual Date \t: \t" + vActualTermdate.getDate() + "-" + monthNames[vActualTermdate.getMonth()] + "-" + vActualTermdate.getFullYear() + "\n" + 
		"Start Date \t: \t" + dOCStartD.getDate() + "-" + monthNames[dOCStartD.getMonth()] + "-" + dOCStartD.getFullYear() + "\n" + 
		"End Date \t: \t" + dOCEndD.getDate() + "-" + monthNames[dOCEndD.getMonth()] + "-" + dOCEndD.getFullYear(); 

		alert(message);
		getObject("TermDay").value = "";
		return false;
	} else return true;
}

function ocheckDate() {
	var y1 = getObject("TermYear").value;
	var m1 = getObject("TermMon").value;
	var d1 = getObject("TermDay").value;
	var y2 = getObject("StopYear").value;
	var m2 = getObject("StopMon").value;
	var d2 = getObject("StopDay").value;
	if(!y1) return true;
	if(!m1) return true;
	if(!d1) return true;
	if(!y2) return true;
	if(!m2) return true;
	if(!d2) return true;
	var date1 = new Date(y1, m1-1, d1);
	var date2 = new Date(y2, m2-1, d2);
	var milli_d1 = date1.getTime();
	var milli_d2 = date2.getTime();
	var diff = milli_d2 - milli_d1;
	if(diff > 0)	{
		alert("The Vendor Billing Stop Date should be before the Acutal Termination Date");
		getObject("StopDay").value = "";
		return false;
	} else return true;
}

var last_oc_item = '';
function showResetAlert(val) {
	exist = document.Input.Ccy.value || document.Input.Approver.value;
	
	if (last_oc_item == '' || !exist) {
		ocnumformat();
		if (val) checkoldcost(val, false, true);
		last_oc_item = document.Input.CostItem.value;
		
	} else {	
		if (confirm('Changing the Old Cost Item will reset Approver and Currency.  Are you sure you want to change?')) { 
			ocnumformat();
			if (val) checkoldcost(val, false, true);
			last_oc_item = document.Input.CostItem.value;
			
		} else document.Input.CostItem.value = last_oc_item;
	}
}

function rawurldecode(str) {
    var hash_map = {}, ret = str.toString(), unicodeStr='', hexEscStr='';

    var replacer = function (search, replace, str) {
        var tmp_arr = [];
        tmp_arr = str.split(search);
        return tmp_arr.join(replace);
    };

    // The hash_map is identical to the one in urlencode.
    hash_map["'"]   = '%27';
    hash_map['(']   = '%28';
    hash_map[')']   = '%29';
    hash_map['*']   = '%2A';
    hash_map['~']   = '%7E';
    hash_map['!']   = '%21';


    for (unicodeStr in hash_map) {
        hexEscStr = hash_map[unicodeStr]; // Switch order when decoding
        ret = replacer(hexEscStr, unicodeStr, ret); // Custom replace. No regexing
    }

    // End with decodeURIComponent, which most resembles PHP's encoding functions
    ret = ret.replace(/%([a-fA-F][0-9a-fA-F])/g, function (all, hex) {return String.fromCharCode('0x'+hex);}); // These Latin-B have the same values in Unicode, so we can convert them like this
	try {
		ret = decodeURIComponent(ret);
	} catch (e) {
		console.warn("Decoding failed, falling back to unescape:", e);
		ret = unescape(ret); // Fallback so your app keeps running
	}

    return ret;
}

function showBillToAddr(signedco) { 
	if (!signedco) {
		document.getElementById('OCBillToAddr').innerHTML = '';
		return false;
	}
	
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	// xmlhttp.async = false;
	
	var url = 'responsexml.php?type=billto&signedco='+signedco; 
	xmlhttp.open('GET', url, false);
	// xmlhttp.onreadystatechange = changeBillToAddr;
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		document.getElementById('OCBillToAddr').innerHTML = xmlhttp.responseText; 
	}
}

function GetXmlHttpObject() { 
	if (window.XMLHttpRequest)
		return new XMLHttpRequest();
	if (window.ActiveXObject)
		return new ActiveXObject('Microsoft.XMLHTTP');
	return null;
}

function openWindow(file, width, height, scroll) {
	temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
	window.open(file,'',temp);
}

function countStrByte(textObject, maxLength, message) {
	var lastCount = 0;
	var byteCount = 0;
	var strValue = textObject.value;
	var strLength = textObject.value.length;
	if (lastCount != strLength) {
		for (var i=0; i < strLength; i++) {
			byteCount = (strValue.charCodeAt(i)<=256)?byteCount+1:byteCount+2;
			if (byteCount>maxLength) {
				textObject.value = strValue.substring(0,i);
				alert('Max length is '+maxLength);
				byteCount = maxLength;
				break;
			}
		}
		lastCount=strLength;
	}
	document.getElementById(message).innerHTML =byteCount+" / "+maxLength;
}

function renewLocation(signedco) {
	var objPOLoc = document.Input.optPOLoc; 
	var objShipToLoc = document.Input.optShipToLoc;
	clearOptions(objPOLoc);
	clearOptions(objShipToLoc);
	objPOLoc.options[0] = new Option(' - Please Select - ','');
	objShipToLoc.options[0] = new Option(' - Please Select - ',''); 
	changeShipToLoc(); 
	if (!signedco) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	var url = 'responsexml.php?SignedCo='+signedco+'&type=loc'; 
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		var xmlDoc = xmlhttp.responseXML;
		var x = xmlDoc.getElementsByTagName('option');
		for (i = 0; i < x.length; i++) {
			objPOLoc.options[i+1] = new Option(x[i].childNodes[0].childNodes[0].nodeValue+' - '+x[i].childNodes[1].childNodes[0].nodeValue, x[i].childNodes[0].childNodes[0].nodeValue);
			objShipToLoc.options[i+1] = new Option(x[i].childNodes[0].childNodes[0].nodeValue+' - '+x[i].childNodes[1].childNodes[0].nodeValue, x[i].childNodes[0].childNodes[0].nodeValue);
		}
		return true;
	}	
}

function changeShipToLoc(loc) {
	var signedco = document.Input.SignedCo.value;
	if (!signedco || !loc) {
		document.Input.shipto_name.value = '';
		document.Input.shipto_addr1.value = '';
		document.Input.shipto_addr2.value = '';
		document.Input.shipto_addr3.value = '';
		document.Input.shipto_addr4.value = '';
		document.Input.shipto_addr5.value = '';
		toggleShipToAddr(false);
		return false;
	}
	
	var shipto_addr = getShipToAddr(signedco, loc); 
	if (shipto_addr.length > 0) { 
		document.Input.shipto_name.value = rawurldecode(shipto_addr[0]);
		document.Input.shipto_addr1.value = rawurldecode(shipto_addr[1]);
		document.Input.shipto_addr2.value = rawurldecode(shipto_addr[2]);
		document.Input.shipto_addr3.value = rawurldecode(shipto_addr[3]);
		document.Input.shipto_addr4.value = rawurldecode(shipto_addr[4]);
		document.Input.shipto_addr5.value = rawurldecode(shipto_addr[5]);
		toggleShipToAddr(true);
	}
	
	return true;
}

function toggleShipToAddr(bln) {
	var is_none = bln?'':'none';
	var shipto_addr_name = new Array('row_shipto_name', 'row_shipto_addr1', 'row_shipto_addr2', 'row_shipto_addr3', 'row_shipto_addr4', 'row_shipto_addr5');
	
	for (var i=0; i<shipto_addr_name.length; i++) {
		document.getElementById(shipto_addr_name[i]).style.display = is_none;	
	}
}

function getShipToAddr(signedco, loc) {
	if (!signedco || !loc) return false;
	
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=addr&signedco='+signedco+'&loc='+loc; 
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);	
	
	var addr = new Array;
	if (xmlhttp.readyState == 4) { 
		var xmlDoc = xmlhttp.responseXML;
		var x = xmlDoc.getElementsByTagName('option')[0].childNodes;
		for (i = 0; i < x.length; i++) { 
			// alert(x[i].childNodes[0].nodeValue);
			addr[i] = (x[i].childNodes[0]) ? x[i].childNodes[0].nodeValue : ''; 
		} 
		return addr;		
	}	
}

function disable_glac(signed_co) {
	$('gl').disabled = signed_co ? '' : 'disabled';
}

function formatAccCode(code) {
	if (code) {
		code = code.replace(/-/g, '');
		
		var seg1, seg2, seg3, seg4;
		seg1 = code.substr(0, 5);
		seg2 = code.substr(5, 4);
		seg3 = code.substr(9, 4);
		seg4 = code.substr(13);
		
		code = seg1+'-'+seg2+'-'+seg3+'-'+seg4;
	}
	return code;
}

function checkPOHeader(signed_co, po_num, vendor_no, curr_key) {
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=pohead&signed_co='+signed_co+'&po_num='+po_num; 
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		xmlDoc=xmlhttp.responseXML;
		var x = xmlDoc.getElementsByTagName('option'); 
		
		if (!xmlDoc.getElementsByTagName('item')[0].childNodes[0]) { // no record return
			return false;
		} else if (x[0].childNodes[0].childNodes[0].nodeValue != vendor_no) { 
			//alert(x[0].childNodes[0].childNodes[0].nodeValue);
			//alert(vendor_no);
			return -1;
		} else if (x[0].childNodes[1].childNodes[0].nodeValue != curr_key) {
			//alert(x[0].childNodes[1].childNodes[0].nodeValue);
			//alert(curr_key);
			return -2;
		}
		return true;
	}
}

function checkPOLineNum(signed_co, po_num, line_num) {
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=poline&signed_co='+signed_co+'&po_num='+po_num;
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		//alert(line_num);
		//alert(xmlhttp.responseText);
		if (line_num == xmlhttp.responseText) {
			return true;
		} else {
			return false;
		}
	}
}

function checkPODetail(signed_co, po_num, line, unit_price, quantity) {
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=podtl&signed_co='+signed_co+'&po_num='+po_num+'&line='+line;
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		xmlDoc=xmlhttp.responseXML;
		var x = xmlDoc.getElementsByTagName('option'); 
		
		if (!xmlDoc.getElementsByTagName('item')[0].childNodes[0]) { // no record return
			return false;
		} else if (x[0].childNodes[0].childNodes[0].nodeValue != unit_price) { 
			//alert(x[0].childNodes[0].childNodes[0].nodeValue);
			//alert(unit_price);
			return -1;
		} else if (x[0].childNodes[1].childNodes[0].nodeValue != quantity) {
			return -2;
		}
		return true;
	}
}

function checkPCCostItem(po_num, line) {
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=pooci&po_num='+po_num+'&line='+line;
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) { 
		if (xmlhttp.responseText > 0) {
			return false;
		} else {
			return true;
		}
	}
}

function set_wo_name(i, b) {}

<?php if($showalert) {?>
alert('<?php echo $showalert ?>');
<?php } ?>
</script>
<script type="text/javascript" src="../../../MochiKit.js"></script>
<script type="text/javascript" src="../../../common.js"></script>
<style>
td {
	vertical-align: top
}
</style>


<body bgcolor="#FFFFFF" onLoad="<?php echo ($mode != 'new'?'loadData();':'')?>" id="bodytag">
	<div id="wrap">
		<form id='Input' name='Input' action='CostRequest.php' method='post' enctype="multipart/form-data">
			<input type="hidden" name="valid_8045" value="<?php echo $valid_8045 ?>"/> 
			<input type='hidden' name='mode' value='<?php echo $mode ?>'/> 
			<input type='hidden' name='action' value=''/>
			<input type='hidden' name='handshake' value='1'/> 
			<input type='hidden' name='rows' value='0'/> 
			<input type='hidden' name='rows_1' value='0'/> 
			<input type='hidden' name='ExRate_USD' value='0'/> 
			<input type='hidden' name='ID' value='<?php echo $ID ?>'/> 
			<input type='hidden' name='hidtotal' value='<?php echo $ReqInfo['TotalAmt'] ?? "" ?>'/> 
			<input type='hidden' name='hidtotal_usd' value='<?php echo $ReqInfo['TotalAmt_USD'] ?? "" ?>'/>
			<input type='hidden' id='EarlyTermFlag' name='EarlyTermFlag' value='0'/> 
			<input type="hidden" id='SignedCo' name="SignedCo" /> 
			<input type="hidden" id='Capex' name="Capex" /> 
			<input type="hidden" id='Opex' name="Opex" />
			<table id="wrap-table">
				<tr>
					<td height="25" class="THeader">Cost Termination
						Request</td>
				</tr>
				<tr>
					<td class="TContent">
						<table width="980" border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td width="150" height="40">Cost Term Request ID :</td>
								<td width="350" height="40"><span class="red bold"> <?php echo ($mode != "new" ? $trid : "New Request") ?> </span></td>
								<td width="150" height="40">Create User :</td>
								<td width="350" height="40"><?php echo is_array($ReqInfo['CreateName'])? implode(" ", $ReqInfo['CreateName']) : $ReqInfo['CreateName'];?></td>
							</tr>
							<tr>
								<td width="150" height="40">Requester <span class="red">*</span> :
								</td>
								<td width="350" height="40">
								<?php if ($mode =='new' || $mode =='edit'): { ?>
								<select name="Requester"	onchange="checkPeople(this.value, this);checkRegion(this.value);">
									<option value="">- Please Select -</option>
								<?php
									// kriz 22315: merge group ID to PCA, PCB, PCC respectively
									// foreach($name_list['TMC'] as $value) {
									foreach ( $name_list ['PCC'] as $value ): {
										echo "<option value='" . $value ['LoginName'] . "'>" . $value ['FullStaffName'] . "</option>";
									} endforeach;
								?>
								</select>
								<?php
								} else: {
									echo $BDM_FullName [$ReqInfo ['Role'] ['1']];
								} endif;
								?>
								</td>
								<td width="150" height="40">Create Date :</td>
								<td width="350" height="40">
									<?php if ($ReqInfo['CreateDate'] == "N/A" || $ReqInfo['CreateDate'] == "") echo "N/A"; else echo date("d-M-Y H:i:s",strtotime($ReqInfo['CreateDate']));?>
								</td>
							</tr>
							<tr>
								<td width="150" height="40">Request Date :</td>
								<td width="350" height="40">
									<?php if ($ReqInfo['RequestDate'] == "N/A" || $ReqInfo['RequestDate'] == "") echo "N/A"; else echo date("d-M-Y H:i:s",strtotime($ReqInfo['RequestDate']));?>
								</td>
								<td width="150" height="40">Last Update User :</td>
								<td width="350" height="40"><?php echo is_array($ReqInfo['LastUser']) ? implode($ReqInfo['LastUser']) : $ReqInfo['LastUser']?></td>
							</tr>
							<tr>
								<td width="150" height="40">Status :</td>
								<td width="350" height="40"><?php echo $ReqInfo['CurrentStep_FullName'] ?? "" ?></td>
								<td width="150" height="40">Last Update Date :</td>
								<td width="350" height="40">
									<?php 
										if ( array_key_exists('LastUpdDate' , $ReqInfo) && ($ReqInfo['LastUpdDate'] ?? "") == "N/A" || ($ReqInfo['LastUpdDate'] ?? "") == "") 
											echo "N/A"; 
										else 
											echo date("d-M-Y H:i:s",strtotime($ReqInfo['LastUpdDate'] ?? ""));?>
								</td>
							</tr>
							<tr>
								<td height="25" colspan="4"><hr noshade size="1"></td>
							</tr>
							<tr>
								<td width="150" height="42">Old Cost Item <span
									class="red">*</span> :
								</td>
								<td width="350" height="42">
									<div id="divOldCostItem">
										<input type="text" id="CostItem" maxlength="10" name="CostItem" onchange="showResetAlert(this.value)"/> 
										<a href="javascript:ShowSel('<?php echo $insight_root."/pctCommon/".$pge_popselect?>?p=tm&i=0&f=CostItem', 1000)">
											<img src="<?=$insight_lib_url?>/search.gif" border=0 align="absmiddle">
										</a>
									</div>
								</td>
								<td width="150" height="32">Issue PO :</td>
								<td width="350" height="32"><div id="OCIssuePO"></div></td>
							</tr>
							<tr>
								<td width="150" height="42">Signed Company :</td>
								<td width="350" height="42"><div id="OCSignedCo"></div></td>
								<td width="150" height="32">Issue PO Date :</td>
								<td width="350" height="32"><div
										id="OCIssuePODate"></div></td>
							</tr>
							<tr>
								<td width="150" height="42">Bill-to Address :</td>
								<td width="350" height="42"><div id="OCBillToAddr"></div></td>
								<td width="150" height="33">PO Number :</td>
								<td width="350" height="33"><div id="OCPONum"></div></td>
							</tr>
							<tr>
								<td width="150" height="42">Vendor Type :</td>
								<td width="350" height="42"><div id="OCVendorType"></div></td>
								<td width="150" height="41">PO Item Number :</td>
								<td width="350" height="41"><div id="OCPOItemNum"></div></td>
							</tr>
							<tr>
								<td width="150" height="42">Vendor :</td>
								<td width="350" height="42"><div id="OCVendor"></div></td>
								<td width="150" height="31">LIS PO Number :</td>
								<td width="350" height="31"><div id="OCLISPONum"></div></td>
							</tr>
							<tr>
								<td width="150" height="42">Vendor Contact :</td>
								<td width="350" height="42"><div
										id="OCVendorContact"></div></td>
								<td width="150" height="37">Billing Period :</td>
								<td width="350" height="37"><div id="OCBillPeriod"></div></td>
							</tr>
							<tr>
								<td width="150">Vendor Order No :</td>
								<td width="350" height="42"><div id="OCVendorOrderNum"></div></td>
								<td width="150" height="40" valign="middle">Termination Notice :</td>
								<td width="350" height="40" valign="middle"><div
										id="OCTermNoticePeriod"></div></td>
							</tr>
							<tr>
								<td width="150">Vendor Circuit ID :</td>
								<td width="350" height="42"><div
										id="OCVendorCircuitID"></div></td>
								<td width="150" height="37">Currency :</td>
								<td width="350" height="37"><div id="OCCurrency"></div></td>
							</tr>
							<tr>
								<td width="150">Cost Type :</tD>
								<td width="350"><div id="OCCostType"></div></td>
								<td width="150" height="42" valign="middle">Unit Price :</td>
								<td width="350" height="42" valign="middle"><div
										id="OCUnitPrice"></div></td>
							</tr>
							<tr>
								<td width="150">Cost Category :</td>
								<td width="350"><div id="OCCostCat"></div></td>
								<td width="150" height="42" valign="middle">Qty/Contract Period :</td>
								<td width="350" height="42" valign="middle"><div id="OCQty"></div></td>
							</tr>
							<tr>
								<td width="150">Cost Sub Category :</td>
								<td width="350"><div id="OCCostSubcat"></div></td>
								<td width="150" height="41" valign="middle">Total Amount :</td>
								<td width="350" height="41" valign="middle"><div id="OCTotalAmt"></div></td>
							</tr>
							<tr>
								<td width="150" height="41">Reach Cost Type :</td>
								<td width="350" height="41"><div id="OCReachCostType"></div></td>
								<td width="150" height="41">Total Amount (USD) :</td>
								<td width="350" height="41"><div id="OCTotalAmtUSD"></div></td>
							</tr>
							<tr>
								<td width="150" height="31">SR Number :</td>
								<td width="350" height="31"><div id="OCSRNum"></div></td>
								<td width="150" height="42">Vendor Billing Start Date :</td>
								<td width="350" height="42"><div id="OCStartDate"></div></td>
							</tr>
							<tr>
								<td width="150" height="31">Service ID :</td>
								<td width="350" height="31"><div id="OCUSN"></div></td>
							</tr>
							<tr>
								<td width="150" height="37">Project Number :</td>
								<td width="350" height="37"><div id="OCPrjNum"></div></td>
								<td width="150" height="42" valign="middle">Vendor Billing Stop Date :</td>
								<td width="350" height="42" valign="middle"><div id="OCEndDate"></div></td>
							</tr>
							<tr>
								<td width="150" height="40">GL Account Code :</td>
								<td width="350" height="40"><div id="OCGLCode"></div></td>
								<td width="150" height="40">Target Term Date <span class="red">*</span> : </td>
								<td width="350" height="40"> <div id="TarTermDate">&nbsp;</div></td>
							</tr>
							<tr>
								<td width="150" height="37">CCC :</td>
								<td width="350" height="37"><div id="OCCCC"></div></td>
								<td width="150" height="40">
									<div id="lblConfirmed">Confirmed :</div>
								</td>
								<td width="350" height="40">
									<div id="divConfirmed">
										<input id="Confirmed" name="Confirmed" type="radio" value="1"/>Yes 
										<input id="Confirmed" name="Confirmed" type="radio" value="0" checked="checked"/>No
									</div>
								</td>
							</tr>
							<tr>
								<td width="150" height="42">WO# :</td>
								<td width="350" height="42"><div id="OCWONum"></div></td>
								<td width="150" height="40">
									<div id="lblEarlyTerm">Early Termination :</div>
								</td>
								<td width="350" height="40">
									<div id="EarlyTerm">No</div>
								</td>
							</tr>
							<tr>
								<td width="150" height="42">Description :</td>
								<td width="350" height="42"><div id="OCDesc"></div></td>
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
								<td width="150" height="40">New PR <span
									class="red">*</span> :
								</td>
								<td width="350" height="40">
									<div id="divNewPO">
										<input id="NewPO" name="NewPO" type="radio" value="1" checked="checked" onclick="showPOInfo()"/>Yes 
										<input id="NewPO" name="NewPO" type="radio" value="0"onclick="hidePOInfo();resetPO();"/>No 
									</div>
								</td>
<?php } else { ?>
								<td width="150" height="40">Require Signed Disconnect Form <span
									class="red">*</span> :
								</td>
								<td width="350" height="40">
									<div id="divRequireForm">
										<input id="RequireForm" name="RequireForm" type="radio" value="1" onclick="showProcessor()"/>Yes 
										<input id="RequireForm" name="RequireForm" type="radio" value="0" onclick="hideProcessor()"/>No 
										<input id="NewPO" name="NewPO" type="hidden" value="<?php echo $ReqInfo["POFlag"] ?? 0?>"/>
										<br><br><span class="red">Note: If you already got the Signed Disconnect Form from Verification team, please select "No" in the checkbox.</span>
									</div>
								</td>
<?php } ?>
							</tr>
					<tr>
						<td width="150" height="41">A end Address :</td>
						<td width="350" height="41"><div id="OCAEndAddr"></div></td>
						<td height="32"
									valign="middle"><div id="lbl_budgetid">Budget ID</div></td>
								<td height="32" valign="middle">
									<div id="input_budgetid" style="display: true">
						 <?php if ($mode == 'new' || $mode == 'edit'): {
								if ($ReqInfo ['BudgetID'] ?? "" != '' && $ReqInfo ['BudgetID'] ?? "" != '0'): {
									$ID_budget = "BR".sprintf('%08s', $ReqInfo ['BudgetID'] ?? "" );
								} endif;
								
							if ($trid != ''): {
								if ($ID): {
						?>
<input type="text" style="width: 55%" name="BRBudget_ID" id="BRBudget_ID" maxlength="10" onchange="brnumformat(); checkBRNum(this.value, '<?php echo $ID; ?>', document.Input.Requester.value);showBudgetDetail(this.value, '', document.Input.Requester.value); checkNum(true);" value="<?php echo $ID_budget ?>"/>
						<?php
								} else: {
						?>
<input type="text" style="width: 55%" name="BRBudget_ID" id="BRBudget_ID" maxlength="10" onchange="brnumformat(); alert('Invalid Budget ID!'); this.value = ''; checkNum(true);" value="<?php echo $ID_budget ?>"/>
						<?php
								} endif;
							} else: {
						?>
<input type="text" style="width: 55%" name="BRBudget_ID" id ="BRBudget_ID" maxlength="10"
							onchange="showBudgetDetail(this.value, '', document.Input.Requester.value);checkNum(true);"
							value="" disabled="disabled"/> 
						<?php
							} endif;
						?>
							
		 <a
							href="javascript:ShowSel('<?php echo $insight_lib_url ?>/PopSelect_budget_ct.php?p=oc&f=BRBudget_ID&prid_index=&PR_Requester='+document.Input.Requester.value)"
							style="display: yes;" name="BudgetSearch"
							id="BudgetSearch"><img src='<?=$insight_lib_url?>/search.gif'
								border=0 align='absmiddle' alt=\'Search\' ></a>
							<a style="cursor: pointer"
							onclick="getObject('BRBudget_ID').value='';"/>
						</div>
						<?php
							} else: {
								
								$show_budget_id = (!empty($ReqInfo['BudgetID']))? "BR".sprintf('%08s', $ReqInfo ['BudgetID']):'' ;
								// echo $ReqInfo['BudgetID'];
								
								// echo "<a href='/Fin/Budget/approval.php?id=" . $ReqInfo ['BudgetID'] . "&ViewOnly=1' target='_blank'>" . $show_budget_id . "</a>";
								echo "<a href='/pctCommon/Budget/approval.php?id=" . $ReqInfo ['BudgetID'] . "&ViewOnly=1' target='_blank'>" . $show_budget_id . "</a>";
							} endif;
						?>      
						</td>		
					</tr>
					<tr>
						<td width="150" height="41">B end Address :</td>
						<td width="350" height="41"><div id="OCBEndAddr"></div></td>
						<td width="150" height="42"><div id="lbl_budgetsummary">Budget Summary : </div></td>
						<td width="350" height="42"><div id="div_budgetto_addr" name="div_budgetto_addr">
						<?php
                        if ($ReqInfo && ($ReqInfo['BudgetID'] ?? false)) {
                            $resultArr = calculateBudgetSummary($ReqInfo ['BudgetID'] ?? "");

                            if($resultArr!=null): {
                                $ApprovedCapEx 		= $resultArr[0][0];
                                $ApprovedOpEx		= $resultArr[0][1];
                                $CurrentCapexBal		= $resultArr[1][0];
                                $CurrentOpexBal		= $resultArr[1][1];
                                $RemainingCapEx		= $resultArr[2][0];
                                $RemainingOpEx		= $resultArr[2][1];
                                // end added by alvin, 20140826

                                echo "<br><table width='350' border='2'><tr><td width='120'>&nbsp;</td>";
                                echo "<td><div align='center'>Capex (USD)</div></td>";
                                echo"<td><div align='center'>Opex (USD)</div></td></tr>";
                                echo"<tr><td>Approved </td>";
                                echo"<td><div align='center'>".number_format($ApprovedCapEx, 2)."</td>";
                                echo"<td><div align='center'>".number_format($ApprovedOpEx,2)."</td></tr>";
                                echo"<tr><td>Current Balance</td>";
                                echo"<td><div align='center'>".number_format($RemainingCapEx, 2)."</td><td><div align='center'>".number_format($RemainingOpEx, 2)."</td></tr>";
                                echo"<tr><td>New Balance</td>";

                                echo"<td><div align='center'>".number_format($CurrentCapexBal, 2)."</td>";
                                echo"<td><div align='center'>".number_format($CurrentOpexBal, 2)."</td></tr></table>";
                                // end task 15590
                            } endif;
                        }

						?></div>
                            <?php if ($ReqInfo ['BudgetID'] ?? false) { ?>
						        <br><a id="a_budget_usage" name="a_budget_usage" href='budget_detail_usage.php?ID=<?php echo $ReqInfo ['BudgetID']; ?>' target='_blank'>Detail Budget Usage</a>
							<?php } ?>
							</td>
					</tr>
					<tr>
						<td width="150" height="42"></td>
						<td width="350" height="42"><div ></div></td>
						<td width="150" height="32"><div id="lblProcessor">Processor <span
							class="red">*</span> :
						</div></td>
						<td width="350" height="32">
							<div id="selProcessor">
						<?php
						
						$reassignbuyer = ((($ReqInfo ['CurrentStep'] ?? "") == 2 || ($ReqInfo ['CurrentStep'] ?? "") == 4) && ! $viewmode && ($requester_same_region || $PHP_AUTH_USER == $ReqInfo ['Role'] ['2'] || $processor_same_region));
						if ($mode == 'new' || $mode == 'edit' || $reassignbuyer): {
						?>
						<select name="Buyer"
																						onchange="<?php if (!$reassignbuyer) { ?>checkPeople(this.value, this);<?php } else { ?>checkDisabled(this);<?php } ?>">
																							<option value="">- Please Select -</option>
						<?php
							// kriz 22315: merge group ID to PCA, PCB, PCC respectively
							// foreach($name_list['TMB'] as $value)
							foreach ( $name_list ['PCB'] as $value )
								echo "<option value='" . $value ['LoginName'] . "'>" . $value ['FullStaffName'] . "</option>";
						?>
						</select><br><font size=1><br>Note: In the Processor list, names
																									that belong to the Requester's region are
																									shown in black. All other names are in red.
																									Requesters may choose a Processor from the
																									same region or other regions.<br></font><br>
						<?php if($reassignbuyer):{ ?>
						<script>
						disrole1 = '<?php echo $ReqInfo['Role']['1']?>';
						disrole2 = '<?php echo $ReqInfo['Role']['3']?>';
						for (i = 0; i < document.Input.Buyer.length; i++)
							if (document.Input.Buyer.options[i].value == disrole1 || document.Input.Buyer.options[i].value == disrole2){
								document.Input.Buyer.options[i].disabled = "disabled";
								document.Input.Buyer.options[i].style.color = "graytext";
							}
						OptionSelector(document.Input.Buyer,'<?php echo $ReqInfo['Buyer'] ?? "" ?>');
						</script>
						<?php } endif;
							} else: {	echo $BDM_FullName[$ReqInfo['Role']['2'] ?? ""] ?? ""; } endif; ?>
							</div>														
						</td>
				</tr>
				<tr>
					<td width="150" height="42"></td>
					<td width="150" height="42"></td>
					
					<td width="150" height="32">
							<div id="lblApprover">
								Approver <span class="red">*</span> :
							</div>
						</td>
						<td width="350" height="32">
							<div id="selApprover">
									<?php
									$reassignapprover = ($ReqInfo ['CurrentStep'] ?? "") == 3 && ! $viewmode && ($requester_same_region || $PHP_AUTH_USER == $ReqInfo ['Role'] ['3']);
									if ($mode == 'new' || $mode == 'edit' || $reassignapprover): { 
										?>
									<select name="Approver"
									onchange="<?php if (!$reassignapprover): { ?>checkPeople(this.value, this);<?php } else: { ?>checkDisabled(this);<?php } endif; ?>">
									<option value="">- Please Select -</option>
									<?php
										if ($ID): {
											// foreach($name_list['TMA'] as $value) {
											// kriz 22315: merge group ID to PCA, PCB, PCC respectively
											if (is_array($name_list ['PCA']) || is_object($name_list ['PCA'])){
												foreach ( $name_list ['PCA'] as $value ): {
													if (($value ['SignedCo'] ?? "") == ($ReqOCItem ['SignedCo'] ?? "")): {
														echo "<option value='" . $value ['LoginName'] . "'>" . $value ['FullStaffName'] . "</option>";
													} endif;
												} endforeach;
											}
										} endif;
										?>
									</select>
									<?php if($reassignapprover): { ?>
									<script>
									disrole1 = '<?php echo $ReqInfo['Role']['1']?>';
									disrole2 = '<?php echo $ReqInfo['Role']['2']?>';
									for (i = 0; i < document.Input.Approver.length; i++)
										if (document.Input.Approver.options[i].value == disrole1 || document.Input.Approver.options[i].value == disrole2){
											document.Input.Approver.options[i].disabled = "disabled";
											document.Input.Approver.options[i].style.color = "graytext";
										}
									OptionSelector(document.Input.Approver,'<?php echo $ReqInfo['Approver']?>');
									</script>
									<?php } endif;
								} else: {	echo ($BDM_FullName[$ReqInfo['Role']['3'] ?? ""] ?? ""); } endif; ?>
								</div>
					</td>
				</tr>

					<tr>
						<td colspan="4">
							<div id="POInfo">
								<table width="100%" border="0">
									<tr class="THeader">
										<td height="33" colspan="4">PO Information</td>
									</tr>
									<tr>
										<td width="150" height="40">PO Location <span
											class="red">*</span> :
										</td>
										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<select name="optPOLoc" onchange="">
								<option value="">- Please Select -</option>
						</select>
				<?php } else: { echo ($ReqInfo["POLoc"]) ? $ReqInfo["POLoc"]." - ".$loc_list[$ReqInfo["POLoc"]] : ""; } endif; ?>
			</td>
						<td width="150" height="40">GL Account Code <span
							class="red">*</span> :
						</td>
						<td>
							<div id="divGLAccCode">
								<input type="text" id="gl" maxlength="32"
									name="gl" readOnly="true" />
							</div>
						</td>
					</tr>
					<tr>
						<td width="150" height="40">Ship-to Location <span
							class="red">*</span> :
						</td>
						<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<select name="optShipToLoc" onchange="changeShipToLoc(this.value)">
																												<option value="">- Please Select -</option>
																										</select>
				<?php } else: { echo ($ReqInfo["ShipToLoc"]) ? $ReqInfo["ShipToLoc"]." - ".$loc_list[$ReqInfo["ShipToLoc"]] : ""; } endif; ?>			
			</td>
																										<td width="150" height="40">Vendor Contact
																											Name <span class="red">*</span> :
																										</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="VenderContact" value="" maxlength="30" />
				<?php } else: { echo $ReqInfo["VendorName"]; } endif; ?>			
			</td>
																									</tr>
																									<tr id="row_shipto_name" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">Ship-to Name :</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_name" id="shipto_name"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Name"]; } endif; ?>			
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr id="row_shipto_addr1" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">Address 1 :</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_addr1" id="shipto_addr1"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Add1"]; } endif; ?>
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr id="row_shipto_addr2" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">Address 2 :</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_addr2" id="shipto_addr2"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Add2"]; } endif; ?>
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr id="row_shipto_addr3" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">Address 3 :</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_addr3" id="shipto_addr3"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Add3"]; } endif; ?>			
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr id="row_shipto_addr4" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">Address 4 :</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_addr4" id="shipto_addr4"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Add4"]; } endif; ?>
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr id="row_shipto_addr5" style="<?php echo $mode=="view"?"":"display:none"?>">
																										<td width="150" height="40">PCCWG Contact Name
																											:</td>
																										<td>
				<?php if ($mode == "new" || $mode == "edit"): { ?>
					<input type="text" name="shipto_addr5" id="shipto_addr5"
																											style="width: 90%" maxlength="40" />
				<?php } else: { echo $ReqInfo["ShipToLoc_Add5"]; } endif; ?>
			</td>
																										<td width="150" height="40">&nbsp;</td>
																										<td>&nbsp;</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">Budget Approved <span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
																											<div id="divBudgetAppvFlag">
																												<input name="BudgetAppvFlag" type="radio"
																													value="1" checked="checked">Yes <input
																													name="BudgetAppvFlag" type="radio"
																													value="0">No 
																											
																											</div>
																										</td>
																										<td width="150" height="40">Currency <span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
				<?php if ($mode =='new' || $mode =='edit'): { ?>
					<select id='Ccy' name='Ccy' onchange='checkNum(true, true);'
																											class='W200B'>
																												<option value="">- Please Select -</option>
																										</select>
				<?php } else: { echo $ReqInfo['Currency']." - ".($GenericCode['CurrCode'][$ReqInfo['Currency']] ?? ''); } endif; ?>
			</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">Issue PO<span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
																											<div id="divInternalPOFlag">
																												<input name="InternalPOFlag" type="radio"
																													value="1" checked="checked">Issue to Vendor
																													<input name="InternalPOFlag" type="radio"
																													value="0">Not Issue to Vendor 
																											
																											</div>
																										</td>
																										<td width="150" height="40">Unit Price <span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
																											<div id="divUnitPrice">
																												<input type='text' class='w50'
																													name='UnitPrice' maxlength="18" value=''
																													onblur="checkNum(true)"> / <select
																													class='w50' name='UnitOfMeasure'>
																														<option value="">- - -</option>
						<?php
						foreach ( (array) $uom_list as $value ): {
							echo "<option value=\"" . $value ['CodeValue'] . "\">" . $value ['Description'] . "</option>";
						} endforeach;
						?>					
					</select>
																											
																											</div>
																										</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">Bill Type<span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
																											<div id="divBillingPeriod">
																												<select style="width: 165px"
																													name="BillingPeriod">
																													<option value="99">- Please Select -</option>
						<?php
						foreach ( (array) $billing_list as $value ): {
							echo "<option value=\"" . $value ['CodeValue'] . "\">" . $value ['Description'] . "</option>";
						} endforeach;
						?>
					</select>
																											</div>
																										</td>
																										<td width="150" height="40">Qty <span
																											class="red">*</span> :
																										</td>
																										<td width="350" height="40">
																											<div id="divQty">
																												<input type="text" name="Qty" maxlength="8"
																													onblur="checkNum(true)">
																											
																											</div>
																										</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">Description <span
																											class="red">*</span> :
																										</td>
																										<td width="350" rowspan="2">
																											<div id="divDescription">
																												<textarea name="Description"
																													id="Description" cols="30" rows="5"
																													onkeydown="countStrByte(this, 255, 'div_desc_count')"
																													onkeyup="countStrByte(this, 255, 'div_desc_count')"
																													onchange="countStrByte(this, 255, 'div_desc_count')"></textarea>
																												<br />
																												<div name="div_desc_count"
																													id="div_desc_count">0 / 255</div>
																											</div>
																										</td>
																										<td width="150" height="40">Total Amount :</td>
																										<td width="350" height="40">
																											<div id="divTotal">
																												<input type="text" name="total" disabled>
																											
																											</div>
																										</td>
																									</tr>
																									<tr>
																										<td height="40">&nbsp;</td>
																										<td width="150" height="40">Amount in USD :</td>
																										<td width="350" height="40">
																											<div id="divTotalUSD">
																												<input type="text" name="total_usd" disabled>
																											
																											</div>
																										</td>
																									</tr>
																									</td>
																								</table>
																							</div>
																						</td>
																					</tr>


<?php

// $query = mysqli_query ( $insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'" );
// $NewPO = dbSelectColumnFromQuery ( $query, 0 );
$NewPO = dbSelectColumn($insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'", 0);

$cond1 = ($NewPO && $mode == "view" && in_array ( $ReqInfo ['CurrentStep'], [
    4,
    //Awaiting processing
    10,
]));

//$cond2 = $ReqInfo ['Role'] [4] == $PHP_AUTH_USER || $processor_same_region;

//alert("mode = $mode; currentStep = ".$ReqInfo ['CurrentStep']."; newPo = $NewPO; role4 = ".$ReqInfo ['Role'] [4]." samregion = $processor_same_region ;cond1 = $cond1; cond2 = $cond2");

if ( $cond1 && $processor_same_region): {
		//alert("BO0HOOO");
	?>
<tr>
																						<td colspan="4">
																							<div id="ProcessReq">
																								<table width="100%" border="0">
																									<tr class="THeader">
																										<td height="33" colspan="4">Process Request</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">PO Number <span
																											class="red">*</span></td>
																										<td width="350" height="42"><input type="text"
																											name="PoNum" value="" maxlength="11"
																											onchange="PONum();"></td>
																										<td width="150" height="40">PO Issue Date <span
																											class="red">*</span></td>
																										<td width="350" height="42"><select
																											class="w15" name="POIssueYear"
																											onchange="return renew_day_options_1()"><script>document.write(print_year_options());</script></select>
																											<select class="w15" name="POIssueMon"
																											onchange="return renew_day_options_1()"><script>document.write(print_month_options());</script></select>
																											<select class="w15" name="POIssueDay"><option
																													value="">- - -</option></select></td>
																									</tr>
																									<tr>
																										<td width="150" height="40">LIS PO Number</td>
																										<td><input type="text" name="LisPONum"
																											value=""></td>
																										<td width="150" height="40">Vendor Contact
																											Name <span class="red">*</span>
																										</td>
																										<td><input type="text" name="VenderContact"
																											value=""></td>
																									</tr>
																								</table>
																						
																						</td>
																					</tr>
<?php } endif; ?>
<?php

// $query = mysqli_query ( $insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'" );
// $NewPO = dbSelectColumnFromQuery ( $query, 0 );
$NewPO = dbSelectColumn($insightDBLink, "SELECT POFlag FROM tblPCTermReq WHERE ID = '$ID'", 0);
if ($NewPO && ($ReqInfo ['CurrentStep'] == 5 || $ReqInfo ['CurrentStep'] == 11)): {
	?>
<tr>
																						<td colspan="4">
																							<div id="ProcessReq">
																								<table width="100%" border="0">
																									<tr class="THeader">
																										<td height="33" colspan="4">Process Request</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">PO Number <span
																											class="red">*</span></td>
																										<td width="350" height="42"><?php echo $ReqInfo["PONum"];?></td>
																										<td width="150" height="40">PO Issue Date <span
																											class="red">*</span></td>
																										<td width="350" height="42"><?php echo date("d-M-Y",strtotime($ReqInfo['PODate']));?></td>
																									</tr>
																									<tr>
																										<td width="150" height="40">LIS PO Number</td>
																										<td><?php echo $ReqInfo["LISPONum"];?></td>
																										<td width="150" height="40">Vendor Contact
																											Name <span class="red">*</span>
																										</td>
																										<td><?php echo $ReqInfo["VendorName"];?></td>
																									</tr>
																								</table>
																						
																						</td>
																					</tr>
<?php } endif; ?>

<?php //#REGION task 22315 : Allow processor to amend actual termination date if the CT status is confirmed	
	if(!$viewmode && (($ReqInfo['CurrentStep'] ?? "") == 5) && ($requester_same_region)): { ?>
<tr>
																						<td colspan="4">
																							<div id="ProcessReq">
																								<table width="100%" border="0">
																									<tr class="THeader">
																										<td height="33" colspan="4">Confirm
																											Termination</td>
																									</tr>
																									<tr>
																										<td width="150" height="40">Actual Termination Date <span class="red">*</span>
																										</td>
																										<td width="350" height="42"><select
																											class="w15" name="TermYear"
																											onchange="renew_day_options_1(2);checkDate();"><script>document.write(print_year_options());</script></select>
																											<select class="w15" name="TermMon"
																											onchange="renew_day_options_1(2);checkDate();"><script>document.write(print_month_options());</script></select>
																											<select class="w15" name="TermDay"
																											onchange="checkDate();"><option value="">- -
																													-</option></select></td>
																										<td width="150" height="40">Vendor Billing
																											Stop Date <span class="red">*</span>
																										</td>
																										<td width="350" height="42">
					 <select class="w15" name="StopYear"
																											onchange="renew_day_options_1(3);"><script>document.write(print_year_options());</script></select>
																											<select class="w15" name="StopMon"
																											onchange="renew_day_options_1(3);"><script>document.write(print_month_options());</script></select>
																											<select class="w15" name="StopDay"
																											onchange=""><option value="">- - -</option></select>
																										</td>
																									</tr>
																								</table>
																						
																						</td>
																					</tr>
<?php } elseif(($ReqInfo['CurrentStep'] ?? "") == 11): { ?>
		<tr>
			<td colspan="4">
				<div id="ProcessReq">
				<table width="100%" border="0">
					<tr class="THeader">
						<td height="33" colspan="4">Confirm Termination </td>
					</tr>
					<tr>
						<td width="150" height="40">Actual Termination Date <span class="red">*</span></td>
						<td width="350" height="42"><?php echo date("d-M-Y",strtotime($ReqOCItem["TermDate"]));?></td>
						<td width="150" height="40">Vendor Billing Stop Date <span class="red">*</span></td>
						<td width="350" height="42"><?php echo date("d-M-Y",strtotime($ReqOCItem["TermDate"]));?></td>
					</tr>
				</table>
			</td>
</tr>
<?php } endif; 
 //#ENDREGION task 22315 :?>
<tr><td colspan="4"><div id="loglist" class="FTable"><h3>Cost Termination Event Log</h3>
<table style="table-layout: fixed"><thead><tr>
	<th width="20px">ID</th>
	<th width="200px">Event/Doc Type</th>
	<th width="200px">Event/Doc Details</th>
	<th width="200px">File Attachment</th>
	<th width="162px">Create Date</th>
	<th width="162px">Create User</th>
</tr></thead><tbody>
<?php if($log_list): { ?>
<?php foreach($log_list as $key => $value): { ?>
<tr <?php echo ($key%2?"class='colorTR'":"") ?>>
	<td style="text-align: left;"><?php echo ($key+1)?></td>
	<td style="text-align: left;"><?php echo $value['DocType']?></td>
	<td style="text-align: left;"><?php echo $value['Description']?></td>
	<td style="text-align: left;"><a
		href=javascript:openWindowForAttachment("<?php echo getFileLoc($ID, $value["Attachment"], $value["Original_file"]) ?>")><?php echo $value['Attachment'] ?></a></td>
	<td><?php echo date("d-M-Y H:i:s",strtotime($value['LogDate']));?></td>
	<td><?php echo $value['LogUser']?></td>
</tr>
<?php } endforeach; ?>
<?php } else: { ?>
<tr height="50px"><td colspan="7">No log is avaliable</td></tr>
<?php } endif; ?>
</tbody></table></div>
<?php if (!$viewmode): { ?>
<div id="crlog" class="FTable">
	<h3>Cost Request Log/Supporting</h3>
</div>
<input type="button" class="W100" value="Add More" onClick="addmore2(document.Input.row_number_1.value);"/>
<input type='text' name='row_number_1' class='W50' value="1"/>Items
<?php } endif; ?> 
</td></tr></table>

<?php
if (!$viewmode): {
if ($mode == 'new'): {
	$currentStep = 'new';
} else: {
	$currentStep = $ReqInfo['CurrentStep'];
} endif; ?>
<table width="720"><tr>
<td height="36">&nbsp;</td>
<td align="right"><input type='button' name="submitbtn" value='Save' onclick="submitForm('Save')" onclick="" class='W100'/>
<?php
if (($currentStep == 1 && $requester_same_region) || $currentStep == 'new'): { ?>
<input type='button' name="submitbtn" value='Submit' onclick="submitForm('Submit')" class='W100'/> 
<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
<?php } endif;
if (in_array($currentStep, [6, 7]) && $requester_same_region): { ?>
<input type='button' name="submitbtn" value='ReSubmit' onclick="submitForm('ReSubmit')" class='W100'/>
<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
<?php } endif;
if (in_array($currentStep, [1, 2, 3, 4, 8, 9, 10]) && $requester_same_region): { ?>
<input type='button' name="submitbtn" value='Cancel' onclick="submitForm('Cancel')" class='W100'/>
<?php } endif;
if (in_array($currentStep, [2, 8]) && $processor_same_region): { ?>
<input type='button' name="submitbtn" value='Verify' onclick="submitForm('Verify')" class='W100'/>
<?php } endif;
if (in_array($currentStep, [3, 9]) && $PHP_AUTH_USER == $ReqInfo ['Role'] ['3']): { ?>
<input type='button' name="submitbtn" value='Approve' onclick="submitForm('Approve')" class='W100'/> 
<?php } endif;
if (in_array($currentStep, [4, 10]) && $processor_same_region): { ?>
<input type='button' name="submitbtn" value='Process' onclick="submitForm('Process')" class='W100'/>
<?php } endif;
if ((in_array($currentStep, [2, 8]) && $processor_same_region) 
	|| (in_array($currentStep, [3, 9]) && $PHP_AUTH_USER == $ReqInfo ['Role'] ['3']) 
	|| (in_array($currentStep, [4, 10]) && $processor_same_region)
	|| (!$NewPO && in_array($currentStep, [5, 11]) && $processor_same_region)): { ?>
	<input type='button' name="submitbtn" value='Deny' onclick="submitForm('Deny')" class='W100'/>
	<?php if (in_array($currentStep, [2, 3, 4])): { ?>
		<input type='button' name="submitbtn" value='Hold' onclick="submitForm('Hold')" class='W100'/>
	<?php } endif; ?>
	<input type='button' value='Reset' onClick='javascript:reset();' class='W100'/>
<?php } endif;
if ($currentStep == 5 && $requester_same_region): { ?>
<input type='button' name="submitbtn" value='Confirm' onclick="checkDate();submitForm('Confirm')" class='W100'/>
<?php } endif;
if (in_array($currentStep, [5, 11]) && $NewPO && $processor_same_region): { ?>
<input type='button' name="submitbtn" value='Void' onclick="submitForm('Void')" class='W100'/>
<?php } endif;
if ($currentStep == 11 && $requester_same_region): { ?>
<input type='button' name="submitbtn" value='Unconfirm' onclick="submitForm('Unconfirm')" class='W100'/>
<?php } endif;
?>
<input type='button' value='Exit' onClick='javascript:window.close();' class='W100'/></td>
</tr></table> 
<?php } endif; ?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
																					<tr>
																						<td width="100">&nbsp;</td>
																						<td>&nbsp;</td>
																					</tr>

																				</table>

																				<table width="100%" border="0" cellspacing="0"
																					cellpadding="0">
																					<tr>
																						<td width="101" height="25">&nbsp;</td>
																						<td width="645">
																							<p>&nbsp;</p> <br>
																								<div align="right"></div>
																						
																						</td>
																					</tr>
																				</table>

																			</td>
																		</tr>
																	</table>
					
					</form>
					<script>
var pi_num = 0;
var log_num = 0;
var viewmode = <?php echo ($mode == 'view' ? 'true' : 'false')?>;
function renew_day_options(po,n) {
	var d = getObject(po + "day", n);
	var y = getObject(po + "year", n);
	var m = getObject(po + "month", n);
	var m_d = new Array(31,28,31,30,31,30,31,31,30,31,30,31);
	m_d[1] += (y.value % 4) == 0 ? 1 : 0;
	var tempvalue = 0;
	if(d.value) tempvalue = d.value;
	clearOptions(d); 
	d.options[0] = new Option('- - -',"");
	for(i=1;i<=(m.value ? m_d[m.value-1] : 28);i++)	d.options[i] = new Option(i, i);
	if(tempvalue) OptionSelector(d, tempvalue);
	return chkEarlyTerm();
}
function disableALLbtn(s) {
	var sbtn = document.Input.elements["submitbtn"];
	if(sbtn) { 
		if(sbtn.length) {
			for(var i=0, o; o=sbtn[i]; i++) {
				o.disabled = s;
			}
		} else sbtn.disabled = s;
	} 
}
function add_Log() {
	log_num++;
	temp = '';
	temp += '<table>';
	temp += '<tr><td class="subTitle">Event/Doc Type</td>';
	temp += '<td class="subTitle"><select class="w200" name="EventType['+(log_num-1)+']"><option value=""> - Please Select - </option>';
	<?php
	foreach ( $doc_type as $value ) {
		echo "temp += '<option value=\"" . $value ['CodeValue'] . "\">" . $value ['Description'] . "</option>';\n";
	}
	?>
	temp += '</select></td></tr>';
	temp += '<tr><td class="subTitle">Event/Doc Details</td>';
	temp += '<td><textarea cols="70" rows="5" name="EventDetails['+(log_num-1)+']"></textarea></td></tr>';
	temp += '<tr><td class="subTitle">File Attachment</td>';
	temp += '<td><input type="file" name="userfile['+(log_num-1)+']"></td></tr>';
	temp += '</table>';
	$("crlog").innerHTML += temp;
	document.Input.rows_1.value = log_num;
}

function addmore2(n) {
	while(n--)	add_Log();
}

function round2(v) {
	if (document.Input.Ccy.value == 'JPY' || document.Input.Ccy.value == 'KRW') return Math.round(v);
	else return Math.round(v*100)/100;
}

function round2ByCurr(v, curr) {
	if (curr == 'JPY' || curr == 'KRW') 
		return Math.round(v);
	else 
		return Math.round(v*100)/100;
}

function round4(v) {
	return Math.round(v*10000)/10000;
}

function refNum()
{
	j=0;
	for(i=0;i<pi_num;i++)
	{
		if ($('purchase-'+i).style.display != "none")
		{
			j++;
			$('ref_'+i).innerHTML = j;

		}
	}

}

function checkNum(update, noalert) { 
		var qty = getObject('Qty'); 
		qty.value = round4(qty.value); // Math.floor(qty.value);
		if(isNaN(qty.value) || qty.value < 0)	qty.value = 0;
		
		var UnitPrice = getObject('UnitPrice');
		UnitPrice.value =  Math.abs(round4(UnitPrice.value));
		if(isNaN(UnitPrice.value) || UnitPrice.value < 0)	UnitPrice.value = 0;
		
		var total = getObject('total');
		var qty = getObject('Qty');
		var UnitPrice = getObject('UnitPrice');
		total.value =  addCommas(Math.abs(round2(qty.value * UnitPrice.value))); 
			
		sumalltotal(update, noalert);
}

function sumalltotal(update, noalert) {
	if (update)	getExRate(noalert);
	else calExRate();
}

var showalert = false;
function calExRate() {
	var o1 = getObject("total");
	var o2 = getObject("total_usd");
	o2.value = addCommas(Math.round(stripNonNumeric(o1.value)*document.Input.ExRate_USD.value*100)/100); 
}

function getExRate(noalert) {
	disableALLbtn(true);
	var d = loadJSONDoc('<?php echo $insight_lib_url ?>/respone.php?p=Exrate&currfrom='+document.Input.Ccy.value);
	var readdata = function (data) {
		ExRate = data.rate ? data.rate : 0;
		<?php if ($mode == 'edit'): { ?>
		if(!noalert && !showalert && parseFloat(document.Input.ExRate_USD.value) != parseFloat(ExRate)) alert("Exchange Rate is updated!");
		showalert = true;
		<?php } endif; ?>
		document.Input.ExRate_USD.value = ExRate; 
		calExRate();
		disableALLbtn(false);
	};
	d.addCallback(readdata);
}

var check_fields = [document.Input.Buyer, document.Input.Approver, document.Input.Requester];
var last_selected = [];
for(i = 0; i < check_fields.length; i++) {
	last_selected[i] = '';
}

function checkPeople(v,o) { 
	for(i = 0; i < check_fields.length; i++) if( o == check_fields[i] ) k = i;
	for(i = 0; i < check_fields.length; i++) {
		if( o == check_fields[i] ) continue;
		if (o.options[o.selectedIndex].disabled) {
			o.value = last_selected[k];
			return false;
		}
		for (var j=0, option; option = check_fields[i].options[j]; j++) {
			if(option.value == last_selected[k]) {
				option.disabled="";
				option.style.color = "menutext";
			}
			if(!option.value || !v) continue;
			if(option.value == v)	{
				option.disabled="disabled";
				option.style.color = "graytext";
			}
			
		}
	}
	last_selected[k] = v;	
}

function checkRegion(a, c) {
	checkRegion1(a,document.Input.Buyer,c);
	// checkRegion1(document.Input.Approver,c);
}

function checkRegion1(a, o, c) {
	if (window.XMLHttpRequest)
		xmlhttp = new XMLHttpRequest();
	else if (window.ActiveXObject)
		xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
	else xmlhttp = null;
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking the status of old cost item.');
	
//	var v = document.Input.Requester.value;
	var v=a;
	if (!v) {
		for (var j=0, option; option = o.options[j]; j++) { 
			option.style.color = (option.disabled) ? 'graytext' : 'menutext';
		}		
		return false;
	}
	
	var url='responsexml.php?type=region&loginname='+v;
	// xmlhttp.onreadystatechange = function change() {};
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState==4) {
		xmlDoc=xmlhttp.responseXML;
		
		var temp = 0;
		var same_region = new Array();
		for (i = 0; i < xmlDoc.getElementsByTagName('region').length; i++) {
			same_region[i] = xmlDoc.getElementsByTagName('region')[i].childNodes[0].childNodes[0].nodeValue; 
		}
		for (var j=0, option; option = o.options[j]; j++) { 
			if (!option.disabled && option.value != '') { 
				if (!in_array(option.value, same_region) && o == document.Input.Buyer) {
					option.style.color = 'red'; 
				} else {
					option.style.color = 'menutext';
					if (c && temp==0 && o.selectedIndex==0 && o == document.Input.Buyer) { 
						option.selected=1;
						temp=1;
						checkPeople(document.Input.Buyer.value, document.Input.Buyer);
						checkPeople(document.Input.Approver.value, document.Input.Approver);
						checkPeople(document.Input.Requester.value, document.Input.Requester);

					}
				}
			}
		}
	}
}

var check_fields1 = [document.Input.Buyer, document.Input.Approver];
var last_selected1 = [];
for(i = 0; i < check_fields1.length; i++) {
	if (check_fields1[i]) {
		last_selected1[i] = check_fields1[i].value; 
	}
}

function checkDisabled(o) { 
	var index;
	for(i = 0; i < check_fields1.length; i++) {
		if (o == check_fields1[i]) {	
			index = i;
		}
	}
	if (o.value == disrole1 || o.value == disrole2) {
		o.value = last_selected1[index];
	} else {
		last_selected1[index] = o.value;
	}
}

function in_array(string, array) { 
	for (i = 0; i < array.length; i++) {
		if(array[i] === string) {
			return true;
		}
	}
	return false;
}

function resetPO() {
	RadioChecker(document.Input.elements['BudgetAppvFlag'], '1');
	getObject('Approver').options[0].selected = 1;
	getObject('Ccy').options[0].selected = 1;
	//getObject('InternalPOFlag').options[0].selected = 1;
	RadioChecker(document.Input.elements['InternalPOFlag'], '1');
	getObject('UnitOfMeasure').options[0].selected = 1;
	getObject('BillingPeriod').options[0].selected = 1;
	document.Input.UnitPrice.value = '';
	document.Input.Qty.value = '';
	document.Input.Description.value = '';
	document.Input.total.value = '';
	document.Input.total_usd.value = '';
	renewLocation($('SignedCo').value);
	// $('gl').value = '';
}

function fillInTerminationDate() {
	//var_dump($_POST);
	<?php //#REGION task 22315 : Allow processor to amend actual termination date if the CT status is confirmed					
	if(!$viewmode && ($ReqInfo['CurrentStep'] ?? "") == 11 && ($requester_same_region)): { 
		$costTermDate = date("d-M-Y",strtotime($ReqOCItem["TermDate"] ?? ""));
		$costEndDate = date("d-M-Y",strtotime($ReqOCItem["EndDate"] ?? ""));
		
		$termDateArr = explode("-", $costTermDate); 
		$endDateArr = explode("-", $costEndDate); ?>
		// 2024/3/13 changed $termDateArr to $costTermDate
		// alert('enddate <?php echo $costEndDate ?? ""; ?> || termdate <?php echo $costTermDate ?? ""; ?>');
	
		var smonthNames = [ "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec" ];
		var termMonthIndex = smonthNames.indexOf("<?php echo $termDateArr[1]?>") + 1;
		var stopMonthIndex = smonthNames.indexOf("<?php echo $endDateArr[1]?>") + 1;
		
		OptionSelector(document.Input.TermYear, '<?php echo $termDateArr[2]?>');
		OptionSelector(document.Input.TermMon, termMonthIndex);
		renew_day_options_1(2);		
		OptionSelector(document.Input.TermDay, '<?php echo floor($termDateArr[0])?>'); 

		OptionSelector(document.Input.StopYear, '<?php echo $endDateArr[2]?>');
		OptionSelector(document.Input.StopMon, stopMonthIndex);
		renew_day_options_1(3);
		OptionSelector(document.Input.StopDay, '<?php echo floor($endDateArr[0])?>'); 
		
	<?php } endif; //#ENDREGION task 22315 ?>
}

fillCalendar();
<?php if ($mode != "new"): { // edit, view ?>
	function loadData() {
				
		// fillInTerminationDate();
		
		<?php if ($mode == "edit"): { ?>
			<?php if (!$viewmode) { ?> addmore2(<?php echo ($Lognum ?: 1)?>);<?php } ?>	
			InputSetter(document.Input.Description, '<?php echo str_replace("\r\n", "\\r\\n", addslashes($ReqInfo['Description']))?>');
			OptionSelector(document.Input.Buyer, '<?php echo $ReqInfo['Buyer']?>');
			OptionSelector(document.Input.Requester, '<?php echo $ReqInfo['Requester']?>');
			InputSetter(document.Input.ExRate_USD, '<?php echo $ReqInfo['ExRate_USD']?>');			
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
			RadioChecker(document.Input.elements['NewPO'], '<?php echo $ReqInfo['POFlag']?>');
<?php } else { ?>
			RadioChecker(document.Input.elements['RequireForm'], '<?php echo $ReqInfo['NoticeFlag']?>');
<?php } ?>
			RadioChecker(document.Input.elements['Confirmed'], '<?php echo $ReqInfo['AutoConfirmedFlag']?>');
			if (<?php echo $ReqInfo["POFlag"] ?? 0 ?> == 0) hidePOInfo();
			if (<?php echo $ReqInfo["NoticeFlag"] ?? 0 ?> == 0) hideProcessor();
			
			RadioChecker(document.Input.elements['BudgetAppvFlag'], '<?php echo $ReqInfo['BudgetAppvFlag']?>');
			RadioChecker(document.Input.elements['InternalPOFlag'], '<?php echo $ReqInfo['InternalPOFlag']?>');
			// OptionSelector(getObject("InternalPOFlag"), '<?php echo $ReqInfo['InternalPOFlag']?>');
			OptionSelector(getObject("UnitOfMeasure"), '<?php echo $ReqInfo['UOM']?>');
			InputSetter(getObject('UnitPrice'), round4(<?php echo $ReqInfo["UnitCost"]?>));
			InputSetter(getObject('Qty'), round4(<?php echo $ReqInfo["Quantity"]?>));
			OptionSelector(getObject("BillingPeriod"), '<?php echo $ReqInfo['BillingPeriod']?>');
		
			<?php $LoadTarTermDate = explode("-", $ReqInfo['TargetTermDate'] ?? "" ); ?>
			OptionSelector(getObject("TarTermDate_year"), '<?php echo intval($LoadTarTermDate[0] ?? "")?>');
			OptionSelector(getObject("TarTermDate_month"), '<?php echo intval($LoadTarTermDate[1] ?? "")?>');
			renew_day_options("TarTermDate_");
			OptionSelector(getObject("TarTermDate_day"), '<?php echo intval($LoadTarTermDate[2])?>');
			InputSetter(document.Input.CostItem, '<?php if ($ReqInfo['PrevCostItemID']) echo _CIID($ReqInfo['PrevCostItemID']); else echo ""; ?>');
			chkEarlyTerm();
			
			checkoldcost(document.Input.CostItem.value, true);
			OptionSelector(document.Input.Ccy, '<?php echo $ReqInfo["Currency"]?>');  
			getObject('total').value =  addCommas(Math.abs(round2(getObject('Qty').value * getObject('UnitPrice').value))); 
			
			OptionSelector(document.Input.Approver, '<?php echo $ReqInfo['Approver']?>');  
			checkPeople(document.Input.Buyer.value, document.Input.Buyer);
			checkPeople(document.Input.Approver.value, document.Input.Approver);
			checkPeople(document.Input.Requester.value, document.Input.Requester);
			checkRegion(document.Input.Requester.value, 1);
			
			countStrByte(document.getElementById('Description'), 255, 'div_desc_count');
			
			renewLocation(document.Input.SignedCo.value);
			OptionSelector(document.Input.optPOLoc, '<?php echo $ReqInfo["POLoc"]?>');
			OptionSelector(document.Input.optShipToLoc, '<?php echo $ReqInfo["ShipToLoc"]?>'); 
			if (document.Input.optShipToLoc.value) toggleShipToAddr(true); else toggleShipToAddr(false); 
			InputSetter(document.Input.shipto_name, '<?php echo addslashes($ReqInfo["ShipToLoc_Name"])?>');
			InputSetter(document.Input.shipto_addr1, '<?php echo addslashes($ReqInfo["ShipToLoc_Add1"])?>');
			InputSetter(document.Input.shipto_addr2, '<?php echo addslashes($ReqInfo["ShipToLoc_Add2"])?>');
			InputSetter(document.Input.shipto_addr3, '<?php echo addslashes($ReqInfo["ShipToLoc_Add3"])?>');
			InputSetter(document.Input.shipto_addr4, '<?php echo addslashes($ReqInfo["ShipToLoc_Add4"])?>');
			InputSetter(document.Input.shipto_addr5, '<?php echo addslashes($ReqInfo["ShipToLoc_Add5"])?>');		
			document.Input.VenderContact.value='<?php echo $ReqInfo['VendorName']?>';			
				
		<?php } else: { // view ?>
			setEarlyTerm(<?php echo $ReqInfo['EarlyTermFlag'];?>);	
			$("divBudgetAppvFlag").innerHTML = '<?php echo $ReqInfo['BudgetAppvFlag'] == 1 ? "Yes" : "No";?>';
			$("divInternalPOFlag").innerHTML = '<?php echo $ReqInfo['InternalPOFlag'] == 1 ? "Issue to Vendor" : "Not Issue to Vendor";?>';
			$("divUnitPrice").innerHTML = addCommas(<?php echo $ReqInfo['UnitCost']?>)+" / "+'<?php echo ($GenericCode['UOM'][$ReqInfo['UOM']] ?? '');?>';
			$("divBillingPeriod").innerHTML = '<?php echo ($GenericCode['BillPeriod'][$ReqInfo['BillingPeriod']] ?? '');?>';
			$("divQty").innerHTML = addCommas(<?php echo $ReqInfo['Quantity'];?>);
			$("divDescription").innerHTML = '<?php echo str_replace("\r\n", "\\r\\n", nl2br(addslashes($ReqInfo['Description'])));?>';
			$("divTotal").innerHTML = addCommas(<?php echo $ReqInfo['TotalAmt'];?>);
			$("divTotalUSD").innerHTML = addCommas(<?php echo $ReqInfo['TotalAmt_USD'];?>);
<?php if ($ReqInfo['POFlag'] ?? 0) { ?>
			$("divNewPO").innerHTML = '<?php echo $ReqInfo['POFlag'] == 1 ? "Yes" : "No";?>';
<?php } else { ?>
			$("divRequireForm").innerHTML = '<?php echo $ReqInfo['NoticeFlag'] == 1 ? "Yes" : "No";?>';
<?php } ?>
			$("divConfirmed").innerHTML = '<?php echo $ReqInfo['AutoConfirmedFlag'] == 1 ? "Yes" : "No";?>';
			$("TarTermDate").innerHTML = '<?php echo date("d-M-Y",strtotime($ReqInfo['TargetTermDate'])); ?>';
			$("divOldCostItem").innerHTML = '<?php echo _CIID($ReqInfo['PrevCostItemID']);?>';
			$('divGLAccCode').innerHTML = '<?php echo formatAccCode($ReqInfo["GLCode"]);?>';
			<?php if (!$ReqInfo['NoticeFlag']): { ?>
				hideProcessor();
			<?php } endif; ?>	
			checkoldcost('<?php echo _CIID($ReqInfo['PrevCostItemID']);?>',true);
			<?php if (!$ReqInfo['POFlag']): { ?>
				hidePOInfo();
			<?php } endif; ?>	
			
			//alert(<?php echo $mode;?>);
			
			<?php	if($mode == "view" && $ReqInfo['POFlag'] && in_array($ReqInfo['CurrentStep'], [4]) && $processor_same_region): { ?>
					document.Input.PoNum.value='<?php echo $ReqInfo['PONum']?>';
					<?php $Date = explode("-",$ReqInfo['PODate']); ?>
					document.Input.LisPONum.value='<?php echo $ReqInfo['LISPONum']?>';
					document.Input.POIssueYear.value='<?php echo intval($Date[0])?>';
					<?php if (!$Date[0]) {?> document.Input.POIssueYear.selectedIndex = 0; <?php } ?>
					document.Input.POIssueMon.value='<?php echo intval($Date[1])?>';
					<?php if (!$Date[1]) {?> document.Input.POIssueMon.selectedIndex = 0; <?php } ?>
					renew_day_options_1();
					document.Input.POIssueDay.value='<?php echo intval($Date[2])?>';
					<?php if (!$Date[2]) {?> document.Input.POIssueDay.selectedIndex = 0; <?php } ?>
					
				<?php } endif; ?>
			<?php	if($mode == "view" && $ReqInfo['CurrentStep'] == 5 && $PHP_AUTH_USER==$ReqInfo["Role"]["2"]): { ?>
					//
				<?php if ($ReqInfo['TermDate']!= ''): { ?>
					<?php $Date = explode("-",$ReqInfo['TermDate']); ?>
					//alert(<?php echo $Date[0].$Date[1].$Date[2]?>);
				if (document.Input.TermYear && document.Input.TermMon && document.Input.TermDay) {
					document.Input.TermYear.value='<?php echo intval($Date[0])?>';
					<?php if (!$Date[0]) {?> document.Input.TermYear.selectedIndex = 0; <?php } ?>
					document.Input.TermMon.value='<?php echo intval($Date[1])?>';
					<?php if (!$Date[1]) {?> document.Input.TermMon.selectedIndex = 0; <?php } ?>
					renew_day_options_1(2);
					document.Input.TermDay.value='<?php echo intval($Date[2])?>';
				}
				<?php } else: { ?>
					<?php $TermDate=explode("-",$ReqInfo["TargetTermDate"]);?>
                    if (getObject("TermYear")) {
                        OptionSelector(getObject("TermYear"),'<?php echo $TermDate[0]; ?>');
                    }
                    if (getObject("TermMon")) {
                        OptionSelector(getObject("TermMon"),'<?php echo intval($TermDate[1]); ?>');
                    }
					if (getObject("TermDay")) {
                        OptionSelector(getObject("TermDay"),'<?php echo intval($TermDate[2]); ?>');
                    }
					renew_day_options_1(2);
				<?php } endif; ?>
				<?php if ($ReqInfo['EndDate'] != ''): { ?>
					<?php if (!$Date[2]) {?> document.Input.TermDay.selectedIndex = 0; <?php } ?>
					<?php $Date = explode("-",$ReqInfo['EndDate']); ?>
				if (document.Input.StopYear && document.Input.StopMon && document.Input.StopDay) {
					document.Input.StopYear.value='<?php echo intval($Date[0])?>';
					<?php if (!$Date[0]) {?> document.Input.StopYear.selectedIndex = 0; <?php } ?>
					document.Input.StopMon.value='<?php echo intval($Date[1])?>';
					<?php if (!$Date[1]) {?> document.Input.StopMon.selectedIndex = 0; <?php }?>
					renew_day_options_1(3);
					document.Input.StopDay.value='<?php echo intval($Date[2])?>';
				}
					<?php if (!$Date[2]) {?> document.Input.StopDay.selectedIndex = 0; <?php }?>
				<?php } else: { ?>
					<?php $TermDate=explode("-",$ReqInfo["TargetTermDate"]);?>
                    if (getObject("StopYear")) {
                        OptionSelector(getObject("StopYear"),'<?php echo $TermDate[0]; ?>');
                    }
                    if (getObject("StopMon")) {
                        OptionSelector(getObject("StopMon"),'<?php echo intval($TermDate[1]); ?>');
                    }
                    if (getObject("StopDay")) {
                        OptionSelector(getObject("StopDay"),'<?php echo intval($TermDate[2]); ?>');
                    }
					renew_day_options_1(3);
				<?php } endif; ?>
			<?php } endif; ?>
			<?php if ($reassignbuyer) { ?>checkRegion('<?php echo $ReqInfo['Role']['1'];?>', 1);<?php } ?>
			<?php if (!$viewmode) { ?> addmore2(1);<?php } ?>
		<?php } endif; ?>
	}
<?php } else: { // new ?>
	hidePOInfo();
	addmore2(1);
	OptionSelector(document.Input.Requester, '<?php echo $PHP_AUTH_USER?>');
	checkPeople(document.Input.Requester.value, document.Input.Requester);
	checkRegion('<?php echo $PHP_AUTH_USER;?>',1);
	if (document.getElementById("a_budget_usage")) document.getElementById("a_budget_usage").style.display = "none";
<?php } endif; ?>

function showPOInfo() {
	document.getElementById("POInfo").style.display = "block";
	document.getElementById("lblApprover").style.display = "block";
	document.getElementById("selApprover").style.display = "block";	
	if (document.getElementById("lbl_budgetsummary")) document.getElementById("lbl_budgetsummary").style.display = "block";
	if (document.getElementById("div_budgetto_addr")) document.getElementById("div_budgetto_addr").style.display = "block";
	// if (document.getElementById("a_budget_usage")) document.getElementById("a_budget_usage").style.display = "block";
	if (document.getElementById("lbl_budgetid")) document.getElementById("lbl_budgetid").style.display = "block";
	if (document.getElementById("input_budgetid")) document.getElementById("input_budgetid").style.display = "block";
	$('BudgetSearch').style.display = '';
	getObject('BRBudget_ID').disabled = false;
	if (document.Input.BRBudget_ID.value == '') document.getElementById("a_budget_usage").style.display = "none";
} 

function hidePOInfo() {
	if (document.getElementById("POInfo")) document.getElementById("POInfo").style.display = "none";
	if (document.getElementById("lblApprover")) document.getElementById("lblApprover").style.display = "none";
	if (document.getElementById("selApprover")) document.getElementById("selApprover").style.display = "none";
	if (document.getElementById("lbl_budgetsummary")) document.getElementById("lbl_budgetsummary").style.display = "none";
	if (document.getElementById("div_budgetto_addr")) document.getElementById("div_budgetto_addr").style.display = "none";
	if (document.getElementById("a_budget_usage")) document.getElementById("a_budget_usage").style.display = "none";
	if (document.getElementById("lbl_budgetid")) document.getElementById("lbl_budgetid").style.display = "none";
	if (document.getElementById("input_budgetid")) document.getElementById("input_budgetid").style.display = "none";
	if (document.getElementById("BRBudget_ID")) document.Input.BRBudget_ID.value = '';
	if (document.getElementById("div_budgetto_addr")) {
		document.getElementById("div_budgetto_addr").style.display = "none";
		showBudgetDetail('', '', '');
	}
	if ($('BudgetSearch'))	$('BudgetSearch').style.display = 'none';
	if (getObject('BRBudget_ID'))	getObject('BRBudget_ID').disabled = true;
}

function showProcessor() {
	document.getElementById("lblProcessor").style.display = "block";
	document.getElementById("selProcessor").style.display = "block";	
}

function hideProcessor() {
	if (document.getElementById("lblProcessor")) document.getElementById("lblProcessor").style.display = "none";
	if (document.getElementById("selProcessor")) document.getElementById("selProcessor").style.display = "none";
}

function fillCalendar() {
	var temp = '';
	temp = '<select style="width:55px" name="TarTermDate_year" onchange="renew_day_options(\'TarTermDate_\');">' +  print_year_options()  + '</select>';
	temp += '<select style="width:55px" name="TarTermDate_month" onchange="renew_day_options(\'TarTermDate_\');">' +  print_month_options()  + '</select>';
	temp += '<select style="width:55px" name="TarTermDate_day" onchange="chkEarlyTerm();"><option value="">- - -</option></select>';
	$("TarTermDate").innerHTML += temp;
}
function setEarlyTerm(bln) {
	if (bln) {
		$("lblEarlyTerm").innerHTML = '<span class="red bold">Early Termination : </span>';
		$("EarlyTerm").innerHTML = '<span class="red bold">Yes </span>';
		$("EarlyTermFlag").value = 1; 	
	} else {
		$("lblEarlyTerm").innerHTML = 'Early Termination : ';
		$("EarlyTerm").innerHTML = 'No ';
		$("EarlyTermFlag").value = 0;		
	}
}

function chkEarlyTerm() {
	setEarlyTerm(false);	
	var d2 = getObject("TarTermDate_day").value;
	var y2 = getObject("TarTermDate_year").value;
	var m2 = getObject("TarTermDate_month").value;
	if(!ServEndYear) return true;
	if(!ServEndMonth) return true;
	if(!ServEndDay) return true;
	if(!y2) return true;
	if(!m2) return true;
	if(!d2) return true;
	var date1 = new Date(ServEndYear, ServEndMonth-1, ServEndDay);
	var date2 = new Date(y2, m2-1, d2);
	var milli_d1 = date1.getTime();
	var milli_d2 = date2.getTime();
	var diff = milli_d1 - milli_d2; 

	var today = new Date();
	var date3 = new Date(today.getYear(), today.getMonth(), today.getDate()+TermNoticeDay);
	var milli_d3 = date3.getTime();
	var diff2 = milli_d3 - milli_d2; 

	if(diff > 0 || diff2 > 0) {
		setEarlyTerm(true); 
		return false;
	} else {
		return true;
	}
}

function findBudget_capex(BudgetID) { 
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=findBudget_capex&BudgetID='+BudgetID; 
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		return xmlhttp.responseText;
	} 
	
	return false;
}


function findBudget_opex(BudgetID) { 
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	
	var url = 'responsexml.php?type=findBudget_opex&BudgetID='+BudgetID; 
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		return xmlhttp.responseText;
	} 
	
	return false;
}





function set_wo_name_1(i, b) {
	//$('wo_name_'+i).innerHTML = 'WO#' + (b?' **':'');
	
	
	if (b != '') {
	
		var capex = document.Input.Capex.value;
		
		var qty = document.Input.Qty.value;
		var UnitPrice = document.Input.UnitPrice.value;
		var ExRate_USD = document.Input.ExRate_USD.value;
		//var charge_usd = getObject("charge_usd", i);
		
		//alert(document.Input.ExRate_USD.value);
		
		//alert(qty);
		//alert(UnitPrice);
		
		//capex.value = round2(qty.value * UnitPrice.value); 
	//capex.value = Math.round(stripNonNumeric(qty.value * UnitPrice.value)*document.Input.ExRate_USD.value*100)/100
		//capex.value = round2(charge_usd.value); 
		//alert(capex.value);
		
		var capex1;
		//opex1=qty * UnitPrice;
		capex1=qty * UnitPrice * ExRate_USD;
		//alert(capex1);
		
		
		capex1 = 'c'+capex1;
		
		//alert(capex1);
		
		return capex1;
		
		} else {
		
		var opex = document.Input.Opex.value;
		var qty = document.Input.Qty.value;
		var UnitPrice = document.Input.UnitPrice.value;
		var ExRate_USD = document.Input.ExRate_USD.value;
		//var charge_usd = getObject("charge_usd", i);
		//opex.value =  round2(charge_usd.value);
		
		
		
		//alert(qty);
		//alert(UnitPrice);
		//alert(ExRate_USD);
		
		
		var opex1;
		//opex1=qty * UnitPrice;
		opex1=qty * UnitPrice * ExRate_USD;
	//opex1.value = Math.floor(stripNonNumeric(qty * UnitPrice)*document.Input.ExRate_USD.value*100)/100;
		//alert(opex1);
		
		opex1 = 'o'+opex1;
		//alert(opex1);
		
		return opex1;
		}
		
		
		
}

function showBudgetDetail(BudgetID, PRID, PR_Requester) { 
	if (document.Input.BRBudget_ID && document.Input.BRBudget_ID.value == '' && document.getElementById("a_budget_usage")) document.getElementById("a_budget_usage").style.display = "none";
    //alert(PR_Requester);
	if (!BudgetID) {
		document.getElementById('div_budgetto_addr').innerHTML = '';
		return false;
	}
	mBudgetID = parseInt(BudgetID.substring(2));
	document.getElementById('a_budget_usage').href='../PR/budget_detail_usage.php?ID='+mBudgetID;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.'); 
	
	var url = '../PR/responsexml.php?type=budgetdetail&BudgetID='+BudgetID+'&PRID='+PRID+'&PR_Requester='+PR_Requester; 
	xmlhttp.open('GET', url, true);
	xmlhttp.onreadystatechange = changeBudgetToAddr;
	xmlhttp.send(null);
}

function changeBudgetToAddr() { 
	if (xmlhttp.readyState == 4) { 
		document.getElementById('div_budgetto_addr').innerHTML = xmlhttp.responseText; 
		if (document.getElementById("a_budget_usage")) document.getElementById("a_budget_usage").style.display = "block";
	}	
}
function checkBRNum(v, TRID, TR_Requester) {
	if (v=='') return;
	if (!checkBRNumValid(v, TRID, TR_Requester)) {
		alert('Invalid Budget ID! Please Input Again!');

		var q = getObject('BRBudget_ID');
		q.value = '';
		document.getElementById("a_budget_usage").style.display = "none";
		this.document.Input.BRBudget_ID.focus(); 
	}
}

function checkBRNumValid (v, TRID, TR_Requester) {
	v = v.replace(/\D/g,'');
	if (!TRID) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	
	var url ='<?php echo $insight_lib_url ?>/response_budget_pr.php?p=pr_budget&id='+v+'&PRID='+TRID+'&PR_Requester='+TR_Requester+'&level=TRReq'; 
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		
		data = evalJSON( xmlhttp.responseText);
		sr_corr = data.value;
		// alert(sr_corr + ' ' + xmlhttp.responseText);
		
		if (sr_corr == '1') {
			return true;
		}
		else {
			return false;
		}
	}
}
function checkcanVoid (CTID) {
	CTID = CTID.replace(/\D/g,'');
	if (!CTID) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your browser does not support real time checking.');
	
	var url ='responsexml.php?type=checkcanvoid&id='+CTID;
	xmlhttp.open('GET', url, false);  
	xmlhttp.send(null);
	if (xmlhttp.readyState == 4) { 
		canvoid = xmlhttp.responseText;
		
		if (canvoid > 0) {
			return true;
		}
		else {
			return false;
		}
	}
	return false;
}

function postPopAction_tm(temp, view) {
    if (temp['ID'] > 0) {
        checkoldcost(temp['CIID'],false,true);
        InputSetter(getObject("CostItem"), temp['CIID']);
    }
}

function openWindowForAttachment (file, width=800, height=500, scroll='yes') {
	window.open (file, '', "menubar=yes,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
}
</script>
				</div>
			</BODY>

</HTML>

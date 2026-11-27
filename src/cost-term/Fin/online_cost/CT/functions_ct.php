<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once("common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once($insight_helper_path . "/db_helpers.php");
include_once("DBFunction.php");
/**
 * Executes the query string.
 * 
 * @param unknown $sql
 * @param string $assoc
 * @return multitype:multitype:
 */
function getQueryResult($sql, $assoc = 'Y') {
	global $insightDBLink;
	$resultArr = [];
	$result = mysqli_query ( $insightDBLink, $sql );
	
	if ($result) {
		if ($assoc == 'Y') {
			while ( $row = mysqli_fetch_assoc ( $result ) ) {
				$resultArr [] = $row;
			}
		} elseif ($assoc == 'N') {
			while ( $row = mysqli_fetch_row ( $result ) ) {
				$resultArr [] = $row;
			}
		}
	}
	return $resultArr;
}

/**
 * Retrieves data from tblStaffGps.
 *
 * @param
 *        	whereStr - the where clause of the query.
 * @return array of result from query. If whereStr is null or empty, will retrieve all data from tblStaffGps.
 */
function getTblStaffGps($whereStr) {
	$sql = "SELECT * FROM tblStaffGps";
	
	if ($whereStr && $whereStr != '') {
		$sql .= " WHERE $whereStr ";
	}
	
	return getQueryResult ( $sql );
}
function getTblBRBudget($BudgetID) {
	$sql = "SELECT * FROM tblBRBudget where ID = '$BudgetID'";
	$result = getQueryResult ( $sql );
	
	return $result[0] ?? "";
}
function getDistinctRefIDTblActFlow($columnValueArr) {
	$sql = "SELECT DISTINCT ReferenceID from tblPCActFlow ";
	
	if (is_array ( $columnValueArr ) && ! empty ( $columnValueArr )) {
		$sql .= "WHERE ";
		foreach ( $columnValueArr as $column => $value ) {
			if (is_array ( $value )) {
				$temp = "$column IN ('" . implode ( "','", $value ) . "')";
			} else {
				$temp = "$column = '$value'";
			}
			
			$sql .= $temp . " AND ";
		}
	}
	
	$sql = stripLastChar ( $sql, "AND" );
	
	// echo "getDistinctRefIDTblActFlow() => $sql <br>";
	
	return getQueryResult ( $sql );
}
function getCTProcessorBuyerApproverList() {
	$sql = "SELECT DISTINCT GroupID, tblStaffGps.LoginName as value,
			CASE WHEN Staffnickname = ''
			THEN concat( StaffNameLast, ', ', StaffNameFirst )
			ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
			END AS name
			FROM tblStaffGps
			LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
			WHERE DateQuit is NULL ORDER BY name ASC";
	$query = getQueryResult ( $sql );
	foreach ( $query as $key => $value ) {
		$name = $value ['name'] ?? "";
		if (! isset ( $name )) {
			continue;
		}
		
		$group = $value ['GroupID'] ?? "";
		$nameList [$group] [] = $value;
	}
	
	return $nameList;
}

/**
 * Gets all users of the same $groupID as the users in $actionUserArr
 * 
 * @param unknown $actionUserArr
 * @param unknown $groupID
 * @return unknown
 */
function getActionUsers($actionUserArr, $groupID) {
	global $actionUsers;
	$loginNameList = $actionUserArr;
	if (! is_array ( $actionUserArr )) {
		$loginNameList = [$actionUserArr];
	}
	
	$sql_temp = "select distinct a.LoginName from tblStaffGps a
	inner join tblStaffGps b on b.GroupID = a.GroupID
	and b.Region = a.Region and b.LoginName IN ('" . implode ( "','", $loginNameList ) . "') where a.GroupID = '$groupID'";
	
	//echo "<br>$sql_temp<br>";
	
	$result = getQueryResult ( $sql_temp );
	
	foreach ( $result as $key => $value ) {
		$actionUsers [] = $value ["LoginName"] ?? "";
	}
	
	return $actionUsers;
}
function getTblPCTermReq($ID) {
	$sql = "SELECT * FROM tblPCTermReq WHERE ID = $ID";
	
	//echo $sql;
	
	$result = getQueryResult ( $sql );
	
	return $result[0] ?? "";
}
function getTblPCCostItem($CostItemID) {
	$sql = "select *  from tblPCCostItem where ID = '$CostItemID'";
	$result = getQueryResult ( $sql );
	
	return $result[0] ?? "";
}
function insertIntoTblPCTermReq($TotalAmt, $TotalAmt_USD, $PrevCostItemID, $TargetTermDate, $EarlyTermFlag, $AutoConfirmedFlag, $POFlag, $NoticeFlag, $BudgetAppvFlag, $InternalPOFlag, $Currency, $ExRate_USD, $Description, $UOM, $UnitCost, $Quantity, $BillingPeriod, $CurrentStep, $CreateUser, $CreateDate, $LastUpdUser, $LastUpdDate, $POLoc, $ShipToLoc, $ShipToLoc_Add1, $ShipToLoc_Add2, $ShipToLoc_Add3, $ShipToLoc_Add4, $ShipToLoc_Add5, $ShipToLoc_Name, $GLCode, $VendorName, $BudgetID) {
	global $insightDBLink;
	if (! isset ( $TotalAmt ) || $TotalAmt == '') {
		$TotalAmt = 0;
	}
	
	if (! isset ( $TotalAmt_USD ) || $TotalAmt_USD == '') {
		$TotalAmt_USD = 0;
	}
	
	$values = "";
	$values .= getValueStr ( $TotalAmt );
	$values .= getValueStr ( $TotalAmt_USD );
	$values .= getValueStr ( $PrevCostItemID );
	$values .= getValueStr ( $TargetTermDate );
	$values .= getValueStr ( $EarlyTermFlag );
	$values .= getValueStr ( $AutoConfirmedFlag );
	$values .= getValueStr ( $POFlag );
	$values .= getValueStr ( $NoticeFlag );
	$values .= getValueStr ( $BudgetAppvFlag );
	$values .= getValueStr ( $InternalPOFlag );
	$values .= getValueStr ( $Currency );
	$values .= getValueStr ( $ExRate_USD );
	$values .= getValueStr ( $Description );
	$values .= getValueStr ( $UOM );
	$values .= getValueStr ( $UnitCost );
	$values .= getValueStr ( $Quantity );
	$values .= getValueStr ( $BillingPeriod );
	$values .= getValueStr ( $CurrentStep );
	$values .= getValueStr ( $CreateUser );
	$values .= getValueStr ( $CreateDate );
	$values .= getValueStr ( $LastUpdUser );
	$values .= getValueStr ( $LastUpdDate );
	$values .= getValueStr ( $POLoc );
	$values .= getValueStr ( $ShipToLoc );
	$values .= getValueStr ( $ShipToLoc_Add1 );
	$values .= getValueStr ( $ShipToLoc_Add2 );
	$values .= getValueStr ( $ShipToLoc_Add3 );
	$values .= getValueStr ( $ShipToLoc_Add4 );
	$values .= getValueStr ( $ShipToLoc_Add5 );
	$values .= getValueStr ( $ShipToLoc_Name );
	$values .= getValueStr ( $GLCode );
	$values .= getValueStr ( $VendorName );
	$values .= getValueStr ( $BudgetID );
	
	$values = stripLastComma ( $values );
	
	$sql = "INSERT INTO tblPCTermReq 
				(TotalAmt, TotalAmt_USD, PrevCostItemID, TargetTermDate, EarlyTermFlag, AutoConfirmedFlag, POFlag, NoticeFlag, BudgetAppvFlag, InternalPOFlag, Currency, ExRate_USD, Description, UOM, UnitCost, Quantity, BillingPeriod, CurrentStep, CreateUser, CreateDate, LastUpdUser, LastupdDate, POLoc, ShipToLoc, ShipToLoc_Add1, ShipToLoc_Add2, ShipToLoc_Add3, ShipToLoc_Add4, ShipToLoc_Add5, ShipToLoc_Name, GLCode, VendorName, BudgetID) 
				VALUES ($values)";
	
	mysqli_query ( $insightDBLink, $sql );
	
	return mysqli_insert_id ($insightDBLink);
}
function insertIntoTblPCActFlow($LevelInd, $ReferenceID, $Sequence, $Role, $ActionUser, $StatusName) {
	$valArr = [$LevelInd, $ReferenceID, $Sequence, $Role, $ActionUser, $StatusName];
	
	return insertIntoTblPCActFlowValuesArr ( $valArr );
}

/**
 * Insert into table tblPCActFlow
 *
 * @param array $valArr
 *        	- values to be inserted. Can be multidimentional example for query "...VALUES (val1, val2, ...), (val1_1, val1_2, ...)"
 */
function insertIntoTblPCActFlowValuesArr($valArr) {
	global $insightDBLink;
	if ($valArr) {
		$valStr = "";
		
		if (! is_array ( $valArr [0] )) { // if not multidimensional Array
			$multiArr [] = $valArr;
		} else {
			$multiArr = $valArr;
		}
		
		foreach ( $multiArr as $key => $val ) {
			if (count ( $val ) == 6) {
				$LevelInd = $val [0];
				$ReferenceID = $val [1];
				$Sequence = $val [2];
				$Role = $val [3];
				$ActionUser = $val [4];
				$StatusName = $val [5];
				
				$values = "";
				$values .= getValueStr ( $LevelInd );
				$values .= getValueStr ( $ReferenceID );
				$values .= getValueStr ( $Sequence );
				$values .= getValueStr ( $Role );
				$values .= getValueStr ( $ActionUser );
				$values .= getValueStr ( $StatusName );
				
				$valStr .= "(" . stripLastComma ( $values ) . "), ";
			}
		}
		
		$values = stripLastComma ( $valStr );
		
		if ($values != '') {
			$sql = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)
						VALUES $values";
			mysqli_query ( $insightDBLink, $sql );
			
			return mysqli_insert_id ($insightDBLink);
		}
	}
}
function insertIntoTblPCEventLog($LevelInd, $ReferenceID, $LogDate, $LogUser, $DocType, $Action, $Description, $Attachment, $Original_file = null) {
	global $insightDBLink;
	$values = "";
	$values .= getValueStr ( $LevelInd );
	$values .= getValueStr ( $ReferenceID );
	$values .= getValueStr ( $LogDate );
	$values .= getValueStr ( $LogUser );
	$values .= getValueStr ( $DocType );
	$values .= getValueStr ( $Action );
	$values .= getValueStr ( $Description );
	$values .= getValueStr ( $Attachment );
	$values .= getValueStr ( $Original_file );
	$values = stripLastComma ( $values );
	
	$sql = "INSERT INTO tblPCEventLog ( LevelInd , ReferenceID , LogDate , LogUser , DocType, Action , Description , Attachment, Original_file )
					VALUES ($values)";
	mysqli_query ( $insightDBLink, $sql );
	
	return mysqli_insert_id ($insightDBLink);
}
function getCTEventLog($ID) {
	global $flag_pocopy_log;
	global $flag_vendor_log;
	$result = getQueryResult ( "SELECT * FROM tblPCEventLog WHERE ReferenceID = '$ID' AND LevelInd = 'TermHeader' order by ID" );
	foreach ( $result as $value ) {
		$result2 = getQueryResult ( "SELECT CASE WHEN Staffnickname = '' THEN concat( StaffNameLast, ', ', StaffNameFirst ) ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) END AS FullStaffName	FROM tblStaffInfo WHERE LoginName = '" . $value ["LogUser"] . "' AND DateQuit is NULL" );
		$value ['LogUser'] = $result2 [0] ["FullStaffName"] ?? ""; // mysqli_result ( $query2, 0 );
		
		if ($value ["DocType"] == "VENDOR")
			$flag_vendor_log = true;
		if ($value ["DocType"] == "POCOPY")
			$flag_pocopy_log = true;
		
		if ($value ['DocType'] == 'STATUS') {
			$value ['DocType'] = "Status Change";
		} else {
			$result2 = getQueryResult ( "SELECT Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeValue = '" . $value ["DocType"] . "' AND CodeCat = 'EventLogCT' ORDER BY Sequence" );
			$value ['DocType'] = $result2 [0] ["Description"] ?? "";
		}
		
		$log_list [] = $value ?? "";
	}
	
	return [$log_list, $flag_vendor_log, $flag_pocopy_log];
}

function getCostTermRequestFormMode($ID, $loggedInUser) {
	$costTerm = getTblPCTermReq ( $ID );
	$currentStep = $costTerm ["CurrentStep"] ?? "";
	$createUser = $costTerm ["CreateUser"] ?? "";
	
	$requesterSteps = [
        "1",
        // Saved
        "6",
        // Cancelled
        "7",
    ];
		
	$mode = "view";
	
	// if (($ReqInfo['CurrentStep']==1 || $ReqInfo['CurrentStep']==6 || $ReqInfo['CurrentStep']==7) && ($PHP_AUTH_USER==$ReqInfo['Role']['1'] || $PHP_AUTH_USER==$ReqInfo['CreateUser']) )
	if (in_array ( $currentStep, $requesterSteps ) ) {
		if ($loggedInUser == $createUser) {	//if logged in user is the creator, allow edit.
			$mode = "edit";

		}else {	// else, check if the logged in user is the same group as the requester.
		
			$isTheSameGroup = isRequesterSameGroupAsLoggedInUser($ID, $loggedInUser);
			
			if ($isTheSameGroup) {
				$mode = "edit";
			}
		}
	}
	
	return $mode;
}

//#REGION kriz 22315: Change Group access for requestor and processor
function isProcessorSameGroupAsLoggedInUser($ID, $loggedInUser) {
	$role = getRoleSequenceActionUser ( $ID );
	
	$processor = $role['Role']['4'] ?? "";
	$group = 'PCB';
	
	return isLoggedInUserInTheSameGroupAsUser($loggedInUser, $processor, $group);
}


function isRequesterSameGroupAsLoggedInUser($ID, $loggedInUser) {
	$role = getRoleSequenceActionUser ( $ID );
	
	$requester = $role['Role']['1'] ?? "";
	$group = 'PCC';
	
	//echo $requester;
	
	return isLoggedInUserInTheSameGroupAsUser($loggedInUser, $requester, $group);
}

function isLoggedInUserInTheSameGroupAsUser($loggedInUser, $user, $group) {
	//echo "$user $group<br>";
	
	$actionUsers = getActionUsers ( $user, $group );
	
	//var_dump($actionUsers);
	
	$inTheSameGroup = false;
	
	if (in_array ( $loggedInUser, (array) $actionUsers )) {
		$inTheSameGroup = true;
	}
	
	return $inTheSameGroup;
}
//#ENDREGION kriz 22315: Change Group access for requestor and processor

function getRoleSequenceActionUser($ID) {
	$role = null;
	
	$sql = "SELECT Role, Sequence, ActionUser FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID'";
	$result = getQueryResult ( $sql );
	
	foreach ( $result as $row ) {
		$sequence = $row ["Sequence"] ?? "";
		$user = $row ['ActionUser'] ?? ""; 
		$role ['Role'] [$sequence] = $user;
		
		//var_dump($row ["Sequence"]);
		//echo "<br>seq: $sequence ; user: $user";
		//print_r($role);
	}
	
	return $role;
}
function getValueStr($val) {
	$values = "";
	
	if (isset ( $val )) {
		$values .= "'$val', ";
	} else {
		$values .= "NULL, ";
	}
	
	return $values;
}
function stripLastChar($str, $char) {
	$piece = $str;
	
	if ($str) {
		$offset = 0;
		$whole_length = strlen ( $str );
		$right_length = (strlen ( strrchr ( $str, $char ) ) - 1);
		$left_length = ($whole_length - $right_length - 1);
		
		$piece = substr ( $str, 0, ($left_length + $offset) );
	}
	
	return $piece;
}
function stripLastComma($str) {
	return stripLastChar ( $str, "," );
}
function voidCostTermRequest($costTermArr) {
	global $insightDBLink;
	$ID = $costTermArr ["ID"] ?? "";
	$CostItem = $costTermArr ["PrevCostItemID"] ?? "";
	$NewPO = $costTermArr ["POFlag"] ?? "";
	$CurrentStep = $costTermArr ["CurrentStep"] ?? "";
	
	$isAwaitingConfirmation = ($CurrentStep == "5");
	$isConfirmed = ($CurrentStep == "11");
	
	$sqlCostItemStatus = "";
	$errMsg = "";
	
	if ($isConfirmed) {
		
		if ($NewPO == 1) {
			$sql = "select id from tblPCCostItem where TermReqID = $ID";
			$ctciid = getQueryResult ( $sql );
			
			$CTCostItemID = $ctciid[0]["id"] ?? "";
		
			$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in (select ID from tblPCReceipts where CostItemID = $CTCostItemID) ";
			
			
			$DBT1_last = mysqli_query ( $insightDBLink, $sql_spceial );
			$DBTrow_last = mysqli_fetch_row ( $DBT1_last );
			$valid_8045_1 = $DBTrow_last [0] ?? "";
			// var_dump($valid_8045_1);
			if ($valid_8045_1 > 0) {
				echo "<center>Error! Cost Item  already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				exit ();
			}
		}
		
		
		
		$sqlCostItemStatus = "UPDATE tblPCCostItem SET TermDate = NULL, ItemStatus = 'Active', OccupyFlag = 0 WHERE ID = $CostItem";
		mysqli_query ( $insightDBLink, $sqlCostItemStatus );
		
		$costItemArr = getTblPCCostItem ( $CostItem );

		$ItemCode = $costItemArr ["ItemCode"] ?? "";
		if ($ItemCode == 'MRC') {
			$msg = ct_adjRRfromCI( $CostItem );
			if ($msg != "adjust success") {
				$errMsg .= "Unable to update records for Cost Item ($CostItem).  ". $msg;
			}
		}
		
		

		if ($errMsg == "" && $ItemCode == 'MRC') {
			$sql = "SELECT u.Sequence FROM tblGenericCode u INNER JOIN tblPCCostItem c ON c.UOM = u.CodeValue AND c.ID = $CostItem WHERE u.CodeType = 'MRCUOM'";
			$result = getQueryResult ( $sql );
			$CI_UOM_Sequence = $result [0] ["Sequence"] ?? "";
			$sql = "UPDATE tblPCReceipts r SET r.ConfirmFlag = 0 WHERE r.CostItemID = $CostItem AND r.DateFrom > DATE_ADD(CURDATE(), INTERVAL $CI_UOM_Sequence MONTH) ";
			mysqli_query($insightDBLink, $sql);
		}
		
	} else if ($isAwaitingConfirmation) {
		$sqlCostItemStatus = "UPDATE tblPCCostItem SET OccupyFlag = 0 WHERE ID = $CostItem";
		mysqli_query ( $insightDBLink, $sqlCostItemStatus );
	}
	
	// echo $sqlCostItemStatus;
	
	if ($NewPO == 1) {
		mysqli_query($insightDBLink, "UPDATE tblPCCostItem SET ItemStatus = 'Void' WHERE TermReqID = $ID");
	}
	
	if ($errMsg != "") {
		echo $errMsg ;
	}
}
function confirmCostTermRequest($loggedInUser, $handshake, $action, $costTermArr, $costItemArr, $TermDate, $StopDate) {
	global $insightDBLink;
	$ID = $costTermArr ["ID"] ?? "";
	$NewPO = $costTermArr ["POFlag"] ?? "";

	$StartDate = $costItemArr["StartDate"] ?? "";
	$ori_enddate = $costItemArr ["EndDate"] ?? "";
	$ItemCode = $costItemArr ["ItemCode"] ?? "";
	$ciid = $costItemArr ["ID"] ?? "";
	
	$sql_update = "UPDATE tblPCCostItem set TermDate='$TermDate', LastUpdDate = NOW(), LastUpdUser = '$loggedInUser', ItemStatus = 'Terminated' WHERE ID = '$ciid'";
	mysqli_query ( $insightDBLink, $sql_update );
	
	$termMRC = false;
	if ($ItemCode == 'MRC') {
		$msg = cc_checkPaidBeyond( $ciid, $StartDate, $TermDate );
		if ($msg == "Cost Item not paid beyond. OK to terminate.") {
			$termMRC = true;
		}
		else {
			$sql_update = "UPDATE tblPCCostItem set TermDate=NULL, ItemStatus = 'Active' WHERE ID = '$ciid'";
			mysqli_query ( $insightDBLink, $sql_update );
			return $msg;
		}
	}
	
	if ($termMRC == true) {
		$msg = ct_adjRRfromCI( $ciid );
		if ($msg != "adjust success") {
			$sql_update = "UPDATE tblPCCostItem set TermDate=NULL, ItemStatus = 'Active' WHERE ID = '$ciid'";
			mysqli_query ( $insightDBLink, $sql_update );
			return $msg;
		}
	}
	
	// v
	if ($NewPO == 1) {
		// "SELECT ID FROM tblPCCostItem WHERE TermReqID = $ID"
		$costid = findNewCostItemId ( $ID );
		$quantity = $costTermArr ["Quantity"] ?? 0;
		mysqli_query ( $insightDBLink, "INSERT INTO tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, DateFrom, DateTo, ConfirmFlag, HandshakeFlag, EpicorReceiptID, CreateDate, CreateUser) VALUES ('$costid', '$StopDate', '$quantity', '$StopDate', NULL, NULL, 1, 0, NULL, NOW(), '$loggedInUser')" );
		
		// New Logic 15977
		$sql = "SELECT UOM, EndDate  FROM tblPCCostItem WHERE ID = '$costid'";
		$result = getQueryResult ( $sql );
		$CI_UOM = $result [0] ["UOM"] ?? "";
		$CI_EndDate = $result [0] ["EndDate"] ?? "";
		
		$sql_recurr = "SELECT count(*) FROM tblGenericCode WHERE CodeType = 'MRCUOM' and CodeValue = '$CI_UOM'";
		$DBT1_last = mysqli_query ( $insightDBLink, $sql_recurr );
		$DBTrow_last = mysqli_fetch_row ( $DBT1_last );
		$count_recurr = $DBTrow_last [0] ?? "";
		
		// New Logic 15977
		// update new cost item
		if ($count_recurr > 0) {
			$sql_recurr = "UPDATE tblPCCostItem SET ItemStatus = 'Terminated', TotalReceiveQty = $quantity, StartDate = '$TermDate'
			WHERE TermReqID = $ID";
			mysqli_query ( $insightDBLink, $sql_recurr );
			
			$sql_update = "UPDATE tblPCTermReq set TermDate='$StopDate', EndDate='$StopDate' WHERE ID = '$ID' ";
			mysqli_query ( $insightDBLink, $sql_update );
		} else {
			mysqli_query ( $insightDBLink, "UPDATE tblPCCostItem SET ItemStatus = 'Active', TotalReceiveQty = $quantity, StartDate = '$TermDate' WHERE TermReqID = $ID" );
		}
	} // v
}
function unconfirmCostTermRequest($loggedInUser, $costTermArr, $costItemArr) {
	global $insightDBLink;
	global $insightPDOConn;
	global $logger;
	$ID = $costTermArr ["ID"] ?? "";
	$ciid = $costItemArr ["ID"] ?? "";
	$edate = $costItemArr ["TermDate"];
	$logger->info("unconfirmCostTermRequest - [loggedInUser: ".$loggedInUser.", ID: ".$ID.", ciid: ".$ciid.", edate: ".$edate."]");
	$stmt = $insightPDOConn->prepare("UPDATE tblPCReceipts SET ConfirmFlag = 1 WHERE CostItemID = :ciid and DateFrom > :edate;");
	$stmt->execute([':ciid' => $ciid, ':edate' => $edate]);
	$sql_update = "UPDATE tblPCCostItem set TermDate=NULL, LastUpdDate = NOW(), LastUpdUser = '$loggedInUser', ItemStatus = 'Active', OccupyFlag = 0 WHERE ID = '$ciid'";
	mysqli_query ( $insightDBLink, $sql_update );
	$sql_update = "UPDATE tblPCTermReq set TermDate=NULL WHERE ID = '$ID' ";
	mysqli_query ( $insightDBLink, $sql_update );
	$logger->info("unconfirmCostTermRequest - sql updated");
}
function submitCostTermRequest($costTermArr, $EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD, $EPI_DB_NAME, $glac) {
	global $insightDBLink;

	$CostItem = $costTermArr ["PrevCostItemID"] ?? "";
	$ID = $costTermArr["ID"] ?? "";
	
	$sql_gg = "SELECT SignedCo FROM tblPCCostItem WHERE ID = '$CostItem'";
	$DBT1_approve = mysqli_query ( $insightDBLink, $sql_gg );
	$DBTrow_last = mysqli_fetch_row ( $DBT1_approve );
	$CI_signedco = $DBTrow_last [0] ?? "";
	
	$GLCode = $costTermArr ["GLCode"] ?? "";
	$TotalAmt_USD = $costTermArr ["TotalAmt_USD"] ?? 0;
	$BudgetID = $costTermArr ["BudgetID"] ?? "";

	// NEW LOGIC deduct budget capex/opex from save to submit
	if ($costTermArr ['BudgetType'] == 'Capex') {
		 $sql_cc = "update tblPCTermReq set Capex_USD = '$TotalAmt_USD' WHERE ID = '$ID'";
		 mysqli_query($insightDBLink, $sql_cc);
	} else {
		 $sql_oo = "update tblPCTermReq set Opex_USD = '$TotalAmt_USD' WHERE ID = '$ID'";
		 mysqli_query($insightDBLink, $sql_oo);
	}
	
	mysqli_query ( $insightDBLink, "UPDATE tblPCCostItem SET OccupyFlag = 1 WHERE ID = '$CostItem'" );
}

/**
 * Function to cancel / deny an cost term request
 *
 * @param unknown $costTermObj        	
 */
function cancelCostTermRequest($costTermArr) {
	global $insightDBLink;
	if ($costTermArr) {
		$GLCode = $costTermArr ["GLCode"] ?? "";
		$TotalAmt_USD = $costTermArr ["TotalAmt_USD"] ?? "";
		$BudgetID = $costTermArr ["BudgetID"] ?? "";
		$CT_capex = $costTermArr ["Capex_USD"] ?? "";
		$CT_opex = $costTermArr ["Opex_USD" ] ?? "";
		
		$result = getTblBRBudget ( $BudgetID );
		$ApprovedOpEx = $result ['ApprovedOpEx'] ?? 0;
		$AllocatedOpEx = $result ['AllocatedOpEx'] ?? 0;
		$ApprovedCapEx = $result ['ApprovedCapEx'] ?? 0;
		$AllocatedCapEx = $result ['AllocatedCapEx'] ?? 0;
		
		if ($CT_capex > 0 && $BudgetID > 0) {
			$sql_update_ct = "update tblPCTermReq set Capex_usd = 0 where ID = '$ID'";
			mysqli_query($insightDBLink, $sql_update_ct);
			//$new_capex = $AllocatedCapEx - $CT_capex;
			//$sql_capex = "update tblBRBudget set AllocatedCapEx = '$new_capex' where ID = '$BudgetID'";
			// mysqli_query($sql_capex);
			// echo "<br>".$sql_update_ct." ".$sql_capex;
		}
		
		if ($CT_opex > 0 && $BudgetID > 0) {
			$sql_update_ct = "update tblPCTermReq set Opex_usd = 0 where ID = '$ID'";
			mysqli_query($insightDBLink, $sql_update_ct);
			//$new_opex = $AllocatedOpEx - $CT_opex;
			//$sql_opex = "update tblBRBudget set AllocatedOpEx = '$new_opex' where ID = '$BudgetID'";
			// mysqli_query($sql_opex);
			// echo "<br>".$sql_update_ct." ".$sql_opex;
		}
	}
}
function updateCostTermRequestViewMode($POIssueYear, $POIssueMon, $POIssueDay, $PoNum, $LisPONum, $TermYear, $TermMon, $TermDay, $StopYear, $StopMon, $StopDay, $ID) {
	global $insightDBLink;
	$PoDate = $POIssueYear . '-' . $POIssueMon . '-' . $POIssueDay;
	if (isset ( $PoNum )) {
		$str_po_num = "PONum='$PoNum',";
	}
	mysqli_query ( $insightDBLink, "UPDATE tblPCTermReq set $str_po_num LISPONum='$LisPONum', PODate='$PoDate'
	WHERE ID = '$ID' and CurrentStep IN (4, 10)" );
	if ($TermYear && $TermMon && $TermDay) {
		$TermDate = $TermYear . '-' . $TermMon . '-' . $TermDay;
		$sql_update = "UPDATE tblPCTermReq set TermDate='$TermDate' WHERE ID = '$ID' and CurrentStep=5";
		mysqli_query ( $insightDBLink, $sql_update );
	}

	if ($StopYear && $StopMon && $StopDay) {
		$StopDate = $StopYear . '-' . $StopMon . '-' . $StopDay;
		$sql_update = "UPDATE tblPCTermReq set EndDate='$StopDate' WHERE ID = '$ID' and CurrentStep=5";
		mysqli_query ( $insightDBLink, $sql_update );
	}
}
function updateCostTermRequest($hidtotal, $hidtotal_usd, $CostItem, $SaveTarTermDate, $EarlyTermFlag, $Confirmed, $NewPO, $RequireForm, $BudgetAppvFlag, $InternalPOFlag, $Ccy, $ExRate_USD, $Description, $UnitOfMeasure, $UnitPrice, $Qty, $BillingPeriod, $lastUpdateUser, $date_format, $optPOLoc, $optShipToLoc, $shipto_addr1, $shipto_addr2, $shipto_addr3, $shipto_addr4, $shipto_addr5, $shipto_name, $unformatGLCode, $VenderContact, $BRBudget_ID, $ID, $Requester, $Buyer, $Approver) {
	global $insightDBLink;
	
	// echo "<script type='text/javascript'>alert('$unformatGLCode');</script>";
	mysqli_query ( $insightDBLink, "UPDATE tblPCTermReq SET TotalAmt='$hidtotal',TotalAmt_USD='$hidtotal_usd',PrevCostItemID='$CostItem', TargetTermDate = '$SaveTarTermDate', EarlyTermFlag = '$EarlyTermFlag', AutoConfirmedFlag = '$Confirmed', POFlag = '$NewPO', NoticeFlag = ".(is_null($RequireForm) ? "NULL" : "'$RequireForm'").", BudgetAppvFlag = '$BudgetAppvFlag', InternalPOFlag = '$InternalPOFlag', Currency = '$Ccy', ExRate_USD = '$ExRate_USD', Description = '$Description', UOM = '$UnitOfMeasure', UnitCost = '$UnitPrice', Quantity = '$Qty', BillingPeriod = '$BillingPeriod', LastUpdUser = '$lastUpdateUser', LastupdDate = '$date_format', POLoc = '$optPOLoc', ShipToLoc = '$optShipToLoc', ShipToLoc_Add1 = '$shipto_addr1', ShipToLoc_Add2 = '$shipto_addr2', ShipToLoc_Add3 = '$shipto_addr3', ShipToLoc_Add4 = '$shipto_addr4', ShipToLoc_Add5 = '$shipto_addr5', ShipToLoc_Name = '$shipto_name', GLCode = '$unformatGLCode', VendorName='$VenderContact', BudgetID = '$BRBudget_ID' WHERE ID = '$ID'" );
	mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$Requester' WHERE LevelInd = 'TRReq' AND Role = 'Requester' AND ReferenceID = '$ID'" );
	mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$Buyer' WHERE LevelInd = 'TRReq' AND Role = 'Buyer' AND ReferenceID = '$ID'" );
	mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$Approver' WHERE LevelInd = 'TRReq' AND Role = 'Approver' AND ReferenceID = '$ID'" );
}
function saveNewCostTermRequest($hidtotal, $hidtotal_usd, $CostItem, $SaveTarTermDate, $EarlyTermFlag, $Confirmed, $NewPO, $RequireForm, $BudgetAppvFlag, $InternalPOFlag, $Ccy, $ExRate_USD, $Description, $UnitOfMeasure, $UnitPrice, $Qty, $BillingPeriod, $createUser, $date_format, $optPOLoc, $optShipToLoc, $shipto_addr1, $shipto_addr2, $shipto_addr3, $shipto_addr4, $shipto_addr5, $shipto_name, $unformatGL, $VenderContact, $BRBudget_ID, $Requester, $Buyer, $Approver, $action) {
	
	// echo "<script type='text/javascript'>alert('$BRBudget_ID');</script>";
	$currStep = 1;
	
	$ID = insertIntoTblPCTermReq ( $hidtotal, $hidtotal_usd, $CostItem, $SaveTarTermDate, $EarlyTermFlag, $Confirmed, $NewPO, $RequireForm, $BudgetAppvFlag, $InternalPOFlag, $Ccy, $ExRate_USD, $Description, $UnitOfMeasure, $UnitPrice, $Qty, $BillingPeriod, $currStep, $createUser, $date_format, $createUser, $date_format, $optPOLoc, $optShipToLoc, $shipto_addr1, $shipto_addr2, $shipto_addr3, $shipto_addr4, $shipto_addr5, $shipto_name, $unformatGL, $VenderContact, $BRBudget_ID );
	
	if ($ID) {
		$values = [['TRReq', $ID, '1', 'Requester', $Requester, 'Saved'], ['TRReq', $ID, '2', 'Buyer', $Buyer, 'Awaiting Verification'], ['TRReq', $ID, '3', 'Approver', $Approver, 'Awaiting Approval'], ['TRReq', $ID, '4', 'Buyer', $Buyer, 'Awaiting Processing'], ['TRReq', $ID, '5', '', '', 'Processed']];
		
		insertIntoTblPCActFlowValuesArr ( $values );
		
		insertIntoTblPCEventLog ( 'TermHeader', $ID, $date_format, $createUser, 'STATUS', $action, 'Newly Create', null );
	}
	
	return $ID;
}
function updateActFlowActionUser($currentStep, $formAction, $actionUser, $ID) {
	global $insightDBLink;
	$updateRole = '';
	if ($formAction == 'Submit' || $formAction == 'ReSubmit') {
		$updateRole = 'Requester';
	}
	else if ($formAction == 'Verify') {
		$updateRole = 'Buyer';
	}
	else if ($formAction == 'Approve') {
		$updateRole = 'Approver';
	}
	else if ($formAction == 'Process') {
		$updateRole = 'Buyer';
	}
	else if ($formAction == 'Hold' || $formAction == 'Deny') {
		if ($currentStep == 2 || $currentStep == 4) $updateRole = 'Buyer';
		if ($currentStep == 3) $updateRole = 'Approver';
	}
	if ($updateRole != '') {
		mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$actionUser' WHERE LevelInd = 'TRReq' AND Role = '$updateRole' AND ReferenceID = '$ID'" );
	}
}
function getSteps($currentStep, $NewPO, $RequireForm) {
	$HoldStep = $currentStep + 6;
	
	if ($NewPO == 1) {
		$newStep = ['Submit' => 2, 'ReSubmit' => 2, 'Cancel' => 6, 'Verify' => 3, 'Approve' => 4, 'Process' => 5, 'Unconfirm' => 1, 'Hold' => $HoldStep, 'Deny' => 7, 'Confirm' => 11, 'Void' => 12];
	} else if ($RequireForm == 1) {
		$newStep = ['Submit' => 4, 'ReSubmit' => 4, 'Cancel' => 6, 'Process' => 5, 'Unconfirm' => 1, 'Hold' => $HoldStep, 'Deny' => 7, 'Confirm' => 11, 'Void' => 12];
	} else {
		$newStep = ['Submit' => 5, 'ReSubmit' => 5, 'Unconfirm' => 1, 'Cancel' => 6, 'Hold' => $HoldStep, 'Deny' => 7, 'Confirm' => 11, 'Void' => 12];
	}
	
	return $newStep;
}
function updateReceivingRecordsForVoidTerminatedCostItem($ctID) {
	global $insightDBLink;
	$errorMsg = "";
	
	$costTermObj = getTblPCTermReq ( $ctID );
	$costItemID = $costTermObj ["PrevCostItemID"] ?? "";
	$costItemArr = getTblPCCostItem ( $costItemID );
	
	$itemCode = $costItemArr ["ItemCode"] ?? "";
	if ($itemCode != "MRC") {
		return;
	}
	
	$costItemQty = floatval ( $costItemArr ["Quantity"] ?? 0);
	$costItemEndDate = $costItemArr ["EndDate"] ?? "";
	
	$sql = "select * from tblPCReceipts where CostItemID = '$costItemID' ORDER BY DateFrom";
	$resultArr = getQueryResult ( $sql );
	$totalReceiveQty = 0;
	$count = count ( $resultArr );
	$receiptsToBeUpdated = null;
	
	// Check the receipts for validity.
	for($i = 0; $i < $count; $i ++) {
		$result = $resultArr [$i] ?? "";
		
		$receiptArr = calculateReceiptQtyForMontlyRecurringCost ( $result, $totalReceiveQty, $costItemQty, $costItemArr ["EndDate"] );
		
		if (is_array ( $receiptArr )) {
			$id = $receiptArr ["ID"] ?? "";
			$dateFrom = $receiptArr ["DateFrom"] ?? "";
			$dateTo = $receiptArr ["DateTo"] ?? "";
			$qty = $receiptArr ["ReceiveQty"] ?? 0;
			
			if ($i == $count - 1) { // if last record, set quantity to remaining
				$qty = $costItemQty - $totalReceiveQty;
			}
			
			$receiptsToBeUpdated [$id] = ["DateFrom" => $dateFrom, "DateTo" => $dateTo, "ReceiveQty" => $qty];
			
			$totalReceiveQty += $qty;
		} else if (is_string ( $receiptArr )) {
			$errorMsg .= "$receiptArr \\n";
		}
	}
	
	if ($errorMsg == "") {
		// Update all valid receipts. If at least one of the records is not valid, all records will not be updated.
		foreach ( $receiptsToBeUpdated as $id => $value ) {
			$dateFrom = $value ["DateFrom"] ?? "";
			$dateTo = $value ["DateTo"] ?? "";
			$qty = $value ["ReceiveQty"] ?? "";
			
			$sql = "UPDATE tblPCReceipts SET ReceiveQty = '$qty' , DateFrom = '$dateFrom', DateTo = '$dateTo' WHERE ID = '$id'";
			mysqli_query ( $insightDBLink, $sql );
		}
	}
	
	$sql = "SELECT sum(ReceiveQty) Result from tblPCReceipts WHERE CostItemID = $costItemID";
	$result = getQueryResult ( $sql );
	$totalReceiveQty = floatval ( $result [0] ["Result"] ?? 0);
	// echo "$sql<br>Result: $totalReceiveQty<bR>";
	
	return ["Quantity" => $totalReceiveQty, "ErrorMsg" => $errorMsg];
}
function calculateReceiptQtyForMontlyRecurringCost($receiptArr, $totalReceiveQty, $costTermQty, $endDate) {
	if (! $receiptArr) {
		return 0;
	}
	
	if (! isset ( $endDate ) || $endDate == "" || $endDate == "0000-00-00") {
		return "End Date ('$endDate') is not valid.";
	}
	
	$receiptId = $receiptArr ["ID"] ?? "";
	$dateFrom = $receiptArr ["DateFrom"] ?? "";
	$dateTo = $receiptArr ["DateTo"] ?? "";
	
	if ((! isset ( $dateFrom ) || $dateFrom == "" || $dateFrom == "0000-00-00") || (! isset ( $dateTo ) || $dateTo == "" || $dateTo == "0000-00-00")) {
		return "Receipt ID [$receiptId]: Date From ($dateFrom) or To ($dateTo) is not valid.";
	}
	
	$dateFromMonth = date ( "n", strtotime ( $dateFrom ) );
	$dateToMonth = date ( "n", strtotime ( $dateTo ) );
	
	// check if dateFrom and dateTo are not the same month
	if ($dateFromMonth != $dateToMonth) {
		return "Receipt ID [$receiptId]: Date From  ($dateFrom) and To ($dateTo) are not the same month.";
	}
	
	$dateToLastDayOfMonth = date ( 't', strtotime ( $dateTo ) );
	$dateToDay = date ( 'd', strtotime ( $dateTo ) );
	
	// If DateTo is not last day of the month
	if ($dateToDay != $dateToLastDayOfMonth) {
		// and DateTo is less than tblPCCostItem.EndDate, set DateTo to min(last day of the month, end date)
		if ($dateTo < $endDate) {
			$diff = $dateToLastDayOfMonth - $dateToDay; // alert("$dateToLastDayOfMonth - $dateToDay = $diff");
			$str = "+$diff days";
			$lastDayOfMonthDate = date ( 'Y-m-d', strtotime ( $str, strtotime ( $dateTo ) ) );
			$dateTo = min ( $endDate, $lastDayOfMonthDate ); // alert("str = $str; newDateTo = $newDateTo; var = $var");
		}
	}
	
	if ($dateFrom > $dateTo) {
		return "Receipt ID [$receiptId]: Date From ($dateFrom) is greater than Date To ($dateTo).";
	}
	
	// Calculate number of days from DateFrom to DateTo (inclusive), over total number of days of that month
	$dateToLastDayOfMonth = date ( 't', strtotime ( $dateTo ) );
	$dateToDay = date ( 'd', strtotime ( $dateTo ) );
	$dateFromDay = date ( 'd', strtotime ( $dateFrom ) );
	$receiveQty = ($dateToDay - $dateFromDay + 1) / $dateToLastDayOfMonth;
	$remaining = $costTermQty - $totalReceiveQty;
	
	// alert("($dateToDay - $dateFromDay + 1) / $dateToLastDayOfMonth = $receiveQty || $costTermQty - $totalReceiveQty = $remaining");
	if ($remaining <= 0) {
		$receiveQty = 0;
	} else if ($remaining < $receiveQty) {
		$receiveQty = $remaining;
	}
	
	$receiveQty = number_format ( $receiveQty, 3 );
	
	$receiptArr ["DateFrom"] = $dateFrom;
	$receiptArr ["DateTo"] = $dateTo;
	$receiptArr ["ReceiveQty"] = $receiveQty;
	
	return $receiptArr;
}
function alert($message) {
	echo "<script type='text/javascript'>alert(\"$message\");</script>";
}
// added by alvin, 2014-08-06
function calculateBudgetSummary($budgetId, $PurchaseRequestId = NULL, $PRReqStatement = NULL, $GroupIDStatment = NULL) {
	global $insightDBLink;
	
	$sql="SELECT ProjectName, ApprovedCapEx, ApprovedOpEx, AllocatedCapEx, AllocatedOpEx, OTNo
			FROM tblBRBudget 
			WHERE BRStatus = 'Open' 
			AND ID = $budgetId ";
	
	if($PRReqStatement != null) {
		$sql = $sql .'AND ID IN '. $PRReqStatement;
	}
	
	if($GroupIDStatment != null) {
		$sql = $sql .'OR ID IN '. $GroupIDStatment;
	}
		
	$DBT1_last = mysqli_query($insightDBLink, $sql);
	$DBTrow_last;
	if($DBT1_last){
		$DBTrow_last = mysqli_fetch_array($DBT1_last, MYSQLI_ASSOC);
	}
	$ProjectName = $DBTrow_last["ProjectName"] ?? "";
	$ApprovedCapEx = $DBTrow_last["ApprovedCapEx"] ?? 0;
	$ApprovedOpEx = $DBTrow_last["ApprovedOpEx"] ?? 0;
	$AllocatedCapEx = $DBTrow_last["AllocatedCapEx"] ?? 0;
	$AllocatedOpEx = $DBTrow_last["AllocatedOpEx"] ?? 0;
	$otNo = $DBTrow_last["OTNo"] ?? "";

	if($ProjectName) {
		if($otNo) {
			$sql = "SELECT ID
			FROM tblOvTrvl
			WHERE masterOT = $otNo
			ORDER BY ID";
			$result = mysqli_query($insightDBLink, $sql);
			while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
				$childOTNo = $row['ID'] ?? "";
		
				$sql1 = "SELECT ApprovedCapEx, ApprovedOpEx
						FROM tblBRBudget
						WHERE OTNo = $childOTNo";
				/*
				$sql1 = "SELECT ApprovedCapEx, ApprovedOpEx
						FROM tblBRBudget br
						WHERE EXISTS (
							SELECT 1
							FROM tblOvTrvl ot
							WHERE ot.ID = br.OTNo
							AND ot.masterOT = $childOTNo)";
				*/
				$result1 = mysqli_query($insightDBLink, $sql1);
				while ($row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
					$ApprovedCapEx = round($ApprovedCapEx + ($row1["ApprovedCapEx"] ?? 0), 2);
					$ApprovedOpEx = round($ApprovedOpEx + ($row1["ApprovedOpEx"] ?? 0), 2);
				}
			}
		}
		$RemainingCapEx = round($ApprovedCapEx - $AllocatedCapEx, 2);
		$RemainingOpEx = round($ApprovedOpEx - $AllocatedOpEx, 2);
		
		$CurrentCapexBal = $RemainingCapEx;
		$CurrentOpexBal = $RemainingOpEx;
		
		if($PurchaseRequestId != NULL) {
			$sql="SELECT TotalAmt_USD, Capex_USD, Opex_USD, CurrentStep
			FROM tblPCReqHeader
			WHERE ID = $PurchaseRequestId";
			$DBT1_last = mysqli_query($insightDBLink, $sql);
			$DBTrow_last = mysqli_fetch_array($DBT1_last, MYSQLI_ASSOC);
			if($DBTrow_last ?? false) {
				$PR_TotalAmt_USD = $DBTrow_last ["TotalAmt_USD"] ?? 0;
				$Capex_USD = $DBTrow_last ["Capex_USD"] ?? 0;
				$Opex_USD = $DBTrow_last ["Opex_USD"] ?? 0;
				$currentStep = $DBTrow_last ["CurrentStep"] ?? 0;
			
				//echo $sql."<br>";
				/*
				 CodeValue	Description
				1	Saved
				2	Awaiting Verification
				3	Awaiting Approval
				4	Awaiting Processing
				5	Processed
				6	Cancel
				7	Denied
				8	Hold by Verifier
				9	Hold by Approver
				10	Hold by Processer
				12	Voided
				13	Awaiting 2nd Processor Verification
				14	Awaiting 1st Approver Approval
				19	Hold by 2nd Verifier
				20	Hold by 1st Approver
				*/
				if (($currentStep != 1) && ($currentStep != 6) && ($currentStep != 7) && ($currentStep != 12)) {
					//echo "submitted<br>";
					$CurrentCapexBal = $RemainingCapEx + $Capex_USD;
					$CurrentOpexBal = $RemainingOpEx + $Opex_USD;
				} else {
					//echo "not yet submitted" . $Capex_USD . $Opex_USD . "<br>";
					$CurrentCapexBal = $RemainingCapEx;
					$CurrentOpexBal = $RemainingOpEx;
					$RemainingCapEx = $RemainingCapEx - $Capex_USD;
					$RemainingOpEx = $RemainingOpEx - $Opex_USD;
				}
			}
		}
		
		/*
		 Capex (USD) Opex (USD)
		Approved 		1,000.00 	1,280.00
		Current Balance 1,000.00 	0.00
		New Balance		1,000.00 	0.00
		*/
		$resultArr = [];
		$resultArr[0][0] = $ApprovedCapEx;
		$resultArr[0][1] = $ApprovedOpEx;
		$resultArr[1][0] = $CurrentCapexBal;
		$resultArr[1][1] = $CurrentOpexBal;
		$resultArr[2][0] = $RemainingCapEx;
		$resultArr[2][1] = $RemainingOpEx;
		return $resultArr;
	}else{
		return null;
	}
}
// end added by alvin, 2014-08-06

function getEpicorTermCodeList($activeOnly = true) {
	$activeFlagClause = $activeOnly ? 'AND ActiveFlag = 1' : '';
	$term_result = mysqli_prepared_query_auto_param(
		"SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'EPICOR' AND CodeCat = 'TermsCode' $activeFlagClause ORDER BY Sequence");
	$term_codes = [];
	while ($row = mysqli_fetch_array($term_result)) {
		$term_codes []= $row;
	}
	return $term_codes;
}

function getFullEpicorTermCodesMap() {
	$epicorTermCodes = getEpicorTermCodeList(false);
	$map = [];
	foreach ($epicorTermCodes as $epicorTermCode) {
		$map[$epicorTermCode['CodeValue']] = $epicorTermCode['Description'] ?? "";
	}
	return $map;
}

function getEpicorLocationList($activeOnly = true) {
	$activeFlagClause = $activeOnly ? 'WHERE ActiveFlag = 1' : '';
	$locResult = mysqli_prepared_query_auto_param(
		"SELECT * FROM tblEpicorLocation $activeFlagClause ORDER BY Location");
	$locations = [];
	while ($row = mysqli_fetch_array($locResult)) {
		$locations []= $row;
	}
	return $locations;
}

function getEpicorLocationMap() {
	$locations = getEpicorLocationList(false);
	$map = [];
	foreach ($locations as $location) {
		$map[$location['Location']] = $location['Name'] ?? "";
	}
	return $map;
}

function getEpicorLocationsByLocation($location) {
	if ($location) {
		$locResult = mysqli_prepared_query_auto_param(
			"SELECT * FROM tblEpicorLocation WHERE Location = ? ORDER BY Location", $location);
		if ($locResult) {
			$locations = [];
			while ($row = mysqli_fetch_array($locResult)) {
				$locations []= $row;
			}
			return $locations;
		}
	}
	return [];
}

function getEpicorCompany($signed_co){
	$sql = "SELECT lpad(CoCode, 3, '0') 
			FROM tblRegisteredCo 
			LEFT OUTER JOIN tblCo_Entities 
			ON SignedCo = tblRegisteredCo.ID 
			WHERE ID = ?";
	return mysqli_prepared_select_column_auto_param($sql, 0, $signed_co);
}

function _CIID($value) {
	return "CI".str_pad($value, 8, "0", STR_PAD_LEFT);
}
function _TRID($value) {
	return "CT".str_pad($value, 8, "0", STR_PAD_LEFT);
}
if(!function_exists('MakeDirectory')) {
	function MakeDirectory($dir, $mode = 0755)
	{
		if (is_dir($dir) || @mkdir($dir, $mode)) return TRUE;
		if (!MakeDirectory(dirname($dir), $mode)) return FALSE;
		return @mkdir($dir, $mode);
	}
}

// XSS Check function start
function _var_check_XSS_isnumeric($var){
	if($var != '' && !is_numeric($var)){
	  http_response_code(403);
	  die();
	}
}
  
function _var_check_XSS($var){
	if($var != '' && preg_match("(=)", $var)){
		http_response_code(403);
		die();
	}elseif(preg_match("(--)", $var)){
		http_response_code(403);
		die();
	}
}
  
function _var_check_XSS_whitelist($var, $whitelst){
	if($var != '' && !in_array(strtolower($var), $whitelst)){
		http_response_code(403);
		die();
	}
}

function _array_check_XSS($arr){
if(is_array($arr) && count($arr) > 0){
	foreach ($arr as &$value) {
		if($value != '' && str_contains($value, '=')){
			http_response_code(403);
			die();
		}elseif($value != '' && str_contains($value, '--')){
			http_response_code(403);
			die();
		}
	} 
}
}
  
function _array_check_XSS_whitelist($arr, $whitelst){
	if(is_array($arr) && count($arr) > 0){
		foreach ($arr as &$value) {
			if($value != '' && !in_array(strtolower($value), $whitelst)){
				http_response_code(403);
				die();
			}
		}
	}
}
  
function _array_check_XSS_isnumeric($arr){
	if(is_array($arr) && count($arr) > 0){
		foreach ($arr as &$value) {
			if($value != '' && !is_numeric($value)){
				http_response_code(403);
				die();
			}
		} 
	}
}

 
function _escape_semicolon($str){
	return str_replace(";", "", $str);
}

function _var_check_XSS_sleep($str){
	$pattern = "/sleep\(([0-9]*)\)/i";
	if(preg_match($pattern, $str)){
		http_response_code(403);
		die();
	}
}

function _array_check_XSS_sleep($arr){
	$pattern = "/sleep\(([0-9]*)\)/i";
	if(is_array($arr) && count($arr) > 0){
		foreach ($arr as &$value) {
			if(preg_match($pattern, $value)){
				http_response_code(403);
				die();
			}
		} 
	}
}
// XSS Check function end

/**
 * This funciton adjust receiptQty and DateTo in tblPCReceipts.
 * Assumption parameter including term date is entered in tblPCCostItem correctly
 * 
 * @param int $ciid
 * @return string
 */
function ct_adjRRfromCI ($ciid) {
    global $insightPDOConn;
    $sql = "SELECT StartDate, EndDate, TermDate, Quantity FROM tblPCCostItem WHERE id = $ciid";
    $stmt = $insightPDOConn->prepare("SELECT StartDate, EndDate, TermDate, Quantity FROM tblPCCostItem WHERE id = :ciid");
    $stmt->execute([':ciid'=>$ciid]);
    $r = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $r = $r[0];
    return ct_adjRR($ciid, $r["StartDate"], $r["EndDate"], $r["TermDate"], $r["Quantity"]);
}

/**
 * This function adjust receiving record for cost item 
 * It operates on tblPCReceipts only, will throw string error when tblPCReceipts has error
 * 
 * @param int $ciid
 * @param string $startdate yyyy-mm-dd
 * @param string $enddate yyyy-mm-dd
 * @param string $termdate yyyy-mm-dd
 * @param int $maxquantity
 * @return string
 */
function ct_adjRR($ciid, $startdate, $enddate, $termdate, $maxquantity) {
    global $insightDBLink;
    global $insightPDOConn;

    $stmt = $insightPDOConn->prepare("SELECT ID, DateFrom, DateTo, ReceiveQty FROM tblPCReceipts WHERE CostItemID = :ciid order by DateFrom");
    $stmt->execute([':ciid'=>$ciid]);
    $actualrecv = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //$actualrecv = cc_getQueryResult ("SELECT ID, DateFrom, DateTo, ReceiveQty FROM tblPCReceipts WHERE CostItemID = $ciid order by DateFrom");
    if (empty($actualrecv)) {
       return "Receiving records are not present.";
    }
    if ($termdate == null || $enddate === $termdate) {
        $edate = $enddate;
        $expectedrecv = ct_genFullRR($startdate, $enddate, $maxquantity);
    } else {
        $edate = $termdate;
        $expectedrecv = ct_genEarlyTermRR($startdate, $termdate, $maxquantity);
    }
    if ($termdate >= $startdate && empty($expectedrecv)) {
        return "Receiving date range out of cost item start/end dates!";
    }
	$message = "";
	$actual_expect_flag = false;
	$firstactualrecvdate = null;
    for ($recvl = 0; $recvl < (is_countable($expectedrecv) ? count($expectedrecv) : 0); $recvl++){
		if ($recv1 == 0)
			$firstactualrecvdate = $actualrecv[$recvl]["DateFrom"];
        if (!array_key_exists($recvl, $actualrecv)) {
           $message = "Receiving date range out of cost item start/end dates,";
		   break;
        }
        $actual = $actualrecv[$recvl];
        if ( $actualrecv[$recvl]["DateFrom"] !== $expectedrecv[$recvl]["DateFrom"] ) {
            // echo $actualrecv[$recvl]["DateFrom"];
            $message = "Receiving date range out of cost item start/end dates_";
			$actual_expect_flag = true;
			break;
        }
    }
	if ($message != "") {
		if ($actual_expect_flag) {
			$stmt = $insightPDOConn->prepare("SELECT DATE_ADD(MAX(DateTo), INTERVAL 1 DAY) SpecialDate FROM tblPCCostItem C, tblPCReceipts R, tblISMatchReceipt MR WHERE C.PrevID = R.CostItemID AND R.ID = MR.ReceiptID AND C.ID = :ciid");
			$stmt->execute([':ciid'=>$ciid]);
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
			if (empty($result))
				return $message."!";
			$special_date = $result[0]["SpecialDate"];
			if ($special_date == null)
				return $message."*";
			if ($special_date < $firstactualrecvdate)
				return $message.",";
			if ($special_date > $firstactualrecvdate)
				return $message."_";
			$stmt2 = $insightPDOConn->prepare("SELECT ID, StartDate FROM tblPCCostItem WHERE ID IN (SELECT PrevID FROM tblPCCostItem WHERE ID = :ciid)");
			$stmt2->execute([':ciid'=>$ciid]);
			$result2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
			if (empty($result2))
				return $message."@";
			$prev_id = $result2[0]["ID"];
			$prev_start_date = $result2[0]["StartDate"];
			$check_msg = cc_checkPaidBeyond($prev_id, $prev_start_date, $termdate);
			if ($check_msg != "Cost Item not paid beyond. OK to terminate.")
				return $check_msg."!";
		}
		else {
			return $message;
		}
	}
    $open = $maxquantity;
if (!$actual_expect_flag) {
    for ($recvl = 0; $recvl < (is_countable($expectedrecv) ? count($expectedrecv) : 0); $recvl++){
          // echo $receipt["DateFrom"];
          // echo "   --    ";
          // echo $expectedrecv[$count]["DateFrom"] ;
          // echo "\n";
        $dateto = $expectedrecv[$recvl]["DateTo"];
        $quantity = $expectedrecv[$recvl]["rate"];
        $receiptid = $actualrecv[$recvl]["ID"];
        
//        $stmt = $insightPDOConn->prepare("UPDATE tblPCReceipts SET DateTo = :dateto, ReceiveQty = :quantity, ConfirmFlag = 1 WHERE id = :receiptid LIMIT 1; ");
//        $stmt->execute([':dateto' => $dateto, ':quantity' => $quantity, ':receiptid' => $receiptid]);
    }
}
//    $stmt = $insightPDOConn->prepare("UPDATE tblPCReceipts SET ReceiveQty = 0 WHERE CostItemID = :ciid and DateFrom > :edate;");
    $stmt = $insightPDOConn->prepare("UPDATE tblPCReceipts SET ConfirmFlag = 0 WHERE CostItemID = :ciid and DateFrom > :edate;");
    $stmt->execute([':ciid' => $ciid, ':edate' => $edate]);
    //mysqli_query ($insightDBLink, "UPDATE tblPCReceipts SET ReceiveQty = 0 WHERE CostItemID = $ciid and DateFrom > '$edate';");
    return "adjust success";
}

function ct_genFullRR($startdate, $enddate, $open) {
    $recv = ct_genReceivingDate($startdate, $enddate);
    $recvT = is_countable($recv) ? count($recv) : 0;
    $lastR = $recvT - 1;
    // echo "lastR: $lastR <br/>";
    for ($r = 0; $r < $recvT; $r++) {
        $rate = $recv[$r]["rate"];
    //echo "before open: $open  ";
      if ($open > $rate && $r !== $lastR) {
          $open -= $rate;
      }
      else if ($r === $lastR) {
          $recv[$r]["rate"] = $open;
      }
      else {
          $recv[$r]["rate"] = ($open > 0)? $open:0;
          $open = 0;
      }
      // echo "$datefrom $dateto total months: $recvT recev: $r ". $recv[$r]["rate"]. " open: $open<br/>";
    }
    return $recv;
}

function ct_genReceivingDate($cistartdate, $cienddate) {
    $rv = [];
    $t = explode("-", (string) $cistartdate);
    $startday = $t[2];
    $startmonth = $t[1];
    $startyear = $t[0];
    $datefrom = mktime (0,0,0,$t[1],$t[2],$t[0]);
    $t = explode("-", (string) $cienddate);
    $endmonth = $t[1];
    $endyear = $t[0];
    $enddate  = mktime (0,0,0,$t[1],$t[2],$t[0]);
    
    
    $sd = $startday;
    $finish = 0;
    $countmonth = 0;
    
    while ($enddate >= $datefrom) {
      
        $curmonthend = mktime(0,0,0,date("m", $datefrom) + 1, 0, date("Y", $datefrom));
        if ($curmonthend > $enddate) {
            $dateto = $enddate;
        }
        else {
            $dateto = $curmonthend;
        }
        $noofdays = date("d", $dateto) - date("d", $datefrom) + 1;
        $daysinmonth = date("d", $curmonthend);
        $rate = $noofdays/$daysinmonth;
        // echo date ("Y-m-d", $datefrom);
        // echo " - ";
        // echo date ("Y-m-d", $dateto);
        // echo " $rate";
        // echo "\n";
        $rv[] = ["DateFrom" => date("Y-m-d", $datefrom), "DateTo" => date("Y-m-d", $dateto), "rate" => $rate];
        $datefrom = mktime(0,0,0,date("m", $datefrom) + 1, 1, date("Y", $datefrom));
        
    }
    return $rv;
}

function ct_genEarlyTermRR ($startdate, $termdate, $open) {
    $recv = ct_genReceivingDate($startdate, $termdate);
    $recvT = is_countable($recv) ? count($recv) : 0;
    for ($r = 0; $r < $recvT; $r++) {
        $rate = $recv[$r]["rate"];
        if ($open > $rate) {
            $open -= $rate;
        } else {
            $recv[$r]["rate"] = ($open > 0)? $open:0;
            $open = 0;
        }
    }
    return $recv;
}

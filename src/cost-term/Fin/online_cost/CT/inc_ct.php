<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");
include_once("common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once($insight_helper_path . "/db_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once("functions_ct.php");
global $logger;

global $insightDBLink;

if (!isset($ID)) {
	$ID = _request_function('ID');
}

$action = _request_function('action');
$EPI_DB_NAME = _request_function('EPI_DB_NAME');
$glac = _request_function('glac');
$gl = _request_function('gl');
$BRBudget_ID = _request_function('BRBudget_ID');
$TarTermDate_year = _request_function('TarTermDate_year');
$CostItem = _request_function('CostItem');
$StopDate = _request_function('StopDate');
$TermDate = _request_function('TermDate');
$err_upload = _request_function('err_upload');

$POIssueYear = _request_function('POIssueYear');
$POIssueMon = _request_function('POIssueMon');
$POIssueDay = _request_function('POIssueDay');
$PoNum = _request_function('xxPoNumx');
$LisPONum = _request_function('LisPONum');
$TermYear = _request_function('TermYear');
$TermMon = _request_function('TermMon');
$TermDay = _request_function('TermDay');
$StopYear = _request_function('StopYear');
$StopMon = _request_function('StopMon');
$StopDay = _request_function('StopDay');
$NewPO = _request_function('NewPO');
$RequireForm = _request_function('RequireForm');
$RequireForm = ($RequireForm === "0" || $RequireForm === "1" || $RequireForm === 0 || $RequireForm === 1) ? $RequireForm : null;

// var_dump($_POST);
if ($_POST) {
	foreach ( $_POST as $key => $value ) {
		${$key} = $value;
	}
}

if (($NewPO === "0" || $NewPO === 0) && (is_null($RequireForm) || $RequireForm === "0" || $RequireForm === 0))
	$Buyer = "";

$showalert = "";
$timestamp = time ();
$date_format = date ( "Y-m-d H:i:s", time () );
$ServEndDate = strtotime ( "01 Jan 2009" );
$sendevent [] = null;
$sendstatus = null;
$pge_popselect = "PopSelect.php";
$pge_respone = "respone.php";

$logger->debug("action=$action");

$requester_same_region = true;
$processor_same_region = false;


if ($ID) {
	$costTermObj = getTblPCTermReq ( $ID );
	$role = getRoleSequenceActionUser ( $ID );
	$requester_same_region = ($role['Role']['1'] ?? "") == $PHP_AUTH_USER || isRequesterSameGroupAsLoggedInUser($ID, $PHP_AUTH_USER);		//PCC
	$processor_same_region = ($role['Role']['4'] ?? "") == $PHP_AUTH_USER || isProcessorSameGroupAsLoggedInUser($ID, $PHP_AUTH_USER);		//PCB
}

#REGION if (action)
if ($action) {
	if ($NewPO == 0) {
		$hidtotal = 0;
		$hidtotal_usd = 0;
		$BudgetAppvFlag = 1;
		$Ccy = "";
		$ExRate_USD = 0;
		$Description = "";
		$UnitOfMeasure = "";
		$UnitPrice = 0;
		$Qty = 0;
		$BillingPeriod = '99';
	}
	$SaveTarTermDate = ""; //var init
	if ($CostItem)
		$CostItem = substr ( $CostItem, 2 );
	else
		$CostItem = '';
		
		if ($TarTermDate_year && $TarTermDate_month && $TarTermDate_day) {
		$SaveTarTermDate = $TarTermDate_year . "-" . $TarTermDate_month . "-" . $TarTermDate_day;
	}
	
	if ($BRBudget_ID != '') {
		$BRBudget_ID = intval ( substr ( $BRBudget_ID, 3 ) );
	}
	
	$unformatGL = unformatAccCode ( $gl );
	
	if ($mode == "new") {
		$ID = saveNewCostTermRequest ( $hidtotal, $hidtotal_usd, $CostItem, $SaveTarTermDate, $EarlyTermFlag, $Confirmed, $NewPO, $RequireForm, $BudgetAppvFlag, $InternalPOFlag, $Ccy, $ExRate_USD, $Description, $UnitOfMeasure, $UnitPrice, $Qty, $BillingPeriod, $PHP_AUTH_USER, $date_format, $optPOLoc, $optShipToLoc, $shipto_addr1, $shipto_addr2, $shipto_addr3, $shipto_addr4, $shipto_addr5, $shipto_name, $unformatGL, $VenderContact, $BRBudget_ID, $Requester, $Buyer, $Approver, $action );
		
		$showalert = "The Form is created and saved! (" . _TRID ( $ID ) . ")\\n";
	} else if ($mode == 'edit' && $ID) {
		updateCostTermRequest ( $hidtotal, $hidtotal_usd, $CostItem, $SaveTarTermDate, $EarlyTermFlag, $Confirmed, $NewPO, $RequireForm, $BudgetAppvFlag, $InternalPOFlag, $Ccy, $ExRate_USD, $Description, $UnitOfMeasure, $UnitPrice, $Qty, $BillingPeriod, $PHP_AUTH_USER, $date_format, $optPOLoc, $optShipToLoc, $shipto_addr1, $shipto_addr2, $shipto_addr3, $shipto_addr4, $shipto_addr5, $shipto_name, $unformatGL, $VenderContact, $BRBudget_ID, $ID, $Requester, $Buyer, $Approver );
	} else if ($mode == 'view') {
		updateCostTermRequestViewMode ( $POIssueYear, $POIssueMon, $POIssueDay, $PoNum, $LisPONum, $TermYear, $TermMon, $TermDay, $StopYear, $StopMon, $StopDay, $ID );
	}
	
	if (in_array ( $mode, ["new", "edit", "view"] )) {
		$logger->debug("mode=$mode");
		$maxFilenameLength = 190;
		for($i = 0; $i < $rows_1; $i ++) {
			if (($EventType [$i] ?? "") && (($_FILES ["userfile"] ["name"] [$i] ?? "") || ($EventDetails [$i] ?? ""))) {
				$fname = null;
				if ($_FILES ["userfile"] ["name"] [$i]) {
					$fname = $_FILES ["userfile"] ["name"] [$i];
					$logger->debug("Original File : $fname");
					$info = pathinfo($fname);
					$name = $info['filename']; // "this-is-a-very-long-filename..."
					$ext = isset($info['extension']) ? '.' . $info['extension'] : '';
					if (strlen($fname) >= $maxFilenameLength) {
						$allowedNameLength = $maxFilenameLength - strlen($ext);
						if (mb_strlen($name) > $allowedNameLength) {
							// Hard cut
							$name = mb_substr($name, 0, $allowedNameLength);
						}
						// Recombine them
						$fname = $name . $ext;
						$logger->debug("New File : $fname");
					}
					$filename_without_ext = basename($fname, ".$ext");
					$newfilename = str_replace($filename_without_ext, MD5(microtime()), $fname) . $ext;  // generate a random long random string to rename the file name
					$logger->debug("New upload file name : $fname");
//					if (strlen ( $_FILES ["userfile"] ["name"] [$i] ) <= 195) {
						$dir = "/ct_uploadDoc/" . _TRID ( $ID ) . "/";
						if (MakeDirectory ( $dir, 0777 )) {
//							$fname = $_FILES ["userfile"] ["name"] [$i];
//							while ( file_exists ( stripslashes ( $dir . $fname ) ) ) {
//								$newfilename = explode ( ".", $fname );
//								if (strpos ( $newfilename [count ( $newfilename ) - 2], "_" )) {
//									$newfilename2 = explode ( "_", $newfilename [count ( $newfilename ) - 2] );
//									$newfilename2 [count ( $newfilename2 ) - 1] = floor ( $newfilename2 [count ( $newfilename2 ) - 1] ) + 1;
//									$newfilename [count ( $newfilename ) - 2] = implode ( "_", $newfilename2 );
//								} else {
//									$newfilename [count ( $newfilename ) - 2] = $newfilename [count ( $newfilename ) - 2] . "_1";
//								}
//								$fname = implode ( ".", $newfilename );
//							}
//							if ($fname != $_FILES ['userfile'] ["name"] [$i])
//								$showalert .= "The filename is changed to " . $fname . "\\n";
							if (! copy ( $_FILES ['userfile'] ["tmp_name"] [$i], stripslashes ( $dir . $newfilename ) )) {
								$showalert .= "Cannot upload file!\\n";
								$err_upload = true;
							}
						} else {
							$showalert .= "Cannot upload file!\\n";
							$err_upload = true;
						}
//					} else {
//						$showalert .= "Filename too long, cannot upload file!\\n";
//						$err_upload = true;
//					}
				}
				if (! $err_upload) {
					// mysqli_query ( $insightDBLink, "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment) VALUES ('TermHeader', '$ID', '$date_format', '$PHP_AUTH_USER', '$EventType[$i]', null, '$EventDetails[$i]', '$fname')" );
//					insertIntoTblPCEventLog ( 'TermHeader', $ID, $date_format, $PHP_AUTH_USER, $EventType [$i], null, $EventDetails [$i], $fname );
					insertIntoTblPCEventLog ( 'TermHeader', $ID, $date_format, $PHP_AUTH_USER, $EventType [$i], null, $EventDetails [$i], addslashes($fname), $newfilename );
					if ($EventType [$i] == "SIGNEDFORM" && $costTermObj ["CurrentStep"] == 4 && $processor_same_region)
						SendSignedDisconnectFormEmail($ID);
					$sendevent [$i] = true;
				}
			} else
				$sendevent [$i] = false;
		}
	}
	
	// XXX: get the cost term req that has been updated from above block.
	$costTermObj = getTblPCTermReq ( $ID );
	$newStep = getSteps ( ($costTermObj ["CurrentStep"] ?? ""), ($costTermObj['POFlag'] ?? ""), ($costTermObj['NoticeFlag'] ?? ""));
	$CostItem = $costTermObj ["PrevCostItemID"] ?? "";
	
	// Task 16089 system automatic update of processor name to the processor who has made the last process/deny/hold action 
	updateActFlowActionUser(($costTermObj ["CurrentStep"] ?? ""), $action, $PHP_AUTH_USER, $ID);
	// END 16089
	// echo "<script type='text/javascript'>alert(".$newStep [$action].");</script>";
	$logger->debug("action = $action, NewPO = ".($costTermObj['POFlag'] ?? ""));
	if (isset($newStep [$action])) {
		
		if ($TermYear && $TermMon && $TermDay)
			$TermDate = $TermYear . '-' . str_pad($TermMon, 2, "0", STR_PAD_LEFT) . '-' . str_pad($TermDay, 2, "0", STR_PAD_LEFT);
		if ($StopYear && $StopMon && $StopDay)
			$StopDate = $StopYear . '-' . str_pad($StopMon, 2, "0", STR_PAD_LEFT) . '-' . str_pad($StopDay, 2, "0", STR_PAD_LEFT);
		$costItemArr = getTblPCCostItem ( $CostItem );
		
		if ($newStep [$action] == 2) {
			submitCostTermRequest ( $costTermObj, $EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD, $EPI_DB_NAME, $glac );
		}
		
		// NEW LOGIC cancel/denied
		if ($newStep [$action] == 6 || $newStep [$action] == 7 ) {
			cancelCostTermRequest ( $costTermObj );
		}
		// if CT without budget is denyed in confirm
		if ($newStep [$action] == 7 && $costTermObj['POFlag'] == 0 && $costTermObj ["CurrentStep"] == 11) {
			voidCostTermRequest($costTermObj);
		}
				
		if ($newStep[$action] == 12) {
			voidCostTermRequest($costTermObj);		
		}
		// NEW LOGIC confirm
		if ($newStep [$action] == 11) {
			$errorMsg = confirmCostTermRequest ( $PHP_AUTH_USER, $handshake, $action, $costTermObj, $costItemArr, $TermDate, $StopDate );
			if ($errorMsg) {
				echo "<center>Error! $errorMsg.<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				exit();
			}
		}

		if ($newStep [$action] == 1 && $costTermObj ["CurrentStep"] == 11) {
			$logger->info("ready to unconfirmCostTermRequest");
			unconfirmCostTermRequest($PHP_AUTH_USER, $costTermObj, $costItemArr);
		}

		$BudgetID = $costTermObj ["BudgetID"] ?? "";
		
		if ($newStep [$action] == 4 && $costTermObj['NoticeFlag'] == 1) {
			SendNotificationEmail($ID);
		}
		
		if ($newStep [$action] == 5 && $costTermObj['POFlag'] == 1) {
			$logger->info("new step 5 with POFlag 1");
			$sql = "SELECT * FROM tblPCActFlow WHERE LevelInd = 'TRReq' AND Sequence = 1 AND ReferenceID = $ID";
			$result = getQueryResult($sql);			
			$ct_requester = $result [0]["ActionUser"] ?? "";
			
			mysqli_query ( $insightDBLink, "INSERT INTO tblPCCostItem (TermReqID,BudgetItemID, SignedCo,PrevID,VendorType,VendorCode,SRNum,ProjectNum,CostType,CostCat,CostSubcat,Nomenclate,ReachCost,POFlag,PONum,POLineNum,LISPONum,PODate,VendorContact,ItemCode,Description,UOM,Currency,UnitCost,Quantity,USDAmount,EvergreenFlag,BillingPeriod,TermNoticeDay,StartDate,EndDate,PopID,AendAddr,BendAddr,GLCode,CCC,WONum,ItemStatus,OccupyFlag,RequestUser,CreateUser,CreateDate,LastUpdUser,LastUpdDate) 
				SELECT  tblPCTermReq.ID,tblPCCostItem.BudgetItemID,tblPCCostItem.SignedCo,tblPCTermReq.PrevCostItemID,tblPCCostItem.VendorType,tblPCCostItem.VendorCode,tblPCCostItem.SRNum,tblPCCostItem.ProjectNum,tblPCCostItem.CostType,tblPCCostItem.CostCat,tblPCCostItem.CostSubcat,tblPCCostItem.Nomenclate,tblPCCostItem.ReachCost,tblPCTermReq.POFlag,tblPCTermReq.PONum,1,tblPCTermReq.LISPONum,tblPCTermReq.PODate,tblPCTermReq.VendorName,'NRC',tblPCTermReq.Description,tblPCTermReq.UOM,tblPCTermReq.Currency,tblPCTermReq.UnitCost,tblPCTermReq.Quantity,round(round(tblPCTermReq.Quantity*tblPCTermReq.UnitCost,2)*tblPCTermReq.ExRate_USD,2),tblPCCostItem.EvergreenFlag,tblPCTermReq.BillingPeriod,tblPCCostItem.TermNoticeDay,tblPCTermReq.TargetTermDate,tblPCTermReq.EndDate,tblPCCostItem.PopID,tblPCCostItem.AendAddr,tblPCCostItem.BendAddr,tblPCTermReq.GLCode,tblPCCostItem.CCC,tblPCCostItem.WONum,'Ordered','0','" . $ct_requester . "','" . $PHP_AUTH_USER . "',tblPCTermReq.CreateDate,'" . $PHP_AUTH_USER . "',tblPCTermReq.LastUpdDate
				FROM tblPCTermReq LEFT OUTER JOIN tblPCCostItem ON PrevCostItemID = tblPCCostItem.ID WHERE tblPCTermReq.ID = '$ID'" );
		}
		$sqlInsertEventLog = "INSERT INTO tblPCEventLog ( LevelInd , ReferenceID , LogDate , LogUser , DocType, Action , Description , Attachment )
					VALUES ('TermHeader', '$ID', '$date_format', '$PHP_AUTH_USER', 'STATUS', '$action', '$action', NULL)";
		mysqli_query ( $insightDBLink, $sqlInsertEventLog );
		
		/** update the cost term request current step and log the update **/
		$sql = $action == 'Submit' ? " , RequestDate = '$date_format'" : "";
		$sqlUpdateCostTermReq = "UPDATE tblPCTermReq SET CurrentStep = $newStep[$action] $sql WHERE ID = '$ID'";
		mysqli_query ( $insightDBLink, $sqlUpdateCostTermReq );
		
		/**======== Auto Confirm CT =========== The user is now insight ================**/
		if ($newStep [$action] == 5 && $costTermObj["AutoConfirmedFlag"] == 1) {
			$logger->info("new step 5 with AutoConfirmedFlag 1");
			$prevAction = $action;
			$action = 'Confirm';
			$TermDate = $costTermObj["TargetTermDate"] ?? "";
			$StopDate = $costTermObj["TargetTermDate"] ?? "";
			// var_dump($costTermObj);
			// echo "====$TermDate===$costTermObj[TargetTermDate]===";
			$errorMsg = confirmCostTermRequest ( 'insight', $handshake, $action, $costTermObj, $costItemArr, $TermDate, $StopDate );
			if ($errorMsg == '') {
				$sqlUpdateCostTermReq = "UPDATE tblPCTermReq SET CurrentStep = $newStep[$action] $sql WHERE ID = '$ID'";
				mysqli_query ( $insightDBLink, $sqlUpdateCostTermReq );
				$sqlInsertEventLog = "INSERT INTO tblPCEventLog ( LevelInd , ReferenceID , LogDate , LogUser , DocType, Action , Description , Attachment )
					VALUES ('TermHeader', '$ID', '$date_format', 'insight', 'STATUS', '$action', '$action', NULL)";
				mysqli_query ( $insightDBLink, $sqlInsertEventLog );
			}
			else {
				$action = $prevAction; global $EventType; global $EventDetails;
				$subject = "Rejected auto-confirmation Cost Termination Request : "._TRID($ID);
				$firstLine = "Cost Termination Request "._TRID($ID)." cannot be Confirmed.\r\n\n";
				$lastLine = "Reject Reason : $errorMsg\r\n\nThis is rejected automatically.\r\n\n";
				$sqlInsertEventLog = "INSERT INTO tblPCEventLog ( LevelInd , ReferenceID , LogDate , LogUser , DocType, Action , Description , Attachment )
					VALUES ('TermHeader', '$ID', NOW(), 'insight', 'MISC', 'Confirm error', '$errorMsg', NULL)";
				mysqli_query ( $insightDBLink, $sqlInsertEventLog );
				SendEmail ( "Status", $ID, $newStep [$action], $action, $EventType ?? "", $EventDetails ?? "", "", $subject, $firstLine, $lastLine );
			}
		}
		/**=========Auto Confirm CT ==============**/
		
		$sqlDeleteActFlow = "Delete from tblPCActFlow WHERE LevelInd = 'TRReq' AND ReferenceID = '$ID' and Sequence in (7,8,9,10)";
		mysqli_query ( $insightDBLink, $sqlDeleteActFlow );
		
		reCalculateBR ( $BudgetID );
		cc_updateOccupyFlag($CostItem);
		
		$sendstatus = true;
		global $EventType; global $EventDetails;
		SendEmail ( "Status", $ID, $newStep[$action], $action, $EventType, $EventDetails, "" );
	}
	
	#REGION task 22315: Allow processor to amend actual termination date if the CT status is confirmed.
	// $currentStep = $costTermObj ["CurrentStep"];	
	// $roles = getRoleSequenceActionUser ( $ID );
	// $processor = $roles ['Role'] ['2'];
	
	// if (! $processor) {
		// $processor = $roles ['Role'] ['4'];
	// }
	
	// if ($action == "Save" && $currentStep == '11' && $requester_same_region && $costItemArr["ItemCode"] == 'MRC') {
		// calculateReceivingRecords( $ID, $CostItem , $PHP_AUTH_USER, $date_format,
					// $TermYear, $TermMon , $TermDay,
					// $StopYear, $StopMon , $StopDay );
	// }
	#ENDREGION task 22315
	
	if (isset ( $Buyer ) && $action == 'Save')
		mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$Buyer' WHERE LevelInd = 'TRReq' AND Role = 'Buyer' AND ReferenceID = '$ID'" );
	if (isset ( $Approver ) && $action == 'Save')
		mysqli_query ( $insightDBLink, "UPDATE tblPCActFlow SET ActionUser = '$Approver' WHERE LevelInd = 'TRReq' AND Role = 'Approver' AND ReferenceID = '$ID'" );
}
#ENDREGION if (action)

function getFileLoc($ID, $attachment, $originalFile) {
	global $insight_root;
	$open_file_url = $insight_root.'/pctCommon/open_file.php';
	if (isset($originalFile)) {
		$file_hash = hash_file_name('encode', "/ct_uploadDoc/"._TRID($ID)."/".$originalFile);
		$encoded_original = rawurlencode(rawurlencode($attachment));
		return $open_file_url."?preview=0&hash=".$file_hash."&originalFile=".$encoded_original;
	}
	else {
		$file_hash = hash_file_name('encode', "/ct_uploadDoc/"._TRID($ID)."/".$attachment);
		return $open_file_url."?preview=0&hash=".$file_hash;
	}
}


<?php

include_once 'functions.php';
include_once("IsHandshakeHandler.php");
include_once("UnlockGroupHandler.php");
use IsHandshakeHandler as isHandshakeHandler;
use UnlockGroupHandler as unlockGroupHandler;

$fcn = $_REQUEST['fcn'] ?? "";
if (is_callable ($fcn)) {
	call_user_func ($fcn);
}

function fixAfterTheFactPrAttachment() {
	global $insightDBLink;
	$PRID_FROM = $_REQUEST["PRID_FROM"] ?? "";
	$PRID_TO = $_REQUEST["PRID_TO"] ?? "";
	$content = "START_TIME: [".date('Y-m-d H:i:s')."], PRID_FROM: [$PRID_FROM], PRID_TO: [$PRID_TO]";
	if ($PRID_FROM != "" && $PRID_TO != "") {
		$sql0 = "SELECT H.ID PRID, D.ID PRLINEID, H.SourceID ISID, IL.ID ISLINEID FROM tblPCReqHeader H, tblPCReqDetail D, tblISInvLine IL WHERE H.ID = D.ReqID AND H.SourceID = IL.InvoiceID AND D.ID = IL.PRLineID AND H.ID >= $PRID_FROM AND H.ID <= $PRID_TO";
		$query0 = mysqli_query($insightDBLink, $sql0);
		while ($row0 = mysqli_fetch_array($query0)) {
			$PRID = $row0["PRID"];
			$PRLINEID = $row0["PRLINEID"];
			$ISID = $row0["ISID"];
			$ISLINEID = $row0["ISLINEID"];
			$sql3 = "SELECT Attachment FROM tblPCEventLog WHERE LevelInd = 'ReqHeader' AND ReferenceID = '$PRID' AND DocType = 'QUOTATION'";
			$query3 = mysqli_query($insightDBLink, $sql3);
			if ($row3 = mysqli_fetch_array($query3)) {
				$RealAttachmentPath = "/".$row3["Attachment"];
				$description = "N/A";
				if (!file_exists($RealAttachmentPath)) {
					copyISFileToPR($ISID, $PRID, substr($RealAttachmentPath,0,strrpos($RealAttachmentPath,"/")+1));
					$description = "copied successfully to ".$RealAttachmentPath;
				}
				else
					$description = "file already exists ".$RealAttachmentPath;
			}
			else
				$description = "PR attachment event log record not found";
			$log = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Original_file) VALUES ('IS_SUPPORT', '$ISLINEID', NOW(), 'SYSTEM', 'fixAfterTheFactPrAttachment', 'PRID:$PRID,PRLINEID:$PRLINEID,ISID:$ISID,ISLINEID:$ISLINEID', '$description', NULL, NULL)";
			mysqli_query($insightDBLink, $log);
		}
	}
	echo "<html><body><h1>fixAfterTheFactPrAttachment - $content, END_TIME: [".date('Y-m-d H:i:s')."]</h1></body></html>";
}

function listFilesInFolder () {
	$directory = $_REQUEST["directory"] ?? "";
	if ($directory != "") {
		echo "directory - ".$directory."<br>";
		$it = new RecursiveDirectoryIterator("$directory");
		foreach(new RecursiveIteratorIterator($it) as $file)
			echo $file."<br>";
	}
	else
		echo "<html><body><h1>listFilesInFolder - missing directory</h1></body></html>";
}

// for incorrect apinpchg, apinpcdt data, need UI reHandshake later
function revertStatusAwaitingFinVerification () {
	global $insightDBLink;
	global $PHP_AUTH_USER;
	$ISID = $_REQUEST["ISID"] ?? "";
	$NEXT_PAYMENT_SEQ = $_REQUEST["NEXT_PAYMENT_SEQ"] ?? "";
	if ($ISID != "") {
		$sql = "SELECT I.ID, I.InvoiceStatus, I.InvCurrentStep, COUNT(*) LineCount FROM tblISInvoice I, tblISInvLine IL WHERE I.ID = IL.InvoiceID AND I.ID = $ISID GROUP BY IL.InvoiceID";
		$query = mysqli_query($insightDBLink, $sql);
		if ($row = mysqli_fetch_array($query)) {
			$InvoiceStatus = $row["InvoiceStatus"];
			$InvCurrentStep = $row["InvCurrentStep"];
			$LineCount = $row["LineCount"];
			$fullName = "";
			$sqlName = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email FROM tblStaffInfo WHERE LoginName = 'insight'";
			$queryName = mysqli_query($insightDBLink, $sqlName);
			if ($rowName = mysqli_fetch_array($queryName)) {
				$nameFirst = $rowName["StaffNameFirst"];
				$nameLast = $rowName["StaffNameLast"];
				$nickName = $rowName["StaffNickname"];
				if ($nameLast != "")
					$fullName = $nameLast.", ".$nameFirst;
				if ($nickName != "")
					$fullName = $fullName.", ".$nickName;
			}
			$updateQuery1 = "UPDATE tblISInvoice SET InvoiceStatus = 'Awaiting Fin. Verification', InvCurrentStep = 10 WHERE ID = $ISID";
			if ($NEXT_PAYMENT_SEQ != "")
				$updateQuery1 = "UPDATE tblISInvoice SET InvoiceStatus = 'Awaiting Fin. Verification', InvCurrentStep = 10, NextPaymentSeq = $NEXT_PAYMENT_SEQ WHERE ID = $ISID";
			mysqli_query($insightDBLink, $updateQuery1);
//			$updateQuery2 = "UPDATE tblISInvLine SET CurrentStep = 10 WHERE CurrentStep > 10 AND InvoiceID = $ISID";
			$updateQuery2 = "UPDATE tblISInvoice I, tblISInvLine IL SET IL.CurrentStep = 10 WHERE I.ID = IL.InvoiceID AND ((I.NextPaymentSeq > 1 AND IL.CurrentStep = 11) OR (I.NextPaymentSeq = 1 AND IL.CurrentStep > 10)) AND I.ID = $ISID";
			mysqli_query($insightDBLink, $updateQuery2);
			$updateQuery3 = "UPDATE tblISInvoice I, tblISInvLine IL, tblISMatchCI M, tblISVoucher V SET M.VoucherID = 0 WHERE I.ID = IL.InvoiceID AND IL.ID = M.InvLineID AND M.VoucherID = V.ID AND I.ID = V.InvoiceID AND I.NextPaymentSeq = V.PaymentSeq AND I.NextPaymentSeq > 1 AND I.ID = $ISID";
			mysqli_query($insightDBLink, $updateQuery3);
			$insertLog = "INSERT INTO tblPCEventLog SET LevelInd = 'ISInv', ReferenceID = '$ISID', LogDate=NOW(), LogUser = '$PHP_AUTH_USER', DocType = 'STATUS', Action = 'update', Description = 'status changed from $InvoiceStatus to Awaiting Fin. Verification by $fullName'";
			mysqli_query($insightDBLink, $insertLog);
			echo "revertStatusAwaitingFinVerification ISID - ".$ISID."<br>";
		}
	}
}

// for correct apinpchg, apinpcdt to reHandshake
function duplicateRecordsAndReHandshake () {
	global $insightDBLink;
	$ISID = $_REQUEST["ISID"] ?? "";
	$NEW_APPLY_DATE = $_REQUEST["NEW_APPLY_DATE"] ?? "";
	if ($ISID != "") {
		$sql1 = "SELECT G.IDENTIFIER FROM tblIS_apinpchg G WHERE G.ISID = $ISID ORDER BY ID DESC";
		$query1 = mysqli_query($insightDBLink, $sql1);
		if ($row1 = mysqli_fetch_array($query1)) {
			$identifier = $row1["IDENTIFIER"];
			$token = strtok($identifier, "-");
			$currentDatetime = date("YmdHis");
			$newIdentifier = $token."-".$currentDatetime;
			$insertChgSql = "INSERT INTO tblIS_apinpchg(ISID
				, IDENTIFIER
				, LastUpdUser
				, LastUpdDate
				, VOUCHER_ID
				, Trx_ctrl_num
				, Trx_type
				, Doc_ctrl_num
				, User_trx_type_code
				, Vend_order_num
				, Date_applied
				, Date_aging
				, Date_due
				, Date_doc
				, Date_entered
				, Date_received
				, Date_required
				, Date_discount
				, Posting_code
				, Vendor_code
				, Pay_to_code
				, Branch_code
				, Class_code
				, Terms_code
				, Tax_code
				, Location_code
				, Payment_code
				, Doc_desc
				, Pay_to_addr1
				, Pay_to_addr2
				, Pay_to_addr3
				, Pay_to_addr4
				, Pay_to_addr5
				, Pay_to_addr6
				, Attention_phone
				, Company_code
				, nat_cur_code
				, Rate_type_home
				, Rate_type_oper
				, Rate_home
				, Rate_oper
				, Org_id
				, apply_to_num
				, po_ctrl_num
				, ticket_num
				, date_recurring
				, approval_code
				, comment_code
				, fob_code
				, recurring_code
				, times_accrued
				, drop_ship_flag
				, hold_flag
				, add_cost_flag
				, approval_flag
				, recurring_flag
				, one_check_flag
				, amt_freight
				, amt_misc
				, amt_paid
				, amt_restock
				, amt_tax_included
				, frt_calc_tax
				, hold_desc
				, attention_name
				, intercompany_flag
				, cms_flag
				, batch_code
				, accrual_flag
				, posted_flag
				, one_time_vend_flag
				, amt_gross
				, amt_discount
				, amt_tax
				, amt_net
				, amt_due
				, user_id
				, next_serial_id
				, process_group_num
				, net_original_amt
			) SELECT ISID
				, '$newIdentifier'
				, LastUpdUser
				, NOW()
				, VOUCHER_ID
				, Trx_ctrl_num
				, Trx_type
				, Doc_ctrl_num
				, User_trx_type_code
				, Vend_order_num
				, ".($NEW_APPLY_DATE == "" ? "Date_applied" : "'$NEW_APPLY_DATE'")."
				, Date_aging
				, Date_due
				, Date_doc
				, Date_entered
				, Date_received
				, Date_required
				, Date_discount
				, Posting_code
				, Vendor_code
				, Pay_to_code
				, Branch_code
				, Class_code
				, Terms_code
				, Tax_code
				, Location_code
				, Payment_code
				, Doc_desc
				, Pay_to_addr1
				, Pay_to_addr2
				, Pay_to_addr3
				, Pay_to_addr4
				, Pay_to_addr5
				, Pay_to_addr6
				, Attention_phone
				, Company_code
				, nat_cur_code
				, Rate_type_home
				, Rate_type_oper
				, Rate_home
				, Rate_oper
				, Org_id
				, apply_to_num
				, po_ctrl_num
				, ticket_num
				, date_recurring
				, approval_code
				, comment_code
				, fob_code
				, recurring_code
				, times_accrued
				, drop_ship_flag
				, hold_flag
				, add_cost_flag
				, approval_flag
				, recurring_flag
				, one_check_flag
				, amt_freight
				, amt_misc
				, amt_paid
				, amt_restock
				, amt_tax_included
				, frt_calc_tax
				, hold_desc
				, attention_name
				, intercompany_flag
				, cms_flag
				, batch_code
				, accrual_flag
				, posted_flag
				, one_time_vend_flag
				, amt_gross
				, amt_discount
				, amt_tax
				, amt_net
				, amt_due
				, user_id
				, next_serial_id
				, process_group_num
				, net_original_amt
			FROM tblIS_apinpchg WHERE IDENTIFIER = '$identifier'";
			mysqli_query($insightDBLink, $insertChgSql);
//			while ($row2 = mysqli_fetch_array($query2)) {
//			}
//			$sql3 = "SELECT * FROM tblIS_apinpcdt T WHERE IDENTIFIER = '$identifier'";
//			while ($row3 = mysqli_fetch_array($query3)) {
//			}
			$insertCdtSql = "INSERT INTO tblIS_apinpcdt(ISID
				, IDENTIFIER
				, LastUpdUser
				, LastUpdDate
				, WONum
				, LineComment
				, MatchCostItemID
				, CapexFlag
				, Trx_ctrl_num
				, Trx_type
				, Sequence_id
				, Location_code
				, Item_Code
				, Qty_ordered
				, Qty_received
				, Tax_code
				, Po_ctrl_num
				, Unit_code
				, Unit_price
				, Date_entered
				, Gl_exp_acct
				, Line_desc
				, Po_orig_flag
				, Rec_company_code
				, Org_id
				, bulk_flag
				, qty_returned
				, qty_prev_returned
				, approval_code
				, return_code
				, code_1099
				, amt_discount
				, amt_freight
				, amt_tax
				, amt_misc
				, calc_tax
				, new_gl_exp_acct
				, rma_num
				, reference_code
				, new_reference_code
				, amt_nonrecoverable_tax
				, amt_tax_det
				, company_id
				, amt_extended
				, serial_id
				, new_rec_company_code
			) SELECT ISID
				, '$newIdentifier'
				, LastUpdUser
				, NOW()
				, WONum
				, LineComment
				, MatchCostItemID
				, CapexFlag
				, Trx_ctrl_num
				, Trx_type
				, Sequence_id
				, Location_code
				, Item_Code
				, Qty_ordered
				, Qty_received
				, Tax_code
				, Po_ctrl_num
				, Unit_code
				, Unit_price
				, Date_entered
				, Gl_exp_acct
				, Line_desc
				, Po_orig_flag
				, Rec_company_code
				, Org_id
				, bulk_flag
				, qty_returned
				, qty_prev_returned
				, approval_code
				, return_code
				, code_1099
				, amt_discount
				, amt_freight
				, amt_tax
				, amt_misc
				, calc_tax
				, new_gl_exp_acct
				, rma_num
				, reference_code
				, new_reference_code
				, amt_nonrecoverable_tax
				, amt_tax_det
				, company_id
				, amt_extended
				, serial_id
				, new_rec_company_code
			FROM tblIS_apinpcdt WHERE IDENTIFIER = '$identifier'";
			mysqli_query($insightDBLink, $insertCdtSql);
			try {
				$epicorCloudIsHandshakeHandler = new isHandshakeHandler($ISID);
				$epicorCloudIsHandshakeHandler->run();
			}
			catch (Exception $e) {
				$sqlEx = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
				VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Exception in handshaking to Epicor. [".$e->getMessage()."]')";
				mysqli_query($insightDBLink, $sqlEx);
				echo "duplicateRecordsAndReHandshake ISID - ".$ISID." failed [".$e->getMessage()."]<br>";
			}
			echo "duplicateRecordsAndReHandshake ISID - ".$ISID."<br>";
		}
	}
}

// for batch job mode to early handshake
function handshake () {
	global $insightDBLink;
	$ISID = $_REQUEST["ISID"] ?? "";
	if ($ISID != "") {
		try {
			$epicorCloudIsHandshakeHandler = new isHandshakeHandler($ISID);
			$epicorCloudIsHandshakeHandler->run();
		}
		catch (Exception $e) {
			$sqlEx = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
			VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Exception in handshaking to Epicor. [".$e->getMessage()."]')";
			mysqli_query($insightDBLink, $sqlEx);
			echo "handshake ISID - ".$ISID." failed [".$e->getMessage()."]<br>";
		}
	}
	echo "handshake ISID - ".$ISID."<br>";
}

function unlockGroup () {
	$COMPANY_ID = $_REQUEST["COMPANY_ID"] ?? "";
	$GROUP_ID = $_REQUEST["GROUP_ID"] ?? "";
	if ($COMPANY_ID != "" && $GROUP_ID != "") {
		try {
			$epicorCloudUnlockGroupHandler = new unlockGroupHandler($COMPANY_ID, $GROUP_ID);
			$epicorCloudUnlockGroupHandler->run();
		}
		catch (Exception $e) {
			$datrStr = date('mdHis');
			$sqlEx = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
			VALUES ('ISInv', '$datrStr', now(), 'insight', 'UNLOCK_GROUP', 'Unlock Group', 'Unlock Group Error ! Exception in unlocking group to Epicor. [".$e->getMessage()."]')";
			mysqli_query($insightDBLink, $sqlEx);
			echo "unlock group (company ID - ".$COMPANY_ID.", group ID - ".$GROUP_ID.") failed [".$e->getMessage()."]<br>";
		}
	}
	echo "unlock group company ID - ".$COMPANY_ID.", group ID - ".$GROUP_ID."<br>";
}

function configISInvGenericCode () {
	global $insightDBLink;
	$CONFIG_MODE = $_REQUEST["CONFIG_MODE"] ?? "";
	$CODE_TYPE = $_REQUEST["CODE_TYPE"] ?? "";
	$CODE_CAT = $_REQUEST["CODE_CAT"] ?? "";
	$CODE_SUBCAT = $_REQUEST["CODE_SUBCAT"] ?? "";
	$CODE_VALUE = $_REQUEST["CODE_VALUE"] ?? "";
	$DESCRIPTION = $_REQUEST["DESCRIPTION"] ?? "";
	$FILTER_CODE = $_REQUEST["FILTER_CODE"] ?? "";
	$SEQUENCE = $_REQUEST["SEQUENCE"] ?? "";
	$ACTIVE_FLAG = $_REQUEST["ACTIVE_FLAG"] ?? "";
	if ($CONFIG_MODE != "" && $CODE_TYPE != "" && $CODE_CAT != "" && $CODE_VALUE != "") {
		if ($CONFIG_MODE == "NEW") {
			$selectSql = "SELECT COUNT(*) ConfigCount FROM tblISInvGenericCode WHERE 1=1";
			if ($CODE_TYPE != "")
				$selectSql = $selectSql." AND CodeType = '$CODE_TYPE'";
			if ($CODE_CAT != "")
				$selectSql = $selectSql." AND CodeCat = '$CODE_CAT'";
			if ($CODE_SUBCAT != "")
				$selectSql = $selectSql." AND CodeSubcat = '$CODE_SUBCAT'";
			if ($CODE_VALUE != "")
				$selectSql = $selectSql." AND CodeValue = '$CODE_VALUE'";
			$querySelectSql = mysqli_query($insightDBLink, $selectSql);
			if ($rowSelectSql = mysqli_fetch_array($querySelectSql)) {
				$configCount = $rowSelectSql["ConfigCount"];
				if ($configCount == 0) {
					$insertSql = "INSERT INTO tblISInvGenericCode(CodeType, CodeCat, CodeSubcat, CodeValue, Description, FilterCode, Sequence, ActiveFlag) VALUES('$CODE_TYPE', '$CODE_CAT', ".($CODE_SUBCAT == "" ? "NULL" : "'".$CODE_SUBCAT."'").", '$CODE_VALUE', ".($DESCRIPTION == "" ? "NULL" : "'".$DESCRIPTION."'").", ".($FILTER_CODE == "" ? "NULL" : "'".$FILTER_CODE."'").", ".($SEQUENCE == "" ? "NULL" : $SEQUENCE).", ".($ACTIVE_FLAG == "" ? "NULL" : $ACTIVE_FLAG).")";
					mysqli_query($insightDBLink, $insertSql);
					echo "config ISInvGenericCode DONE<br>CONFIG_MODE - [".$CONFIG_MODE."]<br>CODE_TYPE - ".$CODE_TYPE."<br>CODE_CAT - ".$CODE_CAT."<br>CODE_SUBCAT - ".$CODE_SUBCAT."<br>CODE_VALUE - ".$CODE_VALUE."<br>DESCRIPTION - ".$DESCRIPTION."<br>FILTER_CODE - ".$FILTER_CODE."<br>SEQUENCE - ".$SEQUENCE."<br>ACTIVE_FLAG - ".$ACTIVE_FLAG."<br>";
				}
				else
					echo "config ISInvGenericCode CONFIG_MODE - [".$CONFIG_MODE."], CODE_TYPE - [".$CODE_TYPE."], CODE_CAT - [".$CODE_CAT."], CODE_SUBCAT - [".$CODE_SUBCAT."], CODE_VALUE - [".$CODE_VALUE."], DESCRIPTION - [".$DESCRIPTION."], FILTER_CODE - [".$FILTER_CODE."], SEQUENCE - [".$SEQUENCE."], ACTIVE_FLAG - [".$ACTIVE_FLAG."] EXISTING RECORD FOUND<br>";
			}
		}
		else if ($CONFIG_MODE == "EDIT") {
			$selectSql = "SELECT ID FROM tblISInvGenericCode WHERE 1=1";
			if ($CODE_TYPE != "")
				$selectSql = $selectSql." AND CodeType = '$CODE_TYPE'";
			if ($CODE_CAT != "")
				$selectSql = $selectSql." AND CodeCat = '$CODE_CAT'";
			if ($CODE_SUBCAT != "")
				$selectSql = $selectSql." AND CodeSubcat = '$CODE_SUBCAT'";
			if ($CODE_VALUE != "")
				$selectSql = $selectSql." AND CodeValue = '$CODE_VALUE'";
			$querySelectSql = mysqli_query($insightDBLink, $selectSql);
			if ($rowSelectSql = mysqli_fetch_array($querySelectSql)) {
				$id = $rowSelectSql["ID"];
				$updateSql = "UPDATE tblISInvGenericCode SET CodeType = '$CODE_TYPE', CodeCat = '$CODE_CAT'".($CODE_SUBCAT == "" ? "" : ", CodeSubcat = ".($CODE_SUBCAT == "NULL" ? "NULL" : "'$CODE_SUBCAT'")).", CodeValue = '$CODE_VALUE'".($DESCRIPTION == "" ? "" : ", Description = ".($DESCRIPTION == "NULL" ? "NULL" : "'$DESCRIPTION'")).($FILTER_CODE == "" ? "" : ", FilterCode = ".($FILTER_CODE == "NULL" ? "NULL" : "'$FILTER_CODE'")).($SEQUENCE == "" ? "" : ", Sequence = ".($SEQUENCE == "NULL" ? "NULL" : "$SEQUENCE")).($ACTIVE_FLAG == "" ? "" : ", ActiveFlag = ".($ACTIVE_FLAG == "NULL" ? "NULL" : "$ACTIVE_FLAG"))." WHERE ID = $id";
				mysqli_query($insightDBLink, $updateSql);
				echo "config ISInvGenericCode DONE<br>CONFIG_MODE - [".$CONFIG_MODE."]<br>CODE_TYPE - ".$CODE_TYPE."<br>CODE_CAT - ".$CODE_CAT."<br>CODE_SUBCAT - ".$CODE_SUBCAT."<br>CODE_VALUE - ".$CODE_VALUE."<br>DESCRIPTION - ".$DESCRIPTION."<br>FILTER_CODE - ".$FILTER_CODE."<br>SEQUENCE - ".$SEQUENCE."<br>ACTIVE_FLAG - ".$ACTIVE_FLAG."<br>";
			}
			else
				echo "config ISInvGenericCode CONFIG_MODE - [".$CONFIG_MODE."], CODE_TYPE - ".$CODE_TYPE.", CODE_CAT - ".$CODE_CAT.", CODE_SUBCAT - ".$CODE_SUBCAT.", CODE_VALUE - ".$CODE_VALUE.", DESCRIPTION - ".$DESCRIPTION.", FILTER_CODE - ".$FILTER_CODE.", SEQUENCE - ".$SEQUENCE.", ACTIVE_FLAG - ".$ACTIVE_FLAG." EXISTING RECORD NOT FOUND<br>";
		}
		else
			echo "config ISInvGenericCode CONFIG_MODE - [".$CONFIG_MODE."], CODE_TYPE - [".$CODE_TYPE."], CODE_CAT - [".$CODE_CAT."], CODE_VALUE - [".$CODE_VALUE."] INPUT MODE INVALID<br>";
	}
	else
		echo "config ISInvGenericCode CONFIG_MODE - [".$CONFIG_MODE."], CODE_TYPE - [".$CODE_TYPE."], CODE_CAT - [".$CODE_CAT."], CODE_VALUE - [".$CODE_VALUE."] INPUT INVALID<br>";
}

?>

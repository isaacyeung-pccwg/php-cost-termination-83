<?php 
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");
include_once 'AP_Handshake_v2.php';
global $PHP_AUTH_USER;
echo "<br>PHP_AUTH_USER: [".$PHP_AUTH_USER."]<br>";
$logUser = "insight";
if ($PHP_AUTH_USER)
	$logUser = $PHP_AUTH_USER;
echo "<br>logUser: [".$logUser."]<br>";
$Type = $_REQUEST["Type"] ?? "";
$NewISID = $_REQUEST["NewISID"] ?? "";
$SQL_CIS_I = "SELECT DISTINCT CIS.NewISID, CIS.InterCoServOrderType, I.InvoiceStatus, I.InvCurrentStep FROM tblInterCoServOrderCreateIS CIS, tblISInvoice I WHERE CIS.NewISID = I.ID AND CIS.ProcessState = ? AND I.InvCurrentStep = ?";
$paramTypes = "si";
$params = [];
$params[] = "AWAITING_FOR_MATCHIN";
$params[] = 10;
if ($Type != "") {
	$SQL_CIS_I = $SQL_CIS_I." AND CIS.InterCoServOrderType = ?";
	$paramTypes .= "s";
	if ($Type == "GroupC")
		$params[] = "TechCo-To-NetCo";
	else if ($Type == "GroupE")
		$params[] = "ServCo-To-TechCo";
	else if ($Type == "NetCo")
		$params[] = "NetCo-To-TechCo";
	else
		$params[] = "Others";
}
if ($NewISID != "") {
	$SQL_CIS_I = $SQL_CIS_I." AND CIS.NewISID = ?";
	$paramTypes .= "i";
	$params[] = $NewISID;
}
$CisIStmt = mysqli_prepare($insightDBLink, $SQL_CIS_I);
mysqli_stmt_bind_param ($CisIStmt, $paramTypes, ...$params);
mysqli_stmt_execute($CisIStmt);
$CisIResult = mysqli_stmt_get_result($CisIStmt);
while ($DBTrow_CIS_I = mysqli_fetch_row($CisIResult)) {
	$id_v2 = $DBTrow_CIS_I[0];
	echo "<br>ISID: ".$id_v2." already Awaiting Fin. Verification";
	$remark_v2 = "ISID: ".$id_v2." Awaiting Fin. Verification";
	$UpdateV2Sql = "UPDATE tblInterCoServOrderCreateIS SET ProcessState = 'AWAITING_FIN_VERIFY', ProcessRemark = ? WHERE NewISID = ? AND ProcessState = 'AWAITING_FOR_MATCHIN'";
	$UpdateV2Stmt = mysqli_prepare($insightDBLink, $UpdateV2Sql);
	mysqli_stmt_bind_param ($UpdateV2Stmt, "si", $remark_v2, $id_v2);
	mysqli_stmt_execute($UpdateV2Stmt);
	$UpdateV2Sql2 = "UPDATE tblInterCoInvcCreditRpt SET ISProcessState = 'AWAITING_FIN_VERIFY', ISProcessRemark = ? WHERE ISNo = ? AND ISProcessState = 'AWAITING_FOR_MATCHIN'";
	$UpdateV2Stmt2 = mysqli_prepare($insightDBLink, $UpdateV2Sql2);
	mysqli_stmt_bind_param ($UpdateV2Stmt2, "ss", $remark_v2, $id_v2);
	mysqli_stmt_execute($UpdateV2Stmt2);
}
$params[0] = "AWAITING_FIN_VERIFY";
$CisIStmt2 = mysqli_prepare($insightDBLink, $SQL_CIS_I);
mysqli_stmt_bind_param ($CisIStmt2, $paramTypes, ...$params);
mysqli_stmt_execute($CisIStmt2);
$CisIResult2 = mysqli_stmt_get_result($CisIStmt2);
while ($DBTrow_CIS_I_2 = mysqli_fetch_row($CisIResult2)) {
	$id = $DBTrow_CIS_I_2[0];
	$type = $DBTrow_CIS_I_2[1];
	$APHandshakeResult = "NotCall";
	$StatusSql = "SELECT InvoiceStatus, InvCurrentStep FROM tblISInvoice WHERE ID = ?";
	$StatusStmt = mysqli_prepare($insightDBLink, $StatusSql);
	mysqli_stmt_bind_param ($StatusStmt, "i", $id);
	mysqli_stmt_execute($StatusStmt);
	$StatusResult = mysqli_stmt_get_result($StatusStmt);
	$InvStep = "";
	if ($DBTrow = mysqli_fetch_row($StatusResult))
		$InvStep = $DBTrow[1];
	if ($InvStep == 10) {
		$newStep = 11;
		$newStatus = "Fin. Verified";
		$UpdateStatusSql1 = "UPDATE tblISInvLine SET CurrentStep = ? WHERE InvoiceID = ?";
		$UpdateStatusStmt1 = mysqli_prepare($insightDBLink, $UpdateStatusSql1);
		mysqli_stmt_bind_param ($UpdateStatusStmt1, "ii", $newStep, $id);
		mysqli_stmt_execute($UpdateStatusStmt1);
		$UpdateStatusSql2 = "UPDATE tblISInvoice SET InvoiceStatus = ?, InvCurrentStep = ? WHERE ID = ?";
		$UpdateStatusStmt2 = mysqli_prepare($insightDBLink, $UpdateStatusSql2);
		mysqli_stmt_bind_param ($UpdateStatusStmt2, "sii", $newStatus, $newStep, $id);
		mysqli_stmt_execute($UpdateStatusStmt2);
		$ChangeStatusSql1 = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Filter1, Hidden, Original_file) SELECT 'ISInvLine', ID, NOW(), '$logUser', 'STATUS', 'Verify', 'status changed from Awaiting Fin. Verification to Fin. Verified by Payment Processor', NULL, NULL, 0, NULL FROM tblISInvLine WHERE InvoiceID = ?";
		$ChangeStatusStmt1 = mysqli_prepare($insightDBLink, $ChangeStatusSql1);
		mysqli_stmt_bind_param ($ChangeStatusStmt1, "i", $id);
		mysqli_stmt_execute($ChangeStatusStmt1);
		$ChangeStatusSql2 = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Filter1, Hidden, Original_file) SELECT 'ISInv', ID, NOW(), '$logUser', 'STATUS', 'Verify', 'status changed from Awaiting Fin. Verification to Fin. Verified by Payment Processor', NULL, NULL, 0, NULL FROM tblISInvoice WHERE ID = ?";
		$ChangeStatusStmt2 = mysqli_prepare($insightDBLink, $ChangeStatusSql2);
		mysqli_stmt_bind_param ($ChangeStatusStmt2, "i", $id);
		mysqli_stmt_execute($ChangeStatusStmt2);
		$param = "";
		if (str_starts_with($type, "ServCo"))
			$param = "Serv";
		else if (str_starts_with($type, "TechCo"))
			$param = "Tech";
		else if (str_starts_with($type, "NetCo"))
			$param = "Net";
		$APHandshakeResult = AP_Handshake($id, $newStep, $param);
		if ($APHandshakeResult) {
			$remark = "ISID: ".$id." Fin. Verified";
			$UpdateSql = "UPDATE tblInterCoServOrderCreateIS SET ProcessState = 'FIN_VERIFIED', ProcessRemark = ? WHERE NewISID = ? AND ProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt = mysqli_prepare($insightDBLink, $UpdateSql);
			mysqli_stmt_bind_param ($UpdateStmt, "si", $remark, $id);
			mysqli_stmt_execute($UpdateStmt);
/*
			$UpdateSql2 = "UPDATE tblInterCoServOrder SET NewISProcessState = 'FIN_VERIFIED', ProcessRemark = ? WHERE NewISID = ? AND NewISProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
			mysqli_stmt_bind_param ($UpdateStmt2, "si", $remark, $id);
			mysqli_stmt_execute($UpdateStmt2);
*/
			$UpdateSql2 = "UPDATE tblInterCoInvcCreditRpt SET ISProcessState = 'FIN_VERIFIED', ISProcessRemark = ? WHERE ISNo = ? AND ISProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
			mysqli_stmt_bind_param ($UpdateStmt2, "ss", $remark, $id);
			mysqli_stmt_execute($UpdateStmt2);
			statusProcessingAfterFinVerified($id, $logUser);
		}
		else {
			$APHandshakeResult = "ERR";
			$remark = "ISID: ".$id." Error during handshake";
			$UpdateSql = "UPDATE tblInterCoServOrderCreateIS SET ProcessState = 'ERROR_FIN_VERIFY', ProcessRemark = ? WHERE NewISID = ? AND ProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt = mysqli_prepare($insightDBLink, $UpdateSql);
			mysqli_stmt_bind_param ($UpdateStmt, "si", $remark, $id);
			mysqli_stmt_execute($UpdateStmt);
/*
			$UpdateSql2 = "UPDATE tblInterCoServOrder SET NewISProcessState = 'ERROR_FIN_VERIFY', ProcessRemark = ? WHERE NewISID = ? AND NewISProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
			mysqli_stmt_bind_param ($UpdateStmt2, "si", $remark, $id);
			mysqli_stmt_execute($UpdateStmt2);
*/
			$UpdateSql2 = "UPDATE tblInterCoInvcCreditRpt SET ISProcessState = 'ERROR_FIN_VERIFY', ISProcessRemark = ? WHERE ISNo = ? AND ISProcessState = 'AWAITING_FIN_VERIFY'";
			$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
			mysqli_stmt_bind_param ($UpdateStmt2, "ss", $remark, $id);
			mysqli_stmt_execute($UpdateStmt2);
		}
	}
	echo "<br>APHandshakeResult: [".$APHandshakeResult."]<br>";
}

function statusProcessingAfterFinVerified($inv_id, $logUser) {
	global $insightDBLink;
	$InvLineSql = "SELECT InvoiceAmount, InvAmount FROM tblISInvoice I LEFT OUTER JOIN tblISInvLine IL ON I.ID = IL.InvoiceID WHERE I.ID = ?";
	$InvLineStmt = mysqli_prepare($insightDBLink, $InvLineSql);
	mysqli_stmt_bind_param ($InvLineStmt, "i", $inv_id);
	mysqli_stmt_execute($InvLineStmt);
	$invoiceZero = true;
	$invLineZero = true;
	$InvLineResult = mysqli_stmt_get_result($InvLineStmt);
	while ($DBTrow = mysqli_fetch_row($InvLineResult)) {
		$invoiceAmount = $DBTrow[0];
		$invLineAmount = $DBTrow[1];
		if ($invoiceAmount <> 0)
			$invoiceZero = false;
		if ($invLineAmount != null && $invLineAmount <> 0)
			$invLineZero = false;
	}
	if ($invoiceZero && $invLineZero) {
echo "<br>ISID: ".$inv_id." will change to Processed";
		$newStep = 13;
		$newStatus = "Processed";
		$UpdateStatusSql1 = "UPDATE tblISInvLine SET CurrentStep = ? WHERE InvoiceID = ?";
		$UpdateStatusStmt1 = mysqli_prepare($insightDBLink, $UpdateStatusSql1);
		mysqli_stmt_bind_param ($UpdateStatusStmt1, "ii", $newStep, $inv_id);
		mysqli_stmt_execute($UpdateStatusStmt1);
		$UpdateStatusSql2 = "UPDATE tblISInvoice SET InvoiceStatus = ?, InvCurrentStep = ? WHERE ID = ?";
		$UpdateStatusStmt2 = mysqli_prepare($insightDBLink, $UpdateStatusSql2);
		mysqli_stmt_bind_param ($UpdateStatusStmt2, "sii", $newStatus, $newStep, $inv_id);
		mysqli_stmt_execute($UpdateStatusStmt2);
		$ChangeStatusSql1 = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Filter1, Hidden, Original_file) SELECT 'ISInvLine', ID, NOW(), '$logUser', 'STATUS', 'Verify', 'status changed from Awaiting Fin. Verified to Processed by Payment Processor', NULL, NULL, 0, NULL FROM tblISInvLine WHERE InvoiceID = ?";
		$ChangeStatusStmt1 = mysqli_prepare($insightDBLink, $ChangeStatusSql1);
		mysqli_stmt_bind_param ($ChangeStatusStmt1, "i", $inv_id);
		mysqli_stmt_execute($ChangeStatusStmt1);
		$ChangeStatusSql2 = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Filter1, Hidden, Original_file) SELECT 'ISInv', ID, NOW(), '$logUser', 'STATUS', 'Verify', 'status changed from Awaiting Fin. Verified to Processed by Payment Processor', NULL, NULL, 0, NULL FROM tblISInvoice WHERE ID = ?";
		$ChangeStatusStmt2 = mysqli_prepare($insightDBLink, $ChangeStatusSql2);
		mysqli_stmt_bind_param ($ChangeStatusStmt2, "i", $inv_id);
		mysqli_stmt_execute($ChangeStatusStmt2);
		$remark = "ISID: ".$inv_id." Processed";
		$UpdateSql = "UPDATE tblInterCoServOrderCreateIS SET ProcessState = 'PROCESSED', ProcessRemark = ? WHERE NewISID = ? AND ProcessState = 'FIN_VERIFIED'";
		$UpdateStmt = mysqli_prepare($insightDBLink, $UpdateSql);
		mysqli_stmt_bind_param ($UpdateStmt, "si", $remark, $inv_id);
		mysqli_stmt_execute($UpdateStmt);
/*
		$UpdateSql2 = "UPDATE tblInterCoServOrder SET NewISProcessState = 'PROCESSED', ProcessRemark = ? WHERE NewISID = ? AND NewISProcessState = 'FIN_VERIFIED'";
		$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
		mysqli_stmt_bind_param ($UpdateStmt2, "si", $remark, $inv_id);
		mysqli_stmt_execute($UpdateStmt2);
*/
		$UpdateSql2 = "UPDATE tblInterCoInvcCreditRpt SET ISProcessState = 'PROCESSED', ISProcessRemark = ? WHERE ISNo = ? AND ISProcessState = 'FIN_VERIFIED'";
		$UpdateStmt2 = mysqli_prepare($insightDBLink, $UpdateSql2);
		mysqli_stmt_bind_param ($UpdateStmt2, "ss", $remark, $inv_id);
		mysqli_stmt_execute($UpdateStmt2);
	}
}


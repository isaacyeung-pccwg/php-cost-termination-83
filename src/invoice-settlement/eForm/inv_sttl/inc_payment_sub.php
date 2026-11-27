<?php 

include_once("IS_Common.php");

// File holder Ken @ 07 Jul 2017 Task# 43232 

/** ---------------------------- 下列只有函数 ----------------------------------------------------- */
/**
 * 解析字符串为数组
 * @param <string> $str 字符串
 * @return <array> 返回数组数据
 */
function parse_data_row($str) {
  $result_arr = [];
  $data_arr = explode(';', $str );
  $reg_quot = "";
  $reg_eq   = "";
  $reg_Sem  = "";
  $search  = ['[val:quot]', '[val:equal]', '[val:sem]'];
  $replace = ['"', '=', ';'];
  
  foreach($data_arr as $cell) {
    $data = explode('=', $cell);
    // 处理转义字符
    $data[1] = str_replace($search, $replace, $data[1]);
    $result_arr[$data[0]]=$data[1];
  }
  return $result_arr;
}

/**
 * 删除指定的数据
 * @param <string> $movestr 格式为 ： “层数：ID”
 */
function move_one_row_data($movestr) {
global $insightDBLink;
  $level_table = ['2'=>'tblISInvLine', '3'=>'tblISMatchCI', '3a'=>'tblISMatchCI', '4'=>'tblISMatchReceipt', '4a'=>'tblISMatchReceipt'];
  $move_data = explode(':', $movestr);
  $level = $move_data[0];
  $dataid = $move_data[1];
  $move_sql = 'DELETE FROM '.$level_table[$level].' WHERE ID='.$dataid;
  mysqli_query($insightDBLink,$move_sql);
  
}

function remove_costitem_with_taxflag($InvLineID) {
global $insightDBLink;
  if ($InvLineID!=''){
	  $move_sql = 'DELETE FROM tblISMatchCI WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID="'.$InvLineID.'"';
	  mysqli_query($insightDBLink,$move_sql);
  }
}

/** 保存EventLog   */
function SaveEventLogData($evl_ref_id) { 
global $insightDBLink;
  global $PHP_AUTH_USER;

  // 保存 Invoice Settlement 的 EventLog
  $PayLogDocType = $_POST['LogDocType'];
  $PayLogDescription = $_POST['LogDescription'];
  $PayLogAttachment = $_POST['LogAttachment'];
  if(is_array($PayLogDocType) && count($PayLogDocType)>0 ) { 
    for($i=0; $i<count($PayLogDocType); $i++) { 
      if($PayLogDocType[$i]!='') { 
        // 当 DocType 有值时， 这个 EventLog 才算有效
        $DocType = $_POST['LogDocType'][$i];
        $Description = $_POST['LogDescription'][$i];
        $Attach = $_POST['LogAttachment'][$i];
		$Email = $_POST['LogEmailAddress'][$i];
		
		if($Email!=""){
			$Email = explode(";", $Email);
			$Email = getRecipientEmails($Email);
			$Email = implode(";", $Email);
		}
		
		if ($DocType=="DENY"){
			$inv_header = getInvoiceHeader($evl_ref_id);
			$inv_header["Role"] = getActFlow($evl_ref_id, "is");

			// recipient
			$to_id = $inv_header["Role"][$inv_header["InvCurrentStep"]];
			$to_emails = implode("';'", getRecipientEmails($to_id));
			
			if ($Email==""){
				$Email = $to_emails;
			} else {
				$Email .= ";".$to_emails;
			}
			
		}
        $eventSql = '';

// echo "<BR>karen inv header - ".$i;        
        if($Attach != '' ) {
          $eventSql = "UPDATE tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$evl_ref_id."', ".
                  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                  "Description='".preg_replace("/[\'\"]/", "", $Description)."', Action='".$Email."'";
		  $eventSql .= " WHERE ID='".intval($Attach)."'";
// echo "<BR>".$eventSql;
        } else {
          $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$evl_ref_id."', ".
                  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                  "Description='".preg_replace("/[\'\"]/", "", $Description)."', Action='".$Email."'";
// echo "<BR>".$eventSql;
        }
        mysqli_query($insightDBLink,$eventSql);
		if ($Email!=""){
			sendEmailEventLog($evl_ref_id, $PHP_AUTH_USER, $DocType, $Description, $Attach, $Email);
		}
		
      }
    }
  }
}

/** 处理动态显示的字段 */
function getVerifyDataList($id) {
$sql = "";
  $DataList = [];
//  $sql .= "SELECT S.Sequence,S.CodeType,S.CodeCat,S.CodeValue AS Button,S.Description, ";
//  $sql .= "R.CodeType AS RCodeType,R.CodeCat AS RCodeCat,R.CodeValue AS Role,R.Description AS LabelName ";
//  $sql .= "FROM tblGenericCode AS S, tblGenericCode AS R WHERE S.CodeType='ISStatus' AND S.CodeCat='Status' AND ";
//  $sql .= "R.CodeType='ISStatus' AND R.CodeCat='Role' AND S.Sequence=R.Sequence ORDER BY S.Sequence";
  $sql .= "SELECT s.Sequence,s.CodeValue as Button,s.Description as Status, r.CodeValue as Role, r.Description as RoleName ";
  $sql .= "FROM tblGenericCode as s left join  tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='ISStatus' and r.CodeCat='Role' ";
  $sql .= "WHERE s.CodeType='ISStatus' AND (s.CodeCat='Status' or s.CodeCat='CNStatus') ORDER BY s.Sequence ASC ";
  //$sql .= "WHERE s.CodeType='ISStatus' AND s.CodeCat='CNStatus' ORDER BY s.Sequence ASC ";

//echo $sql;

  $DataList = getQueryResult($sql);
  $ISCLoginName = findISCLoginName($id);
  foreach($DataList as $k=>$row ){
    $usql = '';
    $usql .= "SELECT U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, U.LoginName, IF(U.DateQuit IS NULL,0,1) AS LeftAlready FROM  tblStaffInfo AS U  , tblStaffGps AS G ";
    $usql .= "WHERE U.LoginName=G.LoginName AND U.LoginName=G.LoginName AND G.GroupID='".$row['Role']."' ";
	//if ($row['Role']=="ISV" || $row['Role']=="ISVC"){
	if ($row['Role']=="ISV" || $row['Role']=="ISVC"){
		$usql .= "AND (G.Filter1 LIKE concat('%',(SELECT Region FROM tblStaffGps WHERE GroupID='ISC' AND LoginName = '$ISCLoginName'),'%') OR G.Filter1='ALL') ";	
	}
    $usql .= "ORDER BY CONCAT(U.StaffNameLast, U.StaffNameFirst, U.StaffNickname) ";
//echo "<BR>".$usql;    
    $UserData = getQueryResult($usql);
    $UserList = [];
    foreach($UserData as $urow ){
      $UserList[] = [$urow['LoginName'], getUserFullName($urow), $urow['LeftAlready']];
    }
    $DataList[$k]['UserList'] = $UserList;
  }
  
  return $DataList;
}

function getPaymentApproverDataList() {
	$UserList = [];
	$sql = "";
	$sql .= " SELECT U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, U.LoginName, IF(U.DateQuit IS NULL,0,1) AS LeftAlready, G.BudgetFrm, G.BudgetTo ";
	$sql .= " FROM tblStaffInfo AS U, tblStaffGps AS G ";
	$sql .= " WHERE U.LoginName = G.LoginName AND G.GroupID = 'ISPA' ";
	$sql .= " ORDER BY CONCAT(U.StaffNameLast, U.StaffNameFirst, U.StaffNickname) ";
	$UserData = getQueryResult($sql);
	foreach($UserData as $urow) {
		$UserList[] = [$urow['LoginName'], getUserFullName($urow), $urow['LeftAlready'], $urow['BudgetFrm'], $urow['BudgetTo']];
	}
	return $UserList;
}

function getMinPaymentApprovalAmount() {
	$sqlMin = "SELECT Description FROM tblGenericCode WHERE CodeType = 'IS' AND CodeCat = 'PARole' AND CodeValue = 'ISPA'";
	return floatval(getOneCell($sqlMin));
}

function getRequesterList($outHtml='Y', $defaultVal='') {
	$sql = "SELECT g.LoginName, i.StaffNameLast, i.StaffNameFirst, i.StaffNickname FROM tblStaffGps as g , tblStaffInfo as i WHERE g.LoginName = i.LoginName AND g.GroupID = 'PCC' ORDER BY CONCAT(i.StaffNameLast, i.StaffNameFirst, i.StaffNickname)";

	$UserData = getQueryResult($sql,'N');

	// 处理Requester的显示
	$UserList = [];
	foreach($UserData as $k=>$row ){
	  $UserList[] = [$row[0], getUserFullName($row[0])];
	}
	// 输出结果处理
	if($outHtml=='Y') {
	return createOptionHtml_1($UserList, $defaultVal);
	}
	return $UserList;
}
function getPaymentHistoryTable($PHistoryDataArr) {
	$html = '';
	$k = 0;
    for ($i = 0; $k < (is_countable($PHistoryDataArr) ? sizeof($PHistoryDataArr) : 0); $k++) {
        $decimal = findDecimalsByCurrency($PHistoryDataArr[$k]['Currency']);
        $html .= '<tr style="display: table-row;">';
        $html .= '<td><div class="column_Item" style="text-align: center; font-weight: bold;">' . ($k + 1) . '</div></td>';
        $html .= '<td><div class="column_PaymentDate">' . $PHistoryDataArr[$k]['PaymentDate'] . '</div></td>';
        $html .= '<td><div class="column_DisbNum">' . $PHistoryDataArr[$k]['DisbNum'] . '</div></td>';
        $html .= '<td><div class="column_DisbCurrency">' . $PHistoryDataArr[$k]['Currency'] . '</div></td>';
        $html .= '<td><div class="column_DisbAmount">' . number_format($PHistoryDataArr[$k]['Amount'], $decimal) . '</div></td>';
        $html .= '<td><div class="column_PaymentReference">' . $PHistoryDataArr[$k]['PaymentReference'] . '</div></td>';
        $html .= '<td><div class="column_BankReference">' . $PHistoryDataArr[$k]['BankReference'] . '</div></td>';
        $html .= '<td><div class="column_VoucherNum">' . $PHistoryDataArr[$k]['VoucherNum'] . '</div></td>';
        $html .= '<td><div class="column_DMNum">' . $PHistoryDataArr[$k]['DMNum'] . '</div></td>';
        $html .= '<td><div class="column_PSettledAmt">' . number_format($PHistoryDataArr[$k]['VoucherAmount'], $decimal) . '</div></td>';
        $html .= '<td><div class="column_CreateUser">' . $PHistoryDataArr[$k]['CreateUser'] . '</div></td>';
        $html .= '<td><div class="column_CreateDate">' . $PHistoryDataArr[$k]['CreateDate'] . '</div></td>';
        $html .= '<td><div class="column_LastUpdUser">' . $PHistoryDataArr[$k]['LastUpdUser'] . '</div></td>';
        $html .= '<td><div class="column_LastUpdDate">' . $PHistoryDataArr[$k]['LastUpdDate'] . '</div></td>';
        $html .= '</tr>';
    }
  return $html;
}

function getPRNextID() {
    global $insightDBLink;
    mysqli_query($insightDBLink, "UPDATE tblPCReqSeq SET NormalID = LAST_INSERT_ID(NormalID+1)");
    return getOneCell("SELECT LAST_INSERT_ID();");
}

function createAfterTheFactPR($inv_id, $user) { 
global $insightDBLink;
	$current_dt = date("Y-m-d H:i:s");
	$inv_head = findInvoiceHeader($inv_id); 
	$inv_line = findInvLineDetail($inv_id); 
	// loop $lst_requester
	foreach ($inv_line as $requester=>$line_ids) { 
		$sql = "INSERT INTO tblPCReqHeader SET ";
        $sql .= "ID = ".getPRNextID();
		$sql .= ", SignedCo = '".$inv_head["SignedCo"]."'";
		$sql .= ", VendorType = '".findVendorType($inv_head["VendorCode"])."'";
		$sql .= ", VendorCode = '".$inv_head["VendorCode"]."'";
		$sql .= ", Description = 'Post-transaction PR from ".ISID($inv_id)."'"; 
		$sql .= ", UrgentFlag = 1"; 
		$sql .= ", POFlag = 0";
		$sql .= ", Currency = '".$inv_head["Currency"]."'";
		$sql .= ", ExRate_USD = (SELECT Rate FROM tblExchange WHERE CurrencyFrom = '".$inv_head["Currency"]."' AND CurrencyTo = 'USD')";
		$sql .= ", CurrentStep = 1";
		$sql .= ", CreateUser = '$user'"; 
		$sql .= ", CreateDate = '$current_dt'";
		$sql .= ", LastUpdUser = '$user'";
		$sql .= ", LastUpdDate = '$current_dt'"; 
		$query = mysqli_query($insightDBLink,$sql);
		$pr_id = mysqli_insert_id($insightDBLink);
		
		
		//task 6896
				
                $IS_header = ISID($inv_id);
                $invoice_create_date = date("Y-m-d H:i:s");
                $sql_insert = "UPDATE tblPCReqHeader set CreateSource = 'IS', AfterTheFactFlag = '1', SourceID = '$inv_id' where ID = '$pr_id'";

              // echo "<br>".$sql_insert;
                mysqli_query($insightDBLink,$sql_insert);
		 
		
		//Toni's Task 28430		
                //Assign PR Processor 
                                    /*
		$sql = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName) 
			VALUES ('PRReq', '$pr_id', 1, 'Requester', '$requester', 'Saved'), 
			('PRReq', '$pr_id', 2, 'Buyer', '$user', 'Awaiting Verification'),  
			('PRReq', '$pr_id', 3, 'Approver', '', 'Awaiting Approval'), 
			('PRReq', '$pr_id', 4, 'Buyer', '$user', 'Awaiting Processing'), 
			('PRReq', '$pr_id', 5, '', '', 'Processed'), 
			('PRReq', '$pr_id', 6, 'Buyer2', '', 'Awaiting 2nd Processor Verification')";                 
                                    */
                                     //$query = mysqli_query($insightDBLink,$sql);

                                    //[2017.07.06, Ken] IT Request: #43232 - seperate the query and show the SQL error log
                                    $sql_1 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 1, 'Requester', '$requester', 'Saved'); ";
                                    $sql_2 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 2, 'Buyer', '$user', 'Awaiting Verification') ; ";
                                    $sql_3 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 3, 'Approver', '', 'Awaiting Approval'); ";
                                    $sql_4 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 4, 'Buyer', '$user', 'Awaiting Processing'); ";
                                    $sql_5 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 5, '', '', 'Processed'); ";
                                    $sql_6 = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName)  VALUES ('PRReq', '$pr_id', 6, 'Buyer2', '', 'Awaiting 2nd Processor Verification'); ";
                
			                
                                    mysqli_query($insightDBLink,$sql_1) or die ("IS module - Error in query (tblPCActFlow): $sql_1. ".mysqli_error($insightDBLink));
                                    mysqli_query($insightDBLink,$sql_2) or die ("IS module - Error in query (tblPCActFlow): $sql_2. ".mysqli_error($insightDBLink));
                                    mysqli_query($insightDBLink,$sql_3) or die ("IS module - Error in query (tblPCActFlow): $sql_3. ".mysqli_error($insightDBLink));
                                    mysqli_query($insightDBLink,$sql_4) or die ("IS module - Error in query (tblPCActFlow): $sql_4. ".mysqli_error($insightDBLink));
                                    mysqli_query($insightDBLink,$sql_5) or die ("IS module - Error in query (tblPCActFlow): $sql_5. ".mysqli_error($insightDBLink));
                                    mysqli_query($insightDBLink,$sql_6) or die ("IS module - Error in query (tblPCActFlow): $sql_6. ".mysqli_error($insightDBLink));
                
		
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment) 
			VALUES ('ReqHeader', '$pr_id', '$current_dt', '$user', 'STATUS', 'Save', 'Newly Create', NULL)";
		$query = mysqli_query($insightDBLink,$sql);
		
/*
		$sql="select Attachment from tblPCEventLog WHERE LevelInd = 'ISInv' AND ReferenceID = $inv_id AND DocType = 'INVOICE'";
		$at_req=mysqli_query($insightDBLink,$sql);
		$at_row=mysqli_fetch_object($at_req);
		$Attachment=$at_row->Attachment;
		$Attachment = substr($Attachment, 8);
*/		
	//	echo "<BR>Attachment=".$Attachment;
		
		$year = date("Y");
//		$filepath = realpath('../../Fin/online_cost/PR/uploadDoc/');
		$filepath = '/uploadDoc/';
		$yearpath = $year;
		if (!file_exists($filepath.$yearpath)) {
			mkdir($filepath.$yearpath, 0777);
		}  

		$month = date("m");
		$monthpath = $yearpath.'/'.$month;
		if (!file_exists($filepath.$monthpath)) {
			mkdir($filepath.$monthpath, 0777);
		}
		
		$AttachmentDir = "uploadDoc/$year/$month/";
		$RealAttachmentDir = $filepath."/$year/$month/";
		
		
		// copy scanned invoice image
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment, Original_file) 
			SELECT 'ReqHeader', '$pr_id', '$current_dt', '$user', 'QUOTATION', NULL, 'Scanned invoice image copied from ".ISID($inv_id)."', CONCAT('$AttachmentDir',SUBSTRING(Attachment,9)), SUBSTRING(Attachment,9) 
			FROM tblPCEventLog WHERE LevelInd = 'ISInv' AND ReferenceID = $inv_id AND DocType = 'INVOICE'";
		
	//	echo "<BR>".$sql;
		$query = mysqli_query($insightDBLink,$sql);
		

		
		copyISFileToPR($inv_id, $pr_id, $RealAttachmentDir);
		
		$line_num = 1;                        
		foreach ($line_ids as $line_id=>$details) { 
			$unit_cost = $details["InvAmount"]-$details["SumAmount"];
			$quantity = $details["ChargeQty"] ?: 1;
			// insert dtl
			$sql = "INSERT INTO tblPCReqDetail SET ";
			$sql .= "ReqID = $pr_id";
			$sql .= ", LineNum = $line_num";
			$sql .= ", Description = '".$details["Description"]."'";
			$sql .= ", UnitCost = '$unit_cost'";
			$sql .= ", Quantity = '$quantity'";
			$sql .= ", StartDate = '".$details["PeriodFrom"]."'";
			$sql .= ", EndDate = '".$details["PeriodTo"]."'";
			$query = mysqli_query($insightDBLink,$sql);
			$pr_line_id = mysqli_insert_id($insightDBLink);

			// update pr line id to invoice line
			$sql = "UPDATE tblISInvLine SET PRLineID = $pr_line_id WHERE ID = $line_id"; 
			$query = mysqli_query($insightDBLink,$sql);
			$line_num++;
        }
		
		sendEmailPRSaved($pr_id, $user);
		
	} 
}
function findInvLineDetail($inv_id) {
global $insightDBLink;
	$sql = "SELECT ID, PRRequester, Description, InvAmount, ChargeQty, PeriodFrom, PeriodTo 
		FROM tblISInvLine
		WHERE InvoiceID = $inv_id AND PRRequester <> '' AND PRLineID IS NULL
		ORDER BY InvoiceLine"; 
	if ($query = mysqli_query($insightDBLink,$sql)) { 
		$arr = [];
		while ($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) { 
			foreach ($row as $key=>$value) {
				$arr[$row["PRRequester"]][$row["ID"]][$key] = $value;
			}
		}
		return $arr;
	} else {
		return false;
	}
}
function findInvoiceHeader($inv_id) {
global $insightDBLink;
	$sql = "SELECT SignedCo, VendorCode, Currency FROM tblISInvoice WHERE ID = $inv_id";
	if ($query = mysqli_query($insightDBLink,$sql)) {
		$arr = [];
		while ($value = mysqli_fetch_array($query)) {
			$arr = $value;
		}
		return $arr;
	} else {
		return false;
	}
}

function sendEmailPRSaved($pr_id, $user) { 
	// to: requester, cc: creator, message: Post-transaction pr generated
	global $server_path;
global $insight_root;
	
	// prepare pr data
	$pr_id_long 		= PRID($pr_id);
	$ReqInfo 			= getPRHeaderInfo($pr_id);
	$ReqInfo["Role"] 	= getActFlow($pr_id, "pr");
	$ReqDetail 			= getPRDetailWithNewCostItem($pr_id); 
	
	// recipient
	$to_id 		= $ReqInfo["Role"]["1"];
	$cc_id 		= $ReqInfo["CreateUser"];
	$to_emails	= getRecipientEmails($to_id);
	$cc_emails	= getRecipientEmails($cc_id);
	
	// subject
	$urgent = [1=>"(URGENT)", 2=>"(Fast Track)"];
	$subject = "Post-transaction Purchase Request : $pr_id_long ".$urgent[$ReqInfo["UrgentFlag"]];
	
	// content message
	$message = "Post-transaction Purchase Request ".$pr_id_long." has been Saved by ".getUserFullName($user).".\r\n\n";	
	$message .= "Requester :  ".getUserFullName($ReqInfo["Role"]["1"])."\r\n\n";
	$message .= "Request Date :  ".date("d-M-Y", strtotime($ReqInfo["RequestDate"]))."\r\n\n";
	$message .= "Record Creation Date :  ".date("d-M-Y", strtotime($ReqInfo["CreateDate"]))."\r\n\n";
	$message .= "Signed Company :  ".findSignedCoName($ReqInfo["SignedCo"])."\r\n\n";
	$message .= "Cost Type :  ".findCostTypeName($ReqInfo["CostType"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($ReqInfo["VendorCode"])."\r\n\n";
	$message .= "PR Description :  ".$ReqInfo["Description"]."\r\n\n";
	$message .= "PR Amount (Local Curr) :  ".$ReqInfo["Currency"]." ";
	$message .= ($ReqInfo["Currency"]=="JPY"||$ReqInfo["Currency"]=="KRW")?number_format($ReqInfo["TotalAmt"],0):number_format($ReqInfo["TotalAmt"],2);
	$message .= "\r\n\n";
	$message .= "PR Amount (USD) :  ".number_format($ReqInfo["TotalAmt_USD"],2)."\r\n\n";
	$message .= "PO Number :  ".$ReqInfo["PONum"]."\r\n\n";
	$message .= "Processor :  ".getUserFullName($ReqInfo["Role"]["2"])."\r\n\n";
	$message .= "Approver :  ".getUserFullName($ReqInfo["Role"]["3"])."\r\n\n";
	$message .= "Your request has been routed to ".getUserFullName($to_id)." for Submission.\r\n\n";
	$message .= "Please click below for request $pr_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .= "$server_path"."$insight_root"."/purchase-request/Fin/online_cost/PR/CostRequest.php?ID=".$pr_id."";
	
	sendEmail($to_emails, $subject, $message, $cc_emails);
}

function getPRHeaderInfo($pr_id) {
global $insightDBLink;
	$sql = "SELECT * FROM tblPCReqHeader WHERE ID = $pr_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$pr_header = mysqli_fetch_array($query);
		return $pr_header;
	} else {
		return false;
	}	
}

function getPRDetailWithNewCostItem($pr_id) {
global $insightDBLink;
	$sql = "SELECT d.OrderType, d.LineNum, d.UOM, c.ID, c.Description, c.UnitCost, c.Quantity, c.PrevID, 
		c.ItemCode, c.Make, c.ModelNum, c.PartNum, c.SerialNum, c.ReadyDate, c.StartDate, c.EndDate, c.VendorDocNum, 
		c.VendorCircuitID, c.ItemStatus
		FROM tblPCReqHeader h
		INNER JOIN tblPCReqDetail d ON h.ID = d.ReqID
		INNER JOIN tblPCCostItem c ON d.ID = c.ReqDetailID
		WHERE h.ID = $pr_id ORDER BY d.LineNum";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$details = [];
		while ($value = mysqli_fetch_array($query)) {
			$details[] = $value;
		}
		return $details;
	} else {
		return false;
	}
}

function findCostTypeName($cost_type) {
global $insightDBLink;
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' and CodeValue = '$cost_type'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
$full_name = "";
		while ($value = mysqli_fetch_array($query)) {
			$full_name = $value["Description"];
		} 
		return $full_name;
	} else {
		return false;
	}	
}

function sendEmailSpeedUpPR($pr_id) {
	global $server_path;
	global $insight_root;
	
	// no processed (5), cancelled (6), confirmed (11), voided (12), 
	$status_user = [1=>1, 2=>2, 3=>3, 4=>4, 7=>1, 8=>2, 9=>3, 10=>4, 13=>6, 19=>6];
	
	// prepare pr data
	$pr_id_long 		= PRID($pr_id);
	$ReqInfo 			= getPRHeaderInfo($pr_id);
	$ReqInfo["Role"] 	= getActFlow($pr_id, "pr");
	$ReqDetail 			= getPRDetailWithNewCostItem($pr_id); 
	
	// recipient
	$to_id 		= $ReqInfo["Role"][$status_user[$ReqInfo["CurrentStep"]]];
	$to_emails	= getRecipientEmails($to_id);
	
	// subject
	$urgent = [1=>"(URGENT)", 2=>"(Fast Track)"];
	$subject = "Purchase Request : $pr_id_long ".$urgent[$ReqInfo["UrgentFlag"]];
	
	// content message
	$message = "Purchase Request ".$pr_id_long." is ".findPRStatusName($ReqInfo["CurrentStep"]).", please speed up the process.\r\n\n";	
	$message .= "Requester :  ".getUserFullName($ReqInfo["Role"]["1"])."\r\n\n";
	$message .= "Request Date :  ".date("d-M-Y", strtotime($ReqInfo["RequestDate"]))."\r\n\n";
	$message .= "Record Creation Date :  ".date("d-M-Y", strtotime($ReqInfo["CreateDate"]))."\r\n\n";
	$message .= "Signed Company :  ".findSignedCoName($ReqInfo["SignedCo"])."\r\n\n";
	$message .= "Cost Type :  ".findCostTypeName($ReqInfo["CostType"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($ReqInfo["VendorCode"])."\r\n\n";
	$message .= "PR Description :  ".$ReqInfo["Description"]."\r\n\n";
	$message .= "PR Amount (Local Curr) :  ".$ReqInfo["Currency"]." ";
	$message .= ($ReqInfo["Currency"]=="JPY"||$ReqInfo["Currency"]=="KRW")?number_format($ReqInfo["TotalAmt"],0):number_format($ReqInfo["TotalAmt"],2);
	$message .= "\r\n\n";
	$message .= "PR Amount (USD) :  ".number_format($ReqInfo["TotalAmt_USD"],2)."\r\n\n";
	$message .= "PO Number :  ".$ReqInfo["PONum"]."\r\n\n";
	$message .= "Processor :  ".getUserFullName($ReqInfo["Role"]["2"])."\r\n\n";
	$message .= "Approver :  ".getUserFullName($ReqInfo["Role"]["3"])."\r\n\n";
	$message .= "Your request has been routed to ".getUserFullName($to_id)." for Submission.\r\n\n";
	$message .= "Please click below for request $pr_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
//	$message .= "$server_path".preg_replace('/.*htdocs/','',getcwd())."/CostRequest.php?ID=".$pr_id."";
	$message .= "$server_path"."$insight_root"."/purchase-request/Fin/online_cost/PR/CostRequest.php?ID=".$pr_id."";
	
	sendEmail($to_emails, $subject, $message);
}

function sendEmailSpeedUpCI($ci_id) {
	// prepare ci data
	$ci_id_long = CIID($ci_id);
	$cost_item 	= getCostItemInfo($ci_id);
	
	// recipient
	$to_id 		= $cost_item["RequestUser"];
	$to_emails	= getRecipientEmails($to_id);
	
	// subject
	$subject = "Cost Item : $ci_id_long";
	
	// content message
	$message = "Cost Item ".$ci_id_long." is ".$cost_item["ItemStatus"].", please speed up the process.\r\n\n";	
	$message .= "Signed Company:  ".findSignedCoName($cost_item["SignedCo"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($cost_item["VendorCode"])."\r\n\n";
	$message .= "Currency :  ".$cost_item["Currency"]." - ".findCurrencyName($cost_item["Currency"])."\r\n\n";
		
	sendEmail($to_emails, $subject, $message);
}

function findPRStatusName($current_step) {
global $insightDBLink;
	if (!$current_step) return false;
	
	$sql = "SELECT Description FROM tblGenericCode 
		WHERE CodeType = 'Status' AND CodeCat = 'PR' AND ActiveFlag = 1 AND CodeValue = $current_step";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function getCostItemInfo($ci_id) {
global $insightDBLink;
	if (!$ci_id) return false;
	
	$sql = "SELECT * FROM tblPCCostItem	WHERE ID = $ci_id"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$cost_item = mysqli_fetch_array($query);
		return $cost_item;
	} else {
		return false;
	}		
}

function getInvoiceDetail($inv_line_id) {
global $insightDBLink;
	if (!$inv_line_id) return false;
	
	// $sql = "SELECT * FROM tblISInvLine WHERE ID = $inv_line_id"; 
	$sql = "SELECT i.*, a.ActionUser AS CurrentProcessor, a.Description AS CurrentStepName 
		FROM tblPCActFlow a, tblISInvLine i
		WHERE a.LevelInd = 'IS'	AND a.ReferenceID = i.InvoiceID	AND a.Sequence = i.CurrentStep AND i.PRLineID = $inv_line_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysqli_fetch_array($query);
	} else {
		return false;
	}		
}

function sendEmailEventLog($inv_id, $user, $doc_type, $doc_details, $log_id, $emails, $ISInvLineID=NULL) { 
	global $server_path;
	global $insight_root;

	// prepare data
	$inv_id_long = ISID($inv_id);
	$attachment = findAttachmentName($log_id);

	// recipient
	$to_emails = explode(";", $emails);
	$cc_emails = getRecipientEmails($user);	
	
	//Extra info for ISLinvLine EventLog
	$ISItem = "";
	$ISItemURL = "";
	if($ISInvLineID){
		$LineSQL = "SELECT InvoiceLine FROM tblISInvLine WHERE ID='$ISInvLineID'";
		$ItemLine = getOneCell($LineSQL);
		$ISItem = " (Item $ItemLine)";
		$ISItemURL = "&InvoiceLine=$ItemLine";
	}
	
	//Vendor Name
	$VendorSQL = "SELECT VendorCode FROM tblISInvoice WHERE ID='$inv_id'";
	$VendorCode = getOneCell($VendorSQL);
	$VendorName = findVendorName($VendorCode);
	
	if($VendorName){
		$VendorName = " - $VendorName";
	}
	
	// subject
	$subject = "IS Event Log : $inv_id_long".$ISItem.$VendorName;

	// content message
	$message = "";
	$message .= "Event Log has been added for $inv_id_long".$ISItem.". Please note the change to the IS and proceed on actions when appropriate.\r\n\n";
	$message .= "IS ID :  $inv_id_long\r\n\n";
	$message .= "Event Log Type :  ".findISEventLogDocTypeDesc($doc_type)."\r\n\n";
	if ($doc_details) $message .= "Event Log Description :  $doc_details\r\n\n";
	if ($attachment) $message .= "File Attachment :  $attachment\r\n\n";
	$message .= "\r\n\n";
	$message .= "Please click below for Invoice Settlement $inv_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
//	$message .= "$server_path".preg_replace('/.*htdocs/','',getcwd())."/payment.php?id=".$inv_id.$ISItemURL;
	$message .= "$server_path"."$insight_root".preg_replace('/.*html/','',getcwd())."/payment.php?id=".$inv_id.$ISItemURL;
	
	// sendEmail($to_emails, $subject, $message, $cc_emails, $attachment);
	sendEmail($to_emails, $subject, $message, $cc_emails);
}

function findCurrencyName($currency) {
global $insightDBLink;
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeType='CurrCode' and CodeValue = '$currency'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
$full_name = "";
		while ($value = mysqli_fetch_array($query)) {
			$full_name = $value["Description"];
		} 
		return $full_name;
	} else {
		return false;
	}			
}

function findVendorType($vendor_code) {
global $insightDBLink;
	if (!$vendor_code) return false;
	
	$sql = "SELECT vendor_type FROM tblVendor WHERE EpicorCode = '$vendor_code'"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function findCoCode($signedco) {
global $insightDBLink;
	if($signedco!="" || $signedco !="0"){
		$sql = "SELECT CoCode FROM tblCo_Entities WHERE SignedCo = '$signedco'";
		$query = mysqli_query($insightDBLink,$sql);
		if ($query) {
			$CoCode = "";
			while ($value = mysqli_fetch_array($query)) {
				$CoCode = preg_replace("/(^0*)/", '', $value["CoCode"]);
			} 
			return $CoCode;
		} else {
			return false;
		}
	} else {
		return false;
	}
}

/*
function findDefaultGLCode($signedco) {
   
        if($signedco!="" || $signedco !="0"){
                $sql = "SELECT Description as defaultGLCode FROM tblGenericCode where CodeType='SysDefault' AND CodeCat='VOGLCode' AND CodeValue='$signedco' LIMIT 1";
                $query = mysqli_query($insightDBLink,$sql);
                if ($query) {
                        while ($value = mysqli_fetch_array($query)) {
                                $arr = $value;
                        }
                        return $arr[0];

                } else {

                        // Get Default GLCode
                        $sql = "SELECT Description as defaultGLCode FROM tblGenericCode where CodeType='SysDefault' AND CodeCat='VOGLCode' AND CodeValue='0' LIMIT 1";
                        $query = mysqli_query($insightDBLink,$sql);
                        if ($query) {
                                while ($value = mysqli_fetch_array($query)) {
                                        $arr = $value;
                                }
                                return $arr[0];
                        } else {
                            return false;
                        }
                }
        } else {
                return false;
        }
}
*/

function findDefaultGLCode($signedco) {
global $insightDBLink;
	if ($signedco != "" || $signedco != "0") {
		// Get Default GLCode
		$sql = "SELECT Description as defaultGLCode FROM tblGenericCode where CodeType = 'SysDefault' AND CodeCat = 'VOE11GLCode' AND CodeValue = '0' LIMIT 1";
		$res = mysqli_query($insightDBLink,$sql);
		$resRow = mysqli_fetch_row($res);
		$glCode = $resRow[0];                
		return $glCode;
	}
	else
		return false;
}

function formatAccCode($code) {
	if ($code) {
		$code = unformatAccCode($code);
		
////		$seg1 = substr($code, 0, 5);
////		$seg2 = substr($code, 5, 4);
////		$seg3 = substr($code, 9, 4);
////		$seg4 = substr($code, 13);
		
////		$code = $seg1."-".$seg2."-".$seg3."-".$seg4;
	}
	return $code;
}

function unformatAccCode($code) {
	if ($code) {
		$code = preg_replace("/[^A-Za-z0-9]/", "", $code); // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
	}
	return $code;
}

function getElementObjectId(){
	$RandNum = mt_rand(100000, 999999);
	$id = "obj_".$RandNum;
	return $id;
}

function getParentId($ID,$InvLineArr){
	foreach($InvLineArr as $row) {
		if($row['ID']==$ID){
			return $row['RowID'];
		}
	}
}

function getRandomRow(){
	//return time().mt_rand(10000, 99999);
	return mt_rand();
}

function updateISLineStatus($Status,$InvLineID,$ObjStep,$InvID) {
global $insightDBLink;
  if ($InvLineID!=''){
	  if ($Status =="Deny" || $Status =="Withdraw"){
		if ($InvLineID=="ALL" && $ObjStep>1){
			
			$VoucherExist = checkVoucherExist($InvID);
			if($VoucherExist){
				$ChargePerviousStep = getPerviousISSequence($ObjStep,"Charge",$InvID,"");
				$CNPerviousStep = getPerviousISSequence($ObjStep,"CN",$InvID,"");
				
				//Not allow back to Saved if VoucherExist
				if($ChargePerviousStep == 1 || $CNPerviousStep == 1){
					return;
				}
				
			} else {
				$ChargePerviousStep = 1;
				$CNPerviousStep = 1;
			}
							
			$DenyItemSQL = "SELECT ID FROM tblISInvLine WHERE RecordType='Charge' AND InvoiceID='".$InvID."' AND CurrentStep>1 AND CurrentStep='".$ObjStep."'";
			$query = mysqli_query($insightDBLink,$DenyItemSQL);
			if ($query) {
				while ($value = mysqli_fetch_array($query)) { 
					$InvLineChargeArr[] = $value["ID"];
				} 
			}			
		
			$DenyItemSQL = "SELECT ID FROM tblISInvLine WHERE RecordType='CN' AND InvoiceID='".$InvID."' AND CurrentStep>1 AND CurrentStep='".$ObjStep."'";
			$query = mysqli_query($insightDBLink,$DenyItemSQL);
			if ($query) {
				while ($value = mysqli_fetch_array($query)) { 
					$InvLineCNArr[] = $value["ID"];
				} 
			}
			
			$update_sql = "UPDATE tblISInvLine SET CurrentStep=".$ChargePerviousStep.", LineStatus='".$Status."' WHERE RecordType='Charge' AND InvoiceID='".$InvID."' AND CurrentStep>1 AND CurrentStep='".$ObjStep."'";
			mysqli_query($insightDBLink,$update_sql);
			$ChargeAffected = mysqli_affected_rows($insightDBLink);
			
			$update_sql1 = "UPDATE tblISInvLine SET CurrentStep=".$CNPerviousStep.", LineStatus='".$Status."' WHERE RecordType='CN' AND InvoiceID='".$InvID."' AND CurrentStep>1 AND CurrentStep='".$ObjStep."'";
			mysqli_query($insightDBLink,$update_sql1);
			$CNAffected = mysqli_affected_rows($insightDBLink);
			
			if($ChargeAffected>0){
				createInvLineStatusChangeEventLog($InvLineChargeArr, $ObjStep, $ChargePerviousStep, $Status);
			}
			if($CNAffected>0){
				createInvLineStatusChangeEventLog($InvLineCNArr, $ObjStep, $CNPerviousStep, $Status);
			}
			
			return;
		} elseif(intval($InvLineID>0)) {  
			$StatusSql = "SELECT CurrentStep,RecordType,DisputeAmount FROM tblISInvLine WHERE ID ='".$InvLineID."'";
			$InvStatus = getOneRow($StatusSql);
			$CurrentStep = intval($InvStatus['CurrentStep']);
			if($CurrentStep>1 && $CurrentStep==$ObjStep){
				$LastAction_SQL = "SELECT Action FROM tblPCEventLog WHERE LevelInd='ISInvLine' AND DocType='STATUS' AND ReferenceID = '$InvLineID' ORDER BY LogDate DESC, ID DESC LIMIT 1";
				$LastAction = getOneCell($LastAction_SQL);
				
				$VoucherExist = checkVoucherExist($InvID);
				
				if($LastAction=="Submit"){					
					$DisputeAmount = $InvStatus['DisputeAmount'];
					if($VoucherExist || $DisputeAmount>0){
						$PerviousStep = getPerviousISSequence($ObjStep,$InvStatus['RecordType'],$InvID,"");
					} else {
						$PerviousStep = 1;
					}
				} else {
					$PerviousStep = getPerviousISSequence($ObjStep,$InvStatus['RecordType'],$InvID,"");
				}
				
				//Not allow back to Saved if VoucherExist
				if($VoucherExist && $PerviousStep == 1){
					return;
				}
				
				$update_sql = "UPDATE tblISInvLine SET CurrentStep=".$PerviousStep.", LineStatus='".$Status."' WHERE ID='".$InvLineID."' AND CurrentStep>1 AND CurrentStep='".$ObjStep."'";
				
				//Add event log in each item when status changed
				if($CurrentStep!=$PerviousStep){
					$InvLineIDArr[]=$InvLineID;
					createInvLineStatusChangeEventLog($InvLineIDArr, $CurrentStep, $PerviousStep, $Status);					
				}
				
			}
		}		
		
	  } elseif ($Status =="On-hold"){  
		$update_sql = "UPDATE tblISInvLine SET LineStatus='".$Status."' WHERE ID='".$InvLineID."'";
	  }
	  mysqli_query($insightDBLink,$update_sql);
  }
}

function getTaxCeiling($inv_id) {
	$sql = "SELECT TaxRate FROM tblRefTax WHERE SignedCo=(SELECT SignedCo FROM tblISInvoice WHERE ID='$inv_id')
	AND VendorCode=(SELECT VendorCode FROM tblISInvoice WHERE ID='$inv_id') LIMIT 1";
	$TaxRate = getOneCell($sql);	
	
	if (!$TaxRate) {
		$sql = "SELECT TaxRate FROM tblRefTax WHERE SignedCo=(SELECT SignedCo FROM tblISInvoice WHERE ID='$inv_id') AND VendorCountryID IN (SELECT Co_CountryID FROM tblVendor WHERE EpicorCode = (SELECT VendorCode FROM tblISInvoice WHERE ID='$inv_id')) LIMIT 1";
		$TaxRate = getOneCell($sql);
	} 

	if ($TaxRate) {
		return floatval($TaxRate);	
	} else {
		return 0;
	}

}

function getInvoiceAmount($inv_id) {
	$sql = "SELECT InvoiceAmount FROM tblISInvoice WHERE ID = '$inv_id'";
	return floatval(getOneCell($sql));
}

function getISTrxCodeList($outHtml='Y', $defaultVal='') {
	$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'ISTrxCode' AND ActiveFlag = 1";

	$ISTrxCodeData = getQueryResult($sql,'N');

	// 处理Requester的显示
	$CodeList = [];
	foreach($ISTrxCodeData as $k=>$row ){
	  $CodeList[] = [$row[0], $row[1]];
	}
	// 输出结果处理
	if($outHtml=='Y') {
	return createOptionHtml($CodeList, $defaultVal);
	}
	return $CodeList;
}

function createInvLineStatusChangeEventLog($InvLineIDArr, $CurrentStep, $NextStepValue, $action=NULL){
global $insightDBLink;
	
	if(is_array($InvLineIDArr) && count($InvLineIDArr)>0 ){
		$FlowLength = count($InvLineIDArr);
	}else{
		return;
	}
	
	global $PHP_AUTH_USER;
	
	/*$RoleData = getPaymentRole();
	$role = $RoleData[0]['Role'];
	
	if($role==""){
		if($PHP_AUTH_USER==""){
			$PHP_AUTH_USER = "insight";
		}
		$role = getUserFullName($PHP_AUTH_USER);
	}*/
	/*
	if($PHP_AUTH_USER==""){	
		$PHP_AUTH_USER = "insight";
		global $intranet_naming;
		$role = "$intranet_naming System";
	} else {
		$RoleData = getPaymentRole();
		$role = $RoleData[0]['Role'];
	}*/
	
	$StatusDataArr = [];
	$ButtonArr = [];
	$RoleNameArr = [];
	$RoleAndStatusArr = getInvoiceStatus();
	foreach($RoleAndStatusArr as $r) {
		$StatusDataArr[$r['Sequence']]=$r['Status'];
		$ButtonArr[$r['Sequence']]=$r['Button'];
		$RoleNameArr[$r['Sequence']]=$r['RoleName'];
	}
	
	$inv_status_org = $StatusDataArr[$CurrentStep];
	$inv_status = $StatusDataArr[$NextStepValue];
	if($PHP_AUTH_USER=="" || $PHP_AUTH_USER == "insight"){
		$role = getUserFullName("insight");
	} else {
		$role = $RoleNameArr[$CurrentStep];
	}
	
	if($action==NULL){
		$action = $ButtonArr[$CurrentStep];
	}
	
	$Description = "status changed from ".$inv_status_org." to ".$inv_status." by ".$role;	
	
	for($i=0; $i<$FlowLength; $i++ ) {
		$eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$InvLineIDArr[$i]."', ".
			  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='STATUS', ".
			  "Action='".$action."', Description='".$Description."' ";
		mysqli_query($insightDBLink,$eventSql);
	}


}

function checkVoucherExist($InvID){
	$sql = "SELECT COUNT(*) FROM tblISVoucher WHERE InvoiceID ='$InvID'";
	$resultfound = getOneCell($sql);
	
	if($resultfound){
		return true;
	}else{
		return false;
	}
}

function checkLineItemByStep($InvID,$RoleStep){
	$sql = "SELECT COUNT(*) FROM tblISInvLine WHERE InvoiceID ='$InvID' AND CurrentStep ='$RoleStep'";
	$resultfound = getOneCell($sql);
	
	if($resultfound){
		return true;
	}else{
		return false;
	}
}

function getTaxCodeList($ChargeType, $SignedCo, $outHtml='Y', $defaultVal='') {
    
        // For Testing
        //$SignedCo = 0;
        $SignedCo = is_numeric($SignedCo) ? (int)$SignedCo : 0;
        if (!empty($ChargeType)) {
            $sql = "SELECT TaxCode, EnglishName from tblRefVATCode where Category in ('AP','ALL') and SignedCo = ".$SignedCo." and ChargeType in ('ALL', '" . addslashes($ChargeType) . "') and EffectiveFrom <= DATE_FORMAT(now(), '%Y-%m-%d') and EffectiveTo >= DATE_FORMAT(now(), '%Y-%m-%d') order by TaxCode ";
        } else {
            $sql = "SELECT TaxCode, EnglishName from tblRefVATCode where Category in ('AP','ALL') and SignedCo = ".$SignedCo." and EffectiveFrom <= now() and EffectiveFrom <= DATE_FORMAT(now(), '%Y-%m-%d') and EffectiveTo >= DATE_FORMAT(now(), '%Y-%m-%d') order by TaxCode ";
        }
        //echo $sql;

	$TaxData = getQueryResult($sql,'N');


	$TaxList = [];
	foreach($TaxData as $k=>$row ){
	  $TaxList[] = [$row[0], $row[0] . ' - ' . $row[1]];
	}

	if($outHtml=='Y') {
	return createOptionHtml($TaxList, $defaultVal);
	}
	return $TaxList;
}


 

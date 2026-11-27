<?php 
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once(getenv("INSIGHT_CONFIG"));
//include_once($_SERVER["DOCUMENT_ROOT"] . '/Lib/common.inc.php');
// include_once($insight_phpInc_path . '/Lib/common.inc.php');
include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
include_once($insight_phpInc_path . "/function.inc.php");
include_once('functions.php');
include_once("IS_Common.php");

$a = $_REQUEST["a"] ?? "";

// 访问指定的方法
$action = $_REQUEST['a'];
if(is_callable($a)) {
  call_user_func($a);
}

/** -------------------------------------------------------------------------- */
/**                            业 务 处 理 函 数                                 */
/** -------------------------------------------------------------------------- */

// ID, InvoiceID, InvoiceLine, Description, PeriodFrom, PeriodTo,
// VendorRef, PONum, InvAmount, LineStatus, CurrentStep
// 保存页面提交过来的 invoice 数据
function saveInvoiceData() {
global $insightDBLink;
  $fields = '';
  $fields .= "InvoiceID='".intval($_POST['InvoiceID'])."',";
  $fields .= "InvoiceLine='".$_POST['InvoiceLine']."',";
  $fields .= "Description='".$_POST['Description']."',";
  $fields .= "PeriodFrom='".$_POST['PeriodFrom']."',";
  $fields .= "PeriodTo='".$_POST['PeriodTo']."',";
  $fields .= "VendorRef='".$_POST['VendorRef']."',";
  $fields .= "PONum='".$_POST['PONum']."',";
  $fields .= "InvAmount='".$_POST['InvAmount']."',";
  /*
  $fields .= "TaxCode='".$_POST['ItemTaxCode']."',";
  //$fields .= "TaxAmount='".$_POST['ItemTaxAmt']."',";
  
  $ItemTaxAmt = $_POST['ItemTaxAmt'];
  $AcquisitionTaxAmt = $_POST['AcquisitionTaxAmt'];
  
  $ItemTaxAmt = $ItemTaxAmt + $AcquisitionTaxAmt;
  
  $fields .= "TaxAmount='".$ItemTaxAmt."',";
  */
  //$fields .= "PayAmount='".$_POST['PayAmount']."',";
  //$fields .= "GLCode='".$_POST['GLCode']."'";
  
  
  
  
  
  $RoleAndStatusArr = getInvoiceStatus();
  
  if($_POST['ID']=='') {
    $fields .= ",LineStatus='Unprocessed'";
    $fields .= ",CurrentStep=1";
    $sql = "INSERT INTO tblISInvLine SET ".$fields;
    $result = mysqli_query($insightDBLink,$sql);
    if($result) {
      $id = mysqli_insert_id($insightDBLink);
    }
  } else {
    $id = intval($_POST['ID']);
    $sql = "UPDATE tblISInvLine SET ".$fields." WHERE ID=".$id;
    mysqli_query($insightDBLink,$sql);
  }
  // 处理 InvoiceLine 数据
  $LineParam = $_POST['InvoiceLineParam'];
  if($LineParam!='' ) {
    $DataArr = explode(';', $LineParam);
    foreach($DataArr as $row ) {
      if($row=='') continue;
      // 更新数据库数据
      $LineArr = explode(':', $row );
      $LineSql = "UPDATE tblISInvLine SET InvoiceLine='".$LineArr[1]."' WHERE ID='".$LineArr[0]."'";
      mysqli_query($insightDBLink,$LineSql);
    }
  }
  
 //vv
 
 
 //vv 
  
  // 保存EventLog数据
  $EventLogJson = '';
  $EventLogRow = [];
  $EventLog = $_POST['EventLog'];
  if($EventLog!='') {
    $EventLogArr = explode('[;]', $EventLog);
    foreach ($EventLogArr as $row ) {
      if(trim($row)=="") continue;
      $dataArr = explode('[:]', $row);
      $DocType     = $dataArr[0];
      $Description = $dataArr[1];
      $Attach      = $dataArr[2];
      $eventLogSql = '';
      if($Attach != '' ) {
        $eventLogSql = "UPDATE tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$id."', ".
                "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                "Description='".$Description."' WHERE ID='".intval($Attach)."'";
      } else {
        $eventLogSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$id."', ".
                "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                "Description='".$Description."' ";
      }
      $result = mysqli_query($insightDBLink,$eventLogSql);
      if($result==true) {
        $EventLogRow[] = ['DocType'=>$DocType, 'Description'=>$Description, 'Attachment'=>$Attach];
      }
    }
    $EventLogJson = dyadicArrayToJson($EventLogRow);
  }
  if($EventLogJson=='') $EventLogJson = '[]';

  // 保存包数据后，重新查询出来
  $sql = "SELECT * FROM tblISInvLine WHERE ID=".$id;
  $InvoiceData = getOneRow($sql);
  // line status
  foreach($RoleAndStatusArr as $row ) {
    if($row['Sequence']==$InvoiceData['CurrentStep']) {
      $InvoiceData['LineStatus']=$row['Status'];
    }
  }

  
  $InvJson = assocArrayToJson($InvoiceData);
  $InvJson == "" ? '""':$InvJson;
  $rowid = $_POST['rowid'];

  $resultJson = '{"ID":"'.$id.'","rowid":"'.$rowid.'","RowData":'.$InvJson.',"EventLog":'.$EventLogJson.'}';
  echo $resultJson;
}

// 处理Invoice Line 的 CurrentStep
function saveInvoiceLineStep() { 
global $insightDBLink;
  $step   = intval($_POST['step']);
  $dataid = $_POST['dataid'];
  $rowid  = $_POST['rowid'];
  $inv_status_org  = $_POST['inv_status_org'];
  $inv_current_step_org = $_POST['inv_current_step_org'];
  $charged_amount = $_POST['charged_amount'];
  $RoleAndStatusArr = getInvoiceStatus();
  
  if($step>0) { 
    //$step = $step+1;
	if ($charged_amount>=0){
		$RecordType = "Charge";
	} elseif ($charged_amount<0){
		$RecordType = "CN";
	}
	$step = getNextISSequence($step,$RecordType,"",$dataid);
    //$sql = "UPDATE tblISInvLine SET CurrentStep='".$step."' WHERE ID='".$dataid."'";
	$sql = "UPDATE tblISInvLine SET CurrentStep='".$step."', LineStatus='' WHERE ID='".$dataid."'";
    if (mysqli_query($insightDBLink,$sql)) {
	
	  // handle invoice header's status
	  $inv_status = updateInvoiceStatus($dataid,$inv_status_org,"Submit",$inv_current_step_org);
    
	  foreach($RoleAndStatusArr as $row ) {
        if($row['Sequence']==$step) {
          $lineStatus=$row['Status'];
          $stepName = $row['RoleName'];
        }
      }
      $status_sql = "SELECT LineStatus FROM tblISInvLine WHERE ID='".$dataid."'";
      $Status = getOneCell($status_sql);
      if($Status!='') {
        $lineStatus = $lineStatus.' ('.$Status.')';
      }
      echo '{"ID":"'.$dataid.'","rowid":"'.$rowid.'","step":"'.$step.'","LineStatus":"'.$lineStatus.'","InvoiceStatus":"'.$inv_status.'"}';
    }
  }
}

// 处理 Line 的 Deny 状态
function SetInvoiceLineDeny() {
global $insightDBLink;
  $ActionCode = $_POST['ActionCode'];
  $RowDataId = $_POST['RowDataId'];
  $RowId = $_POST['RowId'];
  $inv_status_org  = $_POST['inv_status_org'];
  $inv_current_step_org = $_POST['inv_current_step_org'];
  $charged_amount = $_POST['charged_amount'];
  $RoleAndStatusArr = getInvoiceStatus();
  
  // 查询看看, Line 的 step 是否是 1
  $sql = "select CurrentStep from tblISInvLine Where ID=".$RowDataId;
  $step = getOneCell($sql);
  if(intval($step)>1) {
    //$CurrentStep = (intval($step)-1);
	if ($charged_amount>=0){
		$RecordType = "Charge";
	} elseif ($charged_amount<0){
		$RecordType = "CN";
	}
	$CurrentStep = getPerviousISSequence(intval($step),$RecordType,"",$RowDataId);
    $usql = "UPDATE tblISInvLine SET CurrentStep=".$CurrentStep.", LineStatus='Deny' WHERE ID=".$RowDataId;
    if (mysqli_query($insightDBLink,$usql)) {
	
	  // handle invoice header's status
	  $inv_status = updateInvoiceStatus($RowDataId,$inv_status_org,"Deny",$inv_current_step_org);
	
      foreach($RoleAndStatusArr as $row ) {
        if($row['Sequence']==$CurrentStep) {
          $lineStatus=$row['Status'];
          $stepName = $row['RoleName'];
        }
      }
      // 读取 Line 中当前行的 LineStatus
      $status_sql = "SELECT LineStatus FROM tblISInvLine WHERE ID=".$RowDataId;
      $Status = getOneCell($status_sql);
      if($Status!='') {
        $lineStatus = $lineStatus.' ('.$Status.')';
      }
      // AJAX 输出
      echo '{"RowDataId":"'.$RowDataId.'","Status":"'.$lineStatus.'","RowId":"'.$RowId.
		'","CurrentStep":"'.$CurrentStep.'","InvoiceStatus":"'.$inv_status.'"}';
    }
  }
}


// 读取CostItem信息
function ajaxCostItemInfo() {
  /*$VendorRef  = trim($_POST['VendorRef']);
  $VendorCode = trim($_POST['VendorCode']);
  $PoNum      = trim($_POST['PoNum']);
  $Currency   = trim($_POST['Currency']);
  $SignedCo   = trim($_POST['SignedCo']);*/
  $CostItemID = $_POST['CostItemID'];
  $PeriodQty = floatval($_POST['PeriodQty']);
  $AjaxMatchData = "[]";
  // 读取汇率列表
  $Exchang = getCurrencyExchange();
  $condtion = "";
  if($CostItemID!='') {
    $condtion.="and pcc.ID IN (".$CostItemID.") ";
  }
  /*
  if($VendorCode!='') {
    $condtion.="and VendorCode='".$VendorCode."' ";
  }
  if($PoNum!='') {
    $condtion.="and PONum like '%".$PoNum."%' ";
  }
  if($VendorRef!='') {
    $condtion.="and ( VendorDocNum like '%".$VendorRef."%' or VendorCircuitID like '%".$VendorRef."%') ";
  }
  if($Currency!='') {
    $condtion.="and Currency ='".$Currency."' ";
  }
  if($SignedCo!='') {
    $condtion.="and SignedCo ='".$SignedCo."' ";
  }*/

  $sql="";
  $sql .="SELECT DISTINCT pcc.ID as CostItemID, pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
  $sql .="pcc.UnitCost as OrUnitPrice, pcc.Quantity as OrQuantity, pcc.USDAmount as OrAmountUSD, (pcc.Quantity*pcc.UnitCost) as OrAmount, pcc.SignedCo, pcc.VendorCode, ";
  $sql .="(SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE tblPCReceipts.ConfirmFlag=1 AND tblPCReceipts.CostItemID=pcc.ID ) AS ReQuantity, ";
  $sql .="(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
  $sql .=", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
  //$sql .="FROM tblPCCostItem as pcc ";
  //$sql .="FROM tblPCCostItem as pcc, tblPCReceipts as pcr ";
  //$sql .="WHERE pcc.ID = pcr.CostItemID ".$condtion;
  $sql .="FROM tblPCCostItem pcc LEFT JOIN tblPCReceipts pcr ON pcc.ID = pcr.CostItemID WHERE 1 ".$condtion;
  
  // 查询数据并处理为 JSON 对象
  $CostItemData = getQueryResult($sql);
  // 处理 Receive Information
  foreach($CostItemData as $k=>$row) {
	$decimal = findDecimalsByCurrency($row['OrCurrency']);
	
    $CostItemData[$k]['CostItemID'] = CIID($CostItemData[$k]['CostItemID']);
	$CostItemData[$k]['CreateUser'] = getUserFullName($CostItemData[$k]['CreateUser'] ?? "");
	$CostItemData[$k]['LastUpdUser'] = getUserFullName($CostItemData[$k]['LastUpdUser'] ?? "");
    $CostItemData[$k]['OrAmount'] = floatval($row['OrUnitPrice']) * floatval($row['OrQuantity']);
    $CostItemData[$k]['ReAmount'] = floatval($row['OrUnitPrice']) * floatval($row['ReQuantity']);
    $CostItemData[$k]['ReAmountUSD'] = $CostItemData[$k]['ReAmount'] * floatval($Exchang[$row['OrCurrency']]);
    $CostItemData[$k]['ReAmountUSD'] = formatNumber($CostItemData[$k]['ReAmountUSD'],2,1);
	$CostItemData[$k]['OrAmountUSD'] = formatNumber($CostItemData[$k]['OrAmount'] * floatval($Exchang[$row['OrCurrency']]),2 ,1);
	
	$CostItemData[$k]['OrUnitPrice'] = formatNumber($row['OrUnitPrice'], 4, 1);
	$CostItemData[$k]['OrAmount'] = formatNumber($CostItemData[$k]['OrAmount'], $decimal, 1);
	$CostItemData[$k]['ReAmount'] = formatNumber($CostItemData[$k]['ReAmount'], $decimal, 1);
    
    // 查询 tblMatching 中的数据， 这里就是记录了已经付清的数据
    $pay_detail_id = '';
	$settled_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
					 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0)";
	$SettledArr = getOneRow($settled_sql);
	if(is_array($SettledArr) && count($SettledArr)>0 ){
		$CostItemData[$k]['SeQuantity'] = formatNumber(floatval($SettledArr['Quantity']),4,1);
		$CostItemData[$k]['SeAmount'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity']),$decimal,1);
		$CostItemData[$k]['SeAmountUSD'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity'])*floatval($Exchang[$row['OrCurrency']]),2,1);
		
	}
	$MaxQuantity = floatval($row['ReQuantity'])-floatval($SettledArr['Quantity']);
	if($MaxQuantity>$PeriodQty && $PeriodQty){
		$CostItemData[$k]['PaQuantity'] = $PeriodQty;
		$PaAmount = floatval($row['OrUnitPrice']) * $PeriodQty;
		$CostItemData[$k]['PaAmount'] = formatNumber($PaAmount,$decimal,1);
		$CostItemData[$k]['SeAmountUSD'] = formatNumber($PaAmount*floatval($Exchang[$row['OrCurrency']]),2,1);
	}

  }
  $AjaxCostItemData = dyadicArrayToJson($CostItemData);  
  
  // 读取第四层数据
  $CostItemIDArr = [];
  foreach($CostItemData as $row ) {
    //$CostItemIDArr[] = $row['CostItemID'];
	$row['CostItemID'] = preg_replace("/([^0-9])/", '', $row['CostItemID']);
	$row['CostItemID'] = preg_replace("/(^0*)/", '', $row['CostItemID']);
	$CostItemIDArr[] = $row['CostItemID'];
  }
  if( count($CostItemIDArr)>0 ) {
    $matching_sql = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CostItemIDArr).") and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
    $MatchData = getQueryResult($matching_sql);
    // 处理第四层数据， 计算某个收货已经付了多少，还剩余多少
    foreach($MatchData as $k=>$row ) {
      //$sql = "SELECT SUM(MatchQty) AS Qty FROM tblISMatchReceipt WHERE ReceiptID=".$row['ReceiptID'];
      $sql = "SELECT SUM(MatchQty) AS Qty FROM tblISMatchReceipt as r, tblISMatchCI as m WHERE m.ID = r.CIMatchID AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0) AND ReceiptID=".$row['ReceiptID'];
	  $SettledQty = getOneCell($sql);
      $MatchData[$k]['SeQuantity'] = formatNumber($SettledQty);
      $MatchData[$k]['SeRemainingQuantity'] = formatNumber($row['ReQuantity'] - $SettledQty);
	  
	  //fung edit 19/03/10
	  
	  if($MatchData[$k]['SeQuantity'] == '' || $MatchData[$k]['SeQuantity'] == 0){
		$MatchData[$k]['SeQuantity'] = '0';
      }
	  
	  if($MatchData[$k]['SeRemainingQuantity'] <= 0){
		$MatchData[$k]['SeRemainingQuantity'] = '0';
      }
	  
	  //edit end
	$MatchData[$k]['CostItemID'] = CIID($MatchData[$k]['CostItemID']);
	$MatchData[$k]['ConfirmDate'] = returnConfirmDate($MatchData[$k]['ReDateFrom'],$MatchData[$k]['ConfirmDate']);
	$MatchData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($MatchData[$k]['ReDateFrom']));
	$MatchData[$k]['ReDateTo'] = date('d-M-Y',strtotime($MatchData[$k]['ReDateTo']));
    }
    // myLog(var_export($MatchData, true) );
    $AjaxMatchData = dyadicArrayToJson($MatchData);
  }
  
  // 输出 AJAX 内容
  echo '{"CostItem":'.$AjaxCostItemData.',"Match":'.$AjaxMatchData.'}';
}

// 根据 CostItemId 读取 CostItem 及 Receiving 信息
function ajaxCostItemFromID() {
  $CostItemId = $_REQUEST['CostItemID'];
  $RowId = $_REQUEST['RowId'];
  $Currency = trim($_REQUEST['Currency']);
   // 读取汇率列表
  $Exchang = getCurrencyExchange();
  // 去除字母和前导零
  $CostItemId = preg_replace("/([^0-9])/", '', $CostItemId);
  $CostItemId = preg_replace("/(^0*)/",    '', $CostItemId);
  $AjaxMatchData = "[]";
  
  $sql="";
  $sql .="SELECT ID as CostItemID, pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
  $sql .="pcc.UnitCost as OrUnitPrice, pcc.Quantity as OrQuantity, pcc.USDAmount as OrAmountUSD, (pcc.Quantity*pcc.UnitCost) as OrAmount, pcc.SignedCo, pcc.VendorCode, ";
  $sql .="(SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE tblPCReceipts.ConfirmFlag=1 AND tblPCReceipts.CostItemID=pcc.ID ) AS ReQuantity, ";
  $sql .="(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
  $sql .=", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
  $sql .="FROM tblPCCostItem as pcc ";
  $sql .="WHERE ID=".intval($CostItemId)." AND Currency ='".$Currency."'";
  $CostItemData = getQueryResult($sql);
   // 处理 Receive Information
  foreach($CostItemData as $k=>$row) {
  	  /*
	  $CostItemData[$k]['CreateUser'] = getUserFullName($CostItemData[$k][CreateUser]);
	  $CostItemData[$k]['LastUpdUser'] = getUserFullName($CostItemData[$k][LastUpdUser]);
	  $CostItemData[$k]['CreateDate'] = $CostItemData[$k]['CreateDate'];
	  $CostItemData[$k]['LastUpdDate'] = $CostItemData[$k]['LastUpdDate'];
	  */
	$CostItemData[$k]['CostItemID'] = CIID($CostItemData[$k]['CostItemID']);
    $CostItemData[$k]['OrAmount'] = floatval($row['OrUnitPrice']) * floatval($row['OrQuantity']);
    $CostItemData[$k]['ReAmount'] = floatval($row['OrUnitPrice']) * floatval($row['ReQuantity']);
    $CostItemData[$k]['ReAmountUSD'] = $CostItemData[$k]['ReAmount'] * floatval($Exchang[$row['OrCurrency']]);
    $CostItemData[$k]['ReAmountUSD'] = formatNumber($CostItemData[$k]['ReAmountUSD'],2,1);
	$CostItemData[$k]['OrAmountUSD'] = formatNumber($CostItemData[$k]['OrAmount'] * floatval($Exchang[$row['OrCurrency']]),2 ,1);
    // 查询 tblMatching 中的数据， 这里就是记录了已经付清的数据
    $pay_detail_id = '';
	$settled_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
					 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0)";
      $SettledArr = getOneRow($settled_sql);
      if(is_array($SettledArr) && count($SettledArr)>0 ){		
        $CostItemData[$k]['SeQuantity'] = formatNumber(floatval($SettledArr['Quantity']),2,1);
        $CostItemData[$k]['SeAmount'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity']),2,1);
        $CostItemData[$k]['SeAmountUSD'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity'])*floatval($Exchang[$row['OrCurrency']]),2,1);
      }

  }
  $AjaxCostItemData = dyadicArrayToJson($CostItemData);
  
  if ($AjaxCostItemData!="[]"){
  // 读取第四层数据
  $matching_sql = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, DateTo AS ReDateTo, ConfirmFlag ".
       "FROM tblPCReceipts WHERE CostItemID=".$CostItemId." and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
  $MatchData = getQueryResult($matching_sql);
  // 处理第四层数据， 计算某个收货已经付了多少，还剩余多少
  foreach($MatchData as $k=>$row ) {
    $sql = "SELECT SUM(MatchQty) AS Qty FROM tblISMatchReceipt as r, tblISMatchCI as m WHERE m.ID = r.CIMatchID AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0) AND ReceiptID=".$row['ReceiptID'];
    $SettledQty = getOneCell($sql);
	$MatchData[$k]['CostItemID'] = CIID($MatchData[$k]['CostItemID']);
    $MatchData[$k]['SeQuantity'] = formatNumber($SettledQty);
    $MatchData[$k]['SeRemainingQuantity'] = formatNumber($row['ReQuantity'] - $SettledQty);
	$MatchData[$k]['ConfirmDate'] = returnConfirmDate($MatchData[$k]['ReDateFrom'],$MatchData[$k]['ConfirmDate']);
	$MatchData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($MatchData[$k]['ReDateFrom']));
	$MatchData[$k]['ReDateTo'] = date('d-M-Y',strtotime($MatchData[$k]['ReDateTo']));
  }
  // myLog(var_export($MatchData, true) );
  
  $AjaxMatchData = dyadicArrayToJson($MatchData);
  }
  // 输出 AJAX 内容
  echo '{"RowId":"'.$RowId.'","CostItem":'.$AjaxCostItemData.',"Match":'.$AjaxMatchData.'}';
}

// 读取OriginalInvoice信息
function ajaxOriginalInvoiceInfo() {
	$InvoiceLineId = trim($_REQUEST['InvoiceLineID']);
	//$Currency = trim($_POST['Currency']);
	$SignedCo = trim($_REQUEST['SignedCo']);
	/*$VendorCode = trim($_POST['VendorCode']);
	$PoNum = trim($_POST['PoNum']);
	$VendorRef = trim($_POST['VendorRef']);
	$InvoiceNum = strtoupper(preg_replace("/[^A-Za-z0-9]/", "", $VendorRef));*/
	$ID = explode(",",$_REQUEST['ID']);
	$OffSetLineID = [];
	$CreditBackOIS = [];
	$CreditBackCIID = [];
	foreach($ID as $value ) {
		$pos = strpos($value, ":");
		$pos2 = strpos($value, "-");
		if ($pos>0) {
			$OffSetLineID[] = substr($value, $pos+1);
		} elseif($pos2>0) {			
			$CreditBackOIS[] = substr($value, 0, $pos2);
			$CreditBackCIID[] = substr($value, $pos2+1);
		}
    }
	
	$AjaxInvoiceData = "[]";
	$VCNchLineData = [];
	// 读取汇率列表
	$Exchang = getCurrencyExchange();
	$where='1=1 ';
	//$having='1=1 ';

  	/*if($SignedCo!='') {
      $where.="and iv.SignedCo='".$SignedCo."' ";
    }
    if($VendorCode!='') {
      $where.="and iv.VendorCode='".$VendorCode."' ";
    }
	if($Currency!='') {
	  $where.="and iv.Currency ='".$Currency."' ";
	}
*/
	if (count($OffSetLineID)>0){
		for ($k=0 ;$k<count($OffSetLineID);$k++){
			$InvLineWithHoldAmount = calInvLineWithholdAmount($OffSetLineID[$k]);
			if ($InvLineWithHoldAmount>0){
                            
                                // [20150813:Ken:IT28187] Get a GLCode by function
                                $invLineGLCode = getInvLineGLCode($InvoiceLineId,$SignedCo);
                            
				$CNOffSetSQL = "";
				$CNOffSetSQL .= "SELECT ($InvoiceLineId) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID, ";
				$CNOffSetSQL .= "($InvLineWithHoldAmount) as WithholdAmount, iv.Currency, ";
				//$CNOffSetSQL .= "(SELECT Description FROM tblGenericCode where CodeType='SysDefault' AND CodeCat='VOGLCode' AND CodeValue='$SignedCo' LIMIT 1) as GLCode ";
                                $CNOffSetSQL .= "'$invLineGLCode' as GLCode ";
				$CNOffSetSQL .= "FROM tblISInvoice as iv, tblISInvLine as il ";
				//$CNOffSetSQL .= "WHERE iv.ID = il.InvoiceID AND il.CurrentStep = '2' ";
				$CNOffSetSQL .= "WHERE iv.ID = il.InvoiceID AND il.CurrentStep IN (4,11,12) ";
				$CNOffSetSQL .= "AND il.ID ='".$OffSetLineID[$k]."' AND ".$where; 

				$CNOffSetresult = [];
				$CNOffSetresult = getQueryResult($CNOffSetSQL);
				if (count($CNOffSetresult)>0){
					array_splice($VCNchLineData, count($VCNchLineData), 0, $CNOffSetresult);
				}
			}
		}
	}
//echo "CNOffSetSQL : ". $CNOffSetSQL."<br><br>";        
	
	/*if($VendorRef!='') {
		$where.="and ((pcc.VendorDocNum like '%".$VendorRef."%' or pcc.VendorCircuitID like '%".$VendorRef."%') $whereInvoiceNum )";
		//$having.="and ( VendorDocNum like '%".$VendorRef."' or VendorCircuitID like '%".$VendorRef."') ";
	}
	if($PoNum!='') {
		$where.="and pcc.PONum like '%".$PoNum."%' ";
		//$having.="and PONum like '".$PoNum."%' ";
	}*/
	$CostItemIDArr = [];
	if (count($CreditBackOIS)>0){
		$CNCreditBackcostitem_sql  = "SELECT ($InvoiceLineId) as InvLineID, m.ID as ID2, m.CostItemID, il.ID as OInvLineID, il.InvoiceID as OriginalInvoiceID, ";
		$CNCreditBackcostitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
		$CNCreditBackcostitem_sql .= "pcc.UnitCost as PaidUnitPrice, pcc.SignedCo, pcc.VendorCode, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode,  ";
		//$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		//tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		//(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=m.CostItemID) AS PaidQuantity, ";
		//$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		//tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		//(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=m.CostItemID) AS PaidAmount, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and tblISVoucher.VoucherPostDate is NOT NULL and tblISMatchCI.CostItemID=m.CostItemID) AS PaidQuantity, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and tblISVoucher.VoucherPostDate is NOT NULL and tblISMatchCI.CostItemID=m.CostItemID) AS PaidAmount, ";
		$CNCreditBackcostitem_sql .= "(Select DMNum from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and (VoucherID is NOT NULL or VoucherID>0) and tblISVoucher.DMPostDate is NOT NULL and tblISMatchCI.CostItemID=m.CostItemID and tblISMatchCI.OriginalInvoiceID = OriginalInvoiceID LIMIT 1) AS DebitMemoNo, ";
		$CNCreditBackcostitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
		$CNCreditBackcostitem_sql .= "FROM tblISInvoice as iv, tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as pcc, tblISVoucher as v ";
		$CNCreditBackcostitem_sql .= "WHERE iv.ID = il.InvoiceID AND il.ID = m.InvLineID AND m.CostItemID = pcc.ID AND v.ID = m.VoucherID ";
		//$CNCreditBackcostitem_sql .= "AND il.RecordType='Charge' AND v.DisbursementID > 0 AND ".$where." AND il.InvoiceID IN (".implode(',', $CreditBackOIS).") AND pcc.ID IN (".implode(',', $CreditBackCIID).") GROUP BY iv.ID, m.CostItemID ";
		$CNCreditBackcostitem_sql .= "AND il.RecordType='Charge' AND v.VoucherPostDate is NOT NULL AND ".$where." AND il.InvoiceID IN (".implode(',', $CreditBackOIS).") AND pcc.ID IN (".implode(',', $CreditBackCIID).") GROUP BY iv.ID, m.CostItemID ";
		
		$result = [];
		$result = getQueryResult($CNCreditBackcostitem_sql);

		$OInvLineIDArr = [];
		$OriginalInvoiceIDArr = [];
		foreach($result as $row ) {
			$OriginalInvoiceIDArr[] = $row['OriginalInvoiceID'];
			$CostItemIDArr[] = $row['CostItemID'];
			$OInvLineIDArr[] = $row['OInvLineID'];
		}
		
		if (count($result)>0){
			array_splice($VCNchLineData, count($VCNchLineData), 0, $result);
		}

		if(count($OriginalInvoiceIDArr) > 0){
			$filterresult = [];
			$filterSQL = "SELECT ".
			"(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN (".implode(',', $OriginalInvoiceIDArr).") AND CostItemID = m.CostItemID ) as CrdQuantity, ".
			"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN (".implode(',', $OriginalInvoiceIDArr).") AND CostItemID = m.CostItemID ) as CrdAmount ".
			"FROM tblISMatchCI as m WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$InvoiceLineId";
			$filterresult = getQueryResult($filterSQL);
			$CrdQuantity = $filterresult[0]['CrdQuantity'];
			$CrdAmount = $filterresult[0]['CrdAmount'];
			$CrdAmount = ($CrdAmount==0)?0:$CrdAmount;
		}
	}
  // 处理 Receive Information
  foreach($VCNchLineData as $k=>$row) {
    
	if (($row['ID2'] ?? "")!=""){
		$decimal = findDecimalsByCurrency($row['PaidCurrency']);
		$VCNchLineData[$k]['PaidAmountUSD'] = formatNumber($row['PaidAmount']*$Exchang[$row['PaidCurrency']], 2, 1);
		$VCNchLineData[$k]['CrdQuantity'] = ($CrdQuantity==0)?0:formatNumber($CrdQuantity, 4);		
		$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber($CrdAmount*$Exchang[$row['PaidCurrency']], 2, 1);
		$VCNchLineData[$k]['CostItemID'] = CIID($VCNchLineData[$k]['CostItemID']);
		
		$VCNchLineData[$k]['CrdAmount'] = formatNumber($CrdAmount, $decimal, 1);
		$VCNchLineData[$k]['PaidAmount'] = formatNumber($row['PaidAmount'], $decimal, 1);
		$VCNchLineData[$k]['PaidUnitPrice'] = formatNumber($row['PaidUnitPrice'], 4, 1);
	} else {
		$decimal = findDecimalsByCurrency($row['Currency']);
		$VCNchLineData[$k]['WithholdAmountUSD'] = ($row['WithholdAmount']!="")?formatNumber($row['WithholdAmount']*$Exchang[$row['Currency']], 2, 1):"";
		$VCNchLineData[$k]['WithholdAmount'] = formatNumber($row['WithholdAmount'], $decimal, 1);
	}
	$VCNchLineData[$k]['CNType'] = ($row['OriginalInvLine']=="" || $row['OriginalInvLine']==0)?"Refund":"Offset";
  }
  
  $AjaxInvoiceData = dyadicArrayToJson($VCNchLineData);
  $AjaxCNMatchData = "[]";
  
  // 读取第四层CN数据
  $CNMchLineData = []; 

  if(count($CostItemIDArr)>0 ) {
  	$CNmachlineresult = [];
	for ($j=0 ;$j<count($CostItemIDArr);$j++){
	
		$CNmachline_sql = "SELECT $OriginalInvoiceIDArr[$j] as OriginalInvoiceID, m.ReceiptID, r.CostItemID, r.ReceiveDate, ".
		"r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
		//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID = $OInvLineIDArr[$j] AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
		"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID = $OInvLineIDArr[$j] AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.VoucherPostDate is NOT NULL) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
		"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID = $CostItemIDArr[$j] AND OriginalInvoiceID = $OriginalInvoiceIDArr[$j] ) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
		"FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISMatchCI as c ".
		"WHERE r.CostItemID = $CostItemIDArr[$j] AND c.InvLineID = $OInvLineIDArr[$j] AND c.ID = m.CIMatchID and m.ReceiptID=r.ID GROUP BY m.ReceiptID,r.CostItemID ORDER BY ReDateFrom, ReDateTo ASC";	
		
		$CNmachlineresult = getQueryResult($CNmachline_sql);
			
		if (count($CNmachlineresult)>0){
			array_splice($CNMchLineData, count($CNMchLineData), 0, $CNmachlineresult);
		}
		
	}
//echo "CNmachline_sql : ".$CNmachline_sql."<br><br>";

	foreach($CNMchLineData as $k=>$row ) {
		$MCrdRemainingQuantity = formatNumber($row['MPaidQuantity'] + ($row['MCrdQuantity']));
		
		$CNMchLineData[$k]['MPaidQuantity'] = ($row['MPaidQuantity']==0)?0:formatNumber($row['MPaidQuantity']);
		$CNMchLineData[$k]['MCrdQuantity'] = ($row['MCrdQuantity']==0)?0:formatNumber($row['MCrdQuantity']);
		$CNMchLineData[$k]['MCrdRemainingQuantity'] = ($MCrdRemainingQuantity==0)?0:$MCrdRemainingQuantity;
		$CNMchLineData[$k]['ConfirmDate'] = returnConfirmDate($CNMchLineData[$k]['ReDateFrom'],$CNMchLineData[$k]['ConfirmDate']);
		$CNMchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateFrom']));
		$CNMchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateTo']));
		$CNMchLineData[$k]['CostItemID'] = CIID($CNMchLineData[$k]['CostItemID']);
	}
  
    $AjaxCNMatchData = dyadicArrayToJson($CNMchLineData);
  }
 
  // 输出 AJAX 内容
  //echo '{"OriginalInvoice":'.$AjaxInvoiceData.',"CNMatch":'.$AjaxCNMatchData.',"DEBUG":'.$CNCreditBackcostitem_sql.'}';
  echo '{"OriginalInvoice":'.$AjaxInvoiceData.',"CNMatch":'.$AjaxCNMatchData.'}';
}

// 根据 CostItemId/Original IS+Original Line 读取 OriginalInvoice 及 OriginalInvoice Receiving 信息
function ajaxOriginalInvoiceFromID() {
	$InvoiceLineId = $_REQUEST['InvoiceLineId'];
	$CostItemId = $_REQUEST['CostItemID'];
	$RowId = $_REQUEST['RowId'];
	$Currency = trim($_REQUEST['Currency']);
	$SignedCo = trim($_REQUEST['SignedCo']);
	$VendorCode = trim($_REQUEST['VendorCode']);
	$VCNchLineData = [];
	$AjaxCNCostItemData = "[]";
	$AjaxCNMatchData = "[]";
	// 读取汇率列表
	$Exchang = getCurrencyExchange();
	
	if($Currency!='') {
	  $condition.="and iv.Currency ='".$Currency."' ";
	}
	if($SignedCo!='') {
      $condition.="and iv.SignedCo='".$SignedCo."' ";
    }
	if($VendorCode!='') {
      $condition.="and iv.VendorCode='".$VendorCode."' ";
    }
	
	$pos = strpos($CostItemId, ":");	
	if ($pos !== false) {
		//Original IS+Original Line
		$OIS = substr($CostItemId, 0, $pos);
		$OLine = substr($CostItemId, $pos+1);
		
		if ($OIS!="" && $OLine!=""){
			$InvLineWithHoldAmount = calInvLineWithholdAmount($OLine);
			if ($InvLineWithHoldAmount>0){
                            
                                // [20150813:Ken:IT28187] Get a GLCode by function
                                $invLineGLCode = getInvLineGLCode($InvoiceLineId,$SignedCo);
                            
				$CNOffSetSQL = "";
				$CNOffSetSQL .= "SELECT ($InvoiceLineId) AS InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID, ";
				$CNOffSetSQL .= "($InvLineWithHoldAmount) as WithholdAmount, ";
				//$CNOffSetSQL .= "(SELECT Description  FROM tblGenericCode where CodeType='SysDefault' AND CodeCat='VOGLCode' AND CodeValue='$SignedCo' LIMIT 1) as GLCode ";
                                $CNOffSetSQL .= "'$invLineGLCode' as GLCode ";
				$CNOffSetSQL .= "FROM tblISInvLine as il, tblISInvoice as iv ";
				//$CNOffSetSQL .= "WHERE iv.ID=il.InvoiceID AND iv.InvCurrentStep = il.CurrentStep AND iv.InvCurrentStep = '2' AND il.ID ='".$OLine."' ".$condition; 
				$CNOffSetSQL .= "WHERE iv.ID=il.InvoiceID AND il.CurrentStep = '2' AND il.ID ='".$OLine."' ".$condition; 
				$VCNchLineData = getQueryResult($CNOffSetSQL);
			}
			
			foreach($VCNchLineData as $k=>$row) {
				$VCNchLineData[$k]['WithholdAmountUSD'] = ($row['WithholdAmount']!="")?formatNumber($row['WithholdAmount']*$Exchang[$Currency], 2, 1):"";
			}
			$AjaxCNCostItemData = dyadicArrayToJson($VCNchLineData);
		}
	} else {
		//CostItemId
		$pos2 = strpos($CostItemId, ",");
		$OIS = substr($CostItemId, 0, $pos2);
		$CIID = substr($CostItemId, $pos2+1);
		$condition = '';
		if($CostItemId!='') {
			$condition.="and py.CostItemID ='".$CIID."' ";
		}
	  
		$CNCreditBackcostitem_sql = "";
		$CNCreditBackcostitem_sql .= "SELECT ($InvoiceLineId) as InvLineID, py.ID as ID2, py.CostItemID, il.ID as OInvLineID, ";
		$CNCreditBackcostitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
		$CNCreditBackcostitem_sql .= "pcc.UnitCost as PaidUnitPrice, ";
		$CNCreditBackcostitem_sql .= "pcc.SignedCo, pcc.VendorCode, ";
		//$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		//tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		//(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, ";
		//$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		//tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		//(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and tblISVoucher.VoucherPostDate is NOT NULL and tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and tblISVoucher.VoucherPostDate is NOT NULL and tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID =ID2 ) AND CostItemID = py.CostItemID AND ID !=ID2 ) as CrdQuantity, ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID =ID2 ) AND CostItemID = py.CostItemID AND ID !=ID2 ) as CrdAmount, ";
		$CNCreditBackcostitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
		$CNCreditBackcostitem_sql .= ", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
		$CNCreditBackcostitem_sql .= ", il.InvoiceID as OriginalInvoiceID ";
		$CNCreditBackcostitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISInvLine as il, tblISVoucher as v, tblISInvoice as iv ";
		//$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID =".$InvoiceLineId.")) AND tblISInvLine.RecordType = 'Charge')"; 
		$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE InvoiceID = $OIS AND tblISInvLine.RecordType = 'Charge')"; 
		//$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID AND iv.ID = il.InvoiceID AND v.DisbursementID > 0 ".$condition." GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";
		$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID AND iv.ID = il.InvoiceID AND v.VoucherPostDate is NOT NULL ".$condition." GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";
		
		//$filed = 'il.ID,il.InvoiceID,il.VendorRef,iv.InvoiceNum,ppc.ID,ppc.SignedCo,ppc.VendorCode,ppc.SRNum,ppc.PONum,ppc.Currency,ppc.UnitCost,ppc.Quantity,ppc.StartDate,'.
		//'ppc.EndDate,ppc.ItemStatus, ppc.RequestUser,ppc.PopID,ppc.PCCWGServiceID';
		//$CNCreditBackcostitem_sql = "SELECT ".$filed." FROM tblISInvoice as iv, tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as ppc WHERE iv.ID = il.InvoiceID AND il.ID = m.InvLineID AND m.CostItemID = ppc.ID AND il.RecordType='Charge' AND ".$where." GROUP BY iv.ID, m.CostItemID HAVING ".$having;
		
		$VCNchLineData = getQueryResult($CNCreditBackcostitem_sql);
		
		$filterresult = [];
		$filterSQL = "SELECT ID as tempid, ".
		//"(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdQuantity, ".
		//"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdAmount ".
		//"FROM tblISMatchCI as m WHERE InvLineID IN(SELECT tblISInvLine.ID FROM tblISInvLine, tblISMatchCI WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND CostItemID = $CIID AND InvoiceID = $OIS AND tblISInvLine.RecordType = 'Charge')";
		"(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID = $OIS AND CostItemID = m.CostItemID ) as CrdQuantity, ".
		"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID = $OIS AND CostItemID = m.CostItemID ) as CrdAmount ".
		"FROM tblISMatchCI as m WHERE InvLineID IN(SELECT tblISInvLine.ID FROM tblISInvLine, tblISMatchCI WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND CostItemID = $CIID AND InvoiceID = $OIS AND tblISInvLine.RecordType = 'Charge')";
		//"FROM tblISMatchCI as m WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$InvoiceLineId";
		$filterresult = getQueryResult($filterSQL);
		$tempid = $filterresult[0]['tempid'];
		$CrdQuantity = $filterresult[0]['CrdQuantity'];
		$CrdAmount = $filterresult[0]['CrdAmount'];

	  
		// 处理 Receive Information
		foreach($VCNchLineData as $k=>$row) {
			$VCNchLineData[$k]['PaidAmountUSD'] = formatNumber($row['PaidAmount']*$Exchang[$row['PaidCurrency']], 2, 1);
			$VCNchLineData[$k]['CrdQuantity'] = ($CrdQuantity==0)?0:formatNumber($CrdQuantity, 4);
			$VCNchLineData[$k]['CrdAmount'] = ($CrdAmount==0)?0:formatNumber($CrdAmount, 4);
			$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber($VCNchLineData[$k]['CrdAmount']*$Exchang[$row['PaidCurrency']], 2, 1);
			$VCNchLineData[$k]['CostItemID'] = CIID($VCNchLineData[$k]['CostItemID']);
		}
		$AjaxCNCostItemData = dyadicArrayToJson($VCNchLineData);
	  
	    if ($AjaxCNCostItemData!="[]"){
			$CostItemIDArr = [];
			$OInvLineIDArr = [];
			foreach($VCNchLineData as $row ) {
				if ($row['ID2']!=""){
					$row['CostItemID'] = preg_replace("/([^0-9])/", '', $row['CostItemID']);
					$row['CostItemID'] = preg_replace("/(^0*)/", '', $row['CostItemID']);
					$CostItemIDArr[] = $row['CostItemID'];
					$OInvLineIDArr[] = $row['OInvLineID'];
				}
			}
			// 读取第四层数据
			$CNmachline_sql = "SELECT m.ReceiptID, r.CostItemID, r.ReceiveDate, ".
			"r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(".implode(',', $OInvLineIDArr).") AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(".implode(',', $OInvLineIDArr).") AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.VoucherPostDate is NOT NULL) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID=(SELECT CostItemID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND ID != $CNCIMatchIDArr[$j]) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID IN(".implode(',', $CostItemIDArr).") AND ID != $tempid ) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID IN(SELECT CostItemID FROM tblISMatchCI WHERE ID = c.ID) AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = c.ID) AND ID != c.ID) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID = $CIID AND OriginalInvoiceID =$OIS ) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			//"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID =(SELECT CostItemID FROM tblISMatchCI WHERE ID = '".$tempid."') AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND ID != $CNCIMatchIDArr[$j]) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			"FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISMatchCI as c ".
			"WHERE r.CostItemID in (".implode(',', $CostItemIDArr).") AND c.InvLineID IN (".implode(',', $OInvLineIDArr).") AND c.ID = m.CIMatchID and m.ReceiptID=r.ID GROUP BY m.ReceiptID,r.CostItemID ORDER BY ReDateFrom, ReDateTo ASC";
			//"WHERE r.CostItemID in (".implode(',', $CostItemIDArr).") AND c.ID = m.CIMatchID and m.ReceiptID=r.ID GROUP BY m.ReceiptID,r.CostItemID ORDER BY ReDateFrom, ReDateTo ASC";

			$CNMchLineData = [];
			//$CNmachline_sql = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CostItemIDArr).") and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
			$CNMchLineData = getQueryResult($CNmachline_sql);
			
			foreach($CNMchLineData as $k=>$row ) {
				$MCrdRemainingQuantity = formatNumber($row['MPaidQuantity'] + ($row['MCrdQuantity']));
			
				$CNMchLineData[$k]['MPaidQuantity'] = ($row['MPaidQuantity']==0)?0:formatNumber($row['MPaidQuantity']);
				$CNMchLineData[$k]['MCrdQuantity'] = ($row['MCrdQuantity']==0)?0:formatNumber($row['MCrdQuantity']);
				$CNMchLineData[$k]['MCrdRemainingQuantity'] = ($MCrdRemainingQuantity==0)?0:$MCrdRemainingQuantity;
				$CNMchLineData[$k]['ConfirmDate'] = returnConfirmDate($CNMchLineData[$k]['ReDateFrom'],$CNMchLineData[$k]['ConfirmDate']);
				$CNMchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateFrom']));
				$CNMchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateTo']));
				$CNMchLineData[$k]['CostItemID'] = CIID($CNMchLineData[$k]['CostItemID']);
			}
			$AjaxCNMatchData = dyadicArrayToJson($CNMchLineData);
		}
	}
	
  
  // 输出 AJAX 内容
  //echo '{"RowId":"'.$RowId.'","CostItem":'.$AjaxCNCostItemData.',"Match":'.$AjaxCNMatchData.',"SQL":'.$CNmachline_sql.'}';
  echo '{"RowId":"'.$RowId.'","OriginalInvoice":'.$AjaxCNCostItemData.',"CNMatch":'.$AjaxCNMatchData.'}';
}


// 删除已经上传的附件信息
function moveAttach() {
global $insightDBLink;
  $AttachId = $_POST['AttachId'];
  $dataSql = "SELECT Attachment FROM tblPCEventLog WHERE ID=".$AttachId;
  $moveSql = "DELETE FROM tblPCEventLog WHERE ID=".$AttachId;
  $AttachData = getOneRow($dataSql);
  $result = mysqli_query($insightDBLink,$moveSql);
  // 删除上传的文件
  if($result){
    $FilePath = realpath('.').'/file/'.$AttachData['Attachment'];
    if(is_file($FilePath)){
      unlink($FilePath);
    }
  }
}

// 设置 Invoice Line 的状态
function setInvLineStatus() {
global $insightDBLink;
  $ActionCode = $_POST['ActionCode'];
  $RowDataId = $_POST['RowDataId'];
  $RowId = $_POST['RowId'];
  $CurrentStep = $_POST['CurrentStep'];
  $inv_status_org  = $_POST['inv_status_org'];
  $inv_current_step_org = $_POST['inv_current_step_org'];
  $Status = '';
  switch($ActionCode) {
    case '11':
      $Status='Verified';
      break;
    case '21':
      $Status='On-hold';
      break;
    case '31':
      $Status='Disputed';
      break;
    case '41':
      $Status='Dropped';
      break;
    case '12':
    case '22':
    case '32':
    case '42':
      $Status='';
      break;
  }
  $sql = "UPDATE tblISInvLine SET LineStatus='".$Status."' WHERE ID=".$RowDataId;
  if(mysqli_query($insightDBLink,$sql)) {
  
    $inv_status = updateInvoiceStatus($RowDataId,$inv_status_org,$Status,$inv_current_step_org);
	
    $RoleAndStatusArr = getInvoiceStatus();
    foreach($RoleAndStatusArr as $row ) {
      if($row['Sequence']==$CurrentStep) {
        $lineStatus=$row['Status'];
      }
    }
    if($Status!='') {
      $lineStatus = $lineStatus.' ('.$Status.')';
    }
    //echo '{"RowDataId":"'.$RowDataId.'","StatusName":"'.$lineStatus.'","Status":"'.$Status.'","RowId":"'.$RowId.'" }';
	echo '{"RowDataId":"'.$RowDataId.'","StatusName":"'.$lineStatus.'","Status":"'.$Status.'","RowId":"'.$RowId.'","InvoiceStatus":"'.$inv_status.'"}';
  }
}

function getPaytoCodeAuto() {
  $paytoArr = getPayToCode();
  if(!empty($paytoArr) && isset($paytoArr[0]['PayToCode']) && $paytoArr[0]['PayToCode'] != '') {
    echo $paytoArr[0]['PayToCode'];
  }
}

function checkDupInvNum() {
global $insightDBLink;
	$vendor_code 	= $_REQUEST["vendor_code"];
	$inv_num 		= $_REQUEST["inv_num"];
	$inv_num_clean 	= strtoupper(preg_replace("/[^A-Za-z0-9]/", "", $inv_num)); // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
	$is_id 			= ($_REQUEST["is_id"] ?? null);
	$is_id_str		= $is_id ? "AND ID <> $is_id" : "";
	
	$sql = "SELECT GroupID FROM tblVendor WHERE EpicorCode = '$vendor_code'";
	$query = mysqli_query($insightDBLink,$sql); 
	$group_id = mysql_result($query,0); 
	
	if ($group_id==null) {
		$arr_codes[] = $vendor_code;
	} else {
		$sql = "SELECT EpicorCode FROM tblVendor WHERE GroupID = '$group_id'";
		$query = mysqli_query($insightDBLink,$sql); 
		while ($value = mysqli_fetch_array($query)) {
			$arr_codes[] = $value["EpicorCode"];
		}
	}
	$str_codes = "'".implode("','", $arr_codes)."'"; 

	// check same vendor and invoice number - tblISOldInvoice – error – return 2
	$sql = "SELECT VendorCode, '$inv_num_clean' AS NormalizedInvoiceNum, 'error' AS message
		FROM tblISOldInvoice WHERE VendorCode = '$vendor_code' AND InvoiceNum = '$inv_num'";
	if ($row = getOneRow($sql)) {
		echo assocArrayToJson($row);
		return;
	}
	// check same vendor and invoice number - tblISInvoice – error – return 4
	$sql = "SELECT CONCAT('IS',LPAD(ID,8,0)) AS ID, VendorCode, (SELECT CoName FROM tblRegisteredCo WHERE Active=1 AND ID = SignedCo) AS SignedCo, '$inv_num_clean' AS NormalizedInvoiceNum, 'error' AS message 
		FROM tblISInvoice WHERE VendorCode = '$vendor_code' AND InvoiceNum = '$inv_num' AND InvCurrentStep <> 0 $is_id_str";
	if ($row = getOneRow($sql)) {
		echo assocArrayToJson($row);
		return;
	}
	// check same vendor, same group, and normalized invoice number - tblISOldInvoice - warning – return 2
	$sql = "SELECT VendorCode, '$inv_num_clean' AS NormalizedInvoiceNum, 'warning' AS message
		FROM tblISOldInvoice WHERE VendorCode IN ($str_codes) AND NormalizedInvoiceNum = '$inv_num_clean'";
	if ($row = getOneRow($sql)) {
		echo assocArrayToJson($row);
		return;
	}
	// check same vendor, same group, and normalized invoice number - tblISInvoice - warning – return 4
	$sql = "SELECT CONCAT('IS',LPAD(ID,8,0)) AS ID, VendorCode, (SELECT CoName FROM tblRegisteredCo WHERE Active=1 AND ID = SignedCo) AS SignedCo, '$inv_num_clean' AS NormalizedInvoiceNum, 'warning' AS message 
		FROM tblISInvoice WHERE VendorCode IN ($str_codes) AND NormalizedInvoiceNum = '$inv_num_clean' AND InvCurrentStep <> 0 $is_id_str"; 
	if ($row = getOneRow($sql)) {
		echo assocArrayToJson($row);
		return;
	}
	
	echo assocArrayToJson(["NormalizedInvoiceNum"=>$inv_num_clean]);
	return;
}

function SignedCoChanged() {
	$SignedCo 	= $_REQUEST["SignedCo"];
	$InvDataID 	= $_REQUEST["InvDataID"];
	
	$sql = "SELECT Description as defaultGLCode FROM tblGenericCode where CodeType='SysDefault' AND CodeCat='VOE11GLCode' AND CodeValue='$SignedCo' LIMIT 1";
	$defaultGLCode = getOneRow($sql);
	
	$defaultISPP = findDefaultISPP($SignedCo,$InvDataID);
	$defaultISVP = findDefaultISVP($SignedCo);
	
	//if ($defaultChargeGLCode && $defaultCNGLCode) {
	if ($defaultGLCode) {
		//echo '{"defaultChargeGLCode":"'.$defaultChargeGLCode['defaultGLCode'].'","defaultCNGLCode":"'.$defaultCNGLCode['defaultCNGLCode'].'"}';
		echo '{"defaultGLCode":"'.$defaultGLCode['defaultGLCode'].'","defaultISPP":"'.$defaultISPP.'","defaultISVP":"'.$defaultISVP.'"}';
	}
}

function VendorCodeChanged() {
	$VendorCode = $_REQUEST["VendorCode"];

	$defaultISV = findDefaultISV($VendorCode);
	$VIPVendor = checkVIPVendor($VendorCode);
	echo '{"defaultISV":"'.$defaultISV.'","VIPVendor":"'.$VIPVendor.'"}';
}

function checkStatus(){	
	$InvoiceID = $_REQUEST["InvoiceID"];
	$InvoiceStatus = $_REQUEST["InvoiceStatus"];	
	
	$UpdateInvSQL = "SELECT InvoiceStatus FROM tblISInvoice WHERE ID = '$InvoiceID'";
	$UpdateInvoiceStatus = getOneCell($UpdateInvSQL);
	
	if($InvoiceStatus==$UpdateInvoiceStatus){		
		
		$InvLineStatus = stripslashes($_REQUEST["InvLineStatus"]);
		//echo $InvLineStatus;
		
		$invline_sql = "SELECT ID, CurrentStep, LineStatus FROM tblISInvLine WHERE InvoiceID = '$InvoiceID' ORDER BY InvoiceLine ";
		$InvLineData = getQueryResult($invline_sql);
		
		$InvLineJsonData = dyadicArrayToJson($InvLineData);
		
		//echo $InvLineJsonData;
		
		if($InvLineStatus==$InvLineJsonData){
			$ErrorMsg = "false";
		} else {
			$ErrorMsg = "error";
		}
	} else {
		$ErrorMsg = "error";
	}

	
	echo '{"ErrorMsg":"'.$ErrorMsg.'"}';
}

function getTaxRate() {
    
        $taxRate = 0;
        $resTaxRate = [];
        $taxCode = $_REQUEST["ItemTaxCode"];
        $signedCo = $_REQUEST["SignedCo"];
        
        
        $sql = "SELECT Rate, TaxAccount, ReverseTaxAccount, NonDeductAccount, ReverseRate from tblRefVATCode where TaxCode = '".$taxCode."' and SignedCo = $signedCo ";
        
	$result = getOneRow($sql);
        
        //echo "taxRate : ". $resTaxRate['Rate'];
        
        if ($result['Rate']) {
            //convert to %
            $taxRate = $result['Rate'] / 100;
        }
        
        if ($result['ReverseRate']) {
            //convert to %
            $reverseRate = $result['ReverseRate'] / 100;
        }
        
        //echo '{"taxRate":"'.$taxRate.'"}';
        echo '{"taxRate":"'.$taxRate.'","taxAccount":"'.$result['TaxAccount'].'","reverseTaxAccount":"'.$result['ReverseTaxAccount'].'","nonDeductAccount":"'.$result['NonDeductAccount'].'","reverseRate":"'.$reverseRate.'"}';
}


function getTaxCodeListRT() {
    
    $chargeType = $_REQUEST["ChargeType"];
    $signedCo = $_REQUEST["SignedCo"];
    $TaxDate = [];
    $TaxList = [];
    $AjaxTaxCodeData = "[]";
    
    //$sql = "SELECT TaxCode, EnglishName from tblRefVATCode where Category in ('AP','ALL') and SignedCo = ".$signedCo." and ChargeType in ('ALL', '" . $chargeType . "') order by TaxCode ";
    $sql = "SELECT TaxCode, EnglishName from tblRefVATCode where Category in ('AP','ALL') and SignedCo = ".$signedCo." and ChargeType in ('ALL', '" . $chargeType . "') and EffectiveFrom <= DATE_FORMAT(now(), '%Y-%m-%d') and EffectiveTo >= DATE_FORMAT(now(), '%Y-%m-%d') order by TaxCode ";
    
    $TaxData = getQueryResult($sql);
    
    foreach($TaxData as $k=>$row ){
        $TaxList[$k]['TaxCodeVal'] = $row['TaxCode'];
        $TaxList[$k]['TaxCodeDesc'] = $row['EnglishName'];
    }
    
    $AjaxTaxCodeData = dyadicArrayToJson($TaxList);         
    
    echo '{"taxCodeListData":'. $AjaxTaxCodeData .'}';
    
}



function checkOthersSettledQty() {
global $insightDBLink;
	$receipt_id = $_REQUEST["receiptid"];
	$invoice_id = $_REQUEST["invoiceid"];
	$sql = "SELECT IFNULL(SUM(MR.MatchQty),0) AS OthersSettledQty FROM tblISInvoice I, tblISInvLine IL, tblISMatchCI M, tblISMatchReceipt MR WHERE I.ID = IL.InvoiceID AND IL.ID = M.InvLineID AND M.ID = MR.CIMatchID AND MR.ReceiptID = $receipt_id AND I.ID <> $invoice_id AND ((I.InvCurrentStep >= 10 AND NextPaymentSeq = 1) OR NextPaymentSeq > 1) AND IL.CurrentStep >= 10";
	$query = mysqli_query($insightDBLink,$sql);
	$others_settled_qty = mysql_result($query,0);
	echo $others_settled_qty;
}



function findCrossEntitiesMapping() {
	$signedCo = $_REQUEST["signedCo"];
	$codeCat = $_REQUEST["codeCat"];
	$sql = "SELECT CodeValue, FilterCode FROM tblISInvGenericCode WHERE CodeValue IN (SELECT CoCode FROM tblCo_Entities WHERE SignedCo = ".$signedCo." AND Active = 1) AND CodeType = 'CROSS_ENTITIES_MAPPING' AND CodeCat = '".$codeCat."' AND ActiveFlag = 1";
	$result = getOneRow($sql) ?? [];
	if (!empty($result) && isset($result['CodeValue'], $result['FilterCode'])) {
		if ($result['FilterCode'] == "ALL")
			echo "ALL";
		else {
			$filterCodesArr = explode(",", $result['FilterCode']);
			$codes = "'".$result['CodeValue']."'";
			foreach ($filterCodesArr as $code)
				$codes .= ",'".$code."'";
			$sql2 = "SELECT SignedCo FROM tblCo_Entities WHERE CoCode IN (".$codes.") AND Active = 1";
			$data = getQueryResult($sql2);
			$output = ",";
			foreach($data as $k=>$row)
				$output .= $row['SignedCo'].",";
			echo $output;
		}
	}
	else
		echo ",".$signedCo.",";
}


/*
function getTotalInvCalTaxAmount() {
    
        $totalAmt = 0;
        $InvoiceID = $_REQUEST["InvoiceID"];
	
	$sql = "SELECT SUM(TaxAmount) as TotalCalTaxAmount FROM tblISInvLine WHERE InvoiceID = $InvoiceID";
	$result = getOneRow($sql);
        
        $totalAmt = $result['TotalCalTaxAmount'];
        
        echo '{"TotalCalTaxAmount":"'.$totalAmt.'"}';
}


function getTotalInvChgTaxAmount() {
    
        $totalAmt = 0;    
        $InvoiceID = $_REQUEST["InvoiceID"];
	
	$sql = "SELECT SUM(InvAmount) as TotalChgTaxAmount FROM tblISInvLine WHERE TaxFlag = 1 and InvoiceID = $InvoiceID";
        
	$result = getOneRow($sql);
        
        $totalAmt = $result['TotalChgTaxAmount'];
        
        echo '{"TotalChgTaxAmount":"'.$totalAmt.'"}';
}
*/

function ajaxGetRoleList() {
	global $insightDBLink;
	$role = $_REQUEST["role"];
	$sql = "SELECT DISTINCT(ActionUser) FROM tblPCActFlow, tblStaffInfo WHERE tblStaffInfo.LoginName = tblPCActFlow.ActionUser AND LevelInd = 'IS' AND ActionUser != '' AND Role = '".$role."' ORDER BY tblStaffInfo.StaffNameLast ASC";
	$query = mysqli_query($insightDBLink,$sql);
	$first = true;
	echo '{';
	while ($value = mysqli_fetch_array($query)) {
		if ($first)
			$first = false;
		else
			echo ",";
		echo '"'.$value["ActionUser"].'":"'.getUserFullName($value["ActionUser"]).'"';
	}
	echo '}';
}

?>
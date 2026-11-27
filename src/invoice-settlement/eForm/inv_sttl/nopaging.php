<?php 
$now=date("Y-m-d H:i:s");
 

header("Content-type:TEXT/HTML;charset=UTF-8");
// ???????????
include_once(getenv("INSIGHT_CONFIG"));
//include_once('../../../phpInc/config_Insight20100510.inc.php');
// ??????
include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . '/Lib/common.inc.php');

$ISPrint = $_GET["ISPrint"] ?? $_POST["ISPrint"] ?? "";

// ??????
include_once 'functions.php';
// ???????????
$GpsAuth=NULL;
// ??????
include_once($insight_phpInc_path . "/auth.inc.php");
getAppUser();

// ????????
include_once 'inc_payment.php';
 
  $id=$_POST["id"];

 /* 
  $invline_sql = "SELECT l.ID, l.InvoiceID, l.InvoiceLine, l.Description, l.PeriodFrom, l.PeriodTo, l.ChargeQty, l.VendorRef, l.PONum, l.InvAmount, ".
	  "l.DisputeAmount, l.LineStatus, l.CurrentStep, l.PRRequester, l.PRLineID, l.NettingFlag, l.TaxFlag, l.RecordType, l.CreateUser, l.CreateDate, l.LastUpdUser, l.LastUpdDate, l.GLCode, ".
	  "p.ReqID as PRID, ".
	  "(SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND OriginalInvLineID=l.ID AND (CostItemID IS NULL OR CostItemID = 0)) as CNOffSetAmount, ".
	  "(SELECT CONCAT(GROUP_CONCAT(DISTINCT VoucherNum), '') from tblISInvLine a, tblISMatchCI b, tblISVoucher c where c.InvoiceID = a.InvoiceID and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = l.ID) as VoucherNo, l.TaxCode as ItemTaxCode, l.TaxAmount as ItemTaxAmt ";
  $invline_sql.="FROM tblISInvLine as l LEFT JOIN tblPCReqDetail as p ON  p.ID = l.PRLineID WHERE InvoiceID=".$id." ORDER BY InvoiceLine   ";
*/
//============================

  $action = 'edit';
  // ???????
 $fields  ="inv.ID,inv.SignedCo,inv.VendorCode,inv.InvoiceNum,inv.NormalizedInvoiceNum,inv.ReceiveDate,inv.InvoiceDate,inv.DueDate,
			 inv.PaymentTerm,inv.Currency,inv.InvoiceAmount,inv.InvoiceStatus,inv.NextPaymentSeq,inv.CreateUser,
			 inv.CreateDate,inv.LastUpdUser,inv.LastUpdDate,inv.InvCurrentStep,inv.PaytoCode,inv.PaymentCode,inv.ChargeCompName,inv.NettingFlag ";
  //$fields .="(select CoName from tblVendor as v where v.EpicorCode=inv.VendorCode limit 1) as VendorName ";
  //$fields .="(select f.ActionUser from tblPCActFlow as f where f.LevelInd='IS' and f.ReferenceID=inv.ID and f.Sequence=inv.InvCurrentStep) as HandBy ";
  //$fields .="NextPaymentSeq ";
  $sql1 = 'SELECT '.$fields.' FROM tblISInvoice as inv WHERE inv.ID='.$id;
  $InvHeaderData = getOneRow($sql1);
  
  // ???????
  $InvHeaderData['FID'] = 'IS'.sprintf('%08d', $InvHeaderData['ID']);
  $InvHeaderData['CreateUserFullName'] = getUserFullName($InvHeaderData['CreateUser']);
  $InvHeaderData['LastUpdUserFullName'] = getUserFullName($InvHeaderData['LastUpdUser']);
  $VIPVendorTag = checkVIPVendor($InvHeaderData["VendorCode"]);
  $InvVendorName = findVendorName($InvHeaderData['VendorCode']);
  $InvHeaderData['VendorNameText'] = $InvVendorName.'('.$InvHeaderData['VendorCode'].')';
  $InvHeaderData['VendorName'] = (($VIPVendorTag)?"<font color='red'><b>[VIP]</b></font> ":"").$InvVendorName.'('.$InvHeaderData['VendorCode'].')';
  //$InvHeaderData['HandByName'] = getUserFullName($InvHeaderData['HandBy']);
  // ?????????
  /*$UrgentFlag1 = '';
  $UrgentFlag2 = '';
  if($InvHeaderData['UrgentFlag']==1 ){
    $UrgentFlag1='checked';
  } else {
    $UrgentFlag2='checked';
  }*/
  
  // ?? Term
  $InvHeaderData['PaymentTerm'] = ceil( (strtotime($InvHeaderData['DueDate'])-strtotime($InvHeaderData['InvoiceDate']))/86400 );
  // ???????
  
  
  $invline_sql = "SELECT l.ID, l.InvoiceID, l.InvoiceLine, l.Description, l.PeriodFrom, l.PeriodTo, l.ChargeQty, l.VendorRef, l.PONum, l.InvAmount, ".
	  "l.DisputeAmount, l.LineStatus, l.CurrentStep, l.PRRequester, l.PRLineID, l.NettingFlag, l.TaxFlag, l.RecordType, l.CreateUser, l.CreateDate, l.LastUpdUser, l.LastUpdDate, l.GLCode, ".
	  "p.ReqID as PRID, ".
	  "(SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND OriginalInvLineID=l.ID AND (CostItemID IS NULL OR CostItemID = 0)) as CNOffSetAmount, ".
	  "(SELECT CONCAT(GROUP_CONCAT(DISTINCT VoucherNum), '') from tblISInvLine a, tblISMatchCI b, tblISVoucher c where c.InvoiceID = a.InvoiceID and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = l.ID) as VoucherNo, l.TaxCode as ItemTaxCode, l.TaxAmount as ItemTaxAmt ";
  $invline_sql.="FROM tblISInvLine as l LEFT JOIN tblPCReqDetail as p ON  p.ID = l.PRLineID WHERE InvoiceID=".$id."  ORDER BY InvoiceLine asc,ID asc   ";
   
   //JMWORX 2015 ################EDITED BY JOSEPH VILLANUEVA ######################## 
  
  
  if($_GET['pagefrom'] ?? null){
	  $n_pageFrom=addslashes($_GET['pagefrom']);
  }
  else{
      $n_pageFrom=0;
  }
  $n_numRows=mysqli_num_rows(mysqli_query($insightDBLink,$invline_sql));
  $getISConfigSql="SELECT * FROM `tblGenericCode` WHERE CodeType='SysDefault' and CodeCat='IS' and FilterCode = 'Paging' and ActiveFlag = 1";
  $getISConfigSql=mysqli_query($insightDBLink,$getISConfigSql);
  $n_confRow=mysqli_fetch_array($getISConfigSql);
  
  $n_rowsPerPage=$n_confRow['CodeValue'];  
  $n_totalPages = ceil($n_numRows / $n_rowsPerPage);
 
 #if(!$ISPrint){

 
	 $invLine_SqlPaging=$invline_sql;
 
 $InvLineDataPaging = getQueryResult($invLine_SqlPaging);
# }
   //JMWORX 2015 ################EDITED BY JOSEPH VILLANUEVA ######################## END
  $InvLineData = getQueryResult($invline_sql);
  
  //echo $invline_sql."<br><br>";
  /*
  $VoucherNoData = array();
  //$VoucherNo_sql = "SELECT DISTINCT VoucherNum FROM `tblISVoucher` where InvoiceID = '".$id."'";
  $VoucherNo_sql = "SELECT DISTINCT VoucherNum from tblISInvLine a, tblISMatchCI b, tblISVoucher c where c.InvoiceID = a.InvoiceID
					and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = '".$id."'";
  $VoucherNoData = getQueryResult($VoucherNo_sql);

  $VoucherNo = '';
  if (count($VoucherNoData)>0){
	  foreach($VoucherNoData as $row) {
		$VoucherNo.= $row['VoucherNum'].", ";
	  }
	  $VoucherNo = substr($VoucherNo, 0, -2);
  }
  */
  //sum of DisputeAmount
  //foreach($InvLineData as $k=>$row) {
  //  $SumDisputeAmount = $InvLineData[$k]['DisputeAmount']++;	
  //}
  
  // ??????
  $StatusDataArr = [];
  foreach($RoleAndStatusArr as $row) {
    $StatusDataArr[$row['Sequence']]=$row['Status'];
  }
  
  $InvCurrency = $InvHeaderData['Currency'];
  
  $decimal = findDecimalsByCurrency($InvCurrency);
  
  //$LineStatusDataArr = array();
  $InvLineStatus = [];
   include("payment_pagingFormater.php");
  foreach ($InvLineData as $k=>$row ) { 
  
  	$InvLineData[$k]['PaidAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Paid", "d");
	$InvLineData[$k]['PaymentAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Payment", "d");
	$InvLineData[$k]['CNOffSetAmount'] = ($InvLineData[$k]['CNOffSetAmount']==NULL)?0:$InvLineData[$k]['CNOffSetAmount'];
	//$InvLineData[$k]['WithHoldAmount'] = $InvLineData[$k]['InvAmount']-$InvLineData[$k]['PaidAmount']-$InvLineData[$k]['PaymentAmount']-$InvLineData[$k]['CNOffSetAmount'];	
	$InvLineData[$k]['WithHoldAmount'] = $InvLineData[$k]['InvAmount']-$InvLineData[$k]['PaidAmount']-$InvLineData[$k]['PaymentAmount'];
	//$InvLineData[$k]['VoucherNo'] = $VoucherNo;
  
	//$InvLineData[$k]['PeriodFrom'] = date('d-M-Y',strtotime($InvLineData[$k]['PeriodFrom']));	
	if($InvLineData[$k]['PeriodFrom']=='0000-00-00'){$InvLineData[$k]['PeriodFrom']="";}
	if($InvLineData[$k]['PeriodTo']=='0000-00-00'){$InvLineData[$k]['PeriodTo']="";}
	if($InvLineData[$k]['TaxFlag']=='0'){$InvLineData[$k]['TaxFlag']="";}
	$InvLineData[$k]['ItemCreateUser'] = getUserFullName($InvLineData[$k]['CreateUser']);
	$InvLineData[$k]['ItemLastUpdUser'] = getUserFullName($InvLineData[$k]['LastUpdUser']);
	$InvLineData[$k]['ItemCreateDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['CreateDate']));
	$InvLineData[$k]['ItemLastUpdDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['LastUpdDate']));
    // ????????
	//$InvLineData[$k]['PaidAmount']=formatNumber($InvLineData[$k]['PaidAmount'], 4, 1);
	
	//dispute amount = 0 when currentstep = 1
	$InvLineData[$k]['DisputeAmount'] = ($InvLineData[$k]['CurrentStep']==1)?0:$InvLineData[$k]['DisputeAmount'];
	
    $InvLineData[$k]['InvoiceAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['InvAmount'], 2, 1);
    $InvLineData[$k]['PaidAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaidAmount'], 2, 1);
	$InvLineData[$k]['PaymentAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaymentAmount'], 2, 1);
	$InvLineData[$k]['DisputeAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['DisputeAmount'], 2, 1);
	$InvLineData[$k]['CNOffSetAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['CNOffSetAmount'], 2, 1);
	$InvLineData[$k]['WithHoldAmountUSD'] = formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['WithHoldAmount'], 2, 1);
	
	$InvLineData[$k]['InvAmount'] = number_format($InvLineData[$k]['InvAmount'], $decimal);
	$InvLineData[$k]['PaidAmount'] = number_format($InvLineData[$k]['PaidAmount'], $decimal);
	$InvLineData[$k]['PaymentAmount'] = number_format($InvLineData[$k]['PaymentAmount'], $decimal);
	$InvLineData[$k]['DisputeAmount'] = number_format($InvLineData[$k]['DisputeAmount'], $decimal);
	$InvLineData[$k]['CNOffSetAmount'] = number_format($InvLineData[$k]['CNOffSetAmount'], $decimal);
	$InvLineData[$k]['WithHoldAmount'] = number_format($InvLineData[$k]['WithHoldAmount'], $decimal);
	
	$InvLineData[$k]['GLCode'] = formatAccCode($InvLineData[$k]['GLCode']);
        
        
        
        if ($InvLineData[$k]['ItemTaxCode'] != "" && $InvLineData[$k]['TaxFlag'] !='1') {
            
            $invLineTaxInfo = [];
            $invLineTaxAmt = 0;
            $taxRate = 0;
            
            $sql = "SELECT SignedCo FROM tblISInvoice WHERE ID = '$id'";
            
            $res = mysqli_query($insightDBLink,$sql);
            $ResRow = mysqli_fetch_row($res);
            $signedCo = $ResRow[0];
            
            $sql = "select Rate, TaxAccount, ReverseTaxAccount, NonDeductAccount from tblRefVATCode where Category in ('AP','ALL') and TaxCode ='".$InvLineData[$k]['ItemTaxCode']."' and SignedCo = " . $signedCo;
            

            $invLineTaxInfo = getOneRow($sql);
            
            
            $InvLineData[$k]['Rate'] = $invLineTaxInfo['Rate'];
            $InvLineData[$k]['TaxAccount'] = $invLineTaxInfo['TaxAccount'];
            $InvLineData[$k]['ReverseTaxAccount'] = $invLineTaxInfo['ReverseTaxAccount'];
            $InvLineData[$k]['NonDeductAccount'] = $invLineTaxInfo['NonDeductAccount'];
            $InvLineData[$k]['ReverseTaxAmt'] = "";
            
            if ($invLineTaxInfo['Rate'] > 0) {
                $taxRate = $invLineTaxInfo['Rate'] / 100;
            }
            
            $invLineTaxAmt = unformatAmount($InvLineData[$k]['InvAmount']) * $taxRate;
            
            $InvLineData[$k]['ItemTaxAmt'] = number_format($invLineTaxAmt, $decimal);
            
            if ($invLineTaxInfo['ReverseTaxAccount'] != '') {
                $InvLineData[$k]['ReverseTaxAmt'] = number_format(0 - $invLineTaxAmt, $decimal);
            }
            
            
        } else {
            $InvLineData[$k]['ItemTaxAmt'] = '';
            
        }
        
	
    // ????
    $InvLineData[$k]['Status']=$row['LineStatus'];
    if($row['LineStatus']!='' ){
	  /*if($row['CurrentStep'] == $InvHeaderData['InvCurrentStep'] && $row['LineStatus'] == "On-hold"){
		//array_push($LineStatusDataArr, $row['LineStatus']);
		$OnHoldFind = true;
	  }*/
      $InvLineData[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']].' ('.$row['LineStatus'].')';
    } else {
      $InvLineData[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']];
    }
	
	If ($InvLineData[$k]['PRID']!=''){
		$InvLineData[$k]['PRID'] = PRID($InvLineData[$k]['PRID']);
	}
	
	$InvLineStatus[$k]['ID'] = $InvLineData[$k]['ID'];
	$InvLineStatus[$k]['CurrentStep'] = $InvLineData[$k]['CurrentStep'];
	$InvLineStatus[$k]['LineStatus'] = $InvLineData[$k]['Status'];
	
  }
  

  $InvLineJsonData = dyadicArrayToJson($InvLineData);
  $InvLineStatusJsonData = dyadicArrayToJson($InvLineStatus);
  
  // ???????
  $AllInvLineID = [];
  $InvLineID = [];
  $CNInvLineID = [];
  foreach($InvLineData as $row) {
	$AllInvLineID[] = $row['ID'];
	if ($row['RecordType'] !="CN"){
		$InvLineID[] = $row['ID'];
	} else {
		$CNInvLineID[] = $row['ID'];
	}
  }
  
  // ??? costitemid ??
  $CostItemIDArr = [];
  $VchLineData = [];
  if(count($InvLineID)>0 ) {
    $costitem_sql = "";
    $costitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as PaQuantity, py.Amount as PaAmount, ";
    //$costitem_sql .= "py.GLCode, py.CostItemID, pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, ";
    $costitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
	$costitem_sql .= "pcc.UnitCost as OrUnitPrice, pcc.Quantity as OrQuantity, pcc.USDAmount as OrAmountUSD, (pcc.Quantity* ";
    $costitem_sql .= "pcc.UnitCost) as OrAmount, py.CreateUser, py.CreateDate, py.LastUpdUser, py.LastUpdDate, pcc.SignedCo, pcc.VendorCode, ";
    $costitem_sql .= "(SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE tblPCReceipts.ConfirmFlag=1 AND tblPCReceipts.CostItemID=pcc.ID ) AS ReQuantity, ";
	//$costitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
	$costitem_sql .= "pcc.CostType, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum,  ";
    //$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc ";
    //$costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") and py.CostItemID=pcc.ID ";
	//$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISVoucher as v ";
	if($ISPrint){
		$costitem_sql .= "py.GLCode FROM tblISMatchCI as py left join tblPCCostItem as pcc on pcc.ID = py.CostItemID ";
	} else {
		$costitem_sql .= "pcc.GLCode FROM tblISMatchCI as py inner join tblPCCostItem as pcc on pcc.ID = py.CostItemID ";
	}
    $costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") ";
	//$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID AND (tblISVoucher.DisbursementID IS NULL or tblISVoucher.DisbursementID =0) AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID).")))";
	//$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID AND (tblISVoucher.VoucherPostDate IS NULL) AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID).")))";
	if($InvHeaderData['InvCurrentStep']!='13'){ 
		$paymentseqsql = "AND tblISVoucher.PaymentSeq = '".$InvHeaderData['NextPaymentSeq']."'";
	} else {
		$paymentseqsql = '';
	}
	$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID $paymentseqsql AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID)."))) ";
	$costitem_sql .= "ORDER BY py.InvLineID, PONumber, pcc.ID";

	//$costitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as PaQuantity, py.Amount as PaAmount FROM tblISMatchCI as py WHERE py.InvLineID in(".implode(',', $InvLineID).") ";
	//echo $costitem_sql;
    $VchLineData = getQueryResult($costitem_sql);
	
	
    
    // ???????	
    foreach($VchLineData as $k=>$row ) {
	  $VchLineData[$k]['CostType'] = findCostTypeName($VchLineData[$k]['CostType']);
	  $VchLineData[$k]['CreateUser'] = getUserFullName($VchLineData[$k]['CreateUser']);
	  $VchLineData[$k]['LastUpdUser'] = getUserFullName($VchLineData[$k]['LastUpdUser']);
	  $VchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['CreateDate']));
	  $VchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['LastUpdDate']));
      $CostItemIDArr[] = $row['CostItemID'];
	  $VchLineData[$k]['CostItemID'] = CIID($VchLineData[$k]['CostItemID']);
      $VchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity'], 4);
	  //fung edit
	  $currencyFrom = $row['OrCurrency'];
	  $currencyTo = $InvHeaderData['Currency'];	
	  $PaCurrencyExchange = getCurrencyExchange($currencyFrom,$currencyTo);
      $VchLineData[$k]['PaAmount'] = formatNumber($row['PaAmount'], $decimal, 1);
	  // fung edit end
      $VchLineData[$k]['PaAmountUSD'] = formatNumber($row['PaAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
      $VchLineData[$k]['ReAmount'] = $row['ReQuantity']*$row['OrUnitPrice'];
      $VchLineData[$k]['ReAmountUSD'] = formatNumber(($VchLineData[$k]['ReAmount'])*$currencyExchange[$row['OrCurrency']], 2, 1);
        // fung edit
	  //$VchLineData[$k]['OrAmountUSD'] = ($VchLineData[$k]['OrAmount'])*$currencyExchange[$row['OrCurrency']];
	  $VchLineData[$k]['OrAmountUSD'] = formatNumber($VchLineData[$k]['OrAmount']*$currencyExchange[$row['OrCurrency']], 2, 1);
	  
	  $VchLineData[$k]['OrUnitPrice'] = formatNumber($row['OrUnitPrice'], 4, 1);
	  $VchLineData[$k]['OrAmount'] = formatNumber($row['OrAmount'], $decimal, 1);
	  $VchLineData[$k]['ReAmount'] = formatNumber($VchLineData[$k]['ReAmount'], $decimal, 1);
	  
	  // fung edit end
      //$settled_sql = " SELECT h.Currency, c.Quantity, c.Amount as actual_amount FROM tblISMatchCI c, tblISInvoice h, tblISInvLine l ".
      //"WHERE l.InvoiceID = h.ID AND c.InvLineID = l.ID AND h.InvoiceStatus != 'Void' AND c.CostItemID=".$row['CostItemID'];
	  //$settled_sql = "SELECT p.currency, m.Quantity, m.Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
		//			 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."'";
	  $settled_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
					 //"WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."'";
					 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."' AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0)";
	  //echo $settled_sql;
      $SettledArr = getOneRow($settled_sql);
      if(is_array($SettledArr) && count($SettledArr)>0 ){		
        $VchLineData[$k]['SeQuantity'] = formatNumber(floatval($SettledArr['Quantity']),4,1);
        $VchLineData[$k]['SeAmount'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity']),$decimal,1);
        $VchLineData[$k]['SeAmountUSD'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity'])*floatval($currencyExchange[$row['OrCurrency']]),2,1);
		//$VchLineData[$k]['SeAmount'] = formatNumber($VchLineData[$k]['SeAmount'],2,1);
        //$VchLineData[$k]['SeActualAmountUSD'] = formatNumber( floatval($SettledArr['actual_amount']) * floatval($currencyExchange[$row['OrCurrency']]), 2, 1 );
		
		//echo "VchLineData:".$VchLineData[$k]['SeQuantity']." ".$VchLineData[$k]['SeAmount']." ".$VchLineData[$k]['SeAmountUSD'];
      }
    }
    //$VchLineJsonData = dyadicArrayToJson($VchLineData);
  }
  
  // ???????, ????????????,????? tblISMatchReceipt ????,
  // ????????????,?????,?????,???????,
  // ????? tblPCReceipts ????,?????,????,????????????
  $CIMatchIDArr = [];
  foreach($VchLineData as $row ) {
    $CIMatchIDArr[] = $row['ID'];
  }
  if(count($CIMatchIDArr)>0 ) {
	/*$machline_sql = "SELECT m.ID,m.CIMatchID,m.ReceiptID,m.MatchQty as PaQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, r.CostItemID,r.ReceiveDate,".
			  "r.ReceiveQty as ReQuantity,r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			  "(sum(m2.MatchQty)-m.MatchQty) as SeQuantity ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISMatchReceipt as m2 ".
			  "WHERE m.CIMatchID in (".implode(',', $CIMatchIDArr).") and m.ReceiptID=r.ID AND m2.ReceiptID = m.ReceiptID GROUP BY m.ID ORDER BY ReDateFrom, ReDateTo ASC";*/
			  
	/*$machline_sql = "SELECT m.ID, c.ID as CIMatchID, r.ID as ReceiptID, m.MatchQty AS PaQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, 
		r.CostItemID, r.ReceiveDate, r.ReceiveQty AS ReQuantity, r.ConfirmDate, r.DateFrom AS ReDateFrom, r.DateTo AS ReDateTo, r.ConfirmFlag, r.HandshakeFlag, r.EpicorReceiptID, 
		(sum( m2.MatchQty ) - m.MatchQty) AS SeQuantity
		FROM tblISMatchCI c
		LEFT JOIN tblPCReceipts AS r ON r.CostItemID = c.CostItemID
		LEFT JOIN tblISMatchReceipt AS m ON (m.ReceiptID = r.ID and m.CIMatchID = c.ID)
		LEFT JOIN tblISMatchReceipt AS m2 ON m2.ReceiptID = r.ID
		WHERE c.ID
		IN (".implode(',', $CIMatchIDArr).") 
		AND r.ConfirmFlag =1
		GROUP BY c.ID, r.ID
		ORDER BY c.ID, ReDateFrom, ReDateTo ASC";*/
	$machline_sql = "SELECT MAX( m.ID ) AS ID, c.ID AS CIMatchID, r.ID AS ReceiptID, SUM( m.MatchQty ) AS PaQuantity, 
		MAX( m.CreateUser ) AS CreateUser, MAX( m.CreateDate ) AS CreateDate, MAX( m.LastUpdUser ) AS LastUpdUser, MAX( m.LastUpdDate ) AS LastUpdDate, 
		r.CostItemID, r.ReceiveDate, r.ReceiveQty AS ReQuantity, r.ConfirmDate, r.DateFrom AS ReDateFrom, r.DateTo AS ReDateTo, r.ConfirmFlag, r.HandshakeFlag, r.EpicorReceiptID, 
		sum( m2.MatchQty ) AS SeQuantity
		FROM tblISMatchCI c
		INNER JOIN tblPCReceipts AS r ON r.CostItemID = c.CostItemID
		LEFT JOIN tblISMatchReceipt AS m2 ON m2.ReceiptID = r.ID
		LEFT JOIN tblISMatchReceipt AS m ON ( m.ID = m2.ID AND m.CIMatchID = c.ID ) 
		WHERE c.ID
		IN (".implode(',', $CIMatchIDArr).") 
		AND r.ConfirmFlag =1
		GROUP BY c.ID, r.ID
		ORDER BY c.ID, ReDateFrom, ReDateTo ASC";
	  $MchLineData = getQueryResult($machline_sql);
	  
	  //echo $machline_sql;
	  
	  /*if(is_array($CostItemIDArr) && count($CostItemIDArr)>0 ) {
		// ???????,?????????? tblISMatchReceipt ?????
		$HasReceiptsID = '';
		foreach($MchLineData as $row ) {
		  $HasReceiptsID .= $row['ReceiptID'].',';
		}
		$HasReceiptsID = ($HasReceiptsID=='')?'':' and ID not in('.substr($HasReceiptsID, 0, (strlen($HasReceiptsID)-1) ).')';
		$matching_sql2 = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, ".
		  "DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CostItemIDArr).") ".$HasReceiptsID." and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
		$MchLineData2 = getQueryResult($matching_sql2);
		echo "<br>".$matching_sql2;
		foreach($MchLineData2 as $row){
		  $MchLineData[] = $row;
		}
	  }*/
	  
	  // ?????????
	  foreach($MchLineData as $k=>$row ) {
		/*if($row['ID']=='') {
			$MchLineData[$k]['SeQuantity']='0';
			$MchLineData[$k]['SeRemainingQuantity']= ($row['ReQuantity']==0)?0:formatNumber($row['ReQuantity']);
		} else {*/
			//$SeRemainingQuantity = formatNumber($row['ReQuantity']- $row['SeQuantity']);
			
		//$SeQuantity = $row['SeQuantity']-$row['PaQuantity'];
		$SeQuantity = bcsub($row['SeQuantity'], $row['PaQuantity'], 4);
		//$SeRemainingQuantity = formatNumber($row['ReQuantity']-$SeQuantity);
		$SeRemainingQuantity = bcsub($row['ReQuantity'],$SeQuantity, 4);
		if($SeRemainingQuantity <= 0 ){
			$SeRemainingQuantity = '0';
		}	  
		$MchLineData[$k]['SeRemainingQuantity']=  $SeRemainingQuantity;
		if($SeQuantity <= 0){
			$MchLineData[$k]['SeQuantity'] = '0';
		} else {
			$MchLineData[$k]['SeQuantity'] = formatNumber($SeQuantity);
		}			

		//fung edit 19/03/10

		/*if($MchLineData[$k]['SeQuantity'] == '' || $MchLineData[$k]['SeQuantity'] ==0){
			$MchLineData[$k]['SeQuantity'] = '0';
		}*/

		//edit end
		//$SeQuantitySum += $MchLineData[$k]['SeQuantity'];
		
		//}
		$MchLineData[$k]['CostItemID'] = CIID($MchLineData[$k]['CostItemID']);
		$MchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity']);
		$MchLineData[$k]['CreateUser'] = getUserFullName($MchLineData[$k]['CreateUser']);
		$MchLineData[$k]['LastUpdUser'] = getUserFullName($MchLineData[$k]['LastUpdUser']);
		$MchLineData[$k]['CreateDate'] = ($MchLineData[$k]['CreateDate'])?date('d-M-Y H:i:s',strtotime($MchLineData[$k]['CreateDate'])):"";
		$MchLineData[$k]['LastUpdDate'] = ($MchLineData[$k]['LastUpdDate'])?date('d-M-Y H:i:s',strtotime($MchLineData[$k]['LastUpdDate'])):"";
		$MchLineData[$k]['ConfirmDate'] = returnConfirmDate($MchLineData[$k]['ReDateFrom'],$MchLineData[$k]['ConfirmDate']);		
		$MchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($MchLineData[$k]['ReDateFrom']));
		$MchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($MchLineData[$k]['ReDateTo']));
	  }

	  //$MchLineJsonData = dyadicArrayToJson($MchLineData);
  }
  
  // ??? CN costitemid ??
  $CNCostItemIDArr = [];
  $VCNchLineData = [];
  if(count($CNInvLineID)>0 ) {
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){

		$CNOffSetSQL = "";
		
		/*
		$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID ";
		//$CNOffSetSQL .= "m.Amount as CrAmount, m.Quantity as CrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate ";
		//$CNOffSetSQL .= "il.ChargeQty as CrQuantity ";
		//$CNOffSetSQL .= "FROM tblISMatchCI as m, tblISInvLine as il WHERE m.InvLineID=il.ID AND (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 ";
		$CNOffSetSQL .= "FROM tblISInvLine as il WHERE ";
		//$CNOffSetSQL .= "AND InvLineID in(".implode(',', $CNInvLineID).") "; 
		$CNOffSetSQL .= "il.ID IN(SELECT OriginalInvLineID FROM tblISMatchCI WHERE (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 AND InvLineID=$CNInvLineID[$j]) "; 
        */
		
		//Alan Ko - performance tuning
		$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID ";
		$CNOffSetSQL .= " FROM tblISInvLine as il  ";
	    $CNOffSetSQL .= " inner join tblISMatchCI mci on mci.OriginalInvLineID=il.ID  ";
		$CNOffSetSQL .= " and  (mci.CostItemID=0 OR mci.CostItemID IS NULL) AND mci.OriginalInvLineID>0 AND mci.InvLineID=$CNInvLineID[$j] ";
		
		$CNOffSetresult = [];
		$CNOffSetresult = getQueryResult($CNOffSetSQL);
		//var_dump($CNOffSetresult);
		if (count($CNOffSetresult)>0){
			foreach($CNOffSetresult as $k=>$row ) {
				//echo $CNOffSetresult[$k]['OriginalInvLineID']."=";
				$CNOffSetresult[$k]['WithholdAmount'] = calInvLineWithholdAmount($CNOffSetresult[$k]['OriginalInvLineID']);
				$CNOffSetSQL2 = "SELECT m.ID, m.Amount as CrAmount, m.Quantity as CrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, m.OriginalInvLineID, m.GLCode FROM tblISMatchCI as m WHERE (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 AND InvLineID=$CNInvLineID[$j] AND OriginalInvLineID = ".$CNOffSetresult[$k]['OriginalInvLineID']."";
				$CNOffSetresult2 = [];
				$CNOffSetresult2 = getOneRow($CNOffSetSQL2);
				//echo "<br/><br/>".$CNOffSetSQL2."<br/><br/>";
				if(is_array($CNOffSetresult2) && count($CNOffSetresult2)>0){
					$CNOffSetresult[$k]['ID'] = $CNOffSetresult2['ID'];
					$CNOffSetresult[$k]['CrAmount'] = $CNOffSetresult2['CrAmount'];
					$CNOffSetresult[$k]['CrQuantity'] = $CNOffSetresult2['CrQuantity'];
					$CNOffSetresult[$k]['CreateUser'] = $CNOffSetresult2['CreateUser'];	
					$CNOffSetresult[$k]['CreateDate'] = $CNOffSetresult2['CreateDate'];	
					$CNOffSetresult[$k]['LastUpdUser'] = $CNOffSetresult2['LastUpdUser'];
					$CNOffSetresult[$k]['LastUpdDate'] = $CNOffSetresult2['LastUpdDate'];
					$CNOffSetresult[$k]['GLCode'] = $CNOffSetresult2['GLCode'];
				}
				//echo calInvLineWithholdAmount($CNOffSetresult[$k]['OriginalInvLineID']);
			}
			array_splice($VCNchLineData, count($VCNchLineData), 0, $CNOffSetresult);
		}
		
		//echo "<br/><br/>".$CNOffSetSQL."<br/><br/>";

	}
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){
	//echo $CNInvLineID[$j];
	/*
		$CNCreditBackcostitem_sql = "SELECT ($CNInvLineID[$j]) as InvLineID, py.CostItemID, 
									 pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, 
									 pcc.POLineNum, pcc.UnitCost as PaidUnitPrice, pcc.SignedCo, pcc.VendorCode, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode,
									 (SELECT sum(Quantity) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, 
									 (SELECT sum(Amount) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, 
									 (SELECT DMNum FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND tblISVoucher.DMPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID AND tblISMatchCI.OriginalInvoiceID = OriginalInvoiceID LIMIT 1) AS DebitMemoNo, 
									 (SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType , 
									 il.InvoiceID as OriginalInvoiceID 
									 FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISInvLine as il 
									 WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE 
									 InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) AND tblISInvLine.RecordType = 'Charge') 
									 AND py.CostItemID in(SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) 
									 AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID 
									 GROUP BY il.InvoiceID, py.CostItemID HAVING py.CostItemID in (SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ORDER BY il.InvoiceID ASC";
            */

        //Alan Ko - performance tuning
	    $CNCreditBackcostitem_sql = "SELECT ($CNInvLineID[$j]) as InvLineID, py.CostItemID, 
									 pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, 
									 pcc.POLineNum, pcc.UnitCost as PaidUnitPrice, pcc.SignedCo, pcc.VendorCode, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode,
									 (SELECT sum(Quantity) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, 
									 (SELECT sum(Amount) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, 
									 (SELECT DMNum FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND tblISVoucher.DMPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID AND tblISMatchCI.OriginalInvoiceID = OriginalInvoiceID LIMIT 1) AS DebitMemoNo, 
									 (SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType , 
									 il.InvoiceID as OriginalInvoiceID 
									 FROM tblISMatchCI as py
									   inner join tblISInvLine il 
									     on 
										        il.InvoiceID = py.OriginalInvoiceID
										    and il.RecordType = 'Charge'
                                            and (py.OriginalInvLineID =0 OR py.OriginalInvLineID IS NULL )
                                            AND py.CostItemID >0 AND py.InvLineID=$CNInvLineID[$j]
    
                                        inner join tblPCCostItem pcc on py.CostItemID=pcc.ID
										
									 WHERE 
									   1=1
									 AND py.CostItemID in(SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) 
									 GROUP BY il.InvoiceID, py.CostItemID HAVING py.CostItemID in (SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ORDER BY il.InvoiceID ASC";
									 
		$result = [];
		$result = getQueryResult($CNCreditBackcostitem_sql);
		//echo "<br/><br/>".$CNCreditBackcostitem_sql."<br/><br/>";
		//var_dump($result);
		
		$filterSQL = "SELECT ID, CostItemID, OriginalInvoiceID, CreateUser, CreateDate, LastUpdUser, LastUpdDate, ".
		"(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdQuantity, ".
		"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdAmount, ".
		"(SELECT sum(Quantity) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID = m.CostItemID AND ID = m.ID) as CrQuantity, ".
		"(SELECT sum(Amount) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID = m.CostItemID AND ID = m.ID) as CrAmount ".
		"FROM tblISMatchCI as m WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]";
		$filterresult = getQueryResult($filterSQL);
		//echo "<br/><br/>".$filterSQL."<br/><br/>";
		//var_dump($filterresult);
		
		$finalresult = [];
		foreach($result as $k=>$row ) {
			foreach($filterresult as $row2 ) {
				if ($row['CostItemID']==$row2['CostItemID'] && $row['OriginalInvoiceID']==$row2['OriginalInvoiceID']){
					//echo "<br/><br/>".$row2['CostItemID'].":";
					//echo $k;
					//var_dump($result[$k]);
					//$row['CreateUser'] = $row2['CreateUser'];
					//$row['CreateDate'] = $row2['CreateDate'];
					$result[$k]['ID'] = $row2['ID'];
					$result[$k]['CrdQuantity'] = $row2['CrdQuantity'];
					$result[$k]['CrdAmount'] = $row2['CrdAmount'];
					$result[$k]['CrQuantity'] = $row2['CrQuantity'];
					$result[$k]['CrAmount'] = $row2['CrAmount'];
					$result[$k]['CreateUser'] = $row2['CreateUser'];
					$result[$k]['CreateDate'] = $row2['CreateDate'];
					$result[$k]['LastUpdUser'] = $row2['LastUpdUser'];
					$result[$k]['LastUpdDate'] = $row2['LastUpdDate'];
					//$row[$k]['LastUpdDate'] = $row2['LastUpdDate'];
					array_push($finalresult, $result[$k]);
					//array_splice($finalresult, count($finalresult), 0, $result[$k]);
					//array_splice($VCNchLineData, count($VCNchLineData), 0, $finalresult);
				}
			}			
		}
		//var_dump($finalresult);
		if (count($result)>0){
			array_splice($VCNchLineData, count($VCNchLineData), 0, $finalresult);
		}
		
		
		//echo "<br/><br/>".$CNCreditBackcostitem_sql."<br/><br/>";
    }
	
	//var_dump($VCNchLineData);
	
    // ?????CN??	
    foreach($VCNchLineData as $k=>$row ) {
		$VCNchLineData[$k]['CNType'] = (($row['CostItemID'] ?? 0)>0)?"Refund":"Offset";
		$VCNchLineData[$k]['CreateUser'] = getUserFullName($VCNchLineData[$k]['CreateUser']);
		$VCNchLineData[$k]['LastUpdUser'] = getUserFullName($VCNchLineData[$k]['LastUpdUser']);
		$VCNchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['CreateDate']));
		$VCNchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['LastUpdDate']));
		$VCNchLineData[$k]['CrAmountUSD'] = formatNumber($row['CrAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
		
		if (($row['CostItemID'] ?? "")!=""){
			$CNCostItemIDArr[] = $row['CostItemID'];
			$VCNchLineData[$k]['PaidQuantity'] = ($row['PaidQuantity']==0)?0:formatNumber($row['PaidQuantity'], 4);		
			$VCNchLineData[$k]['PaidAmountUSD'] = formatNumber($row['PaidAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
			$VCNchLineData[$k]['CrdQuantity'] = ($row['CrdQuantity']==0)?0:formatNumber($row['CrdQuantity'], 4);
			$VCNchLineData[$k]['CrdAmount'] = ($row['CrdAmount']==0)?0:formatNumber($row['CrdAmount'], $decimal, 1);
			$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber($row['CrdAmount']*$currencyExchange[$row['PaidCurrency']], 2, 1);
			$VCNchLineData[$k]['CostItemID'] = CIID($VCNchLineData[$k]['CostItemID']);
			
			$VCNchLineData[$k]['PaidAmount'] = formatNumber($row['PaidAmount'], $decimal, 1);
			$VCNchLineData[$k]['PaidUnitPrice'] = formatNumber($row['PaidUnitPrice'], 4, 1);
			/*$Credited_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
						 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$row['ID']."' ".
						 "AND (m.OriginalInvoiceID is NOT NULL AND m.OriginalInvoiceID !=0 ) AND (m.OriginalInvLineID is NOT NULL AND m.OriginalInvLineID !=0 )";
			echo "<br/><br/>".$Credited_sql."<br/><br/>";
			$CreditedArr = getOneRow($Credited_sql);
			if(is_array($CreditedArr) && count($CreditedArr)>0 ){		
				//$VCNchLineData[$k]['CrdQuantity'] = formatNumber(floatval($CreditedArr['Quantity']),2,1);
				$VCNchLineData[$k]['CrdAmount'] = formatNumber(floatval($row['PaidUnitPrice'])*floatval($CreditedArr['Quantity']),2,1);
				$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber(floatval($row['PaidUnitPrice'])*floatval($CreditedArr['Quantity'])*floatval($currencyExchange[$row['PaidCurrency']]),2,1);
			}
			*/
		} else {
			$VCNchLineData[$k]['WithholdAmountUSD'] = ($row['WithholdAmount']!="")?formatNumber($row['WithholdAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1):"";
			$VCNchLineData[$k]['WithholdAmount'] = formatNumber($row['WithholdAmount'], $decimal, 1);
		}
		
		$VCNchLineData[$k]['CrQuantity'] = ($row['CrQuantity']==0)?0:formatNumber($row['CrQuantity'], 4);
		$VCNchLineData[$k]['CrAmount'] = ($row['CrAmount']==0)?0:formatNumber($row['CrAmount'], $decimal, 1);
		
    }
    //$VCNchLineJsonData = dyadicArrayToJson($VCNchLineData);
  }
  
  // ?????CN??, ????????????,????? tblISMatchReceipt ????,
  // ????????????,?????,?????,???????,
  // ????? tblPCReceipts ????,?????,????,????????????
  $CNCIMatchIDArr = [];
  $CNMchLineData = [];
  //$CNCIIDArr = array();
  foreach($VCNchLineData as $row ) {
    if ($row['ID']!=""){
		$CNCIMatchIDArr[] = $row['ID'];
		//$CNCIIDArr[] = $row['CostItemID'];
	}
  }
  if(count($CNCIMatchIDArr)>0 ) {
	
	$CNmachlineresult = [];
	for ($j=0 ;$j<count($CNCIMatchIDArr);$j++){
	  $CNmachline_sql = "SELECT m.ID, ($CNCIMatchIDArr[$j]) as CIMatchID,m.ReceiptID,m.MatchQty as MCrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, r.CostItemID, r.ReceiveDate, ".
			  "r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.VoucherPostDate is NOT NULL) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID=(SELECT CostItemID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND ID != $CNCIMatchIDArr[$j]) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE (CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID NOT IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) )AND ReceiptID = m.ReceiptID ) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE ID IN(SELECT CIMatchID FROM tblISMatchReceipt WHERE CIMatchID NOT IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) AND ReceiptID = m.ReceiptID) AND OriginalInvoiceID > 0 AND OriginalInvoiceID != (SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND CostItemID=$CNCostItemIDArr[$j] ) ) AS MCrdQuantity ".
			  //"FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISVoucher as v, tblISMatchCI as ci ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r ".
			  "WHERE m.CIMatchID =$CNCIMatchIDArr[$j] and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
			  //"WHERE v.ID=ci.VoucherID AND ci.ID=m.CIMatchID AND v.DisbursementID>0 AND ".
			  //"m.CIMatchID in (SELECT ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT InvLineID FROM tblISMatchCI WHERE ID = '".$CNCIMatchIDArr[$j]."'))) AND CostItemID = $CNCostItemIDArr[$j]) and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
	  	
		
		$CNmachlineresult = getQueryResult($CNmachline_sql);

		if (count($CNmachlineresult)>0){
			array_splice($CNMchLineData, count($CNMchLineData), 0, $CNmachlineresult);
		}

	}  
	  // ?????????
	  foreach($CNMchLineData as $k=>$row ) {

		  $MCrdRemainingQuantity = formatNumber($row['MPaidQuantity'] + ($row['MCrdQuantity']));

		$CNMchLineData[$k]['CostItemID'] = CIID($CNMchLineData[$k]['CostItemID']);
		$CNMchLineData[$k]['MPaidQuantity'] = ($row['MPaidQuantity']==0)?0:formatNumber($row['MPaidQuantity']);
		$CNMchLineData[$k]['MCrdQuantity'] = ($row['MCrdQuantity']==0)?0:formatNumber($row['MCrdQuantity']);
		$CNMchLineData[$k]['MCrdRemainingQuantity'] = ($MCrdRemainingQuantity==0)?0:$MCrdRemainingQuantity;
		$CNMchLineData[$k]['MCrQuantity'] = ($row['MCrQuantity']==0)?0:formatNumber($row['MCrQuantity']);
		$CNMchLineData[$k]['CreateUser'] = getUserFullName($CNMchLineData[$k]['CreateUser']);
		$CNMchLineData[$k]['LastUpdUser'] = getUserFullName($CNMchLineData[$k]['LastUpdUser']);
		$CNMchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k]['CreateDate']));
		$CNMchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k]['LastUpdDate']));
		$CNMchLineData[$k]['ConfirmDate'] = returnConfirmDate($CNMchLineData[$k]['ReDateFrom'],$CNMchLineData[$k]['ConfirmDate']);
		$CNMchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateFrom']));
		$CNMchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateTo']));
	  }

  }
  
  //Payment History
  //$CostItemIDArr = array();
  $PHistoryData = [];
  if(count($InvLineID)>0 ) {
    $PHistorySQL = "";
    $PHistorySQL .= "SELECT v.VoucherNum, v.DMNum, d.DisbNum, d.Currency, d.Amount, d.PaymentReference, d.PaymentDate, ";
	$PHistorySQL .= "d.BankReference, d.CreateUser, d.CreateDate, d.LastUpdUser, d.LastUpdDate, p.VoucherAmount ";
	$PHistorySQL .= "FROM tblISDisbursement as d, tblISVoucher as v, tblISPayment as p ";
	$PHistorySQL .= "WHERE d.ID = p.DisbursementID and p.VoucherID = v.ID and v.InvoiceID=".$id;

    $PHistoryData = getQueryResult($PHistorySQL);
	
	
    
    // ???????	
    foreach($PHistoryData as $k=>$row ) {
	  $PHistoryData[$k]['CreateUser'] = getUserFullName($PHistoryData[$k]['CreateUser']);
	  $PHistoryData[$k]['LastUpdUser'] = getUserFullName($PHistoryData[$k]['LastUpdUser']);
	  $PHistoryData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k]['CreateDate']));
	  $PHistoryData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k]['LastUpdDate']));
	  $PHistoryData[$k]['PaymentDate'] = date('d-M-Y',strtotime($PHistoryData[$k]['PaymentDate']));
    }
    //$PHistoryJsonData = dyadicArrayToJson($PHistoryData);
  }
  
  // ?????? Invoice Line ??? EventLog
  //$InvEventLogSql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInvLine' AND ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."')";
  //$InvEventLogSql = "SELECT *, e.Description as Description, g.Description as DocTypeDesc FROM tblPCEventLog as e , tblGenericCode as g WHERE e.DocType = g.CodeValue AND g.CodeType='DocType' AND g.CodeCat='EventISLin' AND e.LevelInd='ISInvLine' AND e.ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."') ORDER BY e.ReferenceID ASC, e.LogDate ASC";
	$InvEventLogSql =  "SELECT e.ReferenceID, g.Description AS DocTypeDesc, e.DocType, e.Description AS Description, e.Attachment, e.Original_file, e.LogDate, e.LogUser, e.Action
						FROM tblPCEventLog AS e, tblGenericCode AS g, tblISInvLine AS l
						WHERE e.DocType = g.CodeValue
						AND g.CodeType =  'DocType'
						AND g.CodeCat =  'EventISLin'
						AND e.LevelInd =  'ISInvLine'
						AND e.ReferenceID = l.ID
						AND InvoiceID =  '$id'
						ORDER BY e.ReferenceID ASC , e.LogDate ASC";
  $InvEventLogData = getQueryResult($InvEventLogSql);
  $InvEventLogJsonData = dyadicArrayToJson($InvEventLogData);
  
  // ?? Settlement EventLog
  $PaymentEventLogSql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInv' AND ReferenceID='".$id."' ORDER BY LogDate ASC";
  //$PaymentEventLogSql = "SELECT *, e.Description as Description, g.Description as DocTypeDesc FROM tblPCEventLog as e , tblGenericCode as g where e.DocType = g.CodeValue AND g.CodeCat='EventISHdr' AND e.LevelInd='ISInv' AND e.ReferenceID='".$id."'";
  //echo $PaymentEventLogSql;
  $PaymentEventLogData = getQueryResult($PaymentEventLogSql); 


//============================   
 	# $invLine_SqlPaging=$invline_sql;
	#  $InvLineDataPaging = getQueryResult($invLine_SqlPaging);
?>

					<table id="DataTableLevel2" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
							<tbody>
								<?php 
								
								if($InvLineDataPaging) {
								
								
							 
									$InvLineArr = [];
								 
								 
								foreach($InvLineDataPaging as $k=>$row) {	 								
									$randomrow = getRandomRow();
								 


								?>
<tr dataindex="<?php  echo $readLine=$row['InvoiceLine'] ?>" id="row_<?php  echo $randomrow; ?>" dataid="<?php  echo $row['ID'] ?>" currentstep="<?php  echo $row['CurrentStep'] ?>" status="<?php  echo $row['Status'] ?>" recordtype="<?php  echo $row['RecordType'] ?>" prid="<?php  echo $row['PRID'] ?>" onCLick="InvoiceLineOnClick(this,'<?php  echo ($row['RecordType']=='Charge')?'':'a'; ?>');">
	<td col_name="InvoiceLine" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div align="center" class="column_InvoiceLine" style="font-weight: bold;"><?php  if($row['InvoiceLine']){  $IsLineLastID=$row['InvoiceLine']; } echo $row['InvoiceLine'] ?></div></td>
	<td col_name="LineStatus" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_LineStatus"><?php  echo $row['LineStatus'] ?></div></td>
	<td col_name="VendorRef" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_VendorRef"/><?php  echo $row['VendorRef'] ?></div></td>
	<td col_name="PONum" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PONum"><?php  echo $row['PONum'] ?></div></td>
	<td col_name="PeriodFrom" col_type="DATE" style="background-color: rgb(224, 224, 224);"><div class="column_PeriodFrom"><?php  echo $row['PeriodFrom'] ?></div></td>
	<td col_name="PeriodTo" col_type="DATE" style="background-color: rgb(224, 224, 224);"><div class="column_PeriodTo"><?php  echo $row['PeriodTo'] ?></div></td>
	<td col_name="Description" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_Description"><?php  echo $row['Description'] ?></div></td>
	<td col_name="InvAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvAmount"><?php  echo $row['InvAmount'] ?></div></td>
	<td col_name="InvoiceAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvoiceAmountUSD"><?php  echo $row['InvoiceAmountUSD'] ?></div></td>
	<td col_name="PaidAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaidAmount"><?php  echo $row['PaidAmount'] ?></div></td>
	<td col_name="PaidAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaidAmountUSD"><?php  echo $row['PaidAmountUSD'] ?></div></td>
	<td col_name="PaymentAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaymentAmount"><?php  echo $row['PaymentAmount'] ?></div></td>
	<td col_name="PaymentAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaymentAmountUSD"><?php  echo $row['PaymentAmountUSD'] ?></div></td>
	<td col_name="DisputeAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_DisputeAmount"><?php  echo $row['DisputeAmount'] ?></div></td>
	<td col_name="DisputeAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_DisputeAmountUSD"><?php  echo $row['DisputeAmountUSD'] ?></div></td>
	<td col_name="CNOffSetAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_CNOffSetAmount"/><?php  echo $row['CNOffSetAmount'] ?></div></td>
	<td col_name="CNOffSetAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_CNOffSetAmountUSD"><?php  echo $row['CNOffSetAmountUSD'] ?></div></td>
	<td col_name="WithHoldAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvWithHoldAmount"/><?php  echo $row['WithHoldAmount'] ?></div></td>
	<td col_name="WithHoldAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvWithHoldAmountUSD"><?php  echo $row['WithHoldAmountUSD'] ?></div></td>
	<td col_name="GLCode" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_GLCode"><?php  echo $row['GLCode'] ?></div></td>
	<td col_name="ItemCreateUser" col_type="" style="display: none;"><div class="column_ItemCreateUser"><?php  echo $row['ItemCreateUser'] ?></div></td>
	<td col_name="ItemCreateDate" col_type="" style="display: none;"><div class="column_ItemCreateDate"><?php  echo $row['ItemCreateDate'] ?></div></td>
	<td col_name="ItemLastUpdUser" col_type="" style="display: none;"><div class="column_ItemLastUpdUser"><?php  echo $row['ItemLastUpdUser'] ?></div></td>
	<td col_name="ItemLastUpdDate" col_type="" style="display: none;"><div class="column_ItemLastUpdDate"><?php  echo $row['ItemLastUpdDate'] ?></div></td>
	<td col_name="PRRequester" col_type="SELECT" style="display: none;"><div class="column_PRRequester"/><?php  echo $row['PRRequester'] ?></div></td>
	<td col_name="PRID" col_type="" style="display: none;"><div class="column_PRID"/><?php  echo $row['PRID'] ?></div></td>
	<td col_name="VoucherNo" col_type="" style="display: none;"><div class="column_VoucherNo"><?php  echo $row['VoucherNo'] ?></div></td>
	<td col_name="ChargeQty" col_type="TEXT" style="display: none;"><div class="column_ChargeQty"><?php  echo $row['ChargeQty'] ?></div></td>
	<td col_name="TaxFlag" col_type="SELECT" style="display: none;"><div class="column_TaxFlag"><?php  echo $row['TaxFlag'] ?></div></td>
	<td col_name="RecordType" col_type="" style="display: none;"><div class="column_RecordType"><?php  echo $row['RecordType'] ?></div></td>
        <td col_name="ItemTaxCode" col_type="" style="display: none;"><div class="column_ItemTaxCode"><?php  echo $row['ItemTaxCode'] ?></div></td>
        <!--<td col_name="ItemTaxAmt" col_type="" style="display: none;"><div class="column_ItemTaxAmt"><?php  echo $row['ItemTaxAmt'] ?> (<?php  echo ($row['TaxAccount'] ?? "") ?>)</div></td>-->
        <td col_name="ItemTaxAmt" col_type="" style="display: none;"><div class="column_ItemTaxAmt"><?php  echo $row['ItemTaxAmt'] ?></div></td>
        <!--<td col_name="TaxAccount" col_type="" style="display: none;"><div class="column_TaxAccount"><?php  echo ($row['TaxAccount'] ?? "") ?></div></td>-->
        <?php  if (($row['ReverseTaxAccount'] ?? "") != '') { ?>        
        <!--<td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"><?php  echo $row['ReverseTaxAmt'] ?> (<?php  echo $row['ReverseTaxAccount'] ?>)</div></td>-->
        <td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"><?php  echo $row['ReverseTaxAmt'] ?></div></td>
        <?php  } else {?>
        <td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"></div></td>
        <?php  } ?>
        <td col_name="NonDeductAccount" col_type="" style="display: none;"><div class="column_NonDeductAccount"><?php  echo ($row['NonDeductAccount'] ?? "") ?></div></td>
</tr>
								<?php  
									$InvLineArr[$k]['ID'] = $row['ID'];
									$InvLineArr[$k]['InvoiceLine'] = $row['InvoiceLine'];
									$InvLineArr[$k]['RowID'] = $randomrow;
                                                                        $InvLineArr[$k]['InvAmount'] = $row['InvAmount'];
                                                                        
                                                                        
								} } ?>
							</tbody>
						</table>
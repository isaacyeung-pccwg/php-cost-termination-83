<?php 



// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
// 处理数据加密
include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($_SERVER["DOCUMENT_ROOT"] . '/Lib/common.inc.php');
// include_once($insight_phpInc_path . '/Lib/common.inc.php');
// 导入公共函数
include_once 'functions.php';
// 处理当前表单许的用户组
$GpsAuth=NULL;
// 用户权限验证
include_once($insight_phpInc_path . "/auth.inc.php");
//getAppUser();
$ISPrint = true;
// 导入逻辑处理文件
include_once 'inc_payment.php';
include_once("IS_Common.php");

session_start();



/* IS Print Section */
//echo $InvHeaderData["ID"];
$payment_hist = getVoucherAndDisb($InvHeaderData["ID"]);
$rate_to_usd = $currencyExchange[$InvHeaderData["Currency"]];

$section[0]["title"] = ["is_id"=>"<div align=center>IS ID</div>", "ver_num"=>"<div align=center>Version No.</div>", "create_date"=>"<div align=center>Create Date</div>", "last_update"=>"<div align=center>Last Update</div>", "is_status"=>"<div align=center>IS Status</div>", "pmt_processor"=>"<div align=center>Payment Processor</div>", "pmt_type"=>"<div align=center>Payment Type</div>", "netting"=>"<div align=center>Payment Flag</div>"];

/*if ($InvHeaderData["NettingFlag"] == 'YES' || $InvHeaderData["NettingFlag"] == 'yes') {
$InvHeaderData["NettingFlag"] = "<span class=style1>".$InvHeaderData["NettingFlag"]."</span>";
}*/
if($InvHeaderData["NettingFlag"]=="NO" || $InvHeaderData["NettingFlag"]==""){
	$InvHeaderData["NettingFlag"] = "";
} else {
	$InvHeaderData["NettingFlag"] = "<span class=style1>".findPaymentFlagDesc($InvHeaderData["NettingFlag"])."</span>";
}

 $header_payment_type = "%".$InvHeaderData["PaymentCode"]."%";
	  
	   // record not exists
	 $sql = "select count(*)  from tblGenericCode where CodeType = 'ISCheck' and CodeCat = 'ISPrint' and CodeValue = 'RED' and Description like '$header_payment_type'";
	 $DBT1_max_id = mysqli_query($insightDBLink,$sql);
     $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	 $no_count = $DBTrow_2[0];
	 
	 //echo "<br>".$sql;   
	 
	  if ($no_count > 0) {
      $InvHeaderData["PaymentCode"] = "<span class=style1>".$InvHeaderData["PaymentCode"]."</span>";
	  }




$section[0][] = ["is_id"=>$InvHeaderData["FID"], "ver_num"=>$InvHeaderData["NextPaymentSeq"], "create_date"=>formatDate($InvHeaderData["CreateDate"], true), "last_update"=>formatDate($InvHeaderData["LastUpdDate"], true), "is_status"=>$InvHeaderData["InvoiceStatus"], "pmt_processor"=>getUserFullName(findPaymentProcessor($InvHeaderData["ID"])), "pmt_type"=>$InvHeaderData["PaymentCode"], "netting"=>$InvHeaderData["NettingFlag"]];
 
$section[1]["title"] = ["signed_co"=>"Charge To Company (Code)", "vendor_name"=>"Vendor Name (Code)", "pay_to_acct"=>"Pay To Account"];
$tempCode = findEpicorCompanyCode($InvHeaderData["SignedCo"]);
if ($tempCode)
	$tempCode = $tempCode[0];
$section[1][] = ["signed_co"=>findSignedCoName($InvHeaderData["SignedCo"])." (".$tempCode.")", "vendor_name"=>$InvHeaderData["VendorName"], "pay_to_acct"=>$InvHeaderData["PaytoCode"]];

//section 3

$section[3]["title"] = ["inv_line_num"=>"<div align=left>No", "pr_ct_num"=>"<div align=left>BR/PR/CT No. & Approver", "po_num"=>"<div align=left>PO No.", "wo_num_gl"=>"<div align=left>WO.No./ GL Code", "vendor_ref"=>"<div align=left>Item Description", "period_fr"=>"<div align=center>Period From", "period_to"=>"<div align=center>Period To", "inv_amt"=>"<div align=right>Invoice<br> Amount", "paid_amt"=>"<div align=right>Paid <br> Amount", "withhold_amt"=>"<div align=right>Withhold <br> Amount", "cn_offset_amt"=>"CN Offset <br>Amount", "payment_amt"=>"<div align=right>Payment <br> Amount", "item_status"=>"<div align=left>Item Status", "vo_num"=>"<div align=left>VO - DM No.", "tax_code"=>"<div align=left>Tax Code"];

$invoice_line_counter = 0;

$level3_subtotal_offset_amt = 0;

$ttl_inv_amt = 0;
$ttl_paid_amt = 0;
$ttl_withhold_amt = 0;
$ttl_payment_amt = 0;

foreach ($InvLineData as $line) {


//$DATAVV = $_SESSION["GLCode_counter"];
$_SESSION["GLCode_counter"] = '';
$_SESSION["WONum_counter"] = '';
//echo "<br>".$line[ID]." C ".$_SESSION["GLCode_counter"]." O ".$DATAVV;


      if ($line["RecordType"] == 'Charge') {
	
	//edit by fung 2011-10-14
	if($InvHeaderData["InvCurrentStep"]>$line["CurrentStep"]){
		$line["PaymentAmount"] = 0;
		$str_vo_num = "";
		$str_dm_num = "";
	} else {
		$str_vo_num = implode(", ", findVoucherOrDMNum($line["ID"], "VoucherNum"));
		$str_dm_num = implode(", ", findVoucherOrDMNum($line["ID"], "DMNum"));
	}
	
	 $invoice_line_counter = $invoice_line_counter + 1; 
	  
	//$str_vo_num = implode(", ", findVoucherOrDMNum($line["ID"], "VoucherNum"));
	//$str_dm_num = implode(", ", findVoucherOrDMNum($line["ID"], "DMNum"));
	$str_disb_num = implode(", ", findDisbNum($line["ID"]));
	$ttl_inv_amt += unformatAmount($line["InvAmount"]);
	$ttl_paid_amt += unformatAmount($line["PaidAmount"]);
	//$ttl_withhold_amt += 0;
	
	$ttl_payment_amt += unformatAmount($line["PaymentAmount"]);
	//$ttl_withhold_amt += $line["InvAmount"] - $line["PaidAmount"] - $line["PaymentAmount"];
	$ttl_withhold_amt += unformatAmount($line["InvAmount"]) - unformatAmount($line["PaidAmount"]) - unformatAmount($line["PaymentAmount"]);
	
	
	//disb no
	$sql = "select d.DisbNum  from tblISDisbursement d, tblISPayment p, tblISVoucher v, tblISMatchCI m, tblISInvLine 
 where tblISInvLine.ID = m.InvLineID and v.ID = m.VoucherID and v.ID = p.VoucherID and p.DisbursementID = d.ID and tblISInvLine.ID = '".$line["ID"]."'";

	   //echo $sql;
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $Disbnum = $DBTrow_2[0] ?? '';
	  
	 //TaxFlag 
	$sql = "select Description from tblGenericCode where CodeType = 'ISTrxCode' and CodeValue = (select TaxFlag from tblISInvLine where  ID = '".$line["ID"]."' and TaxFlag != 0)";

	   //echo $sql;
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $Tran_code = $DBTrow_2[0] ?? '';  
	  
	  if ($Tran_code != '') {
	  $Tran_code = "Trx Cost (".$Tran_code.")";
	  } else {
	   $Tran_code = '';
	  }
	  
	  
	  //echo "<br> gg :".$sql." ".$Tran_code;
	 //new logic


		$level3_inv_amt = unformatAmount($line["InvAmount"]);
        $level3_paid_amt = unformatAmount($line["PaidAmount"]); 
						
		$level3_payment_amt = unformatAmount($line["PaymentAmount"]); 
		$level3_withhold_amt = $level3_inv_amt - $level3_paid_amt - $level3_payment_amt;
		//echo $level3_inv_amt." ".$level3_paid_amt." ".$level3_withhold_amt." ".$level3_payment_amt."<br>";
		
		//$level3_inv_amt 
if ($level3_inv_amt < 0 && $level3_inv_amt != '') {
	$level3_inv_amt = $level3_inv_amt * -1;
	$level3_inv_amt = number_format($level3_inv_amt, 2);
	$level3_inv_amt = "(".$level3_inv_amt.")";
	}  else {
	//if ($level3_inv_amt > 0 && $level3_inv_amt != '') {
	
	$level3_inv_amt = number_format($level3_inv_amt, 2);
	
	}
	
	
	//$level3_paid_amt
if ($level3_paid_amt< 0 && $level3_paid_amt!= '') {
	$level3_paid_amt= $level3_paid_amt* -1;
	$level3_paid_amt= number_format($level3_paid_amt, 2);
	$level3_paid_amt= "(".$level3_paid_amt.")";
	}  else {
	
	//if ($level3_paid_amt> 0 && $level3_paid_amt!= '') {
	
	$level3_paid_amt= number_format($level3_paid_amt, 2);
	
	}
	
	
	//$level3_withhold_amt
if ($level3_withhold_amt< 0 && $level3_withhold_amt!= '') {
	$level3_withhold_amt= $level3_withhold_amt* -1;
	$level3_withhold_amt= number_format($level3_withhold_amt, 2);
	$level3_withhold_amt= "(".$level3_withhold_amt.")";
	}  else {
	
	
	//if ($level3_withhold_amt> 0 && $level3_withhold_amt!= '') {
	
	$level3_withhold_amt= number_format($level3_withhold_amt, 2);
	
	}
	
	
		//$level3_payment_amt
if ($level3_payment_amt< 0 && $level3_payment_amt!= '') {
	$level3_payment_amt= $level3_payment_amt* -1;
	$level3_payment_amt= number_format($level3_payment_amt, 2);
	$level3_payment_amt= "(".$level3_payment_amt.")";
	}  else {
	
	
	//if ($level3_payment_amt> 0 && $level3_payment_amt!= '') {
	
	$level3_payment_amt= number_format($level3_payment_amt, 2);
	
	}
	


//new logic 


$Invoice_Line_ID = $line["ID"];

//$sql = "SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine 
	//WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND 
	//tblISInvLine.ID = $Invoice_Line_ID 
	//AND (CostItemID IS NULL OR CostItemID = 0)";
	
$sql = "SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine 
               WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND 
               tblISMatchCI.OriginalInvLineID = $Invoice_Line_ID 
               AND (CostItemID IS NULL OR CostItemID = 0)";

	
	
  $DBT1_last = mysqli_query($insightDBLink,$sql);
  $DBTrow_last = mysqli_fetch_row($DBT1_last);
  $cn_offset_amt = $DBTrow_last[0];
  
  $level3_subtotal_offset_amt = $level3_subtotal_offset_amt +  $cn_offset_amt;
	  
	 //echo $sql." ".$cn_offset_amt."<br>"; 
	 
	 //$level3_payment_amt
if ($cn_offset_amt< 0 && $cn_offset_amt!= '') {
	$cn_offset_amt= $cn_offset_amt* -1;
	$cn_offset_amt= number_format($cn_offset_amt, 2);
	$cn_offset_amt= "(".$cn_offset_amt.")";
	}  else {
	
	
	//if ($level3_payment_amt> 0 && $level3_payment_amt!= '') {
	
	$cn_offset_amt= number_format($cn_offset_amt, 2);
	
	}
	
	if ($level3_paid_amt == '0.00') {
	$level3_paid_amt = '<center>-</center>';
	}
	
	if ($level3_withhold_amt == '0.00') {
	$level3_withhold_amt = '<center>-</center>';
	}
	
	if ($cn_offset_amt == '0.00') {
	$cn_offset_amt = '<center>-</center>';
	}
	
	if ($level3_payment_amt == '0.00') {
	$level3_payment_amt = '<center>-</center>';
	}
	
	if($InvHeaderData["InvCurrentStep"]>$line["CurrentStep"]){
		$pr_ct_num = "";
		$po_num = "";
		$wo_num_gl = "";
	} else {
		$pr_ct_num = composeCostItemDetail($VchLineData, $line["ID"], "PRCT");
		$po_num = $Tran_code." ".composeCostItemDetail($VchLineData, $line["ID"], "PO");
		$wo_num_gl = composeCostItemDetail_new_1($VchLineData, $line["ID"], "WOGL");
	}

	$TaxCode = getTaxCodeDisplay($line["ItemTaxCode"], $InvHeaderData["SignedCo"]);
	if ($Tran_code != '' ) {	
	
	$section[3][] = [
        "inv_line_num"=>"<div align=left>".$line["InvoiceLine"],
        "pr_ct_num"=>"<div align=left>".$pr_ct_num,
        "po_num"=>"<div align=left>".$po_num,
        //"wo_num_gl"=>"<div align=left>".composeCostItemDetail_new($VchLineData, $line["ID"], "WOGL", $Tran_code),
        "wo_num_gl"=>"<div align=left>".$wo_num_gl,
        //"vendor_ref"=>composeCostItemDetail($VchLineData, $line["ID"], "VR"),
        "vendor_ref"=>"<div align=left>".$line["Description"],
        "period_fr"=>"<div align=center>".formatDate($line["PeriodFrom"]),
        "period_to"=>"<div align=center>".formatDate($line["PeriodTo"]),
        //"inv_amt"=>number_format($line["InvAmount"], 2),
        //"paid_amt"=>number_format($line["PaidAmount"], 2),
        //"withhold_amt"=>number_format($line["InvAmount"]-$line["PaidAmount"]-$line["PaymentAmount"], 2),
        //"payment_amt"=>number_format($line["PaymentAmount"], 2),
        "inv_amt"=>$level3_inv_amt,
        "paid_amt"=>$level3_paid_amt,
        "withhold_amt"=>$level3_withhold_amt,
        "cn_offset_amt"=>$cn_offset_amt,
        "payment_amt"=>$level3_payment_amt,
        "item_status"=>"<div align=left>".$line["LineStatus"],
        "vo_num"=>"<div align=left>".$str_vo_num." - ".$str_dm_num,
        "tax_code"=>"<div align=left>".$TaxCode,
    ];
	} else {
	
	 
	
	$section[3][] = [
        "inv_line_num"=>"<div align=left>".$line["InvoiceLine"],
        "pr_ct_num"=>"<div align=left>".$pr_ct_num,
        "po_num"=>"<div align=left>".$po_num,
        //"wo_num_gl"=>"<div align=left>".composeCostItemDetail_new($VchLineData, $line["ID"], "WOGL", $Tran_code),
        "wo_num_gl"=>"<div align=left>".$wo_num_gl,
        //"vendor_ref"=>composeCostItemDetail($VchLineData, $line["ID"], "VR"),
        "vendor_ref"=>"<div align=left>".$line["Description"],
        "period_fr"=>"<div align=center>".formatDate($line["PeriodFrom"]),
        "period_to"=>"<div align=center>".formatDate($line["PeriodTo"]),
        //"inv_amt"=>number_format($line["InvAmount"], 2),
        //"paid_amt"=>number_format($line["PaidAmount"], 2),
        //"withhold_amt"=>number_format($line["InvAmount"]-$line["PaidAmount"]-$line["PaymentAmount"], 2),
        //"payment_amt"=>number_format($line["PaymentAmount"], 2),
        "inv_amt"=>$level3_inv_amt,
        "paid_amt"=>$level3_paid_amt,
        "withhold_amt"=>$level3_withhold_amt,
        "cn_offset_amt"=>$cn_offset_amt,
        "payment_amt"=>$level3_payment_amt,
        "item_status"=>"<div align=left>".$line["LineStatus"],
        "vo_num"=>"<div align=left>".$str_vo_num." - ".$str_dm_num,
        "tax_code"=>"<div align=left>".$TaxCode,
    ];
	
	}
	
	
	
	}
}

//new logic

    $level3_subtotal_inv_amt = $ttl_inv_amt; 
	$level3_subtotal_paid_amt = $ttl_paid_amt; 
	$level3_subtotal_withhold_amt = $ttl_withhold_amt; 
	$level3_subtotal_payment_amt = $ttl_payment_amt; 
	
	$level2_payment_amount = $level3_subtotal_payment_amt;
	
//$level3_subtotal_inv_amt 
if ($level3_subtotal_inv_amt < 0 && $level3_subtotal_inv_amt != '') {
	$level3_subtotal_inv_amt = $level3_subtotal_inv_amt * -1;
	$level3_subtotal_inv_amt_us = number_format($level3_subtotal_inv_amt*$rate_to_usd , 2);
	$level3_subtotal_inv_amt = number_format($level3_subtotal_inv_amt, 2);
	$level3_subtotal_inv_amt = "(".$level3_subtotal_inv_amt.")";
	$level3_subtotal_inv_amt_us = "(".$level3_subtotal_inv_amt_us.")";
	}  else {
	
	
	//if ($level3_subtotal_inv_amt > 0 && $level3_subtotal_inv_amt != '') {
	$level3_subtotal_inv_amt_us = number_format($level3_subtotal_inv_amt*$rate_to_usd, 2);
	$level3_subtotal_inv_amt = number_format($level3_subtotal_inv_amt, 2);
	
	
	}
	
	
	//$level3_subtotal_paid_amt
if ($level3_subtotal_paid_amt < 0 && $level3_subtotal_paid_amt != '') {
	$level3_subtotal_paid_amt = $level3_subtotal_paid_amt * -1;
	$level3_subtotal_paid_amt_us = number_format($level3_subtotal_paid_amt*$rate_to_usd , 2);
	$level3_subtotal_paid_amt = number_format($level3_subtotal_paid_amt, 2);
	$level3_subtotal_paid_amt = "(".$level3_subtotal_paid_amt.")";
	$level3_subtotal_paid_amt_us = "(".$level3_subtotal_paid_amt_us.")";
	}  else {
	
	
	//if ($level3_subtotal_paid_amt > 0 && $level3_subtotal_paid_amt != '') {
	$level3_subtotal_paid_amt_us = number_format($level3_subtotal_paid_amt*$rate_to_usd, 2);
	$level3_subtotal_paid_amt = number_format($level3_subtotal_paid_amt, 2);
	
	
	}
	
	//$level3_subtotal_withhold_amt
if ($level3_subtotal_withhold_amt < 0 && $level3_subtotal_withhold_amt != '') {
	$level3_subtotal_withhold_amt = $level3_subtotal_withhold_amt * -1;
	$level3_subtotal_withhold_amt_us = number_format($level3_subtotal_withhold_amt*$rate_to_usd , 2);
	$level3_subtotal_withhold_amt = number_format($level3_subtotal_withhold_amt, 2);
	$level3_subtotal_withhold_amt = "(".$level3_subtotal_withhold_amt.")";
	$level3_subtotal_withhold_amt_us = "(".$level3_subtotal_withhold_amt_us.")";
	}  else {
	
	
	//if ($level3_subtotal_withhold_amt > 0 && $level3_subtotal_withhold_amt != '') {
	$level3_subtotal_withhold_amt_us = number_format($level3_subtotal_withhold_amt*$rate_to_usd, 2);
	$level3_subtotal_withhold_amt = number_format($level3_subtotal_withhold_amt, 2);
	
	
	}
	
	
	//$level3_subtotal_payment_amt
if ($level3_subtotal_payment_amt < 0 && $level3_subtotal_payment_amt != '') {
	$level3_subtotal_payment_amt = $level3_subtotal_payment_amt * -1;
	$level3_subtotal_payment_amt_us = number_format($level3_subtotal_payment_amt*$rate_to_usd , 2);
	$level3_subtotal_payment_amt = number_format($level3_subtotal_payment_amt, 2);
	$level3_subtotal_payment_amt = "(".$level3_subtotal_payment_amt.")";
	$level3_subtotal_payment_amt_us = "(".$level3_subtotal_payment_amt_us.")";
	}  else {
	
	
	//if ($level3_subtotal_payment_amt > 0 && $level3_subtotal_payment_amt != '') {
	$level3_subtotal_payment_amt_us = number_format($level3_subtotal_payment_amt*$rate_to_usd, 2);
	$level3_subtotal_payment_amt = number_format($level3_subtotal_payment_amt, 2);
	
	}
	
	if ($level3_subtotal_offset_amt < 0 && $level3_subtotal_offset_amt != '') {
	$level3_subtotal_offset_amt = $level3_subtotal_offset_amt * -1;
	$level3_subtotal_offset_amt_us = number_format($level3_subtotal_offset_amt*$rate_to_usd , 2);
	$level3_subtotal_offset_amt = number_format($level3_subtotal_offset_amt, 2);
	$level3_subtotal_offset_amt = "(".$level3_subtotal_offset_amt.")";
	$level3_subtotal_offset_amt_us = "(".$level3_subtotal_offset_amt_us.")";
	}  else {
	
	
	//if ($level3_subtotal_offset_amt > 0 && $level3_subtotal_offset_amt != '') {
	$level3_subtotal_offset_amt_us = number_format($level3_subtotal_offset_amt*$rate_to_usd, 2);
	$level3_subtotal_offset_amt = number_format($level3_subtotal_offset_amt, 2);
	
	
	}


// new logic



$section[3]["subtotal_loc"] = [
    "pre_cols"=>["value"=>"", "colspan"=>5],
    "title"=>["value"=>"Subtotal (".$InvHeaderData["Currency"].")", "colspan"=>2],
    //"inv_amt"=>number_format($ttl_inv_amt, 2),
    //"paid_amt"=>number_format($ttl_paid_amt,2),
    //"withhold_amt"=>number_format($ttl_withhold_amt,2),
    //"payment_amt"=>number_format($ttl_payment_amt,2),
    "inv_amt"=>$level3_subtotal_inv_amt,
    "paid_amt"=>$level3_subtotal_paid_amt,
    "withhold_amt"=>$level3_subtotal_withhold_amt,
    "cnoffset_amt"=>$level3_subtotal_offset_amt,
    "payment_amt"=>$level3_subtotal_payment_amt,
    "post_cols"=>["value"=>"", "colspan"=>3],
];





$section[3]["subtotal_usd"] = [
    "pre_cols"=>["value"=>"", "colspan"=>5],
    "title"=>["value"=>"Subtotal (USD)", "colspan"=>2],
    //"inv_amt"=>number_format($ttl_inv_amt*$rate_to_usd, 2),
    //"paid_amt"=>number_format($ttl_paid_amt*$rate_to_usd, 2),
    //"withhold_amt"=>number_format($ttl_withhold_amt*$rate_to_usd, 2),
    //"payment_amt"=>number_format($ttl_payment_amt*$rate_to_usd, 2),
    "inv_amt"=>$level3_subtotal_inv_amt_us,
    "paid_amt"=>$level3_subtotal_paid_amt_us,
    "withhold_amt"=>$level3_subtotal_withhold_amt_us,
    "cnoffset_amt"=>$level3_subtotal_offset_amt_us,
    "payment_amt"=>$level3_subtotal_payment_amt_us,
    "post_cols"=>["value"=>"", "colspan"=>3],
];

//credit note 




//section 3



$section[2]["title"] = [
    "inv_num"=>"<div align=left>Invoice No.",
    "inv_date"=>"<div align=center>Invoice Date",
    "due_date"=>"<div align=center>Due Date",
    "curr"=>"<div align=center>Curr",
    "charge_amt"=>"Charge <br>Amount",
    "cn_amt"=>"CN <br>Amount",
    "inv_amt"=>"Invoice <br>Amount",
    "paid_amt"=>"Paid <br>Amount",
    "withhold_amt"=>"Withhold <br>Amount",
    "cn_offset_amt"=>"CN Offset <br>Amount",
    //"cn_credit_amt"=>"CN credit back <br>Amount",
    //"cn_settled_amt"=>"CN Settled <br>Amount",
    "cn_refund_amt"=>"CN Refund <br>Amount",
    "matched_amt"=>"Payment <br>Amount",
];

//new logic
$level2_inv_amt = calTotalInvAmount($InvHeaderData["ID"]);
$level2_paid_amt = calPaidOrPaymentAmount($InvHeaderData["ID"],"Paid");
$level2_withhold_amt = calWithholdAmount($InvHeaderData["ID"],"ISPrintPayment");
$level2_matched_amt = calPaidOrPaymentAmount($InvHeaderData["ID"],"Matched");
$level2_cn_offset_amt = calCNOffsetAmount($InvHeaderData["ID"]);
$level2_cn_creditback_amt = calCNCreditBackAmount($InvHeaderData["ID"]);
$level2_cn_refund_amt = calCNRefundAmount($InvHeaderData["ID"]);
$level2_charge_amt = calChargeAmount($InvHeaderData["ID"]);


$level2_subtotal_inv_amt = $level2_charge_amt + $level2_cn_creditback_amt;	


//$level2_subtotal_inv_amt 
if ($level2_subtotal_inv_amt < 0 && $level2_subtotal_inv_amt != '') {
	$level2_subtotal_inv_amt = $level2_subtotal_inv_amt * -1;
	$level2_subtotal_inv_amt = number_format($level2_subtotal_inv_amt, 2);
	$level2_subtotal_inv_amt = "(".$level2_subtotal_inv_amt.")";
	} else {
	//if ($level2_subtotal_inv_amt > 0 || $level2_subtotal_inv_amt == '') {
	
	$level2_subtotal_inv_amt = number_format($level2_subtotal_inv_amt, 2);
	
	}



//$level2_inv_amt 
if ($level2_inv_amt < 0 && $level2_inv_amt != '') {
	$level2_inv_amt = $level2_inv_amt * -1;
	$level2_inv_amt = number_format($level2_inv_amt, 2);
	$level2_inv_amt = "(".$level2_inv_amt.")";
	} else {
	//if ($level2_inv_amt > 0 || $level2_inv_amt == '') {
	
	$level2_inv_amt = number_format($level2_inv_amt, 2);
	
	}
	
	
//$level2_paid_amt
if ($level2_paid_amt< 0 && $level2_paid_amt!= '') {
	$level2_paid_amt= $level2_paid_amt* -1;
	$level2_paid_amt= number_format($level2_paid_amt, 2);
	$level2_paid_amt= "(".$level2_paid_amt.")";
	}  else {
	//if ($level2_paid_amt> 0 && $level2_paid_amt!= '') {
	
	$level2_paid_amt= number_format($level2_paid_amt, 2);
	
	}
	
//$level2_withhold_amt
if ($level2_withhold_amt < 0 && $level2_withhold_amt != '') {
	$level2_withhold_amt= $level2_withhold_amt* -1;
	$level2_withhold_amt= number_format($level2_withhold_amt, 2);
	$level2_withhold_amt= "(".$level2_withhold_amt.")";
	}  else {
	//if ($level2_withhold_amt> 0 && $level2_withhold_amt!= '') {
	
	$level2_withhold_amt= number_format($level2_withhold_amt, 2);
	
	}
	
	//$$level2_matched_amt
if ($level2_matched_amt< 0 && $level2_matched_amt!= '') {
	$level2_matched_amt= $level2_matched_amt* -1;
	$level2_matched_amt= number_format($level2_matched_amt, 2);
	$level2_matched_amt= "(".$level2_matched_amt.")";
	}  else {	

	$level2_matched_amt= number_format($level2_matched_amt, 2);
	
	}	
	
	//$level2_cn_offset_amt 
if ($level2_cn_offset_amt < 0 && $level2_cn_offset_amt != '') {
	$level2_cn_offset_amt = $level2_cn_offset_amt * -1;
	$level2_cn_offset_amt = number_format($level2_cn_offset_amt, 2);
	$level2_cn_offset_amt = "(".$level2_cn_offset_amt.")";
	} else {
	//if ($level2_cn_offset_amt > 0 || $level2_cn_offset_amt == '') {
	
	$level2_cn_offset_amt = number_format($level2_cn_offset_amt, 2);
	
	}

	//$level2_cn_creditback_amt 
if ($level2_cn_creditback_amt < 0 && $level2_cn_creditback_amt != '') {
	$level2_cn_creditback_amt = $level2_cn_creditback_amt * -1;
	$level2_cn_creditback_amt = number_format($level2_cn_creditback_amt, 2);
	$level2_cn_creditback_amt = "(".$level2_cn_creditback_amt.")";
	} else {
	
	$level2_cn_creditback_amt = number_format($level2_cn_creditback_amt, 2);
	
	}
	
	//$level2_charge_amt
if ($level2_charge_amt< 0 && $level2_charge_amt!= '') {
	$level2_charge_amt= $level2_charge_amt* -1;
	$level2_charge_amt= number_format($level2_charge_amt, 2);
	$level2_charge_amt= "(".$level2_charge_amt.")";
	}  else {	
	
	$level2_charge_amt= number_format($level2_charge_amt, 2);
	
	}


//new logic

$level2_payment_amount = $level2_payment_amount + $level2_cn_refund_amt;
	

if ($level2_payment_amount < 0 && $level2_payment_amount != '') {
	$level2_payment_amount = $level2_payment_amount * -1;
	$level2_payment_amount_us = number_format($level2_payment_amount*$rate_to_usd , 2);
	$level2_payment_amount = number_format($level2_payment_amount, 2);
	$level2_payment_amount = "(".$level2_payment_amount.")";
	$level2_payment_amount_us = "(".$level2_payment_amount_us.")";
	
	
	}  else {
	
	
	//if ($level2_payment_amount > 0 && $level2_payment_amount != '') {
	$level2_payment_amount_us = number_format($level2_payment_amount*$rate_to_usd, 2);
	$level2_payment_amount = number_format($level2_payment_amount, 2);
	
	
	}
	
	

if ($level2_cn_refund_amt < 0 && $level2_cn_refund_amt != '') {
	$level2_cn_refund_amt = $level2_cn_refund_amt * -1;
	$level2_cn_refund_amt_us = number_format($level2_cn_refund_amt*$rate_to_usd , 2);
	$level2_cn_refund_amt = number_format($level2_cn_refund_amt, 2);
	$level2_cn_refund_amt = "(".$level2_cn_refund_amt.")";
	$level2_cn_refund_amt_us = "(".$level2_cn_refund_amt_us.")";
	}  else {
	
	
	//if ($level2_cn_refund_amt > 0 && $level2_cn_refund_amt != '') {
	$level2_cn_refund_amt_us = number_format($level2_cn_refund_amt*$rate_to_usd, 2);
	$level2_cn_refund_amt = number_format($level2_cn_refund_amt, 2);
	
	
	}



$section[2][] = [
    "inv_num"=>"<div align=left>".$InvHeaderData["InvoiceNum"],
    "inv_date"=>"<div align=center>".formatDate($InvHeaderData["InvoiceDate"])."</div>",
    "due_date"=>"<div align=center>".formatDate($InvHeaderData["DueDate"]),
    "curr"=>"<div align=center>".$InvHeaderData["Currency"],
    //"inv_amt"=>number_format(calTotalInvAmount($InvHeaderData["ID"]), 2),
    //"paid_amt"=>number_format(calPaidOrPaymentAmount($InvHeaderData["ID"],"Paid"), 2),
    //"withhold_amt"=>number_format(calWithholdAmount($InvHeaderData["ID"]), 2),
    //"payment_amt"=>number_format(calPaidOrPaymentAmount($InvHeaderData["ID"],"Payment"), 2)
    "charge_amt"=>$level2_charge_amt,
    "cn_amt"=>$level2_cn_creditback_amt,
    "inv_amt"=>$level2_subtotal_inv_amt,
    "paid_amt"=>$level3_subtotal_paid_amt,
    "withhold_amt"=>$level3_subtotal_withhold_amt,
    "cn_offset_amt"=>$level3_subtotal_offset_amt,
    //"cn_credit_amt"=>$level2_cn_creditback_amt ,
    //"cn_settled_amt"=>number_format(calTotalInvAmount($InvHeaderData["ID"]), 2),
    "cn_refund_amt"=>$level2_cn_refund_amt,
    "matched_amt"=>$level2_payment_amount,
];





$section[4]["pre_title"] = ["Credit Note"=>["value"=>"<b><div align=center>Credit Note</div></b>", "colspan"=>7], "Link to Original Invoice(s)"=>["value"=>"<b><div align=center>Link to Original Invoice(s)</div></b>", "colspan"=>9]];





$section[4]["title"] = ["inv_line_num"=>"No", "Item_Description"=>"Item Description", "period_fr"=>"<div align=center>Period From", "period_to"=>"<div align=center>Period To", "CN_amt"=>"<div align=right>CN <br> Amount", "CN_Status"=>"CN Status", "DB_No"=>"DB No.", "cn_tax_code"=>"Tax Code", "CN_Type"=>"CN Type", "CN_Amt"=>"Credit<br>Amount", "IS_ID"=>"IS ID", "Inv_No"=>"Invoice No.", "Line_Item_No"=>"Item No.", "Item_Status"=>"Item Status", "Cost Item ID"=>"Cost Item ID", "vo_num"=>"VO No.", "disb_num"=>"DISB No.", "ori_tax_code"=>"Tax Code"];
//foreach ($InvLineData as $line) {

    // echo $line;
	//$str_vo_num = implode(", ", findVoucherOrDMNum($line["ID"], "VoucherNum"));
	//$str_dm_num = implode(", ", findVoucherOrDMNum($line["ID"], "DMNum"));
	//$str_disb_num = implode(", ", findDisbNum($line["ID"]));
	//$ttl_inv_amt += $line["InvAmount"];
	//$ttl_paid_amt += $line["PaidAmount"];
	//$ttl_withhold_amt += 0;
	//$ttl_withhold_amt += $line["InvAmount"] - $line["PaidAmount"] - $line["PaymentAmount"];
	//$ttl_payment_amt += $line["PaymentAmount"];
	
	//disb no
	//$sql = "select d.DisbNum from tblISDisbursement d, tblISPayment p, tblISVoucher v, tblISMatchCI m, tblISInvLine 
// where tblISInvLine.ID = m.InvLineID and v.ID = m.VoucherID and v.ID = p.VoucherID and p.DisbursementID = d.ID and tblISInvLine.ID = '".$line["ID"]."' and RecordType = 'Charge'";

	   //echo $sql;
	 // $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      //$DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	 // $Disbnum = $DBTrow_2[0];
	
	$sql_1 = "Select ID, InvoiceID, InvoiceLine, Description, PeriodFrom,  PeriodTo, InvAmount, CurrentStep, LineStatus, TaxCode from tblISInvLine where InvoiceID = '".$InvHeaderData["ID"]."' and RecordType = 'CN' order by ID asc";
	//echo $sql_1."<br>"; 
	 
	  $result_1 = mysqli_query($insightDBLink,$sql_1);
	  
	  $total_InvAmount_vv = 0;
   	  
	 //tblISInvline loop $t
	 
	 $credit_note_item = 0;
	 
    for ( $t = 1; $t <=mysqli_num_rows($result_1); $t++) {
    $DBTrow_1= mysqli_fetch_row($result_1);
	 
	 
	  $credit_note_item =  $credit_note_item + 1;
	 
	  $InvLine_ID = $DBTrow_1[0];
	  $InvoiceID = $DBTrow_1[1];
	  $InvoiceLine = $DBTrow_1[2];
	  $Description = $DBTrow_1[3];
	  $PeriodFrom = $DBTrow_1[4];
	  $PeriodTo = $DBTrow_1[5];
	  $InvAmount = $DBTrow_1[6];
	  $CurrentStep = $DBTrow_1[7];
	  $LineStatus = $DBTrow_1[8];
	$CnTaxCode = $DBTrow_1[9];
	$CnTaxCodeDisplay = getTaxCodeDisplay($CnTaxCode, $InvHeaderData["SignedCo"]);
	  
	  $sql_step = "select Description from tblGenericCode where CodeCat = 'CNStatus' and CodeType = 'ISStatus' and Sequence = '$CurrentStep'";
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql_step);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $Line_CurrentStep  = $DBTrow_dm[0];
	 // echo $sql_step."<br>";
	 
	 if ($LineStatus != '') {
	 $Line_CurrentStep = $Line_CurrentStep."<br>(".$LineStatus.")";
	 }
	  
	  $sql_dm = "SELECT DMNum from tblISVoucher where InvoiceID = '$InvoiceID' and DMPostDate is not null and DMPostDate > '2000-01-01' AND PaymentSeq = 0";
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql_dm);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $DMNum  = $DBTrow_dm[0] ?? '';
	  
	  $RemainCNAmount = $InvAmount;
	  $total_InvAmount_vv = $total_InvAmount_vv + $InvAmount;
	  
	  $sql = "select ID, InvLineID, CostItemID, OriginalInvoiceID, OriginalInvLineID, Amount from tblISMatchCI where InvLineID =  '".$InvLine_ID."'";
	// echo $sql."<br>"; 
	  $result_3 = mysqli_query($insightDBLink,$sql);
	  
	 $no_of_rows =mysqli_num_rows($result_3); 
   	 // tblISMatchCI loop  $x
    for ( $x = 1; $x <=$no_of_rows; $x++) {
    $DBTrow_2= mysqli_fetch_row($result_3);
	
	  $MCI_ID = $DBTrow_2[0];
	  $MCI_InvLineID = $DBTrow_2[1];
	  $MCI_CostItemID = $DBTrow_2[2];
	  $MCI_OriginalInvoiceID = $DBTrow_2[3];
	  $MCI_OriginalInvLineID = $DBTrow_2[4];
	  $MCI_Amount = $DBTrow_2[5];
	  
	  $sql_vv = "SELECT InvoiceNum FROM tblISInvoice WHERE ID = '$MCI_OriginalInvoiceID'";
	   $DBT1_max_id = mysqli_query($insightDBLink,$sql_vv);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $InvoiceNum  = $DBTrow_dm[0];
	  
	  $sql_vv = "SELECT InvoiceLine, CurrentStep, TaxCode FROM tblISInvLine WHERE ID = '$MCI_OriginalInvLineID'";
       $DBT1_max_id = mysqli_query($insightDBLink,$sql_vv);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $InvoiceLine_O  = $DBTrow_dm[0];
	  $CurrentStep_O  = $DBTrow_dm[1];
	$OriTaxCode = $DBTrow_dm[2];
	$OriTaxCodeDisplay = getTaxCodeDisplay($OriTaxCode, $InvHeaderData["SignedCo"]);
    // echo $sql_vv."<br>";
	 
	  $sql_step = "select Description from tblGenericCode where CodeCat = 'CNStatus' and CodeType = 'ISStatus' and Sequence = '$CurrentStep_O'";
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql_step);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $Line_CurrentStep_O  = $DBTrow_dm[0];
	 
	 //VO No. & DISB No.
	 $sql = "SELECT VoucherID FROM tblISMatchCI WHERE InvLineID IN (SELECT ID FROM tblISInvLine WHERE InvoiceID = '$MCI_OriginalInvoiceID' AND RecordType = 'Charge')
        AND CostItemID = '$MCI_CostItemID'";


//echo $sql."<br>";
	 
	 $result_11 = mysqli_query($insightDBLink,$sql);
	 
	 $id_sequence = "(''";
   	  
    for ( $a = 1; $a <=mysqli_num_rows($result_11); $a++) {
    $DBTrow_11 = mysqli_fetch_row($result_11);
	 $VoucherID = $DBTrow_11[0];
	 
	 
	 //echo "<br>".$ID." ".$Name;
	 $id_sequence = $id_sequence." ,'".$VoucherID."'";
	 //echo "<br>".$id_sequence;
	 }
	 $id_sequence = $id_sequence.")";
	// echo $id_sequence."<br>";
	 
	 //Vo No.
	 $sql ="SELECT VoucherNum FROM tblISVoucher WHERE ID IN $id_sequence"; 
     //echo "<br>".$sql."<br>";
	 $VoucherNum_sequence = '';
	 $result_12 = mysqli_query($insightDBLink,$sql);
	 for ( $b= 1; $b <=mysqli_num_rows($result_12); $b++) {
     $DBTrow_12 = mysqli_fetch_row($result_12);
	 $VoucherNum = $DBTrow_12[0];
	 $VoucherNum_sequence = $VoucherNum_sequence.$VoucherNum."  ";
	 }
	// $id_sequence = $id_sequence.")";
	 //echo $VoucherNum_sequence."<br>";

	 //Disb No.
	 $sql = "select d.DisbNum from tblISDisbursement d, tblISPayment p, tblISVoucher v where v.ID = p.VoucherID and d.ID = p.DisbursementID
            and v.ID in $id_sequence";
       // echo $sql."<br>";
		
		 $DisbNum_sequence = '';
	 $result_13 = mysqli_query($insightDBLink,$sql);
	 for ( $c= 1; $c <=mysqli_num_rows($result_13); $c++) {
     $DBTrow_13 = mysqli_fetch_row($result_13);
	 $DisbNum = $DBTrow_13[0];
	 $DisbNum_sequence = $DisbNum_sequence.$DisbNum."  ";
	 }
	// $id_sequence = $id_sequence.")";
	 //echo $DisbNum_sequence."<br><br><br>";
	 
	 //
	$CNType = ($MCI_CostItemID > 0)?"Refund":"Offset";
	
	if ( $MCI_CostItemID > 0) {
		$MCI_CostItemID = CIID($MCI_CostItemID);
	} else {
		$MCI_CostItemID = '';
	}
	
	if ($x > 1) {
	$Description = '';
	$PeriodFrom = '';
	$PeriodTo = '';
	$InvAmount = '';
	$Line_CurrentStep = '';
	$DMNum = '';
	}
	
	$RemainCNAmount = round(($RemainCNAmount - $MCI_Amount),4);
	
	//if ($InvAmount != '') {
	//$InvAmount = number_format($InvAmount, 2);
	//}
	
	if ($InvAmount < 0 && $InvAmount != '') {
	$InvAmount = $InvAmount * -1;
	$InvAmount = number_format($InvAmount, 2);
	$InvAmount = "(".$InvAmount.")";
	}  else if($InvAmount!='') {
	
	
	//if ($InvAmount > 0 && $InvAmount != '') {
	
	$InvAmount = number_format($InvAmount, 2);
	
	}

	if ($MCI_Amount < 0 && $MCI_Amount != '') {
		$MCI_Amount = $MCI_Amount * -1;
		$MCI_Amount = number_format($MCI_Amount, 2);
		$MCI_Amount = "(".$MCI_Amount.")";
	}  else {	
		$MCI_Amount = number_format($MCI_Amount, 2);	
	}	
	
	$section[4][] = [
        //"inv_line_num"=>$InvLine_ID,
        "inv_line_num"=>$InvoiceLine,
        "Item_Description"=>$Description,
        "period_fr"=>"<div align=center>".$PeriodFrom,
        "period_to"=>"<div align=center>".$PeriodTo,
        "CN_amt"=>"<div align=right>".$InvAmount,
        "CN_Status"=>$Line_CurrentStep,
        "DB_No"=>$DMNum,
        "cn_tax_code"=>$CnTaxCodeDisplay,
        "CN_Type"=>$CNType,
        "CN_Amt"=>"<div align=right>".$MCI_Amount."</div>",
        "IS_ID"=>$MCI_OriginalInvoiceID,
        "Inv_No"=>$InvoiceNum,
        "Line_Item_No"=>$InvoiceLine_O,
        "Item_Status"=>$Line_CurrentStep_O,
        "Cost Item ID"=>$MCI_CostItemID,
        "vo_num"=>$VoucherNum_sequence,
        "disb_num"=>$DisbNum_sequence,
        "ori_tax_code"=>$OriTaxCodeDisplay,
    ];
	
	
	}// tblISMatchCI loop
	
	if($RemainCNAmount<0){


		$RemainCNAmount = $RemainCNAmount * -1;
		$RemainCNAmount = number_format($RemainCNAmount, 2);
		$RemainCNAmount = "(".$RemainCNAmount.")";

		
		$section[4][] = ["inv_line_num"=>$InvoiceLine, "Item_Description"=>'', "period_fr"=>'', "period_to"=>'', "CN_amt"=>'', "CN_Status"=>'', "DB_No"=>'', "cn_tax_code"=>'', "CN_Type"=>"Refund", "CN_Amt"=>"<div align=right>".$RemainCNAmount."</div>", "IS_ID"=>'', "Inv_No"=>'', "Line_Item_No"=>'', "Item_Status"=>'', "Cost Item ID"=>'', "vo_num"=>'', "disb_num"=>'', "ori_tax_code"=>''];
	}
	
	if ($x == 1) {
	
	
	if ($InvAmount < 0 && $InvAmount != '') {
	$InvAmount = $InvAmount * -1;
	$InvAmount = number_format($InvAmount, 2);
	$InvAmount = "(".$InvAmount.")";
	}  else {
	
	
	//if ($InvAmount > 0 && $InvAmount != '') {
	
	$InvAmount = number_format($InvAmount, 2);
	
	}
	
	
	$section[4][] = [
        //"inv_line_num"=>$InvLine_ID,
        "inv_line_num"=>"<div align=left>".$InvoiceLine,
        "Item_Description"=>"<div align=left>".$Description,
        "period_fr"=>"<div align=center>".$PeriodFrom,
        "period_to"=>"<div align=center>".$PeriodTo,
        "CN_amt"=>"<div align=right>".$InvAmount,
        "CN_Status"=>"<div align=left>".$Line_CurrentStep,
        "DB_No"=>"<div align=left>".$DMNum,
        "cn_tax_code"=>$CnTaxCodeDisplay,
        "CN_Type"=>'',
        "CN_Amt"=>'',
        "IS_ID"=>'',
        "Inv_No"=>'',
        "Line_Item_No"=>'',
        "Item_Status"=>'',
        "Cost Item ID"=>'',
        "vo_num"=>'',
        "disb_num"=>'',
        "ori_tax_code"=>'',
    ];
	
	
	}
	
	
	}    //tblISInvline loop
//}

$credit_note_sub_amount = $total_InvAmount_vv;




if ($credit_note_sub_amount < 0 && $credit_note_sub_amount != '') {
	$credit_note_sub_amount = $credit_note_sub_amount * -1;
	$credit_note_sub_amount = number_format($credit_note_sub_amount, 2);
	$credit_note_sub_amount = "(".$credit_note_sub_amount.")";
	}  else {
	
	
	//if ($credit_note_sub_amount > 0 && $credit_note_sub_amount != '') {
	
	$credit_note_sub_amount = number_format($credit_note_sub_amount, 2);
	
	}



$section[4]["subtotal_loc"] = ["pre_cols"=>["value"=>"", "colspan"=>2], "title"=>["value"=>"Subtotal (".$InvHeaderData["Currency"].")", "colspan"=>2], "inv_amt"=>"<div align=right>".$credit_note_sub_amount, "post_cols"=>["value"=>"", "colspan"=>3]];



$credit_note_final_amount = $total_InvAmount_vv*$rate_to_usd;




if ($credit_note_final_amount < 0 && $credit_note_final_amount != '') {
	$credit_note_final_amount = $credit_note_final_amount * -1;
	$credit_note_final_amount = number_format($credit_note_final_amount, 2);
	$credit_note_final_amount = "(".$credit_note_final_amount.")";
	}  else {
	
	
	//if ($credit_note_final_amount > 0 && $credit_note_final_amount != '') {
	
	$credit_note_final_amount = number_format($credit_note_final_amount, 2);
	
	}


$section[4]["subtotal_usd"] = ["pre_cols"=>["value"=>"", "colspan"=>2], "title"=>["value"=>"Subtotal (USD)", "colspan"=>2], "inv_amt"=>"<div align=right>".$credit_note_final_amount, "post_cols"=>["value"=>"", "colspan"=>3]];




//

$section[5]["pre_title"] = ["payment"=>["value"=>"Voucher", "colspan"=>3], "disbursement"=>["value"=>"Debit Memo", "colspan"=>3], "voucher"=>["value"=>"Payment/Settlement", "colspan"=>7]];
$section[5]["title"] = ["voucher_num"=>"No.", "voucher_curr"=>"Curr", "voucher_amt"=>"Amount", "dm_num"=>"No.", "dm_curr"=>"Curr", "dm_amt"=>"Amount", "payment_date"=>"Date", "payment_ref"=>"TT Reference / CQ No.", "bank_ref"=>"Bank Reference", "disb_num"=>"No.", "disb_curr"=>"Curr", "disb_amt"=>"Amount", "disb_InvCurramt"=>$InvHeaderData["Currency"]." Amount"];

$ttl_dm_amt = 0;
$ttl_voucher_amt = 0;
$ttl_disb_InvCurramt = 0;

foreach ($payment_hist as $row) {

	//$ttl_disb_amt += $row["DisbAmt"];
	$ttl_disb_InvCurramt += $row["PayVouAmt"];
	//$ttl_voucher_amt += $row["VoucherAmount"];
	//$ttl_dm_amt += $row["DMAmt"];;
	
	
	if ($VoucherNum_holder == $row["VoucherNum"]){
	$row["VoucherAmount"] = 0;
	}
	
	if ($DMNum_holder == $row["DMNum"]){
	$row["DMAmt"] = 0;
	}
	
	$ttl_voucher_amt += $row["VoucherAmount"];
	$ttl_dm_amt += $row["DMAmt"];

    $section[5][] = ["voucher_num"=>$row["VoucherNum"], "voucher_curr"=>$row["VoucherCurr"], "voucher_amt"=>number_format($row["VoucherAmount"], 2), "dm_num"=>$row["DMNum"], "dm_curr"=>$row["VoucherCurr"], "dm_amt"=>number_format($row["DMAmt"], 2), "payment_date"=>formatDate($row["PaymentDate"]), "payment_ref"=>$row["PaymentReference"], "bank_ref"=>$row["BankReference"], "disb_num"=>$row["DisbNum"], "disb_curr"=>$row["DisbCurr"], "disb_amt"=>number_format($row["DisbAmt"], 2), "disb_InvCurramt"=>number_format($row["PayVouAmt"], 2)];
	
	$VoucherNum_holder = $row["VoucherNum"];
	$DMNum_holder = $row["DMNum"];
}

//Disb currency

//$sql = "SELECT count( distinct d.Currency)
		//FROM tblISInvoice i INNER JOIN tblISVoucher v ON i.ID = v.InvoiceID 
			//INNER JOIN tblISDisbursement d ON v.DisbursementID = d.ID WHERE InvoiceID = '".$InvHeaderData["ID"]."'";
$sql = "select count(distinct d.Currency) from tblISVoucher v, tblISPayment p, tblISDisbursement d
where v.InvoiceID = '".$InvHeaderData["ID"]."' and p.VoucherID = v.ID and p.DisbursementID = d.ID";			
			
			
			//echo  $sql."<br>";
			 $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $disb_currency  = $DBTrow_dm[0];
	  if ( $disb_currency == 1) {
	  
$sql = "select min(d.Currency) from tblISVoucher v, tblISPayment p, tblISDisbursement d
where v.InvoiceID = '".$InvHeaderData["ID"]."' and p.VoucherID = v.ID and p.DisbursementID = d.ID";			
	//$sql = "SELECT  d.Currency, count( distinct d.Currency)
		//FROM tblISInvoice i INNER JOIN tblISVoucher v ON i.ID = v.InvoiceID 
			//INNER JOIN tblISDisbursement d ON v.DisbursementID = d.ID WHERE v.InvoiceID = '".$InvHeaderData["ID"]."' group by d.Currency "; 
			//echo  $sql."<br>"; 
			 $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_dm = mysqli_fetch_row($DBT1_max_id);
	  $count_currency  = $DBTrow_dm[0];
	  
	  
	  } else {
	  
	  $count_currency = '';
	  }

// Disb currency


$section[5]["subtotal"] = ["voucher_subtotal"=>"Subtotal", "voucher_curr"=>($row["VoucherCurr"] ?? ""), "voucher_amt"=>number_format($ttl_voucher_amt, 2), "dm_subtotal"=>"Subtotal", "dm_curr"=>($row["VoucherCurr"] ?? ""), "dm_amt"=>number_format($ttl_dm_amt, 2), "pre_cols"=>["value"=>"", "colspan"=>5], "disb_subtotal"=>"Subtotal", "disb_InvCurramt"=>number_format($ttl_disb_InvCurramt, 2)];

$section[6]["title"] = ["log_num"=>"No.", "doc_type"=>"Event/Doc Type", "doc_details"=>"Event/Doc Details", "file_attach"=>"File Attachment", "create_date"=>"Create Date", "create_user"=>"Create User"];
foreach ($PaymentEventLogData as $key=>$row) {
	$section[6][] = ["log_num"=>$key+1, "doc_type"=>findISHdrDocTypeDesc($row["DocType"]), "doc_details"=>$row["Description"], "file_attach"=>$row["Attachment"], "create_date"=>formatDate($row["LogDate"], true), "create_user"=>getUserFullName($row["LogUser"])];
}

// Credit From Other IS(s) To Offset / Settle This Invoice


$section[7]["title"] = ["type_of_credit"=>"<div align=left>Type of Credit", "is_id"=>"<div align=left>IS ID (CN)", "invoice_num"=>"<div align=left>Invoice No. (CN)", "item_desc"=>"<div align=left>Item Description (CN)", "curr"=>"<div align=center>Curr.", "credit_amt"=>"<div align=right>Credit Amount", "item_status"=>"<div align=left>Item Status (CN)", "db_num"=>"<div align=left>DB No. (CN)", "tax_code"=>"<div align=left>Tax Code (CN)", "orig_is_id"=>"<div align=left>Original IS ID"];

//cc


$Invoice_id = $InvHeaderData["ID"];

$sql = "select InvLineID, Amount from tblISMatchCI where OriginalInvoiceID = '$Invoice_id' and OriginalInvLineID != ''";
//echo "<br>".$sql."<br>";

 $InvLineData_7 = getQueryResult($sql);
 $ttl_credit_amt = 0;

$rate_to_usd_special = 1;
$Currency = "";

foreach ($InvLineData_7 as $line) {



      //bb
    //  if ($line["RecordType"] == 'Charge') {
	
	$ttl_credit_amt = $ttl_credit_amt + $line["Amount"];
	
		$InvoiceLine_ID = $line["InvLineID"];

$sql = "select InvoiceID,Description, CurrentStep, TaxCode from tblISInvLine where ID = '$InvoiceLine_ID'";

  $DBT1 = mysqli_query($insightDBLink,$sql);
  $DBTrow = mysqli_fetch_row($DBT1);
  $InvoiceID = $DBTrow[0];
  $Description = $DBTrow[1];
  $CurrentStep = $DBTrow[2];
  $TaxCode = $DBTrow[3];
  $TaxCodeDisplay = getTaxCodeDisplay($TaxCode, $InvHeaderData["SignedCo"]);

  $sql = "select InvoiceNum, Currency from tblISInvoice where ID = '$InvoiceID'";

  $DBT1 = mysqli_query($insightDBLink,$sql);
  $DBTrow = mysqli_fetch_row($DBT1);
  $InvoiceNum = $DBTrow[0];
  $Currency = $DBTrow[1];
  
  $sql = "SELECT StatusName from tblPCActFlow where ReferenceID = '$InvoiceID' and Sequence = '$CurrentStep' ";
 $DBT1 = mysqli_query($insightDBLink,$sql);
  $DBTrow = mysqli_fetch_row($DBT1);
  $StatusName = $DBTrow[0];
  
  
  
  $rate_to_usd_special = $currencyExchange[$Currency];
  
  $sql = "select DMNum from tblISVoucher where InvoiceID = '$InvoiceID'";

  $DBT1 = mysqli_query($insightDBLink,$sql);
  $DBTrow = mysqli_fetch_row($DBT1);
  $DMNum = $DBTrow[0];
 
	//echo "<br>".$sql."<br>";  
	
	//level 7 credit amount
$level7_credit_amt = $line["Amount"];

if ($level7_credit_amt < 0 && $level7_credit_amt != '') {
	$level7_credit_amt = $level7_credit_amt * -1;
	$level7_credit_amt = number_format($level7_credit_amt, 2);
	$level7_credit_amt = "(".$level7_credit_amt.")";
	} else {
	
	
	$level7_credit_amt = number_format($level7_credit_amt, 2);
	
	}
	
	
	//aa
	$section[7][] = [
        "type_of_credit"=>"<div align=left>Offset",
        "is_id"=>"<div align=left>".$InvoiceID,
        "invoice_num"=>"<div align=left>".$InvoiceNum,
        "item_desc"=>"<div align=left>".$Description,
        //"period_fr"=>formatDate($line["PeriodFrom"]),
        //"period_to"=>formatDate($line["PeriodTo"]),
        //"inv_amt"=>number_format($line["InvAmount"], 2),
        //"paid_amt"=>number_format($line["PaidAmount"], 2),
        //"withhold_amt"=>number_format($line["InvAmount"]-$line["PaidAmount"]-$line["PaymentAmount"], 2),
        //"payment_amt"=>number_format($line["PaymentAmount"], 2),
        "curr"=>"<div align=center>".$Currency,
        "credit_amt"=>"<div align=right>".$level7_credit_amt,
        "item_status"=>"<div align=left>".$StatusName,
        "db_num"=>"<div align=left>".$DMNum,
        "tax_code"=>"<div align=left>".$TaxCodeDisplay,
        "orig_is_id"=>"<div align=left>".$Invoice_id,
    ]; //aa
	//}//bb
}//cc

//new logic

    $level7_subtotal_credit_amt = $ttl_credit_amt; 
	
	//echo $level7_subtotal_credit_amt."<br>";
	
//$level3_subtotal_inv_amt 
if ($level7_subtotal_credit_amt < 0 && $level7_subtotal_credit_amt != '') {
	$level7_subtotal_credit_amt = $level7_subtotal_credit_amt * -1;
	$level7_subtotal_credit_amt_us = number_format($level7_subtotal_credit_amt*$rate_to_usd_special , 2);
	$level7_subtotal_credit_amt = number_format($level7_subtotal_credit_amt, 2);
	$level7_subtotal_credit_amt = "(".$level7_subtotal_credit_amt.")";
	$level7_subtotal_credit_amt_us = "(".$level7_subtotal_credit_amt_us.")";
	}  else {
	
	
	//if ($level7_subtotal_credit_amt > 0 && $level7_subtotal_credit_amt != '') {
	$level7_subtotal_credit_amt_us = number_format($level7_subtotal_credit_amt*$rate_to_usd_special, 2);
	$level7_subtotal_credit_amt = number_format($level7_subtotal_credit_amt, 2);
	
	
	}
	
		
	
	
	
	
	


// new logic



$section[7]["subtotal_loc"] = [
    "pre_cols"=>["value"=>"", "colspan"=>3],
    "title"=>["value"=>"Subtotal (".$Currency.")", "colspan"=>2],
    //"inv_amt"=>number_format($ttl_inv_amt, 2),
    //"paid_amt"=>number_format($ttl_paid_amt,2),
    //"withhold_amt"=>number_format($ttl_withhold_amt,2),
    //"payment_amt"=>number_format($ttl_payment_amt,2),
    "inv_amt"=>$level7_subtotal_credit_amt,
];





$section[7]["subtotal_usd"] = [
    "pre_cols"=>["value"=>"", "colspan"=>3],
    "title"=>["value"=>"Subtotal (USD)", "colspan"=>2],
    //"inv_amt"=>number_format($ttl_inv_amt*$rate_to_usd, 2),
    //"paid_amt"=>number_format($ttl_paid_amt*$rate_to_usd, 2),
    //"withhold_amt"=>number_format($ttl_withhold_amt*$rate_to_usd, 2),
    //"payment_amt"=>number_format($ttl_payment_amt*$rate_to_usd, 2),
    "inv_amt"=>$level7_subtotal_credit_amt_us,
];

// Credit From Other IS(s) To Offset / Settle This Invoice




function composeCostItemDetail($cost_items, $inv_line, $type) {
global $insightDBLink;
//echo $cost_items." ".$inv_line." ".$type."<br>";
	
	$PO_counter = '';
	$ReqDetailID_counter = '';
	$TermReqID_counter = '';
	
	$WONum_counter = '';
	//$GLCode_counter = '';
	$VendorRef_counter = '';
	    
	//33
	$val = [];
	foreach ($cost_items as $ci) {
	
	//echo "<br>".$ci["InvLineID"]." ".$inv_line."leeds united ".$ci["GLCode"];
		//22
		if ($ci["InvLineID"] == $inv_line) {
		
		//echo "<br>".$ci["InvLineID"]." ".$inv_line."leeds united ".$ci["GLCode"];
			
			//11
			switch ($type) {
				case "PRCT":
				//echo "<br>".$ci["InvLineID"]." ".$ci["ReqDetailID"]." ".$ci["TermReqID"]."chelsea<br>";
					if ($ci["ReqDetailID"] && $ReqDetailID_counter != $ci["ReqDetailID"]) {
						$pr_id = findPRIDWithReqDetailID($ci["ReqDetailID"]);
						
						$prApprover=findApprover($pr_id, "PRReq");
						
						//[2018.07.25, Ken, ITR49766]
						if ($prApprover=='Auto, System') {
						
							$brApproverList = findBRApprover($pr_id);
							
							foreach ($brApproverList as $row) {
								$BRID = $row["BRID"];
								$BRApproverName[] = $row["FullStaffName"];
							}
		
							$val[] = BRID($BRID)." (".implode(", ",$BRApproverName).") <br><br>" . PRID($pr_id)." (".$prApprover.") ";

						} else {

							$val[] = PRID($pr_id)." (".$prApprover.") ";
						}
						
						$ReqDetailID_counter = $ci["ReqDetailID"];
						//echo "<br>".$pr_id;
						
					} elseif ($ci["TermReqID"] && $TermReqID_counter != $ci["TermReqID"]) {
					
					
					   // $prev_ci = $ci["CostItemID"];
						//$SQL_co = "select ID from tblPCTermReq where PrevCostItemID = '$prev_ci' ";
                       // $DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
                       // $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                       // $term_id = $DBTrow_signedco[0];
                       
					
						$val[] = TRID($ci["TermReqID"])." (".findApprover($ci["TermReqID"], "TRReq").")";
						$TermReqID_counter = $ci["TermReqID"];
					}
					break;
				case "PO":
					if ($ci["PONumber"] && $PO_counter != $ci["PONumber"]) {
						$val[] = $ci["PONumber"];
						$PO_counter = $ci["PONumber"];
					}
					break;
				case "WOGL":
					if ($ci["WONum"] && $_SESSION["WONum_counter"] != $ci["WONum"]) {
						$val[] = $ci["WONum"];
						//$WONum_counter = $ci["WONum"];
						
						$_SESSION["WONum_counter"] = $ci["WONum"];
						
					} elseif ($ci["GLCode"] && $_SESSION["GLCode_counter"] != $ci["GLCode"] ) {
						//$val[] = substr($ci["GLCode"], 0, 5)."-".substr($ci["GLCode"], 6, 4);
						$val[] = substr($ci["GLCode"], 0, 9);
						
						  $_SESSION["GLCode_counter"] = $ci["GLCode"];
						 // echo "<br> 1 ".$_SESSION["GLCode_counter"]." ".substr($ci["GLCode"], 0, 9);
					}
					break;
				case "VR":
					//$val[] = $ci["VendorCircuitID"]." (".$ci["VendorRefNo"].")";
					 //$val[] = $ci["VendorRef"];
					 
					    $Line_ID = $ci["InvLineID"];
       $sql = "select VendorRef from tblISInvLine where ID = '$Line_ID'";
	   //echo $sql;
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $VendorRef = $DBTrow_2[0];
					 
					 if ($VendorRef != '' && $VendorRef_counter != $VendorRef) {
					 $val[] = $VendorRef;
					$VendorRef_counter = $VendorRef;
					  }
					break;
			}	//11			
		} //22
	} //33
	return implode(", ", $val);
}

function composeCostItemDetail_new_1($cost_items, $inv_line, $type) {
global $insightDBLink;
//echo $cost_items." ".$inv_line." ".$type."<br>";

    $PO_counter = '';
	$ReqDetailID_counter = '';
	$TermReqID_counter = '';
	
	$WONum_counter = '';
	//$GLCode_counter = '';
	$VendorRef_counter = '';
	    
	
	//33
	$val = [];
	foreach ($cost_items as $ci) {
	
	
		
	
	
		//22
		if ($ci["InvLineID"] == $inv_line) {
		
		$invoice_line_id = $ci["InvLineID"];
$SQL_co = "Select GLCode from tblISMatchCI where InvLineID = '$invoice_line_id'";
$DBT1_order = mysqli_query($insightDBLink,$SQL_co);
  $DBTrow_order = mysqli_fetch_row( $DBT1_order);
  $special_GLCode = $DBTrow_order[0];
 // echo "<br>".$SQL_co ." ".$special_GLCode;
			// $special_GLCode = substr($special_GLCode, 0, 5)."-".substr($special_GLCode, 6, 4);
			$special_GLCode = substr($special_GLCode, 0, 9);
			//11
			switch ($type) {
				case "PRCT":
				
					if ($ci["ReqDetailID"] && $ReqDetailID_counter != $ci["ReqDetailID"]) {
						$pr_id = findPRIDWithReqDetailID($ci["ReqDetailID"]);
						$val[] = PRID($pr_id)." (".findApprover($pr_id, "PRReq").")"."<br>".$special_GLCode;
						$ReqDetailID_counter = $ci["ReqDetailID"];
						
					} elseif ($ci["TermReqID"] && $TermReqID_counter != $ci["TermReqID"]) {
						$val[] = TRID($ci["TermReqID"])." (".findApprover($ci["ReqDetailID"], "TRReq").")"."<br>".$special_GLCode;
						$TermReqID_counter = $ci["TermReqID"];
						
					}
					break;
				case "PO":
					if ($ci["PONumber"] && $PO_counter != $ci["PONumber"]) {
						$val[] = $ci["PONumber"]."<br>".$special_GLCode;
						$PO_counter = $ci["PONumber"];
					}
					break;
				case "WOGL":
					if ($ci["WONum"] && $_SESSION["WONum_counter"] != $ci["WONum"]) {
						//$val[] = $ci["WONum"]."<br>".$special_GLCode;
						$val[] = $ci["WONum"];
						
						//$WONum_counter = $ci["WONum"];
						
						$_SESSION["WONum_counter"] = $ci["WONum"];
						
					} elseif ($ci["GLCode"] && $_SESSION["GLCode_counter"] != $ci["GLCode"] ) {
						//$val[] = $ci["GLCode"]."<br>".$special_GLCode;
						$val[] = substr($ci["GLCode"], 0, 9);
						
						$_SESSION["GLCode_counter"] = $ci["GLCode"];
						//echo "<br>  ".$_SESSION["GLCode_counter"]." ".$special_GLCode;
					}
					break;
				case "VR":
					
					 
					    $Line_ID = $ci["InvLineID"];
       $sql = "select VendorRef from tblISInvLine where ID = '$Line_ID'";
	   //echo $sql;
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $VendorRef = $DBTrow_2[0];
					
					 if ($VendorRef != '' && $VendorRef_counter != $VendorRef) {
					 $val[] = $VendorRef."<br>".$special_GLCode;
					$VendorRef_counter = $VendorRef;
					  }
					
					
					
					break;
			}	//11			
		} //22
	} //33
	return implode(", ", $val);
}





function drawHorizontalTable($rows, $title=null, $no_border=null) {
//echo $title;


if ($title == 'Event Log') {
$align = 'align=left';
} else {
$align = 'align=right';
}


if ($title == 'Credit Note Item(s)') {
$align = '';
}

	$cols = count($rows["title"]);
	$str_echo = "<table>"; 
	if ($title) {
		$str_echo .= "<tr><th colspan=\"$cols\" style=\"background-color:#ffffff;color:#000000\">$title</th></tr>"; 
	}
	foreach ($rows as $key=>$row) {
		$str_echo .= "<tr id=\"row_$key\">";
		
		foreach ($row as $col_id=>$value) {
		//echo $col_id=>$value;
			if (is_array($value)) {
			
				$str_echo .= "<td id=\"col_$col_id\" colspan=\"".$value["colspan"]."\">"; 
				$str_echo .= ($value["value"]=="")?"&nbsp;":$value["value"];
				$str_echo .= "</td>";			
			} else {
				$str_echo .= "<td ".$align.">"; 
				$str_echo .= ($value=="")?"&nbsp;":$value;
				$str_echo .= "</td>";
			}
		}
		$str_echo .= "</tr>";
	}
	$str_echo .= "</table>";
	echo $str_echo;
}
   
function drawVerticalTable($rows) {
	$str_echo = "<table style=\"width:100%;border-collapse:collapse;border:1px solid black\">";
	foreach ($rows["title"] as $key=>$title) {
		$str_echo .= "<tr>";
		$str_echo .= "<td style=\"width:25%;border:1px solid black\" >";
		$str_echo .= $title ?: "&nbsp;";
		$str_echo .= "</td>";			
		foreach ($rows as $row_num=>$value) {
			if (is_numeric($row_num)) {
				$str_echo .= "<td style=\"font-weight:bold;border:1px solid black\" >";
				$str_echo .= ($value[$key]=="")?"&nbsp;":$value[$key];
				$str_echo .= "</td>";
			}
		}
		$str_echo .= "</tr>";
	}
	$str_echo .= "</table>";
	echo $str_echo;
}

function findApprover($id, $type) {
global $insightDBLink;
	if ($type!="PRReq" && $type!="TRReq") return; // $type: PR = "PRReq", CT = "TRReq"

	$sql = "SELECT CASE WHEN Staffnickname = '' THEN CONCAT( StaffNameLast, ', ', StaffNameFirst ) 
			ELSE CONCAT( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) END AS FullStaffName
		FROM tblPCActFlow a LEFT JOIN tblStaffInfo s ON a.ActionUser = s.LoginName
		WHERE a.LevelInd = '$type' AND a.Role = 'Approver' AND a.ReferenceID = $id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}		
}

function findVoucherOrDMNum($inv_line_id, $type) {
global $insightDBLink;
	// $type = VoucherNum / DMNum
	$start = ["VoucherNum"=>"V", "DMNum"=>"D"];
	$sql = "SELECT distinct($type) FROM tblISMatchCI m INNER JOIN tblISVoucher v ON m.VoucherID = v.ID 
		WHERE InvLineID = $inv_line_id AND $type LIKE '".$start[$type]."%'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$num = [];
		while ($value = mysqli_fetch_array($query)) {
			$num[] = $value[$type];
		}
		return $num;
	} else {
		return false;
	}
}

function findDisbNum($inv_line_id) {
global $insightDBLink;
	//$sql = "SELECT DisbNum FROM tblISMatchCI m INNER JOIN tblISVoucher v ON m.VoucherID = v.ID 
		//INNER JOIN tblISDisbursement d ON v.DisbursementID = d.ID WHERE InvLineID = $inv_line_id";
	$sql = "SELECT d.DisbNum FROM tblISMatchCI m, tblISVoucher v, tblISPayment p, tblISDisbursement d
	    where m.InvLineID = $inv_line_id and m.VoucherID = v.ID and p.VoucherID = v.ID and p.DisbursementID = d.ID";
		//echo $sql."<br>";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$disb_num = [];
		while ($value = mysqli_fetch_array($query)) {
			$disb_num[] = $value["DisbNum"];
		}
		return $disb_num;
	} else {
		return false;
	}
}

function getVoucherAndDisb($is_id) {
global $insightDBLink;
	// payment history
	//$sql = "SELECT d.PaymentDate, d.PaymentReference, d.BankReference, d.DisbNum, d.Currency AS DisbCurr, d.Amount AS DisbAmt,
			//v.VoucherNum, i.Currency AS VoucherCurr, v.VoucherAmt, v.DMNum, v.DMAmt
		//FROM tblISInvoice i INNER JOIN tblISVoucher v ON i.ID = v.InvoiceID 
			//INNER JOIN tblISDisbursement d ON v.DisbursementID = d.ID WHERE InvoiceID = $is_id"; 
			
			$sql = "Select d.PaymentDate,d.PaymentReference,d.BankReference, d.DisbNum,
d.Currency AS DisbCurr, p.DisbAmount AS DisbAmt, p.VoucherAmount as PayVouAmt, v.VoucherNum, i.Currency AS VoucherCurr, v.VoucherAmt as VoucherAmount, v.DMNum, v.DMAmt
from tblISVoucher v, tblISPayment p, tblISDisbursement d, tblISInvoice i
Where p.DisbursementID = d.ID and p.VoucherID = v.ID
And v.InvoiceID = i.ID and InvoiceID = $is_id
order by v.ID,d.ID"; 
//group by d.PaymentDate,d.PaymentReference,d.BankReference, d.DisbNum,
//d.Currency , d.Amount , v.VoucherNum, i.Currency , p.VoucherAmount, v.DMNum, v.DMAmt";
			
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$payment_hist = [];
		while ($value = mysqli_fetch_array($query)) {
			$payment_hist[] = $value;
		}
		return $payment_hist;
	} else {
		return false;
	}	
}

function findISHdrDocTypeDesc($doc_type) {
global $insightDBLink;
	if ($doc_type=="STATUS") return "Status Change";
	
	$sql = "SELECT Description FROM tblGenericCode 
		WHERE CodeType = 'DocType' AND CodeValue = '$doc_type' AND CodeCat = 'EventISHdr'"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}	
}

function formatDate($date, $bln_time=null) {
	if (!$date || $date=="0000-00-00") {
		return false;
	} else {
		$time = "";
		if ($bln_time) $time = "H:i:s";
		return date("d-M-Y $time", strtotime($date));
	}
}

function findPRIDWithReqDetailID($req_detail_id) {
	$sql = "SELECT ReqID FROM tblPCReqDetail WHERE ID = $req_detail_id";
	return getOneCell($sql);
}

function findPaymentProcessor($is_id) {
	$sql = "SELECT ActionUser FROM tblPCActFlow	WHERE LevelInd = 'IS' AND ReferenceID = $is_id
		AND Role = 'Payment Processor' AND ActionUser IS NOT NULL AND ActionUser <> ''";
	return getOneCell($sql);
}

function findBRApprover($reqID) {
global $insightDBLink;

	$sql = "select bl.BRID, 
				CASE WHEN s.Staffnickname = '' THEN CONCAT( s.StaffNameLast, ', ', s.StaffNameFirst ) 
				ELSE CONCAT( s.StaffNameLast, ', ', s.StaffNameFirst, ', ', s.Staffnickname ) 
				END AS FullStaffName 
				from tblPCActFlow a
					inner join tblPCReqDetail pl on pl.reqid=$reqID and pl.linenum=1
					inner join tblBRBudgetLine bl on bl.id=pl.BudgetItemID
					inner join tblStaffInfo s on s.loginname=a.ActionUser
				where
					a.LevelInd='BR'
					and a.ReferenceID=bl.BRID
					and a.Role='Approver'";

	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$brApproverList[] = $value;
		}
		return $brApproverList;
	} else {
		return false;
	}	

	
}

function BRID($value) {
	return "BR".str_pad($value, 8, "0", STR_PAD_LEFT);
}

function getTaxCodeDisplay($TaxCode, $SignedCo) {
global $insightDBLink;
	if (isset($TaxCode) && !(trim($TaxCode) === "")) {
		$sql = "SELECT EnglishName FROM tblRefVATCode WHERE TaxCode = '".$TaxCode."' AND SignedCo = ".$SignedCo;
		$query = mysqli_query($insightDBLink, $sql);
		if ($query) {
			$value = mysqli_fetch_array($query);
			return $TaxCode." - ".($value[0] ?? "");
		}
	}
	return "";
}

?>
<html>
  <head>
    <title>IS Printout for Payment Processor - <?php echo ISID($id)?></title>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <link type="text/css" href="<?php echo $insight_root?>/mainStyle.css" rel="stylesheet" />
    <style type="text/css">
		td { font-family:Arial,Geneva,sans-serif; padding:1px; }
		th { font-family:Arial,Geneva,sans-serif; font-size:medium; }
		div { font-family:Arial,Geneva,sans-serif; }
		body { font-family:Arial,Geneva,sans-serif; }
		table { width:100%; border-collapse:collapse; margin-top:25px; }
		
		p#sec_0 #row_0 { font-weight:bold; }
		
		p#sec_0 #row_0 td { border-top:solid 1px black; text-align:center;}
		
		p#sec_2 table td { border:solid 1px black; }
		p#sec_2 #row_0 { font-weight:bold; }
		
		p#sec_3 table th, p#sec_3 table td { border:solid 1px black; }
		p#sec_3 #row_title { font-weight:bold; }
		p#sec_3 #row_subtotal_loc { font-weight:bold; }
		p#sec_3 #row_subtotal_usd { font-weight:bold; }
		p#sec_3 #col_pre_cols { border:none; }
		p#sec_3 #col_post_cols { border:none; }
		
		
		
		p#sec_5 table th, p#sec_5 table td { border:solid 1px black; }
		p#sec_5 #row_pre_title { font-weight:bold; text-align:center; }		
		p#sec_5 #row_title { font-weight:bold; }
		p#sec_5 #row_subtotal { font-weight:bold; }
		p#sec_5 #col_pre_cols { border:none; }
		
		p#sec_6 table th, p#sec_6 table td { border:solid 1px black; }
		p#sec_6 #row_title { font-weight:bold; text-align:center; }
		p#sec_6 { margin-bottom:25px; }
		.style1 {color: #FF0000}
		
		p#sec_7 table th, p#sec_7 table td { border:solid 1px black; }
		p#sec_7 #row_title { font-weight:bold; }
		p#sec_7 #row_subtotal_loc { font-weight:bold; }
		p#sec_7 #row_subtotal_usd { font-weight:bold; }
		p#sec_7 #col_pre_cols { border:none; }
		p#sec_7 #col_post_cols { border:none; }
		
    </style>	
	
    <script type="text/javascript" src="jquery.js" ></script>
    <script type="text/javascript" src="script_common.js" ></script>
  </head>
  <body style="margin:0px;padding:0px;">
	<p id="sec_0"><?php echo drawHorizontalTable($section[0])?></p>		
	<p id="sec_1"><?php echo drawVerticalTable($section[1])?></p>		
	<p id="sec_2"><?php echo drawHorizontalTable($section[2])?></p>
	<?php  if (calTotalInvAmount($InvHeaderData["ID"])*$rate_to_usd > 100000 && calTotalInvAmount($InvHeaderData["ID"])*$rate_to_usd < 1000000) { ?>
	<p><table style="font-weight:bold;color:red"><tr>
		<td>IMPORTANT: </td>
		<td>Invoice amount is greater than USD 100,000, please seek approval from CEO and Group CFO</td>
	</tr></table></p>
	<?php  } ?>
	<?php  if (calTotalInvAmount($InvHeaderData["ID"])*$rate_to_usd >= 1000000 && calTotalInvAmount($InvHeaderData["ID"])*$rate_to_usd < 10000000) { ?>
	<p><table style="font-weight:bold;color:red"><tr>
	<tr>
		<td>&nbsp;</td>
		<td>/ Invoice amount is greater than USD 1million, please seek approval from CEO, one member of OPSCOM and Group CFO</td>
	</tr></table></p>
	<?php  } ?>
	<p id="sec_3"><?php 
	
	if ($invoice_line_counter > 0) {
	
	drawHorizontalTable($section[3], "Invoice Line Item(s)");
	
	}
	?></p>	
	
	<p id="sec_3"><?php 
	
	if ($credit_note_item > 0) {
	
	drawHorizontalTable($section[4], "Credit Note Item(s)");
	
	}
	
	?></p>	
	
		
	<p id="sec_7"><?php echo drawHorizontalTable($section[7], "Credit From Other IS(s) To Offset / Settle This Invoice")?></p>
	<p id="sec_5"><?php echo drawHorizontalTable($section[5], "Payment History")?></p>		
	<p id="sec_6"><?php echo drawHorizontalTable($section[6], "Event Log")?></p>
	 	
	
	<p>&nbsp;</p>
  </body>
</html>
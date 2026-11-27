<?php 

// File holder Ken @ 28 Nov 2014 Task# 
// File holder Ken @ 15 Oct 2014 Task# 24892

function AP_Handshake($ID, $Instatus){

include_once(getenv("INSIGHT_CONFIG"));
//include($insight_phpInc_path . "/auth.inc.php");
include_once 'functions.php';

    global $webhynet_email;
	global $intranet_naming;
	global $PHP_AUTH_USER;
	global $BDM_FullName;
	global $server_path;
	global $database;
	global $EPI_HOSTNAME;
	global $EPI_USERNAME;
	global $EPI_PASSWORD;
	$FromTitle="$intranet_naming System";
	$headers=$webhynet_email;
        
        $returnStatus = false;
	
	 $link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
	
	//$now=date("Y-m-d");
	$now=date("m-d-Y");
	//echo $now;
	$start_date = '1950-01-01';
	$start = strtotime($start_date);  
	
	$end = strtotime($now);
	//$date_entered = ($end - $start)/(24 * 60 * 60) + 711858;
	$date_entered = $now;
	//$ID = '73';
	//$Instatus = 1;
	
	//loop tblISInvoice 
	//$sql_main = "select SignedCo, NextPaymentSeq, InvoiceDate, DueDate, ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency, NextPaymentSeq  from tblISInvoice where ID  = '$ID' and NextPaymentSeq = 1"; 
	$sql_main = "select SignedCo, NextPaymentSeq, InvoiceDate, DueDate, ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency  from tblISInvoice where ID  = '$ID' "; 
	
	 //echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISInvoice_SignedCo = $DBTrow_3[0];
		$NextPaymentSeq = $DBTrow_3[1];
		$tblISInvoice_InvoiceDate = $DBTrow_3[2];
		$tblISInvoice_DueDate = $DBTrow_3[3];
		$tblISInvoice_ReceiveDate = $DBTrow_3[4];
		$tblISInvoice_VendorCode = $DBTrow_3[5];
		$tblISInvoice_PaytoCode = $DBTrow_3[6];
		$tblISInvoice_PaymentTerm = $DBTrow_3[7];
		$tblISInvoice_PaymentCode = $DBTrow_3[8];
		$tblISInvoice_InvoiceNum = $DBTrow_3[9];
		$tblISInvoice_Currency = $DBTrow_3[10];
		$tblISInvoice_NextPaymentSeq = $DBTrow_3[11];
                
		
	 if ($tblISInvoice_InvoiceDate <> '' & $tblISInvoice_InvoiceDate <> '0000-00-00') {
  $tblISInvoice_InvoiceDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_InvoiceDate)));
  $tblISInvoice_InvoiceDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_InvoiceDate)));
  $tblISInvoice_InvoiceDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_InvoiceDate)));   
  $tblISInvoice_InvoiceDate = $tblISInvoice_InvoiceDate_month."-".$tblISInvoice_InvoiceDate_day."-"."20".$tblISInvoice_InvoiceDate_year;
	}	 
	
	if ($tblISInvoice_DueDate <> '' && $tblISInvoice_DueDate <> '0000-00-00') {
  $tblISInvoice_DueDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_DueDate)));
  $tblISInvoice_DueDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_DueDate)));
  $tblISInvoice_DueDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_DueDate)));   
  $tblISInvoice_DueDate = $tblISInvoice_DueDate_month."-".$tblISInvoice_DueDate_day."-"."20".$tblISInvoice_DueDate_year;
	}	 
	
	if ($tblISInvoice_ReceiveDate <> '' &&  $tblISInvoice_ReceiveDate <> '0000-00-00') {
  $tblISInvoice_ReceiveDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_ReceiveDate)));
  $tblISInvoice_ReceiveDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_ReceiveDate)));
  $tblISInvoice_ReceiveDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_ReceiveDate)));   
  $tblISInvoice_ReceiveDate = $tblISInvoice_ReceiveDate_month."-".$tblISInvoice_ReceiveDate_day."-"."20".$tblISInvoice_ReceiveDate_year;
	}	 
		
		//echo  $tblISInvoice_SignedCo." ".$NextPaymentSeq." ".$tblISInvoice_InvoiceDate;
	
	// search for BTN database
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $database = $DBTrow_max_id[0];
	$database = "BTN".$database;
	
	
	
	if ($database == 'BTN') {
	$vv = '1';
    return $vv; 
    exit;
	}
	
	 mssql_select_db ($database, $link);  
	
// echo $database;
  //1- step 1
  if ($NextPaymentSeq == '1') {
//Step 1 - Voucher for all chargeable items
 $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef  from tblISInvLine where InvoiceID  = '$ID' and InvAmount  <> '0' and RecordType = 'Charge'"; 
	 //echo $sql_main."<br>" ;   
   //echo $sql_main."<br>";
   $result_main = mysqli_query($insightDBLink,$sql_main);
 
    $voucher_line = 1;
	$voucher_total_amount = 0;
	
    // 5 - step 1
     for ( $t = 1; $t <=mysqli_num_rows($result_main); $t++) {
    $DBTrow_main = mysqli_fetch_row($result_main);
    $tblISInvLine_ID = $DBTrow_main[0];
	$tblISInvLine_InvAmount = $DBTrow_main[1];
	$tblISInvLine_CurrentStep = $DBTrow_main[2];
	$tblISInvLine_Description = $DBTrow_main[3];
	$tblISInvLine_VendorRef = $DBTrow_main[4];

     
	
    $sql = "select next_voucher_num from  $database.dbo.apnumber   ";
	 // echo "<br><br>".$sql." " ;   
	 
	 //$DBT1_max_id = mssql_query($sql);
    // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	// $epicor_next_voucher_no = $DBTrow_12[0];
  
       //echo "<br><br>".$sql.$epicor_next_voucher_no." " ;   
	   
	//if (strlen($epicor_next_voucher_no) == 1) { $Prev = "VO00000"; }
	//if (strlen($epicor_next_voucher_no) == 2) { $Prev = "VO0000"; }
	//if (strlen($epicor_next_voucher_no) == 3) { $Prev = "VO000"; }
	//if (strlen($epicor_next_voucher_no) == 4) { $Prev = "VO00"; }
	//if (strlen($epicor_next_voucher_no) == 5) { $Prev = "VO0"; }
	//if (strlen($epicor_next_voucher_no) == 6) { $Prev = "VO"; }
	
 // $epicor_next_voucher_no = $Prev.$epicor_next_voucher_no;
  
  
 
 
    
    if ( $t == 1) {
   //create tblISVoucher record 
   
   
   $sql_main = "select max(ID)  from tblISVoucher "; 
	// echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_max_id = $DBTrow_3[0];
		
   $tblISVoucher_max_id = $tblISVoucher_max_id + 1; 
   
   
   $invoice_create_date = date("Y-m-d H:i:s");
   
    //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
$Date_applied = $current_year."-".$current_month."-1";
 //$Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("Y-m-d");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic
   
   
   
  // $sql_insert = "INSERT INTO tblISVoucher (ID, InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
      // values ('$tblISVoucher_max_id', '$ID', '', '$PHP_AUTH_USER', '$invoice_create_date', '1', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor')";
$sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
       values ('$ID', '', '$PHP_AUTH_USER', '$invoice_create_date', '1', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor')";



  //echo "<br>".$sql_insert;
   mysqli_query($insightDBLink,$sql_insert);

   $new_insert_budgetheader_id = mysqli_insert_id($insightDBLink);

    $NextPaymentSeq = $NextPaymentSeq + 1;
    $query = "update tblISInvoice set NextPaymentSeq = '$NextPaymentSeq' where ID  = '$ID'  "; 
		 //echo "<br>".$query."<br>" ;  
		//mysqli_query($insightDBLink,$query); 
		
		}
		
		
		//IS NO
		
		//$sql_main = "select PaymentSeq, CreateDate  from tblISVoucher where ID = (select max(ID)  from tblISVoucher) "; 
		$sql_main = "select PaymentSeq, CreateDate  from tblISVoucher where ID = '$new_insert_budgetheader_id' ";
		
	 //echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $PaymentSeq = $DBTrow_3[0];
		$CreateDate = $DBTrow_3[1];
		
		  $CreateDate_day = str_replace('�', '', date(�d�,strtotime($CreateDate)));
         $CreateDate_month = str_replace('�', '', date(�m�,strtotime($CreateDate)));
		 $CreateDate_year = str_replace('�', '', date(�y�,strtotime($CreateDate)));   
		 $CreateDate_1 = "20".$CreateDate_year."-".$CreateDate_month."-".$CreateDate_day;

        //echo "<br>".$CreateDate_1."<br>";
		
		$CreateDate_1 = strtotime($CreateDate_1);
		 
		// $Voucher_createdate = ($CreateDate_1 - $start)/(24 * 60 * 60) + 711858;
		 $Voucher_createdate = $CreateDate_month."-".$CreateDate_day."-"."20".$CreateDate_year;
		 // echo "<br>".$Voucher_createdate."<br>";

    if (strlen($ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($ID) == 2) { $Prev = "IS000000"; }
	if (strlen($ID) == 3) { $Prev = "IS00000"; }
	if (strlen($ID) == 4) { $Prev = "IS0000"; }
	if (strlen($ID) == 5) { $Prev = "IS000"; }
	if (strlen($ID) == 6) { $Prev = "IS00"; }
	if (strlen($ID) == 7) { $Prev = "IS0"; }
	if (strlen($ID) == 8) { $Prev = "IS"; }

  // $Invoice_ID = $Prev.$ID."-".$PaymentSeq;
   $Invoice_ID = $Prev.$ID."-".$PaymentSeq;
   $Credit_note_Invoice_ID = $Prev.$ID."-0";
		//IS NO
		 
	$remaining_amount = $tblISInvLine_InvAmount;
	//echo "<br><br>".$remaining_amount." " ;   
	 

  // 4 - step 1
//  if ($tblISInvLine_CurrentStep == $Instatus) {
 //if ($tblISInvLine_CurrentStep != '') {
 
 //echo "Leeds United-1";
  //do {
  
  
  $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID'";
  // echo "<br><br>".$sql." " ;   
   
    $result_main_1 = mysqli_query($insightDBLink,$sql);
 
    // 3 - step 1
     for ( $x = 1; $x <=mysqli_num_rows($result_main_1); $x++) {
    $DBTrow_main_12 = mysqli_fetch_row($result_main_1);
	 
	 
	 $tblISMatchCI_ID =  $DBTrow_main_12[0];
	 $tblISMatchCI_Amount =  $DBTrow_main_12[1];
     $tblISMatchCI_GLCode =  $DBTrow_main_12[2];
	 $tblISMatchCI_VoucherLine =  $DBTrow_main_12[3];
	 $tblISMatchCI_CostItemID =  $DBTrow_main_12[4];
	 
	$SQL="select ID, ItemCode, PartNum, PONum, ReqDetailID  from tblPCCostItem where tblPCCostItem.ID = '$tblISMatchCI_CostItemID' ";
       
	    $DBT1 = mysqli_query($insightDBLink,$SQL);
        $DBTrow = mysqli_fetch_row($DBT1);
        $Cost_ID = $DBTrow[0];
        $ItemCode = $DBTrow[1];
	    $PartNum = $DBTrow[2];
		$PONum = $DBTrow[3];
		$ReqDetailID = $DBTrow[4];
		
		$PartNum = str_replace("'","", $PartNum);
      
	 $ItemCode = $ItemCode." ".$PartNum;
	// echo "<br><br>".$SQL ;  
	 
	 $SQL="select ShipToLoc from tblPCReqHeader where ID = (select ID from tblPCReqDetail where ReqID = '$ReqDetailID') ";
       
	    $DBT1 = mysqli_query($insightDBLink,$SQL);
        $DBTrow = mysqli_fetch_row($DBT1);
        $ShipToLoc = $DBTrow[0];
	 
	 
	  // echo "<br><br>".$SQL." ".$ShipToLoc ; 
	 $sql = "select max(record_id_num) + 1 from BTNCONTROL.dbo.imapdtl";
	$DBT1_max_id = mssql_query($sql);
    $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	$imapdtl_next_trx_ctrl_num = $DBTrow_12[0]; 
	
	
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_code = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_code = mysqli_fetch_row($DBT1_code);
    $company_code = $DBTrow_code[0];
	
	$company_code = convertOldSAPCode($company_code);
	
	//echo $maxid_sql." ".$company_code;
	 $source_trx_ctrl_num =  $company_code.$Invoice_ID."V";
	 $Trx_ctrl_num = $Invoice_ID."V";
	  
	 //$source_trx_ctrl_num =  $company_code.$epicor_next_voucher_no;
	//write Epicor voucher line A
	 $insert_line = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_code,
process_ctrl_num, source_trx_ctrl_num, batch_no, processed_flag
) values (' ', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
'$tblISMatchCI_Amount', '$date_entered', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
'1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
'$company_code', '1', '$source_trx_ctrl_num', '1', '0')";
       //echo "<br><br>".$insert_line." " ;  
	   
	   $step_1_voucher_line = 0;
	    if ($tblISInvLine_CurrentStep == $Instatus) {      

$returnStatus = false;              
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($insert_line, $link);
} else {
    $returnStatus = true;
}

     //if (mssql_query($insert_line, $link)) {
     if ($returnStatus) {
     $step_1_voucher_line = $step_1_voucher_line + 1;

     //$query = "update tblISMatchCI set VoucherID = ' $tblISVoucher_max_id', VoucherLine = '$voucher_line' where ID  = '$tblISMatchCI_ID'  "; 
                    $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id', VoucherLine = '$voucher_line' where ID  = '$tblISMatchCI_ID'  "; 


                     //echo "<br>".$query."<br>" ;  
                     mysqli_query($insightDBLink,$query); 
                      $voucher_line = $voucher_line + 1;
                      $voucher_total_amount = $voucher_total_amount + $tblISMatchCI_Amount;

     } else {
       $vv = '1';
        return $vv; 
        exit;
    }

	}   
	   
	   
	   
	   
	  
	   
	 $remaining_amount  = round($remaining_amount  - $tblISMatchCI_Amount, 4);
	 
	 }   // 3 - step 1
	   // 2 - step 1
	 if (round($remaining_amount, 4) <> 0.0000) {
	 
	 $tblISMatchCI_VoucherLine = $tblISMatchCI_VoucherLine + 1;
	 
	  $sql = "select  max(record_id_num) + 1 from BTNCONTROL.dbo.imapdtl";
	$DBT1_max_id = mssql_query($sql);
    $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	$imapdtl_next_trx_ctrl_num = $DBTrow_12[0]; 
	
	 $maxid_sql = "select Description from tblGenericCode where CodeType = 'SysDefault' and CodeCat = 'VOGLCode'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $Gl_exp_acct = $DBTrow_max_id[0];
	
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_code = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_code = mysqli_fetch_row($DBT1_code);
    $company_code = $DBTrow_code[0];
	
	$company_code = convertOldSAPCode($company_code);
	
	 $source_trx_ctrl_num =  $company_code.$Invoice_ID."V";
	 $Trx_ctrl_num = $Invoice_ID."V";
	 
	//$source_trx_ctrl_num =  $company_code.$epicor_next_voucher_no;
	//write Epicor voucher line B
	 $insert_line = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num, 
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_code,
process_ctrl_num, source_trx_ctrl_num,  batch_no, processed_flag) values
 (' ', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
'$remaining_amount', '$date_entered', '$Gl_exp_acct', '$tblISInvLine_Description', 
'1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', '  ', '  ', '  ', '  ', '  ', '  ', '  ', '  ', '  ', '  ', ' ', 
' ', ' ', '$company_code', '1', '$source_trx_ctrl_num', '1', '0')";

      //echo "<br><br>".$insert_line." " ;  

$returnStatus = false;         
         
    if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
        $returnStatus = mssql_query($insert_line, $link);
    } else {
        $returnStatus = true;
    }

     //if (mssql_query($insert_line, $link)) {
     if ($returnStatus) {
     
     $step_1_voucher_line = $step_1_voucher_line + 1;
      $voucher_line = $voucher_line + 1;
      $voucher_total_amount = $voucher_total_amount + $remaining_amount;

       //$query = "update tblISInvLine set InvoiceID = '$tblISVoucher_max_id', InvoiceLine = '$voucher_line' where ID  = '$tblISInvLine_ID'  "; 
                    // echo "<br>".$query."<br>" ; 
              // mysqli_query($insightDBLink,$query); 

               //$query = "update tblISMatchCI set VoucherID = '$tblISVoucher_max_id', VoucherLine = '$voucher_line' where ID  = '$tblISMatchCI_ID'  "; 
                    // echo "<br>".$query."<br>" ;   

            // mysqli_query($insightDBLink,$query); 
     } else {
       $vv = '1';
        return $vv; 
        exit;
     }	      
	
	
	//
	} // 2 - step 1
  //} // 4 - step 1


    
}   // 5 - step 1


  //$sql_main = "select max(ID)  from tblISVoucher "; 
	// echo $sql_main."<br>" ;   
   
        //$DBT1_3 = mysqli_query($insightDBLink,$sql_main);
       // $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        //$tblISVoucher_max_id = $DBTrow_3[0];


   
   $sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";
	 
	  
	     $DBT1_addr = mssql_query($sql);
         $DBTrow_addr = mssql_fetch_row($DBT1_addr);
	    // $epicor_addr1 = $DBTrow_addr[0];
        // $epicor_addr2 = $DBTrow_addr[1];
        // $epicor_addr3 = $DBTrow_addr[2];
        // $epicor_addr4 = $DBTrow_addr[3];
        // $epicor_addr5 = $DBTrow_addr[4];
        // $epicor_addr6 = $DBTrow_addr[5];
		 //$epicor_attention_name = $DBTrow_addr[6];
		
		 $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
		 $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
         $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
		 $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
		 $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
		 $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
		 $epicor_attention_name = $DBTrow_addr[6];
		 $epicor_attention_phone = $DBTrow_addr[7];
		 
		 // echo "<br>".$sql." ".$epicor_addr1; 
		 $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_home = $DBTrow_addr[0];
 
  //rate_oper
 $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_oper = $DBTrow_addr[0];

//echo "<br>".$sql." ".$epicor_rate_home."<br>";
   
   //write Epicor voucher header
   if ($step_1_voucher_line > 0) {
   
    $sql = "select  max(record_id_num) + 1 from BTNCONTROL.dbo.imaphdr   ";
	$DBT1_max_id = mssql_query($sql);
    $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	$imaphdr_next_trx_ctrl_num = $DBTrow_12[0];
	
	//$source_trx_ctrl_num =  $company_code.$epicor_next_voucher_no;
	
	$source_trx_ctrl_num =  $company_code.$Invoice_ID."V";
	 $Trx_ctrl_num = $Invoice_ID."V";
	 
	 //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
 //$Date_applied = $current_year."-".$current_month."-1";
 $Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("m-d-Y");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic
   
    $sql_insert = "insert into btncontrol.dbo.imaphdr (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
 hold_flag, add_cost_flag, approval_flag, recurring_flag,
one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag, process_ctrl_num, source_trx_ctrl_num)
values (' ', '4091', '$Invoice_ID', 'STANDARD', '$tblISInvLine_VendorRef', '$Date_applied', '$tblISInvoice_InvoiceDate',
'$tblISInvoice_DueDate', '$tblISInvoice_InvoiceDate', '$date_entered', '$date_entered', '$date_entered', '$tblISInvoice_DueDate', 'APCA01',
'$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', '$ShipToLoc', '$tblISInvoice_PaymentCode',
'$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
'$epicor_addr6', '$epicor_attention_phone', '$company_code','$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', '$epicor_rate_oper',  
'$company_code', ' ',  '', '',   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$epicor_attention_name', '0', '0', '0', '1', '$source_trx_ctrl_num')"; 

    $returnStatus = false;
//echo "<br>".$sql_insert."<br>" ;     
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($sql_insert, $link);
} else {
    $returnStatus = true;
}

        if ($returnStatus) {

                    $next_epicor_voucher_no = substr($epicor_next_voucher_no, 2);
            $next_epicor_voucher_no = $next_epicor_voucher_no + 1;
            $sql = "update $database.dbo.apnumber set next_voucher_num = '$next_epicor_voucher_no'; ";
            //mssql_query($sql, $link);
            //echo $sql." ".$next_epicor_voucher_no;

            $sql_main = "select max(ID)  from tblISVoucher "; 
            $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_max_id = $DBTrow_3[0];

            //$query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$Trx_ctrl_num' where ID  = '$tblISVoucher_max_id'  "; 
            $query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$Trx_ctrl_num' where ID  = '$new_insert_budgetheader_id'  "; 


            mysqli_query($insightDBLink,$query); 

     } else {
       $vv = '1';
        return $vv; 
        exit;
     }

	}

//Step 2 - debit memo for unpaid chargeable items
 $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef  from tblISInvLine where InvoiceID  = '$ID' and RecordType = 'Charge' "; 
	// echo $sql_main."<br>" ; 
	 
	 $step_1_voucher_line = 0;  
	
	 $sql = "select next_voucher_num from  $database.dbo.apnumber   ";
	  //echo "<br><br>".$sql." " ;   
	 
	// $DBT1_max_id = mssql_query($sql);
    // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	// $epicor_next_voucher_no = $DBTrow_12[0];
  
       //echo "<br><br>".$epicor_next_voucher_no." " ;   
	   
	//if (strlen($epicor_next_voucher_no) == 1) { $Prev = "VO00000"; }
	//if (strlen($epicor_next_voucher_no) == 2) { $Prev = "VO0000"; }
	//if (strlen($epicor_next_voucher_no) == 3) { $Prev = "VO000"; }
	//if (strlen($epicor_next_voucher_no) == 4) { $Prev = "VO00"; }
	//if (strlen($epicor_next_voucher_no) == 5) { $Prev = "VO0"; }
	//if (strlen($epicor_next_voucher_no) == 6) { $Prev = "VO"; }
	
  //$epicor_next_voucher_no = $Prev.$epicor_next_voucher_no;
   
   $result_main_step2 = mysqli_query($insightDBLink,$sql_main);
 
   $debit_meno_line = 1;
     // 6 - step 1 
	$debit_meno_total_amount = 0; 
	 
   for ( $t = 1; $t <=mysqli_num_rows($result_main_step2); $t++) {
    $DBTrow_main_step2 = mysqli_fetch_row($result_main_step2);
    $tblISInvLine_ID = $DBTrow_main_step2[0];
	$tblISInvLine_InvAmount = $DBTrow_main_step2[1];
	$tblISInvLine_CurrentStep = $DBTrow_main_step2[2];
	$tblISInvLine_Description = $DBTrow_main_step2[3];
	$tblISInvLine_VendorRef = $DBTrow_main_step2[4];
	// 7 - step 1
	if ($tblISInvLine_CurrentStep == $Instatus) {
	
	$sql_main = "select sum(amount) from tblISMatchCI where InvLineID = '$tblISInvLine_ID' "; 
	 //echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISMatchCI_amount = $DBTrow_3[0];
	    $remaining_amount = round($tblISInvLine_InvAmount - $tblISMatchCI_amount, 4);
	
	} else {
	
	 $remaining_amount = $tblISInvLine_InvAmount;
	
	} // 7 - step 1
	
	//echo "Derby county-2"." ".$remaining_amount;
	
	$debit_meno_total_amount = $debit_meno_total_amount + $remaining_amount;
	
	// 8 - step 1
	if (round($remaining_amount, 4) <> 0.0000) {
	
	$sql = "select next_dm_num from  $database.dbo.apnumber   ";
	 // echo "<br><br>".$sql." " ;   
	 
	// $DBT1_max_id = mssql_query($sql);
    // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	// $epicor_next_dm_no = $DBTrow_12[0];
	// echo "<br>".$epicor_next_dm_no;
	
	//if (strlen($epicor_next_dm_no) == 1) { $Prev = "DB00000"; }
	//if (strlen($epicor_next_dm_no) == 2) { $Prev = "DB0000"; }
	//if (strlen($epicor_next_dm_no) == 3) { $Prev = "DB000"; }
	//if (strlen($epicor_next_dm_no) == 4) { $Prev = "DB00"; }
	//if (strlen($epicor_next_dm_no) == 5) { $Prev = "DB0"; }
	//if (strlen($epicor_next_dm_no) == 6) { $Prev = "DB"; }
	//$epicor_next_dm_no = $Prev.$epicor_next_dm_no;
	 
	   // $query = "update tblISVoucher set DMNum = '$epicor_next_dm_no ' where ID  = '$tblISVoucher_max_id'  "; 
	   
	   // $sql_main = "select VoucherID from tblISMatchCI where InvLineID =  '$tblISInvLine_ID' "; 
	   // $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
       // $DBTrow_3 = mysqli_fetch_row($DBT1_3);
       // $VoucherID = $DBTrow_3[0];
		
			 
	     //$query = "update tblISVoucher set DMNum = '$epicor_next_dm_no' where ID  = '$tblISVoucher_max_id'  "; 
	   
	   
		
		 //echo "<br>".$remaining_amount." ".$query."<br>" ;   
		// mysqli_query($insightDBLink,$query); 
		    $query = "select InvoiceID, CNAmount, GLCode from tblISCN where InvoiceID  = '$ID'  "; 
		    $DBT1_3 = mysqli_query($insightDBLink,$query);
            $DBTrow_3 = mysqli_fetch_row($DBT1_3);
            $tblISCN_InvoiceLine = $DBTrow_3[0];
			$tblISCN_CNAmount = $DBTrow_3[1];
		    $tblISCN_GLCode = $DBTrow_3[2];
			// echo "<br>".$query."<br>" ;   
			 
			 $tblISCN_CNAmount = $tblISCN_CNAmount * -1;
			 
			 $sql = "select  max(record_id_num) + 1 from BTNCONTROL.dbo.imapdtl";
	$DBT1_max_id = mssql_query($sql);
    $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	$imapdtl_next_trx_ctrl_num = $DBTrow_12[0];
	
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $company_code = $DBTrow_max_id[0];
	
	$company_code = convertOldSAPCode($company_code);
	
	 $maxid_sql = "select Description from tblGenericCode where CodeType = 'SysDefault' and CodeCat = 'VOGLCode'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $Gl_exp_acct = $DBTrow_max_id[0];
	  
	  
	    $source_trx_ctrl_num =  $company_code.$Invoice_ID."D";
	    $Trx_ctrl_num = $Invoice_ID."D";
		//$source_trx_ctrl_num =  $company_code.$epicor_next_dm_no; 
		//write Epicor debit memo line
	 $insert_line1 = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, 
process_ctrl_num, batch_no, company_code, source_trx_ctrl_num, processed_flag
) values (' ', '4092', '$debit_meno_line', 'na', '$ItemCode', '0', '1', 'na', '$PONum', 'EA',
'$remaining_amount', '$date_entered', '$Gl_exp_acct',  '$tblISInvLine_Description', '0',
'$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',  '$company_code', '$source_trx_ctrl_num', '0')";
 //echo "<br>".$insert_line1."<br>" ; 

$returnStatus = false;
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($insert_line1, $link);
} else {
    $returnStatus = true;
}         
         
         
 //if (mssql_query($insert_line1, $link)) {
 if ($returnStatus) {     
 $step_1_voucher_line = $step_1_voucher_line + 1;
 $debit_meno_line = $debit_meno_line + 1;
 } else {
   $vv = '1';
    return $vv; 
    exit;
 }
 
	}// 8 - step 1 
	}// 6 - step 1
	//write Epicor debit memo header
	if ( $step_1_voucher_line > 0) {
	
	$sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";
	 
	 // echo "<br>".$sql;
	     $DBT1_addr = mssql_query($sql);
         $DBTrow_addr = mssql_fetch_row($DBT1_addr);
	     //$epicor_addr1 = $DBTrow_addr[0];
         //$epicor_addr2 = $DBTrow_addr[1];
        // $epicor_addr3 = $DBTrow_addr[2];
         //$epicor_addr4 = $DBTrow_addr[3];
         //$epicor_addr5 = $DBTrow_addr[4];
         //$epicor_addr6 = $DBTrow_addr[5];
		 //$epicor_attention_name = $DBTrow_addr[6];
		  $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
		 $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
         $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
		 $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
		 $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
		 $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
		 $epicor_attention_phone = $DBTrow_addr[7];
		 
		  // echo "<br>".$sql." ".$epicor_addr1; 
		 $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_home = $DBTrow_addr[0];
 
 //rate_oper
 $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_oper = $DBTrow_addr[0];
 

//echo "<br>".$sql." ".$epicor_rate_home."<br>";

  $sql = "select  max(record_id_num) + 1 from BTNCONTROL.dbo.imaphdr   ";
	$DBT1_max_id = mssql_query($sql);
    $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	$imaphdr_next_trx_ctrl_num = $DBTrow_12[0];
	
	
	 $source_trx_ctrl_num =  $company_code.$Invoice_ID."D";
	 $Trx_ctrl_num = $Invoice_ID."D";
	 
	 
	  //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
 //$Date_applied = $current_year."-".$current_month."-1";
 $Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("m-d-Y");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic

	//$source_trx_ctrl_num =  $company_code.$epicor_next_dm_no; 
 $sql_insert2 = "insert into btncontrol.dbo.imaphdr (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
 hold_flag, add_cost_flag, approval_flag, recurring_flag,
one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag, process_ctrl_num, source_trx_ctrl_num)
values (' ', '4092', '$Invoice_ID', 'D_MEMO', '$tblISInvLine_VendorRef', '$Date_applied', '$tblISInvoice_InvoiceDate',
'$tblISInvoice_DueDate', '$tblISInvoice_InvoiceDate', '$date_entered', '$date_entered', '$date_entered', '$tblISInvoice_DueDate', 'APCA01',
'$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
'1', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
'$epicor_addr6', '$epicor_attention_phone', '$company_code', '$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', ' $epicor_rate_oper', '$company_code', 
' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$source_trx_ctrl_num')"; 
 //echo "<br>".$sql_insert2."<br>" ; 
 
$returnStatus = false;
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($sql_insert2, $link);
} else {
    $returnStatus = true;
}         
    
       //if (mssql_query($sql_insert2, $link)) {	
       if ($returnStatus) {	
           
               
	$next_epicor_dm_no = substr($epicor_next_dm_no, 2);
	$next_epicor_dm_no =  $next_epicor_dm_no + 1;
	$sql = "update $database.dbo.apnumber set next_dm_num = '$next_epicor_dm_no'"; 
	//mssql_query($sql, $link);
	//echo "<br>".$sql."<br>" ; 
	
	$sql_main = "select max(ID)  from tblISVoucher "; 
	$DBT1_3 = mysqli_query($insightDBLink,$sql_main);
    $DBTrow_3 = mysqli_fetch_row($DBT1_3);
    $tblISVoucher_max_id = $DBTrow_3[0];
	
	$query = "update tblISVoucher set DMNum = '$Trx_ctrl_num', DMAmt = '$debit_meno_total_amount' where ID  = '$new_insert_budgetheader_id'  "; 
	//echo $query;
	mysqli_query($insightDBLink,$query); 
	 } else {
   $vv = '1';
    return $vv; 
    exit;
 }

	}
	
	
	
	//Step 3 - debit memo for credit note
 $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef, GLCode from tblISInvLine where InvoiceID  = '$ID' and RecordType = 'CN'"; 
	// echo $sql_main."<br>" ; 
	 
	 $step_1_voucher_line = 0;  
	
	   
   $result_main_step2 = mysqli_query($insightDBLink,$sql_main);
 
   //$debit_meno_line = $debit_meno_line + 1;
   
   $debit_meno_line = 1;
   
	$credit_note_total_amount = 0; 
	
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $company_code = $DBTrow_max_id[0];
	
	$company_code = convertOldSAPCode($company_code);
	 
	 // 3 - step 1
   for ( $t = 1; $t <=mysqli_num_rows($result_main_step2); $t++) {
    $DBTrow_main_step2 = mysqli_fetch_row($result_main_step2);
    $tblISInvLine_ID = $DBTrow_main_step2[0];
	$tblISInvLine_InvAmount = $DBTrow_main_step2[1];
	$tblISInvLine_CurrentStep = $DBTrow_main_step2[2];
	$tblISInvLine_Description = $DBTrow_main_step2[3];
	$tblISInvLine_VendorRef = $DBTrow_main_step2[4];
	$tblISInvLine_GLCode = $DBTrow_main_step2[5];
	
	$remaining_amount = $tblISInvLine_InvAmount;
	
	  $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID'";
  // echo "<br><br>".$sql." " ;   
   
    $result_main_1 = mysqli_query($insightDBLink,$sql);
 
    // 3 - step 2
     for ( $x = 1; $x <=mysqli_num_rows($result_main_1); $x++) {
    $DBTrow_main_12 = mysqli_fetch_row($result_main_1);
	 
	 
	 $tblISMatchCI_ID =  $DBTrow_main_12[0];
	 $tblISMatchCI_Amount =  $DBTrow_main_12[1];
     $tblISMatchCI_GLCode =  $DBTrow_main_12[2];
	 $tblISMatchCI_VoucherLine =  $DBTrow_main_12[3];
	 $tblISMatchCI_CostItemID =  $DBTrow_main_12[4];
	 
	 $SQL="select ID, ItemCode, PartNum, PONum, ReqDetailID  from tblPCCostItem where tblPCCostItem.ID = '$tblISMatchCI_CostItemID' ";
       
	    $DBT1 = mysqli_query($insightDBLink,$SQL);
        $DBTrow = mysqli_fetch_row($DBT1);
        $Cost_ID = $DBTrow[0];
        $ItemCode = $DBTrow[1];
	    $PartNum = $DBTrow[2];
		$PONum = $DBTrow[3];
		$ReqDetailID = $DBTrow[4];
		
		$PartNum = str_replace("'","", $PartNum);
      
	 $ItemCode = $ItemCode." ".$PartNum;
	 
	 
	 $remaining_amount  = round($remaining_amount  - $tblISMatchCI_Amount, 4);
	 
	 if (strlen($ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($ID) == 2) { $Prev = "IS000000"; }
	if (strlen($ID) == 3) { $Prev = "IS00000"; }
	if (strlen($ID) == 4) { $Prev = "IS0000"; }
	if (strlen($ID) == 5) { $Prev = "IS000"; }
	if (strlen($ID) == 6) { $Prev = "IS00"; }
	if (strlen($ID) == 7) { $Prev = "IS0"; }
	if (strlen($ID) == 8) { $Prev = "IS"; }


   $Credit_note_Invoice_ID = $Prev.$ID."-0";
   
     $source_trx_ctrl_num =  $company_code.$Credit_note_Invoice_ID."D";
	 $Trx_ctrl_num = $Credit_note_Invoice_ID."D";
	  
	  // 3 - step 3
	  if ( $tblISMatchCI_CostItemID > 0) {
	  
	 // $source_trx_ctrl_num =  $company_code.$Credit_note_Invoice_ID."D";
	 //$Trx_ctrl_num = $Credit_note_Invoice_ID."D";
	 
	 $credit_note_total_amount = $credit_note_total_amount + $tblISMatchCI_Amount;
	 
	 $line_amount = $tblISMatchCI_Amount * -1;
	 
	 

		//write Epicor debit memo line
	 $insert_line3 = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, 
process_ctrl_num, batch_no, company_code, source_trx_ctrl_num, processed_flag
) values (' ', '4092', '$debit_meno_line', 'na', '$ItemCode', '0', '1', 'na', '$PONum', 'EA',
'$line_amount', '$date_entered', '$tblISMatchCI_GLCode',  '$tblISInvLine_Description', '0',
'$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',  '$company_code', '$source_trx_ctrl_num', '0')";
 
$returnStatus = false;
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($insert_line3, $link);
} else {
    $returnStatus = true;
}         
     
         
// echo "<br>".$insert_line3."<br>" ; 
 
    //if (mssql_query($insert_line3, $link)) {
    if ($returnStatus) {
        
             
     $step_1_voucher_line = $step_1_voucher_line + 1;
     $debit_meno_line = $debit_meno_line + 1;

       //update tblISMatchCI.VoucherID
        $sql_main = "select max(ID)  from tblISVoucher "; 
            $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_max_id = $DBTrow_3[0];
            $tblISVoucher_max_id = $tblISVoucher_max_id + 1; 

            //$query = "update tblISMatchCI set VoucherID = ' $tblISVoucher_max_id' where ID  = '$tblISMatchCI_ID'  ";
            $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id' where ID  = '$tblISMatchCI_ID'  ";

            //mysqli_query($insightDBLink,$query); 


     } else {
       $vv = '1';
        return $vv; 
        exit;
     }
 	   
	  }   // 3 - step 3
	 
	
	 
	 
	
	 
	 
	 }  // 3 - step 2
	 
	 
	  $maxid_sql = "select Description from tblGenericCode where CodeType = 'SysDefault' and CodeCat = 'VOGLCode'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $Gl_exp_acct = $DBTrow_max_id[0];
	    // 3 - step 4
	  if (round($remaining_amount, 4) <> 0.0000) {
	  
	  
	      if (strlen($ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($ID) == 2) { $Prev = "IS000000"; }
	if (strlen($ID) == 3) { $Prev = "IS00000"; }
	if (strlen($ID) == 4) { $Prev = "IS0000"; }
	if (strlen($ID) == 5) { $Prev = "IS000"; }
	if (strlen($ID) == 6) { $Prev = "IS00"; }
	if (strlen($ID) == 7) { $Prev = "IS0"; }
	if (strlen($ID) == 8) { $Prev = "IS"; }
	  
	     $Credit_note_Invoice_ID = $Prev.$ID."-0";
	  
	 $source_trx_ctrl_num =  $company_code.$Credit_note_Invoice_ID."D";
	 $Trx_ctrl_num = $Credit_note_Invoice_ID."D";
	 
	
	 
	 $credit_note_total_amount = $credit_note_total_amount +  $remaining_amount;
	 
	  $remaining_amount = $remaining_amount * -1;

		//write Epicor debit memo line $Gl_exo_acct for $tblISInvLine_GLCode
	 $insert_line3 = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, 
process_ctrl_num, batch_no, company_code, source_trx_ctrl_num, processed_flag
) values (' ', '4092', '$debit_meno_line', 'na', '$ItemCode', '0', '1', 'na', '$PONum', 'EA',
'$remaining_amount', '$date_entered', '$tblISInvLine_GLCode',  '$tblISInvLine_Description', '0',
'$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',  '$company_code', '$source_trx_ctrl_num', '0')";

$returnStatus = false;         
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($insert_line3, $link);
} else {
    $returnStatus = true;
}         
              
 
 //echo "<br>".$insert_line3."<br>" ; 

     //if (mssql_query($insert_line3, $link)) {
     if ($returnStatus) {
      
     $step_1_voucher_line = $step_1_voucher_line + 1;
     $debit_meno_line = $debit_meno_line + 1;
     } else {
       $vv = '1';
        return $vv; 
        exit;
     }
	    
	  }  // 3 - step 4
	 
	 
	 }  // 3 - step 1
	 
	 
	
	
	  // 3 - step 5
	if ( $step_1_voucher_line > 0) {
	
	 $source_trx_ctrl_num =  $company_code.$Credit_note_Invoice_ID."D";
	 $Trx_ctrl_num = $Credit_note_Invoice_ID."D";
	 
	  //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
 //$Date_applied = $current_year."-".$current_month."-1";
 $Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("m-d-Y");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic

	//$source_trx_ctrl_num =  $company_code.$epicor_next_dm_no; 
 $sql_insert2 = "insert into btncontrol.dbo.imaphdr (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
 hold_flag, add_cost_flag, approval_flag, recurring_flag,
one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag, process_ctrl_num, source_trx_ctrl_num)
values (' ', '4092', '$Credit_note_Invoice_ID', 'D_MEMO', '$tblISInvLine_VendorRef', '$Date_applied', '$tblISInvoice_InvoiceDate',
'$tblISInvoice_DueDate', '$tblISInvoice_InvoiceDate', '$date_entered', '$date_entered', '$date_entered', '$tblISInvoice_DueDate', 'APCA01',
'$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
'1', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
'$epicor_addr6', '$epicor_attention_phone', '$company_code', '$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', ' $epicor_rate_oper', '$company_code', 
' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$source_trx_ctrl_num')"; 
// echo "<br>".$sql_insert2."<br>" ; 
 
$returnStatus = false;         
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($sql_insert2, $link);
} else {
    $returnStatus = true;
}         
 
 
       //if (mssql_query($sql_insert2, $link)) {	
       if ($returnStatus) {		
	
	$sql_main = "select max(ID)  from tblISVoucher "; 
	$DBT1_3 = mysqli_query($insightDBLink,$sql_main);
    $DBTrow_3 = mysqli_fetch_row($DBT1_3);
    $tblISVoucher_max_id = $DBTrow_3[0];
	
	 $tblISVoucher_max_id = $tblISVoucher_max_id + 1; 
   
   $VoucherNum = $Invoice_ID."V";
   $invoice_create_date = date("Y-m-d H:i:s");
   
   $credit_note_total_amount = $credit_note_total_amount * -1;
   
     //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
$Date_applied = $current_year."-".$current_month."-1";
 //$Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("Y-m-d");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic
   
   
   
   //$sql_insert = "INSERT INTO tblISVoucher (ID, InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes, DMNum, DMAmt ) 
     //  values ('$tblISVoucher_max_id', '$ID', ' ', '$PHP_AUTH_USER', '$invoice_create_date', '0', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor', '$Trx_ctrl_num', '$credit_note_total_amount')";
$sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes, DMNum, DMAmt ) 
       values ('$ID', ' ', '$PHP_AUTH_USER', '$invoice_create_date', '0', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor', '$Trx_ctrl_num', '$credit_note_total_amount')";



  //echo "<br>".$sql_insert;
   mysqli_query($insightDBLink,$sql_insert);
	
	$new_insert_budgetheader_id_1 = mysqli_insert_id($insightDBLink);
	
	//new logic
	   $sql_new = "select ID from tblISInvLine where InvoiceID  = '$ID' and RecordType = 'CN'"; 

   $result_new = mysqli_query($insightDBLink,$sql_new);
   
  // echo "<br>".$sql_new;
 
	
   for ( $tt = 1; $tt <=mysqli_num_rows($result_new); $tt++) {
    $DBTrow_new = mysqli_fetch_row($result_new);
    $tblISInvLine_ID = $DBTrow_new[0];
	

    $sql_new_1 = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID'";
 
     // echo "<br>".$sql_new_1;
 
    $result_new_1 = mysqli_query($insightDBLink,$sql_new_1);
  

     for ( $xx = 1; $xx <=mysqli_num_rows($result_new_1); $xx++) {
    $DBTrow_new_1 = mysqli_fetch_row($result_new_1);
	 
	 
	 $tblISMatchCI_ID =  $DBTrow_new_1[0];
	 $tblISMatchCI_Amount =  $DBTrow_new_1[1];
     $tblISMatchCI_GLCode =  $DBTrow_new_1[2];
	 $tblISMatchCI_VoucherLine =  $DBTrow_new_1[3];
	 $tblISMatchCI_CostItemID =  $DBTrow_new_1[4];
	 
	 if ( $tblISMatchCI_CostItemID > 0) {
	$query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id_1' where ID  = '$tblISMatchCI_ID'  ";
	mysqli_query($insightDBLink,$query); 
	}
	 
	 
	 
	 }
	 
	 }
	
	
	//new logic
	
	
	 } else {
   $vv = '1';
    return $vv; 
    exit;
 }
	
	}    // 3 - step 5
	
	
	$vv = '0';
    return $vv; 
    exit;
	
} // 1 - step 1



//IS subsequent voucher handshake
   // 22 - IS subsequent voucher handshake
   if ($NextPaymentSeq > '1') {

 $sql_main_1 = "select SignedCo, NextPaymentSeq, InvoiceDate, DueDate, ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency  from tblISInvoice where ID  = '$ID' and NextPaymentSeq > 1"; 
	 //$sql_main = "select SignedCo, NextPaymentSeq, InvoiceDate, DueDate, ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency  from tblISInvoice where ID  = '$ID' "; 
	//echo "Liverpool";
	// echo $sql_main_1."<br>" ;   
	  //echo "West Ham United-4<br>";
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main_1);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISInvoice_SignedCo = $DBTrow_3[0];
		$tblISInvoice_NextPaymentSeq = $DBTrow_3[1];
		$tblISInvoice_InvoiceDate = $DBTrow_3[2];
		$tblISInvoice_DueDate = $DBTrow_3[3];
		$tblISInvoice_ReceiveDate = $DBTrow_3[4];
		$tblISInvoice_VendorCode = $DBTrow_3[5];
		$tblISInvoice_PaytoCode = $DBTrow_3[6];
		$tblISInvoice_PaymentTerm = $DBTrow_3[7];
		$tblISInvoice_PaymentCode = $DBTrow_3[8];
		$tblISInvoice_InvoiceNum = $DBTrow_3[9];
		$tblISInvoice_Currency = $DBTrow_3[10];
	
	
   // 23 - IS subsequent voucher handshake
  if ($tblISInvoice_SignedCo != '') {

 $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef  from tblISInvLine where InvoiceID  = '$ID' "; 
	 //echo $sql_main."<br>" ;   
   
   $result_1 = mysqli_query($insightDBLink,$sql_main);
   
      $voucher_line = 1;
 
   // 17 - IS subsequent voucher handshake
    for ( $t = 1; $t <=mysqli_num_rows($result_1); $t++) {
    $DBTrow_1 = mysqli_fetch_row($result_1);
    $tblISInvLine_ID = $DBTrow_1[0];
	$tblISInvLine_InvAmount = $DBTrow_1[1];
	$tblISInvLine_CurrentStep = $DBTrow_1[2];
	$tblISInvLine_Description = $DBTrow_1[3];
	$tblISInvLine_VendorRef = $DBTrow_1[4];

  
	
    $sql = "select next_voucher_num from  $database.dbo.apnumber   ";
	  //echo "<br><br>".$sql." " ;   
	 
	// $DBT1_max_id = mssql_query($sql);
    // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	// $epicor_next_voucher_no = $DBTrow_12[0];
  
       //echo "<br><br>".$epicor_next_voucher_no." " ;   
	   
	//if (strlen($epicor_next_voucher_no) == 1) { $Prev = "VO00000"; }
	//if (strlen($epicor_next_voucher_no) == 2) { $Prev = "VO0000"; }
	//if (strlen($epicor_next_voucher_no) == 3) { $Prev = "VO000"; }
	//if (strlen($epicor_next_voucher_no) == 4) { $Prev = "VO00"; }
	//if (strlen($epicor_next_voucher_no) == 5) { $Prev = "VO0"; }
	//if (strlen($epicor_next_voucher_no) == 6) { $Prev = "VO"; }
	
 // $epicor_next_voucher_no = $Prev.$epicor_next_voucher_no;
  
  

   
   
    if ($t == 1) {
	
	  $sql_main = "select max(ID)  from tblISVoucher "; 
	// echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_max_id = $DBTrow_3[0];
		
   $tblISVoucher_max_id = $tblISVoucher_max_id + 1;
	
	 $invoice_create_date = date("Y-m-d H:i:s");
	 
	 //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
 $Date_applied = $current_year."-".$current_month."-1";
 //$Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("Y-m-d");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic
	
     // $sql_insert = "INSERT INTO tblISVoucher (ID, InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode) 
     //  values ('$tblISVoucher_max_id', '$ID', '$epicor_next_voucher_no', '$PHP_AUTH_USER', '$invoice_create_date', '1', '$tblISInvoice_PaymentCode')";
 // $sql_insert = "INSERT INTO tblISVoucher (ID, InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
   //    values ('$tblISVoucher_max_id', '$ID', '$epicor_next_voucher_no', '$PHP_AUTH_USER', '$invoice_create_date', '$tblISInvoice_NextPaymentSeq', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor')";
$sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
       values ('$ID', '$epicor_next_voucher_no', '$PHP_AUTH_USER', '$invoice_create_date', '$tblISInvoice_NextPaymentSeq', '$tblISInvoice_PaymentCode', '$Date_applied', '$invoice_create_date', '$PHP_AUTH_USER', 'Handshake to Epicor')";



 // echo "<br>".$sql_insert;
     mysqli_query($insightDBLink,$sql_insert); 

  $new_insert_budgetheader_id_1 = mysqli_insert_id($insightDBLink);

    //$tblISInvoice_NextPaymentSeq = $tblISInvoice_NextPaymentSeq + 1;
   // $query = "update tblISInvoice set NextPaymentSeq = '$tblISInvoice_NextPaymentSeq ' where ID  = '$ID'  "; 
		//echo "<br>".$query."<br>" ;  
		   //mysqli_query($insightDBLink,$query);  
	} 
	
	//IS NO
		
		//$sql_main = "select PaymentSeq, CreateDate  from tblISVoucher where ID = (select max(ID)  from tblISVoucher) "; 
		$sql_main = "select PaymentSeq, CreateDate  from tblISVoucher where ID = '$new_insert_budgetheader_id_1' "; 
		
	 //echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $PaymentSeq = $DBTrow_3[0];
		$CreateDate = $DBTrow_3[1];
		
		  $CreateDate_day = str_replace('�', '', date(�d�,strtotime($CreateDate)));
         $CreateDate_month = str_replace('�', '', date(�m�,strtotime($CreateDate)));
		 $CreateDate_year = str_replace('�', '', date(�y�,strtotime($CreateDate)));   
		 $CreateDate_1 = "20".$CreateDate_year."-".$CreateDate_month."-".$CreateDate_day;

        //echo "<br>".$CreateDate_1."<br>";
		
		$CreateDate_1 = strtotime($CreateDate_1);
		 
		// $Voucher_createdate = ($CreateDate_1 - $start)/(24 * 60 * 60) + 711858;
		 $Voucher_createdate = $CreateDate_month."-".$CreateDate_day."-"."20".$CreateDate_year;
		 // echo "<br>".$Voucher_createdate."<br>";

    if (strlen($ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($ID) == 2) { $Prev = "IS000000"; }
	if (strlen($ID) == 3) { $Prev = "IS00000"; }
	if (strlen($ID) == 4) { $Prev = "IS0000"; }
	if (strlen($ID) == 5) { $Prev = "IS000"; }
	if (strlen($ID) == 6) { $Prev = "IS00"; }
	if (strlen($ID) == 7) { $Prev = "IS0"; }
	if (strlen($ID) == 8) { $Prev = "IS"; }

  // $Invoice_ID = $Prev.$ID."-".$PaymentSeq;
   $Invoice_ID = $Prev.$ID."-".$tblISInvoice_NextPaymentSeq;
		
		//IS NO
	 
 
  // $sql_insert = "INSERT INTO tblISVoucher (ID, InvoiceID, VoucherNum, CreateUser, CreateDate) 
     //  values ('$tblISVoucher_max_id', '$ID', '$epicor_next_voucher_no', '$PHP_AUTH_USER', '$now')";

   //echo "<br>".$sql_insert;

   //$voucher_line = 0;

    //$tblISInvoice_NextPaymentSeq = $tblISInvoice_NextPaymentSeq + 1;
   // $query = "update tblISInvoice set NextPaymentSeq = '$tblISInvoice_NextPaymentSeq ' where ID  = '$ID'  "; 
		 //echo "<br>".$query."<br>" ;  
		 
		 
	//$remaining_amount = $tblISInvLine_InvAmount;
	//echo "<br><br>".$remaining_amount." " ;   
	 

// 19 - IS subsequent voucher handshake
  if ($tblISInvLine_CurrentStep == $Instatus) {

 
  //do {

  
  $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID' and (VoucherID is null or VoucherID = '0')";
  // echo "<br><br>".$sql." " ;   
   
    $result_12 = mysqli_query($insightDBLink,$sql);
 
// 18 - IS subsequent voucher handshake
    for ( $x = 1; $x <=mysqli_num_rows($result_12); $x++) {
    $DBTrow_12 = mysqli_fetch_row($result_12);
	 
	
	 $tblISMatchCI_ID = $DBTrow_12[0];
	 $tblISMatchCI_Amount = $DBTrow_12[1];
     $tblISMatchCI_GLCode = $DBTrow_12[2];
	 $tblISMatchCI_VoucherLine = $DBTrow_12[3];
	 $tblISMatchCI_CostItemID = $DBTrow_12[4];
	 
	 
	 //update tblISmatchCI
	 
	    $sql_main = "select max(ID)  from tblISVoucher "; 
	   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_max_id = $DBTrow_3[0];
	    //$query = "update tblISMatchCI set VoucherID = '$tblISVoucher_max_id' where ID  = '$tblISMatchCI_ID'  "; 
	   $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id_1' where ID  = '$tblISMatchCI_ID'  "; 
	   
	    mysqli_query($insightDBLink,$query); 
	 
	
	$SQL="select ID, ItemCode, PartNum, PONum  from tblPCCostItem where tblPCCostItem.ID = '$tblISMatchCI_CostItemID' ";
       
	    $DBT1 = mysqli_query($insightDBLink,$SQL);
        $DBTrow = mysqli_fetch_row($DBT1);
        $Cost_ID = $DBTrow[0];
        $ItemCode = $DBTrow[1];
	    $PartNum = $DBTrow[2];
		$PONum = $DBTrow[3];
		
		$PartNum = str_replace("'","", $PartNum);
      
	 $ItemCode = $ItemCode." ".$PartNum;
	 
	  // echo "<br><br>".$SQL." " ;   
	 //write Epicor voucher line A
	 $SQL="select ShipToLoc from tblPCReqHeader where ID = (select ID from tblPCReqDetail where ReqID = '$ReqDetailID') ";
       
	    $DBT1 = mysqli_query($insightDBLink,$SQL);
        $DBTrow = mysqli_fetch_row($DBT1);
        $ShipToLoc = $DBTrow[0];
	 
	 
	  // echo "<br><br>".$SQL." ".$ShipToLoc ;   
	 
		 $sql = "select max(record_id_num) + 1 from BTNCONTROL.dbo.imapdtl";
	//$DBT1_max_id = mssql_query($sql);
   // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	//$imapdtl_next_trx_ctrl_num = $DBTrow_12[0]; 
	
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $company_code = $DBTrow_max_id[0];
	
	$company_code = convertOldSAPCode($company_code);
	  
	 $source_trx_ctrl_num =  $company_code.$Invoice_ID."V";
	 $Trx_ctrl_num = $Invoice_ID."V";
	//$source_trx_ctrl_num =  $company_code.$epicor_next_voucher_no;
	//write Epicor voucher line A
	 $insert_line = "insert into btncontrol.dbo.imapdtl (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_code,
process_ctrl_num, source_trx_ctrl_num, batch_no, processed_flag
) values ('$Trx_ctrl_num', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
'$tblISMatchCI_Amount', '$date_entered', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
'1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
'$company_code', '1', '$source_trx_ctrl_num', '1', '0')";
       //echo "<br><br>".$insert_line." " ;  

$returnStatus = false;         
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($insert_line, $link);
} else {
    $returnStatus = true;
}         
          
         
	   $step_1_voucher_line = 0;

     //if (mssql_query($insert_line, $link)) {
     if ($returnStatus) {         
     $step_1_voucher_line = $step_1_voucher_line + 1;
     $voucher_line = $voucher_line + 1;
     } else {
       $vv = '1';
        return $vv; 
        exit;
    }

  
      
	   
	  // $query = "update tblISMatchCI set VoucherID = ' $tblISVoucher_max_id', VoucherLine = '$voucher_line' where ID  = '$tblISMatchCI_ID'  "; 
		// echo "<br>".$query."<br>" ;   
		    //mysqli_query($insightDBLink,$query); 
	   
	 $total_amount_4  =  $total_amount_4  + $tblISMatchCI_Amount;
	 
	// while ($remaining_amount > 0);
	}// 18 - IS subsequent voucher handshake
  }// 19 - IS subsequent voucher handshake

$sql_main = "select PaymentSeq  from tblISVoucher where ID = '$tblISVoucher_max_id' "; 
	// echo $sql_main."<br>" ;   
   
        $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
        $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        $tblISVoucher_PaymentSeq = $DBTrow_3[0];

    if (strlen($ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($ID) == 2) { $Prev = "IS000000"; }
	if (strlen($ID) == 3) { $Prev = "IS00000"; }
	if (strlen($ID) == 4) { $Prev = "IS0000"; }
	if (strlen($ID) == 5) { $Prev = "IS000"; }
	if (strlen($ID) == 6) { $Prev = "IS00"; }
	if (strlen($ID) == 7) { $Prev = "IS0"; }
	if (strlen($ID) == 8) { $Prev = "IS"; }

   //$Invoice_ID = $Prev.$ID."-".$tblISVoucher_PaymentSeq;
   
      $query = "update tblISVoucher set VoucherAmt = '$total_amount_4' where ID  = '$new_insert_budgetheader_id_1'  "; 
		// echo "<br>".$query."<br>" ;   
		    mysqli_query($insightDBLink,$query); 
   
   
   }// 17 - IS subsequent voucher handshake
    //write Epicor voucher header // 24 - IS subsequent voucher handshake
 //write Epicor voucher header
   if ($step_1_voucher_line > 0) {
   
    $sql = "select  max(record_id_num) + 1 from BTNCONTROL.dbo.imaphdr   ";
	//$DBT1_max_id = mssql_query($sql);
   // $DBTrow_12 = mssql_fetch_row($DBT1_max_id);
	//$imaphdr_next_trx_ctrl_num = $DBTrow_12[0];
	
	
	
	
$sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";
	 
	  
	     $DBT1_addr = mssql_query($sql);
         $DBTrow_addr = mssql_fetch_row($DBT1_addr);
	   		
		 $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
		 $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
         $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
		 $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
		 $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
		 $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
		 $epicor_attention_name = $DBTrow_addr[6];
		 $epicor_attention_phone = $DBTrow_addr[7];
		 
		//  echo "<br>".$sql." ".$epicor_addr1; 
		 $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_home = $DBTrow_addr[0];
 
   //rate_oper
 $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
 $DBT1_addr = mssql_query($sql);
 $DBTrow_addr = mssql_fetch_row($DBT1_addr);
 $epicor_rate_oper = $DBTrow_addr[0];

//echo "<br>".$sql." ".$epicor_rate_home."<br>";

$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $company_code = $DBTrow_max_id[0];
	
	$company_code = convertOldSAPCode($company_code);

   $source_trx_ctrl_num =  $company_code.$Invoice_ID."V";
	 $Trx_ctrl_num = $Invoice_ID."V";
 //$source_trx_ctrl_num =  $company_code.$epicor_next_voucher_no;
 
 //new logic
	 $now=date("Y-m-d");

$current_month = str_replace('�', '', date(�m�,strtotime($now)));
$current_day = str_replace('�', '', date(�d�,strtotime($now)));
$current_year = str_replace('�', '', date(�Y�,strtotime($now)));


$SQL_co = "Select Description from tblGenericCode where CodeType = 'APCUTOFF' and CodeCat = 'Voucher' and CodeValue = '$current_month'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0];

if ($current_day >= $description) {

$current_month = $current_month + 1;
if ( $current_month == 13) {
 $current_month = 1;
 $current_year = $current_year + 1;
 }
    if (strlen($current_month) == 1) { $current_month = "0".$current_month; }
  //if (strlen($current_day) == 1) { $current_day = "0".$current_day; }
 //$Date_applied = $current_year."-".$current_month."-1";
 $Date_applied = $current_month."-01-".$current_year;
 //echo $Date_applied;

} else {

 $now=date("m-d-Y");

$Date_applied = $now;

//echo $Date_applied;
}

	 
	 //new logic
//11481
if ($tblISInvoice_InvoiceDate <> '' & $tblISInvoice_InvoiceDate <> '0000-00-00') {
  $tblISInvoice_InvoiceDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_InvoiceDate)));
  $tblISInvoice_InvoiceDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_InvoiceDate)));
  $tblISInvoice_InvoiceDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_InvoiceDate)));   
  $tblISInvoice_InvoiceDate = $tblISInvoice_InvoiceDate_month."-".$tblISInvoice_InvoiceDate_day."-"."20".$tblISInvoice_InvoiceDate_year;
	}	 
	
	if ($tblISInvoice_DueDate <> '' && $tblISInvoice_DueDate <> '0000-00-00') {
  $tblISInvoice_DueDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_DueDate)));
  $tblISInvoice_DueDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_DueDate)));
  $tblISInvoice_DueDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_DueDate)));   
  $tblISInvoice_DueDate = $tblISInvoice_DueDate_month."-".$tblISInvoice_DueDate_day."-"."20".$tblISInvoice_DueDate_year;
	}	 
	
	if ($tblISInvoice_ReceiveDate <> '' &&  $tblISInvoice_ReceiveDate <> '0000-00-00') {
  $tblISInvoice_ReceiveDate_day = str_replace('�', '', date(�d�,strtotime($tblISInvoice_ReceiveDate)));
  $tblISInvoice_ReceiveDate_month = str_replace('�', '', date(�m�,strtotime($tblISInvoice_ReceiveDate)));
  $tblISInvoice_ReceiveDate_year = str_replace('�', '', date(�y�,strtotime($tblISInvoice_ReceiveDate)));   
  $tblISInvoice_ReceiveDate = $tblISInvoice_ReceiveDate_month."-".$tblISInvoice_ReceiveDate_day."-"."20".$tblISInvoice_ReceiveDate_year;
	}	 

//11481
 
   
    $sql_insert = "insert into btncontrol.dbo.imaphdr (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
 hold_flag, add_cost_flag, approval_flag, recurring_flag,
one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag, process_ctrl_num, source_trx_ctrl_num)
values (' ', '4091', '$Invoice_ID', 'STANDARD', '$tblISInvLine_VendorRef', '$Date_applied', '$tblISInvoice_InvoiceDate',
'$tblISInvoice_DueDate', '$tblISInvoice_InvoiceDate', '$date_entered', '$date_entered', '$date_entered', '$tblISInvoice_DueDate', 'APCA01',
'$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', '$ShipToLoc', '$tblISInvoice_PaymentCode',
'$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
'$epicor_addr6', '$epicor_attention_phone', '$company_code','$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', '$epicor_rate_oper',  
'$company_code', ' ',  '', '',   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$epicor_attention_name', '0', '0', '0', '1', '$source_trx_ctrl_num')"; 

//echo "<br>".$sql_insert."<br>" ;     
$returnStatus = false;         
         
if (!chkSAP($tblISInvoice_SignedCo)) { // if it is SAP Entities, skip handshake
    $returnStatus = mssql_query($sql_insert, $link);
} else {
    $returnStatus = true;
}     

        //if (mssql_query($sql_insert, $link)) {
        if ($returnStatus) {            

                    $next_epicor_voucher_no = substr($epicor_next_voucher_no, 2);
            $next_epicor_voucher_no = $next_epicor_voucher_no + 1;
            $sql = "update $database.dbo.apnumber set next_voucher_num = '$next_epicor_voucher_no'; ";
            //mssql_query($sql, $link);
            //echo $sql." ".$next_epicor_voucher_no;

     } else {
       $vv = '1';
        return $vv; 
        exit;
     }
 
   
}


}  // 23 - IS subsequent voucher handshake

    $vv = '0';
    return $vv; 
    exit;

}  // 22 - IS subsequent voucher handshake

}//

function convertOldSAPCode($companyCode)  {
    
    
    if ($companyCode == '901') {
        return '051';
    } else if ($companyCode == '902') {
        return '052';
    } else if ($companyCode == '903') {
        return '053';        
    } else if ($companyCode == '904') {
        return '054';        
    } else if ($companyCode == '905') {
        return '056';
    } else if ($companyCode == '906') {
        return '055';        
    }    
    
    return $companyCode;
}


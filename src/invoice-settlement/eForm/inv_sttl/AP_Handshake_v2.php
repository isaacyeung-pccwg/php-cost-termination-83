<?php 

//2015.05.26 - Ken: New Handshake approach - direct insert into Epicor unpost table

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
//include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
//global $logger;
include_once("IsHandshakeHandler.php");
use IsHandshakeHandler as isHandshakeHandler;

function AP_Handshake($ID, $Instatus, $type=null){
global $insightDBLink;

    include_once(getenv("INSIGHT_CONFIG"));
    include_once 'functions.php';

    global $EPI_HOSTNAME;
    global $EPI_USERNAME;
    global $EPI_PASSWORD;

    $new_insert_budgetheader_id = '';
    $new_insert_budgetheader_id_0 = '';
    $new_insert_budgetheader_id_next = '';
    $Invoice_ID = '';
    $Invoice_ID_Debit_Memo = '';
    $isno = '';
    $company_code = '';
    $database = '';
    $date_entered_int = 0;
    $Date_applied_int = 0;
    $tblISInvoice_InvoiceDate_int = 0;
    $tblISInvoice_DueDate_int = 0;    
	$nextVocuherDebitMemoNo = 0;
    
//    $link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
    
    // Format IS No.    
    if (strlen($ID) == 1) { $Prev = "IS0000000"; }
    if (strlen($ID) == 2) { $Prev = "IS000000"; }
    if (strlen($ID) == 3) { $Prev = "IS00000"; }
    if (strlen($ID) == 4) { $Prev = "IS0000"; }
    if (strlen($ID) == 5) { $Prev = "IS000"; }
    if (strlen($ID) == 6) { $Prev = "IS00"; }
    if (strlen($ID) == 7) { $Prev = "IS0"; }
    if (strlen($ID) == 8) { $Prev = "IS"; }

    $isno = $Prev.$ID;

    //Get Invoice Info 
    $sql_main = "select SignedCo, NextPaymentSeq, date_format(InvoiceDate,'%Y-%m-%d') as InvoiceDate, date_format(DueDate,'%Y-%m-%d') as DueDate, date_format(ReceiveDate,'%Y-%m-%d') as ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency, NettingFlag from tblISInvoice where ID  =  '$ID' "; 

    echo "<br><br> All Invoice: ".$sql_main."<br>" ;   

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
    $tblISInvoice_InvoiceNum = str_replace("'", "",  "$DBTrow_3[9]");
    $tblISInvoice_Currency = $DBTrow_3[10];
    $tblISInvoice_NettingFlag = $DBTrow_3[11];        

    // search for BTN database
    $maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$tblISInvoice_SignedCo'";
    $DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $company_code = $DBTrow_max_id[0];
    $database = "BTN".$company_code;
    
    if ($database == 'BTN') {
        return '1';
    }

//    mssql_select_db ($database, $link);  
        
////	$epicorDBConn = connectEpicor($tblISInvoice_SignedCo);
    
////    $now=date("m-d-Y");
	$now=date("Y-m-d");
	$identifier = $isno."-".date("YmdHis");
	if ($type)
		$identifier = $type."-".$identifier;
	else if ($tblISInvoice_NettingFlag == 'Inter-HoldCos') {
		$sql_holdco = "SELECT HoldCo FROM tblCo_Entities WHERE SignedCo = $tblISInvoice_SignedCo";
		$DBT1_holdco = mysqli_query($insightDBLink, $sql_holdco);
		$DBTrow_holdco = mysqli_fetch_row($DBT1_holdco);
		$holdco = $DBTrow_holdco[0];
		if (strlen($holdco) >= 2) {
			$pos = strpos($holdco, "co");
			if ($pos > 0)
				$identifier = substr($holdco,0,$pos)."-".$identifier;
		}
	}
    //echo $now;
    $start_date = '1950-01-01';
    $start = strtotime($start_date);  

////    $end = strtotime($now);
    $date_entered = $now;

    $invoice_create_date = date("Y-m-d H:i:s");
    $current_month = date('m');
    $current_day = date('d');
    $current_year = date('Y');
    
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

            $Date_applied = $current_year."-".$current_month."-1";
            //echo $Date_applied;

    } else {

        $now=date("Y-m-d");
        $Date_applied = $now;

        //echo $Date_applied;
    }

    
    // Format Date
    // Convert date to int
////    $sql = "select cast(cast('$date_entered' as datetime) as int) + 693596, cast(cast('$Date_applied' as datetime) as int) + 693596, cast(cast('$tblISInvoice_InvoiceDate' as datetime) as int) + 693596, cast(cast('$tblISInvoice_DueDate' as datetime) as int) + 693596";
////    echo "<br><br>".$sql."<br><br>" ;   

//    $DBT1_max_id = mssql_query($sql, $link);
////	$DBT1_max_id = sqlsrv_query($epicorDBConn, $sql);
//    $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
////	$DBTrow_1 = sqlsrv_fetch_array($DBT1_max_id);
////    $date_entered_int = $DBTrow_1[0];
    $date_entered_int = $date_entered;
////    $Date_applied_int = $DBTrow_1[1];
    $Date_applied_int = $Date_applied;
////    $tblISInvoice_InvoiceDate_int = $DBTrow_1[2];
    $tblISInvoice_InvoiceDate_int = $tblISInvoice_InvoiceDate;
////    $tblISInvoice_DueDate_int = $DBTrow_1[3];
    $tblISInvoice_DueDate_int = $tblISInvoice_DueDate;
    
    
    echo "<br><br> isno : ".$isno ."<br><br>" ;   
    echo "<br><br> date_entered_int : ".$date_entered_int ."<br><br>" ;   
    echo "<br><br> Date_applied_int : ".$Date_applied_int ."<br><br>" ;   
    echo "<br><br> tblISInvoice_InvoiceDate_int : ".$tblISInvoice_InvoiceDate_int ."<br><br>" ;   
    
    if ($NextPaymentSeq == '1') {
    
        // Add Voucher for all chargeable items
//        if(!VoucherHandshake($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
////        if(!VoucherHandshake($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
        if(!VoucherHandshake($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied, $identifier)) {
            return false;
        }
        
        // Add Debit Memo for all Cedite Note items
//        if(!DebitMemoHandshake($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
////        if(!DebitMemoHandshake($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
        if(!DebitMemoHandshake($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied, $identifier)) {
            return false;
        }
    
    
    } else if ($NextPaymentSeq > '1') { // IS subsequent voucher handshake
       
//        if(!VoucherHandshakeNext($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
////        if(!VoucherHandshakeNext($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied)) {
        if(!VoucherHandshakeNext($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied, $identifier)) {
            return false;
        }
       
       
    }

try {
	$hdshk_mode_sql = "select Description from tblGenericCode where CodeType = 'SysDefault' and CodeCat = 'HDSHK_MODE'";
	$hdshk_mode_result = mysqli_query($insightDBLink, $hdshk_mode_sql);
	$hdshk_mode_row = mysqli_fetch_row($hdshk_mode_result);
	$hdshk_mode = $hdshk_mode_row[0];
	if ($hdshk_mode == 'INSTANT') {
		//$logger->debug("create pub/sub message");
		$epicorCloudIsHandshakeHandler = new isHandshakeHandler($ID);
		$epicorCloudIsHandshakeHandler->run();
		//$logger->debug("create pub/sub message ended");
	}
}
catch (Exception $e) {
	$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
	VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Exception in handshaking to Epicor. [".$e->getMessage()."]')";
	mysqli_query($insightDBLink,$sql);
	return false;
}

    return true;
        
}        


//function VoucherHandshake($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied) {
////function VoucherHandshake($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied) {
function VoucherHandshake($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency,$tblISInvoice_SignedCo, $Date_applied, $identifier) {
global $insightDBLink;
global $PHP_AUTH_USER;
global $nextVocuherDebitMemoNo;
    
    global $new_insert_budgetheader_id;
    
    $voucher_line = 0;
    $voucher_line_2 = 0;
    $dm_line = 0;
    $voucher_total_amount = 0;
    $dm_total_amount = 0;
    
    $totalISInvLine = 0;
    $MatchedCINo = 0;
    $epicor_next_voucher_no = 0;
    $epicor_next_dm_no = 0;
    //$max_v_seq_id_tax = 0;
    //$max_dm_seq_id_tax = 0;
    //$totalReverseTaxAmount = 0;
    
/*    
    echo "<br><br> isno : ".$isno ."<br><br>" ;   
    echo "<br><br> company_code : ".$company_code ."<br><br>" ;   
    echo "<br><br> date_entered_int : ".$date_entered_int ."<br><br>" ;   
    echo "<br><br> Date_applied_int : ".$Date_applied_int ."<br><br>" ;   
    echo "<br><br> tblISInvoice_InvoiceDate_int : ".$tblISInvoice_InvoiceDate_int ."<br><br>" ;   
    echo "<br><br> epicor_next_voucher_no : ".$epicor_next_voucher_no ."<br><br>" ;   
    echo "<br><br> new_insert_budgetheader_id : ".$new_insert_budgetheader_id ."<br><br>" ;   
  
 */
    
    // Get all Invoice items
//    $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef, TaxFlag, TaxCode, DisputeAmount, GLCode from tblISInvLine where InvoiceID  = '$ID' and InvAmount  <> '0' and RecordType = 'Charge'"; 
//    $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef, TaxFlag, TaxCode, DisputeAmount, GLCode from tblISInvLine where InvoiceID  = '$ID' and RecordType = 'Charge'"; 
    $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef, TaxFlag, TaxCode, DisputeAmount, GLCode from tblISInvLine where InvoiceID  = '$ID' and (InvAmount  <> '0' OR NettingFlag = 'Inter-HoldCos') and RecordType = 'Charge'"; 
 
    $result_main = mysqli_query($insightDBLink,$sql_main);
    
    echo "<br><br> sql_main : ".$sql_main." " ;   
    
    $totalISInvLine = mysqli_num_rows($result_main);
    
    echo "<br><br> totalISInvLine : ".$totalISInvLine." " ;   
    
    $Invoice_ID = $isno.'-1';
    $Invoice_ID_Debit_Memo = $isno.'-0';
    
    //$Invoice_ID_Tax = $isno.'-1T';
    //$Invoice_ID_Debit_Memo_Tax = $isno.'-0T';

    $Trx_ctrl_num = $Invoice_ID."V";            
    
    if ($totalISInvLine > 0) {
        
        // Get next Voucher and Debit Memo number
//        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link, $Invoice_ID, $Invoice_ID_Debit_Memo);
////        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $epicorDBConn, $Invoice_ID, $Invoice_ID_Debit_Memo);
			$epicorNextNo = getNextVocuherDebitMemoNo($nextVocuherDebitMemoNo);
        
////        if (count($epicorNextNo) == 0 || $epicorNextNo == null) {
////            return false;
////        }
        
        $epicor_next_voucher_no = $epicorNextNo[0];
        $epicor_next_dm_no = $epicorNextNo[1];
        

        addVoucherRecord($ID);        
        
//        updateAPNumber($ID, $database, $link, $epicor_next_voucher_no, $epicor_next_dm_no);
////        updateAPNumber($ID, $database, $epicorDBConn, $epicor_next_voucher_no, $epicor_next_dm_no);
			$nextVocuherDebitMemoNo = $nextVocuherDebitMemoNo + 1;
        
        
////        $sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone, terms_code from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";


//        $DBT1_addr = mssql_query($sql,$link);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);

////        $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
////        $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
////        $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
////        $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
////        $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
////        $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
////        $epicor_attention_name = str_replace("'", "",  "$DBTrow_addr[6]");
////        $epicor_attention_phone = str_replace("'", "",  "$DBTrow_addr[7]");
        
////        $tblISInvoice_PaymentTerm = ($tblISInvoice_PaymentTerm != ''?$tblISInvoice_PaymentTerm:$DBTrow_addr[8]);
        
        // *** get max date is wrong, should be use the current mounth rate 
        // echo "<br>".$sql." ".$epicor_addr1; 
////        $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_home = $DBTrow_addr[0];

        //rate_oper
////        $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_oper = $DBTrow_addr[0];            
        
    }
   
    // Loop all line items
    for ($t=1; $t<=$totalISInvLine; $t++) {

        $DBTrow_main = mysqli_fetch_row($result_main);
        $tblISInvLine_ID = $DBTrow_main[0];
        $tblISInvLine_InvAmount = $DBTrow_main[1];
        $tblISInvLine_CurrentStep = $DBTrow_main[2];
        $tblISInvLine_Description = str_replace("'",'',$DBTrow_main[3]);
        $tblISInvLine_VendorRef = str_replace("'",'',$DBTrow_main[4]);
        $tblISInvLine_TaxFlag = $DBTrow_main[5];
        $tblISInvLine_TaxCode = $DBTrow_main[6];
        $tblISInvLine_DisputeAmount = $DBTrow_main[7];
        $tblISInvLine_GLCode = $DBTrow_main[8];

        // Get default GL Code
//        if ($tblISInvLine_GLCode=='') {
            $tblISInvLine_GLCode = getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
//        }
        
        $remaining_amount = 0;
        
        //Calculate Tax amount

        $invLineTaxCode = 'na';
        $invLineTaxEnglishName = '';
        $invLineTaxRate = '';
        $invLineTaxAccount = '';
        $invLineReverseTaxAccount = '';
        $invLineTaxReverse = '';
        $invLineAliasTaxCode = '';
        $invLineTaxAmt = 0;
        $invLineNonDeductRate = '';
        $invLineNonDeductAccount = '';
        $invLineTaxNonDeduct = '';

        if ($tblISInvLine_TaxCode != '') {

            $sql = "select TaxCode, EnglishName, Rate, TaxAccount, ReverseTaxAccount, AliasTaxCode, NonDeductRate, NonDeductAccount from tblRefVATCode where Category in ('AP','ALL') and TaxCode='" . $tblISInvLine_TaxCode . "' and SignedCo='".$tblISInvoice_SignedCo."' ";

            $invLineTaxInfo = getOneRow($sql);

            $invLineTaxCode = $invLineTaxInfo['TaxCode'];
            $invLineTaxEnglishName = $invLineTaxInfo['EnglishName'];
            $invLineTaxRate = $invLineTaxInfo['Rate'];
            $invLineTaxAccount = $invLineTaxInfo['TaxAccount'];
            $invLineReverseTaxAccount = $invLineTaxInfo['ReverseTaxAccount'];
            $invLineTaxReverse = ($invLineReverseTaxAccount!=''?'Y':'N');
            $invLineAliasTaxCode = $invLineTaxInfo['AliasTaxCode'];
            $invLineNonDeductRate = $invLineTaxInfo['NonDeductRate'];
            $invLineNonDeductAccount = $invLineTaxInfo['NonDeductAccount'];
            $invLineTaxNonDeduct = ($invLineNonDeductAccount!=''?'Y':'N');
            
            //echo "invLineTaxReverse : " . $invLineTaxReverse . "<br><br>\n\n";
            $invLineTaxAmt = ($invLineTaxRate/100) * $tblISInvLine_InvAmount;

        }        

        // Find matched Cost Item
//        $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID' and Amount <> 0";
//        $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID'";
        $sql = "select M.ID, Amount, M.GLCode, VoucherLine, CostItemID  from tblISMatchCI M, tblISInvLine IL, tblISInvoice I where M.InvLineID = IL.ID AND IL.InvoiceID = I.ID AND invLineID = '$tblISInvLine_ID' AND (Amount <> 0 OR (I.NettingFlag = 'Inter-HoldCos' AND IL.NettingFlag = 'Inter-HoldCos'))";

        echo "<br><br> ISInvLineID : ".$sql." " ;   

        $result_main_1 = mysqli_query($insightDBLink,$sql);
        $MatchedCINo = mysqli_num_rows($result_main_1);

        // Loop all matched records
        for ( $x = 1; $x <=$MatchedCINo; $x++) {
        
            $tblISMatchCI_ID = '';
            $tblISMatchCI_Amount = '';
            $tblISMatchCI_GLCode = '';
            $tblISMatchCI_VoucherLine = '';
            $tblISMatchCI_CostItemID = ''; 
            $tCode = '';
            $tGLCode = '';
            
            
            $DBTrow_main_12 = mysqli_fetch_row($result_main_1);
            $tblISMatchCI_ID =  $DBTrow_main_12[0];
            $tblISMatchCI_Amount =  $DBTrow_main_12[1];
//            $tblISMatchCI_GLCode =  $DBTrow_main_12[2];
            $tblISMatchCI_VoucherLine =  $DBTrow_main_12[3];
            $tblISMatchCI_CostItemID =  $DBTrow_main_12[4];

            $LineComment = "LineID:$tblISInvLine_ID, CIID:".($tblISMatchCI_CostItemID == 0 ? "" : $tblISMatchCI_CostItemID);

            $ShipToLoc = '';
            $ItemCode = '';    
            $PONum = '';
            $ItemInfoData = [];
            $epicorNextNo = [];
            
            
            $ItemInfoData = getItemInfo($tblISMatchCI_CostItemID, $tblISInvoice_SignedCo);
            
            $ItemCode = $ItemInfoData[0];

            $ShipToLoc = getShipToLoc($ItemInfoData[1]);
            
            $PONum = $ItemInfoData[2];

            $WONum = $ItemInfoData[3];

			if ($tblISMatchCI_CostItemID == 0)
				$tblISMatchCI_GLCode =  getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
			else
				$tblISMatchCI_GLCode =  $ItemInfoData[4];

            $voucher_line++;
            
            
            // Create voucher item into Epicor in full amount
            
            
            $sql = "select sum(amount) as totalAmt from tblISMatchCI where InvLineID = '$tblISInvLine_ID' "; 
            
            echo "<br><br> Total MatchCI Amount : ".$sql." " ;   

            $Result = getOneRow($sql);
            $totalMatchedCIAmt = $Result['totalAmt'];
                
            $remaining_amount = round($tblISInvLine_InvAmount - $totalMatchedCIAmt,2);
            
            
            //$remaining_amount = round($tblISInvLine_InvAmount - $tblISMatchCI_Amount,4);
            
            echo "<br><br> tblISInvLine_InvAmount : ". $tblISInvLine_InvAmount. "<br><br>";
            echo "<br><br> totalMatchedCIAmt : ". $totalMatchedCIAmt. "<br><br>";
            echo "<br><br> remaining_amount : ". $remaining_amount. "<br><br>";
            
            $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id', VoucherLine = '$voucher_line' where ID  = '$tblISMatchCI_ID'  "; 
            mysqli_query($insightDBLink,$query); 

            echo "<br> query : ".$query."<br>" ;  
            

			$useAliasTaxCode = false;
            if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode !='') {
                $tCode = $invLineAliasTaxCode;                    
				$useAliasTaxCode = true;
                $tGLCode = $invLineTaxAccount;
//            } else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '' && $tblISMatchCI_CostItemID == '') {                
			} else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '') {
                $tCode = 'na';                    
                $tGLCode = $tblISInvLine_GLCode;
            } else {
                $tCode = $invLineTaxCode;       
                $tGLCode = $tblISMatchCI_GLCode;
            }            


            if ($remaining_amount == 0.0000) { // Fully matched item
/*
                if ($tblISInvLine_TaxFlag == 1 ) {

                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
                    ) values ('$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '$PONum', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ')";
                    
                } else {

                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
                    ) values ('$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineTaxCode', '$PONum', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ')";
                
                }
*/
                // Handle Non-Deduct Tax 
				$insertFullyMatchedItem = false;
                if ($tblISInvLine_TaxFlag == 1 && $invLineTaxNonDeduct == 'Y') {
                  if ($x==1) {
                    $insertFullyMatchedItem = true;
                    
                    $voucher_line_2 = $voucher_line + 1;
                    
                    $ISInvLineNonDeductAmount = round(($invLineNonDeductRate/100) * $tblISInvLine_InvAmount,2);
                    $afterNonDeductTaxAmount = round($tblISInvLine_InvAmount - $ISInvLineNonDeductAmount,2);
                    
////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:01, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '$afterNonDeductTaxAmount', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$afterNonDeductTaxAmount','$voucher_line', ' ' 
                    UNION ALL
                    SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:02, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', 'na', '', 'EA',
                    '$ISInvLineNonDeductAmount', '$date_entered_int', '".substr($invLineNonDeductAccount,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$ISInvLineNonDeductAmount','$voucher_line_2', ' '";                  
                    
                    
                    
                    $voucher_line++;
//                    Fix duplicate tax line item issue
//                    $voucher_total_amount=$voucher_total_amount+$ISInvLineNonDeductAmount+$afterNonDeductTaxAmount;
                    
                    echo "<br><br> insert_line (non-deduct) : ".$insert_line." " ;
                    
                  }
                } else {
					$insertFullyMatchedItem = true;
                    
////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
                    ) values ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:03, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ')";
                    
                    echo "<br><br> insert_line : ".$insert_line." " ;  

                }
                
                
                
                if ($tblISInvLine_CurrentStep == $Instatus) {
                  if ($insertFullyMatchedItem) {
                    
//                    if (mssql_query($insert_line, $link)) {
////                    if (sqlsrv_query($epicorDBConn, $insert_line)) {
                    if (mysqli_query($insightDBLink, $insert_line)) {
                        
                        
                        if ($invLineTaxReverse == 'Y') {
                            
                            $negInvLineTaxAmt = 0 - $invLineTaxAmt;
                            
                            $voucher_line++;
                            $voucher_line_2 = $voucher_line + 1;
                            
////                            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                            $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '', 'Debug:04, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                            '$invLineTaxAmt', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','$invLineTaxAmt','$voucher_line', ' '
                            UNION ALL
                            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '', 'Debug:05, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                            '$negInvLineTaxAmt', '$date_entered_int', '".substr($invLineReverseTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','$negInvLineTaxAmt','$voucher_line_2', ' '";                  
                            
//                            if(!mssql_query($insert_line, $link)) {
////                            if(!sqlsrv_query($epicorDBConn, $insert_line)) {
                            if(!mysqli_query($insightDBLink, $insert_line)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Reverse Tax Amount in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }
                            
                            $voucher_line++;
                            
                            
                            /*---------------------------------------------------------------------------------------*/
/*
                            
                            // Check any existing Tax Voucher / Debit Memo
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_voucher_no_tax = $DBTrow_1[0];

                            
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Debit_Memo_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_dm_no_tax = $DBTrow_1[0];                            
                            
                            echo "<br><br> epicor_next_voucher_no_tax : ". $epicor_next_voucher_no_tax;
                            echo "<br><br> epicor_next_dm_no_tax : ". $epicor_next_dm_no_tax;
                            
                            if($epicor_next_voucher_no_tax == '' && $epicor_next_dm_no_tax == '') {

                                
                               // Get next Voucher and Debit Memo number
                                $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link);

                                if (count($epicorNextNo) == 0) {
                                    
                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't get Voucher and Debit Memo Number (Reverse Tax) in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);                                    
                                    
                                    return '1';
                                }

                                $epicor_next_voucher_no_tax = $epicorNextNo[0];
                                $epicor_next_dm_no_tax = $epicorNextNo[1];
                                
                                
                                
                                // Add Voucher and Debit Memo Header
                                $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
                                Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
                                Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
                                Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
                                nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
                                comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
                                hold_flag, add_cost_flag, approval_flag, recurring_flag,
                                one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
                                frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
                                batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
                                SELECT '$epicor_next_voucher_no_tax', '4091', '$Invoice_ID_Tax', 'STANDARD', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code','$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', '$epicor_rate_oper',  
                                '$company_code', ' ',  '', '',   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', '', '0', '0',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'
                                UNION ALL    
                                SELECT '$epicor_next_dm_no_tax', '4092', '$Invoice_ID_Debit_Memo_Tax', 'D_MEMO', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code', '$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', ' $epicor_rate_oper', '$company_code', 
                                ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', ' ', ' ', ' ',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'";                             
                                
                                echo "<br><br> Add Voucher and Debit Memo Header (Rev. Tax) sql_insert : ". $sql_insert;
                                
                                if(!mssql_query($sql_insert, $link)) {
                                    //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax Header in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);

                                    return false;

                                }                                
                                
                                
                                updateAPNumber($ID, $database, $link, $epicor_next_voucher_no_tax, $epicor_next_dm_no_tax);

                            } else {
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_voucher_no_tax' ";
                                
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_v_seq_id_tax = $DBTrow_1[0];
                                
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_dm_no_tax' ";
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_dm_seq_id_tax = $DBTrow_1[0];
                                
                                $sql = "select amt_net from $database.dbo.apinpchg where Doc_ctrl_num = '$Invoice_ID_Tax'";
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $totalReverseTaxAmount = $DBTrow_1[0];
                                
                                
                            }
                            
                            $max_v_seq_id_tax++;
                            $max_dm_seq_id_tax++;
                            
                            
                            // Add Voucher and Debit Memo Line
                            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                            select '$epicor_next_voucher_no_tax', '4091', '$max_v_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_v_seq_id_tax',' ' 
                            union all    
                            select '$epicor_next_dm_no_tax', '4092', '$max_dm_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineReverseTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_dm_seq_id_tax',' '";

                            echo "<br><br> Add Voucher and Debit Memo Line (Rev. Tax) insert_line : ". $insert_line;
                            
                            if(!mssql_query($insert_line, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax line in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }

                            $totalReverseTaxAmount = $totalReverseTaxAmount + $invLineTaxAmt;
                            
                            // Update Voucher and Debit Memo Header
                            $sql = "update $database.dbo.apinpchg set amt_gross=$totalReverseTaxAmount,amt_net=$totalReverseTaxAmount,amt_due=$totalReverseTaxAmount,net_original_amt=$totalReverseTaxAmount where Doc_ctrl_num in ('$Invoice_ID_Tax','$Invoice_ID_Debit_Memo_Tax') ";
                            
                            echo "<br><br> Update Voucher and Debit Memo Header (Rev. Tax) sql : ". $sql;
                            
                            if(!mssql_query($sql, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't update Reverse Tax header in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }                            
*/                            
                        }
                        
                    } else {
                        
                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert fully matched item in Epicor.')";
                        mysqli_query($insightDBLink,$sql);
                        
                        return false;
                        
                    }
                  }
                }    
                
            } else { // Not fully matched item
                
                /*
                if ($tblISInvLine_TaxFlag == 1) {
                    $tGLCode_remaining = $invLineTaxAccount;
                } else {
                    $tGLCode_remaining = $tblISInvLine_GLCode;
                }                      
                */
                if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode !='') {
                    $tGLCode_remaining = $invLineTaxAccount;
                } else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '') {                
                    $tCode = 'na';                    
                    $tGLCode_remaining = $tblISInvLine_GLCode;
                } else {
                    $tGLCode_remaining = $tblISInvLine_GLCode;
                }                       
                
                /*
                $maxid_sql = "select Description from tblGenericCode where CodeType = 'SysDefault' and CodeCat = 'VOGLCode'";
                $DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
                $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
                $Gl_exp_acct = $DBTrow_max_id[0];
                */


/*                
                if ($tblISInvLine_TaxFlag == 1 ) {
                    
                    $dm_line++;

                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    select '$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '$PONum', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ' 
                    union all    
                    select '$epicor_next_dm_no', '4092', '$dm_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
                    '".$remaining_amount."', '$date_entered_int', '$tblISInvLine_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$remaining_amount."','$dm_line',' '";
                        


                } else {                
*/                    
                if ($x==1) { // add the remaining amount and credit note once
                    
                
                    $dm_line++;
                    $voucher_line_2 = $voucher_line + 1;
/*                
                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    select '$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineTaxCode', '$PONum', 'EA',
                    '".$tblISMatchCI_Amount."', '$date_entered_int', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$tblISMatchCI_Amount."','$voucher_line',' ' 
                    union all                            
                    select '$epicor_next_voucher_no', '4091', '$voucher_line_2', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineTaxCode', '$PONum', 'EA',
                    '".$remaining_amount."', '$date_entered_int', '$tblISInvLine_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$remaining_amount."','$voucher_line_2',' ' 
                    union all    
                    select '$epicor_next_dm_no', '4092', '$dm_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
                    '".$remaining_amount."', '$date_entered_int', '$tblISInvLine_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$remaining_amount."','$dm_line',' '";
*/                    
////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:06, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '".$tblISMatchCI_Amount."', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$tblISMatchCI_Amount."','$voucher_line',' ' 
                    union all                            
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:07, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line_2', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,10)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '".$remaining_amount."', '$date_entered_int', '".substr($tGLCode_remaining,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$remaining_amount."','$voucher_line_2',' ' 
                    union all    
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:08, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_dm_no,0,16)."', '4092', '$dm_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                    '".$remaining_amount."', '$date_entered_int', '".substr($tGLCode_remaining,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$remaining_amount."','$dm_line',' '";                    
                    
                    
                    $voucher_line++;
                
                } else {
                    
                    
////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    values ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:09, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '".$tblISMatchCI_Amount."', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$tblISMatchCI_Amount."','$voucher_line',' ' )";
                    
                }
//                }
                 
                echo "<br><br> not fully matched item : ".$insert_line." " ;  
                
//                if (!mssql_query($insert_line, $link)) {
////                if (!sqlsrv_query($epicorDBConn, $insert_line)) {
                if (!mysqli_query($insightDBLink, $insert_line)) {
                    
                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert not fully matched item in Epicor.')";
                    mysqli_query($insightDBLink,$sql);
                    
                    return false;
                    
                }
                
                if ($invLineTaxReverse == 'Y') {

                    $negInvLineTaxAmt = 0 - $invLineTaxAmt;
                    
                    $voucher_line++;
                    $voucher_line_2 = $voucher_line + 1;
                    

////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                    SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '', 'Debug:10, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                    '$invLineTaxAmt', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$invLineTaxAmt','$voucher_line', ' '
                    UNION ALL
                    SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '', 'Debug:11, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                    '$negInvLineTaxAmt', '$date_entered_int', '".substr($invLineReverseTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$negInvLineTaxAmt','$voucher_line_2', ' '";                  

//                    if(!mssql_query($insert_line, $link)) {
////                    if(!sqlsrv_query($epicorDBConn, $insert_line)) {
                    if(!mysqli_query($insightDBLink, $insert_line)) {
                        //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Reverse Tax Amount in Epicor.')";
                        mysqli_query($insightDBLink,$sql);
                        
                        return false;

                    }

                    $voucher_line++;
                    
                    
                    /*---------------------------------------------------------------------------------------*/
/*
                            // Check any existing Tax Voucher / Debit Memo
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_voucher_no_tax = $DBTrow_1[0];

                            
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Debit_Memo_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_dm_no_tax = $DBTrow_1[0];                            
                            
                            echo "<br><br> epicor_next_voucher_no_tax : ". $epicor_next_voucher_no_tax;
                            echo "<br><br> epicor_next_dm_no_tax : ". $epicor_next_dm_no_tax;
                            
                            if($epicor_next_voucher_no_tax == '' && $epicor_next_dm_no_tax == '') {

                                
                               // Get next Voucher and Debit Memo number
                                $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link);

                                if (count($epicorNextNo) == 0) {
                                    
                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't get Voucher and Debit Memo Number (Reverse Tax) in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);                                    
                                    
                                    return '1';
                                }

                                $epicor_next_voucher_no_tax = $epicorNextNo[0];
                                $epicor_next_dm_no_tax = $epicorNextNo[1];
                                
                                
                                
                                // Add Voucher and Debit Memo Header
                                $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
                                Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
                                Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
                                Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
                                nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
                                comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
                                hold_flag, add_cost_flag, approval_flag, recurring_flag,
                                one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
                                frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
                                batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
                                SELECT '$epicor_next_voucher_no_tax', '4091', '$Invoice_ID_Tax', 'STANDARD', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code','$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', '$epicor_rate_oper',  
                                '$company_code', ' ',  '', '',   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', '', '0', '0',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'
                                UNION ALL    
                                SELECT '$epicor_next_dm_no_tax', '4092', '$Invoice_ID_Debit_Memo_Tax', 'D_MEMO', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code', '$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', ' $epicor_rate_oper', '$company_code', 
                                ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', ' ', ' ', ' ',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'";                             
                                
                                echo "<br><br> Add Voucher and Debit Memo Header (Rev. Tax) sql_insert : ". $sql_insert;
                                
                                if(!mssql_query($sql_insert, $link)) {
                                    //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax Header in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);

                                    return false;

                                }                                
                                
                                
                                updateAPNumber($ID, $database, $link, $epicor_next_voucher_no_tax, $epicor_next_dm_no_tax);

                            } else {
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_voucher_no_tax' ";
                                
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_v_seq_id_tax = $DBTrow_1[0];
                                
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_dm_no_tax' ";
                                
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_dm_seq_id_tax = $DBTrow_1[0];
                                
                                
                                $sql = "select amt_net from $database.dbo.apinpchg where Doc_ctrl_num = '$Invoice_ID_Tax'";
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $totalReverseTaxAmount = $DBTrow_1[0];
                                
                                
                            }
                            
                            $max_v_seq_id_tax++;
                            $max_dm_seq_id_tax++;
                            
                            
                            // Add Voucher and Debit Memo Line
                            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                            select '$epicor_next_voucher_no_tax', '4091', '$max_v_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_v_seq_id_tax',' ' 
                            union all    
                            select '$epicor_next_dm_no_tax', '4092', '$max_dm_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineReverseTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_dm_seq_id_tax',' '";

                            echo "<br><br> Add Voucher and Debit Memo Line (Rev. Tax) insert_line : ". $insert_line;
                            
                            if(!mssql_query($insert_line, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax line in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }

                            $totalReverseTaxAmount = $totalReverseTaxAmount + $invLineTaxAmt;
                            
                            // Update Voucher and Debit Memo Header
                            $sql = "update $database.dbo.apinpchg set amt_gross=$totalReverseTaxAmount,amt_net=$totalReverseTaxAmount,amt_due=$totalReverseTaxAmount,net_original_amt=$totalReverseTaxAmount where Doc_ctrl_num in ('$Invoice_ID_Tax','$Invoice_ID_Debit_Memo_Tax') ";
                            
                            echo "<br><br> Update Voucher and Debit Memo Header (Rev. Tax) sql : ". $sql;
                            
                            if(!mssql_query($sql, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't update Reverse Tax header in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }        
*/                    

                }                
                
                
                
                
                //$voucher_total_amount = $voucher_total_amount + $tblISMatchCI_Amount;
                //$dm_total_amount = $dm_total_amount + $remaining_amount;
                //$dm_line++;
                 
                
            }
            
        } // end of all matched record
        
        
        if ($tblISInvLine_DisputeAmount == 0 && $MatchedCINo==0) { // IS Item without MatchCI Record

            $LineComment = "LineID:$tblISInvLine_ID, CIID:";

            $voucher_line++;
            $dm_line++;
            
            if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode !='') {
                $tCode = $invLineAliasTaxCode;                    
                $tGLCode = $invLineTaxAccount;
            } else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '') {                
                $tCode = 'na';                    
                $tGLCode = $tblISInvLine_GLCode;
            } else {
                $tCode = $invLineTaxCode;       
                $tGLCode = $tblISInvLine_GLCode;
            }            
			
/*            
            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
            select '$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', '$invLineTaxCode', '$PONum', 'EA',
            '".$tblISInvLine_InvAmount."', '$date_entered_int', '$tblISInvLine_GLCode', '$tblISInvLine_Description', 
            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_InvAmount."','$voucher_line',' ' 
            union all    
            select '$epicor_next_dm_no', '4092', '$dm_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
            '".$tblISInvLine_InvAmount."', '$date_entered_int', '$tblISInvLine_GLCode', '$tblISInvLine_Description', 
            '1', '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_InvAmount."','$dm_line',' '";
*/            

////            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
            select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:12, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
            '".$tblISInvLine_InvAmount."', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_InvAmount."','$voucher_line',' ' 
            union all    
            select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:13, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '$dm_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
            '".$tblISInvLine_InvAmount."', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_InvAmount."','$dm_line',' '";



//            if (!mssql_query($insert_line, $link)) {
////            if (!sqlsrv_query($epicorDBConn, $insert_line)) {
            if (!mysqli_query($insightDBLink, $insert_line)) {

                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert IS Item (without MatchCI) in Epicor.')";
                mysqli_query($insightDBLink,$sql);

                return false;

            }            
            
            if ($invLineTaxReverse == 'Y') {

                $negInvLineTaxAmt = 0 - $invLineTaxAmt;

                $voucher_line++;
                $voucher_line_2 = $voucher_line + 1;


////                $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:14, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                '$invLineTaxAmt', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                '$company_code','$invLineTaxAmt','$voucher_line', ' '
                UNION ALL
                SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:15, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                '$negInvLineTaxAmt', '$date_entered_int', '".substr($invLineReverseTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                '$company_code','$negInvLineTaxAmt','$voucher_line_2', ' '";                  

//                if(!mssql_query($insert_line, $link)) {
////                if(!sqlsrv_query($epicorDBConn, $insert_line)) {
                if(!mysqli_query($insightDBLink, $insert_line)) {
                    //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Reverse Tax Amount in Epicor.')";
                    mysqli_query($insightDBLink,$sql);

                    return false;

                }

                $voucher_line++;
            }
            // [2016.03.07, Ken] IT Request: 34918, Bud fix: line item amount did not add to header in unmatched case
            $dm_total_amount = $dm_total_amount + $tblISInvLine_InvAmount;
        }
        
        if ($tblISInvLine_DisputeAmount > 0 && $MatchedCINo == 0) { // add dispute 

            $LineComment = "LineID:$tblISInvLine_ID, CIID:";

            $voucher_line++;
            $dm_line++;
            $dm_line_2 = $dm_line+1;
            $voucher_line_2 = $voucher_line+1;
            
////            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
            select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:16, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineTaxCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
            '$tblISInvLine_DisputeAmount', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_DisputeAmount."','$voucher_line',' ' 
            union all    
            select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:17, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '$dm_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
            '$tblISInvLine_DisputeAmount', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','".$tblISInvLine_DisputeAmount."','$dm_line',' '";
            
            //$dm_total_amount = $dm_total_amount + $tblISInvLine_DisputeAmount;
            
            ///////////////////////////// !!!!!!!! if dispute amount != invoice line amount !!!!!!!!!! /////////////////////////////
            
            if ($tblISInvLine_InvAmount-$tblISInvLine_DisputeAmount !=0) {
                
                $InvLineAmtAfterDispute = $tblISInvLine_InvAmount - $tblISInvLine_DisputeAmount;
                
                $insert_line .= "
                    union all
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:30, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line_2', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineTaxCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '$InvLineAmtAfterDispute', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,32)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$InvLineAmtAfterDispute."','$voucher_line_2',' ' 
                    union all
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:31, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '$dm_line_2', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                    '$InvLineAmtAfterDispute', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,32)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','".$InvLineAmtAfterDispute."','$dm_line_2',' '";
                
                    $dm_total_amount = $dm_total_amount + $InvLineAmtAfterDispute;
                
                    $voucher_line++;
                    $dm_line++;                
                    
                    
            }            
            
            //echo "insert_line : " . $insert_line . "<br><br>\n\n";
            
//            if (!mssql_query($insert_line, $link)) {
////            if (!sqlsrv_query($epicorDBConn, $insert_line)) {
            if (!mysqli_query($insightDBLink, $insert_line)) {

                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert IS Item (Dispute) in Epicor.')";
                mysqli_query($insightDBLink,$sql);

                return false;

            }                    
            
            if ($invLineTaxReverse == 'Y') {

                $negInvLineTaxAmt = 0 - $invLineTaxAmt;

                $voucher_line++;
                $voucher_line_2 = $voucher_line + 1;


////                $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:18, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                '$invLineTaxAmt', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                '$company_code','$invLineTaxAmt','$voucher_line', ' '
                UNION ALL
                SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:19, $LineComment', NULL, NULL, '".substr($epicor_next_voucher_no,0,16)."', '4091', '".$voucher_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
                '$negInvLineTaxAmt', '$date_entered_int', '".substr($invLineReverseTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
                '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                '$company_code','$negInvLineTaxAmt','$voucher_line_2', ' '";                  

//                if(!mssql_query($insert_line, $link)) {
////                if(!sqlsrv_query($epicorDBConn, $insert_line)) {
                if(!mysqli_query($insightDBLink, $insert_line)) {
                    //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Reverse Tax Amount in Epicor.')";
                    mysqli_query($insightDBLink,$sql);

                    return false;

                }

                $voucher_line++;
            }            
            
            $dm_total_amount = $dm_total_amount + $tblISInvLine_DisputeAmount;
            
            
        }
        
        echo "<br><br> tblISInvLine_InvAmount : " .$tblISInvLine_InvAmount;
        echo "<br><br> voucher_total_amount : " .$voucher_total_amount;

        $voucher_total_amount = $voucher_total_amount + $tblISInvLine_InvAmount;
        $dm_total_amount = $dm_total_amount + $remaining_amount;
        //$voucher_line++;
        //$dm_line++;            
        

    }

    // Voucher Header
    
    if ($totalISInvLine > 0) {
        
        if ($dm_total_amount > 0) {// need to place 'na' in approval_code - done
        
////            $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            $sql_insert = "insert into tblIS_apinpchg (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, VOUCHER_ID, Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
            Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
            Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
            nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
            comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
            hold_flag, add_cost_flag, approval_flag, recurring_flag,
            one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
            frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
            batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id', '".substr($epicor_next_voucher_no,0,16)."', '4091', '".substr($Invoice_ID,0,32)."', 'STANDARD', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', '".substr($ShipToLoc,0,10)."', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."','".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL,  
            '".substr($company_code,0,30)."', ' ',  '', '', NULL, 'na', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, '0', '0',
            '','0','0','0','$voucher_total_amount','0','0','$voucher_total_amount','$voucher_total_amount','0','0','','$voucher_total_amount'
            UNION ALL    
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id', '".substr($epicor_next_dm_no,0,16)."', '4092', '".substr($Invoice_ID."D",0,32)."', 'D_MEMO', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', 'na', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."', '".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL, '".substr($company_code,0,30)."', 
            '".substr($epicor_next_voucher_no,0,32)."', ' ', ' ', NULL, 'na ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, ' ', ' ',
            '','0','0','0','$dm_total_amount','0','0','$dm_total_amount','$dm_total_amount','0','0','','$dm_total_amount'"; 
        
        } else {
            
////            $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            $sql_insert = "insert into tblIS_apinpchg (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, VOUCHER_ID, Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
            Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
            Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
            nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
            comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
            hold_flag, add_cost_flag, approval_flag, recurring_flag,
            one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
            frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
            batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id', '".substr($epicor_next_voucher_no,0,16)."', '4091', '".substr($Invoice_ID,0,32)."', 'STANDARD', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', '".substr($ShipToLoc,0,10)."', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."','".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL,  
            '".substr($company_code,0,30)."', ' ',  '', '', NULL, 'na ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, '0', '0',
            '','0','0','0','$voucher_total_amount','0','0','$voucher_total_amount','$voucher_total_amount','0','0','','$voucher_total_amount'";
            
        }
        
        echo "<br><br> Voucher Header : ".$sql_insert."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
        if (!mysqli_query($insightDBLink, $sql_insert)) {
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher Header in Epicor ,')";
            mysqli_query($insightDBLink,$sql);

            return false;            
            
        }
        
        // Add in Aging table
////        $sql_insert = "insert into $database.dbo.apinpage (trx_ctrl_num,trx_type,sequence_id,date_applied,date_due,date_aging,amt_due) 
////                        values ('$epicor_next_voucher_no','4091','1','$Date_applied_int','$tblISInvoice_DueDate_int','$tblISInvoice_InvoiceDate_int','$voucher_total_amount') ";
////        
        
////        echo "<br><br> Aging table : ".$sql_insert."<br><br> " ; 
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
            
////            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Aging table in Epicor.')";
////            mysqli_query($insightDBLink,$sql);

////            return false;            
            
////        }
        
        // Add in Tax table
////        if ($dm_total_amount>0) {
////            $sql_insert = "insert into $database.dbo.apinptax (trx_ctrl_num,trx_type,sequence_id,tax_type_code,amt_taxable,amt_gross,amt_tax,amt_final_tax)
////                            select '$epicor_next_voucher_no','4091','1','na','$voucher_total_amount','$voucher_total_amount','0','0' 
////                            UNION ALL    
////                            select '$epicor_next_dm_no','4092','1','na','$dm_total_amount','$dm_total_amount','0','0' ";

////        } else {
            
////            $sql_insert = "insert into $database.dbo.apinptax (trx_ctrl_num,trx_type,sequence_id,tax_type_code,amt_taxable,amt_gross,amt_tax,amt_final_tax)
////                            values ('$epicor_next_voucher_no','4091','1','na','$voucher_total_amount','$voucher_total_amount','0','0') ";
            
////        }

////        echo "<br><br> Tax table : ".$sql_insert."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
            
////            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Tax table in Epicor.')";
////            mysqli_query($insightDBLink,$sql);

////            return false;            
            
////        }        
        
        
        // update Voucher Info in Insight
        
        if ($dm_total_amount>0) {
            //$query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$Trx_ctrl_num', DMNum = '".$Invoice_ID."D', DMAmt = '$dm_total_amount', ApplyDate=now() where ID  = '$new_insert_budgetheader_id'  "; 
            $query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$epicor_next_voucher_no', DMNum = '$epicor_next_dm_no', DMAmt = '$dm_total_amount', ApplyDate='$Date_applied' where ID  = '$new_insert_budgetheader_id'  "; 
        } else {
            //$query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$Trx_ctrl_num', ApplyDate=now() where ID  = '$new_insert_budgetheader_id'  "; 
            $query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$epicor_next_voucher_no', ApplyDate='$Date_applied' where ID  = '$new_insert_budgetheader_id'  "; 
        }
	
        if (!mysqli_query($insightDBLink,$query)) { 
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t update Voucher Header in Insight.')";
            mysqli_query($insightDBLink,$sql);

            return false;            
        }
        
    }
    
    
    return true;
    
}

//function DebitMemoHandshake($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied) {
////function DebitMemoHandshake($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied) {
function DebitMemoHandshake($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied, $identifier) {
global $insightDBLink;
global $PHP_AUTH_USER;
global $nextVocuherDebitMemoNo;
    
    global $new_insert_budgetheader_id_0;
    
    $voucher_line = 0;
    $voucher_line_2 = 0;
    $dm_line = 0;
    $dm_line_2 = 0;
    $voucher_total_amount = 0;
    $dm_total_amount = 0;
    $totalISInvLine = 0;
    $MatchedCINo = 0;
    $ShipToLoc = '';
    $ItemCode = '';    
    $epicorNextNo = [];
    $epicor_next_voucher_no = 0;
    $epicor_next_dm_no = 0;
    $setApplytoNum = '';
    $debit_meno_total_amount=0;
$PONum = '';
    //$max_v_seq_id_tax = 0;
    //$max_dm_seq_id_tax = 0;
    //$totalReverseTaxAmount = 0;

    
/*    
    echo "<br><br> isno : ".$isno ."<br><br>" ;   
    echo "<br><br> company_code : ".$company_code ."<br><br>" ;   
    echo "<br><br> date_entered_int : ".$date_entered_int ."<br><br>" ;   
    echo "<br><br> Date_applied_int : ".$Date_applied_int ."<br><br>" ;   
    echo "<br><br> tblISInvoice_InvoiceDate_int : ".$tblISInvoice_InvoiceDate_int ."<br><br>" ;   
    echo "<br><br> epicor_next_voucher_no : ".$epicor_next_voucher_no ."<br><br>" ;   
    echo "<br><br> new_insert_budgetheader_id : ".$new_insert_budgetheader_id ."<br><br>" ;   
  
 */
    
    // Get all Credit Note items
    $sql_main = "select ID, InvAmount, CurrentStep, Description, VendorRef, GLCode, TaxFlag, TaxCode  from tblISInvLine where InvoiceID  = '$ID' and RecordType = 'CN' "; 
 
    $result_main = mysqli_query($insightDBLink,$sql_main);
    
    echo "<br><br> sql_main : ".$sql_main." " ;   
    
    $totalISInvLine = mysqli_num_rows($result_main);
    
    echo "<br><br> CN totalISInvLine : ".$totalISInvLine." " ;   
    
    $Invoice_ID = $isno.'-0';
    $Invoice_ID_Debit_Memo = $isno.'-0';    
    
    $Trx_ctrl_num = $Invoice_ID."D";
    
    //$Invoice_ID_Tax = $isno.'-1T';
    //$Invoice_ID_Debit_Memo_Tax = $isno.'-0T';
    
    
    if ($totalISInvLine > 0) {
        
        // Get next Voucher and Debit Memo number
//        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link, $Invoice_ID, $Invoice_ID_Debit_Memo);
////        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $epicorDBConn, $Invoice_ID, $Invoice_ID_Debit_Memo);
			$epicorNextNo = getNextVocuherDebitMemoNo($nextVocuherDebitMemoNo);
        
////        if (count($epicorNextNo) == 0 || $epicorNextNo == null) {
////            return false;
////        }
        
        $epicor_next_voucher_no = $epicorNextNo[0];
        $epicor_next_dm_no = $epicorNextNo[1];

        addVoucherRecordCN($ID);        
        
//        updateAPNumber($ID, $database, $link, $epicor_next_voucher_no, $epicor_next_dm_no);
////        updateAPNumber($ID, $database, $epicorDBConn, $epicor_next_voucher_no, $epicor_next_dm_no);
			$nextVocuherDebitMemoNo = $nextVocuherDebitMemoNo + 1;
        
        
////        $sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone, terms_code from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";


//        $DBT1_addr = mssql_query($sql,$link);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);

////        $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
////        $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
////        $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
////        $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
////        $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
////        $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
////        $epicor_attention_name = str_replace("'", "",  "$DBTrow_addr[6]");
////        $epicor_attention_phone = str_replace("'", "",  "$DBTrow_addr[7]");
        
////        $tblISInvoice_PaymentTerm = ($tblISInvoice_PaymentTerm != ''?$tblISInvoice_PaymentTerm:$DBTrow_addr[8]);

        // echo "<br>".$sql." ".$epicor_addr1; 
////        $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_home = $DBTrow_addr[0];

        //rate_oper
////        $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_oper = $DBTrow_addr[0];            
        
    }

// Loop all line items
    for ($t=1; $t<=$totalISInvLine; $t++) {

        $DBTrow_main = mysqli_fetch_row($result_main);
        $tblISInvLine_ID = $DBTrow_main[0];
        $tblISInvLine_InvAmount = $DBTrow_main[1] * -1;
        $tblISInvLine_CurrentStep = $DBTrow_main[2];
        $tblISInvLine_Description = str_replace("'",'',$DBTrow_main[3]);
        $tblISInvLine_VendorRef = str_replace("'",'',$DBTrow_main[4]);
        $tblISInvLine_GLCode = $DBTrow_main[5];
        $tblISInvLine_TaxFlag = $DBTrow_main[6];
        $tblISInvLine_TaxCode = $DBTrow_main[7];

        $LineComment = "LineID:$tblISInvLine_ID, CIID:";

        // Get default GL Code
//        if ($tblISInvLine_GLCode=='') {
            $tblISInvLine_GLCode = getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
//        }
        
        $remaining_amount = 0;
        
        //Calculate Tax amount

        $invLineTaxCode = 'na';
        $invLineTaxEnglishName = '';
        $invLineTaxRate = '';
        $invLineTaxAccount = '';
        $invLineReverseTaxAccount = '';
        $invLineTaxReverse = '';
        $invLineAliasTaxCode = '';
        $invLineTaxAmt = 0;
        $invLineNonDeductRate = '';
        $invLineNonDeductAccount = '';
        $invLineTaxNonDeduct = '';
        $tCode = '';
        $tGLCode = '';

        if ($tblISInvLine_TaxCode != '') {
            
            $sql = "select TaxCode, EnglishName, Rate, TaxAccount, ReverseTaxAccount, AliasTaxCode, NonDeductRate, NonDeductAccount from tblRefVATCode where Category in ('AP','ALL') and TaxCode='" . $tblISInvLine_TaxCode . "' and SignedCo='".$tblISInvoice_SignedCo."' ";

            $invLineTaxInfo = getOneRow($sql);

            $invLineTaxCode = $invLineTaxInfo['TaxCode'];
            $invLineTaxEnglishName = $invLineTaxInfo['EnglishName'];
            $invLineTaxRate = $invLineTaxInfo['Rate'];
            $invLineTaxAccount = $invLineTaxInfo['TaxAccount'];
            $invLineReverseTaxAccount = $invLineTaxInfo['ReverseTaxAccount'];
            $invLineTaxReverse = ($invLineReverseTaxAccount!=''?'Y':'N');
            $invLineAliasTaxCode = $invLineTaxInfo['AliasTaxCode'];
            $invLineNonDeductRate = $invLineTaxInfo['NonDeductRate'];
            $invLineNonDeductAccount = $invLineTaxInfo['NonDeductAccount'];
            $invLineTaxNonDeduct = ($invLineNonDeductAccount!=''?'Y':'N');
            
            //echo "invLineTaxReverse : " . $invLineTaxReverse . "<br><br>\n\n";
            $invLineTaxAmt = ($invLineTaxRate/100) * $tblISInvLine_InvAmount;
            
        }        
            
        echo $sql . "<br><br>";
            
        echo "<br><br> tblISInvLine_CurrentStep : " . $tblISInvLine_CurrentStep;
        echo "<br><br> Instatus : " . $Instatus;
    
    
		$useAliasTaxCode = false;
        if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode !='') {
            $tCode = $invLineAliasTaxCode;                    
			$useAliasTaxCode = true;
            $tGLCode = $invLineTaxAccount;
        } else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '') {                
            $tCode = 'na';                    
            $tGLCode = $tblISInvLine_GLCode;
        } else {
            $tCode = $invLineTaxCode;       
            $tGLCode = $tblISInvLine_GLCode;
        }  
    
    
        if ($tblISInvLine_CurrentStep == $Instatus) {
            
            $sql_main = "select sum(amount) from tblISMatchCI where InvLineID = '$tblISInvLine_ID' "; 
            //echo $sql_main."<br>" ;   

            $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
            $DBTrow_3 = mysqli_fetch_row($DBT1_3);
            $tblISMatchCI_amount = $DBTrow_3[0] * -1;
            
            
            $remaining_amount = round($tblISInvLine_InvAmount - $tblISMatchCI_amount, 2);
          
        } else {
            
            $remaining_amount = $tblISInvLine_InvAmount;
        }
        
        echo "<br><br> Debit Memo - remaining_amount : " .$remaining_amount;
        
		
        //$dm_line++;
        
        
        $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id_0', VoucherLine = '$dm_line' where InvLineID = '$tblISInvLine_ID' "; 
        mysqli_query($insightDBLink,$query); 

        echo "<br> query : ".$query."<br>" ;  

        
/*        
        if ($tblISInvLine_TaxFlag == 1 ) {

            $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
            VALUES ('$epicor_next_dm_no', '4092', '".$dm_line."', 'na', '$ItemCode', '0', '1', '$invLineAliasTaxCode', '$PONum', 'EA',
            '$tblISInvLine_InvAmount', '$date_entered_int', '$tblISInvLine_GLCode',  '$tblISInvLine_Description', '0',
            '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISInvLine_InvAmount','".$dm_line."',' ')";

        } else {

            $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
            VALUES ('$epicor_next_dm_no', '4092', '".$dm_line."', 'na', '$ItemCode', '0', '1', '$invLineTaxCode', '$PONum', 'EA',
            '$tblISInvLine_InvAmount', '$date_entered_int', '$tblISInvLine_GLCode',  '$tblISInvLine_Description', '0',
            '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISInvLine_InvAmount','".$dm_line."',' ')";

        }
*/

                
                
        // Handle Non-Deduct Tax 
        if ($tblISInvLine_TaxFlag == 1 && $invLineTaxNonDeduct == 'Y') {
            
            $dm_line++;
            $dm_line_2 = $dm_line + 1;

            $ISInvLineNonDeductAmount = round(($invLineNonDeductRate/100) * $tblISInvLine_InvAmount,2);
            $afterNonDeductTaxAmount = round($tblISInvLine_InvAmount - $ISInvLineNonDeductAmount,2);
            
////            $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            $insert_line1 = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:20, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', 'na', '".substr($ItemCode,0,30)."', '0', '1', '".substr($invLineAliasTaxCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
            '$afterNonDeductTaxAmount', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."',  '".substr($tblISInvLine_Description,0,500)."', '0',
            '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$afterNonDeductTaxAmount','".$dm_line."',' '
            UNION ALL
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:21, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line_2."', 'na', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
            '$ISInvLineNonDeductAmount', '$date_entered_int', '".substr($invLineNonDeductAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
            '$company_code','$ISInvLineNonDeductAmount','$dm_line_2',' '";            

            echo "<br><br> insert_line1 - Credit Note item : ".$insert_line1." " ;  

//            if (!mssql_query($insert_line1, $link)) {
////            if (!sqlsrv_query($epicorDBConn, $insert_line1)) {
            if (!mysqli_query($insightDBLink, $insert_line1)) {

                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Credit Note item in Epicor.')";
                mysqli_query($insightDBLink,$sql);

                return false;

            }
            
//            Fix duplicate tax line item issue
//            $debit_meno_total_amount=$debit_meno_total_amount+$ISInvLineNonDeductAmount+$afterNonDeductTaxAmount;
            $dm_line++;
        
        } else {
/*        
            $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
            VALUES ('$epicor_next_dm_no', '4092', '".$dm_line."', 'na', '$ItemCode', '0', '1', '$tCode', '$PONum', 'EA',
            '$tblISInvLine_InvAmount', '$date_entered_int', '$tGLCode',  '$tblISInvLine_Description', '0',
            '$company_code', '$company_code', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISInvLine_InvAmount','".$dm_line."',' ')";
*/        
        }


        if ($invLineTaxReverse == 'Y') {

            $negInvLineTaxAmt = 0 - $invLineTaxAmt;

            $dm_line++;
            $dm_line_2 = $dm_line + 1;

////            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:22, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
            '$invLineTaxAmt', '$date_entered_int', '".substr($invLineTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','$invLineTaxAmt','$dm_line',' '
            UNION ALL
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:23, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line_2."', '', '".substr($ItemCode,0,30)."', '1', '1', '".substr($invLineAliasTaxCode,0,8)."', '', 'EA',
            '$negInvLineTaxAmt', '$date_entered_int', '".substr($invLineReverseTaxAccount,0,200)."', '".substr($invLineTaxEnglishName,0,500)."', 
            '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','$negInvLineTaxAmt','$dm_line_2',' '";            
            
            
            
//            if(!mssql_query($insert_line, $link)) {
////            if(!sqlsrv_query($epicorDBConn, $insert_line)) {
            if(!mysqli_query($insightDBLink, $insert_line)) {
                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Reverse Tax Amount (Crdite Note) in Epicor.')";
                mysqli_query($insightDBLink,$sql);

                return false;

            }

            $dm_line++;
            
            
          /*---------------------------------------------------------------------------------------*/
/*
                            // Check any existing Tax Voucher / Debit Memo
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_voucher_no_tax = $DBTrow_1[0];

                            
                            
                            $sql = "select Trx_ctrl_num from $database.dbo.apinpchg where Doc_ctrl_num='$Invoice_ID_Debit_Memo_Tax'";
                            
                            $DBT1_max_id = mssql_query($sql,$link);
                            $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                            $epicor_next_dm_no_tax = $DBTrow_1[0];                            
                            
                            echo "<br><br> epicor_next_voucher_no_tax : ". $epicor_next_voucher_no_tax;
                            echo "<br><br> epicor_next_dm_no_tax : ". $epicor_next_dm_no_tax;
                            
                            if($epicor_next_voucher_no_tax == '' && $epicor_next_dm_no_tax == '') {

                                
                               // Get next Voucher and Debit Memo number
                                $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link);

                                if (count($epicorNextNo) == 0) {
                                    
                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't get Voucher and Debit Memo Number (Reverse Tax) in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);                                    
                                    
                                    return '1';
                                }

                                $epicor_next_voucher_no_tax = $epicorNextNo[0];
                                $epicor_next_dm_no_tax = $epicorNextNo[1];
                                
                                
                                
                                // Add Voucher and Debit Memo Header
                                $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
                                Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
                                Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
                                Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
                                nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
                                comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
                                hold_flag, add_cost_flag, approval_flag, recurring_flag,
                                one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
                                frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
                                batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
                                SELECT '$epicor_next_voucher_no_tax', '4091', '$Invoice_ID_Tax', 'STANDARD', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code','$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', '$epicor_rate_oper',  
                                '$company_code', ' ',  '', '',   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', '', '0', '0',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'
                                UNION ALL    
                                SELECT '$epicor_next_dm_no_tax', '4092', '$Invoice_ID_Debit_Memo_Tax', 'D_MEMO', '$tblISInvLine_VendorRef', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
                                '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
                                '$tblISInvoice_VendorCode', '$tblISInvoice_PaytoCode', 'na', 'OP-OTHER', '$tblISInvoice_PaymentTerm', 'na', 'na', '$tblISInvoice_PaymentCode',
                                '$tblISInvoice_InvoiceNum', '$epicor_addr1', '$epicor_addr2', '$epicor_addr3', '$epicor_addr4', '$epicor_addr5',
                                '$epicor_addr6', '', '$company_code', '$tblISInvoice_Currency', 'BUY', 'BUY', '$epicor_rate_home', ' $epicor_rate_oper', '$company_code', 
                                ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', '$invLineTaxEnglishName', ' ', ' ', ' ',
                                '','0','0','0','$totalReverseTaxAmount','0','0','$totalReverseTaxAmount','$totalReverseTaxAmount','0','0','','$totalReverseTaxAmount'";                             
                                
                                echo "<br><br> Add Voucher and Debit Memo Header (Rev. Tax) sql_insert : ". $sql_insert;
                                
                                if(!mssql_query($sql_insert, $link)) {
                                    //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";

                                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax Header in Epicor.')";
                                    mysqli_query($insightDBLink,$sql);

                                    return false;

                                }                                
                                
                                
                                updateAPNumber($ID, $database, $link, $epicor_next_voucher_no_tax, $epicor_next_dm_no_tax);

                            } else {
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_voucher_no_tax' ";
                                
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_v_seq_id_tax = $DBTrow_1[0];
                                
                                
                                $sql = "select max(sequence_id) as max_seq_id from $database.dbo.apinpcdt where Trx_ctrl_num='$epicor_next_dm_no_tax' ";
                                
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $max_dm_seq_id_tax = $DBTrow_1[0];
                                
                                
                                $sql = "select amt_net from $database.dbo.apinpchg where Doc_ctrl_num = '$Invoice_ID_Tax'";
                                
                                $DBT1_max_id = mssql_query($sql,$link);
                                $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
                                $totalReverseTaxAmount = $DBTrow_1[0];
                                
                            }
                            
                            $max_v_seq_id_tax++;
                            $max_dm_seq_id_tax++;
                            
                            
                            // Add Voucher and Debit Memo Line
                            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                            select '$epicor_next_voucher_no_tax', '4091', '$max_v_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_v_seq_id_tax',' ' 
                            union all    
                            select '$epicor_next_dm_no_tax', '4092', '$max_dm_seq_id_tax', '', '$ItemCode', '1', '1', '$invLineAliasTaxCode', '', 'EA',
                            '".$invLineTaxAmt."', '$date_entered_int', '$invLineReverseTaxAccount', '$invLineTaxEnglishName', 
                            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                            '$company_code','".$invLineTaxAmt."','$max_dm_seq_id_tax',' '";

                            echo "<br><br> Add Voucher and Debit Memo Line (Rev. Tax) insert_line : ". $insert_line;
                            
                            if(!mssql_query($insert_line, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Reverse Tax line in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }

                            $totalReverseTaxAmount = $totalReverseTaxAmount + $invLineTaxAmt;
                            
                            // Update Voucher and Debit Memo Header
                            $sql = "update $database.dbo.apinpchg set amt_gross=$totalReverseTaxAmount,amt_net=$totalReverseTaxAmount,amt_due=$totalReverseTaxAmount,net_original_amt=$totalReverseTaxAmount where Doc_ctrl_num in ('$Invoice_ID_Tax','$Invoice_ID_Debit_Memo_Tax') ";
                            
                            echo "<br><br> Update Voucher and Debit Memo Header (Rev. Tax) sql : ". $sql;
                            
                            if(!mssql_query($sql, $link)) {
                                //echo "Error !! Can't insert Reverse Tax Amount in Epicor.";
                                
                                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't update Reverse Tax header in Epicor.')";
                                mysqli_query($insightDBLink,$sql);
                                
                                return false;
                                
                            }        
*/
        }                
        
        
        //if ($tblISInvLine_TaxFlag == 0) {
            
            
            // Get Matched Record
            //$sql = "select CostItemID, OriginalInvoiceID, OriginalInvLineID from tblISMatchCI where InvLineID='$tblISInvLine_ID'";
            $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID, OriginalInvoiceID, OriginalInvLineID from tblISMatchCI where invLineID = '$tblISInvLine_ID' ";

            
            $result_main_1 = mysqli_query($insightDBLink,$sql);
            $MatchedCINo = mysqli_num_rows($result_main_1);
            
            
            echo "<br><br> MatchedCINo : ".$MatchedCINo." " ;
            
//            if ($MatchedCINo == 0 ) {
//			if ($MatchedCINo == 0 && $tblISInvLine_TaxFlag != 1 && $invLineTaxNonDeduct != 'Y') { // 2021.05.23: If it is Non-deduct Tax line item, no need to add a line item here
			if ($MatchedCINo == 0 && $invLineTaxNonDeduct != 'Y') { // 2021.08.29: Bugfix: If it is Non-deduct Tax line item, no need to add a line item here
                
                $dm_line++;
                
////                $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                $insert_line1 = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                VALUES ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:24, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', 'na', '".substr($ItemCode,0,30)."', '0', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                '$tblISInvLine_InvAmount', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,200)."',  '".substr($tblISInvLine_Description,0,500)."', '0',
                '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISInvLine_InvAmount','".$dm_line."',' ')";

                echo "<br><br> insert_line1 - Credit Note item : ".$insert_line1." " ;  

//                if (!mssql_query($insert_line1, $link)) {
////                if (!sqlsrv_query($epicorDBConn, $insert_line1)) {
                if (!mysqli_query($insightDBLink, $insert_line1)) {

                    $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                    VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Credit Note item (without Matched record) in Epicor.')";
                    mysqli_query($insightDBLink,$sql);

                    return false;

                }
                
                $debit_meno_total_amount = $debit_meno_total_amount + $tblISInvLine_InvAmount;
                
            } else if ($MatchedCINo == 0 && $tblISInvLine_TaxFlag == 1 && $invLineTaxNonDeduct == 'Y') {
                $debit_meno_total_amount = $debit_meno_total_amount + $tblISInvLine_InvAmount;
            } else {
                
                if ($MatchedCINo > 0 && $remaining_amount != 0) {
                    
                    $dm_line++;

////                    $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line1 = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                    VALUES ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), NULL, 'Debug:25, $LineComment', NULL, NULL, '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', 'na', '".substr($ItemCode,0,30)."', '0', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '$remaining_amount', '$date_entered_int', '".substr($tblISInvLine_GLCode,0,200)."',  '".substr($tblISInvLine_Description,0,500)."', '0',
                    '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$remaining_amount','".$dm_line."',' ')";

                    echo "<br><br> insert_line1 - Credit Note item : ".$insert_line1." " ;  

//                    if (!mssql_query($insert_line1, $link)) {
////                    if (!sqlsrv_query($epicorDBConn, $insert_line1)) {
                    if (!mysqli_query($insightDBLink, $insert_line1)) {

                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Credit Note item (remaining amount) in Epicor.')";
                        mysqli_query($insightDBLink,$sql);

                        return false;

                    }

                    $debit_meno_total_amount = $debit_meno_total_amount + $remaining_amount;
                    
                }
            }
            
            // Loop all matched records
            for ( $x = 1; $x <=$MatchedCINo; $x++) {

                $tblISMatchCI_ID = '';
                $tblISMatchCI_Amount = '';
                $tblISMatchCI_GLCode = '';
                $tblISMatchCI_VoucherLine = '';
                $tblISMatchCI_CostItemID = ''; 
                $tblISMatchCI_OriginalInvoiceID = '';
                $tblISMatchCI_OriginalInvLineID = '';
                //$tCode = '';
                //$tGLCode = '';


                $DBTrow_main_12 = mysqli_fetch_row($result_main_1);
                $tblISMatchCI_ID =  $DBTrow_main_12[0];
                $tblISMatchCI_Amount =  $DBTrow_main_12[1] * -1;
//                $tblISMatchCI_GLCode =  $DBTrow_main_12[2];
                $tblISMatchCI_VoucherLine =  $DBTrow_main_12[3];
                $tblISMatchCI_CostItemID =  $DBTrow_main_12[4];
                $tblISMatchCI_OriginalInvoiceID =  $DBTrow_main_12[5];
                $tblISMatchCI_OriginalInvLineID =  $DBTrow_main_12[6];

                $LineComment = "LineID:$tblISInvLine_ID, CIID:".($tblISMatchCI_CostItemID == 0 ? "" : $tblISMatchCI_CostItemID);

                $ShipToLoc = '';
                $ItemCode = '';    
                $PONum = '';
                $ItemInfoData = [];
                $epicorNextNo = [];


                $ItemInfoData = getItemInfo($tblISMatchCI_CostItemID, $tblISInvoice_SignedCo);

                $ItemCode = $ItemInfoData[0];

                $ShipToLoc = getShipToLoc($ItemInfoData[1]);

                $PONum = $ItemInfoData[2];

				$WONum = $ItemInfoData[3];

				if ($tblISMatchCI_CostItemID == 0)
					$tblISMatchCI_GLCode =  getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
				else
					$tblISMatchCI_GLCode =  $ItemInfoData[4];

                if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode !='') {
                    $tCode = $invLineAliasTaxCode;                    
                    $tGLCode = $invLineTaxAccount;
//				} else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '' && $tblISMatchCI_CostItemID == '') {                
				} else if ($tblISInvLine_TaxFlag == 1 && $tblISInvLine_TaxCode == '') {
                    $tCode = 'na';                    
                    $tGLCode = $tblISInvLine_GLCode;
                } else {
                    $tCode = $invLineTaxCode;       
                    $tGLCode = $tblISMatchCI_GLCode;
                }                       
            
                //$invLineLineInfo = getOneRow($sql);

                //$invLineCostItemID = $invLineLineInfo['CostItemID'];
                //$invLineOriginalInvoiceID = $invLineLineInfo['OriginalInvoiceID'];
                //$invLineOriginalInvLineID = $invLineLineInfo['OriginalInvLineID'];
                
                $invLineCostItemID = $tblISMatchCI_CostItemID;
                $invLineOriginalInvoiceID = $tblISMatchCI_OriginalInvoiceID;
                $invLineOriginalInvLineID = $tblISMatchCI_OriginalInvLineID;
                

                if ($invLineCostItemID == 0 && $invLineOriginalInvoiceID != '' && $invLineOriginalInvLineID != '') { // is Offset item

// Fix duplicate tax line item issue (DM)
if ($tblISInvLine_TaxFlag == 1 && $invLineTaxNonDeduct == 'Y') {
                    $voucher_line++;

                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:32, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' '";

                    if (!mysqli_query($insightDBLink, $insert_line)) {
                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher for Credit Note item in Epicor.')";
                        mysqli_query($insightDBLink,$sql);
                        return false;
                    }
}
else {

                    $voucher_line++;
                    $dm_line++;
/*
                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
                    ) values ('$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '$tblISMatchCI_GLCode', '$tblISInvLine_Description', 
                    '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ')";
*/

                        
////                    $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code)
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:26, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tGLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                    '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
                    '$company_code','$tblISMatchCI_Amount','$voucher_line', ' '
                    union all 
                    select $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '".($useAliasTaxCode ? "" : "$WONum")."', 'Debug:27, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', 'na', '".substr($ItemCode,0,30)."', '0', '1', '".substr($tCode,0,8)."', '".substr($PONum,0,16)."', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tGLCode,0,200)."',  '".substr($tblISInvLine_Description,0,500)."', '0',
                    '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISMatchCI_Amount','".$dm_line."',' '";
                        
                    
                    echo "<br><br> Offset item - insert_line : " . $insert_line . "<br><br>";


//                    if (!mssql_query($insert_line, $link)) {
////                    if (!sqlsrv_query($epicorDBConn, $insert_line)) {
                    if (!mysqli_query($insightDBLink, $insert_line)) {

                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher for Credit Note item in Epicor.')";
                        mysqli_query($insightDBLink,$sql);

                        return false;

                    }

}

                    $voucher_total_amount = $voucher_total_amount + $tblISMatchCI_Amount;
                    $debit_meno_total_amount = $debit_meno_total_amount + $tblISMatchCI_Amount;

                } else if ($invLineCostItemID != '' && $invLineOriginalInvoiceID != '' && $invLineOriginalInvLineID == '') { // is refund item

// Fix duplicate tax line item issue (DM)
if ($tblISInvLine_TaxFlag == 1 && $invLineTaxNonDeduct == 'Y') {
}
else {

                    $dm_line++;
                    
////                    $insert_line1 = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    $insert_line1 = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                    Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                    Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                    reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code) 
                    VALUES ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:28, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_dm_no,0,16)."', '4092', '".$dm_line."', 'na', '".substr($ItemCode,0,30)."', '0', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                    '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tGLCode,0,200)."',  '".substr($tblISInvLine_Description,0,500)."', '0',
                    '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', '0', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', '$company_code','$tblISMatchCI_Amount','".$dm_line."',' ')";



                    echo "<br><br> insert_line1 - Credit Note item : ".$insert_line1." " ;  

//                    if (!mssql_query($insert_line1, $link)) {
////                    if (!sqlsrv_query($epicorDBConn, $insert_line1)) {
                    if (!mysqli_query($insightDBLink, $insert_line1)) {

                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Refund Credit Note item in Epicor.')";
                        mysqli_query($insightDBLink,$sql);

                        return false;

                    }

}

                    //$remaining_amount = $tblISInvLine_InvAmount;
                    $debit_meno_total_amount = $debit_meno_total_amount + $tblISMatchCI_Amount;

                }
           
            }
        //}
  

            
            
/*
        if ($tblISInvLine_TaxFlag == 1) {

            // Credit Note with Tax

            $voucher_line++;

            $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
            Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
            Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
            reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
            ) values ('$epicor_next_voucher_no', '4091', '$voucher_line', '$ShipToLoc', '$ItemCode', '1', '1', 'na', '$PONum', 'EA',
            '$tblISInvLine_InvAmount', '$date_entered_int', '$tGLCode', '$tblISInvLine_Description', 
            '1', '$company_code', '$company_code', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', 
            '$company_code','$tblISInvLine_InvAmount','$voucher_line', ' ')";

            echo "<br><br> Credit Note with Tax - insert_line : " . $insert_line . "<br><br>";


            if (!mssql_query($insert_line, $link)) {

                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Voucher for Credit Note with Tax in Epicor.')";
                mysqli_query($insightDBLink,$sql);

                return false;

            }

            $voucher_total_amount = $voucher_total_amount + $tblISInvLine_InvAmount;
            //$debit_meno_total_amount = $debit_meno_total_amount + $tblISInvLine_InvAmount;

        }        
*/        
        
        //$debit_meno_total_amount = $debit_meno_total_amount + $remaining_amount;

        
    }
    
    
    
    // Debit Memo Header    
    
    if ($totalISInvLine > 0) {
        
        if ($voucher_total_amount > 0) {
            
            if ($debit_meno_total_amount == $voucher_total_amount) {
                $setApplytoNum = $epicor_next_voucher_no;
            }
                
    
////            $sql_insert2 = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            $sql_insert2 = "insert into tblIS_apinpchg (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, VOUCHER_ID, Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
            Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
            Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
            nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
            comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
            hold_flag, add_cost_flag, approval_flag, recurring_flag,
            one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
            frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
            batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt)
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id_0', '".substr($epicor_next_dm_no,0,16)."', '4092', '".substr($Invoice_ID_Debit_Memo."D",0,32)."', 'D_MEMO', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', 'na', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."', '".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL, '".substr($company_code,0,30)."', 
            '".substr($setApplytoNum,0,32)."', ' ', ' ', NULL, 'na ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, ' ', ' ',
            '','0','0','0','$debit_meno_total_amount','0','0','$debit_meno_total_amount','$debit_meno_total_amount','0','0','','$debit_meno_total_amount' 
            UNION ALL     
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id_0', '".substr($epicor_next_voucher_no,0,16)."', '4091', '".substr($Invoice_ID_Debit_Memo,0,32)."', 'STANDARD', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', '".substr($ShipToLoc,0,10)."', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."','".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL,  
            '".substr($company_code,0,30)."', ' ',  '', NULL,   ' ', ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, '0', '0',
            '','0','0','0','$voucher_total_amount','0','0','$voucher_total_amount','$voucher_total_amount','0','0','','$voucher_total_amount'";
     
        } else {
            
////            $sql_insert2 = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            $sql_insert2 = "insert into tblIS_apinpchg (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, VOUCHER_ID, Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
            Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
            Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
            Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
            nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
            comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
            hold_flag, add_cost_flag, approval_flag, recurring_flag,
            one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
            frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
            batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt)
            SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id_0', '".substr($epicor_next_dm_no,0,16)."', '4092', '".substr($Invoice_ID_Debit_Memo."D",0,32)."', 'D_MEMO', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
            '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
            '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', 'na', '".substr($tblISInvoice_PaymentCode,0,8)."',
            '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
            NULL, NULL, '".substr($company_code,0,8)."', '".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL, '".substr($company_code,0,30)."', 
            '', ' ', ' ', NULL, 'na ', ' ', ' ', ' ', ' ', ' ', '1', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, ' ', ' ',
            '','0','0','0','$debit_meno_total_amount','0','0','$debit_meno_total_amount','$debit_meno_total_amount','0','0','','$debit_meno_total_amount' ";
            
        }
    
    
    
            echo "<br><br> Debit Memo Header : ".$sql_insert2."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert2, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert2)) {
        if (!mysqli_query($insightDBLink, $sql_insert2)) {
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher Header in Epicor !')";
            mysqli_query($insightDBLink,$sql);

            return false;            
            
        }
        
        
////        if ($voucher_total_amount>0) {
            
            // Add in Aging table
////            $sql_insert = "insert into $database.dbo.apinpage (trx_ctrl_num,trx_type,sequence_id,date_applied,date_due,date_aging,amt_due) 
////                            values ('$epicor_next_voucher_no','4091','1','$Date_applied_int','$tblISInvoice_DueDate_int','$tblISInvoice_InvoiceDate_int','$voucher_total_amount') ";


////            echo "<br><br> Aging table : ".$sql_insert."<br><br> " ; 

//            if (!mssql_query($sql_insert, $link)) {
////            if (!sqlsrv_query($epicorDBConn, $sql_insert)) {

////                $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////                VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Aging table in Epicor.')";
////                mysqli_query($insightDBLink,$sql);

////                return false;            

////            }
            
            // Add in Tax table
////            $sql_insert = "insert into $database.dbo.apinptax (trx_ctrl_num,trx_type,sequence_id,tax_type_code,amt_taxable,amt_gross,amt_tax,amt_final_tax)
////                            select '$epicor_next_voucher_no','4091','1','na','$voucher_total_amount','$voucher_total_amount','0','0' 
////                            UNION ALL    
////                            select '$epicor_next_dm_no','4092','1','na','$debit_meno_total_amount','$debit_meno_total_amount','0','0' ";

////        } else {
            
////            $sql_insert = "insert into $database.dbo.apinptax (trx_ctrl_num,trx_type,sequence_id,tax_type_code,amt_taxable,amt_gross,amt_tax,amt_final_tax)
////                            values ('$epicor_next_dm_no','4092','1','na','$debit_meno_total_amount','$debit_meno_total_amount','0','0') ";
            
////        }

////        echo "<br><br> Tax table : ".$sql_insert."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
            
////            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Tax table in Epicor.')";
////            mysqli_query($insightDBLink,$sql);

////            return false;            
            
////        }        
        
        
        
        // update Voucher Info in Insight
        
        if ($voucher_total_amount>0) {
            //$query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '".$Invoice_ID."V', DMNum = '$Trx_ctrl_num', DMAmt = '$dm_total_amount', ApplyDate=now() where ID  = '$new_insert_budgetheader_id_0'  "; 
            $query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$epicor_next_voucher_no', DMNum = '$epicor_next_dm_no', DMAmt = '$debit_meno_total_amount', ApplyDate='$Date_applied' where ID  = '$new_insert_budgetheader_id_0'  "; 
        } else {
            //$query = "update tblISVoucher set DMNum = '".$Invoice_ID."D', DMAmt = '$debit_meno_total_amount', ApplyDate=now() where ID  = '$new_insert_budgetheader_id_0'  "; 
            $query = "update tblISVoucher set DMNum = '$epicor_next_dm_no', DMAmt = '$debit_meno_total_amount', ApplyDate='$Date_applied' where ID  = '$new_insert_budgetheader_id_0'  "; 
        }
	
        
        echo "<br><br> Update Voucher header - query : ".$query ."<br><br>" ;   
        
        
        if (!mysqli_query($insightDBLink,$query)) { 
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t update Voucher Header (Credit Note) in Insight.')";
            mysqli_query($insightDBLink,$sql);

            return false;            
        }
        
        
    
    
    
    }    
    
    return true;
}

//function VoucherHandshakeNext($ID, $Instatus, $database, $link,$isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied) {
////function VoucherHandshakeNext($ID, $Instatus, $database, $epicorDBConn, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied) {
function VoucherHandshakeNext($ID, $Instatus, $database, $isno, $company_code, $date_entered_int, $Date_applied_int, $tblISInvoice_InvoiceDate_int, $tblISInvoice_DueDate_int, $tblISInvoice_VendorCode, $tblISInvoice_PaytoCode, $tblISInvoice_PaymentTerm, $tblISInvoice_PaymentCode, $tblISInvoice_InvoiceNum, $tblISInvoice_Currency, $tblISInvoice_SignedCo, $Date_applied, $identifier) {
global $insightDBLink;
global $PHP_AUTH_USER;
global $nextVocuherDebitMemoNo;
    /*
    global $isno;
    global $company_code;
    global $date_entered_int;
    global $Date_applied_int;
    global $tblISInvoice_InvoiceDate_int;
    global $tblISInvoice_DueDate_int;
     */
    
    global $new_insert_budgetheader_id_next;
    
    $voucher_line = 0;
    $voucher_line_2 = 0;
    $dm_line = 0;
    $voucher_total_amount = 0;
    $dm_total_amount = 0;
    
    $totalISInvLine = 0;
    $MatchedCINo = 0;
    $epicor_next_voucher_no = 0;
    $epicor_next_dm_no = 0;
    $max_v_seq_id_tax = 0;
    $max_dm_seq_id_tax = 0;
    $totalReverseTaxAmount = 0;
    
    
/*    
    echo "<br><br> isno : ".$isno ."<br><br>" ;   
    echo "<br><br> company_code : ".$company_code ."<br><br>" ;   
    echo "<br><br> date_entered_int : ".$date_entered_int ."<br><br>" ;   
    echo "<br><br> Date_applied_int : ".$Date_applied_int ."<br><br>" ;   
    echo "<br><br> tblISInvoice_InvoiceDate_int : ".$tblISInvoice_InvoiceDate_int ."<br><br>" ;   
    echo "<br><br> epicor_next_voucher_no : ".$epicor_next_voucher_no ."<br><br>" ;   
    echo "<br><br> new_insert_budgetheader_id : ".$new_insert_budgetheader_id ."<br><br>" ;   
  
 */
    
    // Get all Invoice items with NextPaymentSeq > 1
    $sql_main = "select SignedCo, NextPaymentSeq, InvoiceDate, DueDate, ReceiveDate, VendorCode, PaytoCode, PaymentTerm, PaymentCode, InvoiceNum, Currency from tblISInvoice where ID  = '$ID' and NextPaymentSeq > 1"; 
 
    $result_main = mysqli_query($insightDBLink,$sql_main);
    
    echo "<br><br> sql_main : ".$sql_main." " ;   
    
    
    $DBTrow_3 = mysqli_fetch_row($result_main);
    $tblISInvoice_SignedCo = $DBTrow_3[0];
    $tblISInvoice_NextPaymentSeq = $DBTrow_3[1];
    $tblISInvoice_InvoiceDate = $DBTrow_3[2];
    $tblISInvoice_DueDate = $DBTrow_3[3];
    $tblISInvoice_ReceiveDate = $DBTrow_3[4];
    $tblISInvoice_VendorCode = $DBTrow_3[5];
    $tblISInvoice_PaytoCode = $DBTrow_3[6];
    $tblISInvoice_PaymentTerm = $DBTrow_3[7];
    $tblISInvoice_PaymentCode = $DBTrow_3[8];
    $tblISInvoice_InvoiceNum = str_replace("'", "",  "$DBTrow_3[9]");
    $tblISInvoice_Currency = $DBTrow_3[10];
    
    
    $sql_line = "select ID, InvAmount, CurrentStep, Description, VendorRef, TaxFlag from tblISInvLine where InvoiceID  = '$ID' "; 
    //echo $sql_main."<br>" ;   

    $result_1 = mysqli_query($insightDBLink,$sql_line);

    $totalISInvLine = mysqli_num_rows($result_1);
    
    echo "<br><br> totalISInvLine : ".$totalISInvLine." " ;   
    
    $Invoice_ID = $isno.'-'.$tblISInvoice_NextPaymentSeq;

    $Trx_ctrl_num = $Invoice_ID."V";            

    if ($totalISInvLine > 0) {

        // Get next Voucher and Debit Memo number
//        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $link, $Invoice_ID, '');
////        $epicorNextNo = getNextVocuherDebitMemoNo($ID, $database, $epicorDBConn, $Invoice_ID, '');
			$epicorNextNo = getNextVocuherDebitMemoNo($nextVocuherDebitMemoNo);
        
////        if (count($epicorNextNo) == 0 || $epicorNextNo == null) {
////            return false;
////        }
        
        $epicor_next_voucher_no = $epicorNextNo[0];
        $epicor_next_dm_no = $epicorNextNo[1];

        addVoucherRecordNext($ID, $tblISInvoice_NextPaymentSeq);

//        updateAPNumber($ID, $database, $link, $epicor_next_voucher_no, $epicor_next_dm_no);
////        updateAPNumber($ID, $database, $epicorDBConn, $epicor_next_voucher_no, $epicor_next_dm_no);
			$nextVocuherDebitMemoNo = $nextVocuherDebitMemoNo + 1;
        
        
////        $sql = "select addr1, addr2, addr3, addr4, addr5, addr6, attention_name, attention_phone, terms_code from  $database.dbo.apmaster where vendor_code = '$tblISInvoice_VendorCode'  ";


//        $DBT1_addr = mssql_query($sql,$link);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);

////        $epicor_addr1 = str_replace("'", "",  "$DBTrow_addr[0]"); 
////        $epicor_addr2 = str_replace("'", "",  "$DBTrow_addr[1]"); 
////        $epicor_addr3 = str_replace("'", "",  "$DBTrow_addr[2]"); 
////        $epicor_addr4 = str_replace("'", "",  "$DBTrow_addr[3]"); 
////        $epicor_addr5 = str_replace("'", "",  "$DBTrow_addr[4]");
////        $epicor_addr6 = str_replace("'", "",  "$DBTrow_addr[5]");  
////        $epicor_attention_name = str_replace("'", "",  "$DBTrow_addr[6]");
////        $epicor_attention_phone = str_replace("'", "",  "$DBTrow_addr[7]");
        
////        $tblISInvoice_PaymentTerm = ($tblISInvoice_PaymentTerm != ''?$tblISInvoice_PaymentTerm:$DBTrow_addr[8]);

        // echo "<br>".$sql." ".$epicor_addr1; 
////        $sql = "Select buy_rate from btncontrol.dbo.mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt) and from_currency='$tblISInvoice_Currency' and to_currency = (select home_currency from $database.dbo.glco)";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_home = $DBTrow_addr[0];

        //rate_oper
////        $sql = "Select buy_rate from btncontrol..mccurtdt where convert_date=(select max(convert_date) from btncontrol..mccurtdt)  and from_currency='$tblISInvoice_Currency' and to_currency = 'USD'";
//        $DBT1_addr = mssql_query($sql);
////        $DBT1_addr = sqlsrv_query($epicorDBConn, $sql);
//        $DBTrow_addr = mssql_fetch_row($DBT1_addr);
////        $DBTrow_addr = sqlsrv_fetch_array($DBT1_addr);
////        $epicor_rate_oper = $DBTrow_addr[0];                    
    }    

    // Loop all line items
    for ($t=1; $t<=$totalISInvLine; $t++) {
    
        $DBTrow_1 = mysqli_fetch_row($result_1);
        $tblISInvLine_ID = $DBTrow_1[0];
        $tblISInvLine_InvAmount = $DBTrow_1[1];
        $tblISInvLine_CurrentStep = $DBTrow_1[2];
        $tblISInvLine_Description = str_replace("'",'',$DBTrow_1[3]);
        $tblISInvLine_VendorRef = str_replace("'",'',$DBTrow_1[4]);
        $tblISInvLine_TaxFlag = $DBTrow_1[5];
  
      
        $remaining_amount = 0;

        if ($tblISInvLine_CurrentStep == $Instatus) {
            
            $sql = "select ID, Amount, GLCode, VoucherLine, CostItemID  from tblISMatchCI where invLineID = '$tblISInvLine_ID' and (VoucherID is null or VoucherID = '0') and Amount <> 0 ";
            // echo "<br><br>".$sql." " ;   

            $result_line = mysqli_query($insightDBLink,$sql);
            
            $MatchedCINo = mysqli_num_rows($result_line);

            // Loop all matched records
            for ( $x = 1; $x <=$MatchedCINo; $x++) {

                $DBTrow_line = mysqli_fetch_row($result_line);
                $tblISMatchCI_ID = $DBTrow_line[0];
                $tblISMatchCI_Amount = $DBTrow_line[1];
//                $tblISMatchCI_GLCode = $DBTrow_line[2];
                $tblISMatchCI_VoucherLine = $DBTrow_line[3];
                $tblISMatchCI_CostItemID = $DBTrow_line[4];

                $LineComment = "LineID:$tblISInvLine_ID, CIID:".($tblISMatchCI_CostItemID == 0 ? "" : $tblISMatchCI_CostItemID);

                $ShipToLoc = '';
                $ItemCode = '';    
                $PONum = '';
                $ItemInfoData = [];
                $epicorNextNo = [];
                
                $voucher_line++;

                $ItemInfoData = getItemInfo($tblISMatchCI_CostItemID, $tblISInvoice_SignedCo);

                $ItemCode = $ItemInfoData[0];

                $ShipToLoc = getShipToLoc($ItemInfoData[1]);
                
                $PONum = $ItemInfoData[2];

                $WONum = $ItemInfoData[3];

				if ($tblISMatchCI_CostItemID == 0)
					$tblISMatchCI_GLCode =  getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
				else if ($tblISInvLine_TaxFlag == 1)
					$tblISMatchCI_GLCode =  getInvLineGLCode($tblISInvLine_ID, $tblISInvoice_SignedCo);
				else
					$tblISMatchCI_GLCode =  $ItemInfoData[4];

                // Create voucher in Epicor based on matched amounts only
                
////                $insert_line = "insert into $database.dbo.apinpcdt (Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                $insert_line = "insert into tblIS_apinpcdt (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, WONum, LineComment, MatchCostItemID, CapexFlag, Trx_ctrl_num, Trx_type, Sequence_id, Location_code, Item_Code, Qty_ordered, Qty_received,
                Tax_code, Po_ctrl_num, Unit_code, Unit_price, Date_entered, Gl_exp_acct, Line_desc, Po_orig_flag, Rec_company_code,
                Org_id, bulk_flag, qty_returned, qty_prev_returned, approval_code, return_code, code_1099, amt_discount, amt_freight, amt_tax, amt_misc, calc_tax, new_gl_exp_acct, rma_num,  
                reference_code, new_reference_code, amt_nonrecoverable_tax, amt_tax_det, company_id, amt_extended, serial_id, new_rec_company_code
                ) values ($ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$WONum', 'Debug:29, $LineComment', ".($tblISMatchCI_CostItemID == 0 ? "NULL" : "$tblISMatchCI_CostItemID").", ".(is_null($ItemInfoData[5]) ? "NULL" : "$ItemInfoData[5]").", '".substr($epicor_next_voucher_no,0,16)."', '4091', '$voucher_line', '".substr($ShipToLoc,0,10)."', '".substr($ItemCode,0,30)."', '1', '1', 'na', '".substr($PONum,0,16)."', 'EA',
                '$tblISMatchCI_Amount', '$date_entered_int', '".substr($tblISMatchCI_GLCode,0,200)."', '".substr($tblISInvLine_Description,0,500)."', 
                '1', '".substr($company_code,0,8)."', '".substr($company_code,0,30)."', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
                '$company_code','$tblISMatchCI_Amount','$voucher_line', ' ')";
                    
                    
//                if (mssql_query($insert_line, $link)) {
////                if (sqlsrv_query($epicorDBConn, $insert_line)) {
                if (mysqli_query($insightDBLink, $insert_line)) {

                    $query = "update tblISMatchCI set VoucherID = '$new_insert_budgetheader_id_next' where ID  = '$tblISMatchCI_ID'  "; 

                    if (!mysqli_query($insightDBLink,$query)) { 

                        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
                        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t update MatchCI in Voucher ID (Next) in Insight.')";
                        mysqli_query($insightDBLink,$sql);

                        return false;            
                    }                

                }
                
                $voucher_total_amount = $voucher_total_amount + $tblISMatchCI_Amount;

            }
            
        }
        
    }
    
    // Voucher Header
    
    if ($totalISInvLine > 0) { // need to place 'na' in approval_code

////        $sql_insert = "insert into $database.dbo.apinpchg (Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
        $sql_insert = "insert into tblIS_apinpchg (ISID, IDENTIFIER, LastUpdUser, LastUpdDate, VOUCHER_ID, Trx_ctrl_num, Trx_type, Doc_ctrl_num, User_trx_type_code, Vend_order_num,
        Date_applied, Date_aging, Date_due, Date_doc, Date_entered, Date_received, Date_required, Date_discount, Posting_code, Vendor_code,
        Pay_to_code, Branch_code, Class_code, Terms_code, Tax_code, Location_code, Payment_code, Doc_desc,
        Pay_to_addr1, Pay_to_addr2, Pay_to_addr3, Pay_to_addr4, Pay_to_addr5, Pay_to_addr6, Attention_phone, Company_code,
        nat_cur_code, Rate_type_home, Rate_type_oper, Rate_home, Rate_oper, Org_id, apply_to_num,  po_ctrl_num, ticket_num, date_recurring, approval_code,
        comment_code, fob_code, recurring_code, times_accrued,  drop_ship_flag,
        hold_flag, add_cost_flag, approval_flag, recurring_flag,
        one_check_flag, amt_freight, amt_misc, amt_paid, amt_restock, amt_tax_included,
        frt_calc_tax, hold_desc, attention_name, intercompany_flag, cms_flag,
        batch_code,accrual_flag,posted_flag,one_time_vend_flag,amt_gross,amt_discount,amt_tax,amt_net,amt_due,user_id,next_serial_id,process_group_num,net_original_amt) 
        SELECT $ID, '$identifier', '$PHP_AUTH_USER', NOW(), '$new_insert_budgetheader_id_next', '".substr($epicor_next_voucher_no,0,16)."', '4091', '".substr($Invoice_ID,0,32)."', 'STANDARD', '".substr($tblISInvLine_VendorRef,0,20)."', '$Date_applied_int', '$tblISInvoice_InvoiceDate_int',
        '$tblISInvoice_DueDate_int', '$tblISInvoice_InvoiceDate_int', '$date_entered_int', '$date_entered_int', '$date_entered_int', '$tblISInvoice_DueDate_int', 'APCA01',
        '".substr($tblISInvoice_VendorCode,0,12)."', '".substr($tblISInvoice_PaytoCode,0,8)."', 'na', 'OP-OTHER', '".substr($tblISInvoice_PaymentTerm,0,8)."', 'na', '".substr($ShipToLoc,0,10)."', '".substr($tblISInvoice_PaymentCode,0,8)."',
        '".substr($tblISInvoice_InvoiceNum,0,40)."', NULL, NULL, NULL, NULL, NULL,
        NULL, NULL, '".substr($company_code,0,8)."','".substr($tblISInvoice_Currency,0,8)."', 'BUY', 'BUY', NULL, NULL,  
        '".substr($company_code,0,30)."', ' ',  '', '', NULL, ' ', ' ', ' ', ' ',  ' ', ' ', '0', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', NULL, '0', '0',
        '','0','0','0','$voucher_total_amount','0','0','$voucher_total_amount','$voucher_total_amount','0','0','','$voucher_total_amount'";
            
        
        
        echo "<br><br> Voucher Header (Next): ".$sql_insert."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
        if (!mysqli_query($insightDBLink, $sql_insert)) {
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher Header (Next) in Epicor.')";
            mysqli_query($insightDBLink,$sql);

            return false;            
            
        }
        
        
        // Add in Aging table
////        $sql_insert = "insert into $database.dbo.apinpage (trx_ctrl_num,trx_type,sequence_id,date_applied,date_due,date_aging,amt_due) 
////                        values ('$epicor_next_voucher_no','4091','1','$Date_applied_int','$tblISInvoice_DueDate_int','$tblISInvoice_InvoiceDate_int','$voucher_total_amount') ";
        
        
////        echo "<br><br> Aging table : ".$sql_insert."<br><br> " ; 
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
            
////            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Aging table in Epicor.')";
////            mysqli_query($insightDBLink,$sql);

////            return false;            
            
////        }
        
        // Add in Tax table
////        $sql_insert = "insert into $database.dbo.apinptax (trx_ctrl_num,trx_type,sequence_id,tax_type_code,amt_taxable,amt_gross,amt_tax,amt_final_tax)
////                       values ('$epicor_next_voucher_no','4091','1','na','$voucher_total_amount','$voucher_total_amount','0','0') ";

////        echo "<br><br> Tax table : ".$sql_insert."<br><br> " ; 
        
        
//        if (!mssql_query($sql_insert, $link)) {
////        if (!sqlsrv_query($epicorDBConn, $sql_insert)) {
            
////            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't insert Tax table in Epicor.')";
////            mysqli_query($insightDBLink,$sql);

////            return false;            
            
////        }        
                
        // update Voucher Info in Insight
        
        //$query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$Trx_ctrl_num', ApplyDate=now() where ID  = '$new_insert_budgetheader_id_next'  "; 
        $query = "update tblISVoucher set VoucherAmt = '$voucher_total_amount', VoucherNum  = '$epicor_next_voucher_no', ApplyDate='$Date_applied' where ID  = '$new_insert_budgetheader_id_next'  "; 

	
        if (!mysqli_query($insightDBLink,$query)) { 
            
            $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
            VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t update Voucher Header (Next) in Insight.')";
            mysqli_query($insightDBLink,$sql);

            return false;            
        }
        
        /* seem it is duplicate, need to retest it */
//        updateAPNumber($ID, $database, $link, $epicor_next_voucher_no, $epicor_next_dm_no);        
////        updateAPNumber($ID, $database, $epicorDBConn, $epicor_next_voucher_no, $epicor_next_dm_no);        
    
    }    
    return true;
}


function addVoucherRecord($ID) {
global $insightDBLink;
    
    global $PHP_AUTH_USER, $invoice_create_date, $tblISInvoice_PaymentCode, $invoice_create_date, $new_insert_budgetheader_id;
    
    $sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
    values ('$ID', '', '$PHP_AUTH_USER',now(), '1', '$tblISInvoice_PaymentCode', now(), now(), '$PHP_AUTH_USER', 'Handshake to Epicor')";

    echo "<br> Add tblVoucher -  sql_insert : ".$sql_insert;
    
    if (!mysqli_query($insightDBLink,$sql_insert)) {
        
        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher in Insight.')";
        $query = mysqli_query($insightDBLink,$sql);
        
        return false;
        
    }

    $new_insert_budgetheader_id = mysqli_insert_id($insightDBLink);


}

function addVoucherRecordCN($ID) {
global $insightDBLink;
    
    global $PHP_AUTH_USER, $invoice_create_date, $tblISInvoice_PaymentCode, $Date_applied, $invoice_create_date, $new_insert_budgetheader_id_0;
    
    $sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
    values ('$ID', '', '$PHP_AUTH_USER', now(), '0', '$tblISInvoice_PaymentCode', now(), now(), '$PHP_AUTH_USER', 'Handshake to Epicor')";

    echo "<br> Add tblVoucher (Debit Memo) -  sql_insert : ".$sql_insert;
    
    if (!mysqli_query($insightDBLink,$sql_insert)) {
        
        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher (Credit Note) in Insight.')";
        $query = mysqli_query($insightDBLink,$sql);
        
        return false;
        
    }

    $new_insert_budgetheader_id_0 = mysqli_insert_id($insightDBLink);


}

function addVoucherRecordNext($ID,$NextPaymentSeq) {
global $insightDBLink;
    
    global $PHP_AUTH_USER, $invoice_create_date, $tblISInvoice_PaymentCode, $Date_applied, $invoice_create_date, $new_insert_budgetheader_id_next;
    
    $sql_insert = "INSERT INTO tblISVoucher (InvoiceID, VoucherNum, CreateUser, CreateDate, PaymentSeq, PaymentCode, ApplyDate, LastUpdDate, LastUpdUser, Notes) 
    values ('$ID', '', '$PHP_AUTH_USER', now(), '$NextPaymentSeq', '$tblISInvoice_PaymentCode', now(),now(), '$PHP_AUTH_USER', 'Handshake to Epicor')";

    echo "<br> Add tblVoucher (Next) -  sql_insert : ".$sql_insert;
    
    if (!mysqli_query($insightDBLink,$sql_insert)) {
        
        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can''t insert Voucher in Insight.')";
        $query = mysqli_query($insightDBLink,$sql);
        
        return false;
        
    }

    $new_insert_budgetheader_id_next = mysqli_insert_id($insightDBLink);


}

function getNextVocuherDebitMemoNo($number) {
	$epicor_next_voucher_no = "VO".(1000 + $number);
	$epicor_next_dm_no = "DB".(1000 + $number);
	$epicorNextNo = [];
    $epicorNextNo[0] = $epicor_next_voucher_no;
    $epicorNextNo[1] = $epicor_next_dm_no;
    return $epicorNextNo;
}

//function getNextVocuherDebitMemoNo($ID, $database, $link, $v_isno, $d_isno) {
////function getNextVocuherDebitMemoNo($ID, $database, $epicorDBConn, $v_isno, $d_isno) {
////global $insightDBLink;
    
    // [2015.11.19, Ken, IT Request:# check any Voucher or Debit Memo was created before with same IS and same payment sequence. This is used to prevent to create a duplicate Voucher and Debit Memo 
    
//    if (!chkDuplicateVoucherDebitMemo($database, $link, $v_isno, $d_isno, $ID)) {
////    if (!chkDuplicateVoucherDebitMemo($database, $epicorDBConn, $v_isno, $d_isno, $ID)) {
        
////        return false;        
        
////    }
    
    // Get next Voucher and Debit Memo number
////    $epicorNextNo = array();
    
        
////    $sql = "select next_voucher_num, next_dm_num from  $database.dbo.apnumber   ";
	 // echo "<br><br>".$sql." " ;   
	 
//    $DBT1_max_id = mssql_query($sql,$link);
////    $DBT1_max_id = sqlsrv_query($epicorDBConn, $sql);
//    $DBTrow_1 = mssql_fetch_row($DBT1_max_id);
////    $DBTrow_1 = sqlsrv_fetch_array($DBT1_max_id);
////    $epicor_next_voucher_no = $DBTrow_1[0];
////    $epicor_next_dm_no = $DBTrow_1[1];
  
////    echo "<br><br>".$sql." ". $epicor_next_voucher_no." " ;   
    
////    if($epicor_next_voucher_no==0 || $epicor_next_voucher_no == null) {
        
////        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't get next Voucher Number in Epicor.')";
////        $query = mysqli_query($insightDBLink,$sql);
        
////        return false;
////    }    
    
////    if($epicor_next_dm_no==0 || $epicor_next_dm_no == null) {

////        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't get next Debit Memo Number in Epicor.')";
////        $query = mysqli_query($insightDBLink,$sql);
        
////        return false;
        
////    }    
	   
////    if (strlen($epicor_next_voucher_no) == 1) { $Prev = "VO00000"; }
////    if (strlen($epicor_next_voucher_no) == 2) { $Prev = "VO0000"; }
////    if (strlen($epicor_next_voucher_no) == 3) { $Prev = "VO000"; }
////    if (strlen($epicor_next_voucher_no) == 4) { $Prev = "VO00"; }
////    if (strlen($epicor_next_voucher_no) == 5) { $Prev = "VO0"; }
////    if (strlen($epicor_next_voucher_no) == 6) { $Prev = "VO"; }

////    $epicor_next_voucher_no = $Prev.$epicor_next_voucher_no;
  
////    if (strlen($epicor_next_dm_no) == 1) { $Prev = "DB00000"; }
////    if (strlen($epicor_next_dm_no) == 2) { $Prev = "DB0000"; }
////    if (strlen($epicor_next_dm_no) == 3) { $Prev = "DB000"; }
////    if (strlen($epicor_next_dm_no) == 4) { $Prev = "DB00"; }
////    if (strlen($epicor_next_dm_no) == 5) { $Prev = "DB0"; }
////    if (strlen($epicor_next_dm_no) == 6) { $Prev = "DB"; }

////    $epicor_next_dm_no = $Prev.$epicor_next_dm_no;       
    
////    $epicorNextNo[0] = $epicor_next_voucher_no;
////    $epicorNextNo[1] = $epicor_next_dm_no;
    
////    return $epicorNextNo;
////}


//function updateAPNumber($ID, $database, $link, $epicor_next_voucher_no, $epicor_next_dm_no) {
////function updateAPNumber($ID, $database, $epicorDBConn, $epicor_next_voucher_no, $epicor_next_dm_no) {
////global $insightDBLink;
    
    // update the Voucher and Debit Memo number
    
////    $next_epicor_voucher_no = substr($epicor_next_voucher_no, 2);
////    $next_epicor_voucher_no = $next_epicor_voucher_no + 1;
////    $next_epicor_dm_no = substr($epicor_next_dm_no, 2);
////    $next_epicor_dm_no = $next_epicor_dm_no + 1;

////    $sql = "update $database.dbo.apnumber set next_voucher_num = '$next_epicor_voucher_no', next_dm_num = '$next_epicor_dm_no' ; ";
    
//    if (!mssql_query($sql, $link)) {
////    if (!sqlsrv_query($epicorDBConn, $sql)) {
        
////        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////        VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! Can't update the AP Number in Epicor.')";
////        mysqli_query($insightDBLink,$sql);
        
////        return false;
////    }
    
////    return true;
////}

/*
function getItemInfo ($MatchCI_CostItemID) {
global $insightDBLink;
    
    $ItemInfoArr = [];
    
    $SQL="select ID, ItemCode, PartNum, PONum, ReqDetailID, IFNULL(WONum,''), CostType, CostCat, CostSubCat, CCC, GLCode, BudgetType from tblPCCostItem where tblPCCostItem.ID = '$MatchCI_CostItemID' ";

    $DBT1 = mysqli_query($insightDBLink,$SQL);
    $DBTrow = mysqli_fetch_row($DBT1);
    $Cost_ID = $DBTrow[0] ?? "";
    $ItemCode = $DBTrow[1] ?? "";
    $PartNum = $DBTrow[2] ?? "";
    $PONum = $DBTrow[3] ?? "";
    $ReqDetailID = $DBTrow[4] ?? "";
	$WONum = $DBTrow[5] ?? "";
	$CostType = $DBTrow[6] ?? "";
	$CostCat = $DBTrow[7] ?? "";
	$CostSubCat = $DBTrow[8] ?? "";
	$CCC = $DBTrow[9] ?? "";
	$GLCode = $DBTrow[10] ?? "";
	$BudgetType = $DBTrow[11] ?? "";

    $PartNum = str_replace("'","", $PartNum);
    $ItemCode = $ItemCode." ".$PartNum;    

	$E11GLCode = "";
	if ($BudgetType == "Capex")
		$E11GLCode = getE11AssetMgmtGLCode();
	if ($E11GLCode == "") {
		if (!empty($GLCode)) {
			$GLCode = str_replace("-","", $GLCode);
			$GLCode = str_replace("|","", $GLCode);
			if (strlen($GLCode) >= 9) {
				$E11GLCode = substr($GLCode, 0, 5)."|".$E11GLCode = substr($GLCode, 5, 4)."|".$CostCat;
				if (!empty($CCC) || !empty($CostSubCat) || !empty($CostType)) {
					$E11GLCode = $E11GLCode."|";
					if (!empty($CCC))
						$E11GLCode = $E11GLCode.$CCC;
					$E11GLCode = $E11GLCode."|";
					if (!empty($CostSubCat))
						$E11GLCode = $E11GLCode.$CostSubCat;
					$E11GLCode = $E11GLCode."|";
					if (!empty($CostType))
						$E11GLCode = $E11GLCode.$CostType;
				}
			}
		}
	}

    $ItemInfoArr[0] = $ItemCode;
    $ItemInfoArr[1] = $ReqDetailID;
    $ItemInfoArr[2] = $PONum;
    $ItemInfoArr[3] = ($BudgetType == null ? null : ($BudgetType == "Capex" ? $WONum : ""));
    $ItemInfoArr[4] = $E11GLCode;
	$ItemInfoArr[5] = ($BudgetType == null ? null : ($BudgetType == "Capex" ? 1 : 0));

    return $ItemInfoArr;
    
    
}
*/

function getShipToLoc ($ReqDetailID) {
global $insightDBLink;
    
    $SQL="select ShipToLoc from tblPCReqHeader where ID = (select ReqID from tblPCReqDetail where ID = '$ReqDetailID') ";

    $DBT1 = mysqli_query($insightDBLink,$SQL);
    $DBTrow = mysqli_fetch_row($DBT1);
    $ShipToLoc = $DBTrow[0] ?? "";
    
    return $ShipToLoc;
    
}



//function chkDuplicateVoucherDebitMemo($database, $link, $v_isno, $d_isno, $ID) {
////function chkDuplicateVoucherDebitMemo($database, $epicorDBConn, $v_isno, $d_isno, $ID) {
////global $insightDBLink;
    
////    $errCount=0;
    
    //$sql = "select count(*) from $database.dbo.apinpchg where doc_ctrl_num in ('$v_isno','$d_isno') and trx_type = '4091' ";
    
////    $val_doc_ctrl_num ='';
    
////    if ($v_isno != '') {
////        $val_doc_ctrl_num =  "doc_ctrl_num = '$v_isno' ";
////    }
    
////    if ($d_isno != '') {
        
////        if ($val_doc_ctrl_num != '') {
////            $val_doc_ctrl_num = "doc_ctrl_num in ('$v_isno','$d_isno')";
////        } else {
////            $val_doc_ctrl_num =  "doc_ctrl_num = '$d_isno' ";
////        }
////    }
    
/*    
    $sql = "select sum(cnt) from (
        select count(*) as cnt from $database.dbo.apinpchg where doc_ctrl_num in ('$v_isno','$d_isno') and trx_type = '4091' 
        union all
        select count(*) as cnt from $database.dbo.apvohdr where doc_ctrl_num in ('$v_isno','$d_isno')
    ) as x";
*/    
////    $sql = "select sum(cnt) from (
////        select count(*) as cnt from $database.dbo.apinpchg where $val_doc_ctrl_num  and trx_type = '4091' 
////        union all
////        select count(*) as cnt from $database.dbo.apvohdr where $val_doc_ctrl_num 
////    ) as x";
    
//    $dbRow = mssql_query($sql,$link);
////    $dbRow = sqlsrv_query($epicorDBConn, $sql);
//    $DBTrow_1 = mssql_fetch_row($dbRow);
////    $DBTrow_1 = sqlsrv_fetch_array($dbRow);
////    $countV = $DBTrow_1[0];
    

////    echo "<br><br>".$sql." ". $countV." " ;   
    
////    if ($countV > 0) {
        
////        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! The Voucher of IS$ID is created before in Epicor, please check it first!!')";
////        $query = mysqli_query($insightDBLink,$sql);
        
////        $errCount++;
        
        //return false;
////    }
    

    //$sql = "select count(*) from $database.dbo.apinpchg where doc_ctrl_num in ('$v_isno','$d_isno') and trx_type = '4092' ";
    
////    $sql = "select sum(cnt) from (
////        select count(*) as cnt from $database.dbo.apinpchg where doc_ctrl_num in ('$v_isno','$d_isno') and trx_type = '4092' 
////        union all
////        select count(*) as cnt from $database.dbo.apdmhdr where doc_ctrl_num in ('$v_isno','$d_isno')
////    ) as x";    
    
//    $dbRow = mssql_query($sql,$link);
////    $dbRow = sqlsrv_query($epicorDBConn, $sql);
//    $DBTrow_1 = mssql_fetch_row($dbRow);
////    $DBTrow_1 = sqlsrv_fetch_array($dbRow);
////    $countDM = $DBTrow_1[0];
    

////    echo "<br><br>".$sql." ". $countDM." " ;   
    
////    if ($countDM > 0) {
        
////        $sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
////		VALUES ('ISInv', '$ID', now(), 'insight', 'HANDSHAKE', 'Handshake', 'Handshake Error ! The Debit Memo of IS$ID is created before in Epicor, please check it first!!')";
////        $query = mysqli_query($insightDBLink,$sql);
        
////        $errCount++;
        //return false;
////    }

////    if ($errCount > 0) {
////        return false;
////    } else {
////        return true;        
////    }
    
////}





<?php 




$now=date("Y-m-d H:i:s");


   
include_once(getenv("INSIGHT_CONFIG"));
//include($insight_phpInc_path . "/encrypt.inc.php");
//include($insight_phpInc_path . "/auth.inc.php");
//include($insight_phpInc_path . "/function.inc.php");
include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
//include("unreceive.php");
//include("../../../eForm/inv_sttl/functions.php");
include("functions.php");
	
//include('cost_item_email.inc.php');

 global $webhynet_email;
	global $intranet_naming;
	global $PHP_AUTH_USER;
	global $BDM_FullName;
	global $server_path;
	$FromTitle="$intranet_naming System";
	$headers=$webhynet_email;
 
  

  

 $link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
 

 
 $now=date("Y-m-d H:i:s");
    
		
	// $sql_main = "select ID, InvoiceStatus, SignedCo  from tblISInvoice where InvoiceStatus  = 'Fin. Verified' "; 
	 //echo $sql_main."<br>" ; 
	 $sql_main = "select   ID, PaytoCode, InvoiceID, PaymentSeq, PaymentCode, VoucherNum, DMNum, DisbursementID, ApplyDate, VoucherAmt, 
  DMAmt, VoucherPostDate, DMPostDate, Notes, CreateUser, CreateDate, LastUpdUser from tblISVoucher where (((VoucherAmt <> 0 or VoucherAmt IS NULL) and VoucherPostDate IS NULL) or 
((DMAmt  <> 0 or DMAmt  IS NULL) and DMPostDate IS NULL)) ";   
   echo  "<br>".$sql_main; 
    $result_main = mysqli_query($insightDBLink,$sql_main);
 
   // 1
    for ( $a = 1; $a <=mysqli_num_rows($result_main); $a++) {
    $DBTrow_1A = mysqli_fetch_row($result_main);

    //$CompleteFlag = 1;
	
	$ID = $DBTrow_1A[0];
    $PaytoCode = $DBTrow_1A[1];
	$InvoiceID = $DBTrow_1A[2];
	$PaymentSeq = $DBTrow_1A[3];
	$PaymentCode = $DBTrow_1A[4];
	$VoucherNum = $DBTrow_1A[5];
	$DMNum = $DBTrow_1A[6];
	$DisbursementID = $DBTrow_1A[7];
	$ApplyDate = $DBTrow_1A[8];
	$VoucherAmt = $DBTrow_1A[9];
	$DMAmt = $DBTrow_1A[10];
	$VoucherPostDate = $DBTrow_1A[11];
	$DMPostDate = $DBTrow_1A[12];
	$Notes = $DBTrow_1A[13];
	$CreateUser = $DBTrow_1A[14];
	$CreateDate = $DBTrow_1A[15];
	$LastUpdUser = $DBTrow_1A[16];
	
	//echo "<br>".$ID." ".$InvoiceID;
	
	$Notes = '';
	if (strlen($InvoiceID) == 1) { $Prev = "IS0000000"; }
	if (strlen($InvoiceID) == 2) { $Prev = "IS000000"; }
	if (strlen($InvoiceID) == 3) { $Prev = "IS00000"; }
	if (strlen($InvoiceID) == 4) { $Prev = "IS0000"; }
	if (strlen($InvoiceID) == 5) { $Prev = "IS000"; }
	if (strlen($InvoiceID) == 6) { $Prev = "IS00"; }
	if (strlen($InvoiceID) == 7) { $Prev = "IS0"; }
	if (strlen($InvoiceID) == 8) { $Prev = "IS"; }
	
	$Insight_doc_ctrl_num = $Prev.$InvoiceID."-".$PaymentSeq;
	
	  $sql_main = "select VendorCode, SignedCo, InvoiceStatus, InvCurrentStep   from tblISVoucher, tblISInvoice  where tblISVoucher.InvoiceID = tblISInvoice.ID and tblISVoucher.InvoiceID  = '$InvoiceID' ";
   $DBT1_3 = mysqli_query($insightDBLink,$sql_main);
   $DBTrow_3 = mysqli_fetch_row($DBT1_3);
   $Invoice_VendorCode = $DBTrow_3[0];
   $Invoice_SignedCo = $DBTrow_3[1];
   $InvoiceStatus = $DBTrow_3[2];
   $InvCurrentStep = $DBTrow_3[3];
	
	  
	// search for BTN database
	$maxid_sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$Invoice_SignedCo'";
	$DBT1_max_id = mysqli_query($insightDBLink,$maxid_sql);
    $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
    $database = $DBTrow_max_id[0];
	$database = "BTN".$database;
	
	 mssql_select_db ($database, $link);  
		
		//echo  "<br>".$database; 
		
		
	//case 1 VoucherAmt <> 0 or null
	
	 if ( $VoucherAmt <> 0 || $VoucherAmt == '') {
	 
	 
 
   
	 
      // record exists
	 $sql = "select trx_ctrl_num, datepart(year, date_posted - 693596), datepart(month, date_posted - 693596), datepart(day, date_posted - 693596) from  $database.dbo.apvohdr_all where amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	 //echo  "<br>".$sql;   
	
	 $result_1 = mssql_query($sql);
  	 // 1 - 2
    for ( $t = 1; $t <=mssql_num_rows($result_1); $t++) {
    $DBTrow_1 = mssql_fetch_row($result_1);

  
    $trx_ctrl_num = $DBTrow_1[0];
	$Postdate_year = $DBTrow_1[1];
	$Postdate_month = $DBTrow_1[2];
	$Postdate_day = $DBTrow_1[3]; 
	$Postdate = $Postdate_year."-".$Postdate_month."-".$Postdate_day;
	
	 //$Notes = $Notes." "."Voucher posted, ";
	 $Notes = "Voucher posted, ";
	 
	 //echo "<br>".$Notes." ".$trx_ctrl_num." ".$date_posted;
	 
	 
		 $query = "update tblISVoucher set VoucherNum = '$trx_ctrl_num', VoucherPostDate = '$Postdate', Notes = '$Notes' where ID  = '$ID'  "; 
	mysqli_query($insightDBLink,$query);
	//echo "<br>".$query;
	
	//Call Header Status
	$action = 'update';
	//echo "<br>".$ID." ".$InvoiceStatus." ".$action." ".$InvCurrentStep." call header";
	//if ($ID == 101){
    $inv_status = updateInvStatusByInvId($InvoiceID, $InvoiceStatus, 'update', $InvCurrentStep);
//}
		//echo  $inv_status;
	  //$query = "select ID from tblPCActFlow where LevelInd = 'IS' and ReferenceID = '$InvoiceID' and StatusName = 'Fin. Verified'";
	   //echo $query."<br>" ;  
	   //echo "<br>".$query; 
	  
	   //$DBT1_3 = mysqli_query($insightDBLink,$query);
       // $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        //$step_ID = $DBTrow_3[0];
		//$next_step_ID = $step_ID + 1;
		
		//$query = "select StatusName, Sequence from tblPCActFlow where ID = '$next_step_ID'";
		//echo "<br>".$query;  
		 
		 
		 //$DBT1 = mysqli_query($insightDBLink,$query);
        //$DBTrow = mysqli_fetch_row($DBT1);
       // $next_step_statusname = $DBTrow[0];
		//$next_step_sequence = $DBTrow[1];
	   //echo $next_step_statusname." ".$next_step_sequence."<br>" ;  
	 
	 $query = "select ID  from tblISInvLine where InvoiceID  = '$InvoiceID' and LineStatus = 'Fin. Verified' "; 
	//echo "<br>".$query; 	    
    $result_4 = mysqli_query($insightDBLink,$query);
 
 
    for ( $t = 1; $t <=mysqli_num_rows($result_4); $t++) {
    $DBTrow_4 = mysqli_fetch_row($result_4);
	  $Invoice_Line_ID = $DBTrow_4[0];
	  
	  // $query = "update tblISInvLine set LineStatus = '$next_step_statusname', CurrentStep = '$next_step_sequence'  where ID  = '$Invoice_Line_ID'  "; 
		$query = "update tblISInvLine set  CurrentStep = '12'  where ID  = '$Invoice_Line_ID'  "; 
		
		
		 //echo "<br><br>".$query;  
		
		mysqli_query($insightDBLink,$query);
		
		} 
		
		  //$query = "update tblISInvoice set InvoiceStatus = '$next_step_sequence', CNStatus = '$next_step_sequence', CNCurrentStep = '$next_step_sequence' where ID  = '$InvoiceID'  "; 
		//echo "<br>".$query;   
		//mysqli_query($insightDBLink,$query);
	 } //1 - 2
	 
	 // record not exists
	 $sql = "select count(*) from  $database.dbo.apvohdr_all where amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count = $DBTrow_2[0];
	 
	 //echo "<br>".$sql;   
	 
	  if ($no_count == 0) {
	  
	  $sql = "select * from  $database.dbo.apinpchg_all where trx_type = '4091' and amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	 // $DBT1_max_id = mssql_query($sql);
	 
	 //echo "<br>".$sql;
	  
	   $result_2 = mssql_query($sql);
  	 // 1 - 2
    for ( $x = 1; $x <=mssql_num_rows($result_2); $x++) {
    $DBTrow_2 = mssql_fetch_row($result_2);

  
    $Voucher_ID = $DBTrow_2[0];
	$Voucher_DisbursementID = $DBTrow_2[1];
	$VoucherNum = $DBTrow_2[2];
	$Voucher_PaymentSeq = $DBTrow_2[3];
	 
	 $Notes = $Notes." "."Voucher not yet posted, ";
	// echo "<br>".$Notes;
	 
	  $query = "update tblISVoucher set VoucherNum = '$trx_ctrl_num', VoucherPostDate = '$Postdate', Notes = '$Notes' where ID  = '$ID'  "; 
	mysqli_query($insightDBLink,$query);
	//echo "<br><br>".$query;
	
	  }
	  
	  // record not exists
	  $sql = "select count(*) from  $database.dbo.apinpchg_all where trx_type = '4091' and amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
		  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count_vv = $DBTrow_2[0];
	  // echo "<br>".$sql;
	  if ($no_count_vv == 0) {
	  
	  
	   
	  $sql = "select * from  btncontrol.dbo.imaphdr where trx_type = '4091' and  doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  //$DBT1_max_id = mssql_query($sql);
	//  echo "<br>".$sql;
	  
	   $result_2 = mssql_query($sql);
  	 // 1 - 2
    for ( $x = 1; $x <=mssql_num_rows($result_2); $x++) {
    $DBTrow_2 = mssql_fetch_row($result_2);

  
    //$Voucher_ID = $DBTrow_2[0];
	//$Voucher_DisbursementID = $DBTrow_2[1];
	//$VoucherNum = $DBTrow_2[2];
	 
	 $Notes = $Notes." "."Voucher not yet imported, ";
	  $query = "update tblISVoucher set Notes = '$Notes' where ID  = '$ID'  "; 
	  mysqli_query($insightDBLink,$query);
	//echo "<br>".$query;
	// echo "<br>".$Notes;
	  }
	  
	   // record not exists
 $sql = "select count(*) from  btncontrol.dbo.imaphdr where trx_type = '4091' and  doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  //$DBT1_max_id = mssql_query($sql);
//echo "<br>".$sql;

		  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count_xx = $DBTrow_2[0];
	 
	 if ( $no_count_xx == 0) {
	 	 $Notes = $Notes." "."Voucher is missing in Epicor, ";
		   $query = "update tblISVoucher set Notes = '$Notes' where ID  = '$ID'  "; 
		   mysqli_query($insightDBLink,$query);
	//echo "<br>".$query;
		// echo "<br>".$Notes;

	 
	 }
	  
	  
	  }
	  
	  
	  } 
	
	
	} //case 1 VoucherAmt <> 0 or null
	
	//echo "<br>Leeds United";
	
	
		
	 //case 2 DMAmt <> 0 or null
	
	 if ( $DMAmt <> 0 || $DMAmt == '') {
	 
	 
 
   
	 
      // record exists
	 $sql = "select trx_ctrl_num, datepart(year, date_posted - 693596), datepart(month, date_posted - 693596), datepart(day, date_posted - 693596) from  $database.dbo.apdmhdr_all where amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	// echo  "<br>".$sql;   
	
	 $result_1 = mssql_query($sql);
  	 // 1 - 2
    for ( $t = 1; $t <=mssql_num_rows($result_1); $t++) {
    $DBTrow_1 = mssql_fetch_row($result_1);

  
    $trx_ctrl_num = $DBTrow_1[0];
	$Postdate_year = $DBTrow_1[1];
	$Postdate_month = $DBTrow_1[2];
	$Postdate_day = $DBTrow_1[3]; 
	$Postdate = $Postdate_year."-".$Postdate_month."-".$Postdate_day;
	
	//$VoucherNum = $DBTrow_1[2];
	//$Voucher_PaymentSeq = $DBTrow_1[3];
	 
	 //$Notes = $Notes." "."Voucher posted, ";
	 $Notes = $Notes." "."DM posted, ";
	 
	// echo "<br>".$Notes." ".$trx_ctrl_num." ".$date_posted;
	 
	 
		 $query = "update tblISVoucher set DMNum = '$trx_ctrl_num', DMPostDate = '$Postdate', Notes = '$Notes' where ID  = '$ID'  "; 
	//echo "<br>".$query;
	mysqli_query($insightDBLink,$query);
	//call header status
	$action = 'update';
    $inv_status = updateInvStatusByInvId($InvoiceID, $InvoiceStatus, 'update', $InvCurrentStep);

		//echo  $inv_status;
	  //$query = "select ID from tblPCActFlow where LevelInd = 'IS' and ReferenceID = '$InvoiceID' and StatusName = 'Fin. Verified'";
	   //echo $query."<br>" ;  
	   //echo "<br>".$query; 
	  
	   //$DBT1_3 = mysqli_query($insightDBLink,$query);
       // $DBTrow_3 = mysqli_fetch_row($DBT1_3);
        //$step_ID = $DBTrow_3[0];
		//$next_step_ID = $step_ID + 1;
		
		//$query = "select StatusName, Sequence from tblPCActFlow where ID = '$next_step_ID'";
		//echo "<br>".$query;  
		 
		 
		 //$DBT1 = mysqli_query($insightDBLink,$query);
        //$DBTrow = mysqli_fetch_row($DBT1);
       // $next_step_statusname = $DBTrow[0];
		//$next_step_sequence = $DBTrow[1];
	   //echo $next_step_statusname." ".$next_step_sequence."<br>" ;  
	 
	 $query = "select ID  from tblISInvLine where InvoiceID  = '$InvoiceID' and LineStatus = 'Fin. Verified' "; 
	 //echo "<br>".$query; 	    
    $result_4 = mysqli_query($insightDBLink,$query);
 
 
    for ( $t = 1; $t <=mysqli_num_rows($result_4); $t++) {
    $DBTrow_4 = mysqli_fetch_row($result_4);
	  $Invoice_Line_ID = $DBTrow_4[0];
	  
	  // $query = "update tblISInvLine set LineStatus = '$next_step_statusname', CurrentStep = '$next_step_sequence'  where ID  = '$Invoice_Line_ID'  "; 
		$query = "update tblISInvLine set  CurrentStep = '12'  where ID  = '$Invoice_Line_ID'  "; 
		
		
		 //echo "<br><br>".$query;  
		
		mysqli_query($insightDBLink,$query);
		
		} 
		
		  //$query = "update tblISInvoice set InvoiceStatus = '$next_step_sequence', CNStatus = '$next_step_sequence', CNCurrentStep = '$next_step_sequence' where ID  = '$InvoiceID'  "; 
		//echo "<br>".$query;   
		//mysqli_query($insightDBLink,$query);
	 } //1 - 2
	 
	 // record not exists
	 $sql = "select count(*) from  $database.dbo.apdmhdr_all where amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count = $DBTrow_2[0];
	 
	// echo "<br>".$sql;   
	 
	  if ($no_count == 0) {
	  
	  $sql = "select * from  $database.dbo.apinpchg_all where trx_type = '4091' and amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	 // $DBT1_max_id = mssql_query($sql);
	 
	// echo "<br>".$sql;
	  
	   $result_2 = mssql_query($sql);
  	 // 1 - 2
    for ( $x = 1; $x <=mssql_num_rows($result_2); $x++) {
    $DBTrow_2 = mssql_fetch_row($result_2);

  
    $Voucher_ID = $DBTrow_2[0];
	$Voucher_DisbursementID = $DBTrow_2[1];
	$VoucherNum = $DBTrow_2[2];
	$Voucher_PaymentSeq = $DBTrow_2[3];
	 
	 $Notes = $Notes." "."DM not yet posted, ";
	// echo "<br>".$Notes;
	 
	  $query = "update tblISVoucher set DMNum = '$trx_ctrl_num', DMPostDate = '$Postdate', Notes = '$Notes' where ID  = '$ID'  "; 
	mysqli_query($insightDBLink,$query);
	//echo "<br><br>".$query;
	
	  }
	  
	  // record not exists
	  $sql = "select count(*) from  $database.dbo.apinpchg_all where trx_type = '4091' and amt_gross = '$VoucherAmt' and doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
		  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count_vv = $DBTrow_2[0];
	//   echo "<br>".$sql;
	  if ($no_count_vv == 0) {
	  
	  
	   
	  $sql = "select * from  btncontrol.dbo.imaphdr where trx_type = '4091' and  doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  //$DBT1_max_id = mssql_query($sql);
	 // echo "<br>".$sql;
	  
	   $result_2 = mssql_query($sql);
  	 // 1 - 2
    for ( $x = 1; $x <=mssql_num_rows($result_2); $x++) {
    $DBTrow_2 = mssql_fetch_row($result_2);

  
    //$Voucher_ID = $DBTrow_2[0];
	//$Voucher_DisbursementID = $DBTrow_2[1];
	//$VoucherNum = $DBTrow_2[2];
	 
	 $Notes = $Notes." "."DM not yet imported, ";
	   $query = "update tblISVoucher set Notes = '$Notes' where ID  = '$ID'  "; 
	   mysqli_query($insightDBLink,$query);
	//echo "<br>".$query;
	 //echo "<br>".$Notes;
	  }
	  
	   // record not exists
 $sql = "select count(*) from  btncontrol.dbo.imaphdr where trx_type = '4091' and  doc_ctrl_num =  '$Insight_doc_ctrl_num' and vendor_code = '$Invoice_VendorCode'";
	  //$DBT1_max_id = mssql_query($sql);
//echo "<br>".$sql;

		  $DBT1_max_id = mssql_query($sql);
     $DBTrow_2 = mssql_fetch_row($DBT1_max_id);
	 $no_count_xx = $DBTrow_2[0];
	 
	 if ( $no_count_xx == 0) {
	 	 $Notes = $Notes." "."DM is missing in Epicor, ";
		   $query = "update tblISVoucher set Notes = '$Notes' where ID  = '$ID'  ";
		   mysqli_query($insightDBLink,$query); 
	//echo "<br>".$query;
		 //echo "<br>".$Notes;

	 
	 }
	  
	  
	  }
	  
	  
	  } 
	
	
	} //case 1 VoucherAmt <> 0 or null
	
	//echo "<br>Liverpool<br><br><br><br>";
	
	
	} //1



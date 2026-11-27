<?php 
#file holder Joseph IT 18261


include_once(getenv("INSIGHT_CONFIG"));
include("functions.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$file_name = $_GET["file_name"] ?? $_POST["file_name"] ?? "";
$format = $_GET["format"] ?? $_POST["format"] ?? "";

	global $PHP_AUTH_USER;

	$now=date("Y-m-d H:i:s");







// posted
if ($Act =='edit' && $textfield == 100) { 

$row = 1;

$file_name = addslashes(strip_tags($_POST["file_name"]));
 $file_name = "/inv_sttl_file/".$file_name;

 
//11
if (($handle = fopen("$file_name", "r")) !== FALSE) {

//12
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $num = count($data);
        $row++;
		
		//13
$Invoice_database = "";
$dis_no = "";
$isid = "";
$pay_code = "";
$error = "";
        for ($c=0; $c < $num; $c++) {
           
		   //1 field
		    if ($c == 2) {
			$Invoice_database =  substr($data[$c], 0, 3);
	 $dis_no = substr($data[$c], 3);

			} //1 field

		if ($Invoice_database != '') { 
		$SQL_co = "select CoName, SignedCo from tblCo_Entities where Active=1 and CoCode = '$Invoice_database' ";
		$DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
		$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
		$CoName  = $DBTrow_signedco[0];  
		$SignedCo  = $DBTrow_signedco[1];  
		$branch  = $DBTrow_signedco[1];  

			   if ( $branch != '') {
			   $branch = " - ".$branch;
			   }
			   
$Invoice_SignedCo = $CoName;			

}
			
			
			
			
        }// each line data

$SQL_payment_0 = "SELECT VoucherNum FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' AND Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_payment_0 = mysqli_query($insightDBLink,$SQL_payment_0);
$DBTrow_payment_0 = mysqli_fetch_row($DBT1_payment_0);
$voucher_num_0 = $DBTrow_payment_0[0];

$sql_voucher = "SELECT InvoiceID FROM tblISVoucher V, tblISInvoice I WHERE V.InvoiceID = I.ID AND V.VoucherNum = '$voucher_num_0' AND I.SignedCo = $SignedCo";
$DBT1_voucher = mysqli_query($insightDBLink,$sql_voucher);
$DBTrow_voucher = mysqli_fetch_row($DBT1_voucher);
$isid = $DBTrow_voucher[0];

if ($isid != '' && $isid > 0) {

$SQL_pay_code = "SELECT PaymentCode FROM tblISInvoice WHERE ID = $isid";
$DBT1_pay_code = mysqli_query($insightDBLink,$SQL_pay_code);
$DBTrow_pay_code  = mysqli_fetch_row($DBT1_pay_code);
$pay_code = $DBTrow_pay_code[0];
		
		
		  if ($dis_no != '' && $error != 'yes') {

$SQL_disbursement = "SELECT ID FROM tblISDisbursement WHERE DisbNum = '$dis_no' AND SignedCo = $SignedCo";
$DBT1_disbursement = mysqli_query($insightDBLink,$SQL_disbursement);
$DBTrow_disbursement  = mysqli_fetch_row($DBT1_disbursement);
$disbursement_id = $DBTrow_disbursement[0];
if ($disbursement_id == '') {

		 $SQL_co = "select max(ID) from tblISDisbursement";
	  $DBT1_max = mysqli_query($insightDBLink,$SQL_co);
      $DBTrow_max  = mysqli_fetch_row($DBT1_max);
        $tblISDisbursement_max_ID = $DBTrow_max[0];  
		  $tblISDisbursement_max_ID =  $tblISDisbursement_max_ID + 1; 
		  
		  $payment_ref = $data[11]." ".$data[12];
		  
		  $bank_ref = $data[9]."-".$data[1]."-".$data[3];
		  
		  $pos = strpos($data[4], '/');
		  $last_pos = strpos(substr($data[4], $pos + 1), '/');
		  $payment_date = substr(strrchr($data[4], '/'), 1)."-".substr($data[4], $pos + 1, $last_pos)."-".substr($data[4], 0, $pos);
		  
		$sql_insert = "insert into tblISDisbursement (ID, SignedCo, DisbNum, PaymentMethod, Currency, Amount, PaymentReference,
        CreateUser, CreateDate, BankReference, PaymentDate, LastUpdUser, LastUpdDate) values ('$tblISDisbursement_max_ID', '$SignedCo', '$dis_no', '$pay_code', '$data[6]',
       '$data[7]', '$payment_ref', '$PHP_AUTH_USER', '$now', '$bank_ref', '$payment_date', '$PHP_AUTH_USER', '$now')";

      mysqli_query($insightDBLink,$sql_insert);
$disbursement_id = $tblISDisbursement_max_ID;
}
else {
	$payment_ref = $data[11]." ".$data[12];
	$bank_ref = $data[9]."-".$data[1]."-".$data[3];
	$pos = strpos($data[4], '/');
	$last_pos = strpos(substr($data[4], $pos + 1), '/');
	$payment_date = substr(strrchr($data[4], '/'), 1)."-".substr($data[4], $pos + 1, $last_pos)."-".substr($data[4], 0, $pos);
	$sql_update = "UPDATE tblISDisbursement SET PaymentMethod = '$pay_code', PaymentReference = '$payment_ref', BankReference = '$bank_ref', PaymentDate = '$payment_date', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate = '$now' WHERE ID = $disbursement_id";
	mysqli_query($insightDBLink,$sql_update);
}

	  //insert tblISPayment

$pay_amount_1 = "";
$voucher_num_1 = "";
$disb_amount_1 = "";
$voucher_amount_1 = "";
$SQL_payment_1 = "SELECT PaymentAmt, VoucherNum, PaymentTotal FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' AND Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_payment_1 = mysqli_query($insightDBLink,$SQL_payment_1);
while ($DBTrow_payment_1 = mysqli_fetch_row($DBT1_payment_1)) {
	$pay_amount_1 = $DBTrow_payment_1[0];
	$voucher_num_1 = $DBTrow_payment_1[1];
	$disb_amount_1 = $DBTrow_payment_1[2];

	     $sql_1 = "select ID, InvoiceID, DisbursementID, IFNULL(VoucherAmt,0) - IFNULL(DMAmt,0) from  tblISVoucher where VoucherNum  = '$voucher_num_1' and InvoiceID = '$isid'";

	 $DBT1_max_id = mysqli_query($insightDBLink,$sql_1);
     $DBTrow_12 = mysqli_fetch_row($DBT1_max_id);
	 $Voucher_ID_1 = $DBTrow_12[0];
	 $InvoiceID_1 = $DBTrow_12[1];
	 $DisbursementID_1 = $DBTrow_12[2];
	 $voucher_amount_1 = $DBTrow_12[3];

	//aa
	 if ($Voucher_ID_1 == '') {
	
	
	 
	    $SQL_co = "select CoName, SignedCo from tblCo_Entities where Active=1 and CoCode = '$Invoice_database' ";
  $DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
 $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
  $CoName  = $DBTrow_signedco[0];  
    $SignedCo  = $DBTrow_signedco[1];  

          $SQL_co = "SELECT i.ID, i.InvoiceStatus, i.InvCurrentStep, i.NextPaymentSeq FROM tblISInvoice i, tblISVoucher v
             WHERE i.ID = v.InvoiceID and v.VoucherNum = '$voucher_num_1' and i.SignedCo = '$SignedCo'";

	  $DBT1 = mysqli_query($insightDBLink,$SQL_co);
      $DBTrow  = mysqli_fetch_row($DBT1);
      $IS_ID = $DBTrow[0];
	  $IS_InvoiceStatus = $DBTrow[1];
	  $IS_InvCurrentStep = $DBTrow[2];
	  $IS_NextPaymentSeq = $DBTrow[3];

	     $sql_1 = "select ID, InvoiceID, DisbursementID, IFNULL(VoucherAmt,0) - IFNULL(DMAmt,0) from  tblISVoucher where VoucherNum  = '$voucher_num_1' and InvoiceID = '$IS_ID'";

	 $DBT1_max_id = mysqli_query($insightDBLink,$sql_1);
     $DBTrow_12 = mysqli_fetch_row($DBT1_max_id);
	 $Voucher_ID_1 = $DBTrow_12[0];
	 $InvoiceID_1 = $DBTrow_12[1];
	 $DisbursementID_1 = $DBTrow_12[2];
	 $voucher_amount_1 = $DBTrow_12[3];
	 
	 
	 }//aa

$SQL_existing_payment = "SELECT COUNT(*) FROM tblISPayment WHERE DisbursementID = '$disbursement_id' AND VoucherID = '$Voucher_ID_1' AND ROUND(DisbAmount,2) = ROUND($pay_amount_1,2)";
////$SQL_existing_payment = "SELECT COUNT(*) FROM tblISPayment WHERE DisbursementID = '$disbursement_id' AND VoucherID = '$Voucher_ID_1'";
$DBT1_existing_payment = mysqli_query($insightDBLink,$SQL_existing_payment);
$DBTrow_existing_payment = mysqli_fetch_row($DBT1_existing_payment);
$existing_payment_count = $DBTrow_existing_payment[0];
$action = '';
if ($existing_payment_count == 0) {

	   //insert tblISPayment
////$sql_insert_payment = "insert into tblISPayment (DisbursementID, DisbAmount, VoucherID, VoucherAmount, CreateUser, CreateDate,
////        LastUpdUser, LastUpdDate) values ('$disbursement_id', '$pay_amount_1', '$Voucher_ID_1', '$voucher_amount_1', '$PHP_AUTH_USER',
////       '$now', '$PHP_AUTH_USER', '$now')";
$sql_insert_payment = "insert into tblISPayment (DisbursementID, DisbAmount, VoucherID, VoucherAmount, CreateUser, CreateDate,
        LastUpdUser, LastUpdDate) values ('$disbursement_id', '$pay_amount_1', '$Voucher_ID_1', '$pay_amount_1', '$PHP_AUTH_USER',
       '$now', '$PHP_AUTH_USER', '$now')";
      mysqli_query($insightDBLink,$sql_insert_payment);
	  
	  $sql = "update  tblISVoucher set Notes = 'Processed' where ID = '$Voucher_ID_1'  ";

	 mysqli_query($insightDBLink,$sql);
	 
	 
	 //insert event log
	   $Description = "Imported disbursement ".$dis_no; 
	       
	$eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$InvoiceID_1."', ".
		  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='STATUS', ".
		  "Action='".$action."', Description='".$Description."' ";

	mysqli_query($insightDBLink,$eventSql);

}
else {
	//insert event log
	$Description = "Updated disbursement ".$dis_no; 
	$eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$InvoiceID_1."', ".
			"LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='STATUS', ".
    "Action='".$action."', Description='".$Description."' ";
	mysqli_query($insightDBLink,$eventSql);
}

	 } //qq

echo "Import Payment Reference Completed for Disb. No ".$dis_no."(".$Invoice_database.")!<br><br>";
} //13

} // $isid != '' && $isid > 0
else
	echo "Disb. No ".$dis_no."(".$Invoice_database.") Skipped!<br><br>";

    } //next line data //12
    fclose($handle);
	
	} //11

exit;

} //echo $Act;

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
}
.style1 {font-weight: bold}
.style2 {
	color: #FF0000;
	font-weight: bold;
}
-->
</style>

<script>

function openWin(urlStr,w,h){
    gameWin=window.open(urlStr,"good","width="+w+",height="+h+",scrollbars=yes,status=yes")
}


</script>

<script>


function save(){

this.document.InputForm.textfield.value = '';
this.document.InputForm.submit();

}


function save1(){

this.document.InputForm.textfield.value = 100;
this.document.InputForm.submit();


}




</script>




</head>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


<form action='' method='post' name='InputForm'>
	<input type="hidden" name="Act" value="edit">
	<input type="hidden" name="textfield">
	<input type="hidden" name="file_name" value="<?php  echo addslashes(strip_tags($file_name)); ?>">
  <TABLE width="1500"  border=0 cellpadding="0" cellspacing="1" class=table >

 <TR  >
   <TD colspan="3" align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD align=left  valing="top">&nbsp;</TD>
   <TD align=left  valing="top">&nbsp;</TD>
   <TD align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
 </TR>
 <TR class='THeader'>
   
	<TD width="98" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Signed Co </strong> </font></div>
					
    </TD>
    <TD width="99" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Disb. No </strong> </font></div></TD>
	<TD width="90"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Bank Reference </strong> </font></div></TD>
	
     <TD width="117"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Reference </strong> </font></div></TD>
    
	<TD width="98"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Method </strong> </font></div></TD>
   
    <TD width="109"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Vendor </strong> </font></div></TD>
    <TD width="85" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Pay-to </strong> </font></div></TD>
    <TD width="75" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Voucher No </strong> </font></div></TD>
    <TD width="53" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>IS ID </strong> </font></div></TD>
    <TD width="53"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Currency</strong> </font></div></TD>
   <TD width="37"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Disb. Amount </strong> </font></div></TD>
   
    <TD width="60"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Apply Currency</strong> </font></div></TD>
<TD width="57"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Apply Amount</strong> </font></div></TD>
<TD width="454"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Remarks</strong> </font></div></TD>

</TR>


<?php 







$now=date("Y-m-d H:i:s");

session_start();
   
include_once(getenv("INSIGHT_CONFIG"));

	global $PHP_AUTH_USER;
	global $message;

 $now=date("Y-m-d H:i:s");
    
 $file_name = addslashes(strip_tags($_GET["file_name"]));
 $file_name = "/inv_sttl_file/".$file_name;

$row = 1;

 $message_count = 0;
 $data_row = 0;

		$unposted_counter = 0;
		$unposted_message_count = 0;
		
		$total_no_disb = 0;
		$total_amount_disb = 0;
		
//2nd read file unposted
if (($handle = fopen("$file_name", "r")) !== FALSE) {
    $a = 1;
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $num = count($data);

        $row++;

		$a = $a + 1;
		
		$message = '';  
$Invoice_database = "";
        for ($c=0; $c < $num; $c++) {
          
		   //1 field
		    if ($c == 2) {
			$Invoice_database =  substr($data[$c], 0, 3);

	if ($Invoice_database != '') { 
   $SQL_co = "select CoName, SignedCo from tblCo_Entities where Active=1 and CoCode = '$Invoice_database' ";
  $DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
 $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
  $CoName  = $DBTrow_signedco[0];  
    $SignedCo  = $DBTrow_signedco[1];  
			   $branch  = $DBTrow_signedco[1];  
			   if ( $branch != '') {
			   $branch = " - ".$branch;
			   }
			   
$Invoice_SignedCo = $CoName;			

}

	 $dis_no = substr($data[$c], 3);

$SQL_count_1 = "SELECT COUNT(*) FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' and Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_count_1 = mysqli_query($insightDBLink,$SQL_count_1);
$DBTrow_count_1 = mysqli_fetch_row( $DBT1_count_1);
$dis_no_count_1 = $DBTrow_count_1[0];  

	  //if unposed, then process in posted coding 
	 if ($dis_no_count_1 < 1){
	 $message = '<span class=style2><b>Error: Disb not found in IS</b></span>';
	 $message_count = $message_count  + 1;
	 $unposted_counter = 1;
	 }
/*
$SQL_vendor_1 = "SELECT VendorCode FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' and Company = '$Invoice_database' ";
$DBT1_vendor_1 = mysqli_query($insightDBLink,$SQL_vendor_1);
$DBTrow_vendor_1 = mysqli_fetch_row( $DBT1_vendor_1);
$vendor_code_1 = $DBTrow_vendor_1[0];  

	  if ($dis_no != '' & $vendor_code_1 != '') {
	  $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$vendor_code_1' ";
      $DBT1 = mysqli_query($insightDBLink,$SQL_co);
      $DBTrow  = mysqli_fetch_row($DBT1);
      $co_name = $DBTrow[0];
	  $vendor_code_1  = $co_name;

	 if ($vendor_code_1 == '' && $dis_no != ''){
	 if ($message == ''){
	 $message = '<span class=style2><b>Error: Disb. Vendor not match with voucher & IS</b></span>';
	 }
	 $message_count = $message_count  + 1;
	 $unposted_counter = 1;
	 }
	 }
*/
			} 

			if ($c == 4)  {
			$pos = strpos($data[4], '/');
			$last_pos = strpos(substr($data[4], $pos + 1), '/');
			$payment_ref = substr(strrchr($data[4], '/'), 1)."-".substr($data[4], $pos + 1, $last_pos)."-".substr($data[4], 0, $pos);
			}
			//}
			
			if ($c == 6 && $dis_no != '') {

$SQL_currency_1 = "SELECT PaymentCurrencyCode FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' and Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_currency_1 = mysqli_query($insightDBLink,$SQL_currency_1);
$DBTrow_currency_1 = mysqli_fetch_row( $DBT1_currency_1);
$currency_code_1 = $DBTrow_currency_1[0];  

			if (($currency_code_1 == $data[$c])   ){
			} else {
				if ($message == '') {
			$message = '<span class=style2><b>Error: Disb currency not match with imported record</b></span>';
				}
			  $message_count = $message_count  + 1;
			  $unposted_counter = 1;
			}

			}
			
			if ($c == 7 && $dis_no != '' ) {

$SQL_payment_total_1 = "SELECT PaymentTotal FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' and Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_payment_total_1 = mysqli_query($insightDBLink,$SQL_payment_total_1);
$DBTrow_payment_total_1 = mysqli_fetch_row( $DBT1_payment_total_1);
$payment_total_1 = $DBTrow_payment_total_1[0];  

			if (round($payment_total_1, 0) == round($data[$c], 0) ){
			} else {
				if ($message == '') {
			$message = '<span class=style2><b>Error Disb amount not match with imported record '.$payment_total_1.' - '.$data[$c].'</b></span>';
				}
			$message_count = $message_count  + 1;
			 $unposted_counter = 1;
			}
			}

        }// each line data
		
		
	if ( $dis_no != '' &  ($message == ''  || $unposted_counter == 1)) {	
	
	  $bank_ref = $data[9]."-".$data[1]."-".$data[3];

	$pay_ref = $data[11]." ".$data[12];
	 $data_row =   $data_row + 1;

	if ($message != '')
	{
	$unposted_message_count = $unposted_message_count + 1;
	 }

	    $total_no_disb = $total_no_disb + 1;
		$total_amount_disb = $total_amount_disb + $data[7] ;
	
		?>
	<tr class=<?php  echo $format?> align='right'>
	<td >&nbsp;<?php  echo $Invoice_SignedCo?></td>
<td >&nbsp;<?php  echo $dis_no?></td>
<td >&nbsp;<?php  echo  $bank_ref?></td>
<td >&nbsp;<?php  echo  $pay_ref?></td>
<td >&nbsp;<?php  echo  $payment_code ?? '' ?></td>
<td >&nbsp;</td>
<td >&nbsp;<?php  echo  $VendorCode ?? '' ?></td>
<td >&nbsp;<?php  echo  $pay_to_code ?? '' ?></td>
<td >&nbsp;</td>
<td >&nbsp;<?php  echo  $data[6] ?></td>
<td ><div align="right"><?php  echo  number_format($data[7], 2)?></div></td>
		<td >&nbsp;</td>
		<td >&nbsp;</td>
	    <td >&nbsp;<?php  echo  trim($message)?></td>
	
    </tr>
	
	
	
<?php 

$voucher_num_2 = "";
$disb_amount_2 = "";
$curr_code_2 = "";
$payment_amt_2 = "";
$SQL_payment_2 = "SELECT VoucherNum, InvoiceAmt, PaymentCurrencyCode, PaymentAmt FROM tblEpicorISPayment INNER JOIN (SELECT Company, PaymentNum, VoucherNum, MAX(UpdatedDate) AS UpdatedDate FROM tblEpicorISPayment WHERE PaymentNum = '$dis_no' AND Company = '$Invoice_database' GROUP BY Company, PaymentNum, VoucherNum) AS M USING (Company, PaymentNum, VoucherNum, UpdatedDate)";
$DBT1_payment_2 = mysqli_query($insightDBLink,$SQL_payment_2);
while ($DBTrow_payment_2 = mysqli_fetch_row($DBT1_payment_2)) {
	$voucher_num_2 = $DBTrow_payment_2[0];
	$disb_amount_2 = $DBTrow_payment_2[1];
	$curr_code_2 = $DBTrow_payment_2[2];
	$payment_amt_2 = $DBTrow_payment_2[3];
	
	$posted_voucher_message = '';

	     $sql = "select ID from  tblISVoucher where VoucherNum  = '$voucher_num_2' ";
	  
	 $DBT1_max_id = mysqli_query($insightDBLink,$sql);
     $DBTrow_12 = mysqli_fetch_row($DBT1_max_id);
	 $voucher_id = $DBTrow_12[0];
   
     if ($voucher_id == '') {
	 
	 $posted_voucher_message = 'Warning: Non-IS voucher';
	 }
	 
	 
	  $IS_ID = '';
	  $IS_ID_1 = '';

	  if (strlen($IS_ID) == 1) { $Prev = "IS0000000"; }
	if (strlen($IS_ID) == 2) { $Prev = "IS000000"; }
	if (strlen($IS_ID) == 3) { $Prev = "IS00000"; }
	if (strlen($IS_ID) == 4) { $Prev = "IS0000"; }
	if (strlen($IS_ID) == 5) { $Prev = "IS000"; }
	if (strlen($IS_ID) == 6) { $Prev = "IS00"; }
	if (strlen($IS_ID) == 7) { $Prev = "IS0"; }
	if (strlen($IS_ID) == 8) { $Prev = "IS"; }
	if ($IS_ID != '') {
	$IS_ID_1 = $Prev.$IS_ID;
	}

	echo  "<tr ><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>".$voucher_num_2."</td><td>".$IS_ID_1."</td><td></td><td></td><td>".$curr_code_2."</td><td><div align=right> ".number_format($payment_amt_2, 2)."</div></td><td>".$posted_voucher_message."</td></tr>";  
	
	  
	  }

echo "<tr><td colspan=14><hr></td></tr>";

		}

    } //next line data
    fclose($handle);
} //close file

 echo  "<tr><td colspan=5><b>Total No. of Disbursement : ".$total_no_disb."</td></tr>";
 echo  "<tr><td colspan=5><b>Total Amount of Disbursement : ".number_format($total_amount_disb, 2)."</td></tr>";

?>
	  <Tr class="TContent"> 
      <td colspan="14" align="center">
	
       <?php  if ($unposted_message_count == 0) { ?> 
       <input type=button  value="Confirm Import" onClick='javascript:save1();'>
       <?php  } ?>
       <input type='button' value='Back' onClick="javascript:history.go(-1);" class='W100'>        
</td>
    </tr>
  

	
	
	
  </table>
</form>

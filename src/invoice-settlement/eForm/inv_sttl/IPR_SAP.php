<?php 

// File holder Ken @ 15 Oct 2014 Task# 24892

include_once(getenv("INSIGHT_CONFIG"));
include("functions.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$file_name = $_GET["file_name"] ?? $_POST["file_name"] ?? "";

global $webhynet_email;
global $intranet_naming;
global $PHP_AUTH_USER;
global $BDM_FullName;
global $server_path;
global $database;
$FromTitle="$intranet_naming System";
$headers=$webhynet_email;

//$link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);

$now=date("Y-m-d H:i:s");

$error=0;
//$isSAP='no';

// posted
//if ($Act =='edit' && $textfield == 100) { 
if ($Act == 'edit') {     

    $row = 1;

    $file_name = $_POST["file_name"];
     //echo $file_name;
    $file_name = "/inv_sttl_file/".$file_name;


    //11
    if (($handle = fopen("$file_name", "r")) !== FALSE) {

    //12
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $num = count($data);
            //echo $num."vv<br>";
            //echo "<p> $num fields in line $row: <br /></p>\n";
            //echo "Chelsea";
            
            if ($row == 1) {
                $row++;
                continue;
            }
            
            $isFullySettle = 'no';

/*            
0 IS No.
1 Disb No.
2 Payment Method
3 Bank Ref.
4 Disb. Currency
5 Disb. Amount
6 Payment Ref.
7 Payment Date (DD/MM/YYYY)
8 Settle Amount
9 Voucher No.
10 Voucher Settle Amount
11 Voucher Amount
12 Voucher Posted Date (DD/MM/YYYY) 


*/            

            $IS_ID = substr($data[0], 2);

            $SQL = "SELECT SignedCo, NextPaymentSeq, InvCurrentStep, InvoiceStatus FROM tblISInvoice WHERE ID = " . $IS_ID;

            $result = mysqli_query($insightDBLink,$SQL);
            $resRow = mysqli_fetch_row($result);
            $ISSignedCo = $resRow[0];
            $ISNextPaymentSeq = $resRow[1];
            $ISInvCurrentStep = $resRow[2];
            $ISInvoiceStatus = $resRow[3];

            $SQL_co = "select CoName, SignedCo, CoCode from tblCo_Entities where Active=1 and SignedCo = '$ISSignedCo' ";
            $DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
            $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
            $CoName  = $DBTrow_signedco[0];  
            $SignedCo  = $DBTrow_signedco[1];  
            $CoCode  = $DBTrow_signedco[2];  

            $Invoice_SignedCo = $CoName;			
            //echo "<br>".$SQL_co;

            

            $disbNo = $data[1];
            $payment_code = $data[2];
            $bank_ref = $data[3];
            $disbCurrency = $data[4];
            $disbAmt = $data[5];
            $payment_ref = $data[6];

            $pos = strpos($data[7], '/');
            $last_pos = strpos(substr($data[7], $pos + 1), '/');
            $payment_date = substr(strrchr($data[7], '/'), 1)."-".substr($data[7], $pos + 1, $last_pos)."-".substr($data[7], 0, $pos);

            $settleAmt = $data[8];
            $voucherNo = $data[9];
            $voucherSettleAmt = $data[10];
            $voucherAmt = $data[11];

            $pos = strpos($data[12], '/');
            $last_pos = strpos(substr($data[12], $pos + 1), '/');
            $voucherPostDate = substr(strrchr($data[12], '/'), 1)."-".substr($data[12], $pos + 1, $last_pos)."-".substr($data[12], 0, $pos);

            $isExistDisb = 'no';
            
            $SQL_co = "select ID from tblISDisbursement where DisbNum = '" . $disbNo . "'";
            $DBT1_max = mysqli_query($insightDBLink,$SQL_co);
            $DBTrow_max  = mysqli_fetch_row($DBT1_max);
            $tblISDisbursement_max_ID = $DBTrow_max[0];  

            
            if ($tblISDisbursement_max_ID == '') {
            
                $SQL_co = "select max(ID) from tblISDisbursement";
                // echo $SQL_co."<br>";
                $DBT1_max = mysqli_query($insightDBLink,$SQL_co);
                $DBTrow_max  = mysqli_fetch_row($DBT1_max);
                $tblISDisbursement_max_ID = $DBTrow_max[0];  
                $tblISDisbursement_max_ID =  $tblISDisbursement_max_ID + 1; 
                
            } else {
                $isExistDisb = 'yes';
            }
            
            //Insert Disbursement

            if ($isExistDisb == 'yes') {
                $SQL  = "update tblISDisbursement set SignedCo='$SignedCo', DisbNum='$disbNo', PaymentMethod='$payment_code', Currency='$disbCurrency', ";
                $SQL .= "Amount='$disbAmt', PaymentReference='$payment_ref', BankReference='$bank_ref', PaymentDate='$payment_date', LastUpdUser='$PHP_AUTH_USER', LastUpdDate='$now' ";
                $SQL .= "where ID = " . $tblISDisbursement_max_ID;
            } else {
                $SQL = "insert into tblISDisbursement (ID, SignedCo, DisbNum, PaymentMethod, Currency, Amount, PaymentReference,
                CreateUser, CreateDate, BankReference, PaymentDate, LastUpdUser, LastUpdDate) values ('$tblISDisbursement_max_ID', '$SignedCo', '$disbNo', '$payment_code', '$disbCurrency',
                '$disbAmt', '$payment_ref', '$PHP_AUTH_USER', '$now', '$bank_ref', '$payment_date', '$PHP_AUTH_USER', '$now')";
                // echo "<br>".$sql_insert."<br>";
                //echo $data[4];
            }
            
            //echo $SQL;
            mysqli_query($insightDBLink,$SQL);
                
            $SQL = "select ID, VoucherAmt from tblISVoucher where InvoiceID = '" . $IS_ID . "' and PaymentSeq = '$ISNextPaymentSeq'";
            $vRow = mysqli_query($insightDBLink,$SQL);
            $vResult  = mysqli_fetch_row($vRow);
            $DBVoucherID = $vResult[0];  
            $DBVoucherAmt = $vResult[1];  

            //echo $SQL;
            
            /*
            $vDiff = $voucherAmt - $DBVoucherAmt;

            if ($vDiff > 0.01 || $vDiff < -0.01) {
                $message .= 'Warning !! Vouucher amount is not matched with exiting record.<br>';
                $error++;
            }
              
             */
            
            if ($DBVoucherID != '') {
                $SQL  = "update tblISVoucher set Notes = 'Processed', VoucherAmt = $DBVoucherAmt, PaymentCode = '$payment_code', VoucherNum = '$voucherNo', ";
                $SQL .= "DisbursementID = $tblISDisbursement_max_ID, ApplyDate = '$now', VoucherPostDate = '$voucherPostDate', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate = '$now' ";
                $SQL .= "where ID = '$DBVoucherID'";
                
                //echo $SQL;
                
                
                mysqli_query($insightDBLink,$SQL);            
            }
                
/*            
            $SQL_co = "select max(ID) from tblISVoucher";
            // echo $SQL_co."<br>";
            $DBT1_max = mysqli_query($insightDBLink,$SQL_co);
            $DBTrow_max  = mysqli_fetch_row($DBT1_max);
            $tblISVoucher_max_ID = $DBTrow_max[0];  
            $tblISVoucher_max_ID =  $tblISVoucher_max_ID + 1; 

            //Insert Voucher
            $sql_insert = "insert into tblISVoucher(ID, PaytoCode,InvoiceID,PaymentSeq,PaymentCode,VoucherNum,DMNum,DisbursementID,ApplyDate,VoucherAmt,DMAmt,VoucherPostDate,DMPostDate,Notes,DMStatus,CreateUser,CreateDate,LastUpdUser,LastUpdDate) 
            values ($tblISVoucher_max_ID,'','$IS_ID',$NextPaymentSeq,'$payment_code','$voucherNo',null,$tblISDisbursement_max_ID,'$now',$voucherAmt,null,'$voucherPostDate',null,'Processed','','$PHP_AUTH_USER','$now','$PHP_AUTH_USER','$now');";

            mysqli_query($insightDBLink,$sql_insert);
                
            $sql = "update tblISVoucher set Notes = 'Processed' where ID = '$tblISVoucher_max_ID'  ";
            //echo $sql."<br>";
            mysqli_query($insightDBLink,$sql);            
*/
            
            //insert tblISPayment
            $sql_insert_payment = "insert into tblISPayment (DisbursementID, DisbAmount, VoucherID, VoucherAmount, CreateUser, CreateDate,
            LastUpdUser, LastUpdDate) values ('$tblISDisbursement_max_ID', '$settleAmt', '$DBVoucherID', '$voucherSettleAmt', '$PHP_AUTH_USER',
            '$now', '$PHP_AUTH_USER', '$now')";
            //echo "<br>".$sql_insert_payment."<br>";
            mysqli_query($insightDBLink,$sql_insert_payment);

            
            //update IS Line Status
            $SQL  = "";
            $SQL  = "UPDATE tblISInvLine "; 
            $SQL .= "  set CurrentStep = case "; 
            $SQL .= "    when DisputeAmount > 0 then 4 ";
            $SQL .= "    else 13 ";
            $SQL .= "  end, "; 
            $SQL .= "  LineStatus = case "; 
            $SQL .= "    when DisputeAmount > 0 then 'Disputed' ";
            $SQL .= "    else '' ";
            $SQL .= "  end "; 
            $SQL .= "where ";
            $SQL .= "InvoiceID = " . $IS_ID;
            
            if ($IS_ID != '') {
                mysqli_query($insightDBLink,$SQL);            
            }

            
            // Check Fully Settle the Invoice amount
            $SQL  = "";
            $SQL .= "Select p.VoucherAmount, v.VoucherAmt, v.DMAmt from tblISVoucher v ";
            $SQL .= "inner join tblISPayment p on p.VoucherID = v.ID ";
            $SQL .= "Where v.InvoiceID = $IS_ID and v.PaymentSeq = $ISNextPaymentSeq ";
            $SQL .= "Group by v.ID ";
            $SQL .= "Having sum(p.VoucherAmount) >= v.VoucherAmt - v.DMAmt - 0.01 ";
                    
            $vRow = mysqli_query($insightDBLink,$SQL);
            $vResult  = mysqli_fetch_row($vRow);
            
            if($vResult[0]) {
                $isFullySettle = 'yes';
            
/*            
            $sql = "update tblISInvoice set InvCurrentStep = 13, InvoiceStatus = 'Processed', LastUpdUser = '$PHP_AUTH_USER' , LastUpdDate = '$now' where ID = " . $IS_ID;
            //echo $sql."<br>";
            mysqli_query($insightDBLink,$sql);            
*/
            
                $inv_status = updateInvStatusByInvId($IS_ID, $ISInvoiceStatus, "Import", $ISInvCurrentStep);
                if ($inv_status) {
                    //update NextPaymentSeq
                    $ISNextPaymentSeq = $ISNextPaymentSeq + 1;
                    $query = "update tblISInvoice set NextPaymentSeq = '$ISNextPaymentSeq' where ID  = '$IS_ID'  "; 
                    //echo  "<br>".$query."<br>";
                    mysqli_query($insightDBLink,$query);                 

                }
            }
            
            $SQL = "select InvoiceStatus from tblISInvoice where id = " . $IS_ID;
            $vRow = mysqli_query($insightDBLink,$SQL);
            $vResult  = mysqli_fetch_row($vRow);
            $ISStatus = $vResult[0];  

            
            //insert event log
            $Description = "Imported by Import Reference Function (SAP) with Disbursement No.: ". $disbNo . " & Voucher No.: " . $voucherNo; 

            $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$IS_ID."', ".
            "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='MISC', ".
            "Action='".$action."', Description='".$Description."' ";
            //echo $eventSql;
            mysqli_query($insightDBLink,$eventSql);

            /*
            //insert event log
            $Description = "Status changed to ".$ISStatus." by Import Reference Function (SAP)."; 

            $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$IS_ID."', ".
            "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='MISC', ".
            "Action='".$action."', Description='".$Description."' ";
            //echo $eventSql;
            mysqli_query($insightDBLink,$eventSql);
            */

        }
        echo "Import Payment Reference Completed!<br><br>";
    }
    fclose($handle);

    exit;
}


//echo $Act;    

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

//this.document.InputForm.textfield.value = 100;
this.document.InputForm.submit();


}




</script>




</head>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


<form action='' method='post' name='InputForm'>
	<input type="hidden" name="Act" value="edit">
	<input type="hidden" name="file_name" value="<?php  echo $file_name ?>">
  <TABLE width="1500"  border=0 cellpadding="0" cellspacing="1" class=table >

 <TR>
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
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
   <TD  align=left  valing="top">&nbsp;</TD>
 </TR>
 
 <TR class='THeader'>
    <TD width="6%" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>IS No.</strong> </font></div></TD>
    <TD width="7%" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>SignedCo</strong> </font></div></TD>
    <TD width="7%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Disb No.</strong> </font></div></TD>
    <TD width="7%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Method</strong> </font></div></TD>
    <TD width="6%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Bank Reference</strong> </font></div></TD>
    <TD width="6%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Disb. Currency</strong> </font></div></TD>
    <TD width="5%" align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Disb. Amount</strong> </font></div></TD>
    <TD width="5%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Reference</strong> </font></div></TD>
    <TD width="5%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Date</strong> </font></div></TD>
    <TD width="6%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Settle Amount</strong> </font></div></TD>
    <TD width="6%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Voucher No.</strong> </font></div></TD>
    <TD width="5%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Voucher Settle Amount</strong> </font></div></TD>    
    <TD width="5%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Voucher Amount</strong> </font></div></TD>
    <TD width="6%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Voucher Posted Date</strong> </font></div></TD>

    <TD width="24%"  align=left  valing="top"><div align="center" class="style1"><font size='1'><strong>Remarks</strong> </font></div></TD>

</TR>

<?php 

$now=date("Y-m-d H:i:s");

session_start();
   
include_once(getenv("INSIGHT_CONFIG"));
//include($insight_phpInc_path . "/encrypt.inc.php");
//include($insight_phpInc_path . "/auth.inc.php");
//include($insight_phpInc_path . "/function.inc.php");
//include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");

	
	
// include('cost_item_email.inc.php');

global $webhynet_email;
global $intranet_naming;
global $PHP_AUTH_USER;
global $BDM_FullName;
global $server_path;
global $database;
global $message;
$FromTitle="$intranet_naming System";
$headers=$webhynet_email;
 
//$link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);

$file_name = $_GET["file_name"];
//echo $file_name;
$file_name = "/inv_sttl_file/".$file_name;

$row = 1;

$message_count = 0;
$data_row = 0;

$SignedCo = '';


if (($handle_1 = fopen("$file_name", "r")) !== FALSE) {
    
    while (($data = fgetcsv($handle_1, 1000, ",")) !== FALSE) {
        
        $num = count($data);
            
        if ($row == 1) { // skip header
            $row++;
            continue;
        }

        $message = '';  
        $error = 0;

        $fullISID = $data[0];
        $IS_ID = substr($data[0], 2);

        $SQL = "SELECT ID,SignedCo,InvCurrentStep FROM tblISInvoice WHERE ID = " . $IS_ID;

        $result = mysqli_query($insightDBLink,$SQL);
        $resRow = mysqli_fetch_row($result);
        $DBISID = $resRow[0];
        $ISSignedCo = $resRow[1];
        $ISInvCurrentStep = $resRow[2];
        
        if ($DBISID == ''){
            $message .= 'Error !! Invalid IS ID.<br>';
            $error++;
        }
        
        if (!chkSAP($ISSignedCo)){
            
            $message .= 'Warning !! This IS is not belong to Gateway Entities.<br>';
            $error++;
            
        }
        
        if ($ISInvCurrentStep != '11' && $ISInvCurrentStep != '4'){
            
            $message .= 'Warning !! IS status is not equals Fin. Verified.<br>';
            $error++;
            
        }

        $SQL_co = "select CoName, SignedCo from tblCo_Entities where Active=1 and SignedCo = '$ISSignedCo' ";
        $DBT1_signedco = mysqli_query($insightDBLink,$SQL_co);
        $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
        $CoName  = $DBTrow_signedco[0];  
        $SignedCo  = $DBTrow_signedco[1];  
        
/*
        $branch  = $DBTrow_signedco[1];  

        if ( $branch != '') {
            $branch = " - ".$branch;
        }
*/
        $Invoice_SignedCo = $CoName;			
        //echo "<br>".$SQL_co;

        $disbNo = $data[1];
        
        if ($disbNo == '') {
            $message .= 'Warning !! Missing Disbursement ID.<br>';
            $error++;
        }
        
        $payment_code = $data[2];
        $bank_ref = $data[3];
        $disbCurrency = $data[4];
        
        if ($disbCurrency == '') {
            $message .= 'Warning !! Missing Currency.<br>';
            $error++;
        }
        
        $disbAmt = $data[5];
        $payment_ref = $data[6];
        
        $pos = strpos($data[7], '/');
        $last_pos = strpos(substr($data[7], $pos + 1), '/');
        $payment_date = substr(strrchr($data[7], '/'), 1)."-".substr($data[7], $pos + 1, $last_pos)."-".substr($data[7], 0, $pos);
        
        if (!checkDateFormat($payment_date)) {
            $message .= 'Warning !! Invalid Date Format.<br>';
            $error++;
        }
        
        $settleAmt = $data[8];
        $voucherNo = $data[9];
        $voucherSettleAmt = $data[10];
        $voucherAmt = $data[11];

        if ($voucherSettleAmt > $voucherAmt) {
            $message .= 'Warning !! Voucher Settle Amount is greater than Voucher Amount.<br>';
            $error++;
        }
        
        $isExistVoucher = 'no';

        $SQL = "select ID, VoucherAmt, DMAmt from tblISVoucher where InvoiceID = '" . $IS_ID . "'";
        $vRow = mysqli_query($insightDBLink,$SQL);
        $vResult  = mysqli_fetch_row($vRow);
        $DBVoucherID = $vResult[0];  
        $DBVoucherAmt = $vResult[1];  
        $DBDMAmt = $vResult[2];  
        
        $vDiff = $voucherAmt - $DBVoucherAmt;
        
        if ($vDiff > 0.01 || $vDiff < -0.01) {
            $message .= 'Warning !! Voucher amount is not matched.<br>';
            $error++;
        }
        
        $actualSettleAmt = $DBVoucherAmt - $DBDMAmt;
        
        if ($actualSettleAmt < $settleAmt) {
            $message .= 'Warning !! Settle amount is greater than Voucher amount.<br>';
            $error++;
        }
        
        
        
        $pos = strpos($data[12], '/');
        $last_pos = strpos(substr($data[12], $pos + 1), '/');
        $voucherPostDate = substr(strrchr($data[12], '/'), 1)."-".substr($data[12], $pos + 1, $last_pos)."-".substr($data[12], 0, $pos);
        
        if (!checkDateFormat($voucherPostDate)) {
            $message .= 'Warning !! Invalid Date Format.<br>';
            $error++;
        }
        
        //$msg = chkDisb($disbNo)
        
?>

    <tr class='TContent'>
        <td ><?php echo $fullISID?></td>
        <td ><?php echo $Invoice_SignedCo?></td>
        <td ><?php echo $disbNo?></td>
        <td ><?php echo $payment_code?></td>
        <td ><?php echo $bank_ref?></td>
        <td ><?php echo $disbCurrency?></td>
        <td ><div align="right"><?php echo number_format($disbAmt, 2)?></div></td>
        <td ><?php echo $payment_ref?></td>
        <td ><?php echo $payment_date?></td>
        <td ><?php echo number_format($settleAmt, 2)?></td>
        
        <td ><?php echo $voucherNo?></td> <!-- Voucher No. -->
        <td ><div align="right"><?php echo number_format($voucherSettleAmt, 2)?></div></td> <!-- Voucher Settle Amount -->
        <td ><div align="right"><?php echo number_format($voucherAmt, 2)?></div></td> <!-- Voucher Amount -->
        <td ><?php echo $voucherPostDate?></td> <!-- Voucher Posted Date -->                
        <td ><font color="red"><?php echo $message?></font></td>

    </tr>
<?php     
    }
}    
fclose($handle_1);


?>


<?php 
//if (  $fanny == 0 && $unposted_message_count == 0) { 

 //echo  "<tr><td colspan=5><b>Total No. of Disbursement : ".$total_no_disb."</td></tr>";
 //echo  "<tr><td colspan=5><b>Total Amount of Disbursement : ".number_format($total_amount_disb, 2)."</td></tr>";
//}
?>

    <TR> 
        <td colspan="14">
        <br><br>
        
        <?php  if (  $error == 0) { ?> 
        <input type=button  value="Confirm Import" onClick='javascript:save1();'>
        <?php  } ?>
        <input type='button' value='Back' onClick="javascript:history.go(-1);" class='W100'>        
        </td>
    </tr>
  

	
	
	
  </table>
</form>

<?php 

    // Validate the datetime format
    function checkDateFormat($dateTime){

        if ( preg_match("/^[0-9]{4}-[01][0-9]-[0-3][0-9]$/",$dateTime) ) {

            [$year, $month, $day] = explode('-',$dateTime);
            return( checkdate( $month , $day , $year ) );
        } else {
            return( false );
        }		

        return False;
    }  



?>
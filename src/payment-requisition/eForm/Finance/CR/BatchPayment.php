<?php  	

  $GpsAuth = "PCR";
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
global $insightDBLink;
 
$Act = _request_function('Act');
$Action = _request_function('Action');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";
$ActionDate = _request_function('ActionDate');
$UploadType = _request_function('UploadType');
$userfile_size = _request_function('userfile_size', 0);
$message = _request_function('message');
$type = _request_function('type');

 $file_dir="/Attachment";
 
   
 if($Action=='Save'){
 	echo "Upload type=".$UploadType;
 	
 	$userfile_size=round($userfile_size/1024);
 	
 	$error=0;
    	if(is_uploaded_file($_FILES['userfile']['tmp_name'])) { 
		if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name")) {  
			echo "fail to process the uploaded file";
		}else{ 
			// Upload the attachment to the database
			$line = 0;
			$bFile = fopen("$file_dir/$userfile_name","r");
			if(!$bFile){
				echo "Error in opening file: $file_dir/$userfile_name";
			}else{
				while(!feof($bFile)){
					$fd = fgetcsv($bFile,1024);
					if(trim((string) $fd[0])!=""){
						$crid = $fd[0];
						$procdate = $fd[1];
						$ref = $fd[2];
						
						//Check if user is processor
						$SQL="SELECT * FROM tblChqReq WHERE ID='$crid'";
						//echo "<BR>".$SQL;
						$cr_res = mysqli_query($insightDBLink,$SQL);
						if(!mysqli_num_rows($cr_res)){
							$err_message.="<tr><td>$crid : </td><td>Invalid CR number!</td></tr>";
						}else{
							$cr_row=mysqli_fetch_object($cr_res);
							
							//echo "<BR>Processed By".$cr_row->ProcessedBy;
							//echo "<BR>PHP AUTH USER".$PHP_AUTH_USER;
							
							//Check if date format correct
							if(substr((string) $procdate, 4, 1)!='-' OR substr((string) $procdate, 7, 1)!='-') $err_message.="<tr><td>$crid : </td><td>Date format is not yyyy-mm-dd!</td></tr>";
							
							//Check if CR is in pre-processed
							else if($cr_row->FormStatus!='R') $err_message.="<tr><td>$crid : </td><td>CR is not pre-processed status!</td></tr>";
								
							//Check if upload type is voucher details but user is not Processor 
							else if ($UploadType=='Voucher' && $cr_row->ProcessedBy!=$PHP_AUTH_USER) $err_message.="<tr><td>$crid : </td><td>You are not the processor of this record!</td></tr>";
								
							//Check if upload type is payment details but user is not Payment Processor 
							else if ($UploadType=='Payment' && $cr_row->ProcessedBy_2!=$PHP_AUTH_USER) $err_message.="<tr><td>$crid : </td><td>You are not the payment processor of this record!</td></tr>";
								
							//Check if upload type is voucher details but voucher details exist
							else if ($UploadType=='Voucher' && ($cr_row->VoucherProc!='0000-00-00' || $cr_row->VoucherReference!='' || $cr_row->VoucherProcBy!='')) $err_message.="<tr><td>$crid : </td><td>Voucher details already exist!</td></tr>";
							
							//Check if upload type is payment details but payment details exist
							else if ($UploadType=='Payment' && ($cr_row->ChqDelivery!='0000-00-00' || $cr_row->PmtReference!='' || $cr_row->ChqDeliverBy!='')) $err_message.="<tr><td>$crid : </td><td>Payment details already exist!</td></tr>";
							
							//Update record
							else{
								$ref=str_replace("\n","\r\n",$ref);
								$ref=str_replace("'","\'",$ref);
								$ref=str_replace('"','\"',$ref);
								
								
								//Insert record into log table
								$SQL="INSERT INTO tblCR_PaymentBatch SET
									CRID='$crid',
									UploadType='$UploadType',
									ProcessDate='$procdate',
									ProdessDetail='$ref',
									User='$PHP_AUTH_USER',
									ActionDate='$ActionDate'";
								//echo "<BR>".$SQL;	
								if(!mysqli_query($insightDBLink,$SQL)) $err_message.="<tr><td>$crid : </td><td>Insert tblCR_PaymentBatch error!</td></tr>";
								else{
									
									//Update tblChqReq
									if($UploadType=='Voucher'){
										$SQL="Update tblChqReq SET
											VoucherProc='$procdate',
											VoucherReference='$ref',
											VoucherProcBy='$PHP_AUTH_USER'
											WHERE ID='$crid'";
									}else if($UploadType=='Payment'){
										$SQL="Update tblChqReq SET
											ChqDelivery='$procdate',
											PmtReference='$ref',
											ChqDeliverBy='$PHP_AUTH_USER'
											WHERE ID='$crid'";
									}//end if-else ($UploadType=='Voucher')
									
									if($SQL){
										if(!mysqli_query($insightDBLink,$SQL)) $err_message.="<tr><td>$crid : </td><td>Update tblChqReq error!</td></tr>";
										else $line++;
									}else{
										$err_message.="<tr><td>$crid : </td><td>SQL empty!</td></tr>";
									}//end if-else ($SQL)
									
									
									//If both Voucher and Payment details done, process CR automatically.
									$SQL="SELECT * FROM tblChqReq WHERE ID='$crid'";
									$proc_res = mysqli_query($insightDBLink,$SQL);
									$proc_row=mysqli_fetch_object($proc_res);
									if($proc_row->VoucherProc!='0000-00-00' && $proc_row->VoucherReference!='' && $proc_row->VoucherProcBy!='' &&
										$proc_row->ChqDelivery!='0000-00-00' && $proc_row->PmtReference!='' && $proc_row->ChqDeliverBy!=''){
										
										$date=date("Y-m-d H:i:s");

										if(EmailToReq('processed',$crid)){
    	  			
    											//modified by karen 2004-10-13 - delete ProcessedBy
    											$SQL="UPDATE tblChqReq
          											SET ProcessStatus='P'";
       											$SQL.= ", ProcessDate='";
     											$SQL.= $date."', FormStatus='P' WHERE ID='".$crid."'";
        
        										$result=mysqli_query($insightDBLink,$SQL);
        			
        										//Update tblPtnrPaymentLog as well if Type=Cost_R
        										if($type=='Cost_R'){
        											$SQL="SELECT Amount, PayAll, PtnrPayLogID
        												FROM tblChqReq_RCost_Details
        												WHERE ChqReqID='$crid'";
        											$log_res=mysqli_query($insightDBLink,$SQL);
        											while($log_row=mysqli_fetch_object($log_res)){
        												//Get current Payment in tblPtnrPayment_Log
        												$SQL="SELECT Payment FROM tblPtnrPayment_Log
        													WHERE ID='$log_row->PtnrPayLogID'";
        												$pmt_res=mysqli_query($insightDBLink,$SQL);
        												$pmt_row=mysqli_fetch_object($pmt_res);
        												$pmt=$pmt_row->Payment;
        						
        												$pmt+=$log_row->Amount;
        			
        												//update tblPtnrPaymentLog
        												$SQL="UPDATE tblPtnrPayment_Log SET
        													Payment='$pmt',
        													PayAll='$log_row->PayAll'
        													WHERE ID='$log_row->PtnrPayLogID'
        													";
        												if(!mysqli_query($insightDBLink,$SQL)) echo "<br>Update tblPtnrPayment_Log error";
        											}//end while
     										   }//end if ($type=='Cost_R')		
										}//end if
									
									}//end if voucher and payment are done
						
									
								}//end if-else
							}//end if-else	
						}//end if-else
					}//end if
				} // end-while
			} // end if-else (!$bFile)
           	} // end if-else (!copy($userfile,"$file_dir/$userfile_name")) 
    	}else{
      		echo "file cannot upload";
      	}
 }//end if
 
 
 function EmailToReq($Type,$id){
global $insightDBLink;
    
    global $PHP_AUTH_USER;
    global $server_path;
global $insight_root;
    
    //send email to requester 
    // get requester email
    $SQL="SELECT CRRefNo, tblChqReq.Type, Requester, tblStaffInfo.Email
      FROM tblChqReq
      LEFT JOIN tblStaffInfo ON Requester=tblStaffInfo.LoginName
      WHERE ID='$id'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    $reqrow=mysqli_fetch_object($result);
    $formtype=$reqrow->Type;
  
    // get hr email
    $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname      
      FROM tblStaffInfo
      WHERE LoginName='$PHP_AUTH_USER'";
    $result=mysqli_query($insightDBLink,$SQL);
    $hrrow=mysqli_fetch_object($result);
    if($hrrow->StaffNickname=='')
      $FromTitle=$hrrow->StaffNameLast." ".$hrrow->StaffNameFirst;
    else
      $FromTitle=$hrrow->StaffNickname." ".$hrrow->StaffNameLast;
   
    // recipients
    $recipient[] = $reqrow->Email;
  
    // subject
    $subject = "Your Payment Requisition : ".$reqrow->CRRefNo." is ".$Type;

    // sender mail 
    $headers = $hrrow->Email;
  	
    // message
    $message .= "This is to notify you that your payment requisition is ".$Type.".\r\n";
    $message .= "Reference number : ";
    $message .= $reqrow->CRRefNo."\r\n";
    
    if($formtype=='Cost_R'){
    		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?ID=$id&Act=view";	
    }else{
    		if($formtype=='Cost'){
    			$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    		}
    		else{	
        		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?ID=";
    		}    
    		$message .= $id;
    		if($Type=='processed'){
      		$message .= "&Action=proc";
    		}
    		else if($Type=='denied'){
      		$message .= "&Action=den";
    		}
    		else if($Type=='cancelled'){
      		$message .= "&Action=can";
    		}
    }
    
        $message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
 
    if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
      $send=1;
      return true;
    }else{
      $send=0;
      return false;
    }
  }// end function EmailToReq

 
?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--
function reset(){
  this.InputForm.reset();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}

function save(){
	
	if(this.InputForm.UploadType.value==""){
		alert("Please select upload type!");
		this.InputForm.UploadType.focus();
	}
	else if(this.InputForm.userfile.value==""){
		alert("Please attach a file!");
		this.InputForm.userfile.focus();
	}
    	else {
    		this.InputForm.Action.value = "Save";
    		this.InputForm.submit();
    	}
}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=450, top=0";
  window.open(file,'',temp);
}
//-->
</script>

<TITLE>Upload Payment & Voucher Ref. in batch</TITLE>	
</HEAD>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" >
<CENTER>
  <form Enctype="multipart/form-data" name="InputForm" action="" method="post">
    <input type="hidden" name="Action">
    <table width="70%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td class="THeader" colspan=2>Upload Payment & Voucher Ref. in batch</td>
    </tr>
    <tr>
    	<td CLASS="TContent" width="100" height="25">Post Date :</td>
        <?php  $date=date("Y-m-d H:i:s"); ?>
        <td CLASS="TContent" height="25">
        <input type="hidden" name="ActionDate" value="<?php  echo $date; ?>"><?php  echo $date; ?></td>
    </tr>
    <tr>
    	<td class="TContent">Upload Type :</td>
	<td class="TContent">
          <select name='UploadType' CLASS="W200B">
            <option value=''>-Pls Select-</option>
            <option value='Voucher'>Voucher Detail</option>
            <option value='Payment'>Payment Detail</option>
          </select>
	</td>
     </tr>
     <tr>
            <td CLASS="TContent" width="100" height="25">Attachment : </td>
            <td CLASS="TContent" height="25"> 
              <input type="hidden" name="MAX_FILE_SIZE" value="50000000">
              <input type="file" name="userfile">
            </td>
     </tr>
     <tr><td CLASS="TContent" colspan=2 height="25">&nbsp</td></tr>
     <tr><td class="TContent" colspan="2" height="25"><b>The csv should contain the following format:</b></td></tr>
     <tr><td class="TContent" height="25">CR ID : </td><td class="TContent">number <I>(type '1234' if CR001234)</I></td></tr>
     <tr><td class="TContent" height="25">Voucher Process Date or Cheque Delivery Date : </td><td class="TContent"><font color='red'>yyyy-mm-dd</font></td></tr>
     <tr><td class="TContent" height="25">Voucher Ref. or Payment Ref. : </td><td class="TContent">free text</td></tr>
     <tr><td class="TContent" height="25" colspan="2"><font color='red'>If both voucher Ref. and payment Ref. are uploaded, form will be moved to processed automatically!</font></td></tr>
    <tr> 
            <td CLASS="TContent" colspan=2> 
                <p>&nbsp;</p>
                <br>
                <div align="right"> 
                  <input type='button' value='Save' onClick='javascript:save();' class='W100'>
		  <input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
		  <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
                </div>
             </td>
      </tr>
      </table>
      
      
<?php  
if($Action=='Save'){
?>	
	<table border='0' cellpadding='2' cellspacing='0' align='center' width="70%">
	<?php if($err_message){ ?>
		<tr><td colspan='2'>&nbsp</td></tr>
		<tr><td colspan='2'><font color='red'>Error found:</font></td></tr>
		<tr><td><b>CR ID</b></td><td><b>Remarks</b></td></tr>
		<?php  echo $err_message; ?>
		<tr><td colspan='2'>&nbsp</td></tr>
		<tr><td colspan='2'>All the rest are uploaded sucessfully!</td></tr>
	<?php  }else{ ?>
		<tr><td colspan='2'>&nbsp</td></tr>
		<tr><td colspan='2'><font color='red'>All records are uploaded sucessfully!</font></td></tr>
	<?php  }//end if ?>
	</table>
<?php  
	
}//end if Action=='Save ?>
	


</form>
</CENTER>
</BODY>
</HTML>


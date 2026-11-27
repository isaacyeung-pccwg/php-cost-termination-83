<?php  
//file holder karen 2007-11-06 Harsh's task


  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$Verifier = _request_function('Verifier');
$Type = _request_function('Type');
$Act = _request_function('Act');
$Fin_Verifier = _request_function('Fin_Verifier');
$nSQL = _request_function('nSQL');
$message = _request_function('message');

  // get action date
  $date=date("Y-m-d H:i:s");
  
  
  if($Act=='Save'){
  	//Change
 	//echo $PSQL."<BR><BR><HR>";
	$mySQL="select VerifiedBy, VerifiedBy2, VerifiedBy3, VerifiedStatus, VerifiedStatus2, VerifiedStatus3 
		from tblChqReq where ID='$ID'";
	$myRs = mysqli_query($insightDBLink,$mySQL) or die (mysqli_error($insightDBLink));
	if($myRs){
		$myRow = mysqli_fetch_array($myRs);
	
		$VerifiedBy = $myRow["VerifiedBy"];
		$VerifiedBy2 = $myRow["VerifiedBy2"];
		$VerifiedBy3 = $myRow["VerifiedBy3"];
		
		$VerifiedStatus = $myRow["VerifiedStatus"];
		$VerifiedStatus2 = $myRow["VerifiedStatus2"];
		$VerifiedStatus3 = $myRow["VerifiedStatus3"];		
	}
	
//	echo "verify by : $VerifiedBy==$PHP_AUTH_USER"."a<BR>";
/*
	$nSQL == "";
	if($VerifiedBy == "$PHP_AUTH_USER"){
	//echo "yes";
	$nSQL ="$nSQL UPDATE tblChqReq set VerifiedBy='$Fin_Verifier' WHERE ID='$ID' "; 
	echo "$nSQL <BR>";
	}
	else{
	echo "not";
}*/
	if($VerifiedBy == "$PHP_AUTH_USER" && $VerifiedStatus=='V') {
		$nSQL ="$nSQL UPDATE tblChqReq set VerifiedBy='$Fin_Verifier' WHERE ID='$ID' ";
	}
  	if($VerifiedBy2 == "$PHP_AUTH_USER" && $VerifiedStatus2=='V'){
  	   	$nSQL ="$nSQL UPDATE tblChqReq set VerifiedBy2='$Fin_Verifier' WHERE ID='$ID' ";
	}
   	if($VerifiedBy3 == "$PHP_AUTH_USER" && $VerifiedStatus3=='V') {
      		$nSQL ="$nSQL UPDATE tblChqReq set VerifiedBy3='$Fin_Verifier' WHERE ID='$ID' ";
	}
	
	//echo "<BR>SQL=".$nSQL;
	 //exit();
	if(!mysqli_query($insightDBLink,$nSQL)) $msg= "<font><img src='".$insight_root."/error-icon.gif'>Error! Cannot change functional verifier!!</font>";
  	else{
  		
  		$msg= "<font><img src='".$insight_root."/okay-icon.gif'>Functional verifier has been changed sucessfully!!</font>";
  		
  		$SQL="SELECT tblChqReq.*, 
    			tblChqReqSer.ACName,
    			tblVendor.CoName AS VendorName
    			FROM tblChqReq 
    			LEFT JOIN tblChqReqSer  ON tblChqReqSer.ACCode=tblChqReq.PurchaseType
    			LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor 
    			WHERE tblChqReq.ID='$ID'";
  		$result=mysqli_query($insightDBLink,$SQL);
  		$matchrow=mysqli_fetch_object($result);
  		$requester=$matchrow->Requester;
  		$CRRefNo=$matchrow->CRRefNo;
  		$Type=$matchrow->Type;
  		$offset=$matchrow->OffSet;
  		$Approver=$matchrow->NoOfApprover;
  		$Approver1=$matchrow->Approver1;
  		$Approver2=$matchrow->Approver2;
  		$Approver3=$matchrow->Approver3;
  		$ReqDate=$matchrow->ReqDate;
  		$Verifier=$matchrow->VerifiedBy; 
  		$CEO_Approver=trim($matchrow->CEOApprover);
  
   		$SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       			LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       			WHERE LoginName='$matchrow->Requester'";
    		$ccy_result=mysqli_query($insightDBLink,$SQL);
    		$ccy_row=mysqli_fetch_object($ccy_result);
    		if($matchrow->Ccy=='') $Ccy=$ccy_row->Ccy;
    		else $Ccy=$matchrow->Ccy;
  
  		$PurchaseID=$matchrow->PurchaseType;
  		$PurchaseType=$matchrow->ACName;
  		$ChqAmt=$matchrow->ChqAmt;
  		$Description=$matchrow->Description;
  		$Vendor=$matchrow->VendorName;
  		$Payee=$matchrow->Payee;
  		$DueDate=$matchrow->DueDate;
  		$CircuitInfo=$matchrow->CircuitInfo;
  		$FinApprover=$matchrow->FinApprover;
  		$Processor=$matchrow->ProcessedBy;
  		$Processor_2=$matchrow->ProcessedBy_2;
  		
  		EmailToVeri($Fin_Verifier);
  	}//end if-else
  }else{
  	 // get the all info 
	  $SQL="SELECT *
		  FROM tblChqReq
		  WHERE ID= '$ID' ";
	  $result=mysqli_query($insightDBLink,$SQL);
	  $matchrow=mysqli_fetch_object($result);
	
  }//end if-else
  
  

function EmailToVeri($New_Verifier){  
global $insightDBLink;
   
   	global $requester;
   	global $Approver;
   	global $Approver1;
   	global $Approver2;
   	global $Approver3;
   	global $PHP_AUTH_USER;
   	global $ID;
   	global $CRRefNo;
   	global $ReqDate;
 
 	global $Type;
    	global $PurchaseType;
    	global $PurchaseID;
    	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
  
   	global $server_path;
global $insight_root;  
   
   $RefID=$ID;
    
   // get requester location currency
   $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
   $ccy_result=mysqli_query($insightDBLink,$SQL);
   $ccy_row=mysqli_fetch_object($ccy_result);
  
  //get requester email
  $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
  $result=mysqli_query($insightDBLink,$SQL);  
  $reqrow=mysqli_fetch_object($result);
  if($reqrow->StaffNickname=='')
  	  $FromTitle=$reqrow->StaffNameLast." ".$reqrow->StaffNameFirst;
  else
  	  $FromTitle=$reqrow->StaffNickname." ".$reqrow->StaffNameLast;
   
   
   $tmp_veri=$New_Verifier;
   
   //get verifier email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$tmp_veri'";
  // echo "<BR>".$SQL;
      
   $veri_result=mysqli_query($insightDBLink,$SQL);
   $veri_row=mysqli_fetch_object($veri_result);
   $veri_email=$veri_row->Email;
   $recipient[] = $veri_email;
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$RefID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
 	
   // subject
   //modified by karen 2004-10-21
   if($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
   
   $subject .= "Payment Requisition : ".$CRRefNo." is waiting for your verification";

   
   
   // sender mail 
   $headers = $reqrow->Email;
  
   // message
  //modified by karen 2004-10-21
  if($approw->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
  
  $message .= "This is the email application from ";
  
   //==================================
   //modified by karen 2004-09-20
   $message .= $headers." who is waiting for your verification\r\n\n";
   //==================================
   
  
  $message .= "Reference number : ";
  $message .= $CRRefNo."\r\n";
  $message .= "Request Date : ".$ReqDate."\r\n";
  $message .= "Requester : ".$FromTitle."\r\n\n";
   $message .= "Type : $Type";
 	  if($Type=='Cost' || $Type=='Cost_R' || $Type=='General') $message .=" ($PurchaseType)";
 	  else if($Type=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $Ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($approw->CircuitInfo=='Y'){
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$RefID'";	
  	    
  	    $cir_result=mysqli_query($insightDBLink,$SQL);
      
  	    $number=mysqli_num_rows($cir_result);
  	    if($number) {
  	    		$message .="\nDestails: \r\n";
  	    		$message .="============\r\n";
  	    }
      
  	    while($row=mysqli_fetch_object($cir_result)){
                  if($row->Customer=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=$des_row->Description;
                  }
                  else{
                      //Chk if it is BTNA Product
                      $SQL="SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";
            	    
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
 
 
   $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?Veri=1&ID=";
   $message .= $RefID."&Action=new&Frm=Outlook\r\n\n";
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
  }

 
?>



<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>


function save(){
	firm = window.confirm("Are you sure to change functional verifier?");
  	if (firm==true){
  		this.FrmCRApp.Act.value="Save";
    		this.FrmCRApp.submit();
  	}
}


function reset(){
	this.FrmCRApp.reset();
}

function exitbtn(){ 
  <?php  if ($Act=='Save') {?>
  if(opener){
    opener.history.go(0);
  }
   <?php  } ?>	
  window.close();
}


function openWindow_2(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}
</script>

<title>Payment Requisition Application</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form name="FrmCRApp" action="ChangeFunVeri.php" method="post">
<input type='hidden' name='ID' value='<?php echo $matchrow->ID?>'>
<input type='hidden' name='Type' value='<?php echo $Type?>'>
<input type='hidden' name='Act'>

<?php  if($Act=='Save'){ ?>
	<center>
	<p><?php echo $msg; ?></p>
	<input type=button value='Exit' onClick='exitbtn();' class='W100'>
	</center>
<?php  }else{ ?>
<table width="500" border="0" cellspacing="0" cellpadding="0">
<tr> 
	<td colspan="2" class="THeader" width="500">Payment Requisition Application</td>
</tr>
<tr>
	<td width="150" height="25">Reference Number :</td>
      	<td height="25"> 
      		<?php  echo $matchrow->CRRefNo; ?> 
      	</td>
</tr>
<tr>
	<td width="150" height="25">Requester :</td>
      	<td height="25"> 
      		<?php  
  		$SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname
			 FROM tblStaffInfo
 			 WHERE LoginName='$matchrow->Requester'";
  		$result=mysqli_query($insightDBLink,$SQL);
  		$row=mysqli_fetch_object($result);
  
    		$StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    		if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }
      		
      		echo $StaffNameEnglish; 
      		?> 
      	</td>
</tr>
<tr>
	<td width="150" height="25">FormStatus :</td>
      	<td height="25"> 
      		<?php  
  		$SQL="SELECT StatusName
			 FROM tblAppStatus
 			 WHERE ID='$matchrow->FormStatus'";
  		$st_result=mysqli_query($insightDBLink,$SQL);
  		$st_row=mysqli_fetch_object($st_result);
  
    		echo $st_row->StatusName; 
      		?> 
      	</td>
</tr>     
<tr>
	  <td width="150" height="25">Fun. verifier :</td>
	<td height="25"> 
                  <input type="hidden" name="Fin_Verifier">
                  <input type='text' class='W200' name='Fin_VerifierName' size='10' maxlength='30' disabled>
                  <a href="javascript:openWindow_2('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=Fin_VerifierName&ID=Fin_Verifier&Type=CRV',300,200)"> 
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
       </td>
</tr>   
<tr><td colspan="2">
	<input type=button value='Save' onClick='save();' class='W100'>
	<input type=button value='Reset' onClick='reset();' class='W100'>
	<input type=button value='Exit' onClick='exitbtn();' class='W100'>
</td></tr>    
</table>
<?php  } ?>
</form>
</BODY>
</HTML>

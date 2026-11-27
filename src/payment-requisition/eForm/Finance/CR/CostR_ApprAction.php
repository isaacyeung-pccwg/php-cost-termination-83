<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$Approver = _request_function('Approver');
$Frm = _request_function('Frm');
 
     //==================================================
    //modified by karen 2004-10-09
    $date=date("Y-m-d H:i:s");
    $SQL="SELECT tblChqReq.*, 
    tblChqReqSer.ACName,
    tblVendor.CoName AS VendorName
    FROM tblChqReq 
    LEFT JOIN tblChqReqSer  ON tblChqReqSer.ACCode=tblChqReq.PurchaseType
    LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor 
    WHERE tblChqReq.ID='$ID'";
    
    //$SQL="SELECT Ccy, ChqAmt, Requester FROM tblChqReq WHERE ID='$ID'";
    //echo "<BR>".$SQL;
    $res=mysqli_query($insightDBLink,$SQL);
    $row=mysqli_fetch_object($res);
    $Ccy=$row->Ccy;
    $ChqAmt=$row->ChqAmt;
    $requester=$row->Requester;
    
    //===================================
  //modified by karen 2004-09-23
  $Approver=$row->NoOfApprover;
  $Approver1=$row->Approver1;
  $Approver2=$row->Approver2;
  $Approver3=$row->Approver3;
  $ReqDate=$row->ReqDate;
  
  //modified by karen 2005-01-26
  $Status1=$row->Status1;
  $Status2=$row->Status2;
  $Status3=$row->Status3;
  
  
  $PurchaseID=$row->PurchaseType;
  $PurchaseType=$row->ACName;
  $ChqAmt=$row->ChqAmt;
  $Description=$row->Description;
  $Vendor=$row->VendorName;
  $Payee=$row->Payee;
  $DueDate=$row->DueDate;
  $CircuitInfo=$row->CircuitInfo;
  $FinApprover=$row->FinApprover;
  $Processor=$row->ProcessedBy;
  $CEO_Approver=trim($row->CEOApprover);
  
  //modified by karen 2004-10-13
  $Processor_2=$row->ProcessedBy_2;
  
  $formtype=$row->Type;
  $crref=$row->CRRefNo;
  
  //modified by karen 2004-12-16
  $Fin_Verifier=$row->FinVerifiedBy; 
  $Verifier=$row->VerifiedBy; 
  
  //modified by karen 2005-01-26
  $Verifier2=$row->VerifiedBy2; 
  $Verifier3=$row->VerifiedBy3; 
  
  //===================================
    
    
    	
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       		WHERE LoginName='$requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);
     $ccy_row=mysqli_fetch_object($ccy_result);
     if($Ccy=='') $tmp_Ccy=$ccy_row->Ccy;
     else $tmp_Ccy=$Ccy;
     
     //1 - get USD rate
     $SQL="SELECT Rate from tblExchange where CurrencyFrom='$tmp_Ccy' and CurrencyTo='USD'";
     $res=mysqli_query($insightDBLink,$SQL);
     $row=mysqli_fetch_object($res);
     $usd_rate=$row->Rate;
     //echo "<BR>usd rate=".$usd_rate;
	
     //2 - calculate the tol in USD
     $USD_Tol=$ChqAmt*$usd_rate;
     //echo "<BR>usd tol=".$USD_Tol;
 //==================================================
 
  //=====================================
  //Check access 
  //=====================================
  
  //=====================================
  //modified by karen 2004-10-09
  //check access
  $SQL="SELECT Requester, NoOfApprover, Approver1, Approver2, Approver3, FinApprover,CEOApprover  FROM tblChqReq WHERE ID='$ID'";
  if(!($res=mysqli_query($insightDBLink,$SQL))) echo "Get Approver error!!";
  else{
		$row=mysqli_fetch_object($res);
		
		//=================================
		// modified by karen 2004-10-09
		$Approver=$row->NoOfApprover;
		$Approver1=$row->Approver1;
		$Approver2=$row->Approver2;
		$Approver3=$row->Approver3;
		$CeoApprover=$row->CEOApprover;
		$FinApprover=$row->FinApprover;
		//=================================
		
		if($row->Approver1!=$PHP_AUTH_USER && $row->Approver2!=$PHP_AUTH_USER && $row->Approver3!=$PHP_AUTH_USER && $row->FinApprover!=$PHP_AUTH_USER && $CeoApprover!=$PHP_AUTH_USER){
			echo "<img src='/images/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    			exit();
    		}else{
    			$requester=$row->Requester;
    			if($row->Approver1==$PHP_AUTH_USER) $appr_num=1;
    			else if($row->Approver2==$PHP_AUTH_USER) $appr_num=2;
    			else if($row->Approver3==$PHP_AUTH_USER) $appr_num=3;
    			
    		} //end if-else
  }//end if-else
  //=====================================
  
  //=========================
  // Process data
  //=========================
  //echo "ID=".$ID."<br>";
  if($Act=='appr') {
  		$status='A';
  		$status_name='approved';
  }
  else if($Act=='deny'){
  		$status='D';
  		$status_name='denied';
  }
  else if($Act=='hold'){
  		$status='H';
  		$status_name='on hold';
  }
  
  if(EmailNotify($ID, $status)){
  	
  	//Update record
  	$now=date("Y-m-d H:i:s", time());
  	
  	//===============================
  	//modified by karen 2004-10-19
	//RAVI RAI ADDED 21 Aug 2006 
	//echo $CEOAppr;
	if($CeoAppr=='1') 
		$str="CEOAppr_Comments='$CEOAppr_Comments', CEOAppStatus='$status', CEOApprDate ='$now'";
	 
  	//RAVI RAI ADDED 21 Aug 2006 
	else if($FinAppr=='1') 
		$str="FinAppr_Comments='$FinAppr_Comments', FinApprStatus='$status', FinApprDate='$now'";
  	else{
  	
  	  if($Appr1_Comments) $appr_str="Appr1_Comments='$Appr1_Comments', ";
  	  if($Appr2_Comments){
  	  		 if($appr_str) $appr_str.=",";
  	  		 $appr_str="Appr2_Comments='$Appr2_Comments', ";
  	  }
  	  if($Appr3_Comments) {
  	  		if ($appr_str) $appr_str.=",";
  	  		$appr_str="Appr3_Comments='$Appr3_Comments', ";
  	  }
	  //echo $str;
  	  $str = "$appr_str Status$appr_num='$status', Date$appr_num='$now'";
  	  //	echo "hello-".$str;
  	  
  	  	
  	}//end if-else
  	//===============================
  	
  	if($status=='D') $str .= ", FormStatus='D'";
  	else if ($status=='H') $str .= ", FormStatus='H', HoldReason='$HoldReason'";
  	
  	//==============================
  	//modified by karen 2004-09-12
  	//echo $str;
  	
  	$SQL="UPDATE tblChqReq SET $str
  		WHERE ID='$ID'";
  	//==============================
  	
  	//echo "<BR>".$SQL;
  	
 	if(!mysqli_query($insightDBLink,$SQL)){
 		 echo "Update tblChqReq error!";
 		 $err=1;
 	}
  	
  	$str="";
  	if($status=='A'){
  		
  	//========================
      	
		//=======RAVI RAI ADDED 9 Aug 2006=================
		if($CeoAppr=='1'){
			//echo "Inside CEO Approver";
		   $SQL="UPDATE tblChqReq SET CEOAppStatus ='A', CEOApprDate='$date', FormStatus='A'
    	 	WHERE ID=".$ID;
    
      //  echo "<BR>".$SQL;
        $result=mysqli_query($insightDBLink,$SQL);
      	EmailToProc();
		  }
		 //=======RAVI RAI ADDED 9 Aug 2006=================
      	else if($FinAppr=='1'){
			//RAVI RAI ADDED 11 Aug 2006
			if(trim($CEO_Approver)==''){
    	 $SQL="UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date', FormStatus='A'
    	 	WHERE ID=".$ID;
    
        //echo "<BR>".$SQL;
        $result=mysqli_query($insightDBLink,$SQL);
      	EmailToProc();
		  }else if(trim($CEO_Approver)!=''){
			$SQL="UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date',CEOAppStatus='WC', FormStatus='WC'
    	 	WHERE ID=".$ID;
    
       // echo "<BR>".$SQL;
        $result=mysqli_query($insightDBLink,$SQL);
      	EmailToCEOApprover();

		}//IF !=CEO APPROVER
      	}else{
      	//=======================
      		
      		//modified by karen 2004-10-18 Comments
    	  	if($Approver1==$PHP_AUTH_USER){
       			
          		if($Approver2 && $Status2=='0') {
          			$str.="Status2='W', FormStatus='W' ";
      				//=================================
        			//modified by karen 2005-01-21
        			EmailToAppr();
        			//=================================
      			}
      			else if($Approver3 && $Status3=='0'){
      				 $str.="Status3='W', FormStatus='W' ";
      				//=================================
        			//modified by karen 2005-01-21
        			EmailToAppr();
        			//=================================
      			}
      			else $str.="FormStatus='W' ";
        	}
    	  	else if($Approver2==$PHP_AUTH_USER){
       			
       			if($Approver3 && $Status3=='0') {
      	  			$str.="Status3='W', FormStatus='W' ";
      				//=================================
        			//modified by karen 2005-01-21
        			EmailToAppr();
        			//=================================
      			}
      			else $str.="FormStatus='W' ";
      	  	}
    	  	else if($Approver3==$PHP_AUTH_USER){
       			$str.="FormStatus='W' ";
      	  	}
  		
  		 $SQL="UPDATE tblChqReq SET ";
      	 	 $SQL.= $str." WHERE ID=".$ID;
      	 
      	 	//echo "<BR>".$SQL;
      	 
      	 	$result=mysqli_query($insightDBLink,$SQL);
  		
  		
  		//check if all approver approve the request
      		$SQL="SELECT OffSet, NoOfApprover, Status1, Status2, Status3
        		FROM tblChqReq
        		WHERE ID= '$ID' ";
      		$result=mysqli_query($insightDBLink,$SQL);
      		$chkrow=mysqli_fetch_object($result);
    
      		$num=$chkrow->NoOfApprover;
      		$allappr=0;
      		$offset=$chkrow->OffSet;
      		
      		
      		//=================================
       		//modified by karen 2004-11-30
      		$SQL="SELECT FinApprover FROM tblChqReq where ID='$ID'";
      		$fa_res=mysqli_query($insightDBLink,$SQL);
      		$fa_row=mysqli_fetch_object($fa_res);
      		//=================================
      	
      		if($num==1){
        		if($chkrow->Status1=='A'){
        			
        			$SQL="UPDATE tblChqReq
            				SET FormStatus='VF'
            				WHERE ID= '$ID' ";
          			$result=mysqli_query($insightDBLink,$SQL);
          			$allappr=1;
          			if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          			
          			/*
          			//=================================
        		  	//modified by karen 2004-11-30
        		  	if($fa_row->FinApprover!='NA') EmailToFinAppr();
        		  	//=================================
        		  	*/
        		  	//modified by karen 2004-12-17
        		  	EmailToVeri();
        		}  
      		}
      		else if ($num==2){
        		if($chkrow->Status1=='A' && $chkrow->Status2=='A'){
          	
        	  		$SQL="UPDATE tblChqReq
            				SET FormStatus='VF'
            				WHERE ID= '$ID' ";
          			$result=mysqli_query($insightDBLink,$SQL);
          			$allappr=1;
          			if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          			
          			/*
          			//=================================
        		  	//modified by karen 2004-11-30
        		  	if($fa_row->FinApprover!='NA') EmailToFinAppr();
        		  	//=================================
        			*/
        			//modified by karen 2004-12-17
        		  	EmailToVeri(); 
        		}  
      		}
      		else if ($num==3){
        		if($chkrow->Status1=='A' && $chkrow->Status2=='A' && $chkrow->Status3=='A'){
          		
        	  		//modified by karen 2004-10-09 - FormStatus='WF'	
        	  		$SQL="UPDATE tblChqReq
        	    			SET FormStatus='VF'
        	    			WHERE ID= '$ID' ";
        	  		$result=mysqli_query($insightDBLink,$SQL);
        	  		$allappr=1;
        	  		if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
        	  		
        	  		/*
        	  		//=================================
        		  	//modified by karen 2004-11-30
        		  	if($fa_row->FinApprover!='NA') EmailToFinAppr();
        		  	//=================================
        			*/
        			//modified by karen 2004-12-17
        		  	EmailToVeri();
        		}
      		}
      		
      	//modified by karen 2004-10-09
      	}//end if-else
      	
  	}//end if status='A'
    
     
     if(!$err){
     	$msg = "<img src='/images/okay-icon.gif'>Record is $status_name!!<br>";
  	$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
    
    	//============================
  	//modified by karen 2004-09-06
  	if($USD_Tol>100000){
       		$msg.= "<font size='2' color='red'><br><br>IMPORTANT : Since the total amount is greater than US$100,000, the user should get further approval from PCCW group finance upon EVO approval!!</font><p>";
  	}
  	//============================
  
     }//end if
  }
  
//=========================================== 
// modified by karen 2004-09-23
// send to processor
function EmailToProc(){
global $insightDBLink;
  
   
   global $requester;
   //global $Fin_Verifier;
   global $ID;
   global $crref;
   global $ReqDate;
   global $PurchaseType;
   global $PurchaseID;
   global $Processor;
   //modified by karen 2004-10-13
   global $Processor_2;
   global $PHP_AUTH_USER;
   
 	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
 
   global $Verifier;
   global $server_path;
global $insight_root;
   
    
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
  
   //get processor email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   
   //modified by karen 2004-10-13
   //get payment processor email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor_2'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
   
   $Type=$approw->Type;
   
   // subject
    //===============================
    //modified by karen 2004-10-21
    if($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
    //===============================
   
   $subject .= "Payment Requisition : ".$crref." is waiting for your process";

   // sender mail 
   $headers = $reqrow->Email;
  
   // message
   //========================================
   //modified by karen 2004-10-21
  if($approw->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
 //========================================
   $message .= "This is the email application from ";
  
  $message .= $headers." who is waiting for your process\r\n\n";
  
  $message .= "Reference number : ";
  $message .= $crref."\r\n";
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
  	      WHERE ChqReqID='$ID'";	
  	    /*  
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";	
             */ 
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
            	  	
            	    /*	
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid, 
                      		tblSWO.serviceserial 
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	    */
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
            		  //modified by karen 2004-10-05
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================
 
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
  if($approw->Type=='Cost'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowApprove.php?ID=";
  }
  else if($approw->Type=='Cost_R'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?Act=view&ID=";
   }
   else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowApprove.php?ID=";
   }  
   $message .= $ID."&Action=new&Frm=Outlook\r\n\n";
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
  }

//modified by karen 2004-09-23 
//===========================================   
  
  
//modified by karen 2004-09-23
function EmailToFinAppr(){
global $insightDBLink;
 	
 	
  global $server_path;
global $insight_root;
  global $PHP_AUTH_USER;
  global $HoldReason;
  
  global $tmp_ccy;
  global $ChqAmt;
  
  	
  global $requester;
  global $ID;
    	
  global $Approver;
  global $Approver1;
  global $Approver2;
  global $Approver3;
  global $FinApprover;
    	
    	
    	
    	
    	global $crref;
    	global $ReqDate;
    	
    	global $server_path;
global $insight_root;
    	
        global $formtype;
        
        
        global $PurchaseType;
        global $PurchaseID;
        
        global $Description;
        global $Vendor;
        global $Payee;
        global $DueDate;
        global $CircuitInfo;
        
        
         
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
   
  
  	//create FIN. approver email 
  	$SQL="SELECT Email FROM tblStaffInfo
  	  WHERE LoginName='$FinApprover'";
  	//echo "<BR>SQL=".$SQL;
  	$result=mysqli_query($insightDBLink,$SQL);
   	$row=mysqli_fetch_object($result);
  	$recipient[]=$row->Email;
  	
  	
  
  
  	$SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
  	//echo "<BR>".$SQL;
  	$sql_res=mysqli_query($insightDBLink,$SQL);
 	$matchrow=mysqli_fetch_object($sql_res);
 	
 	 // subject
 	//===============================
    	//modified by karen 2004-10-21
    	if($matchrow->UrgentReason) $subject = "*** URGENT CASE *** ";
    	//===============================
 	 $subject .= "Payment Requisition Application : ".$crref." is waiting for your approval (Financial)";

	  // sender mail 
	  $headers = $reqrow->Email;
  
  	
	  // message
	//========================================
   	//modified by karen 2004-10-21
  	if($matchrow->UrgentReason){
  		$message .= "********************\r\n";
  		$message .= "Urgent Case !!!!!!!\r\n";
  		$message .= "********************\r\n";
  	}
 	//========================================
	  $message .= "This is the email application from ";
	  $message .= $headers." who is waiting for your (Financial) approval\r\n\n";
	  $message .= "Reference number : ";
	  $message .= $crref."\r\n";
	  $message .= "Request Date : ".$ReqDate."\r\n";
	  $message .= "Requester : ".$FromTitle."\r\n\n";
	  
  	  $message .= "Type : $formtype";
 	  if($formtype=='Cost' || $formtype=='Cost_R' || $formtype=='General') $message .=" ($PurchaseType)";
 	  else if($formtype=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $tmp_ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($CircuitInfo=='Y'){
  	   $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";	
  	    /*  	
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";	
            */  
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
            	  	
            	      /*	
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid, 
                      		tblSWO.serviceserial 
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
            		  //modified by karen 2004-10-05
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  	  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 
 	 
 		 //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     $SQL="Select Veri_Comments, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier : ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================

        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
 
  	if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
 	 }
 	 
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 //end - modified by karen 20004-07-13
  	 
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&FinAppr=1&Frm=Outlook\r\n\n";
  
  	 
  	 //=============================
  	 //modified by karen 2004-11-16
  	 $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  	 if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
 	 }
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
 	 }
 	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&FinAppr=1\r\n\n";
  	 //=======================
  	 
  	 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
//end modified by karen 2004-09-23  
  
  function EmailNotify($ID,$status){
global $insightDBLink;
  
  global $server_path;
global $insight_root;
  global $status_name;
  global $requester;
  global $PHP_AUTH_USER;
  global $HoldReason;
  
  //============================
  //modified by karen 2004-09-06
  global $Ccy;
  global $ChqAmt;
  //============================
  
   //modified by karen 2004-10-18
  global $Appr1_Comments;
  global $Appr2_Comments;
  global $Appr3_Comments;
  global $FinAppr_Comments;
  
   //==================================================
    //modified by karen 2004-09-06
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       		WHERE LoginName='$requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);
     $ccy_row=mysqli_fetch_object($ccy_result);
     if($Ccy=='') $tmp_Ccy=$ccy_row->Ccy;
     else $tmp_Ccy=$Ccy;
     
     //1 - get USD rate
     $SQL="SELECT Rate from tblExchange where CurrencyFrom='$tmp_Ccy' and CurrencyTo='USD'";
     $res=mysqli_query($insightDBLink,$SQL);
     $row=mysqli_fetch_object($res);
     $usd_rate=$row->Rate;
     //echo "<BR>usd rate=".$usd_rate;
	
     //2 - calculate the tol in USD
     $USD_Tol=$ChqAmt*$usd_rate;
     //echo "<BR>usd tol=".$USD_Tol;
     
    //==================================================
   
  //=====================================
  //Create array for staff name
  //=====================================
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, Email
  		FROM tblStaffInfo
  		ORDER By LoginName";
  $res=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($res)){
  		$login=$row->LoginName;
  		if($row->StaffNickname=='')
    			$staff=$row->StaffNameLast." ".$row->StaffNameFirst;
  		else
    			$staff=$row->StaffNickname." ".$row->StaffNameLast;
  		
  		$StaffName[$login]=$staff;
  		$StaffEmail[$login]=$row->Email;
  }//end while
  
  // Get Requester & Approver Email
  $request_name = $StaffName[$requester];
  $request_email = $StaffEmail[$requester];
  $recipient[] = $request_email;
  
  //echo "<Br>rec=".$recipient[0];
  
  
   //=================================
    //modified by karen 2004-10-19
    if($status=='D' || $status=='H'){
    	//need to send alert to verifier, fin. verifier and all approvers
    	//modified by karen 2005-05-04 send to verifier 2 and verifier 3 also
    	$SQL="SELECT 
    		VerifiedBy, VerifiedBy2, VerifiedBy3, FinVerifiedBy,
    		Approver1, Status1,
    		Approver2, Status2,
    		Approver3, Status3,
    		v1.Email as Veri_Email, 
    		v2.Email as FinVeri_Email,
    		v3.Email as Veri_Email2,
    		v4.Email as Veri_Email3,
    		a1.Email as Appr1_Email,
    		a2.Email as Appr2_Email,
    		a3.Email as Appr3_Email
    		FROM tblChqReq
    		LEFT JOIN tblStaffInfo v1 on v1.LoginName=tblChqReq.VerifiedBy
    		LEFT JOIN tblStaffInfo v2 on v2.LoginName=tblChqReq.FinVerifiedBy
    		LEFT JOIN tblStaffInfo v3 on v3.LoginName=tblChqReq.VerifiedBy2
    		LEFT JOIN tblStaffInfo v4 on v4.LoginName=tblChqReq.VerifiedBy3
    		LEFT JOIN tblStaffInfo a1 on a1.LoginName=tblChqReq.Approver1
    		LEFT JOIN tblStaffInfo a2 on a1.LoginName=tblChqReq.Approver2
    		LEFT JOIN tblStaffInfo a3 on a1.LoginName=tblChqReq.Approver3
    		WHERE tblChqReq.ID='$ID'
    		";
    	$prev_res=mysqli_query($insightDBLink,$SQL);
    	$prev_row=mysqli_fetch_object($prev_res);
    	if($prev_row->Veri_Email) {
    		$recipient[]=$prev_row->Veri_Email;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->VerifiedBy];
    	}
    	if($prev_row->Veri_Email2) {
    		$recipient[]=$prev_row->Veri_Email2;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->VerifiedBy2];
    	}
    	if($prev_row->Veri_Email3) {
    		$recipient[]=$prev_row->Veri_Email3;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->VerifiedBy3];
    	}
    	if($prev_row->FinVeri_Email) {
    		$recipient[]=$prev_row->FinVeri_Email;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->FinVerifiedBy];
    	}
    	if($prev_row->Appr1_Email && $prev_row->Status1=='A' && $prev_row->Approver1!='$PHP_AUTH_USER') {
    		$recipient[]=$prev_row->Appr1_Email;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->Approver1];
    	}
    	if($prev_row->Appr2_Email && $prev_row->Status2=='A' && $prev_row->Approver2!='$PHP_AUTH_USER'){
    		$recipient[]=$prev_row->Appr2_Email;
    		$copy_str.="\r\nCopy to : ".$StaffName[$prev_row->Approver2];
    	}
    	if($prev_row->Appr3_Email && $prev_row->Status3=='A' && $prev_row->Approver3!='$PHP_AUTH_USER'){
    		 $recipient[]=$prev_row->Appr3_Email;
    		 $copy_str.="\r\nCopy to : ".$StaffName[$prev_row->Approver3];
    	}
    }//end if
    //=================================
  
  
  $approver_name = $StaffName[$PHP_AUTH_USER];
  $approver_email = $StaffEmail[$PHP_AUTH_USER];
  $headers = $approver_email;
  $from_title = $approver_name;
  
  
  
  //subject
  $subject = "Your Payment Requisition Application : CR".sprintf("%06d",$ID)." is $status_name";
  
  // message
  $message .= "To : ".$request_name;
  $message .= $copy_str."\r\n\n";
  
  $message .= "This is to notify you that your email application is $status_name by $approver_name\r\n\n";
  $message .= "Reference number : CR".sprintf("%06d",$ID)."\r\n\n";
  if($status=='H'){
    		$message .= "Hold Reason : $HoldReason\r\n";
  }
  
    //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================
    
   //=======================================================
    //modified by karen 2004-09-06
    if($USD_Tol>100000){
    	 $message .= "==============================================================\r\n";
  	 $message .="IMPORTANT : Since the total amount greater than US$100,000, you should get further approval from PCCW group finance upon EVO approval Please consult our finance department!!\r\n";
         $message .= "==============================================================\r\n";
    }
    //=======================================================
  
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
    
  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?ID=$ID&Act=view&Frm=Outlook\r\n\n";
  
  
  // here I send the email
  if(smtp_mail($recipient, $subject, $message, $headers, $from_title)){
     	$send=1;
      	return true;
  }else{
     	$send=0;
      	return false;
  }//end if-else  
  
} //end function EmailNotify


  //============================
  //modified by karen 2004-12-22
  function EmailToVeri(){
global $insightDBLink;

 
 
 //modified by karen 2004-10-08
 global $ID;
 global $VerifiedBy;
 global $Fin_Verifier;
 global $requester;
 //============================
  
 
  global $server_path;
global $insight_root;
  
  //=====================================
  //Create array for staff name
  //=====================================
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, Email
  		FROM tblStaffInfo
  		ORDER By LoginName";
  $res=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($res)){
  		$login=$row->LoginName;
  		if($row->StaffNickname=='')
    			$staff=$row->StaffNameLast." ".$row->StaffNameFirst;
  		else
    			$staff=$row->StaffNickname." ".$row->StaffNameLast;
  		
  		$StaffName[$login]=$staff;
  		$StaffEmail[$login]=$row->Email;
  }//end while
  
  // Get Requester & Approver Email
  $request_name = $StaffName[$requester];
  $request_email = $StaffEmail[$requester];
  $headers = $request_email;
  $from_title = $request_name;

//=====================================================
 //modified by karen 2004-09-20 - add VerifiedBy, FinVerifiedBy  
// get details from table
       $SQL = "SELECT a.ReqDate,a.CRRefNo, a.Type, a.NoOfApprover, a.Requester, 
       		a.VerifiedBy, a.FinVerifiedBy,
       		a.Approver1, a.Approver2, a.Approver3,a.CRRefNo,a.PurchaseType,
       		c.ACName,a.DueDate,a.Ccy, a.ChqAmt,a.Description,a.Vendor,
       		d.CoName AS VendorName,a.Payee,
       		concat(b.StaffNameLast,',',b.StaffNameFirst,',',b.StaffNickname) as RequesterName 
       		FROM tblChqReq a 
       		LEFT JOIN tblStaffInfo b ON b.LoginName=a.Requester 
       		LEFT JOIN tblChqReqSer c ON c.ACCode=a.PurchaseType 
       		LEFT JOIN tblVendor d ON d.ID=a.Vendor 
       		WHERE a.ID='$ID'";

  $result=mysqli_query($insightDBLink,$SQL);
  $approw=mysqli_fetch_object($result);

        $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       		WHERE LoginName='$approw->Requester'";
        $ccy_result=mysqli_query($insightDBLink,$SQL);
        $ccy_row=mysqli_fetch_object($ccy_result);


        $Type=$approw->Type;
        $PurchaseType=$approw->ACName;
        $DueDate=$approw->DueDate;
        if($approw->Ccy=='') $Ccy=$ccy_row->Ccy;
        else $Ccy=$approw->Ccy;
        $ChqAmt=$approw->ChqAmt;
        $Description=$approw->Description;
        $Vendor=$approw->VendorName;
        $Payee=$approw->Payee;
        $ReqDate=$approw->ReqDate;
        $ReqDate=date("Y-m-d", $ReqDate);


	$fin_verifier_name = $StaffName[$Fin_Verifier];
  	$fin_verifier_email = $StaffEmail[$Fin_Verifier];
  	$recipient[] = $fin_verifier_email;



  
  
  //===========================================
  //modified by karen 2004-10-08
  //subject
  
  //===========================================
  //modified by karen 2004-10-21
   $SQL="SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $urg_res=mysqli_query($insightDBLink,$SQL);
   $urg_row=mysqli_fetch_object($urg_res);
 	
   // subject
   //modified by karen 2004-10-21
   if($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
  //===========================================
  
  $subject .= "Payment Requisition Application : CR".sprintf("%06d",$ID)." is waiting for your verification (Financial)";
 
 //===========================================
 //modified by karen 2004-10-21
  if($urg_row->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
 //===========================================
   
 $message .= "This is the email application from $request_name who is waiting for your ";
 
 $message .= "(Financial) verification\r\n\n";
 
  
  
  
  //===========================================
  
  // message
  $message .= "Reference number : CR".sprintf("%06d",$ID)."\r\n";
  $message .= "Request Date : ".$approw->ReqDate."\r\n";
  $message .= "Requester : ".$approw->RequesterName."\r\n";
  $message .= "Type : $Type";
   if($Type=='Cost' || $Type=='Cost_R') $message .=" ($PurchaseType)";
  $message .= "\r\n";
  $message .= "Amount : $Ccy $ChqAmt\r\n";
  $message .= "Payment Description : ".$Description."\r\n";
  
  
  //Get data of circuit payment details
  	$SQL="SELECT 
  			tblChqReq_RCost_Details.CustomerID,
  			tblChqReq_RCost_Details.PartnerID,
  			tblChqReq_RCost_Details.InvoiceNo,
  			tblChqReq_RCost_Details.CircuitID,
  			tblChqReq_RCost_Details.PayType,
  			tblChqReq_RCost_Details.Ccy,
  			tblChqReq_RCost_Details.OutStanding,
  			tblChqReq_RCost_Details.Amount,
  			tblChqReq_RCost_Details.Justification,
  			tblChqReq_RCost_Details.PayFrm,
  			tblChqReq_RCost_Details.PayTo,
  			tblChqReq_RCost_Details.PayAll,
  			tblChqReqSer.ACName,
  			tblPartnerXCharge.ID AS ChargeID,
  			CONCAT(tblSale.CustomerID,'-',tblSale.CircuitID,'-',tblSale.CircuitPrefix) AS Format_CircuitID
  		FROM tblChqReq_RCost_Details
  		left join tblSale on tblSale.CircuitID=tblChqReq_RCost_Details.CircuitID
  		LEFT JOIN tblChqReqSer ON tblChqReqSer.ACCode=tblChqReq_RCost_Details.PayType
  		LEFT JOIN tblPartnerXCharge ON tblPartnerXCharge.Description=tblChqReqSer.ACName
  		WHERE ChqReqID='$ID'
  		";
  	$res=mysqli_query($insightDBLink,$SQL);
  	while($cir_row=mysqli_fetch_object($res)){
  		$View_CustID[]=$cir_row->CustomerID;
  		$View_PtnrID[]=$cir_row->PartnerID;
  		$View_CirID[]=$cir_row->CircuitID;
  		$View_FormatCirID[]=$cir_row->Format_CircuitID;
  		$View_ChargeID[]=$cir_row->ChargeID;
  		$View_Ccy[]=$cir_row->Ccy;
  		$View_OutStand[]=$cir_row->OutStanding;
  		$View_Amount[]=$cir_row->Amount;
  		$View_Justification[]=$cir_row->Justification;
  		$View_PayFrm[]=$cir_row->PayFrm;
  		$View_PayTo[]=$cir_row->PayTo;
  		$InvoiceNo=$cir_row->InvoiceNo;
  		
  	}//end while
  	$tol=sizeof($View_CustID);
  	$PartnerID=$View_PtnrID[0];
  
  // -----------------------------------------------------
  // generate list of payment details.
  // -----------------------------------------------------

 //==================================================================
 //Create customer array
      $SQL="SELECT ID, CustomerName FROM tblCustomer ORDER by ID";
      $res=mysqli_query($insightDBLink,$SQL);
      while($row=mysqli_fetch_object($res)){
      	$CustID[]=$row->ID;
      	$CustName[$row->ID]=$row->CustomerName;
      }
 //==================================================================
 //Create Payment Desc array
      $SQL="SELECT 
      		tblPartnerXCharge.ID,
      		tblChqReqSer.ACName,
      		tblChqReqSer.ACCode
      	FROM tblChqReqSer
      	LEFT JOIN tblPartnerXCharge ON tblPartnerXCharge.Description=tblChqReqSer.ACName
      	";
      $res=mysqli_query($insightDBLink,$SQL);
      while($row=mysqli_fetch_object($res)){
      	$PayDescID[]=$row->ID;
      	$PayDescACCode[$row->ID]=$row->ACCode;
      	$PayDescACName[$row->ID]=$row->ACName;
      }
   //==================================================================
   //Create Sale status array
    $SQL="SELECT ID, StatusName FROM tblSaleStatus
      		ORDER By ID";
    $res=mysqli_query($insightDBLink,$SQL);
    while($row=mysqli_fetch_object($res)){
      	$StatusName[$row->ID]=$row->StatusName;
    }
      		
    			
    if($tol){
      	  $message .= "\nDetails:\r\n";
      	  $message .= "=========\r\n";
      	  for($i=0;$i<$tol;$i++){
		$tmpCustID=$View_CustID[$i];
  		$tmpCirID=$View_CirID[$i];
  		$tmpFormatCirID=$View_FormatCirID[$i];
  		$tmpChargeID=$View_ChargeID[$i];
  		$tmpCoverFrm=$View_PayFrm[$i];
  		$tmpCoverTo=$View_PayTo[$i];
		$tmpCcy=$View_Ccy[$i];
		$tmpOutStand=$View_OutStand[$i];
  		$tmpPayment=$View_Amount[$i];
  		$tmpJustification=$View_Justification[$i];
  					
		$message .="Customer: ".$CustName[$tmpCustID]."\r\n";
		$message .="CircuitID: ".$tmpFormatCirID."\r\n";
		$message .="Description: ".$PayDescACName[$tmpChargeID]."\r\n";
		$message .="Cover Period: ".$tmpCoverFrm." to ".$tmpCoverTo."\r\n";
		$message .="Outstanding: ".$tmpCcy." ".$tmpOutStand."\r\n";	
		$message .="Payment: ".$tmpCcy." ".$tmpPayment."\r\n";
		if($tmpJustification){
			$message .="Justification: ".$tmpJustification."\r\n";
		}
		$message .="\n";
	  }//end for
          
    }//end if 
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


  //modified by karen 2004-10-08
  //subject
  
  //$message .= $server_path."/eForm/Finance/CR/CostR_ShowSubmit.php?FinVeri=1&ID=$ID&Act=view&Frm=Outlook&New=1\r\n\n";

 
	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?ID=$ID&Act=view&FinVeri=1&New=1&Frm=Outlook&New=1\r\n\n";
 
 /*
  		$message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?ID=";
  		$message .= $ID."&Action=new";
*/
  
  
  // here I send the email
  if(smtp_mail($recipient, $subject, $message, $headers, $from_title)){
      $send=1;
      return true;
  }else{
      $send=0;
      return false;
  }  
} //end function EmailToVeri



//modified by karen 2005-01-26
function EmailToAppr(){
global $insightDBLink;
 	
 	
  global $server_path;
global $insight_root;
  global $PHP_AUTH_USER;
  global $HoldReason;
  
  global $tmp_ccy;
  global $ChqAmt;
  
  	
  global $requester;
  global $ID;
    	
  global $Approver;
  global $Approver1;
  global $Approver2;
  global $Approver3;
  global $FinApprover;
    	
    	
    	
    	
    	global $crref;
    	global $ReqDate;
    	
    	global $server_path;
global $insight_root;
    	
        global $formtype;
        
        
        global $PurchaseType;
        global $PurchaseID;
        
        global $Description;
        global $Vendor;
        global $Payee;
        global $DueDate;
        global $CircuitInfo;
   
   global $Appr1_Comments;
   global $Appr2_Comments;
   global $Appr3_Comments;
        
        
         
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
   
  
  	//create approver email array
  	$SQL="SELECT tblStaffGps.LoginName, tblStaffInfo.Email
  		FROM tblStaffGps
  		LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
  		WHERE GroupID='CR'
  		ORDER BY StaffNameLast ASC";
  	$result=mysqli_query($insightDBLink,$SQL);
   
  	while($row=mysqli_fetch_object($result)){
  	  $LoginName[] = $row->LoginName;
  	  $Email[]=$row->Email;
  	  $total++;
    
  	} //end while
  
  	
  	
  	for($i=0;$i<$total;$i++){
    
  	  if($Approver==1){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];      
  	    }
  	  }
  	  else if($Approver==2){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver2){
  	      $appr2=$LoginName[$i];
  	      $appr2email=$Email[$i];
  	    }
  	  }
  	  else if($Approver==3){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver2){
  	      $appr2=$LoginName[$i];
  	      $appr2email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver3){
  	      $appr3=$LoginName[$i];
  	      $appr3email=$Email[$i];
  	    }
  	  }
  	}
  
  
  	//==============================================
  	//modified by karen 2005-01-21
  	if($Approver1==$PHP_AUTH_USER){
  		if($Approver2) $recipient[] = $appr2email;
  		else if($Approver3) $recipient[] = $appr3email;
  	}else if($Approver2==$PHP_AUTH_USER){
  		if($Approver3) $recipient[] = $appr3email;
  	}
  
  	//==============================================
  	
  
  
  	$SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
  	//echo "<BR>".$SQL;
  	$sql_res=mysqli_query($insightDBLink,$SQL);
 	$matchrow=mysqli_fetch_object($sql_res);
 	
 	 // subject
 	//===============================
    	//modified by karen 2004-10-21
    	if($matchrow->UrgentReason) $subject = "*** URGENT CASE *** ";
    	//===============================
 	 $subject .= "Payment Requisition Application : ".$crref." is waiting for your approval";

	  // sender mail 
	  $headers = $reqrow->Email;
  
  	
	  // message
	//========================================
   	//modified by karen 2004-10-21
  	if($matchrow->UrgentReason){
  		$message .= "********************\r\n";
  		$message .= "Urgent Case !!!!!!!\r\n";
  		$message .= "********************\r\n";
  	}
 	//========================================
	  $message .= "This is the email application from ";
	  $message .= $headers." who is waiting for your approval\r\n\n";
	  $message .= "Reference number : ";
	  $message .= $crref."\r\n";
	  $message .= "Request Date : ".$ReqDate."\r\n";
	  $message .= "Requester : ".$FromTitle."\r\n\n";
	  
  	  $message .= "Type : $formtype";
 	  if($formtype=='Cost' || $formtype=='Cost_R' || $formtype=='General') $message .=" ($PurchaseType)";
 	  else if($formtype=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $tmp_ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($CircuitInfo=='Y'){
  	   $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";	
  	    /*  	
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";	
            */  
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
            	  	
            	      /*	
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid, 
                      		tblSWO.serviceserial 
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
            		  //modified by karen 2004-10-05
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  	  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 
 	 
 		 //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================

        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
 
  	if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
 	 }
 	 
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 //end - modified by karen 20004-07-13
  	 
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&Frm=Outlook\r\n\n";
  
  	 
  	 //=============================
  	 //modified by karen 2004-11-16
  	 $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  	 if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
 	 }
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
 	 }
 	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new\r\n\n";
  	 //=======================
  	 
  	 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
//end modified by karen 2004-09-23 
  
  //RAVI RAI ADDED 7 AUG 2006 

// send to CEO APPROVER
function EmailToCEOApprover(){
global $insightDBLink;
  
   
   global $requester;
   global $Fin_Verifier;
   global $ID;
   global $crref;
   global $ReqDate;
   global $PurchaseType;
   global $PurchaseID;
   global $Processor;
   global $Processor_2;
   global $PHP_AUTH_USER;
   global $CEO_Approver;
   
 	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
 
   global $Verifier;
   global $server_path;
global $insight_root;
   global $formtype;
   
   
    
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
  
   //get processor email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$CEO_Approver'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   
   //get payment processor email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor_2'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
   
   $Type=$approw->Type;
   
   // subject
   //===============================
   //modified by karen 2004-10-21
   if($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
   //===============================
   
   
   $subject .= "Payment Requisition : ".$crref." is waiting for your Approval (CEO)";

   // sender mail 
   $headers = $reqrow->Email;
  
   // message
   //========================================
   //modified by karen 2004-10-21
    if($approw->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
    }
   //========================================
   
   $message .= "This is the email application from ";
  
  $message .= $headers." who is waiting for your Approval(CEO)\r\n\n";
  
  $message .= "Reference number : ";
  $message .= $crref."\r\n";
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
  	      WHERE ChqReqID='$ID'";	
  	    
  	    /*  	
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";	
            */
  	    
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
            	  	
            	      /*	
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid, 
                      		tblSWO.serviceserial 
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */	
            	      
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
            		  //modified by karen 2004-10-05
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 
     //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     //=========================================
     //modified by karen 2005-01-21
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     //=========================================
     //modified by karen 2005-01-21
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     //=========================================
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================
 
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================ 
 
 
  	if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
 	 }
 	 
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 //end - modified by karen 20004-07-13
  	 
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&CeoAppr=1&Frm=Outlook\r\n\n";
  

  	
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
  }


//RAVI RAI ADDED 7 AUG 2006 

//=========================================== 

?>






<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--

function exitbtn(){
<?php  if($Frm!='Outlook'){ ?>		
  opener.history.go(0);
<?php  } ?>
  window.close();
}


//-->
</script>

<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<CENTER>
	   <p>	
	   <font><?php  echo $msg; ?></font>
        <p>
        <?php  if($err){ ?>
                 <a href="javascript:window.history.go(-1);">Back</a> |
                 <a href='javascript:exit2();'>Exit</a>
	  <?php   }else { //button(exitbtn); ?>
 			  <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php 
}
?>

</CENTER>
</BODY>
</HTML>






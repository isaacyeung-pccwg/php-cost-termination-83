<?php 
 // $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
 // include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php   
  $SQL="SELECT tblChqReq.ID, tblChqReq.ReqDate, tblChqReq.CRRefNo , 
  	tblChqReq.CreatedBy, tblChqReq.Requester, tblChqReq.Position, tblChqReq.Department,
  	tblChqReq.Type, tblChqReq.PurchaseType, tblChqReq.DueDate, tblChqReq.CapexID,
  	tblChqReq.POID, tblChqReq.RecRef, tblChqReq.NoRecReason, tblChqReq.CircuitInfo,
  	tblChqReq.Ccy, tblChqReq.Rate, tblChqReq.PayType, tblChqReq.ChqAmt, tblChqReq.Description,
  	tblChqReq.Vendor, tblChqReq.Payee, tblChqReq.OffSet, tblChqReq.OffSetAmt, tblChqReq.OffSetReceived,
  	tblChqReq.AllocNo, tblChqReq.PayMethod, tblChqReq.PayDesc, tblChqReq.NoOfApprover,
  	tblChqReq.Approver1, tblChqReq.Date1, tblChqReq.Status1,
  	tblChqReq.Approver2, tblChqReq.Date2, tblChqReq.Status2,
  	tblChqReq.Approver3, tblChqReq.Date3, tblChqReq.Status3,
  	tblChqReq.ProcessedBy, tblChqReq.ProcessDate, tblChqReq.ProcessStatus,
  	tblChqReq.FormStatus, tblChqReq.HoldReason,
  	tblVendor.CoName AS Vendor , tblChqReq.FinApprover, tblChqReq.FinApprDate, tblChqReq.FinApprStatus, tblChqReq.CEOApprover, tblChqReq.CEOApprDate, tblChqReq.CEOAppStatus
  FROM tblChqReq
  LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
  WHERE tblChqReq.ID= '$ID'";
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  
  
  
 
   
  //create status array
  $SQL="SELECT *
  FROM tblAppStatus";
  $result=mysqli_query($insightDBLink,$SQL);
  while($statusrow=mysqli_fetch_object($result)){
    $StatusID[]=$statusrow->ID;
    $StatusName[]=$statusrow->StatusName;
  }

if ($matchrow->Approver1) $app_sql=" OR LoginName='$matchrow->Approver1'";
  if ($matchrow->Approver2) $app_sql.=" OR LoginName='$matchrow->Approver2'";
  if ($matchrow->Approver3) $app_sql.=" OR LoginName='$matchrow->Approver3'";
  if ($matchrow->ProcessedBy) $app_sql.=" OR LoginName='$matchrow->ProcessedBy'";
  if ($matchrow->FinApprover) $app_sql.=" OR LoginName='$matchrow->FinApprover'";
  if ($matchrow->CEOApprover) $app_sql.=" OR LoginName='$matchrow->CEOApprover'";
  
  
  // create array list for english name, login, dept & position
  $SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname, OfficeLocation, 
  	tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblCountry ON tblCountry.ID=tblStaffInfo.OfficeLocation
  WHERE LoginName='$matchrow->Requester' $app_sql
  ORDER by StaffNameLast ASC";

  $result=mysqli_query($insightDBLink,$SQL);
  
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

    $EnglishName[]=$StaffNameEnglish;
    $LoginName[]=$row->LoginName;
    $Local_Ccy[]=$row->Ccy;
    
  } //end while
   
     
  for($i=0;$i<sizeof($LoginName);$i++){
    
    if($LoginName[$i]==$matchrow->Requester){
      $requester=$EnglishName[$i];
      $currency=$Local_Ccy[$i];
    }
    
  
  }
  
  $numapp=$matchrow->NoOfApprover;
  
  for($i=0;$i<sizeof($LoginName);$i++){
    if($numapp==1){
      if($LoginName[$i]==$matchrow->Approver1){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
    }
    else if($numapp==2){
     
      if($LoginName[$i]==$matchrow->Approver1){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->Approver2){
        $approver2=$EnglishName[$i];
        $approver2id=$LoginName[$i];
      }
    }
    else if($numapp==3){
      
      if($LoginName[$i]==$matchrow->Approver1){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->Approver2){
        $approver2=$EnglishName[$i];
        $approver2id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->Approver3){
        $approver3=$EnglishName[$i];
        $approver3id=$LoginName[$i];
      }
   }

   if($LoginName[$i]==$matchrow->FinApprover){
        $FinApprover=$EnglishName[$i];
        $FinApproverID=$LoginName[$i];
      }
	 
	  if($LoginName[$i]==$matchrow->CEOApprover){
        $CEO_Approver=$EnglishName[$i];
        $CEO_ApproverID=$LoginName[$i];
      }
  }

 
   
  if($matchrow->ProcessStatus=='P' || $matchrow->ProcessStatus=='D' ||
     $matchrow->ProcessStatus=='C'){
    
    for($i=0;$i<sizeof($LoginName);$i++){
      if($LoginName[$i]==$matchrow->ProcessedBy){
          $processedby=$EnglishName[$i];
          $processedid=$LoginName[$i];
        }
    }
  }
  /*
  if($matchrow->CapexID){
    $SQL="SELECT CPRefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
          FROM tblCapex WHERE ID='$matchrow->CapexID'";
    $result=mysqli_query($insightDBLink,$SQL);
    $cprow=mysqli_fetch_object($result); 
    $cptol=$cprow->Tol1+$cprow->Tol2+$cprow->Tol3+$cprow->Tol4+
           $cprow->Tol5+$cprow->Tol6+$cprow->Tol7+$cprow->Tol8;
  }
  if($matchrow->POID){
    
    $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
          FROM tblPO WHERE ID='$matchrow->POID'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    $porow=mysqli_fetch_object($result); 
    $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
           $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
  }
  
  if($matchrow->Type=='Capex'){
    $SQL="SELECT Name FROM tblCapexSer
          WHERE BudgetNo='$matchrow->PurchaseType'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result); 
    $purchasetype=$typerow->Name;
    //$purchaseid=$Capextype;
  }else if($matchrow->Type=='General'){
    $SQL="SELECT ACName FROM tblChqReqSer
          WHERE ACCode='$matchrow->PurchaseType'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result); 
    $purchasetype=$typerow->ACName;
    //$purchaseid=$Generaltype;
  }  
  */
?>



<title>Payment requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >


<form name="FrmCA" action="ApprAction.php?ID=<?php  echo $ID ?>" method="post">
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">
<u>Payment Requisition Application</u>
<br>
Reference Number:  <?php  echo $matchrow->CRRefNo; ?>
<br>
Requester: <?php  echo $requester; ?>
<br>
Request Date: <?php  echo $matchrow->ReqDate; ?>
<br>
Payment Amount: <?php  if($matchrow->Ccy)
                    echo $matchrow->Ccy." ".number_format($matchrow->ChqAmt,2); 
                  else
                    echo $currency." ".number_format($matchrow->ChqAmt,2);  ?>
<br>
   No. of Approver: <?php  echo $matchrow->NoOfApprover; ?>
   <br>
   <?php 
      if($matchrow->NoOfApprover>=1){
             
              echo "Approver 1: ";
              echo $approver1." ";
              
              for($i=0;$i<sizeof($StatusID);$i++){
			if($StatusID[$i]==$matchrow->Status1){
		  		echo " ( ".$StatusName[$i]." )";
			}  
	      }
	      echo "";
	      if($matchrow->Status1!='W'){
	        	echo "<br>Action Date: ";
	        	echo $matchrow->Date1."";
	      }  
      }
      if($matchrow->NoOfApprover>=2){
              echo "<br>";
              echo "Approver 2: ";
              echo $approver2." ";
              for($i=0;$i<sizeof($StatusID);$i++){
			if($StatusID[$i]==$matchrow->Status2){
		  		echo " ( ".$StatusName[$i]." )";
			}  
	      }
	      echo "";
	      if($matchrow->Status2!='W'){
	      	echo "<br>Action Date: ";
	        echo $matchrow->Date2."";
	      }  
      }
      if($matchrow->NoOfApprover==3){             
              echo "<br>";
              echo "Approver 3: ";
              echo $approver3." ";
              for($i=0;$i<sizeof($StatusID);$i++){
			if($StatusID[$i]==$matchrow->Status3){
		  		echo " ( ".$StatusName[$i]." )";
			}
	      }
	      echo "";
	      if($matchrow->Status3!='W'){
	        echo "<br>Action Date: ";
	        echo $matchrow->Date3."";
	      }  
       }

   
   echo "<br>";
echo "Finance Approver : ";
if($FinApprover!=''){
	echo $FinApprover;
	for($i=0;$i<sizeof($StatusID);$i++){
		if($StatusID[$i]==$matchrow->FinApprStatus ){
	  		echo " ( ".$StatusName[$i]." )";
		}
	}
}//end of $FinApprover!=''
else echo "----";

if($matchrow->FinApprDate!='' and $matchrow->FinApprDate!='0000-00-00 00:00:00'){
	echo "<BR>";
	echo "Action Date : ".$matchrow->FinApprDate;
}

echo "<br>";
echo "CEO Approver : ";
if($CEO_Approver!=''){
	echo $CEO_Approver;
	for($i=0;$i<sizeof($StatusID);$i++){
		if($StatusID[$i]==$matchrow->CEOAppStatus){
	  		echo " ( ".$StatusName[$i]." )";
		}
	}
}//end of $CEOApprover!=''
else echo "----";

if($matchrow->CEOApprDate!='' and $matchrow->CEOApprDate!='0000-00-00 00:00:00'){
	echo "<BR>";
	echo "Action Date : ".$matchrow->CEOApprDate;
}

   
   
   ?>
   <?php 
   if($matchrow->ProcessStatus=='P' || 
               $matchrow->ProcessStatus=='D' ||
               $matchrow->ProcessStatus=='C'){
      echo "<br>";
      echo "Process By: ";
      echo $processedby." ";
      echo " ( ";
      for($i=0;$i<sizeof($StatusID);$i++){
		if($StatusID[$i]==$matchrow->ProcessStatus){
			echo $StatusName[$i];
		}  
      }  
      echo " )";  
      echo "<br>Process Date: ";
      echo $matchrow->ProcessDate;
      echo "";
   
    }  
   ?>
   <br>
   Form Status: <?php 
                for($i=0;$i<sizeof($StatusID);$i++){
	          	if($StatusID[$i]==$matchrow->FormStatus){
	            		echo $StatusName[$i];
	          	}  
	        }
	        ?>
   
   <br>
   
   <u>Approver Login</u>
   <br>
   Username : <input type="text" name="username">
   <br>
   Password : <input type="text" name="password">
   <br>
   <u>Approver Action</u>
   <br>
   <input type="radio" name="appr_action" value="1">Approve
   <br>
   <input type="radio" name="appr_action" value="2">Deny
   <br>
   <input type="radio" name="appr_action" value="3">Hold
   <br>
   Hold Reason (only for hold option)
   <br>
   <input type="text" name="HoldReason">
   <input type="submit" value="go">

  
</form>


</BODY>
</HTML>

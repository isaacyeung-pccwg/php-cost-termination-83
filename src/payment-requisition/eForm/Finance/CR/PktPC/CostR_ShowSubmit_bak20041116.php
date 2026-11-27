<?php 
  //$GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  //include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  
 
  
  //=====================================
  //Create array for status
  //=====================================
  //create status array
  $SQL="SELECT *
  FROM tblAppStatus";
  $result=mysqli_query($insightDBLink,$SQL);
  while($statusrow=mysqli_fetch_object($result)){
    $StatusID[]=$statusrow->ID;
    $StatusName[]=$statusrow->StatusName;
  }
  
  
  //=====================================
  //Edit or View mode
  //=====================================
  
  	$SQL="SELECT
  		tblChqReq.ReqDate,			
  		tblChqReq.CRRefNo,			
  		tblChqReq.CreatedBy,
  		tblChqReq.Requester,
  		tblChqReq.Position,
  		tblChqReq.Department,
  		tblChqReq.Type,
  		tblChqReq.PurchaseType,
  		tblChqReq.DueDate,
  		tblChqReq.CircuitInfo,
  		tblChqReq.Ccy,
  		tblChqReq.Rate,
  		tblChqReq.PayType,
  		tblChqReq.ChqAmt,
  		tblChqReq.Description,
  		tblChqReq.Vendor,
  		tblChqReq.Payee,
  		tblChqReq.OffSet,
  		tblChqReq.PayMethod,
  		tblChqReq.PayDesc,
  		tblChqReq.NoOfApprover,
  		tblChqReq.Approver1,
  		tblChqReq.Date1,
  		tblChqReq.Status1,
  		tblChqReq.Approver2,	
  		tblChqReq.Date2,
  		tblChqReq.Status2,
  		tblChqReq.Approver3,	
  		tblChqReq.Date3,
  		tblChqReq.Status3,
  		tblChqReq.ProcessedBy,	
  		tblChqReq.ProcessDate,
  		tblChqReq.ProcessStatus,
  		tblChqReq.FormStatus,
  		tblChqReq.HoldReason,
  		tblVendor.CoName AS VendorName
  		FROM tblChqReq
  		LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor
  		WHERE tblChqReq.ID='$ID'		
  			";
  	//echo $SQL;
  	$res=mysqli_query($insightDBLink,$SQL);
  	$matchrow=mysqli_fetch_object($res);
  	
  	
  	
  if ($matchrow->Approver1) $app_sql=" OR LoginName='$matchrow->Approver1'";
  if ($matchrow->Approver2) $app_sql.=" OR LoginName='$matchrow->Approver2'";
  if ($matchrow->Approver3) $app_sql.=" OR LoginName='$matchrow->Approver3'";
  if ($matchrow->ProcessedBy) $app_sql.=" OR LoginName='$matchrow->ProcessedBy'";
  
  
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
  
  	
  	
  
  

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<TITLE>Payment Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


<form name="InputForm" action="CostR_ApprAction.php?ID=<?php  echo $ID ?>" method="post">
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
   <input type="radio" name="approve">Approve
   <input type="radio" name="deny">Deny
   <input type="radio" name="hold">Hold
   <br>
   Hold Reason (only for hold option)
   <br>
   <input type="rext" name="HoldReason">
   <input type="submit" value="go">




</form>

</BODY>
</HTML>




<?php 
// File Holder Joseph Task 28194    
// File Holder Joseph Task no.35656   
//include all inc_payment sub-function
include_once 'inc_payment_sub.php';

$ISPrint = $_GET["ISPrint"] ?? $_POST["ISPrint"] ?? "";
$retain = $_GET["retain"] ?? $_POST["retain"] ?? "";
$NettingFlag = $_GET["NettingFlag"] ?? $_POST["NettingFlag"] ?? "";
$n_invLine = $_GET["n_invLine"] ?? $_POST["n_invLine"] ?? 0;

// payment 页面处理程序
// 表单当前状态 可分为 new edit 和 save 状态
$action = 'new';
// Status 和 Role 列表
$RoleAndStatusArr = getInvoiceStatus();
	 
 
 
  //get status
	// $SQL_co = "select Description from tblGenericCode where CodeCat = 'Status' and CodeType = 'ISStatus' and Sequence =  (SELECT min(CurrentStep) FROM tblISInvLine WHERE InvoiceID = '$_GET[id]') ";
	// $DBT1 = mysqli_query($insightDBLink,$SQL_co);
    // $DBTrow = mysqli_fetch_row($DBT1);
    // $invoice_status = $DBTrow[0];
	
	
	//get next status
	/*$SQL_co = "select Description from tblGenericCode where CodeCat = 'Status' and CodeType = 'ISStatus' and Sequence =  (SELECT min(InvCurrentStep) + 1 FROM tblISInvoice WHERE ID = '$_GET[id]') ";
	$DBT1 = mysqli_query($insightDBLink,$SQL_co);
    $DBTrow = mysqli_fetch_row($DBT1);
    $invoice_status_next = $DBTrow[0];
	
	 //get previous status
	$SQL_co = "select Description from tblGenericCode where CodeCat = 'Status' and CodeType = 'ISStatus' and Sequence =  (SELECT min(InvCurrentStep) - 1 FROM tblISInvoice WHERE ID = '$_GET[id]') ";
	$DBT1 = mysqli_query($insightDBLink,$SQL_co);
    $DBTrow = mysqli_fetch_row($DBT1);
    $invoice_status_previous = $DBTrow[0];
	
	if ($invoice_status_previous == '') {
	$invoice_status_previous = "Save";
	}*/

 //echo $SQL_co;

if(($_POST['issubmit'] ?? "") =='true') {
  // --- --- --- --- --- --- --- --- ---   保存第一层数据    --- --- --- --- --- --- --- --- ---
  // 读取当前流程
  $InvFieldValue = "";
  $InvCurrentStep = $_POST['InvCurrentStep'];
  /*
  $InvCurrentStep = $_POST['InvCurrentStep'];
  if (isset($_POST['SignedCo'])) $InvFieldValue .= "SignedCo='".$_POST['SignedCo']."',";
  if (isset($_POST['VendorCode'])) $InvFieldValue .= "VendorCode='".$_POST['VendorCode']."',";
  $InvFieldValue .= "InvoiceNum='".$_POST['InvoiceNum']."',";
  $InvFieldValue .= "NormalizedInvoiceNum='".$_POST['NormalizedInvoiceNum']."',";
  if (isset($_POST['ReceiveDate_year']) || isset($_POST['ReceiveDate_month']) || isset($_POST['ReceiveDate_day']))$InvFieldValue .= "ReceiveDate=".getInputDate('ReceiveDate').",";
  if (isset($_POST['InvoiceDate_year']) || isset($_POST['InvoiceDate_month']) || isset($_POST['InvoiceDate_day'])) $InvFieldValue .= "InvoiceDate='".getInputDate('InvoiceDate')."',";
  if (isset($_POST['PaymentDueDate_year']) || isset($_POST['PaymentDueDate_month']) || isset($_POST['PaymentDueDate_day'])) $InvFieldValue .= "DueDate='".getInputDate('PaymentDueDate')."',";
  $InvFieldValue .= "PaymentTerm='',";
  if (isset($_POST['CurrencyCopy'])) $InvFieldValue .= "Currency='".$_POST['CurrencyCopy']."',";
  if (isset($_POST['InvoiceAmount'])) $InvFieldValue .= "InvoiceAmount='".$_POST['InvoiceAmount']."',";
  //$InvFieldValue .= "NextPaymentSeq='',";
  if (isset($_POST['othersignedco'])) $InvFieldValue .= "ChargeCompName='".$_POST['othersignedco']."',";
  //$InvFieldValue .= "InvCurrentStep='1',";    
  if (isset($_POST['PaytoCode'])) $InvFieldValue .= "PaytoCode='".$_POST['PaytoCode']."',";
  if (isset($_POST['PaymentCode'])) $InvFieldValue .= "PaymentCode='".$_POST['PaymentCode']."',";
  if (isset($_POST['NettingFlag'])) $InvFieldValue .= "NettingFlag='".$_POST['NettingFlag']."',";
  $InvFieldValue .= "LastUpdUser='".$PHP_AUTH_USER."',";
  $InvFieldValue .= "LastUpdDate='".date('Y-m-d H:i:s')."'";
  */
  
  if ($_POST['id']!='') {	  
	  if (isset($_POST['SignedCo'])) {
		if ($_POST['SignedCo'] ==''){
			$InvFieldValue .= "SignedCo=NULL,";
		} else {
			$InvFieldValue .= "SignedCo='".$_POST['SignedCo']."',";
		}
	  }
	  if (isset($_POST['VendorCode'])) $InvFieldValue .= "VendorCode='".$_POST['VendorCode']."',";
	  $InvFieldValue .= "InvoiceNum='".trim($_POST['InvoiceNum'])."',";
	  $InvFieldValue .= "NormalizedInvoiceNum='".$_POST['NormalizedInvoiceNum']."',";
	  if (isset($_POST['ReceiveDate_year']) || isset($_POST['ReceiveDate_month']) || isset($_POST['ReceiveDate_day']))$InvFieldValue .= "ReceiveDate=".getInputDate_2('ReceiveDate').",";
	  if (isset($_POST['InvoiceDate_year']) || isset($_POST['InvoiceDate_month']) || isset($_POST['InvoiceDate_day'])) $InvFieldValue .= "InvoiceDate=".getInputDate_2('InvoiceDate').",";
	  if (isset($_POST['PaymentDueDate_year']) || isset($_POST['PaymentDueDate_month']) || isset($_POST['PaymentDueDate_day'])) $InvFieldValue .= "DueDate=".getInputDate_2('PaymentDueDate').",";
	  $InvFieldValue .= "PaymentTerm='',";
	  if (isset($_POST['CurrencyCopy'])) $InvFieldValue .= "Currency='".$_POST['CurrencyCopy']."',";
	  if (isset($_POST['InvoiceAmount'])) $InvFieldValue .= "InvoiceAmount='".unformatAmount($_POST['InvoiceAmount'])."',";
	  //$InvFieldValue .= "NextPaymentSeq='',";
	  if (isset($_POST['othersignedco'])) $InvFieldValue .= "ChargeCompName='".$_POST['othersignedco']."',";
	  if (isset($_POST['PaytoCode'])) $InvFieldValue .= "PaytoCode='".$_POST['PaytoCode']."',";
	  if (isset($_POST['PaymentCode'])) $InvFieldValue .= "PaymentCode='".$_POST['PaymentCode']."',";
	  if (isset($_POST['NettingFlag'])) $InvFieldValue .= "NettingFlag='".$_POST['NettingFlag']."',";
	  $InvFieldValue .= "LastUpdUser='".$PHP_AUTH_USER."',";
	  $InvFieldValue .= "LastUpdDate='".date('Y-m-d H:i:s')."'";
  } else {
	  $InvFieldValue .= "InvCurrentStep='1',";
	  $InvFieldValue .= "InvoiceStatus='Saved',";
	  if ($_POST['SignedCo']!='') $InvFieldValue .= "SignedCo='".$_POST['SignedCo']."',";
	  if ($_POST['VendorCode']!='') $InvFieldValue .= "VendorCode='".$_POST['VendorCode']."',";
	  $InvFieldValue .= "InvoiceNum='".trim($_POST['InvoiceNum'])."',";
	  $InvFieldValue .= "NormalizedInvoiceNum='".$_POST['NormalizedInvoiceNum']."',";
	  if ($_POST['ReceiveDate_year']!='' || $_POST['ReceiveDate_month']!='' || $_POST['ReceiveDate_day']!='')$InvFieldValue .= "ReceiveDate=".getInputDate('ReceiveDate').",";
	  if ($_POST['InvoiceDate_year']!='' || $_POST['InvoiceDate_month']!='' || $_POST['InvoiceDate_day']!='') $InvFieldValue .= "InvoiceDate=".getInputDate('InvoiceDate').",";
	  if ($_POST['PaymentDueDate_year']!='' || $_POST['PaymentDueDate_month']!='' || $_POST['PaymentDueDate_day']!='') $InvFieldValue .= "DueDate=".getInputDate('PaymentDueDate').",";
	  $InvFieldValue .= "PaymentTerm='',";
	  if ($_POST['CurrencyCopy']!='') $InvFieldValue .= "Currency='".$_POST['CurrencyCopy']."',";
	  if ($_POST['InvoiceAmount']!='') $InvFieldValue .= "InvoiceAmount='".unformatAmount($_POST['InvoiceAmount'])."',";
	  if ($_POST['othersignedco']!='') $InvFieldValue .= "ChargeCompName='".$_POST['othersignedco']."',";
	  if ($_POST['PaytoCode']!='') $InvFieldValue .= "PaytoCode='".$_POST['PaytoCode']."',";
	  if ($_POST['PaymentCode']!='') $InvFieldValue .= "PaymentCode='".$_POST['PaymentCode']."',";
	  if ($_POST['NettingFlag']!='') $InvFieldValue .= "NettingFlag='".$_POST['NettingFlag']."',";
	  $InvFieldValue .= "LastUpdUser='".$PHP_AUTH_USER."',";
	  $InvFieldValue .= "LastUpdDate='".date('Y-m-d H:i:s')."'";
	  

  }
  /*
  $InvCurrentStep = $_POST['InvCurrentStep'];
  $InvFieldValue = "SignedCo='".$_POST['SignedCo']."',";
  $InvFieldValue .= "VendorCode='".$_POST['VendorCode']."',";
  $InvFieldValue .= "InvoiceNum='".$_POST['InvoiceNum']."',";
  $InvFieldValue .= "ReceiveDate=".getInputDate('ReceiveDate').",";
  $InvFieldValue .= "InvoiceDate=".getInputDate('InvoiceDate').",";
  $InvFieldValue .= "DueDate=".getInputDate('PaymentDueDate').",";
  $InvFieldValue .= "PaymentTerm='',";
  $InvFieldValue .= "Currency='".$_POST['Currency']."',";
  $InvFieldValue .= "InvoiceAmount='".$_POST['InvoiceAmount']."',";
//$InvFieldValue .= "InvoiceStatus='Save',";
  $InvFieldValue .= "InvoiceStatus='".$_POST['InvoiceStatusValue']."',";
  $InvFieldValue .= "NextPaymentSeq='',";
  $InvFieldValue .= "ChargeCompName='".$_POST['othersignedco']."',";
//$InvFieldValue .= "InvCurrentStep='1',";
  $InvFieldValue .= "InvCurrentStep='".$_POST['InvCurrentStep']."',";
  $InvFieldValue .= "LastUpdUser='".$PHP_AUTH_USER."',";
  $InvFieldValue .= "LastUpdDate='".date('Y-m-d')."',";
  $InvFieldValue .= "PaytoCode='".$_POST['PaytoCode']."',";
  $InvFieldValue .= "PaymentCode='".$_POST['PaymentCode']."'";
  // 如果当前流程有效, 设置流程往下走一步
  */
  $id = $_POST['id'];
  $evl_ref_id = $id;

  session_start();
  $_SESSION["id"] = $id ;
 
 
 
  if($id!='') {
	// 更新 Invoice 数据
    $updateSql = "UPDATE tblISInvoice SET ".$InvFieldValue." WHERE ID=".$id;
    mysqli_query($insightDBLink,$updateSql);
	//echo $updateSql;
	//echo "Leeds United";
    //如果需要更新流程
  } else {
    //增加第一层的数据
    $InvFieldValue .= ",CreateUser='".$PHP_AUTH_USER."',";
    $InvFieldValue .= "CreateDate='".date('Y-m-d H:i:s')."'";
   	$insertSql = "INSERT INTO tblISInvoice SET ".$InvFieldValue;
    if(mysqli_query($insightDBLink,$insertSql)) {
      //如果新增成功, 则加入流程数据
      $new_id = mysqli_insert_id($insightDBLink);
	  $evl_ref_id = $new_id;
      InsertPCActFlow($new_id, $PHP_AUTH_USER);
    }
    //echo $insertSql;
  }
  // 处理流程中用户
  //$FlowLength = getOneCell("SELECT COUNT(*) as FlowLength FROM tblGenericCode WHERE CodeType='ISStatus' AND CodeCat='Status'");
  $SequenceSQL = "SELECT DISTINCT Sequence FROM tblGenericCode WHERE CodeType='ISStatus' AND (CodeCat='Status' OR CodeCat = 'CNStatus') ORDER BY Sequence ASC";
  $res = getQueryResult($SequenceSQL);
  $FlowLength = count($res);
  // Verified
  $ref_id = $id!=''?$id:$new_id;
  for($i=0; $i<$FlowLength; $i++ ) {
	if($res[$i]['Sequence']=="12"){
		$VerifiedUser = ($_POST['Verified_10'] ?? "");
	} else {
		$VerifiedUser = ($_POST['Verified_'.$res[$i]['Sequence']] ?? "");
	}
    if($VerifiedUser!=''){
	//if($_POST['Verified_'.$res[$i]['Sequence']]!=''){
      $verify_sql = "UPDATE tblPCActFlow SET ActionUser='".$VerifiedUser."' WHERE LevelInd='IS' ".
        "AND ReferenceID='".$ref_id."' AND Sequence='".$res[$i]['Sequence']."'";
      mysqli_query($insightDBLink,$verify_sql);
    }
  }
  
  // --- --- --- --- --- --- --- --- ---    保存第二层数据   --- --- --- --- --- --- --- --- ---
  // 读取第二层数据
  $data_level2 = ($_POST['data_level_row2'] ?? null);
 
  $data_arr2 = [];
  if($data_level2) {
    foreach($data_level2 as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr2[] = $rowdata;
    }
  }
  $NextStep = false;
  //$NextStepDebug = "";
  if(($_POST['nextaction'] ?? "") =='NextStep'){
	  $NextStep = true;
	  //$NextStepDebug = "true";
  }
  $TaxRate = getTaxCeiling($id);
  $InvoiceAmount = getInvoiceAmount($id);
  
 
  
  // 处理每一行数据 
  #Start Of IS Verification #JM#
  foreach($data_arr2 as $k=>$row) {
		$row['InvAmount']=unformatAmount($row['InvAmount']);
		$row['DisputeAmount']=unformatAmount($row['DisputeAmount']);
		$row['PaidAmount']=unformatAmount($row['PaidAmount']);
		$row['PaymentAmount']=unformatAmount($row['PaymentAmount']);
		$row['CNOffSetAmount']=unformatAmount($row['CNOffSetAmount']);
		$row['ItemTaxAmt']=unformatAmount($row['ItemTaxAmt']);
		$row['ReverseTaxAmt']=unformatAmount($row['ReverseTaxAmt']);
		$data_arr = [];
		$fields = '';
		$fields .= "InvoiceID='".intval($_POST['id'])."',";
	  //$fields .= "InvoiceLine='".$row['InvoiceLine']."',";
		#JM
		
		
		if($_POST['pagefrom']){
			$k=$k+$_POST['pagefrom'];
		}
		if($row['dataid']==''&&!$retain) {
				$retain=$n_invLine;
				$n_invLine=($retain);			
		}
		elseif($row['dataid']==''&&$retain){			
				$n_invLine=($retain);
		}
		elseif($row['dataid']&&$retain){
				$retain=$retain+1;
				$n_invLine=$retain;
		}
		else{
				$n_invLine=($k+1);	
		}
 

		$fields .= "InvoiceLine='$n_invLine',";
		$fields .= "Description='".preg_replace("/[\'\"]/", "", $row['Description'])."',"; // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
		$fields .= "PeriodFrom='".$row['PeriodFrom']."',";
		$fields .= "PeriodTo='".$row['PeriodTo']."',";
		$fields .= "ChargeQty='".$row['ChargeQty']."',";
		$fields .= "VendorRef='".$row['VendorRef']."',";
		$fields .= "PONum='".$row['PONum']."',";
		$fields .= "InvAmount='".$row['InvAmount']."',";
		$fields .= "DisputeAmount='".$row['DisputeAmount']."',";
		if (isset($_POST['NettingFlag'])) $fields .= "NettingFlag='".$_POST['NettingFlag']."',";
		if($row['TaxFlag']==''){$row['TaxFlag']='0';}
      $fields .= "TaxFlag='".$row['TaxFlag']."',";
		$fields .= "GLCode='".unformatAccCode($row['GLCode'])."',";
        $fields .= "TaxCode='".$row['ItemTaxCode']."',";
        
        $ItemTaxAmt = floatval($row['ItemTaxAmt'] ?? 0) + floatval($row['ReverseTaxAmt'] ?? 0);
        
        //$fields .= "TaxAmount='".unformatAmount($row['ItemTaxAmt'])."',";
        if (($row['ItemTaxFlag'] ?? "") != '1') {
            $fields .= "TaxAmount='".$ItemTaxAmt."',";
        } else {
            $fields .= "TaxAmount=0.0000,";
        }
	
		/*$rowDisputeAmount = formatNumber($row['DisputeAmount'], 4, 1);
		$rowInvAmount = formatNumber($row['InvAmount'], 4, 1);
		$rowPaidAmount = formatNumber($row['PaidAmount'], 4, 1);
		$rowPaymentAmount = formatNumber($row['PaymentAmount'], 4, 1);
		$rowCNOffSetAmount = formatNumber($row['CNOffSetAmount'], 4, 1);*/
		
		$rowDisputeAmount = $row['DisputeAmount'];
		$rowInvAmount = $row['InvAmount'];
		$rowPaidAmount = $row['PaidAmount'];
		$rowPaymentAmount = $row['PaymentAmount'];
		$rowCNOffSetAmount = $row['CNOffSetAmount'];	
		
		if ($rowInvAmount>=0){
			$fields .= "RecordType='Charge',";
			$RecordType = "Charge";
		} elseif ($rowInvAmount<0){
			$fields .= "RecordType='CN',";
			$RecordType = "CN";
		}
		
		$dataid = intval($row['dataid']);
		if ($row['TaxFlag']>0 && $dataid >0 && $RecordType=="Charge"){
			$MatchSum = 0;		
			
			$data_level3_temp = ($_POST['data_level_row3'] ?? null);
			$data_arr3_temp = [];
			if($data_level3_temp) {
				foreach($data_level3_temp as $row1 ) {
					$rowdata_temp = parse_data_row($row1);
					$data_arr3_temp[] = $rowdata_temp;
				}			
				foreach($data_arr3_temp as $j=>$row2) {
					if($dataid == $row2['parentdataid']){					
						$MatchSum += floatval(unformatAmount($row2['PaAmount']));
					}
				}
			}
			
			$MatchAmount = round(($rowInvAmount-$rowPaidAmount-$MatchSum-$rowDisputeAmount+$rowCNOffSetAmount),4);
			
			$rowPaymentAmount = round(($MatchAmount + $MatchSum),4);		
	
		}
	
		//if ($rowDisputeAmount>0 && $rowPaymentAmount == 0 && $rowDisputeAmount == $rowInvAmount-$rowPaidAmount-$rowCNOffSetAmount){
		if ($rowDisputeAmount>0 && $rowPaymentAmount == 0 && $rowDisputeAmount >= round(($rowInvAmount-$rowPaidAmount+$rowCNOffSetAmount),4)){
			$fields .= "LineStatus='Disputed',";
		} elseif(substr_count($row['LineStatus'],"Disputed")>=1) {
			$fields .= "LineStatus='',";
		}
		$fields .= "PRRequester='".$row['PRRequester']."', ";
		$fields .= "LastUpdUser='".$PHP_AUTH_USER."',";
		$fields .= "LastUpdDate='".date('Y-m-d H:i:s')."',";
		//$fields .= "PayAmount='".$row['PayAmount']."',";
		// 处理 CurrentStep
		if($row['CurrentStep']=='' || $row['CurrentStep']=='undefined') {
		  $row['CurrentStep']='1';
		}
		if ($_POST['InvCurrentStep'] == 0){
			$fields .= "LineStatus='".$_POST['InvoiceStatusValue']."',";
			$row['CurrentStep']=$_POST['InvCurrentStep'];
		}
		
	
		//if($NextStep == true){
		$InvLineID = intval($row['dataid']);
		$NextStepParm = ($_POST['nextaction_parm'] ?? "");
		$objstep = intval($_POST['nextaction_objstep'] ?? 0);
		$currentstep = intval($row['CurrentStep']);
		
	if($NextStep == true && ($NextStepParm == $InvLineID || $NextStepParm == "ALL") && $objstep == $currentstep){			
	
		if($rowInvAmount>=0){
			
			if ($currentstep==1){
				//$WithHoldAmount = $rowInvAmount-$rowPaidAmount-$rowPaymentAmount-$rowCNOffSetAmount;
				//$WithHoldAmount = $rowInvAmount-$rowPaidAmount-$rowPaymentAmount+$rowCNOffSetAmount;
				$WithHoldAmount = round(($rowInvAmount-$rowPaidAmount-$rowPaymentAmount+$rowCNOffSetAmount),4);
				
				$TaxFlagValue = $row['TaxFlag'];
				if ($rowInvAmount==0){
					$NextStepValue = getNextISSequence(12,$RecordType,$evl_ref_id,"");
				//} else if(($WithHoldAmount==0 && $TaxFlagValue !="1") || ($TaxFlagValue =="1" && $TaxRate >= $rowInvAmount/$InvoiceAmount)){
				} else if(($WithHoldAmount==0 && $TaxFlagValue =="0") || ($TaxFlagValue > 0 && $TaxRate >= $rowInvAmount/$InvoiceAmount)){
					$NextStepValue = getNextISSequence(4,$RecordType,$evl_ref_id,"");
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
				}
				$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
				//$NextStepDebug .= "WH=".$WithHoldAmount."TF=".$TaxFlagValue;
			} else {
				/*if ($rowPaymentAmount <= 0 && $WithHoldAmount !=0){
					$NextStepValue = $currentstep;
					$fields .= "CurrentStep='$currentstep'";
					//$NextStepDebug .= "NO UPDATE";
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType);
					$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
					//$NextStepDebug .= "UPDATED";
				}*/
				if ($rowPaymentAmount==0){
					if ($rowDisputeAmount == 0){
						$NextStepValue = getNextISSequence(12,$RecordType,$evl_ref_id,"");
						$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
					}else{
						$fields .= "LineStatus='Disputed', CurrentStep='4'";
					}
				}else{
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
					$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
				}
			}
			
		} elseif ($rowInvAmount<0){
			if ($currentstep==10){
				$data_level3a_temp = ($_POST['data_level_row3a'] ?? null);
				$data_arr3a_temp = [];
				$offsetAmount = 0;
				$RefundFlag = false;
				if($data_level3a_temp) {
					foreach($data_level3a_temp as $row4 ) {
						$rowdataCN_temp = parse_data_row($row4);
						$data_arr3a_temp[] = $rowdataCN_temp;
					}	
					
					foreach($data_arr3a_temp as $m=>$row5) {
						if($InvLineID == $row5['parentdataid']){					
							if($row5['OriginalInvLineID']==""){
								$RefundFlag = true;
								break;
							} elseif(intval($row5['OriginalInvLineID'])>0){									
								$offsetAmount += floatval(unformatAmount($row5['CrAmount']));									
							}
						}
					}
					
					if (abs($offsetAmount-$rowInvAmount) < 0.00001 && !$RefundFlag){
						//[20150811:Remove:Ken] Because of new handshake logic, the credit note item will handshake to Epicor also.
                                                //$NextStepValue = 13;
                                                
                                                $NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
					} else {
						$NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
					}
					
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
				}
			} else {
				$NextStepValue = getNextISSequence($currentstep,$RecordType,$evl_ref_id,"");
			}
			$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
		}
		
		//Add event log in each item when status changed
		if($currentstep!=$NextStepValue){
			/*$StatusDataArr = array();
			$ButtonArr = array();
			foreach($RoleAndStatusArr as $r) {
				$StatusDataArr[$r['Sequence']]=$r['Status'];
				$ButtonArr[$r['Sequence']]=$r['Button'];
			}
			
			$CurrentstepStatus = $StatusDataArr[$currentstep];
			$NextStepStatus = $StatusDataArr[$NextStepValue];
			$CurrentstepAction = $ButtonArr[$currentstep];*/
			
			//createInvLineStatusChangeEventLog($InvLineID, $CurrentstepStatus, $NextStepStatus, $CurrentstepAction);
			$InvLineIDArr[]=$InvLineID;
			createInvLineStatusChangeEventLog($InvLineIDArr, $currentstep, $NextStepValue);
			unset($InvLineIDArr);
		}
		
	//}		
				
	} else {
		$fields .= "CurrentStep='".$row['CurrentStep']."'";
		//$NextStepDebug .= "NO UPDATE";
	}
    #JMWORX
    if($row['dataid']=='') {
		$fields .= ", CreateUser='".$PHP_AUTH_USER."',";
		$fields .= "CreateDate='".date('Y-m-d H:i:s')."'";
		$sql = "INSERT INTO tblISInvLine SET ".$fields;
  
      # echo "xxx ".$sql;
      $result = mysqli_query($insightDBLink,$sql);
	  
	    //echo $sql;
	
      if($result) {
        $newid = mysqli_insert_id($insightDBLink);
        $data_arr2[$k]['dataid'] = $newid;
      }
    } else {
      $newid = intval($row['dataid']);
	 # echo "<BR><B>".$n_invLine."-".$row['Description']." </b> ($NextStepValue) <br>";
   $sql = "UPDATE tblISInvLine SET ".$fields." WHERE ID=".$newid."";
      mysqli_query($insightDBLink,$sql);	  
	  
	  //echo $sql;
	//echo "Leeds United";
    }
	#JMWORX
	
	if ($row['TaxFlag']>0 && $newid !='' && $RecordType=="Charge" && $currentstep<10){
		
		if($MatchAmount>0){
		
			$select_sql = "SELECT ID FROM tblISMatchCI WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='".$newid."'";
			$MatchCIID = getOneCell($select_sql);			
	
			$MatchCILastUpdUser=$PHP_AUTH_USER;
			$MatchCILastUpdDate=date('Y-m-d H:i:s');
                        
                        // [20150813:Ken:IT28187] Get a GLCode by function
                        $invLineGLCode = getInvLineGLCode($newid,$_POST['SignedCo']);
                        
				
			if($MatchCIID==''){
				/* $result_sql = "INSERT INTO tblISMatchCI SET InvLineID ='$newid', CostItemID=0, Quantity =1, Amount='$MatchAmount', 
							   GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'ISTrxCode' AND CodeValue=(SELECT TaxFlag FROM tblISInvLine WHERE ID = '$newid') AND (Sequence=(SELECT SignedCo FROM tblISInvoice WHERE ID = '$id') OR Sequence=0) ORDER BY Sequence DESC limit 1), 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate', CreateUser='$MatchCILastUpdUser', CreateDate='$MatchCILastUpdDate'";
                                */
				$result_sql = "INSERT INTO tblISMatchCI SET InvLineID ='$newid', CostItemID=0, Quantity =1, Amount='$MatchAmount', 
							   GLCode = '$invLineGLCode', 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate', CreateUser='$MatchCILastUpdUser', CreateDate='$MatchCILastUpdDate'";
                                

			} else {
                                /*
				$result_sql = "UPDATE tblISMatchCI SET Quantity =1, Amount='$MatchAmount', 
							   GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'ISTrxCode' AND CodeValue=(SELECT TaxFlag FROM tblISInvLine WHERE ID = '$newid') AND (Sequence=(SELECT SignedCo FROM tblISInvoice WHERE ID = '$id') OR Sequence=0) ORDER BY Sequence DESC limit 1), 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate' WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='$newid' AND ID='$MatchCIID'";
                                */
                                
				$result_sql = "UPDATE tblISMatchCI SET Quantity =1, Amount='$MatchAmount', 
							   GLCode = '$invLineGLCode', 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate' WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='$newid' AND ID='$MatchCIID'";
                                
                                //echo $result_sql;
                                
                                
			}
			
			$result = mysqli_query($insightDBLink,$result_sql);

		} else {
			remove_costitem_with_taxflag($newid);
		}
	}
	
    if ($row['TaxFlag']=="0" && $newid !='' && $RecordType=="Charge"){
		remove_costitem_with_taxflag($newid);
	}
	
  }
  #End of IS Line Verification #JM#


  
  
  // --- --- --- --- --- --- --- --- ---    保存第二层 EventLog   --- --- --- --- --- --- --- --- ---
  // 读取EventLog数据
  $inv_event_log = ($_POST['inv_event_log'] ?? "");
  $event_log_arr = [];
  if($inv_event_log) {
    foreach($inv_event_log as $row ) {
      $rowdata = parse_data_row($row);
      $event_log_arr[] = $rowdata;
    }
  }

// $karen=0;
//$tempeventSql ='';
  foreach($event_log_arr as $row ) {
    if($row['DocType']!='') {
      // 当 DocType 有值时， 这个 EventLog 才算有效
      $eventSql = '';
      // 查询当前 EventLog 的 父对象
      $ReferenceID = '';
      if($row['parentdataid']!=''){
        $ReferenceID = $row['parentdataid'];
      } else {
        foreach($data_arr2 as $row2) {
          if($row['parentid'] == $row2['rowid']){
            $ReferenceID = $row2['dataid'];
            break;
          }
        }
      }
	  
		if($row['Email']!=""){
			$row['Email'] = explode(",", $row['Email']);
			$row['Email'] = getRecipientEmails($row['Email']);
			$row['Email'] = implode(";", $row['Email']);
		}
	  //$row['Email'] = str_replace(",",";",$row['Email']);
	  
	  	if ($row['DocType']=="DENY"){
			$inv_line = getInvoiceLine($ReferenceID);
			$inv_line["Role"] = getActFlow($evl_ref_id, "is");

			// recipient
			$to_id = $inv_line["Role"][$inv_line["CurrentStep"]];
			$to_emails = implode("';'", getRecipientEmails($to_id));
			
			if ($row['Email']==""){
				$row['Email'] = $to_emails;
			} else {
				$row['Email'] .= ";".$to_emails;
			}
			
		}

// $karen++;
// echo "<BR>karen inv details-".$karen;
      
      if($row['AttachId'] != '' ) {
        $eventSql = "UPDATE tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$ReferenceID."', ".
          "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$row['DocType']."', ".
          "Description='".preg_replace("/[\'\"]/", "", $row['Description'])."', Action='".$row['Email']."'";	  
		$eventSql .= " WHERE ID='".intval($row['AttachId'])."'";
// echo "<BR>".$eventSql;
      } else {
        $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$ReferenceID."', ".
          "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$row['DocType']."', ".
          "Description='".preg_replace("/[\'\"]/", "", $row['Description'])."', Action='".$row['Email']."'";
	
// echo "<BR>".$eventSql;
      }//$tempeventSql .= $eventSql;
      mysqli_query($insightDBLink,$eventSql);
	  if ($row['Email']!=""){
			sendEmailEventLog($evl_ref_id, $PHP_AUTH_USER, $row['DocType'], $row['Description'], $row['AttachId'], $row['Email'], $ReferenceID);
	  }
	  //echo $eventSql;
    }
  }
  
  // --- --- --- --- --- --- --- --- ---    保存第三层数据   --- --- --- --- --- --- --- --- ---
  // 读取第三层数据
  $data_level3 = ($_POST['data_level_row3'] ?? null);
  $data_arr3 = [];
  if($data_level3) {
    foreach($data_level3 as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr3[] = $rowdata;
    }
  }

  // 处理每一行数据
  foreach($data_arr3 as $k=>$row) {
    $data_arr = [];
    // 查询父数据ID
    if( intval($row['parentdataid'])==0 ) {
      foreach($data_arr2 as $prow) {
        if($row['parentid']==$prow['rowid'] ) {
          $row['parentdataid']=$prow['dataid'];
        }
      }
    }

    // 字段数据处理
    $data_arr['InvLineID'] = $row['parentdataid'];
	$row['CostItemID'] = preg_replace("/([^0-9])/", '', $row['CostItemID']);
    $row['CostItemID'] = preg_replace("/(^0*)/",    '', $row['CostItemID']);
    $data_arr['CostItemID'] = $row['CostItemID'];
    $data_arr['Quantity']=$row['PaQuantity'];
    $data_arr['Amount']=unformatAmount($row['PaAmount']);
    
    $sql = "select TaxFlag from tblISInvLine where id = " . $data_arr['InvLineID'];
    $TaxFlag = getOneCell($sql);
    
    if ($TaxFlag>0 && $row['CostItemID']==0) {
        
        $data_arr['GLCode'] = unformatAccCode(getInvLineGLCode($row['parentdataid'],$_POST['SignedCo']));
        
    } else {
        $data_arr['GLCode']=unformatAccCode($row['GLCode']); 
    }
    //echo "<br><br>".$TaxFlag."<br><br>";
    //echo "<br><br>" . $data_arr['GLCode'] . "<br><br>";
    
	$data_arr['LastUpdUser']=$PHP_AUTH_USER;
	$data_arr['LastUpdDate']=date('Y-m-d H:i:s');    

    if($row['dataid']=='') {
	  $data_arr['CreateUser']=$PHP_AUTH_USER;
	  $data_arr['CreateDate']=date('Y-m-d H:i:s');
      insertTable('tblISMatchCI', $data_arr);
      // 读取新增数据的ID
      $new_id = mysqli_insert_id($insightDBLink);
      $data_arr3[$k]['dataid']=$new_id;
    } elseif(intval($row['dataid'])>0) {
      $where = "ID=".intval($row['dataid']);
      updateTable('tblISMatchCI', $data_arr, $where);
    }
  }

  // --- --- --- --- --- --- --- --- --- 保存第四层数据 --- --- --- --- --- --- --- --- ---
  // 读取第四层数据

  $data_level4 = ($_POST['data_level_row4'] ?? null);
  $data_arr4 = [];
  if($data_level4) {
    foreach($data_level4 as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr4[] = $rowdata;
    }
  }
  // 处理每一行数据
  foreach($data_arr4 as $k=>$row) {
    $data_arr = [];
    foreach($data_arr3 as $prow) {
      if($row['parentid']==$prow['rowid'] ) {
        // 保存了每条记录的父层ID
        $row['parentdataid']=$prow['dataid'];
      }
    }
	$RecepitID = intval($row['dataid']);
    // 数据处理 ID, CIMatchID, ReceiptID, MatchQty
	if($row['PaQuantity']>0){
		$data_arr['CIMatchID'] = $row['parentdataid']; // 父层ID
		$data_arr['ReceiptID']=$row['ReceiptID'];
		$data_arr['MatchQty']=$row['PaQuantity'];
		$data_arr['LastUpdUser']=$PHP_AUTH_USER;
		$data_arr['LastUpdDate']=date('Y-m-d H:i:s');
		
		if($RecepitID=='' || $RecepitID==0 || !$RecepitID) {
		  $data_arr['CreateUser']=$PHP_AUTH_USER;
		  $data_arr['CreateDate']=date('Y-m-d H:i:s');
		  insertTable('tblISMatchReceipt', $data_arr);
		} elseif($RecepitID>0) {
		  $where = "ID=".intval($row['dataid']);
		  updateTable('tblISMatchReceipt', $data_arr, $where);
		}
	}else{
		if ($RecepitID>0){
			$move_sql = "DELETE FROM tblISMatchReceipt WHERE ID='$RecepitID' LIMIT 1";
			mysqli_query($insightDBLink,$move_sql);
		}
	}
  }
  
  // --- --- --- --- --- --- --- --- ---    保存第三层CN数据   --- --- --- --- --- --- --- --- ---
  // 读取第三层CN数据
  $data_level3a = ($_POST['data_level_row3a'] ?? null);
  $data_arr3a = [];
  if($data_level3a) {
    foreach($data_level3a as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr3a[] = $rowdata;
    }
  }

  // 处理每一行数据
  foreach($data_arr3a as $k=>$row) {
    $data_arr = [];
    // 查询父数据ID
    if( intval($row['parentdataid'])==0 ) {
      foreach($data_arr2 as $prow) {
        if($row['parentid']==$prow['rowid'] ) {
          $row['parentdataid']=$prow['dataid'];
        }
      }
    }

    // 字段数据处理
    $data_arr['InvLineID'] = $row['parentdataid'];
	//$row['CostItemID'] = preg_replace("/([^0-9])/", '', $row['CostItemID']);
    //$row['CostItemID'] = preg_replace("/(^0*)/",    '', $row['CostItemID']);
    //$data_arr['CostItemID'] = $row['CostItemID'];
    $data_arr['Quantity']=$row['CrQuantity'];
    $data_arr['Amount']=unformatAmount($row['CrAmount']);
    $data_arr['GLCode']=unformatAccCode($row['GLCode']);
	$data_arr['LastUpdUser']=$PHP_AUTH_USER;
	$data_arr['LastUpdDate']=date('Y-m-d H:i:s');    

    if($row['dataid']=='') {
	  if(intval($row['OriginalInvLineID'])>0){
		$data_arr['OriginalInvLineID'] = $row['OriginalInvLineID'];
	  }
	  
	  $data_arr['OriginalInvoiceID'] = $row['OriginalInvoiceID'];
	  $row['CostItemID'] = preg_replace("/([^0-9])/", '', $row['CostItemID']);
	  $row['CostItemID'] = preg_replace("/(^0*)/",    '', $row['CostItemID']);
	  $data_arr['CostItemID'] = $row['CostItemID'];
	  
	  $data_arr['CreateUser']=$PHP_AUTH_USER;
	  $data_arr['CreateDate']=date('Y-m-d H:i:s');
      insertTable('tblISMatchCI', $data_arr);
      // 读取新增数据的ID
      $new_id = mysqli_insert_id($insightDBLink);
      $data_arr3a[$k]['dataid']=$new_id;
    } elseif(intval($row['dataid'])>0) {
      $where = "ID=".intval($row['dataid']);
      updateTable('tblISMatchCI', $data_arr, $where);
    }
  }
  
  // --- --- --- --- --- --- --- --- --- 保存第四层CN数据 --- --- --- --- --- --- --- --- ---
  // 读取第四层数据

  $data_level4a = ($_POST['data_level_row4a'] ?? null);
  $data_arr4a = [];
  if($data_level4a) {
    foreach($data_level4a as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr4a[] = $rowdata;
    }
  }
  // 处理每一行数据
  foreach($data_arr4a as $k=>$row) {
    $data_arr = [];
    foreach($data_arr3a as $prow) {
      if($row['parentid']==$prow['rowid'] ) {
        // 保存了每条记录的父层ID
        $row['parentdataid']=$prow['dataid'];
      }
    }
    // 数据处理 ID, CIMatchID, ReceiptID, MatchQty
    $data_arr['CIMatchID'] = $row['parentdataid']; // 父层ID
    $data_arr['ReceiptID']=$row['ReceiptID'];
    $data_arr['MatchQty']=$row['MCrQuantity'];
	$data_arr['LastUpdUser']=$PHP_AUTH_USER;
	$data_arr['LastUpdDate']=date('Y-m-d H:i:s');
    
    if($row['dataid']=='') {
	  $data_arr['CreateUser']=$PHP_AUTH_USER;
	  $data_arr['CreateDate']=date('Y-m-d H:i:s');
      insertTable('tblISMatchReceipt', $data_arr);
    } elseif(intval($row['dataid'])>0) {
      $where = "ID=".intval($row['dataid']);
      updateTable('tblISMatchReceipt', $data_arr, $where);
    }
  }
  
  // --- --- --- --- --- --- --- --- --- 处理需要删除的数据 --- --- --- --- --- --- --- --- ---
  // 读取需要删除的数据
  $data_moves  = ($_POST['data_move_ids'] ?? "");

  if($data_moves!='' && is_array($data_moves) ) {
    foreach($data_moves as $mrow ) {
      $moverow_arr = explode(';', $mrow);
      foreach($moverow_arr as $moveval) {
        if($moveval!="") {
          move_one_row_data($moveval);
        }
      }
    }
  }

  // --- --- --- --- --- --- --- --- --- 处理 EventLog 数据 --- --- --- --- --- --- --- --- ---
  SaveEventLogData($evl_ref_id);

	#Start of Overall IS Line checker #JM#  
		if($_SESSION["id"] !='' ) {
				 
				// File Holder Joseph Task no.35656 
				$verISql="select * from tblISInvLine WHERE InvoiceID=".$id." ORDER BY InvoiceLine asc,ID asc"; 
				$verISql=mysqli_query($insightDBLink,$verISql);
				$invl=1;
				$n_invLine=0;
				
				while($is_row=mysqli_fetch_array($verISql)){
				$vfields = "InvoiceID='".intval($is_row['InvoiceID'])."',";
				$n_invLine=$n_invLine+1;	
				echo "<hr>";
				
				if (isset($is_row['NettingFlag'])){
				$vfields .= "NettingFlag='".$NettingFlag."',";
				}
				else{
				$vfields .= "NettingFlag='".$is_row['NettingFlag']."',";
				
				}				
				if($is_row['TaxFlag']==''){$is_row['TaxFlag']='0';}
                    $vfields .= "TaxFlag='".$is_row['TaxFlag']."',";
		 		$ItemTaxAmt = ($is_row['ItemTaxAmt'] ?? 0) + ($is_row['ReverseTaxAmt'] ?? 0);
				$vfields .= "TaxAmount='".unformatAmount($is_row['ItemTaxAmt'] ?? 0)."',";
				if ($is_row['TaxFlag'] != '1') {
					$vfields .= "TaxAmount='".$is_row['TaxAmount']."',";
				} else {
					$vfields .= "TaxAmount=0.0000,";
				}
				$rowInvAmount = $is_row['InvAmount'];
				
				if ($rowInvAmount>=0){
					$vfields .= "RecordType='Charge',";
					$RecordType = "Charge";
				} elseif ($rowInvAmount<0){
					$vfields .= "RecordType='CN',";
					$RecordType = "CN";
				}
						
				
				$vfields .= "InvoiceLine='$n_invLine'";
				$newid = intval($is_row['ID']);
					 
			 	echo $upInvLine = "UPDATE tblISInvLine SET ".$vfields." WHERE ID=".$newid."";
				mysqli_query($insightDBLink,$upInvLine);	  
				}
		}
	#End of overall IS Line checker  


  // --- --- --- --- --- --- --- --- --- 更新 Invoice Status --- --- --- --- --- --- --- --- ---
  if ($_SESSION["id"]!=''){
	  $StatusSql = 'SELECT InvoiceStatus,InvCurrentStep  FROM tblISInvoice WHERE ID ='.$id;
	  $InvStatus = getOneRow($StatusSql);
	  $nextAction = $InvStatus['InvoiceStatus'];
	  if (($_POST['nextaction'] ?? "") !='' && $_POST['nextaction_parm'] !='' ){
		  if ($_POST['nextaction'] !='NextStep'){
			updateISLineStatus($_POST['nextaction'],$_POST['nextaction_parm'],($_POST['nextaction_objstep'] ?? ""),$id);
			$nextAction = $_POST['nextaction'];
		  } else {
			$ButtonArr = [];
			foreach($RoleAndStatusArr as $b) {
				$ButtonArr[$b['Sequence']]=$b['Button'];
			}
			$nextAction = $ButtonArr[$InvStatus['InvCurrentStep']];
			//$nextAction = "Submit";	
		  }		
	  }
	  updateInvStatusByInvId($id, $InvStatus['InvoiceStatus'], $nextAction, $InvStatus['InvCurrentStep']); 
  
  // --- --- --- --- --- --- --- --- --- 新增 Post-transaction  PR --- --- --- --- --- --- --- ---
  $is_atf_pr = $_POST['is_atf_pr'];
  if ($is_atf_pr == "true") createAfterTheFactPR($id, $PHP_AUTH_USER);
  
  // --- --- --- --- --- --- --- --- --- AP voucher handshake when HeaderStatus change from Awaiting for Fin Verification to Fin. Verified --- --- --- --- --- --- --- ---
	  $APHandshakeResult = "NotCall";
	  
	  $StatusSql1 = 'SELECT InvoiceStatus,InvCurrentStep  FROM tblISInvoice WHERE ID ='.$id;
	  $InvStatus1 = getOneRow($StatusSql1);
	  
	  //echo $_POST['InvoiceStatusValue'];
	  //echo " TO ".$InvStatus1['InvoiceStatus']." (InvCurrentStep = ".$InvStatus1['InvCurrentStep'].")";
	  if($_POST['InvCurrentStep']=="10" && $InvStatus1['InvCurrentStep'] == "11"){
		include_once 'AP_Handshake_v2.php';
                //include_once 'AP_Handshake.php';
		$APHandshakeResult = AP_Handshake($id, $InvStatus1['InvCurrentStep']);

                
                if (!$APHandshakeResult) {
                    
                    $APHandshakeResult = 'ERR';
                    
                }
                //die();
	  }
  }
  //echo "APHandshakeResult=".$APHandshakeResult;
  
  // 完成数据处理, 关闭窗口
  if($_SESSION["id"] !='' ) {




	if($_POST['CurrentInvoiceLine']>($_POST['pagefrom']+$_POST['pagetotalrow'])){
		$pagefrom=$_POST['pagefrom']+$_POST['pagetotalrow'];
	}
	else{
		$pagefrom=$_POST['pagefrom']; 
	}
	$pageaction=$_POST['pageaction']; 
	
 
	if($pageaction){
		
		if($pageaction=='1st'){ 
		$pageaction='0'; 
		}
	 
	  		if($pageaction=='Submit'){
				header("Location: payment.php?id=".$_SESSION["id"]."&trigger=".$_POST['InvCurrentStep']);
				exit;
	  		}
		 	else{
		 		header("Location: payment.php?id=".$_SESSION["id"]."&pagefrom=".$pageaction);
                exit;
		 	}
		}
	else{
		#jm Task 28194 Temp   
        header("Location: payment.php?id=".$_SESSION["id"]."&pagefrom=".$pagefrom."");
        exit;
	  # header("Location: payment.php?id=".$_SESSION["id"]."&pagefrom=".$pagefrom."&InvoiceLine=".$_POST['CurrentInvoiceLine']."&FROM=".$_POST['InvCurrentStep']."&TO=".$InvStatus1['InvCurrentStep']."&AP=".$APHandshakeResult);
	}
		//header("Location: payment.php?id=".$_SESSION["id"]);
		//header("Location: payment.php?id=".$new_id);
  } else if ($_SESSION["id"] =='' ) {
    /*
	$SQL = "Select Max(ID) from tblISInvoice";
	$DBT1 = mysqli_query($insightDBLink,$SQL);
	$DBTrow = mysqli_fetch_row($DBT1);
	$MAX_ID = $DBTrow[0];
	*/
    //header("Location: payment.php?id=".$MAX_ID."&SQL=".$insertSql);
    header("Location: payment.php?id=".$evl_ref_id);
    exit;
  }
  
  
  else {
    echo '<html><body>';
    echo '<script type="text/javascript">';
    echo 'window.opener = null;';
    echo 'window.open("","_self");';
    echo 'window.close()';
    echo '</script>';
    echo '</body></html>';
    die();
  }
}

// --- --- --- --- --- --- --- --- --- --- 结束 Submit 处理 --- --- --- --- --- --- --- --- ---
// -------------------------------------------------------------------------------------------
// 
// --- --- --- --- --- --- --- --- --- --- 新增或编辑时读取数据 --- --- --- --- --- --- --- ---
$id = intval($_REQUEST['id'] ?? "");

// 读取货币汇率数据
$currencyExchange = getCurrencyExchange();
$ajaxCurExchange = assocArrayToJson($currencyExchange);
// 如果ID存在则是编辑状态，否则就是新增状态
$InvHeaderData = [];
$InvLineJsonData = "[]";
$InvLineStatusJsonData = "[]";
$VchLineJsonData = "[]";
$MchLineJsonData = "[]";
$VCNchLineJsonData = "[]";
$CNMchLineJsonData = "[]";
$InvEventLogJsonData = "[]";

if($id>0) {
  $action = 'edit';
  // 读取第一层数据
  $fields  ="inv.ID,inv.SignedCo,inv.VendorCode,inv.InvoiceNum,inv.NormalizedInvoiceNum,inv.ReceiveDate,inv.InvoiceDate,inv.DueDate,
			 inv.PaymentTerm,inv.Currency,inv.InvoiceAmount,inv.InvoiceStatus,inv.NextPaymentSeq,inv.CreateUser,
			 inv.CreateDate,inv.LastUpdUser,inv.LastUpdDate,inv.InvCurrentStep,inv.PaytoCode,inv.PaymentCode,inv.ChargeCompName,inv.NettingFlag ";
  //$fields .="(select CoName from tblVendor as v where v.EpicorCode=inv.VendorCode limit 1) as VendorName ";
  //$fields .="(select f.ActionUser from tblPCActFlow as f where f.LevelInd='IS' and f.ReferenceID=inv.ID and f.Sequence=inv.InvCurrentStep) as HandBy ";
  //$fields .="NextPaymentSeq ";
  $sql1 = 'SELECT '.$fields.' FROM tblISInvoice as inv WHERE inv.ID='.$id;
  $InvHeaderData = getOneRow($sql1);
  
  // 处理第一层数据
  $InvHeaderData['FID'] = 'IS'.sprintf('%08d', $InvHeaderData['ID']);
  $InvHeaderData['CreateUserFullName'] = getUserFullName($InvHeaderData['CreateUser']);
  $InvHeaderData['LastUpdUserFullName'] = getUserFullName($InvHeaderData['LastUpdUser']);
  $VIPVendorTag = checkVIPVendor($InvHeaderData["VendorCode"]);
  $InvVendorName = findVendorName($InvHeaderData['VendorCode']);
  $InvHeaderData['VendorNameText'] = $InvVendorName.'('.$InvHeaderData['VendorCode'].')';
  $InvHeaderData['VendorName'] = (($VIPVendorTag)?"<font color='red'><b>[VIP]</b></font> ":"").$InvVendorName.'('.$InvHeaderData['VendorCode'].')';
  //$InvHeaderData['HandByName'] = getUserFullName($InvHeaderData['HandBy']);
  // 处理是否是紧急情况
  /*$UrgentFlag1 = '';
  $UrgentFlag2 = '';
  if($InvHeaderData['UrgentFlag']==1 ){
    $UrgentFlag1='checked';
  } else {
    $UrgentFlag2='checked';
  }*/
  
  // 处理 Term
  $InvHeaderData['PaymentTerm'] = ceil( (strtotime($InvHeaderData['DueDate'])-strtotime($InvHeaderData['InvoiceDate']))/86400 );
  // 读取第二层数据
  
  
  $invline_sql = "SELECT l.ID, l.InvoiceID, l.InvoiceLine, l.Description, l.PeriodFrom, l.PeriodTo, l.ChargeQty, l.VendorRef, l.PONum, l.InvAmount, ".
	  "l.DisputeAmount, l.LineStatus, l.CurrentStep, l.PRRequester, l.PRLineID, l.NettingFlag, l.TaxFlag, l.RecordType, l.CreateUser, l.CreateDate, l.LastUpdUser, l.LastUpdDate, l.GLCode, ".
	  "p.ReqID as PRID, ".
	  "(SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND OriginalInvLineID=l.ID AND (CostItemID IS NULL OR CostItemID = 0)) as CNOffSetAmount, ".
	  "(SELECT CONCAT(GROUP_CONCAT(DISTINCT VoucherNum), '') from tblISInvLine a, tblISMatchCI b, tblISVoucher c where c.InvoiceID = a.InvoiceID and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = l.ID) as VoucherNo, l.TaxCode as ItemTaxCode, l.TaxAmount as ItemTaxAmt ";
  $invline_sql.="FROM tblISInvLine as l LEFT JOIN tblPCReqDetail as p ON  p.ID = l.PRLineID WHERE InvoiceID=".$id." ORDER BY InvoiceLine   ";
   
   //JMWORX 2015 ################EDITED BY JOSEPH VILLANUEVA ######################## 
  
  
  if($_GET['pagefrom'] ?? ""){
	  $n_pageFrom=addslashes($_GET['pagefrom']);
  }
  else{
      $n_pageFrom=0;
  }
  $n_numRows=mysqli_num_rows(mysqli_query($insightDBLink,$invline_sql));
  $getISConfigSql="SELECT * FROM `tblGenericCode` WHERE CodeType='SysDefault' and CodeCat='IS' and FilterCode = 'Paging' and ActiveFlag = 1";
  $getISConfigSql=mysqli_query($insightDBLink,$getISConfigSql);
  $n_confRow=mysqli_fetch_array($getISConfigSql);
  
  $n_rowsPerPage=$n_confRow['CodeValue'];  
  $n_totalPages = ceil($n_numRows / $n_rowsPerPage);
 
 #if(!$ISPrint){

 if(!($_GET['nopaging'] ?? "")){
  
 $invLine_SqlPaging=$invline_sql." limit {$n_pageFrom},{$n_rowsPerPage}";
 }
 else{
	 $invLine_SqlPaging=$invline_sql;
	 }
 $InvLineDataPaging = getQueryResult($invLine_SqlPaging);
# }
   //JMWORX 2015 ################EDITED BY JOSEPH VILLANUEVA ######################## END
   
   #JM TASK IS CUTOFF
    $getISConfigSql="SELECT * FROM `tblGenericCode` WHERE CodeType='SysDefault' and CodeCat='IS' and FilterCode = 'TaxMsgDate' and ActiveFlag = 1";
  $getISConfigSql=mysqli_query($insightDBLink,$getISConfigSql);
  $n_confRow=mysqli_fetch_array($getISConfigSql);
  
  $iscutoff=date('Y-m-d',strtotime($n_confRow['CodeValue']));
  
  $dateCreated=date('Y-m-d',strtotime($InvHeaderData['CreateDate']));
  
  if($dateCreated>=$iscutoff){
	$iscutoff=1;
	}
	
  #$iscutoff=$iscutoffdate;
  //if(str)
  
   #======
   
  $InvLineData = getQueryResult($invline_sql);
  
  //echo $invline_sql."<br><br>";
  /*
  $VoucherNoData = array();
  //$VoucherNo_sql = "SELECT DISTINCT VoucherNum FROM `tblISVoucher` where InvoiceID = '".$id."'";
  $VoucherNo_sql = "SELECT DISTINCT VoucherNum from tblISInvLine a, tblISMatchCI b, tblISVoucher c where c.InvoiceID = a.InvoiceID
					and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = '".$id."'";
  $VoucherNoData = getQueryResult($VoucherNo_sql);

  $VoucherNo = '';
  if (count($VoucherNoData)>0){
	  foreach($VoucherNoData as $row) {
		$VoucherNo.= $row['VoucherNum'].", ";
	  }
	  $VoucherNo = substr($VoucherNo, 0, -2);
  }
  */
  //sum of DisputeAmount
  //foreach($InvLineData as $k=>$row) {
  //  $SumDisputeAmount = $InvLineData[$k]['DisputeAmount']++;	
  //}
  
  // 提取状态列表
  $StatusDataArr = [];
  foreach($RoleAndStatusArr as $row) {
    $StatusDataArr[$row['Sequence']]=$row['Status'];
  }
  
  $InvCurrency = $InvHeaderData['Currency'];
  
global $decimal;
  $decimal = findDecimalsByCurrency($InvCurrency);
  
  //$LineStatusDataArr = array();
  $InvLineStatus = [];
   include("payment_pagingFormater.php");
  foreach ($InvLineData as $k=>$row ) { 
  
  	$InvLineData[$k]['PaidAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Paid", "d");
	$InvLineData[$k]['PaymentAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Payment", "d");
	$InvLineData[$k]['CNOffSetAmount'] = ($InvLineData[$k]['CNOffSetAmount']==NULL)?0:$InvLineData[$k]['CNOffSetAmount'];
	//$InvLineData[$k]['WithHoldAmount'] = $InvLineData[$k]['InvAmount']-$InvLineData[$k]['PaidAmount']-$InvLineData[$k]['PaymentAmount']-$InvLineData[$k]['CNOffSetAmount'];	
	$InvLineData[$k]['WithHoldAmount'] = $InvLineData[$k]['InvAmount']-$InvLineData[$k]['PaidAmount']-$InvLineData[$k]['PaymentAmount'];
	//$InvLineData[$k]['VoucherNo'] = $VoucherNo;
  
	//$InvLineData[$k]['PeriodFrom'] = date('d-M-Y',strtotime($InvLineData[$k]['PeriodFrom']));	
	if($InvLineData[$k]['PeriodFrom']=='0000-00-00'){$InvLineData[$k]['PeriodFrom']="";}
	if($InvLineData[$k]['PeriodTo']=='0000-00-00'){$InvLineData[$k]['PeriodTo']="";}
	if($InvLineData[$k]['TaxFlag']=='0'){$InvLineData[$k]['TaxFlag']="";}
	$InvLineData[$k]['ItemCreateUser'] = getUserFullName($InvLineData[$k]['CreateUser']);
	$InvLineData[$k]['ItemLastUpdUser'] = getUserFullName($InvLineData[$k]['LastUpdUser']);
	$InvLineData[$k]['ItemCreateDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['CreateDate']));
	$InvLineData[$k]['ItemLastUpdDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['LastUpdDate']));
    // 处理货币并格式化
	//$InvLineData[$k]['PaidAmount']=formatNumber($InvLineData[$k]['PaidAmount'], 4, 1);
	
	//dispute amount = 0 when currentstep = 1
	$InvLineData[$k]['DisputeAmount'] = ($InvLineData[$k]['CurrentStep']==1)?0:$InvLineData[$k]['DisputeAmount'];
	
    $InvLineData[$k]['InvoiceAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['InvAmount'], 2, 1);
    $InvLineData[$k]['PaidAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaidAmount'], 2, 1);
	$InvLineData[$k]['PaymentAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaymentAmount'], 2, 1);
	$InvLineData[$k]['DisputeAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['DisputeAmount'], 2, 1);
	$InvLineData[$k]['CNOffSetAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['CNOffSetAmount'], 2, 1);
	$InvLineData[$k]['WithHoldAmountUSD'] = formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['WithHoldAmount'], 2, 1);
	
	$InvLineData[$k]['InvAmount'] = number_format($InvLineData[$k]['InvAmount'], $decimal);
	$InvLineData[$k]['PaidAmount'] = number_format($InvLineData[$k]['PaidAmount'], $decimal);
	$InvLineData[$k]['PaymentAmount'] = number_format($InvLineData[$k]['PaymentAmount'], $decimal);
	$InvLineData[$k]['DisputeAmount'] = number_format($InvLineData[$k]['DisputeAmount'], $decimal);
	$InvLineData[$k]['CNOffSetAmount'] = number_format($InvLineData[$k]['CNOffSetAmount'], $decimal);
	$InvLineData[$k]['WithHoldAmount'] = number_format($InvLineData[$k]['WithHoldAmount'], $decimal);
	
	$InvLineData[$k]['GLCode'] = formatAccCode($InvLineData[$k]['GLCode']);
        
        
        
        if ($InvLineData[$k]['ItemTaxCode'] != "" && $InvLineData[$k]['TaxFlag'] !='1') {
            
            $invLineTaxInfo = [];
            $invLineTaxAmt = 0;
            $taxRate = 0;
            
            $sql = "SELECT SignedCo FROM tblISInvoice WHERE ID = '$id'";
            
            $res = mysqli_query($insightDBLink,$sql);
            $ResRow = mysqli_fetch_row($res);
            $signedCo = $ResRow[0] ?? 0;
            
            $sql = "select Rate, TaxAccount, ReverseTaxAccount, NonDeductAccount from tblRefVATCode where Category in ('AP','ALL') and TaxCode ='".$InvLineData[$k]['ItemTaxCode']."' and SignedCo = " . $signedCo;
            

            $invLineTaxInfo = getOneRow($sql);
            
			$InvLineData[$k]['Rate'] = "";
			$InvLineData[$k]['TaxAccount'] = "";
			$InvLineData[$k]['ReverseTaxAccount'] = "";
			$InvLineData[$k]['NonDeductAccount'] = "";
			$InvLineData[$k]['ReverseTaxAmt'] = "";

			if($invLineTaxInfo && $invLineTaxInfo["Rate"]) {
				$InvLineData[$k]['Rate'] = $invLineTaxInfo['Rate'];
			}

			if($invLineTaxInfo && $invLineTaxInfo["TaxAccount"]) {
				$InvLineData[$k]['TaxAccount'] = $invLineTaxInfo['TaxAccount'];
			}

			if($invLineTaxInfo && $invLineTaxInfo["ReverseTaxAccount"]) {
				$InvLineData[$k]['ReverseTaxAccount'] = $invLineTaxInfo['ReverseTaxAccount'];
			}

			if($invLineTaxInfo && $invLineTaxInfo["NonDeductAccount"]) {
				$InvLineData[$k]['NonDeductAccount'] = $invLineTaxInfo['NonDeductAccount'];
			}
            
            if (!empty($invLineTaxInfo) && $invLineTaxInfo['Rate'] > 0) {
                $taxRate = $invLineTaxInfo['Rate'] / 100;
            }
            
            $invLineTaxAmt = unformatAmount($InvLineData[$k]['InvAmount']) * $taxRate;
            
            $InvLineData[$k]['ItemTaxAmt'] = number_format($invLineTaxAmt, $decimal);
            
            if (!empty($invLineTaxInfo['ReverseTaxAccount'])) {
                $InvLineData[$k]['ReverseTaxAmt'] = number_format(0 - $invLineTaxAmt, $decimal);
            }
            
            
        } else {
            $InvLineData[$k]['ItemTaxAmt'] = '';
            
        }
        
	
    // 处理状态
    $InvLineData[$k]['Status']=$row['LineStatus'];
    if($row['LineStatus']!='' ){
	  /*if($row['CurrentStep'] == $InvHeaderData['InvCurrentStep'] && $row['LineStatus'] == "On-hold"){
		//array_push($LineStatusDataArr, $row['LineStatus']);
		$OnHoldFind = true;
	  }*/
        $InvLineData[$k]['LineStatus'] = isset($StatusDataArr[$row['CurrentStep']]) ? $StatusDataArr[$row['CurrentStep']].' ('.$row['LineStatus'].')' : '';
    } else {
		$InvLineData[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']];
    }
	
	If ($InvLineData[$k]['PRID']!=''){
		$InvLineData[$k]['PRID'] = PRID($InvLineData[$k]['PRID']);
	}
	
	$InvLineStatus[$k]['ID'] = $InvLineData[$k]['ID'];
	$InvLineStatus[$k]['CurrentStep'] = $InvLineData[$k]['CurrentStep'];
	$InvLineStatus[$k]['LineStatus'] = $InvLineData[$k]['Status'];
	
  }
  

  $InvLineJsonData = dyadicArrayToJson($InvLineData);
  $InvLineStatusJsonData = dyadicArrayToJson($InvLineStatus);
  
  // 读取第三层数据
  $AllInvLineID = [];
  $InvLineID = [];
  $CNInvLineID = [];
  foreach($InvLineData as $row) {
	$AllInvLineID[] = $row['ID'];
	if ($row['RecordType'] !="CN"){
		$InvLineID[] = $row['ID'];
	} else {
		$CNInvLineID[] = $row['ID'];
	}
  }
  
  // 第三次 costitemid 集合
  $CostItemIDArr = [];
  $VchLineData = [];
  if(count($InvLineID)>0 ) {
    $costitem_sql = "";
    $costitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as PaQuantity, py.Amount as PaAmount, ";
    //$costitem_sql .= "py.GLCode, py.CostItemID, pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, ";
    $costitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as OrCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
	$costitem_sql .= "pcc.UnitCost as OrUnitPrice, pcc.Quantity as OrQuantity, pcc.USDAmount as OrAmountUSD, (pcc.Quantity* ";
    $costitem_sql .= "pcc.UnitCost) as OrAmount, py.CreateUser, py.CreateDate, py.LastUpdUser, py.LastUpdDate, pcc.SignedCo, pcc.VendorCode, ";
    $costitem_sql .= "(SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE tblPCReceipts.ConfirmFlag=1 AND tblPCReceipts.CostItemID=pcc.ID ) AS ReQuantity, ";
	//$costitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
	$costitem_sql .= "pcc.CostType, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum,  ";
    //$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc ";
    //$costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") and py.CostItemID=pcc.ID ";
	//$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISVoucher as v ";
	if($ISPrint){
		$costitem_sql .= "py.GLCode FROM tblISMatchCI as py left join tblPCCostItem as pcc on pcc.ID = py.CostItemID ";
	} else {
		$costitem_sql .= "pcc.GLCode FROM tblISMatchCI as py inner join tblPCCostItem as pcc on pcc.ID = py.CostItemID ";
	}
    $costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") ";
	//$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID AND (tblISVoucher.DisbursementID IS NULL or tblISVoucher.DisbursementID =0) AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID).")))";
	//$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID AND (tblISVoucher.VoucherPostDate IS NULL) AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID).")))";
	if($InvHeaderData['InvCurrentStep']!='13'){ 
		$paymentseqsql = "AND tblISVoucher.PaymentSeq = '".$InvHeaderData['NextPaymentSeq']."'";
	} else {
		$paymentseqsql = '';
	}
	$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID $paymentseqsql AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID)."))) ";
	$costitem_sql .= "ORDER BY py.InvLineID, PONumber, pcc.ID";

	//$costitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as PaQuantity, py.Amount as PaAmount FROM tblISMatchCI as py WHERE py.InvLineID in(".implode(',', $InvLineID).") ";
	//echo $costitem_sql;
    $VchLineData = getQueryResult($costitem_sql);
	
	
    
    // 处理第三层数据	
    foreach($VchLineData as $k=>$row ) {
	  $VchLineData[$k]['CostType'] = findCostTypeName($VchLineData[$k]['CostType']);
	  $VchLineData[$k]['CreateUser'] = getUserFullName($VchLineData[$k]['CreateUser']);
	  $VchLineData[$k]['LastUpdUser'] = getUserFullName($VchLineData[$k]['LastUpdUser']);
	  $VchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['CreateDate']));
	  $VchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['LastUpdDate']));
      $CostItemIDArr[] = $row['CostItemID'];
	  $VchLineData[$k]['CostItemID'] = CIID($VchLineData[$k]['CostItemID']);
      $VchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity'], 4);
	  //fung edit
	  $currencyFrom = $row['OrCurrency'];
	  $currencyTo = $InvHeaderData['Currency'];	
	  $PaCurrencyExchange = getCurrencyExchange($currencyFrom,$currencyTo);
      $VchLineData[$k]['PaAmount'] = formatNumber($row['PaAmount'], $decimal, 1);
	  // fung edit end
      $VchLineData[$k]['PaAmountUSD'] = formatNumber($row['PaAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
      $VchLineData[$k]['ReAmount'] = $row['ReQuantity']*$row['OrUnitPrice'];
      $VchLineData[$k]['ReAmountUSD'] = formatNumber(($VchLineData[$k]['ReAmount'])*$currencyExchange[$row['OrCurrency']], 2, 1);
        // fung edit
	  //$VchLineData[$k]['OrAmountUSD'] = ($VchLineData[$k]['OrAmount'])*$currencyExchange[$row['OrCurrency']];
	  $VchLineData[$k]['OrAmountUSD'] = formatNumber($VchLineData[$k]['OrAmount']*$currencyExchange[$row['OrCurrency']], 2, 1);
	  
	  $VchLineData[$k]['OrUnitPrice'] = formatNumber($row['OrUnitPrice'], 4, 1);
	  $VchLineData[$k]['OrAmount'] = formatNumber($row['OrAmount'], $decimal, 1);
	  $VchLineData[$k]['ReAmount'] = formatNumber($VchLineData[$k]['ReAmount'], $decimal, 1);
	  
	  // fung edit end
      //$settled_sql = " SELECT h.Currency, c.Quantity, c.Amount as actual_amount FROM tblISMatchCI c, tblISInvoice h, tblISInvLine l ".
      //"WHERE l.InvoiceID = h.ID AND c.InvLineID = l.ID AND h.InvoiceStatus != 'Void' AND c.CostItemID=".$row['CostItemID'];
	  //$settled_sql = "SELECT p.currency, m.Quantity, m.Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
		//			 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."'";
	  $settled_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
					 //"WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."'";
					 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$VchLineData[$k]['ID']."' AND (m.OriginalInvoiceID IS NULL OR m.OriginalInvoiceID=0)";
	  //echo $settled_sql;
      $SettledArr = getOneRow($settled_sql);
      if(is_array($SettledArr) && count($SettledArr)>0 ){		
        $VchLineData[$k]['SeQuantity'] = formatNumber(floatval($SettledArr['Quantity']),4,1);
        $VchLineData[$k]['SeAmount'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity']),$decimal,1);
        $VchLineData[$k]['SeAmountUSD'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity'])*floatval($currencyExchange[$row['OrCurrency']]),2,1);
		//$VchLineData[$k]['SeAmount'] = formatNumber($VchLineData[$k]['SeAmount'],2,1);
        //$VchLineData[$k]['SeActualAmountUSD'] = formatNumber( floatval($SettledArr['actual_amount']) * floatval($currencyExchange[$row['OrCurrency']]), 2, 1 );
		
		//echo "VchLineData:".$VchLineData[$k]['SeQuantity']." ".$VchLineData[$k]['SeAmount']." ".$VchLineData[$k]['SeAmountUSD'];
      }
    }
    //$VchLineJsonData = dyadicArrayToJson($VchLineData);
  }
  
  // 读取第四次数据, 读取第四层要分为两个部分，第一次读取 tblISMatchReceipt 中的数据，
  // 这时候的数据是已经收货了，已经记录了，可能付款了，可能还没有付款，
  // 第二次读取 tblPCReceipts 中的数据，已经收货了，有收货单，但是还没有记录到第四层中
  $CIMatchIDArr = [];
  foreach($VchLineData as $row ) {
    $CIMatchIDArr[] = $row['ID'];
  }
  if(count($CIMatchIDArr)>0 ) {
	/*$machline_sql = "SELECT m.ID,m.CIMatchID,m.ReceiptID,m.MatchQty as PaQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, r.CostItemID,r.ReceiveDate,".
			  "r.ReceiveQty as ReQuantity,r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			  "(sum(m2.MatchQty)-m.MatchQty) as SeQuantity ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISMatchReceipt as m2 ".
			  "WHERE m.CIMatchID in (".implode(',', $CIMatchIDArr).") and m.ReceiptID=r.ID AND m2.ReceiptID = m.ReceiptID GROUP BY m.ID ORDER BY ReDateFrom, ReDateTo ASC";*/
			  
	/*$machline_sql = "SELECT m.ID, c.ID as CIMatchID, r.ID as ReceiptID, m.MatchQty AS PaQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, 
		r.CostItemID, r.ReceiveDate, r.ReceiveQty AS ReQuantity, r.ConfirmDate, r.DateFrom AS ReDateFrom, r.DateTo AS ReDateTo, r.ConfirmFlag, r.HandshakeFlag, r.EpicorReceiptID, 
		(sum( m2.MatchQty ) - m.MatchQty) AS SeQuantity
		FROM tblISMatchCI c
		LEFT JOIN tblPCReceipts AS r ON r.CostItemID = c.CostItemID
		LEFT JOIN tblISMatchReceipt AS m ON (m.ReceiptID = r.ID and m.CIMatchID = c.ID)
		LEFT JOIN tblISMatchReceipt AS m2 ON m2.ReceiptID = r.ID
		WHERE c.ID
		IN (".implode(',', $CIMatchIDArr).") 
		AND r.ConfirmFlag =1
		GROUP BY c.ID, r.ID
		ORDER BY c.ID, ReDateFrom, ReDateTo ASC";*/
	$machline_sql = "SELECT MAX( m.ID ) AS ID, c.ID AS CIMatchID, r.ID AS ReceiptID, SUM( m.MatchQty ) AS PaQuantity, 
		MAX( m.CreateUser ) AS CreateUser, MAX( m.CreateDate ) AS CreateDate, MAX( m.LastUpdUser ) AS LastUpdUser, MAX( m.LastUpdDate ) AS LastUpdDate, 
		r.CostItemID, r.ReceiveDate, r.ReceiveQty AS ReQuantity, r.ConfirmDate, r.DateFrom AS ReDateFrom, r.DateTo AS ReDateTo, r.ConfirmFlag, r.HandshakeFlag, r.EpicorReceiptID, 
		sum( m2.MatchQty ) AS SeQuantity
		FROM tblISMatchCI c
		INNER JOIN tblPCReceipts AS r ON r.CostItemID = c.CostItemID
		LEFT JOIN tblISMatchReceipt AS m2 ON m2.ReceiptID = r.ID
		LEFT JOIN tblISMatchReceipt AS m ON ( m.ID = m2.ID AND m.CIMatchID = c.ID ) 
		WHERE c.ID
		IN (".implode(',', $CIMatchIDArr).") 
		AND r.ConfirmFlag =1
		GROUP BY c.ID, r.ID
		ORDER BY c.ID, ReDateFrom, ReDateTo ASC";
	  $MchLineData = getQueryResult($machline_sql);
	  
	  //echo $machline_sql;
	  
	  /*if(is_array($CostItemIDArr) && count($CostItemIDArr)>0 ) {
		// 读取收货单信息，但是不包括已经记录到 tblISMatchReceipt 中的收货单
		$HasReceiptsID = '';
		foreach($MchLineData as $row ) {
		  $HasReceiptsID .= $row['ReceiptID'].',';
		}
		$HasReceiptsID = ($HasReceiptsID=='')?'':' and ID not in('.substr($HasReceiptsID, 0, (strlen($HasReceiptsID)-1) ).')';
		$matching_sql2 = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, ".
		  "DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CostItemIDArr).") ".$HasReceiptsID." and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
		$MchLineData2 = getQueryResult($matching_sql2);
		echo "<br>".$matching_sql2;
		foreach($MchLineData2 as $row){
		  $MchLineData[] = $row;
		}
	  }*/
	  
	  // 处理已付和未付数据
	  foreach($MchLineData as $k=>$row ) {
		/*if($row['ID']=='') {
			$MchLineData[$k]['SeQuantity']='0';
			$MchLineData[$k]['SeRemainingQuantity']= ($row['ReQuantity']==0)?0:formatNumber($row['ReQuantity']);
		} else {*/
			//$SeRemainingQuantity = formatNumber($row['ReQuantity']- $row['SeQuantity']);
			
		//$SeQuantity = $row['SeQuantity']-$row['PaQuantity'];
		$SeQuantity = bcsub($row['SeQuantity'], $row['PaQuantity'], 4);
		//$SeRemainingQuantity = formatNumber($row['ReQuantity']-$SeQuantity);
		$SeRemainingQuantity = bcsub($row['ReQuantity'],$SeQuantity, 4);
		if($SeRemainingQuantity <= 0 ){
			$SeRemainingQuantity = '0';
		}	  
		$MchLineData[$k]['SeRemainingQuantity']=  $SeRemainingQuantity;
		if($SeQuantity <= 0){
			$MchLineData[$k]['SeQuantity'] = '0';
		} else {
			$MchLineData[$k]['SeQuantity'] = formatNumber($SeQuantity);
		}			

		//fung edit 19/03/10

		/*if($MchLineData[$k]['SeQuantity'] == '' || $MchLineData[$k]['SeQuantity'] ==0){
			$MchLineData[$k]['SeQuantity'] = '0';
		}*/

		//edit end
		//$SeQuantitySum += $MchLineData[$k]['SeQuantity'];
		
		//}
		$MchLineData[$k]['CostItemID'] = CIID($MchLineData[$k]['CostItemID']);
		$MchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity']);
		$MchLineData[$k]['CreateUser'] = getUserFullName($MchLineData[$k]['CreateUser']);
		$MchLineData[$k]['LastUpdUser'] = getUserFullName($MchLineData[$k]['LastUpdUser']);
		$MchLineData[$k]['CreateDate'] = ($MchLineData[$k]['CreateDate'])?date('d-M-Y H:i:s',strtotime($MchLineData[$k]['CreateDate'])):"";
		$MchLineData[$k]['LastUpdDate'] = ($MchLineData[$k]['LastUpdDate'])?date('d-M-Y H:i:s',strtotime($MchLineData[$k]['LastUpdDate'])):"";
		$MchLineData[$k]['ConfirmDate'] = returnConfirmDate($MchLineData[$k]['ReDateFrom'],$MchLineData[$k]['ConfirmDate']);		
		$MchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($MchLineData[$k]['ReDateFrom']));
		$MchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($MchLineData[$k]['ReDateTo']));
	  }

	  //$MchLineJsonData = dyadicArrayToJson($MchLineData);
  }
  
  // 第三次 CN costitemid 集合
  $CNCostItemIDArr = [];
  $VCNchLineData = [];
  if(count($CNInvLineID)>0 ) {
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){

		$CNOffSetSQL = "";
		
		/*
		$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID ";
		//$CNOffSetSQL .= "m.Amount as CrAmount, m.Quantity as CrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate ";
		//$CNOffSetSQL .= "il.ChargeQty as CrQuantity ";
		//$CNOffSetSQL .= "FROM tblISMatchCI as m, tblISInvLine as il WHERE m.InvLineID=il.ID AND (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 ";
		$CNOffSetSQL .= "FROM tblISInvLine as il WHERE ";
		//$CNOffSetSQL .= "AND InvLineID in(".implode(',', $CNInvLineID).") "; 
		$CNOffSetSQL .= "il.ID IN(SELECT OriginalInvLineID FROM tblISMatchCI WHERE (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 AND InvLineID=$CNInvLineID[$j]) "; 
        */
		
		//Alan Ko - performance tuning
		$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID ";
		$CNOffSetSQL .= " FROM tblISInvLine as il  ";
	    $CNOffSetSQL .= " inner join tblISMatchCI mci on mci.OriginalInvLineID=il.ID  ";
		$CNOffSetSQL .= " and  (mci.CostItemID=0 OR mci.CostItemID IS NULL) AND mci.OriginalInvLineID>0 AND mci.InvLineID=$CNInvLineID[$j] ";
		
		$CNOffSetresult = [];
		$CNOffSetresult = getQueryResult($CNOffSetSQL);
		//var_dump($CNOffSetresult);
		if (count($CNOffSetresult)>0){
			foreach($CNOffSetresult as $k=>$row ) {
				//echo $CNOffSetresult[$k]['OriginalInvLineID']."=";
				$CNOffSetresult[$k]['WithholdAmount'] = calInvLineWithholdAmount($CNOffSetresult[$k]['OriginalInvLineID']);
				$CNOffSetSQL2 = "SELECT m.ID, m.Amount as CrAmount, m.Quantity as CrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, m.OriginalInvLineID, m.GLCode FROM tblISMatchCI as m WHERE (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 AND InvLineID=$CNInvLineID[$j] AND OriginalInvLineID = ".$CNOffSetresult[$k]['OriginalInvLineID']."";
				$CNOffSetresult2 = [];
				$CNOffSetresult2 = getOneRow($CNOffSetSQL2);
				//echo "<br/><br/>".$CNOffSetSQL2."<br/><br/>";
				if(is_array($CNOffSetresult2) && count($CNOffSetresult2)>0){
					$CNOffSetresult[$k]['ID'] = $CNOffSetresult2['ID'];
					$CNOffSetresult[$k]['CrAmount'] = $CNOffSetresult2['CrAmount'];
					$CNOffSetresult[$k]['CrQuantity'] = $CNOffSetresult2['CrQuantity'];
					$CNOffSetresult[$k]['CreateUser'] = $CNOffSetresult2['CreateUser'];	
					$CNOffSetresult[$k]['CreateDate'] = $CNOffSetresult2['CreateDate'];	
					$CNOffSetresult[$k]['LastUpdUser'] = $CNOffSetresult2['LastUpdUser'];
					$CNOffSetresult[$k]['LastUpdDate'] = $CNOffSetresult2['LastUpdDate'];
					$CNOffSetresult[$k]['GLCode'] = $CNOffSetresult2['GLCode'];
				}
				//echo calInvLineWithholdAmount($CNOffSetresult[$k]['OriginalInvLineID']);
			}
			array_splice($VCNchLineData, count($VCNchLineData), 0, $CNOffSetresult);
		}
		
		//echo "<br/><br/>".$CNOffSetSQL."<br/><br/>";

	}
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){
	//echo $CNInvLineID[$j];
	/*
		$CNCreditBackcostitem_sql = "SELECT ($CNInvLineID[$j]) as InvLineID, py.CostItemID, 
									 pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, 
									 pcc.POLineNum, pcc.UnitCost as PaidUnitPrice, pcc.SignedCo, pcc.VendorCode, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode,
									 (SELECT sum(Quantity) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, 
									 (SELECT sum(Amount) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, 
									 (SELECT DMNum FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND tblISVoucher.DMPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID AND tblISMatchCI.OriginalInvoiceID = OriginalInvoiceID LIMIT 1) AS DebitMemoNo, 
									 (SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType , 
									 il.InvoiceID as OriginalInvoiceID 
									 FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISInvLine as il 
									 WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE 
									 InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) AND tblISInvLine.RecordType = 'Charge') 
									 AND py.CostItemID in(SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) 
									 AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID 
									 GROUP BY il.InvoiceID, py.CostItemID HAVING py.CostItemID in (SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ORDER BY il.InvoiceID ASC";
       */
	   
	   //Alan Ko - performance tuning
	    $CNCreditBackcostitem_sql = "SELECT ($CNInvLineID[$j]) as InvLineID, py.CostItemID, 
									 pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, 
									 pcc.POLineNum, pcc.UnitCost as PaidUnitPrice, pcc.SignedCo, pcc.VendorCode, pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode,
									 (SELECT sum(Quantity) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, 
									 (SELECT sum(Amount) FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND InvLineID in (".implode(',', $AllInvLineID).") AND tblISVoucher.VoucherPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, 
									 (SELECT DMNum FROM tblISMatchCI, tblISVoucher WHERE tblISMatchCI.VoucherID=tblISVoucher.ID 
									 AND tblISVoucher.DMPostDate is NOT NULL AND tblISMatchCI.CostItemID=py.CostItemID AND tblISMatchCI.OriginalInvoiceID = OriginalInvoiceID LIMIT 1) AS DebitMemoNo, 
									 (SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType , 
									 il.InvoiceID as OriginalInvoiceID 
									 FROM tblISMatchCI as py
									   inner join tblISInvLine il 
									     on 
										        il.InvoiceID = py.OriginalInvoiceID
										    and il.RecordType = 'Charge'
                                            and (py.OriginalInvLineID =0 OR py.OriginalInvLineID IS NULL )
                                            AND py.CostItemID >0 AND py.InvLineID=$CNInvLineID[$j]
    
                                        inner join tblPCCostItem pcc on py.CostItemID=pcc.ID
										
									 WHERE 
									   1=1
									 AND py.CostItemID in(SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) 
									 GROUP BY il.InvoiceID, py.CostItemID HAVING py.CostItemID in (SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ORDER BY il.InvoiceID ASC";
									 
		$result = [];
		$result = getQueryResult($CNCreditBackcostitem_sql);
		//echo "<br/><br/>".$CNCreditBackcostitem_sql."<br/><br/>";
		//var_dump($result);
		
		$filterSQL = "SELECT ID, CostItemID, OriginalInvoiceID, CreateUser, CreateDate, LastUpdUser, LastUpdDate, ".
		"(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdQuantity, ".
		"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = m.ID ) AND CostItemID = m.CostItemID AND ID != m.ID ) as CrdAmount, ".
		"(SELECT sum(Quantity) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID = m.CostItemID AND ID = m.ID) as CrQuantity, ".
		"(SELECT sum(Amount) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID = m.CostItemID AND ID = m.ID) as CrAmount ".
		"FROM tblISMatchCI as m WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]";
		$filterresult = getQueryResult($filterSQL);
		//echo "<br/><br/>".$filterSQL."<br/><br/>";
		//var_dump($filterresult);
		
		$finalresult = [];
		foreach($result as $k=>$row ) {
			foreach($filterresult as $row2 ) {
				if ($row['CostItemID']==$row2['CostItemID'] && $row['OriginalInvoiceID']==$row2['OriginalInvoiceID']){
					//echo "<br/><br/>".$row2['CostItemID'].":";
					//echo $k;
					//var_dump($result[$k]);
					//$row['CreateUser'] = $row2['CreateUser'];
					//$row['CreateDate'] = $row2['CreateDate'];
					$result[$k]['ID'] = $row2['ID'];
					$result[$k]['CrdQuantity'] = $row2['CrdQuantity'];
					$result[$k]['CrdAmount'] = $row2['CrdAmount'];
					$result[$k]['CrQuantity'] = $row2['CrQuantity'];
					$result[$k]['CrAmount'] = $row2['CrAmount'];
					$result[$k]['CreateUser'] = $row2['CreateUser'];
					$result[$k]['CreateDate'] = $row2['CreateDate'];
					$result[$k]['LastUpdUser'] = $row2['LastUpdUser'];
					$result[$k]['LastUpdDate'] = $row2['LastUpdDate'];
					//$row[$k]['LastUpdDate'] = $row2['LastUpdDate'];
					array_push($finalresult, $result[$k]);
					//array_splice($finalresult, count($finalresult), 0, $result[$k]);
					//array_splice($VCNchLineData, count($VCNchLineData), 0, $finalresult);
				}
			}			
		}
		//var_dump($finalresult);
		if (count($result)>0){
			array_splice($VCNchLineData, count($VCNchLineData), 0, $finalresult);
		}
		
		
		//echo "<br/><br/>".$CNCreditBackcostitem_sql."<br/><br/>";
    }
	
	//var_dump($VCNchLineData);
	
    // 处理第三层CN数据	
    foreach($VCNchLineData as $k=>$row ) {
		$VCNchLineData[$k]['CNType'] = (($row['CostItemID'] ?? 0)>0)?"Refund":"Offset";
		$VCNchLineData[$k]['CreateUser'] = getUserFullName($VCNchLineData[$k]['CreateUser']);
		$VCNchLineData[$k]['LastUpdUser'] = getUserFullName($VCNchLineData[$k]['LastUpdUser']);
		$VCNchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['CreateDate']));
		$VCNchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['LastUpdDate']));
		$VCNchLineData[$k]['CrAmountUSD'] = formatNumber($row['CrAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
		
		if (($row['CostItemID'] ?? "")!=""){
			$CNCostItemIDArr[] = $row['CostItemID'];
			$VCNchLineData[$k]['PaidQuantity'] = ($row['PaidQuantity']==0)?0:formatNumber($row['PaidQuantity'], 4);		
			$VCNchLineData[$k]['PaidAmountUSD'] = formatNumber($row['PaidAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
			$VCNchLineData[$k]['CrdQuantity'] = ($row['CrdQuantity']==0)?0:formatNumber($row['CrdQuantity'], 4);
			$VCNchLineData[$k]['CrdAmount'] = ($row['CrdAmount']==0)?0:formatNumber($row['CrdAmount'], $decimal, 1);
			$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber($row['CrdAmount']*$currencyExchange[$row['PaidCurrency']], 2, 1);
			$VCNchLineData[$k]['CostItemID'] = CIID($VCNchLineData[$k]['CostItemID']);
			
			$VCNchLineData[$k]['PaidAmount'] = formatNumber($row['PaidAmount'], $decimal, 1);
			$VCNchLineData[$k]['PaidUnitPrice'] = formatNumber($row['PaidUnitPrice'], 4, 1);
			/*$Credited_sql = "SELECT sum(m.Quantity) as Quantity, sum(m.Amount) as Amount FROM  tblISMatchCI as m , tblPCCostItem as p ".
						 "WHERE m.CostItemID = p.ID AND m.CostItemID ='".$row['CostItemID']."' AND m.ID !='".$row['ID']."' ".
						 "AND (m.OriginalInvoiceID is NOT NULL AND m.OriginalInvoiceID !=0 ) AND (m.OriginalInvLineID is NOT NULL AND m.OriginalInvLineID !=0 )";
			echo "<br/><br/>".$Credited_sql."<br/><br/>";
			$CreditedArr = getOneRow($Credited_sql);
			if(is_array($CreditedArr) && count($CreditedArr)>0 ){		
				//$VCNchLineData[$k]['CrdQuantity'] = formatNumber(floatval($CreditedArr['Quantity']),2,1);
				$VCNchLineData[$k]['CrdAmount'] = formatNumber(floatval($row['PaidUnitPrice'])*floatval($CreditedArr['Quantity']),2,1);
				$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber(floatval($row['PaidUnitPrice'])*floatval($CreditedArr['Quantity'])*floatval($currencyExchange[$row['PaidCurrency']]),2,1);
			}
			*/
		} else {
			$VCNchLineData[$k]['WithholdAmountUSD'] = ($row['WithholdAmount']!="")?formatNumber($row['WithholdAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1):"";
			$VCNchLineData[$k]['WithholdAmount'] = formatNumber($row['WithholdAmount'], $decimal, 1);
		}
		
		$VCNchLineData[$k]['CrQuantity'] = ($row['CrQuantity']==0)?0:formatNumber($row['CrQuantity'], 4);
		$VCNchLineData[$k]['CrAmount'] = ($row['CrAmount']==0)?0:formatNumber($row['CrAmount'], $decimal, 1);
		
    }
    //$VCNchLineJsonData = dyadicArrayToJson($VCNchLineData);
  }
  
  // 读取第四次CN数据, 读取第四层要分为两个部分，第一次读取 tblISMatchReceipt 中的数据，
  // 这时候的数据是已经收货了，已经记录了，可能付款了，可能还没有付款，
  // 第二次读取 tblPCReceipts 中的数据，已经收货了，有收货单，但是还没有记录到第四层中
  $CNCIMatchIDArr = [];
  $CNMchLineData = [];
  //$CNCIIDArr = array();
  foreach($VCNchLineData as $row ) {
    if ($row['ID']!=""){
		$CNCIMatchIDArr[] = $row['ID'];
		//$CNCIIDArr[] = $row['CostItemID'];
	}
  }
  if(count($CNCIMatchIDArr)>0 ) {
	
	$CNmachlineresult = [];
	for ($j=0 ;$j<count($CNCIMatchIDArr);$j++){
	  $CNmachline_sql = "SELECT m.ID, ($CNCIMatchIDArr[$j]) as CIMatchID,m.ReceiptID,m.MatchQty as MCrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, r.CostItemID, r.ReceiveDate, ".
			  "r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.VoucherPostDate is NOT NULL) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID=(SELECT CostItemID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND ID != $CNCIMatchIDArr[$j]) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE (CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID NOT IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) )AND ReceiptID = m.ReceiptID ) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE ID IN(SELECT CIMatchID FROM tblISMatchReceipt WHERE CIMatchID NOT IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) AND ReceiptID = m.ReceiptID) AND OriginalInvoiceID > 0 AND OriginalInvoiceID != (SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND CostItemID=$CNCostItemIDArr[$j] ) ) AS MCrdQuantity ".
			  //"FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISVoucher as v, tblISMatchCI as ci ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r ".
			  "WHERE m.CIMatchID =$CNCIMatchIDArr[$j] and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
			  //"WHERE v.ID=ci.VoucherID AND ci.ID=m.CIMatchID AND v.DisbursementID>0 AND ".
			  //"m.CIMatchID in (SELECT ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT InvLineID FROM tblISMatchCI WHERE ID = '".$CNCIMatchIDArr[$j]."'))) AND CostItemID = $CNCostItemIDArr[$j]) and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
	  	
		
		$CNmachlineresult = getQueryResult($CNmachline_sql);

		if (count($CNmachlineresult)>0){
			array_splice($CNMchLineData, count($CNMchLineData), 0, $CNmachlineresult);
		}

	}  
	  // 处理已付和未付数据
	  foreach($CNMchLineData as $k=>$row ) {

		  $MCrdRemainingQuantity = formatNumber($row['MPaidQuantity'] + ($row['MCrdQuantity']));

		$CNMchLineData[$k]['CostItemID'] = CIID($CNMchLineData[$k]['CostItemID']);
		$CNMchLineData[$k]['MPaidQuantity'] = ($row['MPaidQuantity']==0)?0:formatNumber($row['MPaidQuantity']);
		$CNMchLineData[$k]['MCrdQuantity'] = ($row['MCrdQuantity']==0)?0:formatNumber($row['MCrdQuantity']);
		$CNMchLineData[$k]['MCrdRemainingQuantity'] = ($MCrdRemainingQuantity==0)?0:$MCrdRemainingQuantity;
		$CNMchLineData[$k]['MCrQuantity'] = ($row['MCrQuantity']==0)?0:formatNumber($row['MCrQuantity']);
		$CNMchLineData[$k]['CreateUser'] = getUserFullName($CNMchLineData[$k]['CreateUser']);
		$CNMchLineData[$k]['LastUpdUser'] = getUserFullName($CNMchLineData[$k]['LastUpdUser']);
		$CNMchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k]['CreateDate']));
		$CNMchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k]['LastUpdDate']));
		$CNMchLineData[$k]['ConfirmDate'] = returnConfirmDate($CNMchLineData[$k]['ReDateFrom'],$CNMchLineData[$k]['ConfirmDate']);
		$CNMchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateFrom']));
		$CNMchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($CNMchLineData[$k]['ReDateTo']));
	  }

  }
  
  //Payment History
  //$CostItemIDArr = array();
  $PHistoryData = [];
  if(count($InvLineID)>0 ) {
    $PHistorySQL = "";
    $PHistorySQL .= "SELECT v.VoucherNum, v.DMNum, d.DisbNum, d.Currency, d.Amount, d.PaymentReference, d.PaymentDate, ";
	$PHistorySQL .= "d.BankReference, d.CreateUser, d.CreateDate, d.LastUpdUser, d.LastUpdDate, p.VoucherAmount ";
	$PHistorySQL .= "FROM tblISDisbursement as d, tblISVoucher as v, tblISPayment as p ";
	$PHistorySQL .= "WHERE d.ID = p.DisbursementID and p.VoucherID = v.ID and v.InvoiceID=".$id;

    $PHistoryData = getQueryResult($PHistorySQL);
	
	
    
    // 处理第五层数据	
    foreach($PHistoryData as $k=>$row ) {
	  $PHistoryData[$k]['CreateUser'] = getUserFullName($PHistoryData[$k]['CreateUser']);
	  $PHistoryData[$k]['LastUpdUser'] = getUserFullName($PHistoryData[$k]['LastUpdUser']);
	  $PHistoryData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k]['CreateDate']));
	  $PHistoryData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k]['LastUpdDate']));
	  $PHistoryData[$k]['PaymentDate'] = date('d-M-Y',strtotime($PHistoryData[$k]['PaymentDate']));
    }
    //$PHistoryJsonData = dyadicArrayToJson($PHistoryData);
  }
  
  // 读取所有属于 Invoice Line 页面的 EventLog
  //$InvEventLogSql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInvLine' AND ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."')";
  //$InvEventLogSql = "SELECT *, e.Description as Description, g.Description as DocTypeDesc FROM tblPCEventLog as e , tblGenericCode as g WHERE e.DocType = g.CodeValue AND g.CodeType='DocType' AND g.CodeCat='EventISLin' AND e.LevelInd='ISInvLine' AND e.ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."') ORDER BY e.ReferenceID ASC, e.LogDate ASC";
	$InvEventLogSql =  "SELECT e.ReferenceID, g.Description AS DocTypeDesc, e.DocType, e.Description AS Description, e.Attachment, e.Original_file, e.LogDate, e.LogUser, e.Action
						FROM tblPCEventLog AS e, tblGenericCode AS g, tblISInvLine AS l
						WHERE e.DocType = g.CodeValue
						AND g.CodeType =  'DocType'
						AND g.CodeCat =  'EventISLin'
						AND e.LevelInd =  'ISInvLine'
						AND e.ReferenceID = l.ID
						AND InvoiceID =  '$id'
						ORDER BY e.ReferenceID ASC , e.LogDate ASC";
  $InvEventLogData = getQueryResult($InvEventLogSql);
  $InvEventLogJsonData = dyadicArrayToJson($InvEventLogData);
  
  // 读取 Settlement EventLog
  $PaymentEventLogSql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInv' AND ReferenceID='".$id."' ORDER BY LogDate ASC";
  //$PaymentEventLogSql = "SELECT *, e.Description as Description, g.Description as DocTypeDesc FROM tblPCEventLog as e , tblGenericCode as g where e.DocType = g.CodeValue AND g.CodeCat='EventISHdr' AND e.LevelInd='ISInv' AND e.ReferenceID='".$id."'";
  //echo $PaymentEventLogSql;
  $PaymentEventLogData = getQueryResult($PaymentEventLogSql); 

} else {
  // 新增状态下
  $InvHeaderData['FID'] = '<font color="red">New</font>';
}

// 处理动态用户列表
$VerifyDataList = [];
$VerifyDataList = getVerifyDataList($id);
// 去除重复的角色
$HasRoleArr = [];
foreach($VerifyDataList as $k=>$row) {
  $now_role = $row['Role'];
  if(in_array($now_role, $HasRoleArr)){
    unset($VerifyDataList[$k]);
  } else {
    array_push($HasRoleArr, $now_role);
  }
}

$InvCurrentStep = "";
$CurrentButton = "";
$InvCurrentStep = $InvHeaderData['InvCurrentStep'] ?? "";
foreach($VerifyDataList as $row ) {
  if($row['Sequence']==$InvCurrentStep) {
    $CurrentButton = $row['Button'];
    $CurrentStatus = $row['Status'];
    break;
  }
}

// 读取每个流程中的用户账号
//$FlowSql = "SELECT F.Sequence,F.ActionUser,F.StatusName,U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, S.Region ".
          //"FROM tblPCActFlow AS F LEFT JOIN tblStaffInfo AS U ON U.LoginName=F.ActionUser LEFT JOIN tblStaffGps AS S ON U.LoginName=S.LoginName WHERE LevelInd='IS' AND ReferenceID='".$id."' ";
/*
$FlowSql = "SELECT F.Sequence, F.ActionUser, F.StatusName, U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, S.Region
			FROM tblPCActFlow AS F
			LEFT JOIN tblStaffInfo AS U ON U.LoginName = F.ActionUser
			JOIN tblGenericCode AS G ON F.Sequence = G.Sequence
			JOIN tblStaffGps AS S ON S.GroupID = G.CodeValue
			AND F.ActionUser = S.LoginName
			WHERE CodeType = 'ISStatus'
			AND CodeCat = 'Role'
			AND LevelInd = 'IS'
			AND ReferenceID = '$id'
			ORDER BY F.Sequence ASC";
*/

$FlowSql = "SELECT F.Sequence, F.ActionUser, F.StatusName, U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, S.Region, S.LoginName
			FROM tblPCActFlow AS F
			LEFT JOIN tblStaffInfo AS U ON U.LoginName = F.ActionUser
			JOIN tblGenericCode AS G ON F.Sequence = G.Sequence
			LEFT JOIN tblStaffGps AS S ON S.GroupID = G.CodeValue
			AND F.ActionUser = S.LoginName
			WHERE CodeType = 'ISStatus'
			AND CodeCat = 'Role'
			AND LevelInd = 'IS'
			AND ReferenceID = '$id'
			ORDER BY F.Sequence ASC";

$FlowArr = getQueryResult($FlowSql);
$FlowActData = [];
foreach($FlowArr as $k=>$row) {
  $row['UserFullName'] = getUserFullName($row);
  $FlowActData[$row['Sequence']]=$row;
}

$PaymentApproverDataList = [];
$PaymentApproverDataList = getPaymentApproverDataList();
$minPaymentApprovalAmount = getMinPaymentApprovalAmount();

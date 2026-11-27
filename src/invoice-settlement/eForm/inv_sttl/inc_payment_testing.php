<?php 

include_once("IS_Common.php");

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
	$SQL_co = "select Description from tblGenericCode where CodeCat = 'Status' and CodeType = 'ISStatus' and Sequence =  (SELECT min(InvCurrentStep) + 1 FROM tblISInvoice WHERE ID = '$_GET[id]') ";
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
	}

 //echo $SQL_co;

if($_POST['issubmit']=='true') {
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
	  if (isset($_POST['InvoiceAmount'])) $InvFieldValue .= "InvoiceAmount='".$_POST['InvoiceAmount']."',";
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
	  if ($_POST['InvoiceAmount']!='') $InvFieldValue .= "InvoiceAmount='".$_POST['InvoiceAmount']."',";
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
  // $InvFieldValue .= "InvoiceStatus='Save',";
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
    // 如果需要更新流程
  } else {
    // 增加第一层的数据
    $InvFieldValue .= ",CreateUser='".$PHP_AUTH_USER."',";
    $InvFieldValue .= "CreateDate='".date('Y-m-d H:i:s')."'";
    
    $insertSql = "INSERT INTO tblISInvoice SET ".$InvFieldValue;
    if(mysqli_query($insightDBLink,$insertSql)) {
      // 如果新增成功, 则加入流程数据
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
    $VerifiedUser = $_POST['Verified_'.$res[$i]['Sequence']];
    if($VerifiedUser!=''){
      $verify_sql = "UPDATE tblPCActFlow SET ActionUser='".$VerifiedUser."' WHERE LevelInd='IS' ".
        "AND ReferenceID='".$ref_id."' AND Sequence='".$res[$i]['Sequence']."'";
      mysqli_query($insightDBLink,$verify_sql);
    }
  }
  
  // --- --- --- --- --- --- --- --- ---    保存第二层数据   --- --- --- --- --- --- --- --- ---
  // 读取第二层数据
  $data_level2 = $_POST['data_level_row2'];
  $data_arr2 = [];
  if($data_level2) {
    foreach($data_level2 as $row ) {
      $rowdata = parse_data_row($row);
      $data_arr2[] = $rowdata;
    }
  }
  
  // 处理每一行数据
  foreach($data_arr2 as $k=>$row) {
    $data_arr = [];
    $fields = '';
    $fields .= "InvoiceID='".intval($_POST['id'])."',";
    $fields .= "InvoiceLine='".$row['InvoiceLine']."',";
    $fields .= "Description='".preg_replace("/[\'\"]/", "", $row['Description'])."',"; // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
    $fields .= "PeriodFrom='".$row['PeriodFrom']."',";
    $fields .= "PeriodTo='".$row['PeriodTo']."',";
	$fields .= "ChargeQty='".$row['ChargeQty']."',";
    $fields .= "VendorRef='".$row['VendorRef']."',";
    $fields .= "PONum='".$row['PONum']."',";
    $fields .= "InvAmount='".$row['InvAmount']."',";
	$fields .= "DisputeAmount='".$row['DisputeAmount']."',";
	if (isset($_POST['NettingFlag'])) $fields .= "NettingFlag='".$_POST['NettingFlag']."',";
	$fields .= "TaxFlag='".$row['TaxFlag']."',";
	
	$rowDisputeAmount = formatNumber($row['DisputeAmount'], 4, 1);
	$rowInvAmount = formatNumber($row['InvAmount'], 4, 1);
	$rowPaidAmount = formatNumber($row['PaidAmount'], 4, 1);
	$rowPaymentAmount = formatNumber($row['PaymentAmount'], 4, 1);
	$rowCNOffSetAmount = formatNumber($row['CNOffSetAmount'], 4, 1);	
	
	if ($rowInvAmount>=0){
		$fields .= "RecordType='Charge',";
		$RecordType = "Charge";
	} elseif ($rowInvAmount<0){
		$fields .= "RecordType='CN',";
		$RecordType = "CN";
	}
	
	if ($rowDisputeAmount>0 && $rowPaymentAmount == 0 && $rowDisputeAmount == $rowInvAmount-$rowPaidAmount-$rowCNOffSetAmount){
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
    $fields .= "CurrentStep='".$row['CurrentStep']."'";
    
    if($row['dataid']=='') {
	  $fields .= ", CreateUser='".$PHP_AUTH_USER."',";
	  $fields .= "CreateDate='".date('Y-m-d H:i:s')."'";
      $sql = "INSERT INTO tblISInvLine SET ".$fields;
      $result = mysqli_query($insightDBLink,$sql);
	  
	    //echo $sql;
	
      if($result) {
        $newid = mysqli_insert_id($insightDBLink);
        $data_arr2[$k]['dataid'] = $newid;
      }
    } else {
      $newid = intval($row['dataid']);
      $sql = "UPDATE tblISInvLine SET ".$fields." WHERE ID=".$newid;
      mysqli_query($insightDBLink,$sql);
	  
	  
	  //echo $sql;
	//echo "Leeds United";
    }
	if ($row['TaxFlag']==1 && $newid !='' && $RecordType=="Charge"){	
		
		$select_sql = "SELECT ID FROM tblISMatchCI WHERE CostItemID=0 AND InvLineID ='".$newid."'";
		$MatchCIID = getOneCell($select_sql);
		
		$MatchCILastUpdUser=$PHP_AUTH_USER;
		$MatchCILastUpdDate=date('Y-m-d H:i:s');
		
		
		if($MatchCIID==''){		

			$MatchCICreateUser=$PHP_AUTH_USER;
			$MatchCICreateDate=date('Y-m-d H:i:s');
			
			//$result_sql = "REPLACE INTO tblISMatchCI SET ID='".$MatchCIID."', InvLineID ='".$newid."', CostItemID=0, Quantity =1, Amount='".$row['InvAmount']."', LastUpdUser='".$MatchCILastUpdUser."', LastUpdDate='".$MatchCILastUpdDate."', CreateUser='".$MatchCICreateUser."', CreateDate='".$MatchCICreateDate."'";
			//$result_sql = "INSERT INTO tblISMatchCI SET InvLineID ='".$newid."', CostItemID=0, Quantity =1, Amount='".$row['InvAmount']."', LastUpdUser='".$MatchCILastUpdUser."', LastUpdDate='".$MatchCILastUpdDate."', CreateUser='".$MatchCICreateUser."', CreateDate='".$MatchCICreateDate."'";
			$result_sql = "INSERT INTO tblISMatchCI SET ";
			$result_sql.= "InvLineID ='".$newid."', CostItemID=0, Quantity =1, Amount='".$row['InvAmount']."', ";
			$result_sql.= "GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'TaxGLCode' AND CodeValue=(SELECT SignedCo FROM tblISInvoice WHERE ID = '".$id."')  limit 1), ";
			$result_sql.= "LastUpdUser='".$MatchCILastUpdUser."', LastUpdDate='".$MatchCILastUpdDate."', CreateUser='".$MatchCICreateUser."', CreateDate='".$MatchCICreateDate."'";

		} else {
			$result_sql = "UPDATE tblISMatchCI SET Quantity =1, Amount='".$row['InvAmount']."', ";
			$result_sql.= "GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'TaxGLCode' AND CodeValue=(SELECT SignedCo FROM tblISInvoice WHERE ID = '".$id."')  limit 1), ";
			$result_sql.= "LastUpdUser='".$MatchCILastUpdUser."', LastUpdDate='".$MatchCILastUpdDate."' WHERE CostItemID=0 AND InvLineID ='".$newid."' AND ID='".$MatchCIID."'";
		}
		
		$result = mysqli_query($insightDBLink,$result_sql);	
	}
	
    if ($row['TaxFlag']==0 && $newid !='' && $RecordType=="Charge"){
		remove_costitem_with_taxflag($newid);
	}
	
  }
  // --- --- --- --- --- --- --- --- ---    保存第二层 EventLog   --- --- --- --- --- --- --- --- ---
  // 读取EventLog数据
  $inv_event_log = $_POST['inv_event_log'];
  $event_log_arr = [];
  if($inv_event_log) {
    foreach($inv_event_log as $row ) {
      $rowdata = parse_data_row($row);
      $event_log_arr[] = $rowdata;
    }
  }

// $karen=0;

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

// $karen++;
// echo "<BR>karen inv details-".$karen;
      
      if($row['AttachId'] != '' ) {
        $eventSql = "UPDATE tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$ReferenceID."', ".
          "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$row['DocType']."', ".
          "Description='".$row['Description']."', Action='".$row['Email']."'";	  
		$eventSql .= " WHERE ID='".intval($row['AttachId'])."'";
// echo "<BR>".$eventSql;
      } else {
        $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInvLine', ReferenceID='".$ReferenceID."', ".
          "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$row['DocType']."', ".
          "Description='".$row['Description']."', Action='".$row['Email']."'";
	
// echo "<BR>".$eventSql;
      }
      mysqli_query($insightDBLink,$eventSql);
	  if ($row['Email']!=""){
			sendEmailEventLog($evl_ref_id, $PHP_AUTH_USER, $row['DocType'], $row['Description'], $row['AttachId'], $row['Email']);
	  }
	  //echo $eventSql;
    }
  }
  
  // --- --- --- --- --- --- --- --- ---    保存第三层数据   --- --- --- --- --- --- --- --- ---
  // 读取第三层数据
  $data_level3 = $_POST['data_level_row3'];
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
    $data_arr['Amount']=$row['PaAmount'];
    $data_arr['GLCode']=preg_replace("/[^A-Za-z0-9]/", "", $row['GLCode']); // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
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

  $data_level4 = $_POST['data_level_row4'];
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
    // 数据处理 ID, CIMatchID, ReceiptID, MatchQty
    $data_arr['CIMatchID'] = $row['parentdataid']; // 父层ID
    $data_arr['ReceiptID']=$row['ReceiptID'];
    $data_arr['MatchQty']=$row['PaQuantity'];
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
  
  // --- --- --- --- --- --- --- --- ---    保存第三层CN数据   --- --- --- --- --- --- --- --- ---
  // 读取第三层CN数据
  $data_level3a = $_POST['data_level_row3a'];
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
    $data_arr['Amount']=$row['CrAmount'];
    $data_arr['GLCode']=preg_replace("/[^A-Za-z0-9]/", "", $row['GLCode']); // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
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

  $data_level4a = $_POST['data_level_row4a'];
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
  $data_moves  = $_POST['data_move_ids'];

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

  // --- --- --- --- --- --- --- --- --- 更新 Invoice Status --- --- --- --- --- --- --- --- ---
  if ($_SESSION["id"]!=''){
	  $StatusSql = 'SELECT InvoiceStatus,InvCurrentStep  FROM tblISInvoice WHERE ID ='.$id;
	  $InvStatus = getOneRow($StatusSql);
	  
	  updateInvStatusByInvId($id, $InvStatus['InvoiceStatus'], $InvStatus['InvoiceStatus'], $InvStatus['InvCurrentStep']); 
  
  // --- --- --- --- --- --- --- --- --- 新增 After-the-fact PR --- --- --- --- --- --- --- ---
  $is_atf_pr = $_POST['is_atf_pr'];
  if ($is_atf_pr == "true") createAfterTheFactPR($id, $PHP_AUTH_USER);
  
  // --- --- --- --- --- --- --- --- --- AP voucher handshake when HeaderStatus change from Awaiting for Fin Verification to Fin. Verified --- --- --- --- --- --- --- ---
	  $APHandshakeResult = "NotCall";
	  
	  $StatusSql1 = 'SELECT InvoiceStatus,InvCurrentStep  FROM tblISInvoice WHERE ID ='.$id;
	  $InvStatus1 = getOneRow($StatusSql1);
	  
	  //echo $_POST['InvoiceStatusValue'];
	  //echo " TO ".$InvStatus1['InvoiceStatus']." (InvCurrentStep = ".$InvStatus1['InvCurrentStep'].")";
	  if($_POST['InvCurrentStep']=="10" && $InvStatus1['InvCurrentStep'] == "11"){
		include_once 'AP_Handshake.php';
		$APHandshakeResult = AP_Handshake($id, $InvStatus1['InvCurrentStep']);
	  }
  }
  //echo "APHandshakeResult=".$APHandshakeResult;
  
  // 完成数据处理, 关闭窗口
  if($_SESSION["id"] !='' ) {
    header("Location: payment.php?id=".$_SESSION["id"]."&InvoiceLine=".$_POST['CurrentInvoiceLine']."&FROM=".$_POST['InvCurrentStep']."&TO=".$InvStatus1['InvCurrentStep']."&AP=".$APHandshakeResult);
	//header("Location: payment.php?id=".$_SESSION["id"]);
    //header("Location: payment.php?id=".$new_id);
  } else if ($_SESSION["id"] =='' ) {
    /*$SQL = "Select Max(ID) from tblISInvoice";

   $DBT1 = mysqli_query($insightDBLink,$SQL);
   $DBTrow = mysqli_fetch_row($DBT1);
   $MAX_ID = $DBTrow[0];
   */
    //header("Location: payment.php?id=".$MAX_ID."&SQL=".$insertSql);
    header("Location: payment.php?id=".$evl_ref_id);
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
$id = intval($_REQUEST['id']);

// 读取货币汇率数据
$currencyExchange = getCurrencyExchange();
$ajaxCurExchange = assocArrayToJson($currencyExchange);
// 如果ID存在则是编辑状态，否则就是新增状态
$InvHeaderData = [];
$InvLineJsonData = "[]";
$VchLineJsonData = "[]";
$MchLineJsonData = "[]";
$VCNchLineJsonData = "[]";
$CNMchLineJsonData = "[]";
$InvEventLogJsonData = "[]";

if($id>0) {
  $action = 'edit';
  // 读取第一层数据
  $fields  ="inv.ID,inv.SignedCo,inv.VendorCode,inv.InvoiceNum,inv.NormalizedInvoiceNum,inv.ReceiveDate,inv.InvoiceDate,inv.DueDate,";
  $fields .="inv.PaymentTerm,inv.Currency,inv.InvoiceAmount,inv.InvoiceStatus,inv.NextPaymentSeq,inv.CreateUser,";
  $fields .="inv.CreateDate,inv.LastUpdUser,inv.LastUpdDate,inv.InvCurrentStep,inv.PaytoCode,inv.PaymentCode,inv.ChargeCompName,inv.NettingFlag,";
  $fields .="(select CoName from tblVendor as v where v.vendor_status='A' and v.EpicorCode=inv.VendorCode) as VendorName,";
  $fields .="(select f.ActionUser from tblPCActFlow as f where f.LevelInd='IS' and f.ReferenceID=inv.ID and f.Sequence=inv.InvCurrentStep) as HandBy ";
  $fields .=", NextPaymentSeq ";
  $sql1 = 'SELECT '.$fields.' FROM tblISInvoice as inv WHERE inv.ID='.$id;
  $InvHeaderData = getOneRow($sql1);
  
  // 处理第一层数据
  $InvHeaderData['FID'] = 'IS'.sprintf('%08d', $InvHeaderData['ID']);
  $InvHeaderData['CreateUserFullName'] = getUserFullName($InvHeaderData[CreateUser]);
  $InvHeaderData['LastUpdUserFullName'] = getUserFullName($InvHeaderData[LastUpdUser]);
  $InvHeaderData['VendorName'] = $InvHeaderData['VendorName'].'('.$InvHeaderData['VendorCode'].')';
  $InvHeaderData['HandByName'] = getUserFullName($InvHeaderData['HandBy']);
  // 处理是否是紧急情况
  $UrgentFlag1 = '';
  $UrgentFlag2 = '';
  if($InvHeaderData['UrgentFlag']==1 ){
    $UrgentFlag1='checked';
  } else {
    $UrgentFlag2='checked';
  }
  
  // 处理 Term
  $InvHeaderData['PaymentTerm'] = ceil( (strtotime($InvHeaderData['DueDate'])-strtotime($InvHeaderData['InvoiceDate']))/86400 );
  // 读取第二层数据
  $invline_sql = "SELECT l.ID, l.InvoiceID, l.InvoiceLine, l.Description, l.PeriodFrom, l.PeriodTo, l.ChargeQty, l.VendorRef, l.PONum, l.InvAmount, ".
	  "l.DisputeAmount, l.LineStatus, l.CurrentStep, l.PRRequester, l.PRLineID, l.NettingFlag, l.TaxFlag, l.RecordType, l.CreateUser, l.CreateDate, l.LastUpdUser, l.LastUpdDate, ".
	  "(SELECT Currency from tblPCCostItem where PONum=l.PONum limit 1) as Currency, ".
	  "(SELECT ReqID FROM `tblPCReqDetail` WHERE ID = l.PRLineID) as PRID, ".
      //"(SELECT Description FROM tblGenericCode as g WHERE CodeType='ISStatus' AND CodeCat='Role' AND g.Sequence=l.CurrentStep ) as CurrentStepName, ".
	  "(SELECT Description FROM tblGenericCode as g WHERE CodeType='ISStatus' AND CodeCat='Status' AND g.Sequence=l.CurrentStep ) as CurrentStepName, ".
	  //"(SELECT sum(m.Amount) FROM tblISMatchCI m LEFT JOIN tblISVoucher v ON m.VoucherID = v.ID	WHERE m.InvLineID = l.ID AND v.DisbursementID > 0) as PaidAmount, ".
	  //"(SELECT sum(m.Amount) FROM tblISMatchCI m LEFT JOIN tblISVoucher v ON m.VoucherID = v.ID	WHERE m.InvLineID = l.ID AND (v.DisbursementID IS NULL OR v.DisbursementID = 0)) as PaymentAmount, ".
	  //"(SELECT sum(Amount) FROM `tblISCNOrigin` WHERE InvLineID = l.ID AND OffsetFlag = '1') as CNOffSetAmount, ".
	  //"(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvLineID=l.ID AND (CostItemID IS NULL OR CostItemID = 0)) as CNOffSetAmount ".
	  "(SELECT sum(Amount) FROM tblISMatchCI, tblISInvLine WHERE tblISInvLine.ID = tblISMatchCI.InvLineID AND tblISInvLine.CurrentStep >10 AND OriginalInvLineID=l.ID AND (CostItemID IS NULL OR CostItemID = 0)) as CNOffSetAmount, ".
	  "(SELECT CONCAT(GROUP_CONCAT(DISTINCT VoucherNum), '') from tblISInvLine a, tblISMatchCI b, tblISVoucher c where a.RecordType = 'Charge' and c.InvoiceID = a.InvoiceID and c.ID = b.VoucherID and b.InvLineID = a.ID and a.ID = l.ID) as VoucherNo ";
  $invline_sql.="FROM tblISInvLine as l WHERE InvoiceID=".$id." and RecordType = 'Charge' ORDER BY InvoiceLine ";
  $InvLineData = getQueryResult($invline_sql);
  
  //echo $invline_sql;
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
  
  //$LineStatusDataArr = array();

  foreach ($InvLineData as $k=>$row ) {
  
  	$InvLineData[$k]['PaidAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Paid", "d");
	$InvLineData[$k]['PaymentAmount'] = calPaidOrPaymentAmount($InvLineData[$k]['ID'], "Payment", "d");
	//$InvLineData[$k]['VoucherNo'] = $VoucherNo;
  
	//$InvLineData[$k]['PeriodFrom'] = date('d-M-Y',strtotime($InvLineData[$k]['PeriodFrom']));	
	
	$InvLineData[$k]['ItemCreateUser'] = getUserFullName($InvLineData[$k]['CreateUser']);
	$InvLineData[$k]['ItemLastUpdUser'] = getUserFullName($InvLineData[$k]['LastUpdUser']);
	$InvLineData[$k]['ItemCreateDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['CreateDate']));
	$InvLineData[$k]['ItemLastUpdDate'] = date('d-M-Y H:i:s',strtotime($InvLineData[$k]['LastUpdDate']));
    // 处理货币并格式化
	//$InvLineData[$k]['PaidAmount']=formatNumber($InvLineData[$k]['PaidAmount'], 4, 1);
	
    $InvLineData[$k]['InvoiceAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['InvAmount'], 4, 1);
    $InvLineData[$k]['PaidAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaidAmount'], 4, 1);
	$InvLineData[$k]['PaymentAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['PaymentAmount'], 4, 1);
	$InvLineData[$k]['DisputeAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['DisputeAmount'], 4, 1);
	$InvLineData[$k]['CNOffSetAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineData[$k]['CNOffSetAmount'], 4, 1);
	
    // 处理状态
    $InvLineData[$k]['Status']=$row['LineStatus'];
    if($row['LineStatus']!='' ){
	  if($row['CurrentStep'] == $InvHeaderData['InvCurrentStep'] && $row['LineStatus'] == "On-hold"){
		//array_push($LineStatusDataArr, $row['LineStatus']);
		$OnHoldFind = true;
	  }
      $InvLineData[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']].' ('.$row['LineStatus'].')';
    } else {
      $InvLineData[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']];
    }
	
	If ($InvLineData[$k]['PRID']!=''){
		$InvLineData[$k]['PRID'] = PRID($InvLineData[$k]['PRID']);
	}
  }
  

  $InvLineJsonData = dyadicArrayToJson($InvLineData);
  
  // 读取第三层数据
  $InvLineID = [];
  $CNInvLineID = [];
  foreach($InvLineData as $row) {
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
	$costitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
	$costitem_sql .= ", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
    //$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc ";
    //$costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") and py.CostItemID=pcc.ID ";
	//$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISVoucher as v ";
	$costitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc ";
    $costitem_sql .= "WHERE py.InvLineID in(".implode(',', $InvLineID).") and py.CostItemID=pcc.ID ";
	$costitem_sql .= "and (py.VoucherID = 0 or py.VoucherID IS NULL or py.ID IN(SELECT tblISMatchCI.ID FROM tblISVoucher, tblISMatchCI where tblISVoucher.ID = tblISMatchCI.VoucherID AND (tblISVoucher.DisbursementID IS NULL or tblISVoucher.DisbursementID =0) AND tblISMatchCI.InvLineID in(".implode(',', $InvLineID).")))";

	//$costitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as PaQuantity, py.Amount as PaAmount FROM tblISMatchCI as py WHERE py.InvLineID in(".implode(',', $InvLineID).") ";
	//echo $costitem_sql;
    $VchLineData = getQueryResult($costitem_sql);
	
	
    
    // 处理第三层数据	
    foreach($VchLineData as $k=>$row ) {
	  $VchLineData[$k]['CreateUser'] = getUserFullName($VchLineData[$k][CreateUser]);
	  $VchLineData[$k]['LastUpdUser'] = getUserFullName($VchLineData[$k][LastUpdUser]);
	  $VchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['CreateDate']));
	  $VchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VchLineData[$k]['LastUpdDate']));
      $CostItemIDArr[] = $row['CostItemID'];
	  $VchLineData[$k]['CostItemID'] = CIID($VchLineData[$k]['CostItemID']);
      $VchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity'], 4);
	  //fung edit
	  $currencyFrom = $row['OrCurrency'];
	  $currencyTo = $InvHeaderData['Currency'];	
	  $PaCurrencyExchange = getCurrencyExchange($currencyFrom,$currencyTo);
      //$VchLineData[$k]['PaAmount'] = formatNumber($row['PaAmount']*$PaCurrencyExchange[$currencyFrom], 2);
	  // fung edit end
      $VchLineData[$k]['PaAmountUSD'] = formatNumber($row['PaAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
      $VchLineData[$k]['ReAmount'] = $row['ReQuantity']*$row['OrUnitPrice'];
      $VchLineData[$k]['ReAmountUSD'] = ($VchLineData[$k]['ReAmount'])*$currencyExchange[$row['OrCurrency']];
	  // fung edit
	  //$VchLineData[$k]['OrAmountUSD'] = ($VchLineData[$k]['OrAmount'])*$currencyExchange[$row['OrCurrency']];
	  $VchLineData[$k]['OrAmountUSD'] = formatNumber($VchLineData[$k]['OrAmount']*$currencyExchange[$row['OrCurrency']], 2, 1);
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
        $VchLineData[$k]['SeQuantity'] = formatNumber(floatval($SettledArr['Quantity']),2,1);
        $VchLineData[$k]['SeAmount'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity']),2,1);
        $VchLineData[$k]['SeAmountUSD'] = formatNumber(floatval($row['OrUnitPrice'])*floatval($SettledArr['Quantity'])*floatval($currencyExchange[$row['OrCurrency']]),2,1);
		//$VchLineData[$k]['SeAmount'] = formatNumber($VchLineData[$k]['SeAmount'],2,1);
        //$VchLineData[$k]['SeActualAmountUSD'] = formatNumber( floatval($SettledArr['actual_amount']) * floatval($currencyExchange[$row['OrCurrency']]), 2, 1 );
		
		//echo "VchLineData:".$VchLineData[$k]['SeQuantity']." ".$VchLineData[$k]['SeAmount']." ".$VchLineData[$k]['SeAmountUSD'];
      }
    }
    $VchLineJsonData = dyadicArrayToJson($VchLineData);
  }
  
  // 读取第四次数据, 读取第四层要分为两个部分，第一次读取 tblISMatchReceipt 中的数据，
  // 这时候的数据是已经收货了，已经记录了，可能付款了，可能还没有付款，
  // 第二次读取 tblPCReceipts 中的数据，已经收货了，有收货单，但是还没有记录到第四层中
  $CIMatchIDArr = [];
  foreach($VchLineData as $row ) {
    $CIMatchIDArr[] = $row['ID'];
  }
  if(count($CIMatchIDArr)>0 ) {
	  $machline_sql = "SELECT m.ID,m.CIMatchID,m.ReceiptID,m.MatchQty as PaQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate, r.CostItemID,r.ReceiveDate,".
			  "r.ReceiveQty as ReQuantity,r.ConfirmDate,r.DateFrom as ReDateFrom,r.DateTo as ReDateTo,r.ConfirmFlag,r.HandshakeFlag,r.EpicorReceiptID, ".
			  "( SELECT SUM(MatchQty) FROM tblISMatchReceipt, tblISMatchCI WHERE tblISMatchCI.ID = tblISMatchReceipt.CIMatchID AND tblISMatchReceipt.ReceiptID=m.ReceiptID AND tblISMatchReceipt.ID!=m.ID AND (tblISMatchCI.OriginalInvoiceID IS NULL OR tblISMatchCI.OriginalInvoiceID=0) ) AS SeQuantity ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r ".
			  "WHERE m.CIMatchID in (".implode(',', $CIMatchIDArr).") and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
	  $MchLineData = getQueryResult($machline_sql);
	  
	  //echo $machline_sql;
	  
	  if(is_array($CostItemIDArr) && count($CostItemIDArr)>0 ) {
		// 读取收货单信息，但是不包括已经记录到 tblISMatchReceipt 中的收货单
		$HasReceiptsID = '';
		foreach($MchLineData as $row ) {
		  $HasReceiptsID .= $row['ReceiptID'].',';
		}
		$HasReceiptsID = ($HasReceiptsID=='')?'':' and ID not in('.substr($HasReceiptsID, 0, (strlen($HasReceiptsID)-1) ).')';
		$matching_sql2 = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, ".
		  "DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CostItemIDArr).") ".$HasReceiptsID." and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
		$MchLineData2 = getQueryResult($matching_sql2);
		//echo $matching_sql2;
		foreach($MchLineData2 as $row){
		  $MchLineData[] = $row;
		}
	  }
	  
	  // 处理已付和未付数据
	  foreach($MchLineData as $k=>$row ) {
		if($row['ID']=='') {
		  $MchLineData[$k]['SeQuantity']='0';	  
		  $MchLineData[$k]['SeRemainingQuantity']= ($row['ReQuantity']==0)?0:formatNumber($row['ReQuantity']);
		} else {
		  $SeRemainingQuantity = formatNumber($row['ReQuantity']- $row['SeQuantity']);
		  if($SeRemainingQuantity <= 0 ){
			$SeRemainingQuantity = '0';
		  }	  
		  $MchLineData[$k]['SeRemainingQuantity']=  $SeRemainingQuantity;
		  $MchLineData[$k]['SeQuantity'] = formatNumber($row['SeQuantity']);
		  
		  //fung edit 19/03/10
		  
		  if($MchLineData[$k]['SeQuantity'] == '' || $MchLineData[$k]['SeQuantity'] ==0){
			$MchLineData[$k]['SeQuantity'] = '0';
		  }
		  
		  //edit end
		  $SeQuantitySum += $MchLineData[$k]['SeQuantity'];
		}
		$MchLineData[$k]['CostItemID'] = CIID($MchLineData[$k]['CostItemID']);
		$MchLineData[$k]['PaQuantity'] = ($row['PaQuantity']==0)?0:formatNumber($row['PaQuantity']);
		$MchLineData[$k]['CreateUser'] = getUserFullName($MchLineData[$k][CreateUser]);
		$MchLineData[$k]['LastUpdUser'] = getUserFullName($MchLineData[$k][LastUpdUser]);
		$MchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($MchLineData[$k][CreateDate]));
		$MchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($MchLineData[$k][LastUpdDate]));
		$MchLineData[$k]['ConfirmDate'] = date('d-M-Y H:i:s',strtotime($MchLineData[$k][ConfirmDate]));
		$MchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($MchLineData[$k][ReDateFrom]));
		$MchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($MchLineData[$k][ReDateTo]));
	  }

	  $MchLineJsonData = dyadicArrayToJson($MchLineData);
  }
  
  // 第三次 CN costitemid 集合
  $CNCostItemIDArr = [];
  $VCNchLineData = [];
  if(count($CNInvLineID)>0 ) {
    /*
	for ($j=0 ;$j<count($CNInvLineID);$j++){
		$CNOffSetInvIDSQL = "SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID =$CNInvLineID[$j])) AND tblISInvLine.RecordType = 'Charge'";
		$InvIDResult = array();
		$InvIDResult = getQueryResult($CNOffSetInvIDSQL);
		
		echo "<br/><br/>".$CNOffSetInvIDSQL."<br/><br/>";
		
		if (count($InvIDResult)>0){
			for ($k=0 ;$k<count($InvIDResult);$k++){
				echo "InvLineID=".$InvIDResult[$k]['ID']."<br/>";
				$InvLineWithHoldAmount = calInvLineWithholdAmount($InvIDResult[$k]['ID']);
				echo "InvLineWithHoldAmount=".$InvLineWithHoldAmount."<br/>";
				//if ($InvLineWithHoldAmount==0){
				if ($InvLineWithHoldAmount>0){
					$CNOffSetSQL = "";
					$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.ID as OriginalInvLineID, ";
					$CNOffSetSQL .= "($InvLineWithHoldAmount) as WithholdAmount, il.ChargeQty as CrdAmount ";
					$CNOffSetSQL .= "FROM tblISInvLine as il ";
					$CNOffSetSQL .= "WHERE il.ID ='".$InvIDResult[$k]['ID']."' "; 

					$CNOffSetresult = array();
					$CNOffSetresult = getQueryResult($CNOffSetSQL);
					var_dump($CNOffSetresult);
					if (count($CNOffSetresult)>0){
						array_splice($VCNchLineData, count($VCNchLineData), 0, $CNOffSetresult);
					}
					
					echo "<br/><br/>".$CNOffSetSQL."<br/><br/>";
				}
			}
		}
	}
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){
	
		$CNCreditBackcostitem_sql = "";
		//$CNCreditBackcostitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as CrQuantity, py.Amount as CrAmount, ";
		//$CNCreditBackcostitem_sql .= "SELECT ($CNInvLineID[$j]) as InvLineID, py.ID, py.CostItemID, py.Quantity as CrQuantity, py.Amount as CrAmount, ";
		$CNCreditBackcostitem_sql .= "SELECT ($CNInvLineID[$j]) as InvLineID, py.ID, py.CostItemID, py.Quantity as CrQuantity, py.Amount as CrAmount, ";
		$CNCreditBackcostitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
		$CNCreditBackcostitem_sql .= "pcc.UnitCost as PaidUnitPrice, ";
		$CNCreditBackcostitem_sql .= "py.CreateUser, py.CreateDate, py.LastUpdUser, py.LastUpdDate, pcc.SignedCo, pcc.VendorCode, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=py.OriginalInvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0)) AS PaidQuantity, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=py.OriginalInvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0)) AS PaidAmount, ";
		$CNCreditBackcostitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
		$CNCreditBackcostitem_sql .= ", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
		$CNCreditBackcostitem_sql .= ", il.InvoiceID as OriginalInvoiceID ";
		$CNCreditBackcostitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISInvLine as il, tblISVoucher as v ";
		//$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID IN(".implode(',', $CNInvLineID).")) and py.CostItemID=pcc.ID AND il.ID = py.InvLineID GROUP BY py.CostItemID";
		$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID =".$CNInvLineID[$j].")) AND tblISInvLine.RecordType = 'Charge')"; 
		$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID AND v.DisbursementID > 0 GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";
		//$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";

		$result = array();
		$result = getQueryResult($CNCreditBackcostitem_sql);
		//var_dump($result);
		if (count($result)>0){
			array_splice($VCNchLineData, count($VCNchLineData), 0, $result);
		}
		
		echo "<br/><br/>".$CNCreditBackcostitem_sql."<br/><br/>";
    }
	*/
	
	for ($j=0 ;$j<count($CNInvLineID);$j++){

		$CNOffSetSQL = "";
		$CNOffSetSQL .= "SELECT ($CNInvLineID[$j]) as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLine, il.ID as OriginalInvLineID ";
		//$CNOffSetSQL .= "m.Amount as CrAmount, m.Quantity as CrQuantity, m.CreateUser, m.CreateDate, m.LastUpdUser, m.LastUpdDate ";
		//$CNOffSetSQL .= "il.ChargeQty as CrQuantity ";
		//$CNOffSetSQL .= "FROM tblISMatchCI as m, tblISInvLine as il WHERE m.InvLineID=il.ID AND (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 ";
		$CNOffSetSQL .= "FROM tblISInvLine as il WHERE ";
		//$CNOffSetSQL .= "AND InvLineID in(".implode(',', $CNInvLineID).") "; 
		$CNOffSetSQL .= "il.ID IN(SELECT OriginalInvLineID FROM tblISMatchCI WHERE (CostItemID=0 OR CostItemID IS NULL) AND OriginalInvLineID>0 AND InvLineID=$CNInvLineID[$j]) "; 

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
		$CNCreditBackcostitem_sql = "";
		//$CNCreditBackcostitem_sql .= "SELECT py.ID, py.InvLineID, py.CostItemID, py.Quantity as CrQuantity, py.Amount as CrAmount, ";
		//$CNCreditBackcostitem_sql .= "SELECT ($CNInvLineID[$j]) as InvLineID, py.ID, py.CostItemID, py.Quantity as CrQuantity, py.Amount as CrAmount, ";
		//$CNCreditBackcostitem_sql .= "SELECT ($CNInvLineID[$j]) as InvLineID, py.ID, py.CostItemID, sum(py.Quantity) as CrQuantity, sum(py.Amount) as CrAmount, ";
		$CNCreditBackcostitem_sql .= "SELECT ($CNInvLineID[$j]) as InvLineID, py.CostItemID, ";
		//$CNCreditBackcostitem_sql .= "(SELECT ID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID =py.CostItemID AND InvLineID=$CNInvLineID[$j]) as ID, ";
		//$CNCreditBackcostitem_sql .= "(SELECT ID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID =py.CostItemID AND InvLineID=$CNInvLineID[$j]) as ID2, ";
		$CNCreditBackcostitem_sql .= "pcc.VendorCircuitID, pcc.PONum as PONumber, pcc.Currency as PaidCurrency, pcc.VendorDocNum as VendorRefNo, pcc.POLineNum, ";
		$CNCreditBackcostitem_sql .= "pcc.UnitCost as PaidUnitPrice, ";
		//$CNCreditBackcostitem_sql .= "py.CreateUser, py.CreateDate, py.LastUpdUser, py.LastUpdDate, pcc.SignedCo, pcc.VendorCode, ";
		$CNCreditBackcostitem_sql .= "pcc.SignedCo, pcc.VendorCode, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Quantity) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=py.CostItemID) AS PaidQuantity, ";
		$CNCreditBackcostitem_sql .= "(Select sum(Amount) from tblISMatchCI, tblISVoucher where 
		tblISMatchCI.VoucherID=tblISVoucher.ID and InvLineID in (Select ID from tblISInvLine where InvoiceID=il.InvoiceID) and 
		(VoucherID is NOT NULL or VoucherID>0) and (tblISVoucher.DisbursementID is NOT NULL or tblISVoucher.DisbursementID>0) and tblISMatchCI.CostItemID=py.CostItemID) AS PaidAmount, ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Quantity) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID =ID2 ) AND CostItemID = py.CostItemID AND ID !=ID2 ) as CrdQuantity, ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Amount) FROM tblISMatchCI WHERE OriginalInvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID =ID2 ) AND CostItemID = py.CostItemID AND ID !=ID2 ) as CrdAmount, ";
		$CNCreditBackcostitem_sql .= "(SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' AND CodeValue = pcc.CostType) as CostType ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Quantity) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID =py.CostItemID AND InvLineID=$CNInvLineID[$j]) as CrQuantity, ";
		//$CNCreditBackcostitem_sql .= "(SELECT sum(Amount) FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID =py.CostItemID AND InvLineID=$CNInvLineID[$j]) as CrAmount ";
		$CNCreditBackcostitem_sql .= ", pcc.ReqDetailID, pcc.TermReqID, pcc.WONum, pcc.GLCode ";
		$CNCreditBackcostitem_sql .= ", il.InvoiceID as OriginalInvoiceID ";
		$CNCreditBackcostitem_sql .= "FROM tblISMatchCI as py, tblPCCostItem as pcc, tblISInvLine as il ";
		$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) AND tblISInvLine.RecordType = 'Charge') ";
		$CNCreditBackcostitem_sql .= "AND py.CostItemID in(SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ";
		$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID ";
		$CNCreditBackcostitem_sql .= "GROUP BY il.InvoiceID, py.CostItemID HAVING py.CostItemID in (SELECT CostItemID FROM tblISMatchCI WHERE (OriginalInvLineID =0 OR OriginalInvLineID IS NULL ) AND CostItemID >0 AND InvLineID=$CNInvLineID[$j]) ORDER BY il.InvoiceID ASC";
		//$CNCreditBackcostitem_sql .= "WHERE py.InvLineID in(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID =".$CNInvLineID[$j].")) AND tblISInvLine.RecordType = 'Charge')"; 
		//$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID AND v.DisbursementID > 0 GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";
		//$CNCreditBackcostitem_sql .= "AND py.CostItemID=pcc.ID AND il.ID = py.InvLineID AND v.ID = py.VoucherID GROUP BY il.InvoiceID, py.CostItemID ORDER BY il.InvoiceID ASC";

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
		$VCNchLineData[$k]['CreateUser'] = getUserFullName($VCNchLineData[$k][CreateUser]);
		$VCNchLineData[$k]['LastUpdUser'] = getUserFullName($VCNchLineData[$k][LastUpdUser]);
		$VCNchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['CreateDate']));
		$VCNchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($VCNchLineData[$k]['LastUpdDate']));
		$VCNchLineData[$k]['CrAmountUSD'] = formatNumber($row['CrAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
		
		if ($row['CostItemID']!=""){
			$CNCostItemIDArr[] = $row['CostItemID'];
			$VCNchLineData[$k]['PaidQuantity'] = ($row['PaidQuantity']==0)?0:formatNumber($row['PaidQuantity'], 4);		
			$VCNchLineData[$k]['PaidAmountUSD'] = formatNumber($row['PaidAmount']*$currencyExchange[$InvHeaderData['Currency']], 2, 1);
			$VCNchLineData[$k]['CrdQuantity'] = ($row['CrdQuantity']==0)?0:formatNumber($row['CrdQuantity'], 4);
			$VCNchLineData[$k]['CrdAmount'] = ($row['CrdAmount']==0)?0:formatNumber($row['CrdAmount'], 4);
			$VCNchLineData[$k]['CrdAmountUSD'] = formatNumber($row['CrdAmount']*$currencyExchange[$row['PaidCurrency']], 2, 1);
			$VCNchLineData[$k]['CostItemID'] = CIID($VCNchLineData[$k]['CostItemID']);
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
		}
    }
    $VCNchLineJsonData = dyadicArrayToJson($VCNchLineData);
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
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI,tblISVoucher WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j])) AND tblISVoucher.ID = tblISMatchCI.VoucherID AND tblISVoucher.DisbursementID >0) AND ReceiptID = m.ReceiptID) AS MPaidQuantity, ".
			  "(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE CostItemID=(SELECT CostItemID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND OriginalInvoiceID =(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND ID != $CNCIMatchIDArr[$j]) AND ReceiptID =m.ReceiptID) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE (CIMatchID IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID NOT IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) )AND ReceiptID = m.ReceiptID ) AS MCrdQuantity ".
			  //"(SELECT SUM(MatchQty) FROM tblISMatchReceipt WHERE CIMatchID IN (SELECT ID FROM tblISMatchCI WHERE ID IN(SELECT CIMatchID FROM tblISMatchReceipt WHERE CIMatchID NOT IN (SELECT tblISMatchCI.ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID IN(SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]))) AND ReceiptID = m.ReceiptID) AND OriginalInvoiceID > 0 AND OriginalInvoiceID != (SELECT OriginalInvoiceID FROM tblISMatchCI WHERE ID = $CNCIMatchIDArr[$j]) AND CostItemID=$CNCostItemIDArr[$j] ) ) AS MCrdQuantity ".
			  //"FROM tblISMatchReceipt as m, tblPCReceipts as r, tblISVoucher as v, tblISMatchCI as ci ".
			  "FROM tblISMatchReceipt as m, tblPCReceipts as r ".
			  "WHERE m.CIMatchID =$CNCIMatchIDArr[$j] and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
			  //"WHERE v.ID=ci.VoucherID AND ci.ID=m.CIMatchID AND v.DisbursementID>0 AND ".
			  //"m.CIMatchID in (SELECT ID FROM tblISMatchCI WHERE InvLineID IN(SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT InvLineID FROM tblISMatchCI WHERE ID = '".$CNCIMatchIDArr[$j]."'))) AND CostItemID = $CNCostItemIDArr[$j]) and m.ReceiptID=r.ID ORDER BY ReDateFrom, ReDateTo ASC";
	  	
		
		$CNmachlineresult = getQueryResult($CNmachline_sql);
		//var_dump($CNmachlineresult);
		//if (count($CNmachlineresult)>0){
		//	array_splice($CNMchLineData, count($CNMchLineData), 0, $CNmachlineresult);
		//}

	  //var_dump($CNMchLineData);
	  //echo "<br/><br/>".$CNmachline_sql."<br/><br/>";
	  

	  
	  //if(is_array($CNCIMatchIDArr) && count($CNCIMatchIDArr)>0 ) {
		// 读取收货单信息，但是不包括已经记录到 tblISMatchReceipt 中的收货单
		/*
		$HasReceiptsID = '';
		foreach($CNmachlineresult as $row ) {
		  $HasReceiptsID .= $row['ReceiptID'].',';
		}
		//$HasReceiptsID = ($HasReceiptsID=='')?'':' and ID not in('.substr($HasReceiptsID, 0, (strlen($HasReceiptsID)-1) ).')';
		//$CNmatching_sql2 = "SELECT ID as ReceiptID, CostItemID, ReceiveDate, ReceiveQty AS ReQuantity, ConfirmDate, DateFrom AS ReDateFrom, ".
		//  "DateTo AS ReDateTo, ConfirmFlag FROM tblPCReceipts WHERE CostItemID in (".implode(',', $CNCIMatchIDArr).") ".$HasReceiptsID." and ConfirmFlag=1 ORDER BY ReDateFrom, ReDateTo ASC";
		  
		$HasReceiptsID = ($HasReceiptsID=='')?'':' and tblISMatchReceipt.ReceiptID not in('.substr($HasReceiptsID, 0, (strlen($HasReceiptsID)-1) ).')';
		$CNmatching_sql2 = "SELECT SUM(MatchQty) as MCrdQuantity FROM tblISMatchReceipt ,tblISMatchCI WHERE ".
		  "tblISMatchCI.ID=tblISMatchReceipt.CIMatchID AND tblISMatchCI.CostItemID = $CNCostItemIDArr[$j] ".$HasReceiptsID." ";
		$CNMchLineData2 = getQueryResult($CNmatching_sql2);
		echo $CNmatching_sql2;
		foreach($CNMchLineData2 as $row){
		  //$CNmachlineresult[] = $row;
		  $CNmachlineresult['MCrdQuantity'] =  $row['MCrdQuantity'];
		}
		*/
		if (count($CNmachlineresult)>0){
			array_splice($CNMchLineData, count($CNMchLineData), 0, $CNmachlineresult);
		}
	  //}
	}  
	  // 处理已付和未付数据
	  foreach($CNMchLineData as $k=>$row ) {
		//if($row['ID']=='') {
		//  $CNMchLineData[$k]['SeQuantity']='0';	  
		//  $CNMchLineData[$k]['SeRemainingQuantity']= ($row['ReQuantity']==0)?0:formatNumber($row['ReQuantity']);
		//} else {
		  $MCrdRemainingQuantity = formatNumber($row['MPaidQuantity'] + ($row['MCrdQuantity']));
		  /*if($SeRemainingQuantity <= 0 ){
			$SeRemainingQuantity = '0';
		  }	  
		  $CNMchLineData[$k]['SeRemainingQuantity']=  $SeRemainingQuantity;
		  $CNMchLineData[$k]['SeQuantity'] = formatNumber($row['SeQuantity']);
		  
		  if($CNMchLineData[$k]['SeQuantity'] == '' || $CNMchLineData[$k]['SeQuantity'] ==0){
			$CNMchLineData[$k]['SeQuantity'] = '0';
		  }

		  $SeQuantitySum += $CNMchLineData[$k]['SeQuantity'];
		//}*/
		$CNMchLineData[$k]['CostItemID'] = CIID($CNMchLineData[$k]['CostItemID']);
		$CNMchLineData[$k]['MPaidQuantity'] = ($row['MPaidQuantity']==0)?0:formatNumber($row['MPaidQuantity']);
		$CNMchLineData[$k]['MCrdQuantity'] = ($row['MCrdQuantity']==0)?0:formatNumber($row['MCrdQuantity']);
		$CNMchLineData[$k]['MCrdRemainingQuantity'] = ($MCrdRemainingQuantity==0)?0:$MCrdRemainingQuantity;
		$CNMchLineData[$k]['MCrQuantity'] = ($row['MCrQuantity']==0)?0:formatNumber($row['MCrQuantity']);
		$CNMchLineData[$k]['CreateUser'] = getUserFullName($CNMchLineData[$k][CreateUser]);
		$CNMchLineData[$k]['LastUpdUser'] = getUserFullName($CNMchLineData[$k][LastUpdUser]);
		$CNMchLineData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k][CreateDate]));
		$CNMchLineData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k][LastUpdDate]));
		$CNMchLineData[$k]['ConfirmDate'] = date('d-M-Y H:i:s',strtotime($CNMchLineData[$k][ConfirmDate]));
		$CNMchLineData[$k]['ReDateFrom'] = date('d-M-Y',strtotime($CNMchLineData[$k][ReDateFrom]));
		$CNMchLineData[$k]['ReDateTo'] = date('d-M-Y',strtotime($CNMchLineData[$k][ReDateTo]));
	  }

	  $CNMchLineJsonData = dyadicArrayToJson($CNMchLineData);
  }
  
  //Payment History
  //$CostItemIDArr = array();
  $PHistoryData = [];
  if(count($InvLineID)>0 ) {
    $PHistorySQL = "";
    $PHistorySQL .= "SELECT v.VoucherNum, v.DMNum, d.DisbNum, d.Currency, d.Amount, d.PaymentReference, d.PaymentDate, ";
	$PHistorySQL .= "d.BankReference, d.CreateUser, d.CreateDate, d.LastUpdUser, d.LastUpdDate ";
	$PHistorySQL .= "FROM tblISDisbursement as d, tblISVoucher as v WHERE d.ID = v.DisbursementID and v.InvoiceID=".$id;

    $PHistoryData = getQueryResult($PHistorySQL);
	
	
    
    // 处理第五层数据	
    foreach($PHistoryData as $k=>$row ) {
	  $PHistoryData[$k]['CreateUser'] = getUserFullName($PHistoryData[$k][CreateUser]);
	  $PHistoryData[$k]['LastUpdUser'] = getUserFullName($PHistoryData[$k][LastUpdUser]);
	  $PHistoryData[$k]['CreateDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k][CreateDate]));
	  $PHistoryData[$k]['LastUpdDate'] = date('d-M-Y H:i:s',strtotime($PHistoryData[$k][LastUpdDate]));
	  $PHistoryData[$k]['PaymentDate'] = date('d-M-Y',strtotime($PHistoryData[$k][PaymentDate]));
    }
    //$PHistoryJsonData = dyadicArrayToJson($PHistoryData);
  }
  
  // 读取所有属于 Invoice Line 页面的 EventLog
  //$InvEventLogSql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInvLine' AND ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."')";
  $InvEventLogSql = "SELECT *, e.Description as Description, g.Description as DocTypeDesc FROM tblPCEventLog as e , tblGenericCode as g WHERE e.DocType = g.CodeValue AND g.CodeCat='EventISLin' AND e.LevelInd='ISInvLine' AND e.ReferenceID in( SELECT ID FROM tblISInvLine WHERE InvoiceID='".$id."') ORDER BY e.LogDate ASC";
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
$VerifyDataList = getVerifyDataList();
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
$InvCurrentStep = $InvHeaderData['InvCurrentStep'];
foreach($VerifyDataList as $row ) {
  if($row['Sequence']==$InvCurrentStep) {
    $CurrentButton = $row['Button'];
    $CurrentStatus = $row['Status'];
    break;
  }
}

// 读取每个流程中的用户账号
$FlowSql = "SELECT F.Sequence,F.ActionUser,F.StatusName,U.StaffNameFirst, U.StaffNameLast, U.StaffNickname ".
          "FROM tblPCActFlow AS F LEFT JOIN tblStaffInfo AS U ON U.LoginName=F.ActionUser WHERE LevelInd='IS' AND ReferenceID='".$id."' ";
$FlowArr = getQueryResult($FlowSql);
$FlowActData = [];
foreach($FlowArr as $k=>$row) {
  $row['UserFullName'] = getUserFullName($row);
  $FlowActData[$row['Sequence']]=$row;
}

/** ---------------------------- 下列只有函数 ----------------------------------------------------- */
/**
 * 解析字符串为数组
 * @param <string> $str 字符串
 * @return <array> 返回数组数据
 */
function parse_data_row($str) {
  $result_arr = [];
  $data_arr = explode(';', $str );
  $reg_quot = "";
  $reg_eq   = "";
  $reg_Sem  = "";
  $search  = ['[val:quot]', '[val:equal]', '[val:sem]'];
  $replace = ['"', '=', ';'];
  
  foreach($data_arr as $cell) {
    $data = explode('=', $cell);
    // 处理转义字符
    $data[1] = str_replace($search, $replace, $data[1]);
    $result_arr[$data[0]]=$data[1];
  }
  return $result_arr;
}

/**
 * 删除指定的数据
 * @param <string> $movestr 格式为 ： “层数：ID”
 */
function move_one_row_data($movestr) {
  $level_table = ['2'=>'tblISInvLine', '3'=>'tblISMatchCI', '3a'=>'tblISMatchCI', '4'=>'tblISMatchReceipt', '4a'=>'tblISMatchReceipt'];
  $move_data = explode(':', $movestr);
  $level = $move_data[0];
  $dataid = $move_data[1];
  $move_sql = 'DELETE FROM '.$level_table[$level].' WHERE ID='.$dataid;
  mysqli_query($insightDBLink,$move_sql);
  
}

function remove_costitem_with_taxflag($InvLineID) {
  if ($InvLineID!=''){
	  $move_sql = 'DELETE FROM tblISMatchCI WHERE CostItemID=0 AND InvLineID="'.$InvLineID.'"';
	  mysqli_query($insightDBLink,$move_sql);
  }
}

/** 保存EventLog   */
function SaveEventLogData($evl_ref_id) { 
  global $PHP_AUTH_USER;

  // 保存 Invoice Settlement 的 EventLog
  $PayLogDocType = $_POST['LogDocType'];
  $PayLogDescription = $_POST['LogDescription'];
  $PayLogAttachment = $_POST['LogAttachment'];
  if(is_array($PayLogDocType) && count($PayLogDocType)>0 ) { 
    for($i=0; $i<count($PayLogDocType); $i++) { 
      if($PayLogDocType[$i]!='') { 
        // 当 DocType 有值时， 这个 EventLog 才算有效
        $DocType = $_POST['LogDocType'][$i];
        $Description = $_POST['LogDescription'][$i];
        $Attach = $_POST['LogAttachment'][$i];
		$Email = $_POST['LogEmailAddress'][$i];
        $eventSql = '';

// echo "<BR>karen inv header - ".$i;        
        if($Attach != '' ) {
          $eventSql = "UPDATE tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$evl_ref_id."', ".
                  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                  "Description='".$Description."', Action='".$Email."'";
		  $eventSql .= " WHERE ID='".intval($Attach)."'";
// echo "<BR>".$eventSql;
        } else {
          $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$evl_ref_id."', ".
                  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='".$DocType."', ".
                  "Description='".$Description."', Action='".$Email."'";
// echo "<BR>".$eventSql;
        }
        mysqli_query($insightDBLink,$eventSql);
		if ($Email!=""){
			sendEmailEventLog($evl_ref_id, $PHP_AUTH_USER, $DocType, $Description, $Attach, $Email);
		}
		
      }
    }
  }
}

/** 处理动态显示的字段 */
function getVerifyDataList() {
  $DataList = [];
//  $sql .= "SELECT S.Sequence,S.CodeType,S.CodeCat,S.CodeValue AS Button,S.Description, ";
//  $sql .= "R.CodeType AS RCodeType,R.CodeCat AS RCodeCat,R.CodeValue AS Role,R.Description AS LabelName ";
//  $sql .= "FROM tblGenericCode AS S, tblGenericCode AS R WHERE S.CodeType='ISStatus' AND S.CodeCat='Status' AND ";
//  $sql .= "R.CodeType='ISStatus' AND R.CodeCat='Role' AND S.Sequence=R.Sequence ORDER BY S.Sequence";
  $sql .= "SELECT s.Sequence,s.CodeValue as Button,s.Description as Status, r.CodeValue as Role, r.Description as RoleName ";
  $sql .= "FROM tblGenericCode as s left join  tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='ISStatus' and r.CodeCat='Role' ";
  $sql .= "WHERE s.CodeType='ISStatus' AND (s.CodeCat='Status' or s.CodeCat='CNStatus') ORDER BY s.Sequence ASC ";
  //$sql .= "WHERE s.CodeType='ISStatus' AND s.CodeCat='CNStatus' ORDER BY s.Sequence ASC ";

//echo $sql;

  $DataList = getQueryResult($sql);
  foreach($DataList as $k=>$row ){
    $usql = '';
    $usql .= "SELECT U.StaffNameFirst, U.StaffNameLast, U.StaffNickname, U.LoginName FROM  tblStaffInfo AS U  , tblStaffGps AS G ";
    $usql .= "WHERE U.LoginName=G.LoginName AND U.LoginName=G.LoginName AND G.GroupID='".$row['Role']."' ";
    $usql .= "ORDER BY  CONCAT(U.StaffNameLast, U.StaffNameFirst, U.StaffNickname) ";
//echo "<BR>".$usql;    
    $UserData = getQueryResult($usql);
    $UserList = [];
    foreach($UserData as $urow ){
      $UserList[] = [$urow['LoginName'], getUserFullName($urow)];
    }
    $DataList[$k]['UserList'] = $UserList;
  }
  
  return $DataList;
}

function getRequesterList($outHtml='Y', $defaultVal='') {
	$sql = "SELECT g.LoginName, i.StaffNameLast, i.StaffNameFirst, i.StaffNickname FROM tblStaffGps as g , tblStaffInfo as i WHERE g.LoginName = i.LoginName AND g.GroupID = 'PCC' ORDER BY CONCAT(i.StaffNameLast, i.StaffNameFirst, i.StaffNickname)";

	$UserData = getQueryResult($sql,'N');

	// 处理Requester的显示
	$UserList = [];
	foreach($UserData as $k=>$row ){
	  $UserList[] = [$row[0], getUserFullName($row[0])];
	}
	// 输出结果处理
	if($outHtml=='Y') {
	return createOptionHtml_1($UserList, $defaultVal);
	}
	return $UserList;
}
function getPaymentHistoryTable($PHistoryDataArr) {
	$html = '';
	$k = 0;
    for ($i = 0; $k < (is_countable($PHistoryDataArr) ? sizeof($PHistoryDataArr) : 0); $k++) {
        $html .= '<tr style="display: table-row;">';
        $html .= '<td><div class="column_Item" style="text-align: center; font-weight: bold;">' . ($k + 1) . '</div></td>';
        $html .= '<td><div class="column_PaymentDate">' . $PHistoryDataArr[$k]['PaymentDate'] . '</div></td>';
        $html .= '<td><div class="column_DisbNum">' . $PHistoryDataArr[$k]['DisbNum'] . '</div></td>';
        $html .= '<td><div class="column_DisbCurrency">' . $PHistoryDataArr[$k]['Currency'] . '</div></td>';
        $html .= '<td><div class="column_DisbAmount">' . $PHistoryDataArr[$k]['Amount'] . '</div></td>';
        $html .= '<td><div class="column_PaymentReference">' . $PHistoryDataArr[$k]['PaymentReference'] . '</div></td>';
        $html .= '<td><div class="column_BankReference">' . $PHistoryDataArr[$k]['BankReference'] . '</div></td>';
        $html .= '<td><div class="column_VoucherNum">' . $PHistoryDataArr[$k]['VoucherNum'] . '</div></td>';
        $html .= '<td><div class="column_DMNum">' . $PHistoryDataArr[$k]['DMNum'] . '</div></td>';
        $html .= '<td><div class="column_CreateUser">' . $PHistoryDataArr[$k]['CreateUser'] . '</div></td>';
        $html .= '<td><div class="column_CreateDate">' . $PHistoryDataArr[$k]['CreateDate'] . '</div></td>';
        $html .= '<td><div class="column_LastUpdUser">' . $PHistoryDataArr[$k]['LastUpdUser'] . '</div></td>';
        $html .= '<td><div class="column_LastUpdDate">' . $PHistoryDataArr[$k]['LastUpdDate'] . '</div></td>';
        $html .= '</tr>';
    }
  return $html;
}

function getNettingFlag($defaultVal='') {	

	if ($defaultVal=="YES"){
		return "<input type='radio' name='NettingFlag' value='YES' checked /> Yes <input type='radio' name='NettingFlag' value='NO' /> No";
	} else if ($defaultVal=="NO"){
		return "<input type='radio' name='NettingFlag' value='YES' /> Yes <input type='radio' name='NettingFlag' value='NO' checked /> No";
	} else {
		return "<input type='radio' name='NettingFlag' value='YES' /> Yes <input type='radio' name='NettingFlag' value='NO' /> No";
	}

}

function findDefaultISV($vendor_code) {
	$sql = "SELECT Verifier FROM tblVendor WHERE EpicorCode ='".$vendor_code."'";
	if ($query = mysqli_query($insightDBLink,$sql)) {
		while ($value = mysqli_fetch_array($query)) {
			$arr = $value;
		}
		return $arr[0];
	} else {
		return false;
	}
}

function findDefaultISPP($signedco) {
	$sql = "select Description from tblGenericCode where CodeType='SysDefault' and CodeCat='ISPP' and CodeValue='".$signedco."'";
	if ($query = mysqli_query($insightDBLink,$sql)) {
		while ($value = mysqli_fetch_array($query)) {
			$arr = $value;
		}
		return $arr[0];
	} else {
		return false;
	}
}

function findDefaultISVP($signedco) {
	$sql = "select Description from tblGenericCode where CodeType='SysDefault' and CodeCat='ISVP' and CodeValue='".$signedco."'";
	if ($query = mysqli_query($insightDBLink,$sql)) {
		while ($value = mysqli_fetch_array($query)) {
			$arr = $value;
		}
		return $arr[0];
	} else {
		return false;
	}
}

function createAfterTheFactPR($inv_id, $user) { 
	$current_dt = date("Y-m-d H:i:s");
	$inv_head = findInvoiceHeader($inv_id); 
	$inv_line = findInvLineDetail($inv_id); 
	// loop $lst_requester
	foreach ($inv_line as $requester=>$line_ids) { 
		$sql = "INSERT INTO tblPCReqHeader SET ";
		$sql .= "SignedCo = '".$inv_head["SignedCo"]."'";
		$sql .= ", VendorType = '".findVendorType($inv_head["VendorCode"])."'";
		$sql .= ", VendorCode = '".$inv_head["VendorCode"]."'";
		$sql .= ", Description = 'After-the-fact PR from ".ISID($inv_id)."'"; 
		$sql .= ", UrgentFlag = 1"; 
		$sql .= ", POFlag = 0";
		$sql .= ", Currency = '".$inv_head["Currency"]."'";
		$sql .= ", ExRate_USD = (SELECT Rate FROM tblExchange WHERE CurrencyFrom = '".$inv_head["Currency"]."' AND CurrencyTo = 'USD')";
		$sql .= ", CurrentStep = 1";
		$sql .= ", CreateUser = '$user'"; 
		$sql .= ", CreateDate = '$current_dt'";
		$sql .= ", LastUpdUser = '$user'";
		$sql .= ", LastUpdDate = '$current_dt'"; 
		$query = mysqli_query($insightDBLink,$sql);
		$pr_id = mysqli_insert_id($insightDBLink);
		
		$sql = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName) 
			VALUES ('PRReq', '$pr_id', 1, 'Requester', '$requester', 'Saved'), 
			('PRReq', '$pr_id', 2, 'Buyer', '', 'Awaiting Verification'), 
			('PRReq', '$pr_id', 3, 'Approver', '', 'Awaiting Approval'), 
			('PRReq', '$pr_id', 4, 'Buyer', '', 'Awaiting Processing'), 
			('PRReq', '$pr_id', 5, '', '', 'Processed'), 
			('PRReq', '$pr_id', 6, 'Buyer2', '', 'Awaiting 2nd Processor Verification')"; 
		$query = mysqli_query($insightDBLink,$sql);
		
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment) 
			VALUES ('ReqHeader', '$pr_id', '$current_dt', '$user', 'STATUS', 'Save', 'Newly Create', NULL)";
		$query = mysqli_query($insightDBLink,$sql);
		// copy scanned invoice image
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description, Attachment) 
			SELECT 'ReqHeader', '$pr_id', '$current_dt', '$user', 'QUOTATION', NULL, 'Scanned invoice image copied from ".ISID($inv_id)."', Attachment 
			FROM tblPCEventLog WHERE LevelInd = 'ISInv' AND ReferenceID = $inv_id AND DocType = 'INVOICE'";
		$query = mysqli_query($insightDBLink,$sql);
		copyISFileToPR($inv_id, $pr_id);
		
		$line_num = 1;                        
		foreach ($line_ids as $line_id=>$details) { 
			$unit_cost = $details["InvAmount"]-$details["SumAmount"];
			$quantity = $details["ChargeQty"] ?: 1;
			// insert dtl
			$sql = "INSERT INTO tblPCReqDetail SET ";
			$sql .= "ReqID = $pr_id";
			$sql .= ", LineNum = $line_num";
			$sql .= ", Description = '".$details["Description"]."'";
			$sql .= ", UnitCost = '$unit_cost'";
			$sql .= ", Quantity = '$quantity'";
			$sql .= ", StartDate = '".$details["PeriodFrom"]."'";
			$sql .= ", EndDate = '".$details["PeriodTo"]."'";
			$query = mysqli_query($insightDBLink,$sql);
			$pr_line_id = mysqli_insert_id($insightDBLink);
			// update pr line id to invoice line
			$sql = "UPDATE tblISInvLine SET PRLineID = $pr_line_id WHERE ID = $line_id"; 
			$query = mysqli_query($insightDBLink,$sql);
			$line_num++;
        }
		
		sendEmailPRSaved($pr_id, $user);
		
	} 
}
function findInvLineDetail($inv_id) {
	$sql = "SELECT ID, PRRequester, Description, InvAmount, ChargeQty, PeriodFrom, PeriodTo 
		FROM tblISInvLine
		WHERE InvoiceID = $inv_id AND PRRequester <> '' AND PRLineID IS NULL
		ORDER BY InvoiceLine"; 
	if ($query = mysqli_query($insightDBLink,$sql)) { 
		while ($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) { 
			foreach ($row as $key=>$value) {
				$arr[$row["PRRequester"]][$row["ID"]][$key] = $value;
			}
		}
		return $arr;
	} else {
		return false;
	}
}
function findInvoiceHeader($inv_id) {
	$sql = "SELECT SignedCo, VendorCode, Currency FROM tblISInvoice WHERE ID = $inv_id";
	if ($query = mysqli_query($insightDBLink,$sql)) {
		while ($value = mysqli_fetch_array($query)) {
			$arr = $value;
		}
		return $arr;
	} else {
		return false;
	}
}

function sendEmailPRSaved($pr_id, $user) { 
	// to: requester, cc: creator, message: after-the-fact pr generated
	global $server_path;
	
	// prepare pr data
	$pr_id_long 		= PRID($pr_id);
	$ReqInfo 			= getPRHeaderInfo($pr_id);
	$ReqInfo["Role"] 	= getActFlow($pr_id, "pr");
	$ReqDetail 			= getPRDetailWithNewCostItem($pr_id); 
	
	// recipient
	$to_id 		= $ReqInfo["Role"]["1"];
	$cc_id 		= $ReqInfo["CreateUser"];
	$to_emails	= getRecipientEmails($to_id);
	$cc_emails	= getRecipientEmails($cc_id);
	
	// subject
	$urgent = [1=>"(URGENT)", 2=>"(Fast Track)"];
	$subject = "After-the-fact Purchase Request : $pr_id_long ".$urgent[$ReqInfo["UrgentFlag"]];
	
	// content message
	$message = "After-the-fact Purchase Request ".$pr_id_long." has been Saved by ".getUserFullName($user).".\r\n\n";	
	$message .= "Requester :  ".getUserFullName($ReqInfo["Role"]["1"])."\r\n\n";
	$message .= "Request Date :  ".date("d-M-Y", strtotime($ReqInfo["RequestDate"]))."\r\n\n";
	$message .= "Record Creation Date :  ".date("d-M-Y", strtotime($ReqInfo["CreateDate"]))."\r\n\n";
	$message .= "Signed Company :  ".findSignedCoName($ReqInfo["SignedCo"])."\r\n\n";
	$message .= "Cost Type :  ".findCostTypeName($ReqInfo["CostType"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($ReqInfo["VendorCode"])."\r\n\n";
	$message .= "PR Description :  ".$ReqInfo["Description"]."\r\n\n";
	$message .= "PR Amount (Local Curr) :  ".$ReqInfo["Currency"]." ";
	$message .= ($ReqInfo["Currency"]=="JPY"||$ReqInfo["Currency"]=="KRW")?number_format($ReqInfo["TotalAmt"],0):number_format($ReqInfo["TotalAmt"],2);
	$message .= "\r\n\n";
	$message .= "PR Amount (USD) :  ".number_format($ReqInfo["TotalAmt_USD"],2)."\r\n\n";
	$message .= "PO Number :  ".$ReqInfo["PONum"]."\r\n\n";
	$message .= "Processor :  ".getUserFullName($ReqInfo["Role"]["2"])."\r\n\n";
	$message .= "Approver :  ".getUserFullName($ReqInfo["Role"]["3"])."\r\n\n";
	$message .= "Your request has been routed to ".getUserFullName($to_id)." for Submission.\r\n\n";
	$message .= "Please click below for request $pr_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .= "$server_path"."$insight_root"."/purchase-request/Fin/online_cost/PR/CostRequest.php?ID=".$pr_id."";
	
	sendEmail($to_emails, $subject, $message, $cc_emails);
}

function getPRHeaderInfo($pr_id) {
	$sql = "SELECT * FROM tblPCReqHeader WHERE ID = $pr_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$pr_header = mysqli_fetch_array($query);
		return $pr_header;
	} else {
		return false;
	}	
}

function getPRDetailWithNewCostItem($pr_id) {
	$sql = "SELECT d.OrderType, d.LineNum, d.UOM, c.ID, c.Description, c.UnitCost, c.Quantity, c.PrevID, 
		c.ItemCode, c.Make, c.ModelNum, c.PartNum, c.SerialNum, c.ReadyDate, c.StartDate, c.EndDate, c.VendorDocNum, 
		c.VendorCircuitID, c.ItemStatus
		FROM tblPCReqHeader h
		INNER JOIN tblPCReqDetail d ON h.ID = d.ReqID
		INNER JOIN tblPCCostItem c ON d.ID = c.ReqDetailID
		WHERE h.ID = $pr_id ORDER BY d.LineNum";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$details[] = $value;
		}
		return $details;
	} else {
		return false;
	}
}

function findCostTypeName($cost_type) {
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeType = 'CostType' and CodeValue = '$cost_type'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$full_name = $value["Description"];
		} 
		return $full_name;
	} else {
		return false;
	}	
}

function sendEmailSpeedUpPR($pr_id) {
	global $server_path;
	
	// no processed (5), cancelled (6), confirmed (11), voided (12), 
	$status_user = [1=>1, 2=>2, 3=>3, 4=>4, 7=>1, 8=>2, 9=>3, 10=>4, 13=>6, 19=>6];
	
	// prepare pr data
	$pr_id_long 		= PRID($pr_id);
	$ReqInfo 			= getPRHeaderInfo($pr_id);
	$ReqInfo["Role"] 	= getActFlow($pr_id, "pr");
	$ReqDetail 			= getPRDetailWithNewCostItem($pr_id); 
	
	// recipient
	$to_id 		= $ReqInfo["Role"][$status_user[$ReqInfo["CurrentStep"]]];
	$to_emails	= getRecipientEmails($to_id);
	
	// subject
	$urgent = [1=>"(URGENT)", 2=>"(Fast Track)"];
	$subject = "Purchase Request : $pr_id_long ".$urgent[$ReqInfo["UrgentFlag"]];
	
	// content message
	$message = "Purchase Request ".$pr_id_long." is ".findPRStatusName($ReqInfo["CurrentStep"]).", please speed up the process.\r\n\n";	
	$message .= "Requester :  ".getUserFullName($ReqInfo["Role"]["1"])."\r\n\n";
	$message .= "Request Date :  ".date("d-M-Y", strtotime($ReqInfo["RequestDate"]))."\r\n\n";
	$message .= "Record Creation Date :  ".date("d-M-Y", strtotime($ReqInfo["CreateDate"]))."\r\n\n";
	$message .= "Signed Company :  ".findSignedCoName($ReqInfo["SignedCo"])."\r\n\n";
	$message .= "Cost Type :  ".findCostTypeName($ReqInfo["CostType"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($ReqInfo["VendorCode"])."\r\n\n";
	$message .= "PR Description :  ".$ReqInfo["Description"]."\r\n\n";
	$message .= "PR Amount (Local Curr) :  ".$ReqInfo["Currency"]." ";
	$message .= ($ReqInfo["Currency"]=="JPY"||$ReqInfo["Currency"]=="KRW")?number_format($ReqInfo["TotalAmt"],0):number_format($ReqInfo["TotalAmt"],2);
	$message .= "\r\n\n";
	$message .= "PR Amount (USD) :  ".number_format($ReqInfo["TotalAmt_USD"],2)."\r\n\n";
	$message .= "PO Number :  ".$ReqInfo["PONum"]."\r\n\n";
	$message .= "Processor :  ".getUserFullName($ReqInfo["Role"]["2"])."\r\n\n";
	$message .= "Approver :  ".getUserFullName($ReqInfo["Role"]["3"])."\r\n\n";
	$message .= "Your request has been routed to ".getUserFullName($to_id)." for Submission.\r\n\n";
	$message .= "Please click below for request $pr_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .= "$server_path".preg_replace('/.*htdocs/','',getcwd())."/CostRequest.php?ID=".$pr_id."";
	
	sendEmail($to_emails, $subject, $message);
}

function sendEmailSpeedUpCI($ci_id) {
	// prepare ci data
	$ci_id_long = CIID($ci_id);
	$cost_item 	= getCostItemInfo($ci_id);
	
	// recipient
	$to_id 		= $cost_item["RequestUser"];
	$to_emails	= getRecipientEmails($to_id);
	
	// subject
	$subject = "Cost Item : $ci_id_long";
	
	// content message
	$message = "Cost Item ".$ci_id_long." is ".$cost_item["ItemStatus"].", please speed up the process.\r\n\n";	
	$message .= "Signed Company:  ".findSignedCoName($cost_item["SignedCo"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($cost_item["VendorCode"])."\r\n\n";
	$message .= "Currency :  ".$cost_item["Currency"]." - ".findCurrencyName($cost_item["Currency"])."\r\n\n";
		
	sendEmail($to_emails, $subject, $message);
}

function findPRStatusName($current_step) {
	if (!$current_step) return false;
	
	$sql = "SELECT Description FROM tblGenericCode 
		WHERE CodeType = 'Status' AND CodeCat = 'PR' AND ActiveFlag = 1 AND CodeValue = $current_step";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function getCostItemInfo($ci_id) {
	if (!$ci_id) return false;
	
	$sql = "SELECT * FROM tblPCCostItem	WHERE ID = $ci_id"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$cost_item = mysqli_fetch_array($query);
		return $cost_item;
	} else {
		return false;
	}		
}

function getInvoiceDetail($inv_line_id) {
	if (!$inv_line_id) return false;
	
	// $sql = "SELECT * FROM tblISInvLine WHERE ID = $inv_line_id"; 
	$sql = "SELECT i.*, a.ActionUser AS CurrentProcessor, a.Description AS CurrentStepName 
		FROM tblPCActFlow a, tblISInvLine i
		WHERE a.LevelInd = 'IS'	AND a.ReferenceID = i.InvoiceID	AND a.Sequence = i.CurrentStep AND i.PRLineID = $inv_line_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysqli_fetch_array($query);
	} else {
		return false;
	}		
}

function sendEmailEventLog($inv_id, $user, $doc_type, $doc_details, $log_id, $emails) { 
	global $server_path;

	// prepare data
	$inv_id_long = ISID($inv_id);
	$attachment = findAttachmentName($log_id);

	// recipient
	$to_emails = explode(";", $emails);
	$cc_emails = getRecipientEmails($user);	
	
	// subject
	$subject = "IS Event Log : $inv_id_long";

	// content message
	$message .= "Event Log has been added for $inv_id_long. Please note the change to the IS and proceed on actions when appropriate.\r\n\n";
	$message .= "IS ID :  $inv_id_long\r\n\n";
	$message .= "Event Log Type :  ".findISEventLogDocTypeDesc($doc_type)."\r\n\n";
	if ($doc_details) $message .= "Event Log Description :  $doc_details\r\n\n";
	if ($attachment) $message .= "File Attachment :  $attachment\r\n\n";
	$message .= "\r\n\n";
	$message .= "Please click below for Invoice Settlement $inv_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .= "$server_path".preg_replace('/.*htdocs/','',getcwd())."/payment.php?id=".$inv_id;
	
	// sendEmail($to_emails, $subject, $message, $cc_emails, $attachment);
	sendEmail($to_emails, $subject, $message, $cc_emails);
}

function findCurrencyName($currency) {
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeType='CurrCode' and CodeValue = '$currency'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$full_name = $value["Description"];
		} 
		return $full_name;
	} else {
		return false;
	}			
}

function findVendorType($vendor_code) {
	if (!$vendor_code) return false;
	
	$sql = "SELECT vendor_type FROM tblVendor WHERE EpicorCode = '$vendor_code'"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function findCoCode($signedco) {
	if($signedco!="" || $signedco !="0"){
		$sql = "SELECT CoCode FROM tblCo_Entities WHERE SignedCo = '$signedco'";
		$query = mysqli_query($insightDBLink,$sql);
		if ($query) {
			while ($value = mysqli_fetch_array($query)) {
				$CoCode = preg_replace("/(^0*)/", '', $value["CoCode"]);
			} 
			return $CoCode;
		} else {
			return false;
		}
	} else {
		return false;
	}
}
 

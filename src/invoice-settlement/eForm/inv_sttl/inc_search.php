<?php 

include_once("IS_Common.php");

$Role = $_GET["Role"] ?? $_POST["Role"] ?? "";
$where_ci = $_GET["where_ci"] ?? $_POST["where_ci"] ?? "";
$where_pr = $_GET["where_pr"] ?? $_POST["where_pr"] ?? "";
//$ListData = $_GET["ListData"] ?? $_POST["ListData"] ?? "";
$where_step = $_GET["where_step"] ?? $_POST["where_step"] ?? "";

 # FileHolder JM Task 33710 June 2016
// File holder Ken @ 24 Dec 2013 Task# 21382
 # FileHolder JM JM IT 38556
/*if ($action == "ConfirmCopy") { 
	
	echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\">
		<head>	
		<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\">
		<link rel=\"stylesheet\" type=\"text/css\" href=\"/mainStyle.css\">
		<style type=\"text/css\">
		select
		{
		width:60px;
		}
		</style>
		<script type=\"text/javascript\" src=\"date_input.js\" ></script>
		<title></title>
		<script type=\"text/javascript\">
			function ConfirmCopy(){
				var CopyPeriod = document.getElementById('CopyPeriod').checked;				
				if(CopyPeriod){
					var PeriodFrom = getDataInputValue('PeriodFrom');
					var PeriodTo = getDataInputValue('PeriodTo');
					if (PeriodFrom=='' || PeriodTo==''){
						alert('Please select Period From / Period To!');
						return false;
					}
					if (PeriodFrom>PeriodTo){
						alert('Period From > Period To, please select the date again!');
						return false;
					}
					window.location='".basename($_SERVER["SCRIPT_NAME"])."?ID=".$ID."&action=copy&PeriodFrom='+PeriodFrom+'&PeriodTo='+PeriodTo+'';
				} else {
					window.location='".basename($_SERVER["SCRIPT_NAME"])."?ID=".$ID."&action=copy';
				}
			}
			function ClickEdit(){
				var CopyPeriod = document.getElementById('CopyPeriod').checked;
				element1 = document.getElementById('peroid');
				if(CopyPeriod){					
					element1.style.display = 'block';
				} else {
					element1.style.display = 'none';
				}
			}
		</script>
		</head>
		<body>
		<center><p style=\"margin-top:15px\">";
	echo "Are you sure to copy Invoice Settlement ".ISID($ID)."?</p>";
	echo "<p style=\"margin-top:15px\"><input type=\"CHECKBOX\" id=\"CopyPeriod\" name=\"CopyPeriod\" value=\"1\" onClick=\"ClickEdit()\" checked>Edit Period From/To</p>";
	echo "<div id=\"peroid\"><p style=\"margin-top:15px\">Period From :";
	echo "<script type=\"text/javascript\">dateInput('PeriodFrom:', '')</script>";
	echo "</p>";
	echo "<p style=\"margin-top:15px\">Period To :";
	echo "<script type=\"text/javascript\">dateInput('PeriodTo:', '')</script>";
	echo "</p></div>";
	//echo "<a href=\"payment.php?id=$new_id\" target=\"blank\" style=\"font-weight:bold\">".ISID($ID)."</a>!!";
	echo "</p><p style=\"margin-top:15px\">";
	//echo "<input type=\"button\" value=\"Confirm\" onclick=\"window.location='".basename($_SERVER["SCRIPT_NAME"])."?ID=".$ID."&action=copy'\" />";
	echo "<input type=\"button\" value=\"Confirm\" onclick=\"ConfirmCopy()\" />";
	echo "<input type=\"button\" value=\"Exit\" onclick=\"javascript:window.close()\" class=\"W100\">";			
	echo "</p></center>
		</body>
		</html>";
	
	exit();
}

if ($action == "copy") { 
	$new_id = cpyIS($ID, $PHP_AUTH_USER,$PeriodFrom,$PeriodTo);
	if ($new_id) {
		echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
			<html xmlns=\"http://www.w3.org/1999/xhtml\">
			<head>	
			<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\">
			<link rel=\"stylesheet\" type=\"text/css\" href=\"/mainStyle.css\">
			<link rel=\"stylesheet\" type=\"text/css\" href=\"style.css\">
			<title></title>
			</head>
			<body>
			<center><p style=\"margin-top:15px\">";
		echo "<img src=\"/okay-icon.gif\" />New Invoice Settlement is copied sucessfully. Reference number is ";
		echo "<a href=\"payment.php?id=$new_id\" target=\"blank\" style=\"font-weight:bold\">".ISID($new_id)."</a>!!";
		echo "</p><p style=\"margin-top:15px\">";
		echo "<input type=\"button\" value=\"Exit\" onclick=\"javascript:window.close()\" class=\"W100\">";			
		echo "</p></center>
			</body>
			</html>";
	}
	exit();
}*/

$pageLimit = 200;

if($pageLimit>0){
    $limit = "LIMIT $pageLimit";
} else {
    $limit = "";
}

$ListData = [];

if(($_POST['isSearch'] ?? "")=='Y'){
  $IsMyAction = $_POST['IsMyAction'];
  $str_view_only = "View Only";
  $bln_view_only = ($Role==$str_view_only); 

  // 处理查询条件
  $where = '';
  $where_vo = '';
  $vo_join = '';
  
  if($_POST['SignedCo']!='' ){
    $where .="and inv.SignedCo='".$_POST['SignedCo']."' ";
    $where_vo .="and i.SignedCo='".$_POST['SignedCo']."' ";
  }
  if($_POST['InvoiceNum']!=''){
    $where .="and InvoiceNum LIKE '%".$_POST['InvoiceNum']."%' ";
    $where_vo .="and i.InvoiceNum LIKE '%".$_POST['InvoiceNum']."%' ";
  }
  if($_POST['VendorCode']!='') {
    $where .="and VendorCode='".$_POST['VendorCode']."' ";
    $where_vo .="and i.VendorCode='".$_POST['VendorCode']."' ";
  }
  if(($_POST['PaytoCode'] ?? "")!='') {
    $where .="and PaytoCode='".$_POST['PaytoCode']."' ";
    $where_vo .="and i.PaytoCode='".$_POST['PaytoCode']."' ";
  }
  if($_POST['NettingFlag']!='') {
    $where .="and inv.NettingFlag='".$_POST['NettingFlag']."' ";
    $where_vo .="and i.NettingFlag='".$_POST['NettingFlag']."' ";
  }
  /*if($_POST['InvoiceDateFrom_year']!="" ) {
    $where .="and inv.InvoiceDate>=".getInputDate('InvoiceDateFrom')." ";
  }
  if($_POST['InvoiceDateTo_year']!="" ) {
    $where .="and inv.InvoiceDate<=".getInputDate('InvoiceDateTo')." ";
  }
  if($_POST['PaymentDueDateFrom_year']!="" ) {
    $where .="and inv.DueDate>=".getInputDate('PaymentDueDateFrom')." ";
  }
  if($_POST['PaymentDueDateTo_year']!="" ) {
    $where .="and inv.DueDate<=".getInputDate('PaymentDueDateTo')." ";
  }*/
  if($_POST['InvoiceDateFrom_year']!="" ) {
    $where .="and inv.InvoiceDate>='".getInputDateRange('InvoiceDateFrom')."' ";
    $where_vo .="and i.InvoiceDate>='".getInputDateRange('InvoiceDateFrom')."' ";
  }
  if($_POST['InvoiceDateTo_year']!="" ) {
    $where .="and inv.InvoiceDate<='".getInputDateRange('InvoiceDateTo')."' "; //[20131224:Ken:modify] IT Request 21382 - Take out the "True" parameter
    $where_vo .="and i.InvoiceDate<='".getInputDateRange('InvoiceDateTo')."' "; 
  }
  if($_POST['PaymentDueDateFrom_year']!="" ) {
    $where .="and inv.DueDate>='".getInputDateRange('PaymentDueDateFrom')."' ";
    $where_vo .="and i.DueDate>='".getInputDateRange('PaymentDueDateFrom')."' ";
  }
  if($_POST['PaymentDueDateTo_year']!="" ) {
    $where .="and inv.DueDate<='".getInputDateRange('PaymentDueDateTo')."' "; //[20131224:Ken:modify] IT Request 21382 - Take out the "True" parameter
    $where_vo .="and i.DueDate<='".getInputDateRange('PaymentDueDateTo')."' ";
  }
  if($_POST['InvoiceStatus']!="" ) {
    $where .="and inv.InvoiceStatus='".$_POST['InvoiceStatus']."' ";
    $where_vo .="and i.InvoiceStatus='".$_POST['InvoiceStatus']."' ";
  }
  if($_POST['InvoiceID']!=''){
    $where .="and inv.ID='".$_POST['InvoiceID']."' "; 
    $where_vo .="and i.ID='".$_POST['InvoiceID']."' "; 
  }
  if($_POST['InvoiceIDFrom']!=''){
    $where .="and inv.ID>='".$_POST['InvoiceIDFrom']."' ";
    $where_vo .="and i.ID>='".$_POST['InvoiceIDFrom']."' ";
  }
  if($_POST['InvoiceIDTo']!=''){
    $where .="and inv.ID<='".$_POST['InvoiceIDTo']."' "; //[20131224:Ken:modify] IT Request 21382 - Take out the "True" parameter
    $where_vo .="and i.ID<='".$_POST['InvoiceIDTo']."' "; 
  }
  if($_POST['Creator']!=''){
	//$where_ac .="and inv.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Creator']."' and Role = 'Creator' and LevelInd = 'IS') ";
	$where .="AND rc.ActionUser = '".$_POST['Creator']."' ";

  }
  if($_POST['FunVerifier']!=''){
	//$where_ac .="and inv.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['FunVerifier']."' and Role = 'Functional Verifier' and LevelInd = 'IS') ";
	$where .="AND rv.ActionUser = '".$_POST['FunVerifier']."' ";
  }
  if($_POST['CNVerifier']!=''){
	//$where_ac .="and inv.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['CNVerifier']."' and Role = 'CN Verifier' and LevelInd = 'IS') ";
	$where .="AND rn.ActionUser = '".$_POST['CNVerifier']."' ";
  }
  if(($_POST['VIPVendor'] ?? "")!=''){
	if ($_POST['VIPVendor']=='YES'){
		$where .="and a.AttributeValue = 'Y' ";
	} elseif($_POST['VIPVendor']=='NO')  {
		$where .="and a.AttributeValue IS NULL ";
	}
  }  
  // for view only tab only
  if($_POST['PONum']!=''){
    $where_ci .="and c.PONum like '%".$_POST['PONum']."%' ";
  }
  if($_POST['SRNum']!=''){
    $where_ci .="and c.SRNum='".$_POST['SRNum']."' ";
  }
  if($_POST['USN']!=''){
    $where_ci .="and c.UniversalServiceNumber='".$_POST['USN']."' ";
  }
  if($_POST['ProjectNum']!=''){
    $where_ci .="and c.ProjectNum like '%".$_POST['ProjectNum']."%' ";
  }
  if($_POST['CostItemID']!=''){
    $where_ci .="and c.ID='".$_POST['CostItemID']."' ";
  }
  if($_POST['VendorReference']!=''){
	   # JM Task 33710 Check/Fix Vendor Reference search field.
    $where_ci .="and (l.VendorRef like '%".$_POST['VendorReference']."%' or c.VendorDocNum like '%".$_POST['VendorReference']."%' or c.VendorCircuitID like '%".$_POST['VendorReference']."%') ";
  }  
  if($_POST['PRID']!=''){
    $where_pr .="and r.ReqID='".$_POST['PRID']."' ";
  }
  
  if ($_POST["Role"] && !$bln_view_only) {
	// 处理 My Action 和其它查询
	if ($IsMyAction=="Y") {
		$login_names[] = $PHP_AUTH_USER;
		$i_s_step = findRoleByDesc($_POST["Role"], "Sequence", "ISStatus");
		$where_step = "AND InvCurrentStep IN ('".implode("','",$i_s_step)."') ";
	} else {
		$group_id = findRoleByDesc($_POST["Role"], "CodeValue", "ISStatus"); 		
		$login_names = getTeamMembers($PHP_AUTH_USER, $group_id[0]); // always get the first one since group id should not have more than one
	}
	
	/*   //commented by Alan Ko IT
	 *   // -performance is slow if retrieve all ref_ids belong to the user groups, 
	 *   //use inner join (see below inner join statement)
	  
	$ref_ids = findReferenceIds($_POST["Role"], $login_names); 
	
	
		if($ref_ids){ //Added by JM IT 38556
    $where .= "AND inv.ID IN (";
	$where .= $ref_ids ? implode(",", $ref_ids) : "''";
	$where .= ") ";
		}
    */
  }
  
   
  /*
  $fields  ="inv.ID,inv.SignedCo,inv.VendorCode,inv.InvoiceNum,inv.ReceiveDate,inv.InvoiceDate,";
  $fields .="inv.DueDate,inv.Currency,inv.InvoiceStatus as InvoiceStatus,inv.CreateUser,inv.CreateDate,";
  $fields .="inv.LastUpdUser,inv.LastUpdDate, inv.InvCurrentStep, inv.NettingFlag, ChargeCompName, ";
  //$fields .="CASE WHEN inv.SignedCo=0 THEN ChargeCompName ELSE (SELECT CASE WHEN Branch IS NULL THEN CoName ELSE CONCAT(CoName, ' - ', Branch) END AS CoName FROM tblRegisteredCo WHERE tblRegisteredCo.ID=inv.SignedCo) END as SignedCoName,";
  //$fields .="(select CoName from tblVendor as v where v.EpicorCode=inv.VendorCode limit 1) as VendorName,";
  $fields .="v.CoName as VendorName,a.AttributeValue,";
  $fields .="(SELECT ActionUser From tblPCActFlow WHERE Role = 'Creator' and LevelInd = 'IS' and ReferenceID = inv.ID LIMIT 1) as Creator,";
  $fields .="(SELECT ActionUser From tblPCActFlow WHERE Role = 'Functional Verifier' and LevelInd = 'IS' and ReferenceID = inv.ID LIMIT 1) as FunVerifier,";
  $fields .="(SELECT ActionUser From tblPCActFlow WHERE Role = 'CN Verifier' and LevelInd = 'IS' and ReferenceID = inv.ID LIMIT 1) as CNVerifier";
  // $fields .=",F.StatusName as CurrentStepName";
  //if ($bln_view_only && $where_ci) {
  //$sql_join = "";
  //$sql_join = "LEFT JOIN tblVendorAttr a ,tblVendor v ON a.VendorID = v.ID AND inv.VendorCode = v.EpicorCode ";
  $sql_join = "LEFT JOIN tblVendor v ON inv.VendorCode = v.EpicorCode AND inv.VendorCode!=''
			   LEFT JOIN tblVendorAttr a ON v.ID = a.VendorID AND a.AttributeType = 'VIPVendor' ";
			   
  if ($where_ci || $where_pr) {
	$sql_join .= "LEFT JOIN tblISInvLine l ON inv.ID = l.InvoiceID 
		LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID 
		LEFT JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
  }
  
  if ($where_pr) {
	$sql_join .= "LEFT JOIN tblPCReqDetail r ON c.ReqDetailID = r.ID ";
  }SELECT * FROM `tblISVoucher` WHERE `InvoiceID`=799
  */
  
	$fields = "inv.ID,inv.SignedCo,inv.VendorCode,inv.InvoiceNum,inv.ReceiveDate,inv.InvoiceDate,
			   inv.DueDate,inv.Currency,inv.InvoiceStatus as InvoiceStatus,inv.CreateUser,inv.CreateDate,
			   inv.LastUpdUser,inv.LastUpdDate, inv.InvCurrentStep, inv.NettingFlag, ChargeCompName, 
			   v.CoName as VendorName, a.AttributeValue, v.CR_filtered,
			   rc.ActionUser as Creator, rv.ActionUser as FunVerifier, rn.ActionUser as CNVerifier";
	
	$sql_join = "LEFT JOIN tblVendor v ON inv.VendorCode = v.EpicorCode AND inv.VendorCode!=''
			     LEFT JOIN tblVendorAttr a ON v.ID = a.VendorID AND a.AttributeType = 'VIPVendor'
				 LEFT JOIN tblPCActFlow rc ON rc.Role = 'Creator' AND rc.LevelInd = 'IS' AND rc.ReferenceID = inv.ID
				 LEFT JOIN tblPCActFlow rv ON rv.Role = 'Functional Verifier' AND rv.LevelInd = 'IS' AND rv.ReferenceID = inv.ID
				 LEFT JOIN tblPCActFlow rn ON rn.Role = 'CN Verifier' AND rn.LevelInd = 'IS' AND rn.ReferenceID = inv.ID ";
  
    //Added by Alan Ko IT
	if ($_POST["Role"] && !$bln_view_only) {
	   $sql_join .= "INNER JOIN tblPCActFlow priv ON priv.ReferenceID = inv.ID
                     AND ( priv.LevelInd = 'IS' OR  priv.LevelInd = 'ISCN') AND  priv.Role = '". $_POST["Role"]."'  
                     AND priv.ActionUser IN ('".implode("','", $login_names)."') ";
	}
	
	if ($bln_view_only) {
	  $ISOSQL = "SELECT Filter1 FROM tblStaffGps WHERE GroupID = 'ISO' AND LoginName='$PHP_AUTH_USER'";
	  $Filter = getOneCell($ISOSQL);
	  if ($Filter =="ALL"){
		$Filter = "";
	  } else {
		$Filter = "AND s.Region IN ('".str_replace(",","','",$Filter)."') ";
	  }
      
/*	  
        if ($where_ci || $where_pr) {

		     
            //$vo_join = "INNER JOIN tblISInvLine l ON i.ID = l.InvoiceID 
            //                          INNER JOIN tblISMatchCI m ON l.ID = m.InvLineID 
            //                          INNER JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
			
			
			//Modified by Alan Ko IT 
			$vo_join = "LEFT JOIN tblISInvLine l ON i.ID = l.InvoiceID 
                                      LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID 
                                      LEFT JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
									  
        }        
        
        if ($where_pr) {
            $vo_join .= "INNER JOIN tblPCReqDetail r ON c.ReqDetailID = r.ID ";
        }
        
	   //echo $Filter;
	
	
	    $ISOSQL2 = "SELECT DISTINCT i.ID From tblPCActFlow as f, tblStaffGps as s, tblISInvoice as i $vo_join $where_ci $where_pr 
	    WHERE i.ID = f.ReferenceID AND s.LoginName = f.ActionUser AND f.Role = 'Creator' and f.LevelInd = 'IS' AND s.GroupID = 'ISC' $Filter $where_vo ";
	   //echo $ISOSQL2;
	   $query = mysqli_query($insightDBLink,$ISOSQL2);
	   if ($query) {
		  while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		  }
	   } else {
	  	return false;
	   }
	
	
	   if($ids){  //Added by JM IT 38556
	    $where .= "AND inv.ID IN (";
	    $where .= $ids ? implode(",", $ids) : "''";
	    $where .= ") ";
	   }
	*/
	
	  //Added by Alan Ko IT 
	  $sql_join .= " INNER JOIN tblPCActFlow f ON f.ReferenceID = inv.ID and f.Role = 'Creator' and f.LevelInd = 'IS' 
	                 INNER JOIN tblStaffGps s on s.LoginName = f.ActionUser AND s.GroupID = 'ISC' $Filter ";
	
    }
	
  if ($where_ci || $where_pr) {
	
	/*
	$sql_join .= "INNER JOIN tblISInvLine l ON inv.ID = l.InvoiceID 
				   INNER JOIN tblISMatchCI m ON l.ID = m.InvLineID 
				   INNER JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
	*/			
	
	//Modified by Alan Ko IT
	$sql_join .= "LEFT JOIN tblISInvLine l ON inv.ID = l.InvoiceID 
				   LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID 
				   LEFT JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
  }

  if ($where_pr) {
	$sql_join .= "INNER JOIN tblPCReqDetail r ON c.ReqDetailID = r.ID ";
  }

  if($_POST['InvoiceStatus']!="" && ($_POST['StatusDateFrom_year']!="" || $_POST['StatusDateTo_year']!="")) {
    
	$sql_join .= "LEFT JOIN tblPCEventLog e ON inv.ID = e.ReferenceID ";
	
	if($_POST['StatusDateFrom_year']!="") {
		$where .= "and e.LogDate>='".getInputDateRange('StatusDateFrom')."' ";
	}
	
	if($_POST['StatusDateTo_year']!="" ) {
		$where .="and e.LogDate<='".getInputDateRange('StatusDateTo')."' ";  //[20131224:Ken:modify] IT Request 21382 - Take out the "True" parameter
	}
	
	$where .= "AND e.Description LIKE '%".$_POST['InvoiceStatus']." by%'";
	
  }  
  

  
  //$search_sql = "SELECT DISTINCT $fields FROM tblISInvoice inv $sql_join WHERE 1 $where $where_ac $where_ci $where_pr $where_step ORDER BY a.AttributeType DESC, inv.ID ASC";
  $search_sql = "SELECT DISTINCT $fields FROM tblISInvoice inv $sql_join WHERE 1 $where $where_ci $where_pr $where_step GROUP BY inv.ID ORDER BY a.AttributeType DESC, inv.ID ASC $limit";
//echo $search_sql;
  $ListData = getQueryResult($search_sql); 
  
  
  /*
  // 查询相关的 Line
  $InvoiceIds = '';
  $InvLineData = array();
  foreach($ListData as $row) {
    $InvoiceIds .= $row['ID'].',';
  }
  if($InvoiceIds!='' ){
    $InvoiceIds = substr($InvoiceIds, 0, (strlen($InvoiceIds)-1) );
    $line_sql = "SELECT * FROM tblISInvLine WHERE InvoiceID in(".$InvoiceIds.") ORDER BY InvoiceID ";
    $InvLineData = getQueryResult($line_sql);
  }
  // echo $line_sql;
  */
  foreach($ListData as $k=>$row ){
    /*$ListData[$k]['DisplayID']='IS'.sprintf('%08d', $row['ID']);
    $TotalAmountStatus = array(
      'Processing'=>array('num'=>0,'amount'=>'0'),'Processed'=>array('num'=>0,'amount'=>'0'),
      'Dropped'=>array('num'=>0,'amount'=>'0'),'OnHold'=>array('num'=>0,'amount'=>'0'),
      'Dispute'=>array('num'=>0,'amount'=>'0'),
    );
    // 处理分类统计数据
    foreach($InvLineData as $line ){
      if($line['InvoiceID']==$row['ID']){
        $amount = $line['InvAmount'];
        if($line['LineStatus']!='Vouchered'){
          $TotalAmountStatus['Processing']['amount'] = floatval($TotalAmountStatus['Processing']['amount'])+floatval($amount);
          $TotalAmountStatus['Processing']['num'] = intval($TotalAmountStatus['Processing']['num'])+1;
        }
        if($line['LineStatus']=='Vouchered') {
          $TotalAmountStatus['Processed']['amount'] = floatval($TotalAmountStatus['Processed']['amount'])+floatval($amount);
          $TotalAmountStatus['Processed']['num'] = intval($TotalAmountStatus['Processed']['num'])+1;
        }
        if($line['LineStatus']=='Dropped') {
          $TotalAmountStatus['Dropped']['amount'] = floatval($TotalAmountStatus['Dropped']['amount'])+floatval($amount);
          $TotalAmountStatus['Dropped']['num'] = intval($TotalAmountStatus['Dropped']['num'])+1;
        }
        if($line['LineStatus']=='On-hold') {
          $TotalAmountStatus['OnHold']['amount'] = floatval($TotalAmountStatus['OnHold']['amount'])+floatval($amount);
          $TotalAmountStatus['OnHold']['num'] = intval($TotalAmountStatus['OnHold']['num'])+1;
        }
        if($line['LineStatus']=='Dispute') {
          $TotalAmountStatus['Dispute']['amount'] = floatval($TotalAmountStatus['Dispute']['amount'])+floatval($amount);
          $TotalAmountStatus['Dispute']['num'] = intval($TotalAmountStatus['Dispute']['num'])+1;
        }
      }
    }*/
    // 把统计结果写入到二维统计结果中
	$decimal = findDecimalsByCurrency($row["Currency"]);
	$TotalInvAmount = calTotalInvAmount($row["ID"]);
	$TotalPaidAmount = calPaidOrPaymentAmount($row["ID"], "Paid");
    $TotalPaymentAmount = calPaidOrPaymentAmount($row["ID"], "Payment");
	$TotalCNOffsetAmount = calCNOffsetAmount($row["ID"]);
	$TotalWithholdAmount = calWithholdAmount($row["ID"]);
	
	$ListData[$k]['DisplayID']	 	= ISID($row['ID']);	
    $ListData[$k]["InvoiceAmount"] 	= ($TotalInvAmount)?number_format($TotalInvAmount,$decimal):0;
	$ListData[$k]["PaidAmount"] 	= ($TotalPaidAmount)?number_format($TotalPaidAmount, $decimal):0;
    $ListData[$k]["PaymentAmount"] 	= ($TotalPaymentAmount)?number_format($TotalPaymentAmount, $decimal):0;
    $ListData[$k]["CNOffsetAmount"] = ($TotalCNOffsetAmount)?number_format($TotalCNOffsetAmount,$decimal):0;
    $ListData[$k]["WithholdAmount"] = ($TotalWithholdAmount)?number_format($TotalWithholdAmount,$decimal):0;
    //$ListData[$k]["LastPayDate"] 	= findLastPayDate($row["ID"]);
	$ListData[$k]["Creator"] 		= getUserFullName($row["Creator"]);
	$ListData[$k]["FunVerifier"] 	= getUserFullName($row["FunVerifier"]);
	$ListData[$k]["CNVerifier"] 	= getUserFullName($row["CNVerifier"]);
	$ListData[$k]["NettingFlag"] 	= findPaymentFlagDesc($row["NettingFlag"]);
	$ListData[$k]["VIPVendorTag"] 	= (checkVIPVendor($ListData[$k]["VendorCode"]))?"<font color='red'>VIP</font>":"";
	//$ListData[$k]["VendorName"] 	= $ListData[$k]["VendorName"];
	$ListData[$k]["SignedCoName"] 	= ($ListData[$k]["SignedCo"]==0)?$ListData[$k]["ChargeCompName"]:findSignedCoName($ListData[$k]["SignedCo"]);
	
  }
}

// 处理表头字段
$dataHeader = []; 
if ($ListData) {
	if ($Role=="Creator") {
		$dataHeader["Copy"]="&nbsp;";		
	}
	/*if ($Role!="View Only") {
		$dataHeader["PrintIS"]="&nbsp;";
	}*/
}
$dataHeader["PrintIS"]="<input type=\"checkbox\" onClick=\"toggleChecked(this.checked);\"/>";
$dataHeader['InvoiceImage']='<img src="'.$insight_root.'/images/dhtmlx/text_document.gif" title="Scanned Invoice Image">';
$dataHeader['DisplayID']='IS ID';
$dataHeader['InvoiceStatus']='Invoice Status';
$dataHeader['NettingFlag']='Payment Flag';
$dataHeader['SignedCoName']='Charge To Company';
$dataHeader['VIPVendorTag']='VIP';
$dataHeader['VendorName']='Vendor';
$dataHeader['InvoiceNum']='Invoice number';
$dataHeader['InvoiceDate']='Invoice date';
$dataHeader['DueDate']='Payment due date';
$dataHeader['Currency']='Currency';

$dataHeader["InvoiceAmount"]="Total Invoiced amount";
$dataHeader["PaidAmount"]="Total Paid amount";
$dataHeader["CNOffsetAmount"]="Total CN offset amount";
$dataHeader["WithholdAmount"]="Total Withhold amount";
$dataHeader["PaymentAmount"]="Total Payment amount";
$dataHeader["LastPayDate"]="Last Pay Date";

$dataHeader["Creator"]="Creator";
$dataHeader["FunVerifier"]="Functional Verifier";
$dataHeader["CNVerifier"]="CN Verifier";

/* 未确定是否需要
$dataHeader['CreateUser']='Create User';
$dataHeader['CreateDate']='CreateDate';
$dataHeader['LastUpdUser']='LastUpdUser';
$dataHeader['LastUpdDate']='LastUpdDate';
$dataHeader['PaytoCode']='PaytoCode';
$dataHeader['InvoiceID']='InvoiceID';
$dataHeader['InvoiceSeq']='InvoiceSeq';
$dataHeader['VoucherNum']='VoucherNum';
$dataHeader['PaymentCode']='PaymentCode';
$dataHeader['CurrentStep']='CurrentStep';
*/

// 需要显示为 货币格式的字段
$currencyFieldArr = ['UnitCost', 'Quantity', 'USDAmount'];
// 需要显示为日期的字段 
$dateFieldArr = ['InvoiceDate', 'DueDate', 'LastPayDate'];
// 控制表头字段长度
$listLength = ['DisplayID'=>80, 'InvoiceImage'=>25, 'InvoiceStatus'=>150, 'NettingFlag'=>80, 'SignedCoName'=>200, 'VIP'=>10, 'VendorName'=>200, 'InvoiceNum'=>110, 'InvoiceDate'=>90, 'DueDate'=>90, 'Currency'=>100, 'InvoiceAmount'=>100, 'PaidAmount'=>100, 'CNOffsetAmount'=>100, 'WithholdAmount'=>100, 'PaymentAmount'=>100, 'LastPayDate'=>90, 'Creator'=>150, 'FunVerifier'=>150, 'CNVerifier'=>150];

// 读取货币列表
$CurrencyArrTemp = getCurrency('N');
$CurrencyArr = [];
foreach($CurrencyArrTemp as $row ) {
  $CurrencyArr[$row[0]] = $row[1];
}

function findReferenceIds($role, $arr_names) {
	$sql = "SELECT DISTINCT ReferenceID FROM tblPCActFlow 
		WHERE (LevelInd = 'IS' OR LevelInd = 'ISCN') AND Role = '$role' AND ActionUser IN ('".implode("','", $arr_names)."')"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ReferenceID"];	
		}
		return $ids;
	} else {
		return false;
	}
}

function findLastPayDate($inv_id) {
	//$sql = "SELECT MAX(v.CreateDate) AS LastPayDate FROM tblISInvoice i LEFT JOIN tblISVoucher v ON i.ID = v.InvoiceID 
		//WHERE i.ID = $inv_id";
	$sql = "SELECT MAX(d.PaymentDate) FROM tblISDisbursement d, tblISPayment p, tblISVoucher v
			WHERE v.InvoiceID = '$inv_id' AND v.ID = p.VoucherID AND d.ID = p.DisbursementID";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);		
	} else {
		return false;
	}		
}
/*
function cpyIS($cpy_id, $action_user,$PeriodFrom=NULL,$PeriodTo=NULL) {
	$date_time = date("Y-m-d H:i:s", time());
	
 	// tblISInvoice
	$sql = "INSERT INTO tblISInvoice (
			SignedCo, VendorCode, PaymentTerm, Currency, InvoiceAmount, InvoiceStatus, InvCurrentStep, NextPaymentSeq, CreateUser, CreateDate, LastUpdUser, LastUpdDate, PaytoCode, PaymentCode, ChargeCompName, NettingFlag) 
		SELECT 
			SignedCo, VendorCode, PaymentTerm, Currency, InvoiceAmount, 'Saved', 1, 1, '$action_user', '$date_time', '$action_user', '$date_time', PaytoCode, PaymentCode, ChargeCompName, NettingFlag
		FROM tblISInvoice
		WHERE ID = $cpy_id";
	mysqli_query($insightDBLink,$sql);
	$new_id = mysqli_insert_id($insightDBLink);

	// tblPCActFlow
	$sql = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName) 
		SELECT LevelInd, $new_id, Sequence, Role, ActionUser, StatusName 
		FROM tblPCActFlow 
		WHERE LevelInd = 'IS' AND ReferenceID = $cpy_id";
	mysqli_query($insightDBLink,$sql);
	
	$old_ln_ids = getInvLineId($cpy_id);
	
	$PeriodValue = '';
	$periodsql = '';
	if($PeriodFrom!=NULL && $PeriodTo!=NULL){
		$periodsql = ',PeriodFrom , PeriodTo';
		$PeriodValue = ", '$PeriodFrom', '$PeriodTo'";
	}
	foreach ($old_ln_ids as $old_ln_id) {
		// tblISInvLine
		$sql = "INSERT INTO tblISInvLine (
				InvoiceID, InvoiceLine, Description, ChargeQty, VendorRef, PONum, InvAmount, CurrentStep, NettingFlag, CreateUser, CreateDate, LastUpdUser, LastUpdDate, TaxFlag, RecordType, GLCode $periodsql) 
			SELECT 
				$new_id, InvoiceLine, Description, ChargeQty, VendorRef, PONum, InvAmount, 1, NettingFlag, '$action_user', '$date_time', '$action_user', '$date_time', TaxFlag, RecordType, GLCode $PeriodValue
			FROM tblISInvLine
			WHERE ID = $old_ln_id";
		mysqli_query($insightDBLink,$sql);
		$new_ln_id = mysqli_insert_id($insightDBLink);
		
		$old_m_ci_ids = getMatchCIId($old_ln_id);
		foreach ($old_m_ci_ids as $old_m_ci_id) {
			// tblISMatchCI
			$sql = "INSERT INTO tblISMatchCI (
					InvLineID, CostItemID, GLCode, CreateUser, CreateDate, LastUpdUser, LastUpdDate, OriginalInvLineID, OriginalInvoiceID) 
				SELECT 
					$new_ln_id, CostItemID, GLCode, '$action_user', '$date_time', '$action_user', '$date_time', OriginalInvLineID, OriginalInvoiceID
				FROM tblISMatchCI
				WHERE ID = $old_m_ci_id";
			mysqli_query($insightDBLink,$sql); 
			/*$new_m_ci_id = mysqli_insert_id($insightDBLink);
			
			// tblISMatchReceipt
			$sql = "INSERT INTO tblISMatchReceipt (
				CIMatchID, ReceiptID, MatchQty, CreateUser, CreateDate, LastUpdUser, LastUpdDate)
			SELECT 
				$new_m_ci_id, ReceiptID, 0, '$action_user', '$date_time', '$action_user', '$date_time'
			FROM tblISMatchReceipt
			WHERE CIMatchID = $old_m_ci_id";
			mysqli_query($insightDBLink,$sql); */
/*		}
	}
 	return $new_id;
}

function getMatchCIId($line_id) {
	//$sql = "SELECT ID FROM tblISMatchCI WHERE InvLineID = $line_id";
	$sql = "SELECT ID FROM tblISMatchCI WHERE CostItemID>0 AND Amount>0 AND InvLineID = $line_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		}
		return $ids;
	} else {
		return false;
	}
}

function getInvLineId($inv_id) {
	$sql = "SELECT ID FROM tblISInvLine WHERE InvoiceID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		}
		return $ids;
	} else {
		return false;
	}
}*/

function checkInvoiceStatus($inv_id) {
	if (!$inv_id) return false;
	
	$sql = "SELECT InvoiceStatus, InvCurrentStep FROM tblISInvoice WHERE ID = $inv_id"; 
	$header = getOneRow($sql); 
	
	$sql = "SELECT StatusName FROM tblPCActFlow	
		WHERE LevelInd = 'IS' AND ReferenceID = $inv_id AND Sequence = ".$header["InvCurrentStep"]; 
	$header["StatusName"] = getOneCell($sql); 
	
	/*if ($header["InvoiceStatus"]==$header["StatusName"]) {
		$str_check = "On-hold";
		$sql = "SELECT COUNT(*)	FROM tblISInvLine 
			WHERE InvoiceID = $inv_id AND CurrentStep = ".$header["InvCurrentStep"]." AND LineStatus = '$str_check'"; 
		$query = mysqli_query($insightDBLink,$sql);
		if ($query) {
			$on_hold = mysql_result($query, 0);
			if ($on_hold) { 
				return $header["InvoiceStatus"]." ($str_check)";
			} else {
				return $header["InvoiceStatus"];
			}
		} else {
			return false;
		}
	} else { */
		return $header["InvoiceStatus"];
	//}
}

function getInputDateRange($dataName, $plusOneDay=false) {
  $year  = $_POST[$dataName.'_year'];
  $month = $_POST[$dataName.'_month'];
  $day   = $_POST[$dataName.'_day'];

  if($year=='' || $month == '' || $day=='' ) {
    return NULL;
  }
  if($plusOneDay){
	return date('Y-m-d',strtotime($year.'-'.$month.'-'.$day.' +1day'));
  } else {
	return date('Y-m-d',strtotime($year.'-'.$month.'-'.$day));
  }
}
/*
function findCreator($inv_id) {
	$sql = "SELECT ActionUser FROM tblPCActFlow WHERE LevelInd ='IS' AND Role ='Creator' AND ReferenceID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$username = mysql_result($query, 0);
		return getUserFullName($username);
	} else {
		return false;
	}		
}

function findFunVerifier($inv_id) {
	$sql = "SELECT ActionUser FROM tblPCActFlow WHERE LevelInd ='IS' AND Role ='Functional Verifier' AND ReferenceID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$username = mysql_result($query, 0);
		return getUserFullName($username);
	} else {
		return false;
	}		
}

function findCNVerifier($inv_id) {
	$sql = "SELECT ActionUser FROM tblPCActFlow WHERE LevelInd ='IS' AND Role ='CN Verifier' AND ReferenceID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$username = mysql_result($query, 0);
		return getUserFullName($username);
	} else {
		return false;
	}		
}
*/


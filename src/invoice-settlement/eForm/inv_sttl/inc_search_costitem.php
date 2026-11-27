<?php 

include_once("IS_Common.php");

// File holder Ken @ 13 Dec 2013 Task# 21674


// 查询变量
//include(getenv("INSIGHT_CONFIG"));
//include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
//include($insight_phpInc_path . "/encrypt.inc.php");
//include("../../../phpInc/mailTemplate.inc.php");
//include($insight_phpInc_path . "/function.inc.php");


$ParentObject = ($_REQUEST['to'] ?? "");
$SearchData = [];

  if(($_POST['IsSearch'] ?? "")=='Y') {
    $where='';
    if($_POST['SignedCo']!='') {
	$query = "SELECT CodeValue, FilterCode FROM tblISInvGenericCode WHERE CodeValue IN (SELECT CoCode FROM tblCo_Entities WHERE SignedCo = ".$_POST['SignedCo']." AND Active = 1) AND CodeType = 'CROSS_ENTITIES_MAPPING' AND CodeCat = 'CostItem' AND ActiveFlag = 1";
	$result = mysqli_query($insightDBLink,$query);
	if (mysqli_num_rows($result)) {
		$CodeValue = mysql_result($result, 0, "CodeValue");
		$FilterCodes = mysql_result($result, 0, "FilterCode");
		if ($FilterCodes != "ALL") {
			$FilterCodesArr = explode(",", $FilterCodes);
			$codes = "'".$CodeValue."'";
			foreach ($FilterCodesArr as $code)
				$codes .= ",'".$code."'";
			$where .= "AND SignedCo IN (SELECT SignedCo FROM tblCo_Entities WHERE CoCode IN (".$codes.") AND Active = 1) ";
		}
	}
	else {
      $where.="and SignedCo='".$_POST['SignedCo']."' ";
	}
    }
    if($_POST['VendorCode']!='') {
	
		$select_sql = "SELECT PaymentGroup FROM tblVendor WHERE GroupPayer=1 AND EpicorCode='".$_POST['VendorCode']."'";
//		echo $select_sql. "<br>";
		$PayGroup = getOneCell($select_sql);
	
		if($PayGroup){
			$select_sql = "SELECT EpicorCode FROM tblVendor WHERE PaymentGroup='".$PayGroup."'";
	//		echo $select_sql. "<br>";
			$VendorList = getQueryResult($select_sql,'N');
			
			foreach($VendorList as $k=>$row ){
			  $VendorListArr[] = $row[0];
			}

			if (count($VendorListArr)) {
				$where.="AND VendorCode IN('".implode('\',\'', $VendorListArr)."') ";
				/*for($i=0; $i<$VendorLength; $i++ ) {
					$VendorString = $VendorString. "'" .$VendorList[$i]['EpicorCode']. "',"; };
				$VendorString = " or VendorCode in ( " .substr($VendorString,0,strlen($VendorString)-1). ")";*/
			}
			
		} else {
			$where.="AND VendorCode = '".$_POST['VendorCode']."' ";
		}
		
      //$where.="and (VendorCode='".$_POST['VendorCode']."'".$VendorString. ")";
//	  $where.="and VendorCode='".$_POST['VendorCode']."' ";
    }
	if($_POST['Currency']!='') {
      $where.="and Currency='".$_POST['Currency']."' ";
    }
    if($_POST['PONum']) {
      $where.="and PONum like '%".$_POST['PONum']."%' ";
    }
    if($_POST['SRNum']) {
      $where.="and pcc.SRNum like '%".$_POST['SRNum']."%' ";
    }
    if($_POST['USN']) {
      $where.="and pcc.UniversalServiceNumber like '%".$_POST['USN']."%' ";
    }
	if($_POST['PRID']) {
      $where.="and tblPCReqDetail.ReqID = '".$_POST['PRID']."' ";
    }
    if($_POST['PCCWGServiceID']) {
      $where.="and PCCWGServiceID like '%".$_POST['PCCWGServiceID']."%' ";
    }
    if($_POST['VendorRef']) {
      $where.="and (VendorDocNum like '%".$_POST['VendorRef']."%' or VendorCircuitID like '%".$_POST['VendorRef']."%') ";
	  
    }
	if($_POST['CostItemID']) {
      $where.="and pcc.ID = '".$_POST['CostItemID']."' ";
	  
    }
    
    $filed = 'DISTINCT pcc.ID,SignedCo,VendorCode,pcc.SRNum,pcc.UniversalServiceNumber,PONum,pcc.Description,VendorCircuitID,VendorDocNum,Currency,pcc.UnitCost,pcc.Quantity,(pcc.Quantity*pcc.UnitCost) as Amount,pcc.StartDate,'.
    'pcc.EndDate,ItemStatus, RequestUser,tblPCReqDetail.ReqID,PCCWGServiceID, pcc.StartDate, pcc.EndDate';

    //$search_sql = "SELECT ".$filed." FROM tblPCCostItem WHERE ".$where;
	//$search_sql = "SELECT ".$filed." FROM tblPCCostItem, tblPCReceipts WHERE tblPCCostItem.ID = tblPCReceipts.CostItemID ".$where;
	$search_sql = "SELECT ".$filed." FROM tblPCCostItem as pcc LEFT JOIN tblPCReceipts ON pcc.ID = tblPCReceipts.CostItemID LEFT JOIN tblPCReqDetail ON tblPCReqDetail.ID = pcc.ReqDetailID WHERE pcc.ItemStatus !='Void' ".$where;
	$company = "";
	if ($_POST['PONum']) {
		$index = stripos($where,"and",4);
		$where2 = substr($where,$index);
		$company = substr($where,0,$index);
		$index2 = stripos($where,"AND Active = 1");
		if ($index2) {
			$index3 = stripos($where2,"and",4);
			$company = substr($where,0,$index2 + $index3);
			$where2 = substr($where2,$index3);
		}
		$search_sql = $search_sql." UNION SELECT ".$filed." FROM tblPCCostItem as pcc LEFT JOIN tblPCReceipts ON pcc.ID = tblPCReceipts.CostItemID LEFT JOIN tblPCReqDetail ON tblPCReqDetail.ID = pcc.ReqDetailID WHERE pcc.ItemStatus !='Void' ".$where2;
	}
    $SearchData = getQueryResult($search_sql);
	// echo $search_sql;
	
	if (count($SearchData)){
		
		$StartDate = $_POST['DateFrom'];
		$EndDate = $_POST['DateTo'];
		$j = 0;
		
		foreach($SearchData as $k=>$row) {			
			$CIArray = [];
			$CIArray[] = $row['ID'];
		
			//var_dump($CIArray);
			//echo $k;
			$RenewedCI = findRenewedCI($CIArray,$StartDate,$EndDate);
			//var_dump($RenewedCI);
			
			
			
			
			$RenewedCICount = count($RenewedCI);
			
			//echo "<br/> RenewedCICount :" . $RenewedCICount ."<br/>";
					
			if ($RenewedCICount && array_filter($RenewedCI,'trim')){
				$j = $j + 1;
				$sql = "SELECT ".$filed." FROM tblPCCostItem as pcc LEFT JOIN tblPCReceipts ON pcc.ID = tblPCReceipts.CostItemID LEFT JOIN tblPCReqDetail ON tblPCReqDetail.ID = pcc.ReqDetailID WHERE pcc.ID IN(".implode(',', $RenewedCI).")";
				//echo $sql;
				$RenewedData = getQueryResult($sql);
				//var_dump($RenewedData);
				
				$existedID = false;
				
				foreach($SearchData as $i => $chkRow) { // [2013.12.13:Ken:Add] Task# 21674 - add a loop to check any duplicate ID and filer out the duplicate record in the array
					
					//echo "<br/>" . "SearchDate[".$i."] = ". $chkRow['ID'] . "<br/>";

					foreach($RenewedCI as $n => $chkRenewedCI) {
						
						//echo "<br/>" . "RenewedCI[".$n."] = ". $chkRenewedCI . "<br/>";
					
						if ($chkRenewedCI == $chkRow['ID']) {
							$existedID = true;
						}
					}
					
				}
				
				if (!$existedID) {
					array_splice($SearchData, $j, 0, $RenewedData);
					$j = $j+$RenewedCICount;
				}
				
			}
		}
		if ($_POST['PONum']) {
			$companySql = "SELECT SignedCo FROM tblCo_Entities WHERE 1 = 1 ".$company;
			$companyData = getQueryResult($companySql);

			// echo $companySql;

			foreach($SearchData as $k=>$row) {
				$found = false;
				foreach ($companyData as $l=>$row2) {
					if ($row['SignedCo'] == $row2['SignedCo']) {
						$found = true;
						break;
					}
				}
				if (!$found)
					unset($SearchData[$k]);
			}
		}
	}
  }  



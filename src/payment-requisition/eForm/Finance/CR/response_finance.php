<?php 
	// hold by kit chu 2011-03-22
include(getenv("INSIGHT_CONFIG"));
include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$Type = _request_function('Type');
$USD_Amt = _request_function('USD_Amt');

if($Type=='GetApproverList') {
	
	$where_sql = "";
	if ($USD_Amt) $where_sql="AND tblStaffGps.BudgetFrm<='$USD_Amt' AND tblStaffGps.BudgetTo>='$USD_Amt'";
	
	// get approver list 
	$SQL="SELECT 
			Distinct(tblStaffGps.LoginName), 
			tblStaffInfo.StaffNameFirst, 
			tblStaffInfo.StaffNameLast, 
			tblStaffInfo.StaffNickname,
			tblStaffGps.BudgetFrm,
			tblStaffGps.BudgetTo
			FROM tblStaffGps
			LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
			WHERE tblStaffGps.GroupID='$GroupID' $where_sql 
			AND (
				(tblStaffInfo.Staffnickname <> '' AND tblStaffInfo.Staffnickname IS NOT NULL) || 
				(tblStaffInfo.StaffNameLast <> '' AND tblStaffInfo.StaffNameLast IS NOT NULL ) || 
				(tblStaffInfo.StaffNameFirst <> '' AND tblStaffInfo.StaffNameFirst IS NOT NULL )
			)
			ORDER BY StaffNameLast ASC";
	$res=mysqli_query($insightDBLink,$SQL);
	while($row=mysqli_fetch_object($res)){
		
		$StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
		$tmpBudgetTo=$row->BudgetTo;
		
		if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }
		
		if($GroupID=='CRF'){
			if ($CoCode=='012' and $row->LoginName=='xxxbrehart') $tmpBudgetTo=100000; 
			if ($CoCode!='012' and $row->LoginName=='xxxbrehart') $tmpBudgetTo=20000; 
		}
		
		$EngName[] = $StaffNameEnglish;
		//$LoginName[] = $row->LoginName;
		//$BdgtFrm[] = $row->BudgetFrm;
		//$BdgtTo[]=$tmpBudgetTo;
		
	} //end while
	
	echo implode(",\n", $EngName);
} 


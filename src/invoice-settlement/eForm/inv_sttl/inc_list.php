<?php 

function findViewOnlyRight($login_name) {
	$sql = "SELECT COUNT(*) FROM tblStaffGps WHERE GroupID = 'ISO' AND LoginName = '$login_name'";
	return getOneCell($sql);
}

function validateUrlInputRole($input_role, $role_data, $login_name, $str_view_only) {
	//if ($input_role == $str_view_only) {
	if ($input_role == $str_view_only || $input_role=='') {
		if (findViewOnlyRight($login_name)) {
			return true;
		}
	} else {
		foreach ($role_data as $row) {
			if ($input_role == $row["Role"]) {
				return true;
			}
		}
	}
	return false;
}

function getRoleList($role) {
	$sql = "SELECT DISTINCT(ActionUser) FROM `tblPCActFlow`, tblStaffInfo WHERE tblStaffInfo.LoginName = tblPCActFlow.ActionUser AND `LevelInd` ='IS' AND ActionUser !='' AND `Role` ='$role' ORDER BY tblStaffInfo.StaffNameLast ASC";
	$Data = getQueryResult($sql);
	$dataArr = [];
	foreach($Data as $row ){
		$dataArr[] = [$row['ActionUser'], getUserFullName($row['ActionUser'])];
	}
	return createOptionHtml($dataArr, '' );
}


<?php 
// 导入电邮处理
include_once($insight_phpInc_path . "/email.inc.php");
include_once("IS_Common.php");


//FirePHP Debug
//require_once('FirePHPCore/FirePHP.class.php4');
//require_once('FirePHPCore/fb.php4');
ob_start();

//$firephp = FirePHP::getInstance(true);
 
//$var = array('i'=>10, 'j'=>20);
 
//$firephp->log($var, 'Iterators');

// Register Error Handler
//error_reporting(E_ALL);
//$firephp->registerErrorHandler();
/*
// Sample Array
$array = array('one', 'two', 'three');

// Sample Object
$object = new stdclass();
$object->member = 'test';
$object->other_member = 'another test';

// Sample Object that has another array and object as members
$object2 = new stdclass();
$object2->object1 = $object;
$object2->array1 = $array;

// Sample logging
$firephp->log('Plain Message');
$firephp->info('Info Message');
//$firephp->warn('Warn Message');
//$firephp->error('Error Message');
 
$firephp->log('Message','Optional Label');

$firephp->log($array, 'test array');

$firephp->log($object, 'test object');

$firephp->group('Test Group');
$firephp->log('Hello World');
$firephp->groupEnd();

$table   = array();
$table[] = array('Col 1 Heading','Col 2 Heading');
$table[] = array('Row 1 Col 1','Row 1 Col 2');
$table[] = array('Row 2 Col 1','Row 2 Col 2');
$table[] = array('Row 3 Col 1','Row 3 Col 2');

$firephp->table('Table Label', $table);

$firephp->trace('Trace Label');

// Using fb with new constants
$firephp->fb($object2, FirePHP_LOG);

$firephp->dump('test object', $object);
$firephp->dump('test array', $array);

// Trigger an error to show error handling
trigger_error("I am an error");
*/
// 附件保存路经
$ATTACH_SAVE_URL = 'file';

/** ------------------------------------- php 公共处理函数 ------------------ ---------------- */

/** 执行mysql查询, 并返回二维数组结果集
 * @param <string> $sql 输入的SQL语句
 * @param <string> $assoc 输出结果是否是关联数组，默认是输出关联数组
 * @@return <array> 返回二维结果集
 */
function getQueryResult($sql, $assoc='Y') {
  $resultArr = [];
  $result = mysqli_query($insightDBLink,$sql);

  if($result) {
    if($assoc=='Y') {
      while ($row = mysqli_fetch_assoc($result)) {
        $resultArr[]=$row;
      }
    } elseif($assoc=='N') {
      while ($row = mysqli_fetch_row($result)) {
        $resultArr[]=$row;
      }
    }
  }
  return $resultArr;
}

/** 执行mysql查询, 并返回一行数组结果集
 * @param <string> $sql 输入的SQL语句
 * @param <string> $assoc 输出结果是否是关联数组，默认是输出关联数组
 * @@return <array> 返回一维数组结果集
 */
function getOneRow($sql, $assoc='Y') {
  $resultArr = [];
  $result = mysqli_query($insightDBLink,$sql);
  if($result) {
    if($assoc=='Y') {
      $resultArr = mysqli_fetch_assoc($result);
    } elseif($assoc=='N') {
      $resultArr = mysqli_fetch_row($result);
    }
  }
  return $resultArr;
}

/** 执行mysql查询, 返回第一个单元的值
 * @param <string> $sql 输入的SQL语句
 * @@return <string> 返回字符串结果集
 */
function getOneCell($sql) {
  $result = getOneRow($sql, $assoc='N');
  return $result[0];
}

/** 执行mssql查询, 并返回二维数组结果集
 * @param <string> $sql 输入的SQL语句
 * @param <string> $assoc 输出结果是否是关联数组
 */
function getMsQueryResult($sql, $assoc='') {
  global $EPI_CONN;
  $resultArr = [];
  $result = mssql_query($sql, $EPI_CONN);
  if($result) {
    if($assoc=='Y') {
      while ($row = mssql_fetch_assoc($result)) {
        $resultArr[]=$row;
      }
    } else {
      while ($row = mssql_fetch_row($result)) {
        $resultArr[]=$row;
      }
    }
  }
  return $resultArr;
}

/** 在指定表格中插入一条记录
 * @param <string> $tableName 表格名称
 * @param <array> $data 一维关联数组集
 * @@return <bool> 返回是否成功新增
 */
function insertTable($tableName, $data) {
  $fields='';
  foreach ($data as $k=>$val ) {
    $fields .= $k."='".$val."',";
  }
  if($fields!="") {
    $fields=substr($fields, 0, (strlen($fields)-1) );
    $insert_sql = "INSERT INTO ".$tableName." SET ".$fields;
    $result = mysqli_query($insightDBLink,$insert_sql);
    //echo $insert_sql."<br>\n";
	//exit;
    return $result;
  }
  return false;
   //echo $update_sql;
}

/** 更新表格中指定行的数据，
 * @param <string> $tableName 表格名称
 * @param <array> $data 一维关联数组集
 * @param <string> $where 筛选记录条件
 * @return <boolean> 返回是否成功更新
 */
function updateTable($tableName, $data, $where) {
  $fields='';
  foreach ($data as $k=>$val ) {
    $fields .= $k."='".$val."',";
  }
  if($fields!="") {
    $fields=substr($fields, 0, (strlen($fields)-1) );
    $update_sql = "UPDATE ".$tableName." SET ".$fields.' WHERE '.$where;
    $result = mysqli_query($insightDBLink,$update_sql);
	//echo $update_sql;
	
    return $result;
  }
  //echo $update_sql;
  return false;
  
}

/** 输出货币数据集，可以输出 select 标签中 option 代码
 * @param <string> $outHtml
 * @param <string> $defaultVal
 * @return <mixed> 可以返回二维数组或是 html 代码
 */
function getCurrency($outHtml='Y', $defaultVal='') {
// $sql = "select distinct Currency from tblCountry order by Currency";
  $sql = "select distinct a.CodeValue, b.Description from tblGenericCode a, tblGenericCode b ".
      " where a.CodeType = 'CompCurr' and b.CodeType = 'CurrCode' and b.CodeValue = a.CodeValue ".
      " and a.ActiveFlag=1 and b.ActiveFlag=1 order by  CodeValue";

  $result = getQueryResult($sql,'N');
  // 处理货币的显示
  foreach($result as $k=>$row) {
    $result[$k][1] = $row[0]." - ".$row[1];
  }
  // 输出结果处理
  if($outHtml=='Y') {
    return createOptionHtml($result, $defaultVal);
  }
  return $result;
}

/** 返回支付方式下拉框 */
function getPaymentType($outHtml='Y', $defaultVal='') {
  global $EPI_HOSTNAME,$EPI_USERNAME,$EPI_PASSWORD,$EPI_CONN,$InvHeaderData;
  // 读取器公司ID
  $signed = $_REQUEST['SignedCo'];
  if($signed=='') {
    $signed = $InvHeaderData['SignedCo'];
  }
  // 查询 数据库名称
  $sql1 = "SELECT lpad(CoCode, 3, '0') as dbName FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$signed'";
  $dbName = getOneCell($sql1);
  $EPI_DB_NAME = "BTN".$dbName;
  $EPI_CONN=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
  $resultArr  = [];
  if(mssql_select_db($EPI_DB_NAME, $EPI_CONN)) {
    $sql = "SELECT payment_code,description FROM appymeth ORDER BY payment_code ASC";
    $resultArr = getMsQueryResult($sql);
  }
  // 处理显示结构
  foreach($resultArr as $k=>$row) {
    $resultArr[$k][1] = $row[0]." - ".$row[1];
  }
  // 输出结果处理
  if($outHtml=='Y') {
    return createOptionHtml($resultArr, $defaultVal);
  }
  return $resultArr;
}

/**  读取其它货币与美元的汇率  */
function getCurrencyExchange($currencyFrom, $currencyTo='USD') {
  if($currencyFrom==''){
	$sql ="select CurrencyFrom,CurrencyTo,Rate from tblExchange where CurrencyTo='".$currencyTo."' order by CurrencyFrom ";
  }else{
	$sql ="select CurrencyFrom,CurrencyTo,Rate from tblExchange where CurrencyFrom='".$currencyFrom."' AND CurrencyTo='".$currencyTo."'";
  }
  $resultArr = getQueryResult($sql);
  $RateArr = [];
  foreach($resultArr as $row) {
    $RateArr[$row['CurrencyFrom']]=$row['Rate'];
  }
  return $RateArr;  
}

/** 输出 Vendor 数据
 * @param <string> $outHtml 是否输出 html
 * @param <string> $defaultVal 输出 html 时，selected 的值
 * @return <mixed> 可以返回二维数组或是 html 代码
 */
function getVendorCode($outHtml='Y', $defaultVal='') {
  global $defVendorType,$groupVendor;
  $vendorTypeWhere = '';
  $vendorTypeWhere = " and vendor_type in (select CodeValue from tblGenericCode where CodeType = 'VendorType' and ActiveFlag = 1) ";
  $sql = "select EpicorCode,CoName,vendor_type as VendorType from tblVendor where vendor_status = 'A' ".$vendorTypeWhere.
      " and EpicorCode like 'VN%' order by CoName ";
  $result = mysqli_query($insightDBLink,$sql);

  while($row=mysqli_fetch_row($result)) {
  // 去除带引号和爽引号
    $row[0] = str_replace( ["\"", "\'"], '', $row[0]);
    // 去除换行符和转义html特殊字符
    $search_arr = ["\r\n", "\n", '"', "'"];
    $replace_arr = ['', '', '\\"', "\\'"];
    $row[1] = str_replace($search_arr , $replace_arr, $row[1]);

    $row[1]=$row[1].' ('.$row[0].')';
    $groupVendor['ALL'][] = $row;
    $groupVendor[$row[2]][] = $row;
    // 读取当前的类别
    if( $action=='edit' && $defVendorType!='' && $row[2]==$defVendorType) {
      $row[2]='VendorType="'.$row[2].'"';
      $resultArr[]=$row;
    } elseif($action=='') {
      $row[2]='VendorType="'.$row[2].'"';
      $resultArr[]=$row;
    }
  }
  if($outHtml=='Y' && $resultArr ) {
    return createOptionHtml($resultArr, $defaultVal);
  }
  return $resultArr;
}


/** 构造 Select 中的 option 
 * @param array $optArr; $optArr[0] option的value, $optArr[1] option的描述,
 *        $optArr[2] 更具需要增加的属性值
 * @param string $sel
 * @return string
 */
function createOptionHtml($optArr, $sel='') {
  foreach($optArr as $row) {
    $selected = ($sel==$row[0])?'selected':'';
    if($row[1]=='') { $row[1] = $row[0]; }
    $html.='<option value="'.$row[0].'" '.$row[2].' '.$selected.' title="'.$row[1].'" >'.$row[1].'</option>';
  }
  return $html;
}

function createOptionHtml_1($optArr, $sel='') {
   $html = '<option value="" ></option>';
  foreach($optArr as $row) {
    $selected = ($sel==$row[0])?'selected':'';
    if($row[1]=='') { $row[1] = $row[0]; }
    $html.='<option value="'.$row[0].'" '.$row[2].' '.$selected.' title="'.$row[1].'" >'.$row[1].'</option>';
  }
  return $html;
}

/*
function createOptionHtml_SignedCo($optArr, $sel='') {
   $html = '<option value="" ></option>';
  foreach($optArr as $row) {
    $selected = ($sel==$row[0])?'selected':'';
    if($row[1]=='') { $row[1] = $row[0]; }
    $html.='<option value="'.$row[0].'" '.$row[2].' '.$selected.' title="'.$row[1].'" >'.$row[1].'</option>';
  }
  $html.= '<option value="0" title="Other">Other</option>';
  return $html;
}
*/

/**
 * 通过登录帐号或是用户注册信息返回用户姓名全称
 * @param <mixed> $userData 如果是字符串，则是用户登录帐号，如果是数组，则是用户基本信息
 * @return <string>  返回用户名全称
 */
function getUserFullName($userData) {
// 如果输入的是登录名称，则查询用户基本信息
  if(is_string($userData)) {
    $sql = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName='".$userData."'";
    $userData = getOneRow($sql);
  }
  $fullName = '';
  if($userData['StaffNameLast']!='') {
    $fullName=$userData['StaffNameLast'].", ".$userData['StaffNameFirst'];
  }
  if($userData['StaffNickname']) {
    $fullName .= ", ".$userData['StaffNickname'];
  }
  return $fullName;
}

/** 读取通过日期空件输入的日期  */
function getInputDate($dataName, $setDefault='') {
  $year  = $_POST[$dataName.'_year'];
  $month = $_POST[$dataName.'_month'];
  $day   = $_POST[$dataName.'_day'];
  // 如果需要设置默认值
  if($setDefault=='Y') {
    if($year=='') { $year=date('Y');}
      if($month=='') { $month=date('m');}
      if($day=='') { $day=date('d');}
  }
  if($year=='' || $month == '' || $day=='' ) {
    return NULL;
  }
  return "'".$year."-".$month."-".$day."'";
}

function getInputDate_2($dataName, $setDefault='') {
  $year  = $_POST[$dataName.'_year'];
  $month = $_POST[$dataName.'_month'];
  $day   = $_POST[$dataName.'_day'];
  // 如果需要设置默认值
  if($setDefault=='Y') {
    if($year=='') { $year=date('Y');}
      if($month=='') { $month=date('m');}
      if($day=='') { $day=date('d');}
  }
  if($year=='' || $month == '' || $day=='' ) {
    return "''";
  }
  return "'".$year."-".$month."-".$day."'";
}

/** 读取公司列表
 * @param <string> $htmlOption 输入值是 Y 是则输入 Option html编码， 否则返回二维数组集
 * @param <type> $defaultVal 如果输出 Option html编码时， 可以指定一个默认值
 * @return <type>
 */
function getSignedCompany($htmlOption='', $defaultVal='') {
  $sql = "select ID, CoName from tblRegisteredCo where Active=1 order by CoName asc ";
  $coResult = mysqli_query($insightDBLink,$sql);
  while( $row=mysqli_fetch_row($coResult) ) {
    $dataArr[]=$row;
  }
  //add other option
  $dataArr[] = ["0", "Other"];
  // 如果需要直接输出 option
  if($htmlOption=='Y') {
    return createOptionHtml_1($dataArr, $defaultVal );
  }
  return $dataArr;
}

/** 解析二维数组为 json 对象
 * @param <> $arr_data 二维数组
 */
function dyadicArrayToJson($arr_data) {
  $json = '[';
  foreach( $arr_data as $row ) {
    $jsonrow ='{';
    foreach($row as $k=>$v ) {
      $k = str_replace(["\r\n", "\n", "\""],'',$k);
      $v = str_replace(["\r\n", "\n", "\""],["", "", "\""],$v);
      $jsonrow.= '"'.$k.'":"'.$v.'",';
    }
    // 过滤处理
    $jsonrow = (str_ends_with($jsonrow, ","))?(substr($jsonrow, 0, (strlen($jsonrow)-1))):$jsonrow;
    $jsonrow = $jsonrow.'},';
    $json .= $jsonrow;
  }
  $json = (str_ends_with($json, ','))?(substr($json, 0, (strlen($json)-1))):$json;
  $json = $json.']';
  return $json;
}

/** 一维关联数据返回 json 对象  */
function assocArrayToJson($arr) {
  if(is_array($arr) && count($arr)>0) {
    $jsonCostCat = '';
    foreach($arr as $k=>$v) {
      $v = str_replace("\r\n", '', $v);
      $v = str_replace("\n", '', $v);
      $v = str_replace("\"", '\"', $v);
      $jsonCostCat.='"'.$k.'":"'.$v.'",';
    }
    // 返回 json 字符串
    return '{'.substr($jsonCostCat, 0, -1).'}';
  }
  return '';
}

// 读取 EventLog 类型
function getLogDocType($htmlOption='') {
  /* edit fung */
  //$sql = "select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventLogCI' and  ActiveFlag=1 order by Description";
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventISHdr' and  ActiveFlag=1 order by Sequence";
  /* edit fung end*/
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}

/* edit fung */
// 读取 EventISLin 类型
function getISLin($htmlOption='') {
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventISLin' and  ActiveFlag=1 order by Description";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}
/* edit fung end*/

/**
 * 格式化数字或是货币
 * @param <type> $num
 * @param <type> $len
 * @param <type> $currency
 */
function formatNumber($num, $len='4', $currency=0){
  if(strlen($num)==0) {
    return '';
  }
    $num_arr = explode('.', $num);
  if( strlen($num_arr[1])<$len ) {
    $num_arr[1] = $num_arr[1].str_repeat('0', $len-(strlen($num_arr[1])) );
  } else {
    $num_arr[1] = substr($num_arr[1], 0, $len);
  }
  // 如果是需要货币格式
  if($currency==1){
    $num_arr[0] = number_format($num_arr[0], 0, '.', ',');
  }
  return $num_arr[0].'.'.$num_arr[1];
  
}

/**
 * 配合页面Js生成 tr 的ID， 算法与js算法一致
 */
function getTableRowId(){
  // (new Date()).getTime()+""+Math.ceil(Math.random()*100);
  return 'row_'.time().rand(10000, 99999);
}

/**
 * 读取 mssql 中的 Paytocode
 */
function getPayToCode(){
  global $EPI_HOSTNAME,$EPI_USERNAME,$EPI_PASSWORD,$EPI_CONN;
  $vendor = $_REQUEST['VendorCode'];
  $signed = $_REQUEST['SignedCo'];
  
  $poNum = $_REQUEST['SignedCo'];
  $poNum = intval(substr($poNum, -6));
  // 查询 数据库名称
  $sql1 = "SELECT lpad(CoCode, 3, '0') as dbName FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$signed'";
  $dbName = getOneCell($sql1);
  $EPI_DB_NAME = "BTN".$dbName;
  $EPI_CONN=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
  $resultArr  = [];
  if(mssql_select_db($EPI_DB_NAME, $EPI_CONN)) {
    $sql = "SELECT pay_to_code as PayToCode FROM apmaster_all WHERE vendor_code='".$vendor."' and pay_to_code!=''";
    $resultArr = getMsQueryResult($sql,'Y');
  }
  return $resultArr;
}
// 读取状态列表
function getInvoiceStatus() {
  $sql ="SELECT s.Sequence,s.CodeValue as Button,s.Description as Status, r.CodeValue as Role, r.Description as RoleName ".
    "FROM tblGenericCode as s left join  tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='ISStatus' and r.CodeCat='Role' ".
    "WHERE s.CodeType='ISStatus' AND s.CodeCat='Status' ORDER BY s.Sequence ASC";    
  $StatusArr = getQueryResult($sql);
  return $StatusArr;
}

function getCreditNoteStatus() {
  $sql ="SELECT Description FROM tblGenericCode 
	WHERE CodeType = 'CNStatus' AND CodeCat = 'Status' Order By Sequence AND ActiveFlag = 1";    
  $StatusArr = getQueryResult($sql);
  return $StatusArr;
}

function getNextISSequence($currentISSequence) {
  $sql ="SELECT Sequence FROM tblGenericCode  WHERE CodeType = 'ISStatus' AND CodeCat = 'Status' AND ActiveFlag = 1 ".
		"AND Sequence > ".$currentISSequence." ORDER BY Sequence ASC LIMIT 1;";    
  $NextISSequence = getOneCell($sql);
  if($NextISSequence ==''){
	$NextISSequence = $currentISSequence;
  }
  return $NextISSequence;
}

function getPerviousISSequence($currentISSequence) {
  $sql ="SELECT Sequence FROM tblGenericCode  WHERE CodeType = 'ISStatus' AND CodeCat = 'Status' AND ActiveFlag = 1 ".
		"AND Sequence < ".$currentISSequence." ORDER BY Sequence DESC LIMIT 1;";    
  $PerviousISSequence = getOneCell($sql);
  if($PerviousISSequence ==''){
	$PerviousISSequence = $currentISSequence;
  }
  return $PerviousISSequence;
}

/** 读取用户角色信息
 * @global <string> $PHP_AUTH_USER 当前登录账号
 * @param <string> $repeat 是否允许重复角色出现
 * @return <array> 用户信息
 */
function getPaymentRole($noRepeat='Y') {
  global $PHP_AUTH_USER;
  //$sql = "SELECT Sequence,CodeValue as Role, Description FROM tblGenericCode as g, tblStaffGps as s ".
  $sql = "SELECT Sequence,CodeValue, Description as Role FROM tblGenericCode as g, tblStaffGps as s ".
    "WHERE CodeType='ISStatus' AND CodeCat='Role' and s.LoginName='".$PHP_AUTH_USER."' and s.GroupID=g.CodeValue ORDER BY g.Sequence";
  $RoleArr = getQueryResult($sql);
  if($noRepeat=='Y') {
    // 去除重复角色
    $roleList = [];
    foreach($RoleArr as $k=>$row ){
      $r = $row['Role'];
	  //$r = $row['Description'];	  
      if(in_array($r, $roleList)){
        unset ($RoleArr[$k]);
      } else {
        array_push($roleList, $r);
      }
    }
  }
  return $RoleArr;
}

// 读取用户组别信息
function getAppUserGroup() {
  $id = intval($_REQUEST['id']);
  $Role = '';
  if($id>0){
    // 读取记录当前的流程, 然后查询用户组信息
    //$sql="SELECT CodeValue FROM tblGenericCode AS g, tblISPayment AS p WHERE g.CodeType='ISStatus' ".
    //"AND g.CodeCat='Role' AND g.ActiveFlag=1 AND p.CurrentStep=g.Sequence AND p.InvoiceID=".$id;	 
	$sql="SELECT CodeValue FROM tblGenericCode AS g, tblISInvoice AS p WHERE g.CodeType='ISStatus' ".
      "AND g.CodeCat='Role' AND g.ActiveFlag=1 AND p.InvCurrentStep=g.Sequence AND p.ID=".$id;
    $Role = getOneCell($sql);
  } else {
    // 那么此时属于新增过程, 则查询新增用户组
    $sql="SELECT CodeValue FROM tblGenericCode WHERE CodeType='ISStatus' AND CodeCat='Role' AND Sequence=1 And ActiveFlag=1";
    $Role = getOneCell($sql);
  }
  return $Role;
}

function getAppUser() {
  global $PHP_AUTH_USER;
  $id = intval($_REQUEST['id']);
  if($id>0){
    // 读取记录当前的流程, 然后查询用户组信息
	/*
	$sql="SELECT LoginName FROM `tblStaffGps` WHERE ".
		 "((`Region` IN (SELECT DISTINCT Region FROM `tblStaffGps` WHERE GroupID like 'IS%' AND LoginName = (SELECT CreateUser FROM tblGenericCode AS g, tblISInvoice AS p WHERE g.CodeType='ISStatus' AND g.CodeCat='Role' AND g.ActiveFlag=1 AND g.CodeValue='ISC' AND p.ID=".$id.")) ".
		 "AND `GroupID` IN (SELECT DISTINCT CodeValue FROM `tblGenericCode` WHERE (CodeType = 'ISStatus' OR CodeType = 'CNStatus') AND CodeCat ='Role' AND ActiveFlag=1))) AND LoginName = '".$PHP_AUTH_USER."'";
		 //"OR `GroupID` IN (SELECT DISTINCT CodeValue FROM `tblGenericCode` WHERE (CodeType = 'CNStatus') AND CodeCat ='Role' AND ActiveFlag=1)) AND LoginName = '".$PHP_AUTH_USER."'";
	*/
	$sql="SELECT DISTINCT(CodeValue), ActionUser FROM tblPCActFlow as p, tblGenericCode as g WHERE p.Role = g.Description ".
		 "AND g.CodeType = 'ISStatus' AND g.CodeCat = 'Role' AND p.LevelInd = 'IS' AND p.ReferenceID = '$id' AND p.ActionUser != ''";
		 
	$Data = getQueryResult($sql);

	foreach ($Data as $k=>$row) {	
		$sql1="SELECT LoginName FROM `tblStaffGps` WHERE GroupID = '$row[CodeValue]' AND Region IN ( SELECT Region
FROM tblStaffGps WHERE GroupID = '$row[CodeValue]' AND LoginName = '$row[ActionUser]')";

		$UserList = getQueryResult($sql1);
		foreach ($UserList as $k=>$row) {
			$LoginName[] = $row[LoginName];
			echo $row[LoginName]." ";
			}
	}
	$resultfound = in_array($PHP_AUTH_USER, $LoginName);

  } else {
    // 那么此时属于新增过程, 则查询新增用户组
    $sql="SELECT LoginName  FROM `tblStaffGps` WHERE GroupID IN (SELECT CodeValue FROM tblGenericCode WHERE CodeType='ISStatus' AND CodeCat='Role' AND Sequence=1 And ActiveFlag=1) AND LoginName = '".$PHP_AUTH_USER."'";
	$result=mysqli_query($insightDBLink,$sql);
	$resultfound = mysqli_num_rows($result);
  }
	
		
	if(!$resultfound){		
		echo "<font face='Arial'>";	
		echo "<p><font color=red>Error!</font>You are not allowed to access this page.</p>";
		echo "</font>";
		exit();
	}
}

/**
 * 在跟目录下保存日志
 * @param <type> $str 日志内容
 */
function myLog($str) {
  $log_path = realpath('.').'/'.date('Ymd').'.log';
  $f = fopen($log_path, 'a');
  $str = date('H:i:s ').$str."\n";
  fwrite($f, $str);
  fclose($f);
}

/**
 * 插入tblPCActFlow
 *
 */
function InsertPCActFlow($InvID,$uid)
{
  $SQL = "SELECT s.Sequence,s.CodeValue as Button,s.Description as Status, r.CodeValue as Role, r.Description as RoleName ".
         "FROM tblGenericCode as s left join tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='ISStatus' and r.CodeCat='Role'".
         " WHERE s.CodeType='ISStatus' AND s.CodeCat='Status' ORDER BY s.Sequence ASC";
  
  $res = getQueryResult($SQL);
  $len = count($res);

  for($seq=0;$seq<$len;$seq++)
  {
    $SQL ="INSERT INTO tblPCActFlow SET ";
    $SQL.="LevelInd='IS',";
    $SQL.="ReferenceID=".$InvID.",";
    $SQL.="Sequence=".$res[$seq]['Sequence'].",";
    
    $SQL.="Role='".$res[$seq]['RoleName']."',";
    $SQL.="StatusName='".$res[$seq]['Status']."',";
    if($seq == 0)
    {
      $SQL.="ActionUser='$uid'";
    }
    else
    {
      $SQL.="ActionUser=''";
    }

    mysqli_query($insightDBLink,$SQL);
  }
}
/*
function InsertPCActFlow($InvID,$uid)
{
  $SQL = "SELECT s.Sequence,s.CodeValue as Button,s.Description as Status, r.CodeValue as Role, r.Description as RoleName ".
         "FROM tblGenericCode as s left join tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='ISStatus' and r.CodeCat='Role'".
         " WHERE s.CodeType='ISStatus' AND s.CodeCat='Status' ORDER BY s.Sequence ASC";
  
  $res = getQueryResult($SQL);
  $len = count($res);

  for($seq=0;$seq<$len;$seq++)
  {
    $SQL ="INSERT INTO tblPCActFlow SET ";
    $SQL.="LevelInd='IS',";
    $SQL.="ReferenceID=".$InvID.",";
    $SQL.="Sequence=".($seq+1).",";
    
    $SQL.="Role='".$res[$seq]['RoleName']."',";
    $SQL.="StatusName='".$res[$seq]['Status']."',";
    if($seq == 0)
    {
      $SQL.="ActionUser='$uid'";
    }
    else
    {
      $SQL.="ActionUser=''";
    }

    mysqli_query($insightDBLink,$SQL);
  }
}
*/

function getInvStatusFromInvLines($inv_id) {
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeCat = 'Status' AND CodeType = 'ISStatus' AND Sequence = (
		SELECT MIN(CurrentStep) FROM tblISInvLine WHERE InvoiceID = $inv_id AND (LineStatus IS NULL OR (LineStatus != 'Disputed' AND LineStatus != 'Cancelled')))";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$inv_status = mysql_result($query, 0);
		return $inv_status;
	} else {
		return false;
	}
}

function getInvIdFromInvLineId($inv_line_id) {
	$sql = "SELECT InvoiceID FROM tblISInvLine WHERE ID = $inv_line_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$inv_id = mysql_result($query, 0);
		return $inv_id;
	} else {
		return false;
	}
}

function getInvCurrentStepFromInvoice($inv_id) {
	$sql = "SELECT InvCurrentStep FROM tblISInvoice WHERE ID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		$inv_current_step = mysql_result($query, 0);
		return $inv_current_step;
	} else {
		return false;
	}
}

function updateInvoiceStatus($inv_line_id, $inv_status_org,$action, $inv_current_step_org) { 
	$inv_id = getInvIdFromInvLineId($inv_line_id);
	if (!$inv_id) return false;
	
	$inv_status = updateInvStatusByInvId($inv_id, $inv_status_org, $action, $inv_current_step_org);
	if ($inv_status) {
		return $inv_status;
	} else {
		return "Save";
	}
}

function updateInvStatusByInvId($inv_id, $inv_status_org, $action, $inv_current_step_org) {
	global $PHP_AUTH_USER;
	$inv_current_step = 0;
	//min(CurrentStep) from tblISInv of the IS where Status is not “Cancelled” or “Disputed”
	$sql1 = "SELECT MIN(CurrentStep) FROM tblISInvLine WHERE InvoiceID = '".$inv_id."' AND (LineStatus IS NULL OR (LineStatus != 'Disputed' AND LineStatus != 'Cancelled' AND LineStatus != 'Rejected'))";
	$query1 = mysqli_query($insightDBLink,$sql1);
	if ($query1) {
		$inv_current_step = mysql_result($query1, 0);
	}
	
	//max(Sequence) from tblPCActFlow of the IS
	$sql2 = "SELECT MAX(Sequence) FROM tblPCActFlow WHERE LevelInd ='IS' AND ReferenceID = '".$inv_id."' ";
	$query2 = mysqli_query($insightDBLink,$sql2);
	if ($query2) {
		$max_sequence = mysql_result($query2, 0);
	}
	
	//If InvCurrentStep = 0 or = max(Sequence) from tblPCActFlow of the IS
	if ($inv_current_step == 0 || $inv_current_step == $max_sequence){
		
		$sql3 = "SELECT MIN(CurrentStep) FROM tblISInvLine WHERE InvoiceID = '".$inv_id."' AND (LineStatus IS NULL OR LineStatus != 'Cancelled' OR LineStatus != 'Rejected')";
		$query3 = mysqli_query($insightDBLink,$sql3);
		if ($query3) {
			$inv_current_step = mysql_result($query3, 0);
		}
		
		if($inv_current_step == 0){
			$sql4 = "SELECT LineStatus FROM tblISInvLine WHERE InvoiceID = '".$inv_id."' AND (LineStatus = 'Rejected')";
			$query4 = mysqli_query($insightDBLink,$sql4);
			$resultfound = mysqli_num_rows($query4);
			if($resultfound){
				$inv_status = "Rejected";
			}else{
				$inv_status = "Cancelled";
			}
		}elseif($inv_current_step == $max_sequence){
			$inv_status = "Processed";
		}else{
			$inv_status = "Disputed";
		}		
		
	} else {
		$inv_status = getInvStatusFromInvLines($inv_id);	
	}
	
	if (!$inv_status) return false;
	
	if($inv_status == "Rejected" || $inv_status == "Cancelled"){
		$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep ='0' WHERE ID='".$inv_id."'";
	} else if($inv_status == "Disputed"){
		$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep ='".$inv_current_step."' WHERE ID='".$inv_id."'";
	} else {
		$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep =(SELECT Sequence FROM tblGenericCode WHERE CodeCat = 'Status' AND CodeType = 'ISStatus' AND Description ='".$inv_status."') WHERE ID='".$inv_id."'";
	}
	/*
	if($inv_status == "Rejected" || $inv_status == "Cancelled"){
		$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep ='0' WHERE ID='".$inv_id."'";
	} else {
		$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep =(SELECT Sequence FROM tblGenericCode WHERE CodeCat = 'Status' AND CodeType = 'ISStatus' AND Description ='".$inv_status."') WHERE ID='".$inv_id."'";
	}
	*/
	//$sql = "UPDATE tblISInvoice SET InvoiceStatus='".$inv_status."', InvCurrentStep =(SELECT Sequence FROM tblGenericCode WHERE CodeCat = 'Status' AND CodeType = 'ISStatus' AND Description ='".$inv_status."') WHERE ID='".$inv_id."'";
	$query = mysqli_query($insightDBLink,$sql);
	
	echo $query;
	if ($query) {
		if ($inv_current_step_org != $inv_current_step){
			createStatusChangeEventLog($inv_id, $inv_status_org, $inv_status, $action);
			//***send email to processor of the "current step"
			sendEmailStatusChange($inv_id, $PHP_AUTH_USER);
		}		
		return $inv_status; 
	} else {
		return false;
	}

}

function createStatusChangeEventLog($evl_ref_id, $inv_status_org, $inv_status, $action){
	global $PHP_AUTH_USER;
	$RoleData = getPaymentRole();
	$role = $RoleData[0]['Role'];
	$Description = "status changed from ".$inv_status_org." to ".$inv_status." by ".$role;

	$eventSql = "INSERT INTO tblPCEventLog SET LevelInd='ISInv', ReferenceID='".$evl_ref_id."', ".
		  "LogDate='".date('Y-m-d H:i:s')."', LogUser='".$PHP_AUTH_USER."', DocType='STATUS', ".
		  "Action='".$action."', Description='".$Description."' ";
	mysqli_query($insightDBLink,$eventSql);

}

function checkInvoiceNo($vendcode, $inv_no){
	$pure_inv_n = $inv_no;
	$sql1 = "SELECT * FROM tblVendor where EpicorCode = '".$vendcode."' OR GroupID = (Select GroupID FROM tblVendor where EpicorCode = '".$vendcode."')";
	$sql2 = "SELECT * FROM tblISOldInvoice where VendorCode ='".$vendcode."' AND (InvoiceNum='".$inv_no."' OR NormalizedInvoiceNum='".$pure_inv_no."')";
	$sql3 = "SELECT * FROM tblISInvoice where VendorCode ='".$vendcode."' AND (InvoiceNum='".$inv_no."' OR NormalizedInvoiceNum='".$pure_inv_no."')";
	if(mysqli_num_rows(mysqli_query($insightDBLink,$sql3))){
		// Code inside
		echo "NO result for SQL3";
	} 
	
}

function getTeamMembers($login_name, $group_id) {
	$sql = "SELECT LoginName FROM tblStaffGps WHERE GroupID = '$group_id' AND Region = (
		SELECT Region FROM tblStaffGps WHERE GroupID = '$group_id' AND LoginName = '$login_name')";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$members[] = $value["LoginName"];	
		}
		return $members;
	} else {
		return false;
	}
}

function findRoleByDesc($desc, $field, $status) {
	// $field = "CodeValue" for role code, 
	// $field = "Sequence" for current step
	// $status = "ISStatus" or "CNStatus"

	$sql = "SELECT $field FROM tblGenericCode WHERE CodeType = '$status' AND CodeCat = 'Role' AND Description = '$desc'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$vals[] = $value[$field]; 
		}
		return $vals;
	} else {
		return false;
	}
}


function ISID($value) {
	return "IS".sprintf("%08d", $value);
}

function calPaidOrPaymentAmount($id, $type, $lvl="h") {
	// total paid amount or total payment amount
	// $type = "Paid" or "Payment", $lvl = "h":header (default) or "d":detail
	if (($type!="Paid" && $type!="Payment") || ($lvl!="h" && $lvl!="d")) return false;
	$str_lvl = ($lvl=="h") ? "InvoiceID" : "ID";
	
	// calculation for invoice
	$sql = "SELECT SUM(m.Amount) 
		FROM tblISInvLine l LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID LEFT JOIN tblISVoucher v ON m.VoucherID = v.ID	
		WHERE l.$str_lvl = $id AND l.RecordType = 'Charge' AND ";
	$sql .= ($type=="Paid") ? "v.DisbursementID > 0" : "(v.DisbursementID IS NULL OR v.DisbursementID = 0)"; 
	$ch_item_amt = getOneCell($sql); // chargeable item paid or payment amount
	
	// calculation for credit note
	$sql = "SELECT SUM(m.Amount) 
		FROM tblISInvLine l LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID 
		WHERE l.$str_lvl = $id AND l.RecordType = 'CN' AND m.VoucherID > 0";
	$cn_item_amt = getOneCell($sql); // credit note item paid amount
	if ($type=="Payment") {
		$sql = "SELECT SUM(InvAmount) FROM tblISInvLine	WHERE $str_lvl = $id AND RecordType = 'CN'";
		$charge_amt = getOneCell($sql);
		$cn_item_amt = $charge_amt - $cn_item_amt;
	}
	
	$sum_amt = $ch_item_amt + $cn_item_amt;
	return $sum_amt;
}

function calCNOffsetAmount($inv_id) {
	// total cn offset amount		
	$sql = "SELECT SUM(Amount) FROM tblISMatchCI 
		WHERE OriginalInvoiceID = $inv_id AND (CostItemID IS NULL OR CostItemID = 0)";
	return getOneCell($sql);	
}

function calTotalInvAmount($inv_id) {
	// total invoice amount
	$sql = "SELECT SUM(InvAmount) FROM tblISInvLine WHERE InvoiceID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);		
	} else {
		return false;
	}
}

function calWithholdAmount($inv_id) {
	// total withhold amount
    $amt_invoice 	= calTotalInvAmount($inv_id);
    $amt_paid 		= calPaidOrPaymentAmount($inv_id, "Paid");
    $amt_payment 	= calPaidOrPaymentAmount($inv_id, "Payment");
	
	return $amt_invoice - $amt_paid - $amt_payment;
}

function calInvLineWithholdAmount($inv_id) {
	// InvLine withhold amount
    $amt_invoice 	= calInvAmount($inv_id);
    $amt_paid 		= calPaidOrPaymentAmount($inv_id, "Paid", "d");
    $amt_payment 	= calPaidOrPaymentAmount($inv_id, "Payment", "d");
	
	return $amt_invoice - $amt_paid - $amt_payment;
}

function calInvAmount($inv_id) {
	// InvLine invoice amount
	$sql = "SELECT InvAmount FROM tblISInvLine WHERE ID = $inv_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);		
	} else {
		return false;
	}
}

function findSignedCoName($signed_co) {
	$sql = "SELECT CASE WHEN Branch IS NULL THEN CoName ELSE CONCAT(CoName, ' - ', Branch) END AS CoName  
		FROM tblRegisteredCo WHERE ID = $signed_co"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function findEpicorCompanyCode($signed_co) {
	$sql = "SELECT LPAD(CoCode, 3, 0) FROM tblCo_Entities WHERE SignedCo = ".$signed_co;
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

function findISCurrentStepName($ref_id, $inv_current_step) {
	if (!$ref_id || !$inv_current_step) return false;
	
	$sql = "SELECT StatusName FROM tblPCActFlow
		WHERE LevelInd = 'IS' AND Sequence = $inv_current_step AND ReferenceID = $ref_id"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysql_result($query, 0);
	} else {
		return false;
	}
}

// should call this function after the current step is updated 
function sendEmailStatusChange($inv_id, $user) { 
	global $server_path;

	// prepare data
	$inv_id_long = ISID($inv_id);
	$inv_header = getInvoiceHeader($inv_id);
	$inv_header["Role"] = getActFlow($inv_id, "is");

	// recipient
	$to_id = $inv_header["Role"][$inv_header["InvCurrentStep"]];
	$to_emails = getRecipientEmails($to_id);
	$cc_emails = getRecipientEmails($user);	
	
	// subject
	$subject = "Invoice Settlement : $inv_id_long";

	// content message
	$message = "Invoice Settlement ".$inv_id_long." has been updated by ".getUserFullName($user).".\r\n\n";	
	$message .= "Status changed to ".findISCurrentStepName($inv_id, $inv_header["InvCurrentStep"]).".\r\n\n";	
	$message .= "Creator :  ".getUserFullName($inv_header["Role"]["1"])."\r\n\n";
	$message .= "Functional Verifier :  ".getUserFullName($inv_header["Role"]["2"])."\r\n\n";
	$message .= "Payment Processor :  ".getUserFullName($inv_header["Role"]["10"])."\r\n\n";
	$message .= "Voucher Processor :  ".getUserFullName($inv_header["Role"]["11"])."\r\n\n";
	$message .= "Record Creation Date :  ".date("d-M-Y", strtotime($inv_header["CreateDate"]))."\r\n\n";
	$message .= "Signed Company :  ".findSignedCoName($inv_header["SignedCo"])."\r\n\n";
	$message .= "Vendor Name :  ".findVendorName($inv_header["VendorCode"])."\r\n\n";
	$message .= "Invoice Amount (Local Curr) :  ".$inv_header["Currency"]." ";
	$message .= ($inv_header["Currency"]=="JPY"||$inv_header["Currency"]=="KRW")?number_format($inv_header["InvoiceAmount"],0):number_format($inv_header["InvoiceAmount"],2);
	$message .= "\r\n\n";
	$message .= "Your request has been routed to ".getUserFullName($to_id).".\r\n\n";
	$message .= "Please click below for request $inv_id_long details.\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .="Please Note: If clicking on the URL does not work,\r\n\n";
	$message .="please copy and paste the entire URL in your browser window\r\n\n";
	$message .="************************************************************\r\n\n";
	$message .= "$server_path".preg_replace('/.*htdocs/','',getcwd())."/payment.php?id=".$inv_id;
	
	sendEmail($to_emails, $subject, $message, $cc_emails);
}

function getInvoiceHeader($inv_id) {
	if (!$inv_id) return false;
	
	$sql = "SELECT * FROM tblISInvoice WHERE ID = $inv_id"; 
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		return mysqli_fetch_array($query);
	} else {
		return false;
	}		
}

function getActFlow($id, $type) {
	if ($type=="pr") {
		$level_ind = "PRReq";
	} elseif ($type=="is") {
		$level_ind = "IS";
	} else 
		return false;
	
	$sql = "SELECT Sequence, ActionUser FROM tblPCActFlow WHERE LevelInd = '$level_ind' AND ReferenceID = $id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$act_flow[$value["Sequence"]] = $value["ActionUser"];
		}
		return $act_flow;
	} else {
		return false;
	}
}

function getRecipientEmails($recipient_ids) {
	$str_ids = is_array($recipient_ids) ? "'".implode("','", $recipient_ids)."'" : "'$recipient_ids'";

	$sql = "SELECT Email FROM tblStaffInfo WHERE LoginName IN ($str_ids)";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) { 
			$recipient[] = $value["Email"];
		} 
		return $recipient;
	} else {
		return false;
	}
}

function findVendorName($vendor_code) {
	$sql = "SELECT CoName FROM tblVendor WHERE EpicorCode <> '' AND EpicorCode = '$vendor_code'";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$full_name = $value["CoName"];
		} 
		return $full_name;
	} else {
		return false;
	}			
}

function sendEmail($recipient, $subject, $message, $cc, $attachment=null) { 
	// require phpInc/config.inc.php
	global $webhynet_email;
	global $intranet_naming;
	global $ATTACH_SAVE_URL;

	$title_fr = "$intranet_naming System";
	$title_to = $recipient;
	$title_to[count($title_to)-1] = implode(", ", $title_to); 
	
	if ($attachment) {
		// no cc when sending with attachment
		foreach ($recipient as $to) {
			// $sent = sendMIMEMail("wkyeung@hotmail.com", "wkyeung@pccwglobal.com", "subject", "message", "file/100604_1828.txt", "100604_1828.txt");		
			$sent = sendMIMEMail($webhynet_email, $to, $subject, $message, $ATTACH_SAVE_URL."/".$attachment, $attachment);
		}
	} else {
		$sent = smtp_mailcc($recipient, $title_to, $subject, $message, $webhynet_email, $title_fr, $cc);
	}
	if ($sent) return true;
}

function copyISFileToPR($inv_id, $pr_id) {
	$dir_is = "file/";
	$dir_pr = "../../Fin/online_cost/PR/uploadDoc/".PRID($pr_id)."/";
	if (MakeDirectory($dir_pr, 0777)) {
		$sql = "SELECT Attachment FROM tblPCEventLog WHERE LevelInd = 'ISInv' AND ReferenceID = $inv_id AND DocType = 'INVOICE'";
		$query = mysqli_query($insightDBLink,$sql);
		while ($row = mysqli_fetch_array($query)) {
			copy($dir_is.$row["Attachment"], $dir_pr.$row["Attachment"]);
		}
		return true;
	} else {
		return false;
	}
}

function findISEventLogDocTypeDesc($doc_type) {
	$sql = "SELECT Description FROM tblGenericCode 
		WHERE CodeType = 'DocType' AND CodeValue = '$doc_type' AND CodeCat = 'EventISHdr'";
	return getOneCell($sql);
}

function findAttachmentName($log_id) {
	$sql = "SELECT Attachment FROM tblPCEventLog WHERE ID = $log_id";
	return getOneCell($sql);
}


<?php 
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($insight_phpInc_path . "/auth.inc.php");
// 导入公共函数
include_once 'functions.php';

$UploadFileDir = '';

$fileIndex = $_POST['FileIndex'];

if($_FILES['Filedata']){
  // 如果上传了非英文文件名的文件,则使用序列作为文件名
  if(preg_match("/[^\w\.\-\ ]/i",$_FILES['Filedata']['name'])) {
    $ext = '';
    if(strrpos($_FILES['Filedata']['name'], '.')>0){
      $ext = '.'.substr($_FILES['Filedata']['name'], (strrpos($_FILES['Filedata']['name'], '.')+1) );
    }
    $_FILES['Filedata']['name'] = date('ymd').'_'.rand(1000, 9999).$ext;
  }
  $year = date("Y");
  $filepath = realpath('.').'/file/';
  $yearpath = $year;
  if (!file_exists($filepath.$yearpath)) {
	mkdir($filepath.$yearpath, 0777);
  }  
  
  $month = date("m");
  $monthpath = $yearpath.'/'.$month;
  if (!file_exists($filepath.$monthpath)) {
	mkdir($filepath.$monthpath, 0777);
  } 
  
  // 生成新的文件名称
  //$UploadFilePath = realpath('.').'/file/'.$_FILES['Filedata']['name'];
  $FileNamePath = $monthpath.'/';
  $UploadFilePath = $filepath.$monthpath.'/'.$_FILES['Filedata']['name'];  
  //$UploadFilePath = $filepath.$UploadFilePath;
  if(is_file($UploadFilePath)){
    $UploadFilePath = createNewName($UploadFilePath);
  }
  // 上传文件
  if(move_uploaded_file($_FILES['Filedata']['tmp_name'], $UploadFilePath)) {
    $FileName = substr($UploadFilePath, (strrpos($UploadFilePath, '/')+1) );
	//$FileNamePath = substr($UploadFilePath, (strrchr($UploadFilePath, "/file/")+5) );
    // 加入到数据库
    $fileSql = "INSERT INTO tblPCEventLog (ID,LevelInd,ReferenceID,LogDate,LogUser,DocType,Description,Attachment) ".
      "VALUES(NULL,'','0','".date('Y-m-d H:i:s')."','','','','".$FileNamePath.$FileName."')";
    if(mysqli_query($insightDBLink,$fileSql)){
      $id = mysqli_insert_id($insightDBLink);
      $result_json = '{"Result":"OK","FileName":"'.$FileName.'","FileIndex":"'.$fileIndex.'","ID":"'.$id.'"}';
      echo $result_json;
      // myLog($result_json);
      die();
    }
  }
  echo '{"Result":"FAIL","FileName":"'.$FileName.'","FileIndex":"'.$fileIndex.'"}';
}

// 生成新的上传文件名称
function createNewName($path) {
  $new_path = '';
  $index = 1;
  while (true) {
    $pos = strrpos($path,'.');
    $new_path = substr($path, 0, $pos).$index.substr($path, $pos);
    if( !is_file($new_path) ) {
      break;
    }
    $index++;
  }
  return $new_path;
}


<?php 
include_once(getenv("INSIGHT_CONFIG"));

$act = $_GET["act"] ?? $_POST["act"] ?? "";
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ($_FILES ['userfile']['name']);
else
	$userfile_name = "";
$atchName = $_GET["atchName"] ?? $_POST["atchName"] ?? "";
$pathName = $_GET["pathName"] ?? $_POST["pathName"] ?? "";
$indexValue = $_GET["indexValue"] ?? $_POST["indexValue"] ?? "";
?>
<html>
<head>
<?php 
$maxFilenameLength = 190;
if ($act && $act == 'upload') {
	if ($userfile_name) {
//		if (preg_match("/[^\w\.\-\ ]/i", $userfile_name)) {
//			$ext = '';
//			if(strrpos($userfile_name, '.') > 0)
//				$ext = '.'.substr($userfile_name, (strrpos($userfile_name, '.') + 1));
//			$userfile_name = date('ymd').'_'.rand(1000, 9999).$ext;
//		}
		$path_info = pathinfo($userfile_name);
		$file_ext = isset($path_info['extension']) ? '.' . $path_info['extension'] : '';
		if ( strlen($userfile_name) >= $maxFilenameLength ) {
			$name = $path_info['filename']; // "this-is-a-very-long-filename..."
			$allowedNameLength = $maxFilenameLength - strlen($file_ext);
			if (mb_strlen($name) > $allowedNameLength) {
				// Hard cut
				$name = mb_substr($name, 0, $allowedNameLength);
			}
			// Recombine them
			$userfile_name = $name . $file_ext;
		}
		$year = date("Y");
		$filepath = '/inv_sttl_file/';
		$yearpath = $year;
		if (!file_exists($filepath.$yearpath))
			mkdir($filepath.$yearpath, 0777);
		$month = date("m");
		$monthpath = $yearpath.'/'.$month;
		if (!file_exists($filepath.$monthpath))
			mkdir($filepath.$monthpath, 0777);
//		$userfile_name = trim($userfile_name);
		$filename_without_ext = basename($userfile_name, ".$file_ext");
		$newfilename = str_replace($filename_without_ext, MD5(microtime()), $userfile_name) . $file_ext;
		$FileNamePath = $monthpath.'/';
//		$UploadFilePath = $filepath.$monthpath.'/'.$userfile_name;
		$UploadFilePath = $filepath.$monthpath.'/'.$newfilename;
		if (is_file($UploadFilePath))
			$UploadFilePath = createNewName($UploadFilePath);
		if (!move_uploaded_file($_FILES['userfile']['tmp_name'], "$UploadFilePath"))
			echo "Move file error";
		else {
//			$FileName = substr($UploadFilePath, (strrpos($UploadFilePath, '/') + 1));
//			$fileSql = "INSERT INTO tblPCEventLog (ID,LevelInd,ReferenceID,LogDate,LogUser,DocType,Description,Attachment) VALUES(NULL,'','0',NOW(),'','','','".$FileNamePath.$FileName."')";
			$fileSql = "INSERT INTO tblPCEventLog (ID,LevelInd,ReferenceID,LogDate,LogUser,DocType,Description,Attachment,Original_file) VALUES(NULL,'','0',NOW(),'','','',?,?)";
//			if (mysqli_query($insightDBLink,$fileSql)) {
			if ($stmt = mysqli_prepare($insightDBLink, $fileSql)) {
				$fullPath = $FileNamePath.$newfilename;
				mysqli_stmt_bind_param($stmt, "ss", $userfile_name, $fullPath);
				if (mysqli_stmt_execute($stmt)) {
					$id = mysqli_insert_id($insightDBLink);
//					echo "<script>opener.document.getElementById ('".$pathName.$indexValue."').innerHTML = '<ul><li class=\"swf_list_left\" title=\"$UploadFilePath\">$FileName</li></ul>';opener.document.getElementById ('".$atchName.$indexValue."').value = $id;window.close();</script>";
					$js_userfile_name = addslashes($userfile_name);
					echo "<script>opener.document.getElementById ('".$pathName.$indexValue."').innerHTML = '<ul><li class=\"swf_list_left\" title=\"$UploadFilePath\">$js_userfile_name</li></ul>';opener.document.getElementById ('".$atchName.$indexValue."').value = $id;window.close();</script>";
				}
				else
					echo "DB tblPCEventLog error: " . mysqli_stmt_error($stmt);
			}
			else
				echo "DB tblPCEventLog error";
		}
	}
}

function createNewName($path) {
	$new_path = '';
	$index = 1;
	while (true) {
		$pos = strrpos($path,'.');
		$new_path = substr($path, 0, $pos).$index.substr($path, $pos);
		if( !is_file($new_path) )
			break;
		$index++;
	}
	return $new_path;
}
?>
</head>
<body>
<script>
function upload() {
	this.InputForm.act.value = 'upload';
	this.InputForm.submit();
}
</script>
<form Enctype="multipart/form-data" action='file_upload.php?atchName=<?php echo $_GET["atchName"] ?>&pathName=<?php echo $_GET["pathName"] ?>&indexValue=<?php echo $_GET["indexValue"] ?>' method='post' name='InputForm'>
<input type=hidden name='act'>
<input type=hidden name='atchName' value='<?php echo $_GET["atchName"] ?>'>
<input type=hidden name='pathName' value='<?php echo $_GET["pathName"] ?>'>
<input type=hidden name='indexValue' value='<?php echo $_GET["indexValue"] ?>'>
<table cellpadding='0' cellspacing='0' BORDER='0' width='450'>
<tr>
<td width="25%"><b>Attachment</b></td>
<td width="25%">&nbsp;</td>
<td width="25%"><input type="file" name="userfile" value='Z'></td>
<td width="25%"><input type=button value='Upload' onClick='upload();'></td>
</tr>
</table>
</form>
</body>
</html>

<?php 
//Upload Path
$UploadPath="file";

$message;

$currList = assocArrayToJson(getCurrencyExchange());
if($currList == '') {
  $currList="{}";
}

if (($_POST['op'] ?? "") == 'add') {
	//var_dump($_POST);
	$recordset = [];
	$FormData = getPostData();
	//$firephp->table('FDATA', $FormData);
	//checkInvoiceNo($FormData[2], $FormData[3]);
	//var_dump($FormData);
	$tmpInvID = "";
	foreach ($FormData as $r) { 
		$InvID = InsertISInvoice($r,$PHP_AUTH_USER);
		//$firephp->log($InvID);
		//InsertISPayment($InvID,$PHP_AUTH_USER);
		InsertPCActFlow($InvID,$PHP_AUTH_USER);
		InsertPCEventLog($InvID,$r,$PHP_AUTH_USER);
		$tmpInvID = $tmpInvID.'IS'.sprintf('%08d', $InvID).", ";//$tmpInvID.$InvID.", ";
	}
	echo "<center>IS ID : ".substr($tmpInvID, 0, -2)." saved successfully!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";

	exit;
}




/** ---------------------------- 下列只有函数 ----------------------------------------------------- */

function InsertPCEventLog($InvID,$p,$uid)
{
global $insightDBLink;
  $PCEventLogId = $p[10];
  if($PCEventLogId =='')
  {
    return;
  }

  $SQL = "UPDATE tblPCEventLog SET ";
  $SQL.="LevelInd='ISInv',";
  $SQL.="ReferenceID=$InvID,";
  $SQL.="LogUser='$uid',";
  $SQL.="DocType='INVOICE',";
  $SQL.="Description='Scanned invoice image'";
  $SQL.=" WHERE ID=$PCEventLogId";
  mysqli_query($insightDBLink,$SQL);
}



function InsertISInvoice($r,$uid)
{  
global $insightDBLink;
  $SQL = "INSERT INTO tblISInvoice SET ";
  $SQL.="SignedCo='".$r[0];
  if($r[1]!=''){$SQL.="', ChargeCompName='".$r[1];}
  $SQL.="', VendorCode='".$r[2];
  $SQL.="',InvoiceNum='".trim($r[3]);
  $SQL.="',NormalizedInvoiceNum='".$r[4];
  $SQL.="',ReceiveDate=".$r[5];
  $SQL.=",InvoiceDate=".$r[6];
  $SQL.=",DueDate=".$r[7];
  $SQL.=", Currency='".$r[8];
  $SQL.="', InvoiceAmount='".unformatAmount($r[9]);
  $SQL.="', InvoiceStatus='Saved'";
  $SQL.=", InvCurrentStep='1'";
  $SQL.=", NettingFlag='NO'";
  $SQL.=", CreateUser='".$uid;
  $SQL.="', CreateDate='".date('Y-m-d H:i:s')."'";
  $SQL.=", LastUpdUser='".$uid;
  $SQL.="', LastUpdDate='".date('Y-m-d H:i:s')."'";

  mysqli_query($insightDBLink,$SQL);
  //echo $SQL;
  $InvID = mysqli_insert_id($insightDBLink);
  return $InvID;
}

/* Skip this statement or simply remove it
function InsertISPayment($InvID,$uid)
{
  $SQL = "INSERT INTO tblISPayment SET ";
  $SQL.="InvoiceID=".$InvID.",";
  $SQL.="CurrentStep=1,";
  $SQL.="CreateUser='".$uid."',";
  $SQL.="CreateDate='".date('Y-m-d H:i:s')."'";
  mysqli_query($insightDBLink,$SQL);
}
*/

function switch_cond($m,$uid) {

  $list=[];

  switch ($m) {
    case 1:
      $list[0]="Creater";
      $list[1]="Saved";
      $list[2]=$uid;
      break;
    case 2:
      $list[0]="Verifier";
      $list[1]="Awaiting Verification";
      $list[2]="";
      break;
    case 3:
      $list[0]="Fin. Verifier";
      $list[1]="Awiating Fin. Verification";
      $list[2]="";
      break;
    case 4:
      $list[0]="Processor";
      $list[1]="Verified";
      $list[2]="";
      break;
    case 5:
      $list[0]="Payment processor";
      $list[1]="Pre-process";
      $list[2]="";
      break;
    case 6:
      $list[0]="Payment processor";
      $list[1]="Processed";
      $list[2]="";
      break;
    case 7:
      $list[0]="";
      $list[1]="Paid";
      $list[2]="";
      break;
    default:
      $list[0]="";
      $list[1]="";
      $list[2]="";
      break;
  }
  return $list;
}


/**
 * 把$_POST转化为一个数据集
 * @return <array> 返回经过整理的数组数据
 */
function getPostData() {
  $req_post = $_POST;
  unset($req_post['op']);
  $paras = [];

  $inv_index=1;
  $pay_index=1;
  $rev_index=1;
 
  foreach($req_post as $key=>$val) { 
    if($key == 'InvoiceDate_year'|| $key == 'InvoiceDate_month' || $key == 'InvoiceDate_day') {
      if($key == 'InvoiceDate_day') {
        $invoice_date = [getInputDate("InvoiceDate")];
        array_push($paras,$invoice_date);
      } 
    }
    elseif($key == 'PaymentDueDate_year'|| $key == 'PaymentDueDate_month' || $key == 'PaymentDueDate_day') {
      if($key == 'PaymentDueDate_day') {
        $payment_due_date = [getInputDate("PaymentDueDate")];
        array_push($paras,$payment_due_date);

      }
    }
     elseif($key == 'ReceiveDate_year'|| $key == 'ReceiveDate_month' || $key == 'ReceiveDate_day') {
      if($key == 'ReceiveDate_day') {
        $receive_due_date = [getInputDate("ReceiveDate")];
        array_push($paras,$receive_due_date);        

      }
    }
     elseif((preg_match("/ReceiveDate_[^_]+_year/",$key)) || (preg_match("/ReceiveDate_[^_]+_month/",$key)) || (preg_match("/ReceiveDate_[^_]+_day/",$key))) {
      if(preg_match("/ReceiveDate_[^_]+_day/",$key)) {
        $pos = strrpos($key,"_");
        $tmp=substr($key,0,$pos);
        $receive_date = getInputDate($tmp);

        $paras[5][$rev_index] = $receive_date;
        $rev_index++;
      }
    }
    elseif((preg_match("/InvoiceDate_[^_]+_year/",$key)) || (preg_match("/InvoiceDate_[^_]+_month/",$key)) || (preg_match("/InvoiceDate_[^_]+_day/",$key))) {
      if(preg_match("/InvoiceDate_[^_]+_day/",$key)) {
        $pos = strrpos($key,"_");
        $tmp=substr($key,0,$pos); 
        $invoice_date = getInputDate($tmp); 

        $paras[6][$inv_index] = $invoice_date;
        $inv_index++;
      }
    }
    elseif((preg_match("/PaymentDueDate_[^_]+_year/",$key)) || (preg_match("/PaymentDueDate_[^_]+_month/",$key)) || (preg_match("/PaymentDueDate_[^_]+_day/",$key))) {
      if(preg_match("/PaymentDueDate_[^_]+_day/",$key)) {
        $pos = strrpos($key,"_");
        $tmp=substr($key,0,$pos);
        $payment_due_date = getInputDate($tmp);
        $paras[7][$pay_index] = $payment_due_date;
        $pay_index++;
      }
    }
    else {
      array_push($paras,$val);
    }
  }
    $total = is_countable($paras[0]) ? sizeof($paras[0]) : 0;

  $FormData =[];
  for($m=0;$m<$total;$m++) {
    $tmp= [];
    foreach($paras as $v) {
      array_push($tmp,$v[$m]);
    }

    array_push($FormData,$tmp);
  }

  return $FormData;
}

//得到文件扩展名
function extend_1($file_name) {
  $retval="";
  $pt=strrpos($file_name, ".");
  if ($pt) $retval=substr($file_name, $pt+1, strlen($file_name) - $pt);
  return ($retval);
}

//得到文件扩展名
function extend_2($file_name) {
  $extend = pathinfo($file_name);
  $extend = strtolower($extend["extension"]);
  return $extend;
}

//得到文件扩展名
function extend_3($file_name) {
  $extend =explode("." , $file_name);
  $va=count($extend)-1;
  return $extend[$va];
}





function UploadFile($fPath) {
  $att = $_FILES["attachment"];
  if (($att["type"] == "image/gif") || ($att["type"] == "image/jpeg") || ($att["type"] == "image/pjpeg")) {
    if ($att["error"] > 0) {
      echo "Return Code: " . $att["error"] . "<br />";
    }
    else {
      if (file_exists("$fPath/" . $att["name"]))
      {
        $newpath = getFileName("$fPath/" . $att["name"]);
        move_uploaded_file($att["tmp_name"],$newpath);

        $path_parts = pathinfo($newpath);
        return $path_parts["basename"];
      }
      else {
        $fileFullName = "$fPath/" . $att["name"];
        move_uploaded_file($att["tmp_name"],$fileFullName);
        return $att["name"];
      }
    }
  }
  else {
    echo "Invalid file";
  }
}

function getFileName($path)
{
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



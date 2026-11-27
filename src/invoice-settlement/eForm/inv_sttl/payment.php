<?php

// File holder Ken @ 02 Jan 2014 Task# 21419
 
// File Holder Joseph Task 28194    
 // File Holder Joseph Task no.35656 
$version = "2025060601";

// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once('../../../phpInc/config_Insight20100510.inc.php');
// 处理数据加密
include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($_SERVER["DOCUMENT_ROOT"] . '/Lib/common.inc.php');
//include_once($insight_phpInc_path . '/Lib/common.inc.php');

$decimal = $_GET["decimal"] ?? $_POST["decimal"] ?? 0;
$RoleCode = $_GET["RoleCode"] ?? $_POST["RoleCode"] ?? "";
$n_pageFrom = $_GET["n_pageFrom"] ?? $_POST["n_pageFrom"] ?? 0;
$n_rowsPerPage = $_GET["n_rowsVCNchLineDataPerPage"] ?? $_POST["n_rowsPerPage"] ?? 0;
$iscutoff = $_GET["iscutoff"] ?? $_POST["iscutoff"] ?? "";
$CurrentStep = $_GET["CurrentStep"] ?? $_POST["CurrentStep"] ?? "";
$disabled = $_GET["disabled"] ?? $_POST["disabled"] ?? "";
$VchLineData = $_GET["VchLineData"] ?? $_POST["VchLineData"] ?? null;
$VIPVendorTag = $_GET["VIPVendorTag"] ?? $_POST["VIPVendorTag"] ?? "";
$trigger = $_GET["trigger"] ?? $_POST["trigger"] ?? "";
$PaymentEventLogData = $_GET["PaymentEventLogData"] ?? $_POST["PaymentEventLogData"] ?? "";
$VCNchLineData = $_GET["VCNchLineData"] ?? $_POST["VCNchLineData"] ?? null;
$InvLineArr = [];
$dataArr = $_GET["dataArr"] ?? $_POST["dataArr"] ?? null;
$MchLineData = $_GET["MchLineData"] ?? $_POST["MchLineData"] ?? null;

// 导入公共函数
include_once 'functions.php';
// 处理当前表单许的用户组
$GpsAuth=NULL;
// 用户权限验证
include_once($insight_phpInc_path . "/auth.inc.php");
getAppUser();

// 导入逻辑处理文件
include_once 'inc_payment.php';
include_once("IS_Common.php");

$InvCS = $InvHeaderData['InvCurrentStep'] ?? "";
$RoleData = getPaymentRole();
//var_dump($RoleData);
//echo "<br/><br/>";
//var_dump($FlowActData);

$RoleMatch = false;
$ReMatch = false;
foreach($RoleData as $k=>$row) {	
	if($row['Sequence'] == $InvCS){
		if ($row['Region'] == $FlowActData[$row['Sequence']]['Region']){
			$Role = $row['Role'];
			$RoleCode = $row['CodeValue'];
			$RoleSequence = $row['Sequence'];
			$ReMatch = false;
		} else {
			$ReMatch = true;
		}
		break;
	} else {
		$ReMatch = true;
	}
}

if ($ReMatch){	
	foreach($RoleData as $k=>$row) {
		if ($row['Region'] == $FlowActData[$row['Sequence']]['Region']){			
			if(checkLineItemByStep($InvHeaderData['ID'],$row['Sequence'])){
				$Role = $row['Role'];
				$RoleCode = $row['CodeValue'];
				$RoleSequence = $row['Sequence'];
				$ReMatch = false; 
				break;
			}
		}
	}
}


if ($ReMatch){
	foreach($RoleData as $k=>$row) {
		if ($row['Region'] == $FlowActData[$row['Sequence']]['Region']){
			$Role = $row['Role'];
			$RoleCode = $row['CodeValue'];
			$RoleSequence = $row['Sequence'];
			break;
		}
	}
}

$ViewOnly = $_REQUEST['ViewOnly'] ?? "";
if ($RoleCode == ''){
	$ViewOnly = '1';
}

//echo $Role;

   $SQL = "Select count(*) from tblISInvLine where InvoiceID = '$id' and InvoiceID <> '0'";

   $DBT1 = mysqli_query($insightDBLink,$SQL);
   $DBTrow = mysqli_fetch_row($DBT1);
   $count_ID = $DBTrow[0];
   //echo $count_ID;

?>
<html>
  <head>
    <title>Invoice Settlement - <?php  echo (($InvHeaderData['ID'] ?? "")?ISID($InvHeaderData['ID']):"New"); ?></title>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <link type="text/css" href="<?php echo $insight_root?>/mainStyle.css" rel="stylesheet" />
    <link type="text/css" href="css_payment.css" rel="stylesheet" />
	<script type="text/javascript" src="is_common.js"></script>
	<script type="text/javascript" src="<?php echo $insight_root?>/Lib/mochikit/MochiKit.js"></script>
	<script type="text/javascript" src="<?php echo $insight_root?>/Lib/common.js"></script>

    <!--script type="text/javascript" src="./swfupload/swfupload.js"></script>
    <script type="text/javascript" src="./swfupload/swfupload.queue.js"></script>
    <script type="text/javascript" src="./swfupload/fileprogress.js"></script>
    <script type="text/javascript" src="./swfupload/handlers.js"></script-->
    <link type="text/css" href="./swfupload/default.css" rel="stylesheet" />

    <script type="text/javascript" src="date_input.js?version=<?php echo $version?>" ></script>
    <script type="text/javascript" src="jquery.js?version=<?php echo $version?>" ></script>
    <script type="text/javascript" src="script_common.js?version=<?php echo $version?>" ></script>
    <script type="text/javascript" src="script_payment.js?version=<?php echo $version?>" ></script>
    <script type="text/javascript" src="jqueryui/jquery-ui.js?version=<?php echo $version?>" ></script>
    
	<script type="text/javascript" src="json2.js?version=<?php echo $version?>" ></script>


    <link  type="text/css" href="jqueryui/jquery-ui.css" rel="stylesheet" />

    
    <?php  
		$InvcurrencyExchange = getCurrencyExchange("",($InvHeaderData['Currency'] ?? ""));
		$InvajaxCurExchange = assocArrayToJson($InvcurrencyExchange);
	?>
    <?php  if($trigger){?> 
<script> 	 	
 setTimeout('showModeMessage(\'Please wait...\');',1);
</script> 
<?php  }?>

      <script>
	  	 
	var forpaging =false; //jm
	var pagingSelected =false; //jm
	var $dialog = null;
function fnOpenNormalDialog(var1) {
 
	 	 if(unsaved){	
			
		 
			  
				$("#dialog-confirm").html("Are you sure you want to leave this page?”");
			
				// Define the Dialog and its properties.
				
				 if (!$dialog) {
      		  $dialog=$("#dialog-confirm").dialog({
					resizable: false,
					modal: true,
					title: "Leave without saving?",
					height: 150,
					width: 450,
					buttons: {
//Button: <Yes, leave without save> <Yes, save and leave> <No>
						"No": function () {
							$('#pageNo').val(pagingSelected);
					 
							$(this).dialog('close');
						},
						"Yes, save and leave": function () {
					 
					 if($('#pageNo').val()=="0"){ 
					 $('#pageaction').val('1st');
					 }
					 else{
					 	$('#pageaction').val($('#pageNo').val());
					 }
						 $(this).dialog('close');
							 confirmSubmit('Save');setTimeout('checkForm(\'Save\')',500);
								//location.replace(var1);
							 
						
						},
						"Yes, leave without save": function () {
								location.replace(var1);
							 
						
						}
					}
				});
				 }
				 $dialog.dialog('open');
    return false;
		 
	 }
	 else{
			location.replace(var1);
		 }
}
 
 
  </script>
    <script type="text/javascript">
	

		var dateLocal  = new Date();
		var dateServer = new Date('<?php  echo date('F d, Y') ?>');
		var dateOffset = dateServer - dateLocal;

		var ServerDate = new Date();
		ServerDate.setTime(ServerDate.getTime() + dateOffset);
		
	  var InvCurExchangeData = <?php  echo $InvajaxCurExchange; ?>;
	  
      // 美元汇率表
      var CurExchangeData = <?php  echo $ajaxCurExchange; ?>;
      // 第二层数据的 json 对象
      var InvLineJsonData = <?php  echo $InvLineJsonData;?>;
	  var InvLineStatusJsonData = <?php  echo $InvLineStatusJsonData;?>;
      // 第三层数据的 json 对象
      //var VchLineJsonData = <?php  echo $VchLineJsonData;?>;
	  // 第三层CN数据的 json 对象
	  //var VCNchLineJsonData = <?php  echo $VCNchLineJsonData;?>;
      // 第四层数据的 json 对象
      //var MchLineJsonData = <?php  echo $MchLineJsonData;?>;
	  // 第四层数据CN的 json 对象
      //var CNMchLineJsonData = <?php  echo $CNMchLineJsonData;?>;
      // Invoice Line 的 EventLog
      var InvEventLogJsonData = <?php  echo $InvEventLogJsonData; ?>;
      
      // 页面初始化
      window.onload = function() {
		<?php  if ($count_ID == 0) { ?>
		  AddInvoiceLine(1);
		<?php  } else { ?>
		  // 初始化第二层数据
		  /*for(var ic=0; ic<InvLineJsonData.length; ic++ ){
			//var CreateInvoiceEditPage = false;
			if((ic+1)==InvLineJsonData.length){
				//CreateInvoiceEditPage = true;
				var data = InvLineJsonData[ic];
				CreateInvoiceEditPage(data);
			}
			
			//AddInvoiceLine(InvLineJsonData[ic],CreateInvoiceEditPage);
			
		  }*/
		  //alert(InvLineJsonData[InvLineJsonData.length]);
		
		  //var InvLineLastdata = InvLineJsonData[InvLineJsonData.length-1];
		  //CreateInvoiceEditPage(InvLineLastdata);
		  // 初始化第三层数据
		  /*for(var ic=0; ic<VchLineJsonData.length; ic++ ){
		    AddCostItemLine(VchLineJsonData[ic]);
		  }
		  // 初始化第三层CN数据
		  for(var ic=0; ic<VCNchLineJsonData.length; ic++ ){
		    AddCNCostItemLine(VCNchLineJsonData[ic]);
		  }
		  // 初始化第四层
		  for(var ic=0; ic<MchLineJsonData.length; ic++ ){
		    AddReceiving(MchLineJsonData[ic]);
		  }
		  // 初始化第四层CN
		  for(var ic=0; ic<CNMchLineJsonData.length; ic++ ){
		    AddCNReceiving(CNMchLineJsonData[ic]);
		  }*/
		  
		  // 选择二层的最后一行
		  //$("#DataTableLevel2 tr:last").click();	
		  //var CurrentInvoiceLine = getUrlVars()["InvoiceLine"];
		  
		  // 处理 Line 各种状态数据的显示
		  //CalculateInvoiceLineAmount();
		<?php  } ?>
		

		//ClickInvoiceLine('< ?php echo intval($_REQUEST['InvoiceLine']); ? >');
		setLastFocus();
		lockNoRecevingRecords();

      }
      // 接收 Vendor 选择页面的回调
      function setVendor(data) {
        try{
          $("#VendorCode").val(data.EpicorCode);
          $("#VendorCodeName").val(data.CoName+"("+data.EpicorCode+")");
          $("#VendorCodeName").attr("title", data.CoName+"("+data.EpicorCode+")" );
          // Seach Pay To
		  VendorCodeChanged();
          getPaytoCodeAuto();
       }catch(e) {}
      }
	  
	  function setISGLCode(RowID,data) {
        try{
		  //alert(RowID);
		  currentRowID = $("#DataTableLevel2").attr("current_row_id");
		  if (currentRowID==RowID){
			$("#InvoiveEditDataTable td[col_name='GLCode'] INPUT").val(data);
		  }
          /*$("#VendorCode").val(data.EpicorCode);
          $("#VendorCodeName").val(data.CoName+"("+data.EpicorCode+")");
          $("#VendorCodeName").attr("title", data.CoName+"("+data.EpicorCode+")" );*/
       }catch(e) {}
      }
	  
	  function setLastFocus(section) { 
		var targetSection = 'payment.php';
		if (section) {
			// section mapping
			if (section.id == 'EventLogEditTable') {
			  targetSection += '#EventLogListTable'; 
			} else if (section.id == 'DataTableLevel2' || section.id == 'InvLineEditTable') {
			  targetSection += '#ContentOuterDiv_1'; 
			} else if (section.id == 'InvEventLogEditTable') {
			  targetSection += '#InvEventLogListTable'; 
			} else if (section.id == 'DataTableLevel3') {
			  targetSection += '#ContentOuterDiv_2'; 
			} else if (section.id == 'DataTableLevel3a') {
			  targetSection += '#ContentOuterDiv_2a'; 
			} else if (section.id == 'DataTableLevel4') {
			  targetSection += '#ContentOuterDiv_3'; 
			} else if (section.id == 'DataTableLevel4a') {
			  targetSection += '#ContentOuterDiv_3a'; 
			} else {
			  // targetSection = targetSection; 
			}
		}
		$('#PaymentDataForm').attr('action', targetSection);
	  }
		// Read a page's GET URL variables and return them as an associative array.
		function getUrlVars()
		{
			var vars = [], hash;
			var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
			for(var i = 0; i < hashes.length; i++)
			{
				hash = hashes[i].split('=');
				vars.push(hash[0]);
				vars[hash[0]] = hash[1];
			}
			return vars;
		}
		
		function ClickInvoiceLine(InvoiceLine) {
	 
			if(InvoiceLine == 0){
			 
						 
				 var i = InvLineJsonData.length - 1;
						 
			} else {
				var i = InvoiceLine -1;
			}
			
			var InvLineLastdata = InvLineJsonData[i];
 
			CreateInvoiceEditPage(InvLineLastdata);
                        
			if (InvoiceLine !=undefined && InvoiceLine !="" && InvoiceLine !="0"){
				$("#DataTableLevel2 tr[dataindex='"+InvoiceLine+"']").click();
				LineItemScroll(InvoiceLine);
			}else {
				$("#DataTableLevel2 tr:last").click();
				LineItemScroll(i+1);			
			}
                        
		}
		function openWindow(file, width, height){       
			temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
			window.open(file,'',temp);
		}
                
                
                if ("<?php  echo ($_GET['AP'] ?? "") ?>" == 'ERR') {
                
                    alert("Handshake Error!!");
                    //showModeMessage("Handshake Error!!");
                    
                }
                    
function getVendorCode() {
  var VendorCode = $("#VendorCode").val();
  var SignedCo = $("#SignedCo").val();
  var url = "<?php echo $insight_root?>/pctCommon/PopSelect.php?p=vendor&type=EXTERNAL&CR_filtered=1";
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=500,left=0,top=0";
  window.open(url, '', WinInterface);
}

function getGLCode() {
  var SignedCo = $("#SignedCo").val();
  if (SignedCo == ""){
	showModeDialog("Please select Charge To Company.");
	return;
  }
  var i = $("#DataTableLevel2").attr("current_row_id");
  var url = "<?php echo $insight_root?>/pctCommon/PopSelect.php?p=gl&f=ISGL&i="+i+"&co="+SignedCo;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=500,left=0,top=0";
  window.open(url, '', WinInterface);
}
                    
const rawPaymentApproverData = <?= json_encode($PaymentApproverDataList); ?>;
const paymentApproverData = rawPaymentApproverData.map(user => ({
	loginName:		user[0],
	fullName:		user[1],
	leftAlready:	user[2],
	min:			parseFloat(user[3]) || 0,
	max:			(user[4] === null || user[4] === "" || user[4] === undefined) ? Infinity : parseFloat(user[4])
}));
const overallMinAmount = <?php echo $minPaymentApprovalAmount; ?>;

function updateApproverDropdown(amountInput) {
	const approverSelect = document.getElementById("Verified_7");
	const asterisk = document.getElementById("Verified_7_asterisk");

	if (!amountInput || !approverSelect) return;

	const amount = parseFloat(amountInput);
	const hasAmount = !isNaN(amount) && amountInput !== "";
	const absoluteAmount = Math.abs(amount);
	const previousSelection = approverSelect.value;

	approverSelect.innerHTML = "";

	// absoluteAmount < overallMinAmount or empty
	if (!hasAmount || absoluteAmount < overallMinAmount) {
		const defaultOption = document.createElement("option");
		defaultOption.value = "";
		approverSelect.appendChild(defaultOption);
		if (asterisk)
			asterisk.style.display = "none";
		return;
	}

	// Filter approvers where min <= absoluteAmount < max
	const eligibleApprovers = paymentApproverData.filter(user => {
//		return absoluteAmount >= user.min && absoluteAmount < user.max;
//		return absoluteAmount <= user.max;
		return absoluteAmount < user.max;
    });

	if (eligibleApprovers.length > 0) {
		const placeholderOption = document.createElement("option");
		placeholderOption.value = "";
		approverSelect.appendChild(placeholderOption);

		eligibleApprovers.forEach(user => {
			const opt = document.createElement("option");
			opt.value = user.loginName;
			opt.textContent = user.fullName;
			opt.title = user.fullName;
			approverSelect.appendChild(opt);
		});

		if (asterisk)
			asterisk.style.display = "inline";

		if (previousSelection && approverSelect.querySelector(`option[value="${previousSelection}"]`)) {
			approverSelect.value = previousSelection;
		} else {
			approverSelect.selectedIndex = 0;
		}
	}
	else {
		const noMatchOption = document.createElement("option");
		noMatchOption.value = "";
		approverSelect.appendChild(noMatchOption);
	}
}

	</script>
    
    
    <?php  
	// File Holder Joseph Task 28194    
$fromLine=$n_pageFrom+1;
$toLine=$n_pageFrom+$n_rowsPerPage;
  $sqlIS="SELECT SUM(InvAmount)-(SELECT SUM(InvAmount) FROM tblISInvLine WHERE InvoiceID={$id} AND InvoiceLine >={$fromLine} AND InvoiceLine<={$toLine}) as 'totInv' FROM tblISInvLine WHERE InvoiceID={$id}"; 
	$sqlIS=mysqli_query($insightDBLink,$sqlIS);
	 
	 $ilrow=mysqli_fetch_array($sqlIS);
	 $addAllAmt=$ilrow['totInv'];
 
 //=============================
	?>
    
   
  </head>
  <body style="margin:0px;padding:0px;">
    <!--[if !IE]><!-->
    <style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif;  }
    </style>
    <!--<![endif]-->
    <center>
      <form id="PaymentDataForm" name="PaymentDataForm" action="" method="post"
            enctype="multipart/form-data" >
<!-- Added by Joseph -->
   <input type="hidden" id="pageaction" name="pageaction"  />
        <input type="hidden" id="pagefrom" name="pagefrom" value="<?php  if($_GET['pagefrom'] ?? ""){ echo $_GET['pagefrom'];} else { echo 0; } ?>" />
        <input type="hidden" id="pagetotalrow" name="pagetotalrow" value="<?php  echo  $n_rowsPerPage; ?>" />
          <input type="hidden" id="iscutoff" name="iscutoff" value="<?php  echo  $iscutoff; ?>" />
<!-- Added by Joseph end -->
        <input type="hidden" name="MyAppKeyID" value="<?php  echo ($_POST["PHPSESSID"] ?? "");?>" />
        <input type="hidden" name="issubmit" value="true" />
        <input type="hidden" name="id" id="InvDataID" value="<?php  echo ($InvHeaderData['ID'] ?? ""); ?>" />
        <input type="hidden" name="InvCurrentStep" id="InvCurrentStep" value="<?php  echo ($InvHeaderData['InvCurrentStep'] ?? ""); ?>" />
        <input type="hidden" name="InvCurrentStepNum" id="InvCurrentStepNum" value="<?php  echo ($InvHeaderData['InvCurrentStep'] ?? ""); ?>" />
        <input type="hidden" name="InvoiceStatusValue" id="InvoiceStatusValue" value="<?php  echo ($InvHeaderData['InvoiceStatus'] ?? ""); ?>" />
        <input type="hidden" name="NormalizedInvoiceNum" id="NormalizedInvoiceNum" value="<?php  echo ($InvHeaderData['NormalizedInvoiceNum'] ?? ""); ?>" />
        <input type="hidden" name="CurrencyCopy" id="CurrencyCopy" value="<?php  echo ($InvHeaderData['Currency'] ?? ""); ?>" />	
        <input type="hidden" id="CoCode" value="<?php  echo findCoCode($InvHeaderData['SignedCo'] ?? ""); ?>" />
        <input type="hidden" name="CurrentInvoiceLine" id="CurrentInvoiceLine" value="" />
        <input type="hidden" name="defaultGLCode" id="defaultGLCode" value="<?php  echo formatAccCode(findDefaultGLCode($InvHeaderData['SignedCo'] ?? "")); ?>"/>	
        <input type="hidden" id="TotalInvAmount" value="<?php  echo calTotalInvAmount($InvHeaderData['ID'] ?? ""); ?>" />
		
            <input type="hidden" id="TotalRemInvAmount" value="<?php  echo $addAllAmt; ?>" />
        <table width="1000" border="0" cellspacing="0" cellpadding="0"  >
          <tr>
            <td height="35" class="THeader">&nbsp;&nbsp;Invoice Settlement</td>
          </tr>
          <tr>
            <td  class="TContent" align="center" >
              <table id="maindata" class="maindata" border="0" width="94%" >
			    <tr><td><table id="InvHdrEditTable" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
                <tr>
                  <td width="16.5%" >IS ID :</td>
                  <td width="33.5%"><?php  echo ($InvHeaderData['FID'] ?? ""); ?></td>
                  <td width="20%">Create User :</td>
                  <td width="30%"><?php  echo ($InvHeaderData['CreateUserFullName'] ?? ""); ?></td>
                </tr>
                <tr>
                  <td>IS Status:</td>
                  <td><div name="InvoiceStatus" id="InvoiceStatus"><?php  echo ($InvHeaderData['InvoiceStatus'] ?? ""); ?></div></td>
                  <td>Create Date :</td>
                  <td><?php  echo date('d-M-Y H:i:s',strtotime($InvHeaderData['CreateDate'] ?? "now")); ?></td></tr>
                <tr>
                  <td colspan="2" rowspan="4">
                    <!-- 动态显示下拉框 -->
                    <table cellpadding="0" cellspacing="0" style="padding:0px;margin:0px;" >
                    <?php 
					//var_dump($VerifyDataList);
                      //var_dump(findISCLoginName());
					  foreach($VerifyDataList as $row) {					  		
                        $button = $row['Button'];
                        if($button=='') {
                          continue;
                        }
                        $verif_readonly = '';
                        if($row['Sequence'] <= $CurrentStep) {
                          $verif_readonly = " readonly='readonly' ";
                        }
						//$default_user = $FlowActData[$row['Sequence']]['ActionUser'];
						//echo $default_user;
						
						if ($id==0){
							if (in_array("Creator",$row)){
								$default_user = $PHP_AUTH_USER;
							} else {
								$default_user = '';
							}						
						} else {
							$default_user = $FlowActData[$row['Sequence']]['ActionUser'];							
							
							if (in_array("Functional Verifier",$row) && $default_user ==""){
								$default_user = findDefaultISV($InvHeaderData['VendorCode']);
							}
							if (in_array("Payment Processor",$row) && $default_user ==""){
								$default_user = findDefaultISPP($InvHeaderData['SignedCo'],$InvHeaderData['ID']);
							}
							if (in_array("Voucher Processor",$row) && $default_user ==""){
								$default_user = findDefaultISVP($InvHeaderData['SignedCo']);
							}
						}

						$loginname = $FlowActData[$row['Sequence']]['LoginName'];
						$addoldstuff = false;
						//echo "[".$loginname."]";
						//echo $InvCS;
						//echo $RoleSequence;
						if(is_null($loginname)){
							if($InvCS==1){
								if($row['Sequence']==1 || $ViewOnly =="1"){
									$addoldstuff = true;
								}
							} else {
								if($InvCS != $row['Sequence'] || $InvCS!=$RoleSequence || $ViewOnly =="1"){
									$addoldstuff = true;
								}
							}
						}
						if($addoldstuff){
							$oldstaff = [$default_user, getUserFullName($default_user)];
							array_push($row['UserList'], $oldstaff);
						}

                        echo '<tr>';
                        echo '<td width="148" >'.$row['RoleName'].' <font color="red"'.($row['Sequence'] == 7 ? ' id="Verified_7_asterisk"' : '').'> * </font>:</td>';
                        echo '<td><select style="width: 190px" name="Verified_'.$row['Sequence'].'" id="Verified_'.$row['Sequence'].'">'.
						  createOptionHtml_UserList($row['UserList'], $default_user).' </select></td>';
                        echo '</tr>';
                      }
                    ?>
                    </table>
                  </td>
                  <td>Last Update User :</td>
                  <td><?php  echo ($InvHeaderData['LastUpdUserFullName'] ?? ""); ?></td></tr>
                <tr>
                  <td>Last Update Date :</td>
                  <td><?php  echo date('d-M-Y H:i:s',strtotime($InvHeaderData['LastUpdDate'] ?? "now")); ?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td colSpan=4>
                    <HR>
                  </td>
                </tr>
                <tr><?php  if((is_countable($VchLineData) ? count($VchLineData)>0 : 0) || (is_countable($VCNchLineData) ? count($VCNchLineData)>0 : 0)){ $disabled = "disabled"; }?>
                  <td>Charge to Company<font color="red"> * </font> :</td>
                  <td>
                    <select name="SignedCo" id="SignedCo" style="width:280px;" onChange="toggleOtherChargeCompany(this.value,1);SignedCoChanged();" <?php  echo $disabled; ?>>
                      <?php  echo getSignedCompany('Y', ($InvHeaderData['SignedCo'] ?? ""), ($InvHeaderData['ID'] ?? "")); ?>
                    </select>
					  <input type="text" name="othersignedco" id="othersignedco" size="36" value="<?php  echo ($InvHeaderData['ChargeCompName'] ?? "");?>" style="display:none;">
                  </td>
                  <td>Currency<font color="red"> * </font>:</td>
                  <td>
                    <select name="Currency" id="Currency" onChange="CopyCurrency();CalculateLeavel1TotalAmountUSD();CalculateLevel2AllUSDAmount();CalculateLeavel2EditDataTableAllUSDAmount();" <?php  echo $disabled; ?>>
                      <option value=""/>
                      <?php  echo getCurrency('Y', ($InvHeaderData['Currency'] ?? "") ); ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td>Vendor<font color="red"> * </font> :</td>
                  <td>
                    <input type="hidden" name="VendorCode" id="VendorCode" value="<?php  echo ($InvHeaderData['VendorCode'] ?? "");?>" onChange="VendorCodeChanged();"/>
                    <span id="VIPVendorTag" ><?php  echo $VIPVendorTag?"<font color='red'><b>[VIP]</b></font> ":""; ?></span>
					<input type="text" name="VendorCodeName" id="VendorCodeName" value="<?php  echo (htmlspecialchars($InvHeaderData['VendorNameText']) ?? "");?>"
                           class="ReadOnlyInput"  style="width:80%;" title="<?php  echo (htmlspecialchars($InvHeaderData['VendorNameText']) ?? "");?>" readonly />
                    <?php  if($disabled!="disabled") { ?><a href="javascript:void(0)" onClick="getVendorCode(this)" id="vendorbutton"><img src="searchbutton.gif" style="border-width:0px;" /></a><?php  } ?>
                  </td>
                  <td>Invoiced amount<font color="red"> * </font>:</td>
                  <td>
                    <input type="text" id="InvoiceAmount" name="InvoiceAmount" style="width:120px; text-align:right; "
                       onblur="CalculateLeavel1TotalAmountUSD()" value="<?php  echo number_format(($InvHeaderData['InvoiceAmount'] ?? 0),$decimal); ?>" onFocus="checkCurrency(this)"/>
                  </td>
                </tr>
                <tr>
                  <td>Pay To :</td>
                  <td>
                    <input type="text" name="PaytoCode" id="PaytoCode" value="<?php  echo ($InvHeaderData['PaytoCode'] ?? "");  ?>" class="ReadOnlyInput" readonly />
                    <a href="javascript:void(0)" onClick="getPaytoCode(this)" id="paytobutton"><img src="searchbutton.gif" style="border-width:0px;" /></a>
                  </td>
                  <td>Invoiced amount (USD) :</td>
                  <td>
                    <span id="InvoiceAmountUSD" >
                     <?php  echo number_format((($currencyExchange[($InvHeaderData['Currency'] ?? "")] ?? 0) * ($InvHeaderData['InvoiceAmount'] ?? 0)), 2); ?>
                    </span>
                  </td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>Total charged amount (USD) :</td>
                  <td>
                    <span id="TotalChargedAmountUSD" >
                      0.00
                    </span>
                  </td>
                </tr>
                <tr>
                  <td>Payment type :<font color="red"> * </font></td>
                  <td>
                    <select id="PaymentCode" name="PaymentCode" >
                      <option value="" />
                      <?php  echo getPaymentType('Y', ($InvHeaderData['PaymentCode'] ?? "")); ?>
                    </select>
                  </td>
                  <td>Total Paid Amount :</td>
                  <td><span id="TotalPaidAmount" ><?php  echo number_format(calPaidOrPaymentAmount(($InvHeaderData['ID'] ?? ""),'Paid'),$decimal); ?></span></td>
                </tr>
                <tr>
                  <td>Invoice Number<font color="red"> * </font>:</td>
                  <td>
                    <input type="text" name="InvoiceNum" id="InvoiceNum" value="<?php  echo ($InvHeaderData['InvoiceNum'] ?? ""); ?>" style="float: left;"/>
                  </td>
                  <td>Total Payment Amount :</td>
                  <td><span id="TotalPaymentAmount" ><?php  echo number_format(calPaidOrPaymentAmount(($InvHeaderData['ID'] ?? ""),'Payment'),$decimal); ?></span></td>
                </tr>
                <tr>
                  <td>Invoice Receive Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="ReceiveDateDiv"><script type="text/javascript" >dateInput('ReceiveDateDiv','ReceiveDate:changedPaymentTerm','<?php  echo (($InvHeaderData['ReceiveDate'] ?? "")=='')?date("Y-m-d"):$InvHeaderData['ReceiveDate']; ?>','5','3')</script></div>
                  </td>
				  <td>Total Credit Note Offset Amount :</td>
                  <td><span id="TotalCNOffSetAmount" ><?php  echo number_format(calCNOffsetAmount($InvHeaderData['ID'] ?? ""),$decimal); ?></span>&nbsp;&nbsp;&nbsp;<input type="button" name="callCNPop" value="CN Detail" onClick="openWindow('CN_popup.php?cISID=<?php  echo($InvHeaderData['ID'] ?? ""); ?>',700,300,0,1)"></td>
                </tr>
                <tr>
                  <td>Invoice Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="InvoiceDateDiv"><script type="text/javascript" >dateInput('InvoiceDateDiv','InvoiceDate:changedPaymentTerm','<?php  echo ($InvHeaderData['InvoiceDate'] ?? ""); ?>','5','3')</script></div>
                  </td>
				  <td>Total Withhold Amount :</td>
                  <td><span id="TotalWithholdAmount" ><?php  echo number_format(calWithholdAmount($InvHeaderData['ID'] ?? ""),$decimal); ?></span></td>
                </tr>
                <tr>
                  <td>Payment Due Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="PaymentDueDateDiv"><script type="text/javascript" >dateInput('PaymentDueDateDiv','PaymentDueDate','<?php  echo ($InvHeaderData['DueDate'] ?? ""); ?>','5','3')</script></div>
                  </td>
                  <td>Total Charged Tax Amount:</td>
                  <td><span id="TotalInvChgTaxAmount" ><?php echo number_format(calTotalInvChgTaxAmount($InvHeaderData['ID'] ?? ""),$decimal)?></span></td>
                  
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                  <td>Total Calculated Tax Amount:</td>
                  <td><span id="TotalInvTaxAmount" ><?php echo number_format(calTotalInvTaxAmount($InvHeaderData['ID'] ?? ""),$decimal)?></span></td>
                    
                </tr>
                
                <tr>
                    <td></td>
                    <td></td>
                    
                  <td><font color="red">Payment Flag </font>:</td>
                  <td>
                  	<select name="NettingFlag" id="NettingFlag"> <!-- [20140102:Ken:modify] Change from radio button to selection box -->
                  		<?php  echo ($id == 0)?getPaymentFlag_select("Y","NO"):getPaymentFlag_select("Y",$InvHeaderData['NettingFlag']) ?>
                  	</select>	
                  </td>
                </tr>
				</table></td></tr>				
                <tr>
                  <td colspan="4">
                    <table id="EventLogListTable" border=0 cellpadding="0" cellspacing="1" class="table">
                      <tr class='THeader'>
                        <td height="23" colspan="8" align=left  valing="top"><strong>&nbsp;Invoice Settlement Event Log</strong></td>
                      </tr>
                      <tr bgcolor="#999999" >
                        <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Type</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Details</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">File Attachment</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create Date</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create User</font></strong></div></td>
						<td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Email</font></strong></div></td>
                      </tr>
                      <?php 
                      if($PaymentEventLogData) {
                        $logCount = 1;
                        foreach($PaymentEventLogData as $row) {
						  //if($row["DocType"] == "STATUS") {
							//$row["DocType"] = "Status Change";
							//} else {
								$query2 = mysqli_query($insightDBLink,"SELECT Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeValue = '".$row["DocType"]."' AND CodeCat = 'EventISHdr' ORDER BY Sequence");
								$row["DocType"] = mysql_result($query2, 0);			
							//}
                          $className = ($logCount%2==1)?"TOdd":"TEven";
                          ?>
                      <tr  class="<?php  echo $className; ?>" >
                        <td height="23" align=left  valing="top"><div align="center"><?php  echo $logCount++; ?></div></td>
                        <td align=left  valing="top" tdclass="DocType"><div align="center"><?php  echo (($row['DocTypeDesc'] ?? "")=='')?$row['DocType']:$row['DocTypeDesc']; ?></div></td>
                        <td align=left  valing="top"><div align="left"><?php  echo $row['Description'] ?> </div></td>
                        <td align=left  valing="top"><div align="center"><?php  if($row['Attachment']!='') { echo "<a href=javascript:openWindowForAttachment('".getFileLoc($row['Attachment'],$row['Original_file'])."')>".(isset($row['Original_file']) ? $row['Attachment'] : substr($row['Attachment'], (strrpos($row['Attachment'], '/')+1) ))."</a>"; } ?></div></td>
                        <td align=left  valing="top"><div align="center"><?php  if($row['LogDate']!='') { echo date('d-M-Y H:i:s', strtotime($row['LogDate'])); } ?> </div></td>
                        <td align=left  valing="top"><div align="center"><?php  echo getUserFullName($row['LogUser']); ?> </div></td>
						<?php  /*<td align=left  valing="top"><div align="center"><?php  if(eregi("^(([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+([;.](([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+)*$", $row['Action'])) { echo $row['Action'];} ?> </div></td>*/ ?>
                        <td align=left  valing="top"><div align="center"><?php  if(substr_count($row['Action'],"@")) { echo $row['Action'];} ?> </div></td>
					  </tr>
                        <?php  } } else {
                          echo '<tr><td align="center" colspan="7" style="height:30px;" class="TOdd">No log is avaliable </td></tr>';

                        } ?>
                    </table>
                    <table id="EventLogEditTable" cellpadding="0" cellspacing="0" border="1" totalrow="1" width="600" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
                      <tr class='THeader' >
                        <td colspan="6" >Invoice Settlement Event Log</td>
                      </tr>
                      
           
                     
                      <tr class="EventLogOddRow" rownum="1" >
                        <td>Event/Doc Type :</td>
                        <td >
                          <select name="LogDocType[]">
                            <option value="" ></option>
                            <?php  echo getLogDocType('Y') ?>
                          </select>
                        </td>
                      </tr>
                      <tr class="EventLogOddRow" rownum="1" >
                        <td>Event/Doc Details :</td>
                        <td><textarea name="LogDescription[]" cols="55" rows="3" ></textarea> </td>
                      </tr>
                      <tr class="EventLogOddRow" rownum="1" >
                        <td>Attachment :</td>
                        <td align="left" >
                          <input type='hidden' name='LogAttachment[]' id='log_attm0' value=''/><table><tr><td><input type='button' name='uploadButton' value='Upload' onClick='javascript:openWindow("file_upload.php?atchName=log_attm&pathName=log_attm_path&indexValue=0",600,500,0,1)'></td><td><span id='log_attm_path0'></span><span id="swfUploadFileName_1" ></span>
                          <span style='display: none;' id="swfUploadObject_1"><span id="swfUploadButton_1"></span></span></td></tr></table>
                        </td>
                      </tr>
					  <tr class="EventLogOddRow" rownum="1" >
                        <td>Email Address : <br/></td>
                        <td><input type="hidden" name="LogEmailAddress[]"><input type='text' name='LogEmailUserName[]' size='55' disabled /> <a href="javascript:openWindow('<?php echo $insight_root?>/pctCommon/GetMgtToEventLog.php?FormName=Input&FieldID=LogEmailAddress[]&FieldName=LogEmailUserName[]&ID=0',300,200,1,1)"><img src="<?php echo $insight_root?>/Lib/search.gif" style="border-width:0px"></a> <a href="javascript:clearEventLogEmail(0)"><img src="<?php echo $insight_root?>/Lib/del.gif" style="border-width:0px"></a></td>
                      </tr>
                      
                      <!--tr id="EventLogButtonRow" >
                        <td colspan="6" style="background-color:#cccccc; padding-left:20px;">
                          <input type="button" value="Add more" onClick="EventLogMoreRow(this)" />
                          <input type="text" value="1" style="width:30px" />
                          Items
                        </td>
                      </tr-->
                      
                    </table>
                  </td>
                </tr>
				 <?php  if ($id == 0 ) { ?><script type="text/javascript" >setObjectReadonly($("#InvHdrEditTable SELECT[id='Verified_1']"));setObjectReadonly($("#InvHdrEditTable SELECT[id='Verified_7']"));document.getElementById("Verified_7_asterisk").style.display = "none"</script><tr><td colspan="4" align=center><br><br> <input type="button" onClick="return checkFormNewInv();" value="Save" /></td></tr>
				 <?php  } ?>
				 <?php  if ($id <> 0 ) { ?>
                <tr>
                  <td align="center"  colspan="4" style="padding-top:10px" >
                    <fieldSet>
						<span class="PageButtonArea" >
						<input type="hidden" id="is_atf_pr" name="is_atf_pr" value="false" />
						<?php  if ($ViewOnly != '1'){ ?>
						<input type="button" onClick="confirmSubmit('Save');setTimeout('checkForm(\'Save\')',500);" value="Save" />
						<?php 

							//$CNCS = $InvHeaderData['CNCurrentStep'];
							//$CNCS = '1';
							
							echo "<input type='hidden' name='RoleCode' id='RoleCode' value='".$RoleCode."' />";
							
							//echo "InvCurrentStep = ".$InvCS.", RoleCode = ".$RoleCode.", ROLE = ".$Role;
							
							switch ($RoleCode)
								{
								case 'ISC':									
									if($InvCS == '1'){
										//echo "<span id='SubmitISbtn'><input type='button' onclick='SaveInvoiceLineStep(this)' value='Submit IS' seq='1' /></span>";
										?>
										<span id="SubmitISbtn"><input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php  echo $InvCS ?>\')',500);" value="Submit IS" seq="<?php  echo $InvCS ?>" /></span>			
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderCancelReason()',500);" value="Cancel IS" />
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderRejectReason()',500);" value="Reject IS" />
										<!--input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('GeneratePR()',500);" value="Generate PR" /-->
										<?php 
									}					
									break;
								case 'ISV':
									if($InvCS == '4'){
										//echo "<input type='button' onclick='SaveInvoiceLineStep(this)' value='Confirm IS' seq='2' />";
										?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php  echo $InvCS ?>\')',500);" value="Confirm IS" seq="<?php  echo $InvCS ?>" />	
										<!--input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('GeneratePR()',500);" value="Generate PR" /-->
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderDenyReason(<?php  echo $InvCS ?>)',500);" value="Deny IS" seq="<?php  echo $InvCS ?>"/>
										<?php  
									}
									/*
									if($InvCS > '1' && $InvCS <= '3'){
									//if($InvCS > '1' && $InvCS <= '10'){
										echo "<input type='button' onclick='checkHeaderDenyReason();' value='Deny IS' />";
									}
									*/
									break;
								case 'ISVC':
									if($InvCS == '3'){
										?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php  echo $InvCS ?>\')',500);" value="Confirm IS" seq="<?php  echo $InvCS ?>" />	
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderDenyReason(<?php  echo $InvCS ?>)',500);" value="Deny IS" seq="<?php  echo $InvCS ?>"/>
										<?php 
									}
									break;
								case 'ISPA':
									if($InvCS == '7'){
										?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php  echo $InvCS ?>\')',500);" value="Approve IS" seq="<?php  echo $InvCS ?>" />
										<?php  
									}									
									if($InvCS == '3' || ($InvCS > '4' && $InvCS <= '7')){
									?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderDenyReason(<?php  echo $InvCS ?>)',500);" value="Deny IS" seq="<?php  echo $InvCS ?>"/>
									<?php 
									}
									break;
								case 'ISPP':
									//if($InvCS == '3' && $CNCS){
									if($InvCS == '10'){
										?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php  echo $InvCS ?>\')',500);" value="Verify IS" seq="<?php  echo $InvCS ?>" name="btnFinVerify" id="btnFinVerify" />
										<?php  
									}									
									if($InvCS == '3' || ($InvCS > '4' && $InvCS <= '10')){
									?>
										<input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkHeaderDenyReason(<?php  echo $InvCS ?>)',500);" value="Deny IS" seq="<?php  echo $InvCS ?>"/>
									<?php 
									}									
									break;
								default:
								  echo "";
								}
						} else {
							echo "<input type='hidden' name='RoleCode' id='RoleCode' value='ISO' />";
						}//end view only
						?>						
						<input type="button" onClick="window.open('print.php?id=<?php  echo $id; ?>')" value="Print IS"/>
						<input type="button" onClick="confirmExit();" value="Exit" />
						</span>
                    </fieldSet>
                  </td>
                </tr>
                <tr>
                  <td colspan="4">
                    <div id="ContentOuterDiv_1" class="ContentOuterDiv" >
                      <div onClick="SelectListPart(1)" class="ListHeader" id="ListHeader_1">
                      
					    <table cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td align="left">
                                                        
<strong>&nbsp;Line Item</strong>

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Page: 
<?php  ################EDITED BY JOSEPH VILLANUEVA ######################### JMWORX &InvoiceLine=1&FROM=1&TO=1&AP=NotCall#ContentOuterDiv_1

?>
 
<select name="pageNo" id="pageNo" onFocus="pagingSelected=this.value" onChange="forpaging=true;fnOpenNormalDialog('payment.php?id=<?php  echo ($_GET['id'] ?? ""); ?>&pagefrom='+this.value+''); "> 
<?php   
$n_pages=0;
for($p=0;$p<$n_totalPages;$p++){ 
?>
<option value="<?php  echo $n_pages; ?>" <?php  if(($_GET['pagefrom'] ?? 0)==$n_pages){ echo "selected"; } ?> ><?php  echo $p+1; ?></option>
<?php  
$n_pages=$n_pages+$n_rowsPerPage;
}?> 
</select><?php  echo " / ".$n_totalPages; ?>
  <input type="hidden" value="test" onClick="LineItemScroll('<?php  echo intval(($_GET['pagefrom'] ?? 0)+1); ?>');"> 
 <?php  ################EDITED BY JOSEPH VILLANUEVA ######################### END ?>                                                        

                                                        
                            </td>
                            <td align="right"><?php  if($Role=="Creator" && $InvCS =="1" && $ViewOnly != '1'){ ?>
                            <input type="button" onClick="AddInvoiceLine(1)" value="Insert Item" />
                              <input type="button" onClick="AddInvoiceLine(2)" value="Append Item" />
							  <input type="button" onClick="CopyInvoiceLine()" value="Copy Item" />
                              <input type="button" value="Delete Item" onClick="MoveInvoiveDataAsk()" />
							  <?php  } ?>
                            </td>
                          </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContentHeader_1" style="height:34px; overflow-x:hidden; "  >
                        <table id="DataTableLevel2Header" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" >
                          <tr>
                            <th style="padding:0px;margin:0px" ><div class="column_InvoiceLine">Item</div></th>
                            <th><div class="column_LineStatus" >Item Status</div></th>
                            <th><div class="column_VendorRef">Vendor Reference</div></th>
                            <th><div class="column_PONum">PO Number</div></th>
                            <th><div class="column_PeriodFrom">Period From</div></th>
                            <th><div class="column_PeriodTo">Period To</div></th>
                            <th><div class="column_Description">Item Description</div></th>
                            <th><div class="column_InvAmount">Charged Amount</div></th>
                            <th><div class="column_InvoiceAmountUSD">Charged Amount (USD)</div></th>
                            <th><div class="column_PaidAmount">Paid Amount</div></th>
                            <th><div class="column_PaidAmountUSD">Paid Amount (USD)</div></th>
							<th><div class="column_PaymentAmount">Payment Amount</div></th>
                            <th><div class="column_PaymentAmountUSD">Payment Amount (USD)</div></th>							
                            <th><div class="column_DisputeAmount">Disputed amount</div></th>
							<th><div class="column_DisputeAmountUSD">Disputed amount (USD)</div></th>
							<th><div class="column_CNOffSetAmount">Credit note offset amount</div></th>
							<th><div class="column_CNOffSetAmountUSD">Credit note offset amount (USD)</div></th>
							<th><div class="column_InvWithHoldAmount">Withhold amount</div></th>
							<th><div class="column_InvWithHoldAmountUSD">Withhold amount (USD)</div></th>
                                                        <th><div class="column_GLCode">G/L Code</div></th>
                                                        <th><div class="column_ItemTaxCode">Item Tax Code</div></th>
                                                        <th><div class="column_ItemTaxAmt">Calculated Tax Amount</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onclick="SelectListPart(1)" class="ListContent" id="ListContent_1" style="border-bottom-width:0px;"
                           onscroll="InvoiceContentScroll(this)" >
                           
                         
						<table id="DataTableLevel2" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
							<tbody>
								<?php 
								
								if($InvLineDataPaging) {
								
								
							 
									$InvLineArr = [];
								 
								 
								foreach($InvLineDataPaging as $k=>$row) {	 								
									$randomrow = getRandomRow();
								 


								?>
<tr dataindex="<?php  echo $readLine=($row['InvoiceLine'] ?? 0) ?>" id="row_<?php  echo $randomrow; ?>" dataid="<?php  echo $row['ID'] ?>" currentstep="<?php  echo $row['CurrentStep'] ?>" status="<?php  echo $row['Status'] ?>" recordtype="<?php  echo $row['RecordType'] ?>" prid="<?php  echo $row['PRID'] ?>" onCLick="InvoiceLineOnClick(this,'<?php  echo ($row['RecordType']=='Charge')?'':'a'; ?>');">
	<td col_name="InvoiceLine" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div align="center" class="column_InvoiceLine" style="font-weight: bold;"><?php  if(($row['InvoiceLine'] ?? 0)){  $IsLineLastID=($row['InvoiceLine'] ?? 0); } echo ($row['InvoiceLine'] ?? 0) ?></div></td>
	<td col_name="LineStatus" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_LineStatus"><?php  echo $row['LineStatus'] ?></div></td>
	<td col_name="VendorRef" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_VendorRef"/><?php  echo $row['VendorRef'] ?></div></td>
	<td col_name="PONum" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PONum"><?php  echo $row['PONum'] ?></div></td>
	<td col_name="PeriodFrom" col_type="DATE" style="background-color: rgb(224, 224, 224);"><div class="column_PeriodFrom"><?php  echo $row['PeriodFrom'] ?></div></td>
	<td col_name="PeriodTo" col_type="DATE" style="background-color: rgb(224, 224, 224);"><div class="column_PeriodTo"><?php  echo $row['PeriodTo'] ?></div></td>
	<td col_name="Description" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_Description"><?php  echo $row['Description'] ?></div></td>
	<td col_name="InvAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvAmount"><?php  echo $row['InvAmount'] ?></div></td>
	<td col_name="InvoiceAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvoiceAmountUSD"><?php  echo $row['InvoiceAmountUSD'] ?></div></td>
	<td col_name="PaidAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaidAmount"><?php  echo $row['PaidAmount'] ?></div></td>
	<td col_name="PaidAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaidAmountUSD"><?php  echo $row['PaidAmountUSD'] ?></div></td>
	<td col_name="PaymentAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaymentAmount"><?php  echo $row['PaymentAmount'] ?></div></td>
	<td col_name="PaymentAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_PaymentAmountUSD"><?php  echo $row['PaymentAmountUSD'] ?></div></td>
	<td col_name="DisputeAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_DisputeAmount"><?php  echo $row['DisputeAmount'] ?></div></td>
	<td col_name="DisputeAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_DisputeAmountUSD"><?php  echo $row['DisputeAmountUSD'] ?></div></td>
	<td col_name="CNOffSetAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_CNOffSetAmount"/><?php  echo $row['CNOffSetAmount'] ?></div></td>
	<td col_name="CNOffSetAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_CNOffSetAmountUSD"><?php  echo $row['CNOffSetAmountUSD'] ?></div></td>
	<td col_name="WithHoldAmount" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvWithHoldAmount"/><?php  echo $row['WithHoldAmount'] ?></div></td>
	<td col_name="WithHoldAmountUSD" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_InvWithHoldAmountUSD"><?php  echo $row['WithHoldAmountUSD'] ?></div></td>
	<td col_name="GLCode" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_GLCode"><?php  echo $row['GLCode'] ?></div></td>
	<td col_name="ItemCreateUser" col_type="" style="display: none;"><div class="column_ItemCreateUser"><?php  echo $row['ItemCreateUser'] ?></div></td>
	<td col_name="ItemCreateDate" col_type="" style="display: none;"><div class="column_ItemCreateDate"><?php  echo $row['ItemCreateDate'] ?></div></td>
	<td col_name="ItemLastUpdUser" col_type="" style="display: none;"><div class="column_ItemLastUpdUser"><?php  echo $row['ItemLastUpdUser'] ?></div></td>
	<td col_name="ItemLastUpdDate" col_type="" style="display: none;"><div class="column_ItemLastUpdDate"><?php  echo $row['ItemLastUpdDate'] ?></div></td>
	<td col_name="PRRequester" col_type="SELECT" style="display: none;"><div class="column_PRRequester"/><?php  echo $row['PRRequester'] ?></div></td>
	<td col_name="PRID" col_type="" style="display: none;"><div class="column_PRID"/><?php  echo $row['PRID'] ?></div></td>
	<td col_name="VoucherNo" col_type="" style="display: none;"><div class="column_VoucherNo"><?php  echo $row['VoucherNo'] ?></div></td>
	<td col_name="ChargeQty" col_type="TEXT" style="display: none;"><div class="column_ChargeQty"><?php  echo $row['ChargeQty'] ?></div></td>
	<td col_name="TaxFlag" col_type="SELECT" style="display: none;"><div class="column_TaxFlag"><?php  echo $row['TaxFlag'] ?></div></td>
	<td col_name="RecordType" col_type="" style="display: none;"><div class="column_RecordType"><?php  echo $row['RecordType'] ?></div></td>
        <td col_name="ItemTaxCode" col_type="" style="display: none;"><div class="column_ItemTaxCode"><?php  echo $row['ItemTaxCode'] ?></div></td>
        <!--<td col_name="ItemTaxAmt" col_type="" style="display: none;"><div class="column_ItemTaxAmt"><?php  echo $row['ItemTaxAmt'] ?> (<?php  echo ($row['TaxAccount'] ?? "") ?>)</div></td>-->
        <td col_name="ItemTaxAmt" col_type="" style="display: none;"><div class="column_ItemTaxAmt"><?php  echo $row['ItemTaxAmt'] ?></div></td>
        <!--<td col_name="TaxAccount" col_type="" style="display: none;"><div class="column_TaxAccount"><?php  echo ($row['TaxAccount'] ?? "") ?></div></td>-->
        <?php  if (($row['ReverseTaxAccount'] ?? "") != '') { ?>        
        <!--<td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"><?php  echo $row['ReverseTaxAmt'] ?> (<?php  echo $row['ReverseTaxAccount'] ?>)</div></td>-->
        <td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"><?php  echo $row['ReverseTaxAmt'] ?></div></td>
        <?php  } else {?>
        <td col_name="ReverseTaxAmt" col_type="" style="display: none;"><div class="column_ReverseTaxAmt"></div></td>
        <?php  } ?>
        <td col_name="NonDeductAccount" col_type="" style="display: none;"><div class="column_NonDeductAccount"><?php  echo ($row['NonDeductAccount'] ?? "") ?></div></td>
</tr>
								<?php  
									$InvLineArr[$k]['ID'] = $row['ID'];
									$InvLineArr[$k]['InvoiceLine'] = ($row['InvoiceLine'] ?? 0);
									$InvLineArr[$k]['RowID'] = $randomrow;
                                    $InvLineArr[$k]['InvAmount'] = $row['InvAmount'];
									$InvLineArr[$k]['ItemTaxCode'] = $row['ItemTaxCode'];
                                                                        
								} } ?>
							</tbody>
						</table>
                      </div>
                      <div onClick="SelectListPart(1)" class="ListContent" id="ListEditPage_1"
                           style="overflow:auto; height:auto; padding-top:20px; " >
                        <table id="InvoiveEditDataTable" width="94%" border="0" style="margin-left:30px;" >
						  <tr><td><table id="InvLineEditTable" width="100%" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
                          <tr class="edit_row" >
                            <td width="20%">Vendor Reference :</td>
                            <td width="40%"  col_type="TEXT" col_name="VendorRef"><input type="text" onFocus="SetOldValueToAttribute(this)" /> <span style='font-size:0.7em;'>(Vendor circuit ID / order reference)</span></td>
                            <td width="25%">Charged Amount :<font color="red"> * </font></td>
                            <td width="15%" col_type="TEXT" col_name="InvAmount">
                              <input type="text" onChange="CalculateTotalChargedAmount(overallMinAmount,true,$(this).attr('oldvalue'),this.value)" onBlur="checkChargedAmount(this);setDefaultGLCode(this);CalculateLeavel2InvoiceAmountUSD();CalculateInvoiceLineTotalAmount($(this).attr('oldvalue2'),'InvAmount',this.value);calItemTaxAmount($('#InvoiveEditDataTable .edit_row td[COL_NAME=ItemTaxCode] SELECT').val());upTotalChgTaxAmount($(this).attr('oldvalue2'),this.value);updateTaxCodeList(this.value,'<?php  echo $InvHeaderData['SignedCo']?>',$('#InvoiveEditDataTable .edit_row td[COL_NAME=ItemTaxCode] SELECT').val());" onFocus="checkCurrency(this);SetOldValueToAttribute(this);SetCurrentValueToAttribute(this);" />
                            </td>
                          </tr>
                          <tr class="edit_row">
                            <td >PO Number :</td>
                            <td col_type="TEXT" col_name="PONum">
                               <input type="text" onFocus="SetOldValueToAttribute(this)"/>
                            </td>
                            <td>Charged Amount USD :</td>
                            <td col_name="InvoiceAmountUSD"  ></td>
                          </tr>
                          <tr class="edit_row" >
                            <td>Period From :</td>
                            <td col_type="DATE" col_name="PeriodFrom" >
                              <div id="PeriodFromDiv"><script type="text/javascript">dateInput('PeriodFromDiv', 'PeriodFrom:SetOldValueToAttribute;CalculateDateQuantity()', '')</script></div>
                            </td>
							<td>Paid amount :</td>
                            <td col_type="LABEL" col_name="PaidAmount">
                            </td>
                          </tr>
                          <tr class="edit_row" >
                            <td>Period To :</td>
                            <td col_type="DATE" col_name="PeriodTo">
                              <div id="PeriodToDiv"><script type="text/javascript">dateInput('PeriodToDiv', 'PeriodTo:SetOldValueToAttribute;CalculateDateQuantity()', '')</script></div>
                            </td>
                            <td>Paid amount USD :</td>
                            <td col_type="LABEL" col_name="PaidAmountUSD">&nbsp;</td>
                          </tr>
						  <tr class="edit_row" >
                            <td>Quantity :</td>
                            <td col_type="TEXT" col_name="ChargeQty">
								<input type="text"/>
							</td>
							<td>Payment amount :</td>
                            <td col_type="LABEL" col_name="PaymentAmount"><span id="PaymentAmount" ></span></td>                            
                          </tr>
                          <tr class="edit_row" >
                            <td>Item Description :<font color="red"> * </font></td>
                            <td col_type="TEXTAREA" col_name="Description">
                              <textarea style="width:280px; height:60px;" onFocus="SetOldValueToAttribute(this)" ></textarea>
                            </td>
							<td valign="top">Payment amount USD :</td>
                            <td valign="top" col_type="LABEL" col_name="PaymentAmountUSD" onfocus="SetOldValueToAttribute(this)">&nbsp;</td>                               
                          </tr>						  
                          <tr class="edit_row" >
                            <td>Item Status :</td>
                            <td col_type="LABEL" col_name="LineStatus" ></td>
							<td>Dispute amount :<input type="button" class="LineStatusButtom" onClick="CalculateLeavel2DisputeAmount()" value="Calculate" button="Calculate" style="display:none"/></td>
							<td col_type="TEXT" col_name="DisputeAmount">
                                <input type="text" onBlur="CalculateLeavel2DisputeAmountUSD();" onFocus="SetOldValueToAttribute(this);" />
                            </td>                           
                          </tr>
						  <tr class="edit_row" >
                            <td>Create User :</td>
                            <td col_type="LABEL" col_name="ItemCreateUser">&nbsp;</td> 
							<td>Dispute amount USD :</td>
                            <td col_type="LABEL" col_name="DisputeAmountUSD">&nbsp;</td>                            
                          </tr>
						  <tr class="edit_row" >
                            <td>Create Date :</td>
                            <td col_type="LABEL" col_name="ItemCreateDate">&nbsp;</td> 
							<td>Credit note offset amount :</td>
                            <td col_type="LABEL" col_name="CNOffSetAmount">&nbsp;</td>                          
                          </tr>
						  <tr class="edit_row" >
                            <td>Last Update User :</td>
                            <td col_type="LABEL" col_name="ItemLastUpdUser">&nbsp;</td>
							<td>Credit note offset amount USD :</td>
                            <td col_type="LABEL" col_name="CNOffSetAmountUSD">&nbsp;</td>							                            
                          </tr>
						  <tr class="edit_row" >
                            <td>Last Update Date :</td>
                            <td col_type="LABEL" col_name="ItemLastUpdDate">&nbsp;</td>
							<td>Withhold amount :</td>
                            <td col_type="LABEL" col_name="WithHoldAmount">&nbsp;</td>							                            
                          </tr>
						  <tr class="edit_row" >
                            <td>Transaction Cost :</td>
                            <td col_type="SELECT" col_name="TaxFlag" id='TaxFlag'><select id="tcost" onFocus="SetOldValueToAttribute(this)" onChange="calItemTaxAmount($('#InvoiveEditDataTable .edit_row td[COL_NAME=ItemTaxCode] SELECT').val());">
								<option value=""></option>
									<?php  echo getISTrxCodeList('Y'); ?>
								</select>
							</td>
                          	<td>Withhold amount USD :</td>
                            <td col_type="LABEL" col_name="WithHoldAmountUSD">&nbsp;</td>	
                          </tr>	
						  <tr class="edit_row" >                            
							<td id="GLCodeCol1">G/L Code :<font color="red"> * </font></td>
                            <td col_type="TEXT" col_name="GLCode" id="GLCodeCol2">								
								<input type="text" disabled onChange="checkGLAC(this,this.value)"/><!--a href="javascript:void(0)" onClick="getGLCode(this)" id="GLCodebutton"><img src="searchbutton.gif" style="border-width:0px;" /></a-->
							</td>
							<td>PR ID :</td>
                            <td col_type="LABEL" col_name="PRID"></td>                            
                          </tr>
						  <tr class="edit_row" >
                            <td>Tax Code :</td>
                            <td col_type="SELECT" col_name="ItemTaxCode" id="ItemTaxCode"><select id="ITCList" onFocus="SetOldValueToAttribute(this)" onChange="calItemTaxAmount(this.value);">
                                    <option value=""></option>
                                    <?php  
                                        //$ChargeType = 'Charge';
                                    
                                        if (isset($InvLineArr[$k]['InvAmount']) && $InvLineArr[$k]['InvAmount'] < 0) {
                                            $ChargeType = 'CreditNote';
                                        } else {
                                            $ChargeType = 'Charge';
                                        
                                        }
                                        //echo getTaxCodeList($ChargeType, $InvHeaderData['SignedCo'],'Y');
                                        echo getTaxCodeList('', $InvHeaderData['SignedCo'] ?? 0,'Y',($InvLineArr[$k]['ItemTaxCode'] ?? ""));
                                    ?>
                                </select>                            
                            
                            </td>
							<td>Requester :</td>
                            <td col_type="SELECT" col_name="PRRequester" id='PRRequester'><select onFocus="SetOldValueToAttribute(this)">
									<?php  echo getRequesterList('Y'); ?>
								</select>
							</td>                          
                          </tr>
						  <tr class="edit_row" >
                            <td>Calculated Tax Amount :</td>
                            <td col_type="LABEL" col_name="ItemTaxAmt"></td>   
							<td>Voucher No :</td>
                            <td col_type="LABEL" col_name="VoucherNo">&nbsp;</td>                        
                          </tr>	
<!--                          
						  <tr class="edit_row" >                          
                            <td>Tax Account:</td>
                          <td col_type="LABEL" col_name="TaxAccount"></td>   
                          <td></td>   
                          <td></td>
                          </tr>	                          
-->
						  <tr class="edit_row" >                          
                            <td>Reverse Tax Amount :</td>                                                      
                          <td col_type="LABEL" col_name="ReverseTaxAmt"></td>   
                          <td></td>
                          <td></td>
                          </tr>	                          
<!--                          
						  <tr class="edit_row" >                          
                            <td>Non Deduct Account:</td>                                                      
                          <td col_type="LABEL" col_name="NonDeductAccount"></td>   
                          <td></td>
                          <td></td>
                          </tr>	                          
-->                          
                          
						  </table></td></tr>						  
                          <tr>
                            <td colspan="4">
                              <table id="InvEventLogListTable" border=0 cellpadding="0" cellspacing="1" style="margin-top:10px;" >
                                <tr class='THeader'>
                                  <td height="23" colspan="8" align=left  valing="top" style="padding-left:5px;"><strong>Line Item Event Log</strong></td>
                                </tr>
                                <tr bgcolor="#999999" >
                                  <td height="23" align=left  valing="top" width="50" ><div style="text-align:center;" ><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                                  <td align="left" valing="top" width="100" ><div style="text-align:center;"><strong><font size=1 color='#FFFFFF'>Event/Doc Type</font></strong></div></td>
                                  <td align="left" valing="top" width="220" ><div style="text-align:center;"><strong><font size=1 color='#FFFFFF'>Event/Doc Details</font></strong></div></td>
                                  <td align="left" valing="top" width="180" ><div style="text-align:center;"><strong><font color="#FFFFFF" size="1">File Attachment</font></strong></div></td>
                                  <td align="left" valing="top" width="120" ><div style="text-align:center;"><strong><font color="#FFFFFF" size="1">Create Date</font></strong></div></td>
                                  <td align="left" valing="top" width="130" ><div style="text-align:center;"><strong><font color="#FFFFFF" size="1">Create User</font></strong></div></td>
								  <td align="left" valing="top" width="130" ><div style="text-align:center;"><strong><font color="#FFFFFF" size="1">Email</font></strong></div></td>
                                </tr>
                                <?php 
                                if($InvEventLogData) {
                                  $logCount = 1;
                                  foreach($InvEventLogData as $row) {
                                    $className = ($logCount%2==1)?"TOdd":"TEven";
                                ?>
                                <tr class="<?php  echo $className; ?>" refid="<?php  echo $row['ReferenceID'];?>" style="display:none;" >
                                  <td height="23" align=left  valing="top"><div style="text-align:center;"><?php  echo $logCount++; ?></div></td>
                                  <td align=left  valing="top" id="InvEventLogDocType"><div style="text-align:center;" ><?php  echo ($row['DocTypeDesc']=='')?$row['DocType']:$row['DocTypeDesc']; ?></div></td>
                                  <td align=left  valing="top"><div style="text-align:left;" > <?php  echo $row['Description'] ?> </div></td>
                                  <td align=left  valing="top"><div style="text-align:center;" > <?php  if($row['Attachment']!='') { echo "<a href=javascript:openWindowForAttachment('".getFileLoc($row['Attachment'],$row['Original_file'])."')>".(isset($row['Original_file']) ? $row['Attachment'] : substr($row['Attachment'], (strrpos($row['Attachment'], '/')+1) ))."</a>"; } ?></div></td>
                                  <td align=left  valing="top"><div style="text-align:center;" > <?php  if($row['LogDate']!='') { echo date('d-M-Y H:i:s', strtotime($row['LogDate'])); } ?> </div></td>
                                  <td align=left  valing="top"><div style="text-align:center;" > <?php  echo getUserFullName($row['LogUser']); ?> </div></td>
								  <?php  /*<td align=left  valing="top"><div style="text-align:left;" > <?php  if(eregi("^(([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+([;.](([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+)*$", $row['Action'])) { echo $row['Action'];} ?> </div></td> */ ?>
                                  <td align=left  valing="top"><div style="text-align:left;" > <?php  if(substr_count($row['Action'],"@")) { echo $row['Action'];} ?> </div></td>
								</tr>
                                <?php  } } ?>
                              </table>
                              <table id="InvEventLogEditTable" cellpadding="0" cellspacing="0" border="1" width="600" totalrow="<?php  echo count($InvLineArr); ?>" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
                                <tr class='THeader' >
                                  <td colspan="6" style="padding-left:5px;" >  Line Item Event Log </td>
                                </tr>
								<?php  
								$InvLogDocTypeOption = getISLin('Y');
								foreach($InvLineArr as $row) { 
									$randomLogRowID = time().mt_rand(10000, 99999);
								?>
<tr rownum="<?php  echo ($row['InvoiceLine'] ?? 0) ?>" parentdataid="<?php  echo $row['ID'] ?>" parentid="row_<?php  echo $row['RowID'] ?>" id="row_<?php  echo $randomLogRowID; ?>" class="EventLogOddRow" style="display: none;">
	<td>Event/Doc Type :</td>
	<td>
		<select name="InvLogDocType[]">
			<option value=""/></option>
			<?php  echo $InvLogDocTypeOption; ?>
		</select>
	</td>
</tr>

<tr rownum="<?php  echo ($row['InvoiceLine'] ?? 0) ?>" parentdataid="<?php  echo $row['ID'] ?>" parentid="row_<?php  echo $row['RowID'] ?>" class="EventLogOddRow" style="display: none;">
	<td>Event/Doc Details : </td>
	<td>
		<textarea rows="3" cols="55" name="InvLogDescription[]"/></textarea>
	</td>
</tr>

<tr rownum="<?php  echo ($row['InvoiceLine'] ?? 0) ?>" parentdataid="<?php  echo $row['ID'] ?>" parentid="row_<?php  echo $row['RowID'] ?>" class="EventLogOddRow" style="display: none;">
	<td>Attachment :</td>
	<td align="left">
		<input type="hidden" value="" name="InvLogAttachment[]" id="inv_attm<?php  echo ($row['InvoiceLine'] ?? 0) ?>"/>
		<table><tr><td><input type="button" name="uploadButton" value="Upload" onClick="javascript:openWindow('file_upload.php?atchName=inv_attm&pathName=inv_attm_path&indexValue=<?php  echo ($row['InvoiceLine'] ?? 0) ?>',600,500,0,1)"><input style="display: none;" type="" name="dummy"></td><td><span id="inv_attm_path<?php  echo ($row['InvoiceLine'] ?? 0) ?>"></span>
		<span id="InvUploadFileName_<?php  echo ($row['InvoiceLine'] ?? 0)+1 ?>"></span>
		<span style="display: none;" id="InvUploadObject_<?php  echo ($row['InvoiceLine'] ?? 0)+1 ?>">
		<span id="InvUploadButton_<?php  echo (($row['InvoiceLine'] ?? 0) ?? 0)+1 ?>"></span>
		</span>
		</td></tr></table>
	</td>
</tr>

<tr rownum="<?php  echo ($row['InvoiceLine'] ?? 0) ?>" parentdataid="<?php  echo $row['ID'] ?>" parentid="row_<?php  echo $row['RowID'] ?>" class="EventLogOddRow" style="display: none;">
	<td>Email Address :</td>
	<td>
		<input type="hidden" name="InvLogEmailAddress[]"><input type='text' name='InvLogEmailUserName[]' size='55' disabled /> <a href="javascript:openWindow('<?php echo $insight_root?>/pctCommon/GetMgtToEventLog.php?FormName=Input&FieldID=InvLogEmailAddress[]&FieldName=InvLogEmailUserName[]&ID=<?php  echo (($row['InvoiceLine'] ?? 0)-1) ?>',300,200,1,1)"><img src="<?php echo $insight_root?>/Lib/search.gif" style="border-width:0px"></a> <a href="javascript:clearInvEventLogEmail(<?php  echo (($row['InvoiceLine'] ?? 0)-1) ?>)"><img src="<?php echo $insight_root?>/Lib/del.gif" style="border-width:0px"></a>
	</td>
</tr>
								<?php  } ?>
								<tr id="InvEventLogButtonRow"  >
								  <td colspan="6" style="background-color:#cccccc; padding-left:20px;">
									<input type="button" value="Add more" onClick="InvEventLogMoreRow(this)" />
									<input type="text" value="1" style="width:30px" />
									Items
								  </td>
								</tr>
                              </table>
                            </td>
                          </tr>
                          <?php  if ($ViewOnly != '1'){ ?>
						  <tr>
                            <td colspan="4" align="center" style=" padding-top: 20px;" >
                              <fieldSet class="PageButtonArea21" >	   				   
							   <span id='SubmitItembtn'><input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'1\',\'1\')',500);" seq="1" value="Submit" class="LineStatusButtom" style="display:none" button="Submit" /></span>							   
							   <input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkForm(\'SaveInvoiceLineStep\',\'1\',\'<?php  echo $RoleSequence ?>\')',500);" seq="<?php  echo $RoleSequence; ?>" value="Confirm" class="LineStatusButtom" style="display:none" button="Confirm" />
							   <input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkDenyReason(<?php  echo $RoleSequence ?>)',500);" value="Deny" seq="<?php  echo $RoleSequence; ?>" style="display:none" class="LineStatusButtom" button="Deny" />
							   <?php  if($Role == "Functional Verifier"){ ?>
							   <input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkWithdrawReason(10)',500);" value="Withdraw" seq="<?php  echo $RoleSequence; ?>" style="display:none" class="LineStatusButtom" button="Withdraw" />
							   <?php  } ?>
							   <input type="button" onClick="if(confirmSubmit('',this)==false){return false};setTimeout('checkOnHoldReason()',500);" value="On-Hold Item" style="display:none" class="LineStatusButtom" button="Hold" />							   
                              </fieldSet>
                              <fieldSet class="PageButtonArea23" >
                              
							  <input type="button" onClick="confirmSubmit('Save');setTimeout('checkForm(\'Save\')',500);" value="Save" />
                              
							  <input type="button" onClick="SearchLevel3CostItem()" value="Search Cost Item"  class="LineStatusButtom" button="SearchCostItem" style="display:none"/>
							  <input type="button" onClick="SearchLevel3CNCostItem()" value="Search Original Invoice"  class="LineStatusButtom" button="SearchOriginalInvoice" style="display:none"/>
                              <!--<?php  if(($Role == "Creator" || $Role == "Functional Verifier") && ($InvCS == "1" || $InvCS == "2")){ ?>
							  <input type="button" onclick="LoadCostItemInfo()" value="Search Cost Item" style="width:120px;" />
							  <?php  } ?>-->
                              </fieldSet>
                            </td>
                          </tr>
						  <?php  } ?>
                        </table>
                        <br />&nbsp;
                      </div>
                    </div>
                  </td>
                </tr>
<script>CalculateTotalChargedAmount(overallMinAmount,false);</script>
                <tr id="DataTableLevel3TR">
                  <td colspan="4" >
                    <br /><br />
                    <div id="ContentOuterDiv_2" class="ContentOuterDiv" >
                      <div onClick="SelectListPart(2)" class="ListHeader" id="ListHeader_2">
                        <table id="DataTableLevel3ButtonTable" width="100%" cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td height="23" align="left" colspan="7"><strong> Cost Item Infomation</strong></td>
                            <td align="right">
                              <!-- <input type="button" onclick="AddCostItemLine()" value="Add Row" class="LineStatusButtom" button="AddCostItem" style="display:none"/> -->
                              &nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="button" onClick="MoveCostItemLineAsk()" value="Delete" class="LineStatusButtom" button="DeleteCostItem" style="display:none"/>
                              &nbsp;&nbsp;&nbsp;&nbsp;
                            </td>
                          </tr>
                        </table>
                      </div>
                      <!-- <div onclick="SelectListPart(2)" class="ListContent" id="ListContent_2"> -->
                      <div class="ListContent" id="ListContentHeader_2" style="height:54px; overflow-x:hidden; " >
                        <table id="DataTableLevel3Header" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
                          <tr dataindex="" style="height:20px;" >
                            <th colspan="7" style="height:20px;" >&nbsp;</th>
                            <th colspan="5" style="height:20px;" ><div style="text-align: center;">Order Information</div></th>

                            <th colspan="3" style="height:20px;" ><div style="text-align: center;">Receipt Information</div></th>
                            <th colspan="3" style="height:20px;" ><div style="text-align: center;">Settled Information</div></th>
                            <th colspan="3" style="height:20px;" ><div style="text-align: center;">Pay This Time</div></th>
							<th colspan="4" style="height:20px;" ><div style="text-align: center;">User</div></th>
                          </tr>
                          <tr dataindex="" >
                            <th ><div class="column_Item" >Num</div></th>
							<th><div class="column_CostType">Cost Type</div></th>
                            <th><div class="column_CostItemID">Cost Item ID</div></th>
                            <th><div class="column_VendorCircuitID">Vendor Circuit ID</div></th>
							<th><div class="column_VendorRefNo">Vendor Order Ref. Number</div></th>
                            <th><div class="column_PONumber">PO Number</div></th>
							<th><div class="column_POLineNum">PO Line Item</div></th>
                            <th><div class="column_OrCurrency">Currency</div></th>
                            <th><div class="column_OrUnitPrice">Unit Price</div></th>
                            <th><div class="column_OrQuantity">Quantity</div></th>
                            <th><div class="column_OrAmount">Amount</div></th>
                            <th><div class="column_OrAmountUSD">Amount USD</div></th>
                            <th><div class="column_ReQuantity">Quantity</div></th>
                            <th><div class="column_ReAmount">Amount</div></th>
                            <th><div class="column_ReAmountUSD">Amount USD</div></th>
                            <th><div class="column_SeQuantity">Quantity</div></th>
                            <th><div class="column_SeAmount">Amount</div></th>
                            <th><div class="column_SeAmountUSD">Amount USD</div></th>
                            <th><div class="column_PaQuantity">Quantity*</div></th>
                            <th><div class="column_PaAmount">Amount*</div></th>
                            <th><div class="column_PaAmountUSD">Amount USD</div></th>
							<th><div class="column_CreateUser">Create User</div></th>
							<th><div class="column_CreateDate">Create Date</div></th>
							<th><div class="column_LastUpdUser">Last Update User</div></th>
							<th><div class="column_LastUpdDate">Last Update Date</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onClick="SelectListPart(2)" class="ListContent" id="ListContent_2" style="border-bottom-width:0px;"
                           onscroll="CostItemContentScroll(this)" >
						<table id="DataTableLevel3" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
							<tbody>
								<?php 
								if($VchLineData) {
									$CILineArr = [];
								foreach($VchLineData as $k=>$row) {									
									$randomrow = getRandomRow();
									$parentid = getParentId($row['InvLineID'], $InvLineArr);
								?>
		<tr dataindex="<?php  echo $k; ?>" id="row_<?php  echo $randomrow; ?>" parentid="row_<?php  echo $parentid; ?>" dataid="<?php  echo $row['ID'] ?>" parentdataid="<?php  echo $row['InvLineID'] ?>" onClick="SelectContentRow(this,''); SelectReceivingRow('');" style="display: none;">
			<td col_name="Item" col_type=""><div class="column_Item" style="text-align: center; font-weight: bold;"><?php  echo $k+1; ?></div></td>
			<td col_name="CostType" col_type=""><div class="column_CostType"><?php  echo $row['CostType'] ?></div></td>
			<!--<td col_name="CostItemID" col_type="TEXT"><div class="column_CostItemID"><input type="text" readonly="readonly" id="<?php  echo getElementObjectId(); ?>" class="class_CostItemID" value="<?php  echo $row['CostItemID'] ?>"/></div></td>-->
			<td col_name="CostItemID" col_type="URL"><div class="column_CostItemID"><a href="javascript:openWindow('CI_popup.php?CIID=<?php  echo $row['CostItemID']; ?>',800,300,0,1)"><?php  echo $row['CostItemID'] ?></a></div></td>			
			<td col_name="VendorCircuitID" col_type=""><div class="column_VendorCircuitID"><?php  echo $row['VendorCircuitID'] ?></div></td>
			<td col_name="VendorRefNo" col_type=""><div class="column_VendorRefNo"><?php  echo $row['VendorRefNo'] ?></div></td>
			<td col_name="PONumber" col_type=""><div class="column_PONumber"><?php  echo $row['PONumber'] ?></div></td>
			<td col_name="POLineNum" col_type=""><div class="column_POLineNum"><?php  echo $row['POLineNum'] ?></div></td>
			<td col_name="OrCurrency" col_type=""><div class="column_OrCurrency"><?php  echo $row['OrCurrency'] ?></div></td>
			<td col_name="OrUnitPrice" col_type=""><div class="column_OrUnitPrice"><?php  echo $row['OrUnitPrice'] ?></div></td>
			<td col_name="OrQuantity" col_type=""><div class="column_OrQuantity"><?php  echo $row['OrQuantity'] ?></div></td>
			<td col_name="OrAmount" col_type=""><div class="column_OrAmount"><?php  echo $row['OrAmount'] ?></div></td>
			<td col_name="OrAmountUSD" col_type=""><div class="column_OrAmountUSD"><?php  echo $row['OrAmountUSD'] ?></div></td>
			<td col_name="ReQuantity" col_type=""><div class="column_ReQuantity"><?php  echo $row['ReQuantity'] ?></div></td>
			<td col_name="ReAmount" col_type=""><div class="column_ReAmount"><?php  echo $row['ReAmount'] ?></div></td>
			<td col_name="ReAmountUSD" col_type=""><div class="column_ReAmountUSD"><?php  echo $row['ReAmountUSD'] ?></div></td>
			<td col_name="SeQuantity" col_type=""><div class="column_SeQuantity"><?php  echo $row['SeQuantity'] ?></div></td>
			<td col_name="SeAmount" col_type=""><div class="column_SeAmount"><?php  echo $row['SeAmount'] ?></div></td>
			<td col_name="SeAmountUSD" col_type=""><div class="column_SeAmountUSD"><?php  echo $row['SeAmountUSD'] ?></div></td>
			<td col_name="PaQuantity" col_type="TEXT"><div class="column_PaQuantity"><input type="text" id="<?php  echo getElementObjectId(); ?>" onBlur="ChangedLevel3Quantity(this)" onFocus="SetOldValueToAttribute_2(this)" class="class_PaQuantity" value="<?php  echo $row['PaQuantity'] ?>"/></div></td>
			<td col_name="PaAmount" col_type="TEXT"><div class="column_PaAmount"><input type="text" id="<?php  echo getElementObjectId(); ?>" onBlur="ChangedLevel3Amount(this)" onFocus="SetOldValueToAttribute(this)" class="class_PaAmount" value="<?php  echo $row['PaAmount'] ?>"/></div></td>
			<td col_name="PaAmountUSD" col_type=""><div class="column_PaAmountUSD"><?php  echo $row['PaAmountUSD'] ?></div></td>
			<td col_name="CreateUser" col_type=""><div class="column_CreateUser"><?php  echo $row['CreateUser'] ?></div></td>
			<td col_name="CreateDate" col_type=""><div class="column_CreateDate"><?php  echo $row['CreateDate'] ?></div></td>
			<td col_name="LastUpdUser" col_type=""><div class="column_LastUpdUser"><?php  echo $row['LastUpdUser'] ?></div></td>
			<td col_name="LastUpdDate" col_type=""><div class="column_LastUpdDate"><?php  echo $row['LastUpdDate'] ?></div></td>
			<td col_name="SignedCo" col_type="" style="display: none;"><div class="column_SignedCo"><?php  echo $row['SignedCo'] ?></div></td>
			<td col_name="VendorCode" col_type="" style="display: none;"><div class="column_VendorCode"><?php  echo $row['VendorCode'] ?></div></td>
			<td col_name="GLCode" col_type="" style="display: none;"><div class="column_GLCode"><?php  echo $row['GLCode'] ?></div></td>
		</tr>
								<?php  
									$CILineArr[$k]['ID'] = $row['ID'];
									$CILineArr[$k]['RowID'] = $randomrow;
								} } ?>
							</tbody>
						</table>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr id="DataTableLevel4TR">
                  <td colspan="4" >
                    <br /><br />
                    <div onclick="SelectListPart(3)"  id="ContentOuterDiv_3" class="ContentOuterDiv" >
                      <div onClick="SelectListPart(3)" class="ListHeader" id="ListHeader_3">
                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td align="left" colspan="7"><strong> Receiving Infomation</strong></td>
                          </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContentHeader_3" style="height:54px; overflow-x:hidden; " >
                        <table id="DataTableLevel4Header" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
                          <tr dataindex=""  style="height:20px;" >
                            <th class="ListContentTitle2" style="height:20px;" >&nbsp;</th>
                            <th colspan="4" class="ListContentTitle2" style="height:20px;" >Receipt Information</th>
                            <th colspan="2" class="ListContentTitle2" style="height:20px;" >Settled Information</th>
                            <th class="ListContentTitle2" style="height:20px;" >Pay This Time</th>
							<th colspan="4"class="ListContentTitle2" style="height:20px;" >User</th>
                          </tr>
                          <tr dataindex="" >
                            <th><div class="column_Item" >Num</div></th>
							<th><div class="column_ConfirmDate">Confirm Date</div></th>
                            <th><div class="column_ReDateFrom">Date From</div></th>
                            <th><div class="column_ReDateTo">Date To</div></th>
                            <th><div class="column_ReQuantity">Quantity</div></th>
                            <th><div class="column_SeQuantity">Settled Quantity</div></th>
                            <th><div class="column_SeRemainingQuantity">Remaining Quantity</div></th>
                            <th><div class="column_PaQuantity">Quantity*</div></th>
							<th><div class="column_CreateUser">Create User</div></th>
							<th><div class="column_CreateDate">Create Date</div></th>
							<th><div class="column_LastUpdUser">Last Update User</div></th>
							<th><div class="column_LastUpdDate">Last Update Date</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onClick="SelectListPart(3)" class="ListContent" id="ListContent_3" style="border-bottom-width:0px;"  onscroll="MatchReceivingContentScroll(this)">
                        <table id="DataTableLevel4" cellspacing="1" cellpadding="0" class="tableLevel"
                           style="margin:0px; padding:0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
						   	<tbody>
								<?php 
								if($MchLineData) {
								foreach($MchLineData as $j=>$row) {									
									$randomrow = getRandomRow();
									$parentid = getParentId($row['CIMatchID'], $CILineArr);
								?>
<tr dataindex="<?php  echo $j; ?>" id="row_<?php  echo $randomrow; ?>" parentid="row_<?php  echo $parentid; ?>" dataid="<?php  echo $row['ID'] ?>" parentdataid="<?php  echo $row['CIMatchID'] ?>" receiptid="<?php  echo $row['ReceiptID'] ?>" onClick="SelectContentRow(this,'');" style="display: none;">
	<td col_name="Item" col_type=""><div class="column_Item" style="text-align: center; font-weight: bold;"><?php  echo $j; ?></div></td>
	<td col_name="ConfirmDate" col_type=""><div class="column_ConfirmDate"><?php  echo $row['ConfirmDate'] ?></div></td>
	<td col_name="ReDateFrom" col_type=""><div class="column_ReDateFrom"><?php  echo $row['ReDateFrom'] ?></div></td>
	<td col_name="ReDateTo" col_type=""><div class="column_ReDateTo"><?php  echo $row['ReDateTo'] ?></div></td>
	<td col_name="ReQuantity" col_type=""><div class="column_ReQuantity"><?php  echo $row['ReQuantity'] ?></div></td>
	<td col_name="SeQuantity" col_type=""><div class="column_SeQuantity"><?php  echo $row['SeQuantity'] ?></div></td>
	<td col_name="SeRemainingQuantity" col_type=""><div class="column_SeRemainingQuantity"><?php  echo $row['SeRemainingQuantity'] ?></div></td>
	<td col_name="PaQuantity" col_type="TEXT"><div class="column_PaQuantity"><input type="text" id="<?php  echo getElementObjectId(); ?>" onBlur="ChangedLevel4Amount(this)" onFocus="SetOldValueToAttribute_2(this)" class="class_PaQuantity" value="<?php  echo $row['PaQuantity'] ?>" /></div></td>
	<td col_name="CreateUser" col_type=""><div class="column_CreateUser"><?php  echo $row['CreateUser'] ?></div></td>
	<td col_name="CreateDate" col_type=""><div class="column_CreateDate"><?php  echo $row['CreateDate'] ?></div></td>
	<td col_name="LastUpdUser" col_type=""><div class="column_LastUpdUser"><?php  echo $row['LastUpdUser'] ?></div></td>
	<td col_name="LastUpdDate" col_type=""><div class="column_LastUpdDate"><?php  echo $row['LastUpdDate'] ?></div></td>
</tr>
							<?php  } }?>
							</tbody>
                        </table>
                      </div>
                  </td>
                </tr>
				<tr id="DataTableLevel3aTR">
                  <td colspan="4" >
                    <br /><br />
                    <div id="ContentOuterDiv_2a" class="ContentOuterDiv" >
                      <div onClick="SelectListPart('2a')" class="ListHeader" id="ListHeader_2a">
                        <table id="DataTableLevel4ButtonTable" width="100%" cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td height="23" align="left" colspan="7"><strong> Credit Note Original Invoice Infomation</strong></td>
                            <td align="right">
                              <!-- <input type="button" onclick="AddCNCostItemLine()" value="Add Row" class="LineStatusButtom" button="AddOrginalInvoice" style="display:none"/> -->
                              &nbsp;&nbsp;&nbsp;&nbsp;
                              <input type="button" onClick="MoveOrginalInvoiceLineAsk()" value="Delete" class="LineStatusButtom" button="DeleteOrginalInvoice" style="display:none"/>
                              &nbsp;&nbsp;&nbsp;&nbsp;
                            </td>
                          </tr>
                        </table>
                      </div>
                      <!-- <div onclick="SelectListPart(2)" class="ListContent" id="ListContent_2"> -->
                      <div class="ListContent" id="ListContentHeader_2a" style="height:54px; overflow-x:hidden; " >
                        <table id="DataTableLevel3aHeader" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
                          <tr dataindex="" style="height:20px;" >
                            <th colspan="10" style="height:20px;" >&nbsp;</th>
                            <th colspan="5" style="height:20px;" ><div style="text-align: center;">Paid Information</div></th>
                            <th colspan="3" style="height:20px;" ><div style="text-align: center;">Credited Information</div></th>
							<th colspan="2" style="height:20px;" ><div style="text-align: center;">Withhold Information</div></th>
                            <th colspan="3" style="height:20px;" ><div style="text-align: center;">Credit This Time</div></th>
							<th style="height:20px;" >&nbsp;</th>
							<th colspan="4" style="height:20px;" ><div style="text-align: center;">User</div></th>
                          </tr>
                          <tr dataindex="" >
                            <th ><div class="column_Item" >Num</div></th>
							<th><div class="column_CNType">Offset / Refund</div></th>
							<th><div class="column_OriginalInvoiceID">Original IS</div></th>
							<th><div class="column_OriginalInvLine">Original Line</div></th>
							<th><div class="column_CostType">Cost Type</div></th>
                            <th><div class="column_CostItemID">Cost Item ID</div></th>
                            <th><div class="column_VendorCircuitID">Vendor Circuit ID</div></th>
							<th><div class="column_VendorRefNo">Vendor Ref. No</div></th>
                            <th><div class="column_PONumber">PO Number</div></th>
							<th><div class="column_POLineNum">PO Line Item</div></th>
                            <th><div class="column_PaidCurrency">Currency</div></th>
                            <th><div class="column_PaidUnitPrice">Unit Price</div></th>
                            <th><div class="column_PaidQuantity">Quantity</div></th>
                            <th><div class="column_PaidAmount">Amount</div></th>
                            <th><div class="column_PaidAmountUSD">Amount USD</div></th>
                            <th><div class="column_CrdQuantity">Quantity</div></th>
                            <th><div class="column_CrdAmount">Amount</div></th>
                            <th><div class="column_CrdAmountUSD">Amount USD</div></th>
							<th><div class="column_WithholdAmount">Amount</div></th>
                            <th><div class="column_WithholdAmountUSD">Amount USD</div></th>
                            <th><div class="column_CrQuantity">Quantity*</div></th>
                            <th><div class="column_CrAmount">Amount*</div></th>
                            <th><div class="column_CrAmountUSD">Amount USD</div></th>
							<th><div class="column_DebitMemoNo">Debit Memo No</div></th>
							<th><div class="column_CreateUser">Create User</div></th>
							<th><div class="column_CreateDate">Create Date</div></th>
							<th><div class="column_LastUpdUser">Last Update User</div></th>
							<th><div class="column_LastUpdDate">Last Update Date</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onclick="SelectListPart('2a')" class="ListContent" id="ListContent_2a" style="border-bottom-width:0px;"
                           onscroll="CNCostItemContentScroll(this)" >
                        <table id="DataTableLevel3a" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
							<tbody>
								<?php 
								if($VCNchLineData) {
									$CNLineArr = [];
								foreach($VCNchLineData as $k=>$row) {									
									$randomrow = getRandomRow();
									$parentid = getParentId($row['InvLineID'], $InvLineArr);
								?>
		<tr dataindex="<?php  echo $k; ?>" id="row_<?php  echo $randomrow; ?>" parentid="row_<?php  echo $parentid; ?>" dataid="<?php  echo $row['ID'] ?>" parentdataid="<?php  echo $row['InvLineID'] ?>" onClick="SelectContentRow(this,'a'); SelectReceivingRow('a');" style="display: none;">
			<td col_name="Item" col_type=""><div class="column_Item" style="text-align: center; font-weight: bold;"><?php  echo $k; ?></div></td>
			<td col_name="CNType" col_type=""><div class="column_CNType"><?php  echo $row['CNType']; ?></div></td>
			<td col_name="OriginalInvoiceID" col_type="URL"><div class="column_OriginalInvoiceID"><a target="_blank" href="payment.php?id=<?php  echo $row['OriginalInvoiceID'] ?><?php  echo (($row['OriginalInvLine'] ?? "")!="")?"&InvoiceLine=".$row['OriginalInvLine']:""; ?>"><?php  echo $row['OriginalInvoiceID'] ?></a></div></td>
			<td col_name="OriginalInvLine" col_type="TEXT"><div class="column_OriginalInvLine"><input type="text" readonly id="<?php  echo getElementObjectId(); ?>" class="class_OriginalInvLine" value="<?php  echo ($row['OriginalInvLine'] ?? "") ?>" /></div></td>
			<td col_name="CostType" col_type=""><div class="column_CostType"><?php  echo ($row['CostType'] ?? "") ?></div></td>
			<td col_name="CostItemID" col_type=""><div class="column_CostItemID"><?php  echo ($row['CostItemID'] ?? "") ?></div></td>
			<td col_name="VendorCircuitID" col_type=""><div class="column_VendorCircuitID"><?php  echo ($row['VendorCircuitID'] ?? "") ?></div></td>
			<td col_name="VendorRefNo" col_type=""><div class="column_VendorRefNo"><?php  echo ($row['VendorRefNo'] ?? "") ?></div></td>
			<td col_name="PONumber" col_type=""><div class="column_PONumber"><?php  echo ($row['PONumber'] ?? "") ?></div></td>
			<td col_name="POLineNum" col_type=""><div class="column_POLineNum"><?php  echo ($row['POLineNum'] ?? "") ?></div></td>
			<td col_name="PaidCurrency" col_type=""><div class="column_PaidCurrency"><?php  echo ($row['PaidCurrency'] ?? "") ?></div></td>
			<td col_name="PaidUnitPrice" col_type=""><div class="column_PaidUnitPrice"><?php  echo ($row['PaidUnitPrice'] ?? "") ?></div></td>
			<td col_name="PaidQuantity" col_type=""><div class="column_PaidQuantity"><?php  echo ($row['PaidQuantity'] ?? "") ?></div></td>
			<td col_name="PaidAmount" col_type=""><div class="column_PaidAmount"><?php  echo ($row['PaidAmount'] ?? "") ?></div></td>
			<td col_name="PaidAmountUSD" col_type=""><div class="column_PaidAmountUSD"><?php  echo ($row['PaidAmountUSD'] ?? "") ?></div></td>
			<td col_name="CrdQuantity" col_type=""><div class="column_CrdQuantity"><?php  echo ($row['CrdQuantity'] ?? "") ?></div></td>
			<td col_name="CrdAmount" col_type=""><div class="column_CrdAmount"><?php  echo ($row['CrdAmount'] ?? "") ?></div></td>
			<td col_name="CrdAmountUSD" col_type=""><div class="column_CrdAmountUSD"><?php  echo ($row['CrdAmountUSD'] ?? "") ?></div></td>
			<td col_name="WithholdAmount" col_type=""><div class="column_WithholdAmount"/><?php  echo ($row['WithholdAmount'] ?? "") ?></div></td>
			<td col_name="WithholdAmountUSD" col_type=""><div class="column_WithholdAmountUSD"/><?php  echo ($row['WithholdAmountUSD'] ?? "") ?></div></td>
			<td col_name="CrQuantity" col_type="TEXT"><div class="column_CrQuantity"><input type="text" id="<?php  echo getElementObjectId(); ?>" <?php  if(($row['OriginalInvLineID'] ?? "")!=""){?> style="background-color: rgb(175, 175, 175);" readonly <?php  } else { ?> onBlur="ChangedLevel3aQuantity(this)" onFocus="SetOldValueToAttribute_2(this)" <?php  } ?> class="class_CrQuantity" value="<?php  echo $row['CrQuantity'] ?>" /></div></td>
			<td col_name="CrAmount" col_type="TEXT"><div class="column_CrAmount"><input type="text" id="<?php  echo getElementObjectId(); ?>" onBlur="ChangedLevel3aAmount(this)" onFocus="SetOldValueToAttribute(this)" class="class_CrAmount" value="<?php  echo $row['CrAmount'] ?>" /></div></td>
			<td col_name="CrAmountUSD" col_type=""><div class="column_CrAmountUSD"><?php  echo $row['CrAmountUSD'] ?></div></td>
			<td col_name="DebitMemoNo" col_type=""><div class="column_DebitMemoNo"><?php  echo ($row['DebitMemoNo'] ?? "") ?></div></td>
			<td col_name="CreateUser" col_type=""><div class="column_CreateUser"><?php  echo $row['CreateUser'] ?></div></td>
			<td col_name="CreateDate" col_type=""><div class="column_CreateDate"><?php  echo $row['CreateDate'] ?></div></td>
			<td col_name="LastUpdUser" col_type=""><div class="column_LastUpdUser"><?php  echo $row['LastUpdUser'] ?></div></td>
			<td col_name="LastUpdDate" col_type=""><div class="column_LastUpdDate"><?php  echo $row['LastUpdDate'] ?></div></td>
			<td col_name="SignedCo" col_type="" style="display: none;"><div class="column_SignedCo"><?php  echo ($row['SignedCo'] ?? "") ?></div></td>
			<td col_name="VendorCode" col_type="" style="display: none;"><div class="column_VendorCode"><?php  echo ($row['VendorCode'] ?? "") ?></div></td>
			<td col_name="GLCode" col_type="" style="display: none;"><div class="column_GLCode"><?php  echo $row['GLCode'] ?></div></td>
			<td col_name="OriginalInvLineID" col_type="" style="display: none;"><div class="column_OriginalInvLineID"/><?php  echo ($row['OriginalInvLineID'] ?? "") ?></div></td>
		</tr>
								<?php  
									$CNLineArr[$k]['ID'] = $row['ID'];
									$CNLineArr[$k]['RowID'] = $randomrow;
								} } ?>
							</tbody>
						</table>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr id="DataTableLevel4aTR">
                  <td colspan="4" >
                    <br /><br />
                    <div onclick="SelectListPart('3a')"  id="ContentOuterDiv_3a" class="ContentOuterDiv" >
                      <div onClick="SelectListPart('3a')" class="ListHeader" id="ListHeader_3a">
                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td align="left" colspan="7"><strong> Credit Note Receiving Infomation</strong></td>
                          </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContentHeader_3a" style="height:54px; overflow-x:hidden; " >
                        <table id="DataTableLevel4aHeader" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
                          <tr dataindex=""  style="height:20px;" >
                            <th class="ListContentTitle2" style="height:20px;" >&nbsp;</th>
                            <th colspan="4" class="ListContentTitle2" style="height:20px;" >Receipt Information</th>
                            <th colspan="2" class="ListContentTitle2" style="height:20px;" >Credited Information</th>
                            <th class="ListContentTitle2" style="height:20px;" >Credit This Time</th>
							<th colspan="4"class="ListContentTitle2" style="height:20px;" >User</th>
                          </tr>
                          <tr dataindex="" >
                            <th><div class="column_Item" >Num</div></th>
							<th><div class="column_ConfirmDate">Confirm Date</div></th>
                            <th><div class="column_ReDateFrom">Date From</div></th>
                            <th><div class="column_ReDateTo">Date To</div></th>
                            <th><div class="column_MPaidQuantity">Paid Quantity</div></th>
                            <th><div class="column_MCrdQuantity">Credited Quantity</div></th>
                            <th><div class="column_MCrdRemainingQuantity">Remaining Quantity</div></th>
                            <th><div class="column_MCrQuantity">Quantity*</div></th>
							<th><div class="column_CreateUser">Create User</div></th>
							<th><div class="column_CreateDate">Create Date</div></th>
							<th><div class="column_LastUpdUser">Last Update User</div></th>
							<th><div class="column_LastUpdDate">Last Update Date</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onClick="SelectListPart('3a')" class="ListContent" id="ListContent_3a" style="border-bottom-width:0px;"  onscroll="CNMatchReceivingContentScroll(this)">
                        <table id="DataTableLevel4a" cellspacing="1" cellpadding="0" class="tableLevel"
                           style="margin:0px; padding:0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
						   	<tbody>
								<?php 
								if($CNMchLineData) {
								foreach($CNMchLineData as $j=>$row) {									
									$randomrow = getRandomRow();
									$parentid = getParentId($row['CIMatchID'], $CNLineArr);
								?>
<tr dataindex="<?php  echo $j; ?>" id="row_<?php  echo $randomrow; ?>" parentid="row_<?php  echo $parentid; ?>" dataid="<?php  echo $row['ID'] ?>" parentdataid="<?php  echo $row['CIMatchID'] ?>" receiptid="<?php  echo $row['ReceiptID'] ?>" onClick="SelectContentRow(this,'');" style="display: none;">
	<td col_name="Item" col_type=""><div class="column_Item" style="text-align: center; font-weight: bold;"><?php  echo $j; ?></div></td>
	<td col_name="ConfirmDate" col_type=""><div class="column_ConfirmDate"><?php  echo $row['ConfirmDate'] ?></div></td>
	<td col_name="ReDateFrom" col_type=""><div class="column_ReDateFrom"><?php  echo $row['ReDateFrom'] ?></div></td>
	<td col_name="ReDateTo" col_type=""><div class="column_ReDateTo"><?php  echo $row['ReDateTo'] ?></div></td>
	<td col_name="MPaidQuantity" col_type=""><div class="column_MPaidQuantity"><?php  echo $row['MPaidQuantity'] ?></div></td>
	<td col_name="MCrdQuantity" col_type=""><div class="column_MCrdQuantity"><?php  echo $row['MCrdQuantity'] ?></div></td>
	<td col_name="MCrdRemainingQuantity" col_type=""><div class="column_MCrdRemainingQuantity"><?php  echo $row['MCrdRemainingQuantity'] ?></div></td>
	<td col_name="MCrQuantity" col_type="TEXT"><div class="column_MCrQuantity"><input type="text" id="<?php  echo getElementObjectId(); ?>" onBlur="ChangedLevel4aAmount(this)" onFocus="SetOldValueToAttribute_2(this)" class="class_MCrQuantity" value="<?php  echo $row['MCrQuantity'] ?>" /></div></td>
	<td col_name="CreateUser" col_type=""><div class="column_CreateUser"><?php  echo $row['CreateUser'] ?></div></td>
	<td col_name="CreateDate" col_type=""><div class="column_CreateDate"><?php  echo $row['CreateDate'] ?></div></td>
	<td col_name="LastUpdUser" col_type=""><div class="column_LastUpdUser"><?php  echo $row['LastUpdUser'] ?></div></td>
	<td col_name="LastUpdDate" col_type=""><div class="column_LastUpdDate"><?php  echo $row['LastUpdDate'] ?></div></td>
</tr>									
							<?php  } }?>
							</tbody>
                        </table>
                      </div>
                  </td>
                </tr>
				<tr>
                  <td colspan="4" >
                    <br /><br />
                    <div id="ContentOuterDiv_6" class="ContentOuterDiv" >
                      <div onClick="SelectListPart(6)" class="ListHeader" id="ListHeader_6">
                        <table width="100%" cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td height="23" align="left" colspan="7"><strong> Payment History</strong></td>
                          </tr>
                          </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContentHeader_4" style="height:54px; overflow-x:hidden; " >
                        <table id="DataTableLevel5Header" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
                          <tr dataindex=""  style="height:20px;" >
                            <th class="ListContentTitle2" style="height:20px;" >&nbsp;</th>
                            <th colspan="6" class="ListContentTitle2" style="height:20px;" >Disbursement Information</th>
                            <th colspan="3" class="ListContentTitle2" style="height:20px;" >Voucher Information</th>
							<th colspan="4" class="ListContentTitle2" style="height:20px;" >User</th>
                          </tr>
                          <tr dataindex="" >
                            <th><div class="column_Item" >Num</div></th>
							<th><div class="column_PaymentDate">Payment Date</div></th>
							<th><div class="column_DisbNum">Number</div></th>
                            <th><div class="column_DisbCurrency">Currency</div></th>
                            <th><div class="column_DisbAmount">Amount</div></th>
							<th><div class="column_PaymentReference">Payment Ref.</div></th>
							<th><div class="column_BankReference">Bank Ref.</div></th>
							<th><div class="column_VoucherNum">Voucher Number</div></th>
                            <th><div class="column_DMNum">Debit memo number</div></th>
							<th><div class="column_PSettledAmt">Settled Amount</div></th>
							<th><div class="column_CreateUser">Create User</div></th>
							<th><div class="column_CreateDate">Create Date</div></th>
							<th><div class="column_LastUpdUser">Last Update User</div></th>
							<th><div class="column_LastUpdDate">Last Update Date</div></th>
                          </tr>
                        </table>
                      </div>
                      <div onClick="SelectListPart(6)" class="ListContent" id="ListContent_6" style="border-bottom-width:0px;"
                           onscroll="PaymentHistoryContentScroll(this)" >
                        <table id="DataTableLevel5" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" onKeyPress="setLastFocus(this)" onMouseDown="setLastFocus(this)">
                        <tbody>
						<?php  echo getPaymentHistoryTable($PHistoryData) ?>
						</tbody>
						</table>
                      </div>
                    </div>
                  </td>
                </tr>
              </table>
			</td>
          </tr>
        </table>
      </form>
    </center>
    <div id="DateInputHtml" style="display:none" >
      <script type="text/javascript" >dateInput('DateInputHtml','DateInputHtml','<?php  echo ($dataArr['InvoiceDate'] ?? ""); ?>','5','3')</script>
    </div>
    <!--<div id="SelectVendorCodeHtml" style="display:none">
      <select name="SelectVendorCodeHtml" class="class_VendorCode" >
        <option value=""></option>
        <?php  //echo getVendorCode();?>
      </select>
    </div>-->
    <div id='ModelModeMessageDiv' style='display:none' title='Message' ></div>
    <div id='ModelConfirmMessageDiv' style='display:none' title='Confirm Message' ></div>
    <div id="SelectEventLogDocTypeHtml" style='display:none' >
      <select name="InvLogDocType[]">
        <option value="" ></option>
		<?php  echo getISLin('Y') ?>
      </select>
    </div>
	
    <script type="text/javascript" >lockupISData();</script>
	<?php  } ?>
	<script type="text/javascript" >hideother()</script>
	<!-- 上传处理 -->
    <!--script type="text/javascript" src="./swfupload/swfupload.js"></script>
    <script type="text/javascript" src="./swfupload/swfupload.queue.js"></script>
    <script type="text/javascript" src="./swfupload/fileprogress.js"></script>
    <script type="text/javascript" src="./swfupload/handlers.js"></script-->
    
      <?php  if ($id <> 0 ) { 
	   //echo $n_rowsPerPage;
	   
	   
	  ?>
      <?php  
	  if(intval(($_REQUEST['InvoiceLine'] ?? 0)!=0)){
  $inval=intval($_REQUEST['InvoiceLine']);
	
	  }
	  else{
	 //$_GET['pagefrom']+$n_rowsPerPage
		  $inval=($_REQUEST['pagefrom'] ?? 0)+1;
		  //$IsLineLastID
		  
		  }
		    $scrollto=$inval-($_REQUEST['pagefrom'] ?? 0);
		  ?>
      <script type="text/javascript" > 
	  ClickInvoiceLine('<?php  echo $inval; ?>');
		 
		LineItemScroll(<?php  echo $scrollto; ?>);

         </script>
      <?php  } ?>
      <script type="text/javascript" >EventLogAddRow();</script>
  
  <?php 
  #JMWORX Enable Functional verifier 
  #echo $RoleCode;
  #InvCurrentStep
  #NextPaymentSeq 
  
        
   if($RoleCode=='ISV'&&$Role=='Functional Verifier'&&$InvHeaderData['InvCurrentStep']=='4'&&$InvHeaderData['NextPaymentSeq']=='1'&&$ViewOnly!='1'){ ?>
  <script>
   document.getElementById('tcost').disabled=false;
   </script>
   <?php  }?>


<script>

//Added by JM Task 28194    

var unsaved = false;

$(":input").change(function(){ //trigers change in all input fields including text type
	 if(forpaging==false){
		// console.log('unsave triggered 1');
			unsaved = true;
	 } 
});

 
 

      

</script>
 

<?php  if($trigger){?> 
<script> 	 	
 setTimeout('checkForm(\'SaveInvoiceLineStep\',\'\',\'<?php echo $trigger?>\')',500);
</script> 
<?php  }?>
<div id="dialog-confirm"></div>
 
  </body>
</html>

 


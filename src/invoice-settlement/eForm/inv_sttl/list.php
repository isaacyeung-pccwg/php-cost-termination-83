<?php 

// File holder Ken @ 02 Jan 2014 Task# 21419


// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
// 导入公共函数
include_once 'functions.php';
// 导入逻辑处理文件
include_once 'inc_list.php';

$InvHeaderData = $_GET["InvHeaderData"] ?? $_POST["InvHeaderData"] ?? "";

// 读取 payment 状态列表
$RoleData = getPaymentRole(); 
$Role = ($_REQUEST['Role'] ?? "");
if($Role=='' ) { $Role = $RoleData[0]['Role']; }

// 处理状态列表
$StatusArr = [];
$RoleArr = getInvoiceStatus();
foreach($RoleArr as $row) {
  $StatusArr[]=[trim($row["Status"]), $row["Status"]];
}
foreach($RoleArr as $row) {
  if (trim($row["Status"])!="Pre-processed" && trim($row["Status"])!="Processed"){
	$StatusArr[]=[trim($row["Status"])." (On-hold)", $row["Status"]." (On-hold)"];
  }
}
$more_inv_status = ["Cancelled", "Disputed", "Rejected"];
foreach($more_inv_status as $value ) {
  $StatusArr[]=[$value, $value];
}

// 处理Credit Note 状态列表
$RoleArr = getCreditNoteStatus();
foreach($RoleArr as $row) {
  $CNStatusArr[]=[trim($row['Description']), $row['Description']];
}

$str_view_only = "View Only";
if (findViewOnlyRight($PHP_AUTH_USER) && $Role==""){
	$Role = "View Only";
}
$bln_view_only = ($Role==$str_view_only);
?>
<html>
  <head>
    <meta http-equiv="content-type" content="TEXT/HTML; charset=UTF-8">
    <link REL="STYLESHEET" TYPE="text/css" href="<?php echo $insight_root?>/mainStyle.css" >
    <link REL="STYLESHEET" TYPE="text/css" href="css_list.css" >
    <script type="text/javascript" src="date_input.js" ></script>
    <script type="text/javascript" src="jquery.js" ></script>
    <!--script type="text/javascript" src="public.js" ></script-->
    <script type="text/javascript" src="script_list.js" ></script>
    <style type="text/css">
      body{padding:0px; margin:0px; }
      td {
        background-color:#BDD6DD;
        height:30px;
        padding:2px;
      }
      #PageLabelDiv {height:40px; text-align:center; width:100%; }
      #PageLabelDiv table { list-style-type:none; padding:0px; margin: 0px auto; margin-top:5px;  }
      #PageLabelDiv a { color:#000000; text-decoration:none;}
      #PageLabelDiv a:hover { color:#0000ff; text-decoration:none;}
      #PageLabelDiv td {padding:0px; margin:0px; padding-bottom:2px; }
      .list_left{   height:22px; width:6px;   vertical-align:bottom; background-image:url('list_left.gif'); }
      .list_right{  height:22px; width:6px; vertical-align:bottom; background-image:url('list_right.gif'); }
      .list_middle{ height:22px; vertical-align:bottom; background-image:url('list_middle.gif'); padding-left:2px; padding-right:2px; }
      
      .list_left2{   height:22px; width:6px;   vertical-align:bottom; background-image:url('list_left2.gif'); }
      .list_right2{  height:22px; width:6px; vertical-align:bottom; background-image:url('list_right2.gif'); }
      .list_middle2{ height:22px; vertical-align:bottom; background-image:url('list_middle2.gif'); padding-left:2px; padding-right:2px; }
      .search_label { height:28px; border:solid 0px #ff0000; overflow:visible; }
    </style>
    <!--[if !IE]><!-->
    <style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif; }
    </style>
    <!--<![endif]-->
    <script type="text/javascript">
      window.onload = function () {
        resizeWindow();
      }
      window.onresize= function () {
        resizeWindow();
      }
      function resizeWindow() {
        iframeObj = document.getElementById("PaymentIframe");
        bodyHeight = document.body.clientHeight;
        iframeObj.style.height = (parseInt(bodyHeight))+"px";
        var clientWidth = document.body.clientWidth;
        var newWidth = clientWidth - 1000;
        if(newWidth<0){ newWidth = 0; }
        // $("#EmptyColumn").css("width", newWidth+"px");
      }
      // 接收 Vendor 选择页面的回调
      function setVendor(data) {
        try{
          $("#VendorCode").val(data.EpicorCode);
          $("#VendorCodeName").val(data.CoName+"("+data.EpicorCode+")");
          $("#VendorCodeName").attr("title", data.CoName+"("+data.EpicorCode+")" );
       }catch(e) {}
      }
      // 打开Vendor选择框
      function getVendorCode() {
        var VendorCode = $("#VendorCode").val();
        var SignedCo = $("#SignedCo").val();
        var url ="<?php echo $insight_root?>/pctCommon/PopSelect.php?p=vendor&type=EXTERNAL";
        var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=500,left=0,top=0";
        window.open(url, '', WinInterface);
      }
      
      function ListMouoseOver(obj){
        var leftObj = $(obj).prev("TD");
        var rightObj = $(obj).next("TD");
        // 改变背景
        leftObj.attr("class","list_left2");
        $(obj).attr("class","list_middle2");
        rightObj.attr("class","list_right2");
      }
      function ListMouseOut(obj) {
        var leftObj = $(obj).prev("TD");
        var rightObj = $(obj).next("TD");
        // 恢复背景
        leftObj.attr("class","list_left");
        $(obj).attr("class","list_middle");
        rightObj.attr("class","list_right");
      }
	  function resetIsMyAction() {
		var StatusDateFrom_year = $("#StatusDateFrom_year").val();
		var StatusDateTo_year = $("#StatusDateTo_year").val();
		var InvoiceStatus = $("#InvoiceStatus").val();
		if((StatusDateFrom_year !="" || StatusDateTo_year!="") && InvoiceStatus ==""){
			alert("Please select Invoice Status");
			return false;
		}
		
		$("#IsMyAction").val("");
		$("#searchForm").submit();
	  }	  
      // 普通查询
      function searchSubmit(){
        // $("#IsMyAction").val("");
        return true;
      }
	  
	  function Submit(myAction){
        var StatusDateFrom_year = $("#StatusDateFrom_year").val();
		var StatusDateTo_year = $("#StatusDateTo_year").val();
		var InvoiceStatus = $("#InvoiceStatus").val();
		if((StatusDateFrom_year !="" || StatusDateTo_year!="") && InvoiceStatus ==""){
			alert("Please select Invoice Status");
			return false;
		}
		if(myAction=='Y'){
			$("#IsMyAction").val("Y");
		} else {
			$("#IsMyAction").val("");
		}
		$("#searchForm").submit();
       
      }
	  
      // My Action 查询
      function SearchMyAction(){
        $("#IsMyAction").val("Y");
        $("#searchForm").submit();
      }
	  
	  	function SelectRecord(type) {
			window.frames["PaymentIframe"].window.confirmSelect(type);
        }

		var loadType = "";
		var loadedC = false;
		var loadedFV = false;
		var loadedCV = false;
		function LoadRoleData(type, role) {
			if (type == "C") {
				if (loadedC)
					return;
				loadType = "C";
			}
			else if (type == "FV") {
				if (loadedFV)
					return;
				loadType = "FV";
			}
			else if (type == "CV") {
				if (loadedCV)
					return;
				loadType = "CV";
			}
			else
				return;
			var dataParam = "a=ajaxGetRoleList&role="+role;
			$.ajax({
				type: "POST",
				url: "ajax_call.php",
				data:dataParam,
				success:backRoleData,
				async:false
			});
		}
		function backRoleData(serverData) {
			try {
				var elmName = "";
				if (loadType == "C")
					elmName = "Creator";
				else if (loadType == "FV")
					elmName = "FunVerifier";
				else if (loadType == "CV")
					elmName = "CNVerifier";
				var elm = document.getElementById(elmName);
				elm.options.length = 0;
				var opt = document.createElement('option');
				opt.value = "";
				opt.text = "ALL";
				elm.appendChild(opt);
				var obj = JSON.parse(serverData);
				for (var key in obj) {
					opt = document.createElement('option');
					opt.value = key;
					opt.text = obj[key];
					elm.appendChild(opt);
				}
				if (loadType == "C")
					loadedC = true;
				else if (loadType == "FV")
					loadedFV = true;
				else if (loadType == "CV")
					loadedCV = true;
			}
			catch(e) {
					// do nothing
			}
		}
    </script>
  </head>
  <body >
    <div id="PageLabelDiv" >
      
      <table cellpadding="0" cellspacing="0" border="0">
        <tr>
      <?php 
        foreach($RoleData as $row) {
          if($Role==$row['Role']){
            echo '<td class="list_left2" ></td>';
            echo '<td class="list_middle2">'.
              //'<b>'.$row['Description'].'</b></td>';
			  '<b>'.$row['Role'].'</b></td>';
            echo '<td class="list_right2"></td>';
          } else {
            echo '<td class="list_left" ></td>';
            echo '<td class="list_middle" onmouseover="ListMouoseOver(this)" onmouseout="ListMouseOut(this)" >'.
            //  '<a href="list.php?Role='.$row['Role'].'" >'.$row['Description'].'</a></td>';
			  '<a href="list.php?Role='.$row['Role'].'" >'.$row['Role'].'</a></td>';
            echo '<td class="list_right"></td>';
          }
        }
		// view only tab
		if (findViewOnlyRight($PHP_AUTH_USER)) {
			//if ($bln_view_only){
			if ($bln_view_only || $Role==''){
				echo '<td class="list_left2" ></td>';
				echo '<td class="list_middle2">'.
					//'<b>'.$row['Description'].'</b></td>';
					'<b>'.$str_view_only.'</b></td>';
				echo '<td class="list_right2"></td>';
			} else {
				echo '<td class="list_left" ></td>';
				echo '<td class="list_middle" onmouseover="ListMouoseOver(this)" onmouseout="ListMouseOut(this)" >'.
				//  '<a href="list.php?Role='.$row['Role'].'" >'.$row['Description'].'</a></td>';
				'<a href="list.php?Role='.$str_view_only.'" >'.$str_view_only.'</a></td>';
				echo '<td class="list_right"></td>';
			}
		}
      ?>	  
      </tr>
      </table>
    </div>
	<?php  if (!validateUrlInputRole($Role, $RoleData, $PHP_AUTH_USER, $str_view_only)) 
		die("You do not have right to access this page."); ?>
    <div>
      <form action="search.php" target="PaymentIframe" method="post" name="searchForm" id="searchForm"
            onsubmit="return searchSubmit();" style="margin:0px; padding:0px; "  >
        <input type="hidden" name="isSearch" value="Y" />
        <input type="hidden" name="Role" value="<?php  echo $Role; ?>" />
        <input type="hidden" name="IsMyAction" id="IsMyAction" value="" />
        
        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="table-layout:fixed">
          <tr>
            <td style="width:7%"><div class="search_label">Charge to Company:</div></td>
            <td style="width:36%" colspan="4">
              <select name="SignedCo" id="SignedCo" style="width:100%">
                <?php  echo getSignedCompany('Y', ($InvHeaderData['SignedCo'] ?? ""),'ALL' ); ?>
              </select>
            </td>
            <td style="width:6%"><div class="search_label" >Invoice Number:</div></td>
            <td style="width:6%" colspan="2">
              <input name="InvoiceNum" id="InvoiceNum" value="<?php  echo ($InvHeaderData['InvoiceNum'] ?? ""); ?>" style="float: left; width:100%;" />
            </td>
            <td style="width:10%" colspan="2"><div class="search_label">Invoice date range:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="InvoiceDateFromDiv"><script type="text/javascript" >dateInput('InvoiceDateFromDiv','InvoiceDateFrom','','5','3')</script></div>
            </td>
            <td style="width:2%"><div class="search_label" >to:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="InvoiceDateToDiv"><script type="text/javascript" >dateInput('InvoiceDateToDiv','InvoiceDateTo','','5','3')</script></div>
            </td>
          </tr>
          <tr>
            <td>Vendor:</td>
			<td colspan="3">
              <input type="hidden" name="VendorCode" id="VendorCode" />
              <input type="text" name="VendorCodeName" id="VendorCodeName" value="<?php  echo ($InvHeaderData['VendorCodeName'] ?? "");  ?>" style="width:90%;" class="ReadOnlyInput"  readonly />
              <a href="javascript:void(0)" onclick="getVendorCode(this)"><img src="searchbutton.gif" style="border-width:0px;" /></a>		  
            </td>
            <td>VIP Vendor:</td>
            <td colspan="3">
              <input type="radio" name="VIPVendor" value="YES">Yes
              <input type="radio" name="VIPVendor" value="NO">No
            </td>
           <td colspan="2"><div class="search_label">Payment due date range:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="PaymentDueDateFromDiv"><script type="text/javascript" >dateInput('PaymentDueDateFromDiv','PaymentDueDateFrom','','5','3')</script></div>
            </td>
            <td><div class="search_label" >to:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="PaymentDueDateToDiv"><script type="text/javascript" >dateInput('PaymentDueDateToDiv','PaymentDueDateTo','','5','3')</script></div>
            </td>
          </tr>
		  <tr>
            <td>IS ID:</td>
            <td colspan="2">
              <input type="text" value="" name="InvoiceID" id="InvoiceID" style="width:100%;" />
            </td>
			<td>Invoice Status:</td>
			<td colspan="3">
              <select name="InvoiceStatus" id="InvoiceStatus" style="width:100%">
                <option value="" selected >ALL</option>
                <?php  echo createOptionHtml($StatusArr) ?>
              </select>			  
            </td>
           <td colspan="3"><div class="search_label">Status Change date range:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="StatusDateFromDiv"><script type="text/javascript" >dateInput('StatusDateFromDiv','StatusDateFrom','','5','3')</script></div>
            </td>
            <td><div class="search_label" >to:</div></td>
            <td nowrap="nowrap" colspan="3">
              <div id="StatusDateToDiv"><script type="text/javascript" >dateInput('StatusDateToDiv','StatusDateTo','','5','3')</script></div>
            </td>
          </tr>
		  <tr>
			<td>IS ID Range:</td>
            <td colspan="2">
				<input type="text" value="" name="InvoiceIDFrom" id="InvoiceIDFrom" style="width:40%;" /> to
				<input type="text" value="" name="InvoiceIDTo" id="InvoiceIDTo" style="width:40%;" />
            </td>
			<td>Creator:</td>
			<td colspan="3">
			  <select name="Creator" id="Creator" onclick="LoadRoleData('C','Creator')" style="width:100%">
                <option value="" selected >ALL</option>
              </select>
			</td>
			<td colspan="2">Functional Verifier:</td>
			<td colspan="3">
			  <select name="FunVerifier" id="FunVerifier" onclick="LoadRoleData('FV','Functional Verifier')" style="width:100%">
                <option value="" selected >ALL</option>
              </select>
			</td>
			<td colspan="2">CN Verifier:</td>
			<td colspan="3">
			  <select name="CNVerifier" id="CNVerifier" onclick="LoadRoleData('CV','CN Verifier')" style="width:100%">
                <option value="" selected >ALL</option>
              </select>
			</td>
		  </tr>
		  <tr>
			<td>Payment Flag:</td>
            <td colspan="2">
              <select name="NettingFlag" id="NettingFlag" style="width:60%"> <!-- [20140102:Ken:modify] Change from radio button to selection box -->
              <option value="" selected >ALL</option>
              <?php  echo getPaymentFlag_select("Y",""); ?>
              </select>
            </td>
			<td>Cost Item ID:</td>
			<td colspan="3">
              <input name="CostItemID" id="CostItemID" style="float: left; width:100%;" />
			</td>
			<td colspan="2">Vendor Reference:</td>
			<td colspan="3">
              <input name="VendorReference" id="VendorReference" style="float: left; width:100%;" />
			</td>
			<td colspan="2">PO Number:</td>
			<td colspan="3">
              <input name="PONum" id="PONum" style="float: left; width:100%;" />
			</td> 
		  </tr>
		  <tr>			
			<td>Service ID</td>
            <td colspan="2">
				<input name="USN" id="USN" style="float: left; width:100%;" />
            </td>
			<td>Project Number:</td>
			<td colspan="3">
				<input name="ProjectNum" id="ProjectNum" style="float: left; width:100%;" />
			</td>
			<td colspan="2">SR Number:</td>
			<td colspan="3">
				<input name="SRNum" id="SRNum" style="float: left; width:100%;" />
			</td>
			<td colspan="2">PR ID:</td>
			<td colspan="3">
				<input name="PRID" id="PRID" style="float: left; width:100%;" />
			</td>
		  </tr>
		  <tr>
			<td colspan="3">
			  <input type="button" value="Print Selected" onclick="SelectRecord('Print')" /><input type="button" value="Export Selected" onclick="SelectRecord('Export')" />
            </td>
			<td colspan="14" align="right">
			  <input type="submit" name="Go" value=" Go " onclick="Submit('N')" />&nbsp;
              <input type="reset"  name="reset" value="Reset" />&nbsp;
			  <?php  if ($Role=="Creator") { ?>
              <input type="button" name="Add" value="New Invoice" onclick="window.open('payment.php')" />&nbsp;
              <input type="button" name="Add" value="Register Invoice" onclick="window.open('inv_new.php?op=add')" />&nbsp;
			  <?php  } ?>
			  <?php  if (!$bln_view_only) { ?>
              <input type="button" name="Add" value="My Action" onclick="Submit('Y')" />
			  <?php  } ?>
			  <?php  if ($Role=="Creator") { ?>
			  &nbsp;<input type="button" value="Invoice Upload" onclick="window.open('invoice_upload.php')" />
			  <?php  } ?>
			</td>
		  </tr>
        </table>
      </form>
    </div>
    <div style="margin-top:5px; ">
      <iframe id="PaymentIframe" name="PaymentIframe" width="100%" height="500" src="search.php" frameborder="0" ></iframe>
    </div>

  </body>
</html>



<?php 
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
// 处理数据加密
include_once($insight_phpInc_path . "/encrypt.inc.php");
$GpsAuth=NULL;
// 用户权限验证
include_once($insight_phpInc_path . "/auth.inc.php");
// 导入公共函数
include_once 'functions.php';
getAppUser();
// 导入逻辑处理文件
include_once ('inc_inv_new.php');

$message = $_GET["message"] ?? $_POST["message"] ?? "";
?>

<HTML><HEAD><TITLE>Register Invoice</TITLE>
<META content="text/html; charset=utf-8" http-equiv=content-type>
<LINK href="<?php echo $insight_root?>/mainStyle.css" rel="stylesheet" type="text/css">
<LINK href="inv_new.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="jquery.js" ></script>
<script type="text/javascript" src="date_input.js" ></script>
<script type="text/javascript" src="inv_new.js?11"></script>
<script type="text/javascript" src="script_common.js"></script>
<script type="text/javascript" src="./jqueryui/jquery-ui.js" ></script>
<link  type="text/css" href="./jqueryui/jquery-ui.css" rel="stylesheet" >

   <!-- 上传处理 -->
    <!--script type="text/javascript" src="./swfupload/swfupload.js"></script>
    <script type="text/javascript" src="./swfupload/swfupload.queue.js"></script>
    <script type="text/javascript" src="./swfupload/fileprogress.js"></script>
    <script type="text/javascript" src="./swfupload/handlers.js"></script-->
    <link type="text/css" href="./swfupload/default.css" rel="stylesheet" />
<script>
var currencyList =  <?php  echo $currList  ?>;

window.onload=function()
{
//    FlashUploadFile(1,"btn");
	addTableRow(maindata);
};

 // 接收 Vendor 选择页面的回调
function setVendor(data)
{
        try{
          ($("#"+current_vendorCodeId)).val(data.EpicorCode);
          ($("#"+current_vendorValueId)).val(data.CoName+"("+data.EpicorCode+")");
          $("#"+current_vendorValueId).attr("title",data.CoName);
		  ($("#"+current_vendorGroupId)).val(data.ID);
       }catch(e) {}
}

var current_vendorCodeId;
var current_vendorValueId;
var current_vendorGroupId;
//打开Vendor 选择页面
function getVendorCode(element)
{
  current_vendorValueId = $(element).prev().attr("id");
  current_vendorCodeId = $(element).next().attr("id");
  current_vendorGroupId = $(element).next().next().attr("id");
  var sFeatures="height=400,width=750,status=yes,toolbar=no,menubar=no,location=no,resizable=yes,scrollbars=yes";
  var sURL="<?php echo $insight_root?>/pctCommon/PopSelect.php?p=vendor&type=EXTERNAL&CR_filtered=1";
  var sName="_blank";
  var bReplace="false";
  window.open(sURL,sName,sFeatures,bReplace);
}

var dateLocal  = new Date();
var dateServer = new Date('<?php  echo date('F d, Y') ?>');
var dateOffset = dateServer - dateLocal;

var ServerDate = new Date();
ServerDate.setTime(ServerDate.getTime() + dateOffset);

</script>
<BODY style="MARGIN: 0px">
  <form action="inv_new.php?op=add" method="POST" id="NewInvtDataForm" name="NewInvtDataForm" enctype="multipart/form-data">
  <!--<form action="inv_new.php?op=add" method="POST" onsubmit="return check();" enctype="multipart/form-data">-->
    <TABLE id="maindata" class="tcontent" border="0" width="1800" >
  <TBODY id="tbodytag">
  <TR class=theader><TD colSpan="12"><SPAN class=theader>Register Invoice</SPAN></TD></TR>
  <TR >
    <td class="Bold">Item</td>
    <TD class="Bold">Charge To Company<FONT color=red>*</FONT></TD>
    <TD class="Bold">Vendor<FONT color=red>* </FONT></TD>
    <TD class="Bold">Invoice Number<FONT color=red>*</FONT></TD>
    <TD class="Bold">Invoice Receive Date<FONT color=red>*</FONT></TD>
    <TD class="Bold">Invoice Date<FONT color=red>*</FONT></TD>
    <TD class="Bold">Payment Due Date<FONT color=red>*</FONT></TD>
    <TD class="Bold">Currency<FONT color=red>*</FONT></TD>
    <TD class="Bold">Invoice Amount<FONT color=red>*</FONT></TD>
    <TD class="Bold">USD Amount<FONT color=red>*</FONT></TD>
  <TD class="Bold">Invoice Copy<FONT color=red>*</FONT></TD>
  <TD></TD>
  </TR>
  <TR id="NewInv1" class="hiddenFirst">
    <td id="1" class=Bold>1</td>
    <TD ><SELECT id="signedco" name="signedco[]" style="width:160px" onChange="toggleOtherChargeCompany(this.value,1);"><?php  echo getSignedCompany('Y','',''); ?></SELECT><input type="text" name="othersignedco[]" id="othersignedco1" style="display: none;"></TD>
    <TD><input type="text" style="width:130px;background-color:#CFCFCF" readonly="readonly" s id="vendorvalue1"><a onclick="getVendorCode(this)" href="javascript:void(0);">
<img style="border-width: 0px;" src="searchbutton.gif"/>
</a><input type="hidden" name="vendorcode[]" id="vendorcode1"><input type="hidden" name="VendorGroupID[]" id="VendorGroupID1" disabled="true" /></TD>
    <TD><INPUT style="FLOAT: left" name="invoicenumber[]" style="width:120px"><input type="hidden" name="NormalizedInvoiceNum[]" id="NormalizedInvoiceNum1" value="" /></TD>
     <TD id="ReceiveDate">
      <div id="ReceiveDateDiv"></div>
      </TD>
    <TD id="InvoiceDate">
      <div id="InvoiceDateDiv"></div>
      </TD>
    <TD id="PaymentDueDate"><div id="PaymentDueDateDiv"></div></TD>
    <TD><SELECT name="currency[]" onchange="currency_change(this)">
        <OPTION selected value=""></OPTION>
                      <?php  echo getCurrency('Y'); ?></SELECT></TD>
    <TD><INPUT type="text" name="total_amount[]" onChange="calculateAmount(this);"></TD>
    <TD><span id="USDAmount">0.00</span></TD>
    <TD>
  <input type="hidden" name="attachment[]" >
  <div id="btnFileName_1"></div>
  <span id="btnObject_1"><span id="btnButton_1"></span></span>
  <div id="btnProgress_1"></div>
  <div id="btnCancel_1"></div>  
    </TD>
    <TD><input type="button" value="Delete" id="buttonRemove1" onclick="removeElement(this);" ></TD>
  </TR>
 
</TABLE>
  <TABLE class="tcontent" border="0" id="tableSave">
  <TR>
    <TD colspan="2"><INPUT value="Add more" type="button" onclick="addTableRow(maindata)"> <input type="text" value="1" size="3" id="items">&nbsp;Items&nbsp;&nbsp; <INPUT value="Save" type="button" onclick="checkForm()"> <input type="button" onclick="confirmExit();" value="Exit" />
      &nbsp;&nbsp;<span style="color:red;"><b><?php  if($message !='')
                      {
echo $message;
                    } ?></b></span></TD>
   
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD>
    <TD>&nbsp;</TD></TR></TBODY></TABLE></TD></TR><TR class=tcontent><TD
style="PADDING-BOTTOM: 0px; PADDING-LEFT: 0px; PADDING-RIGHT: 30px; PADDING-TOP: 0px"
valign="top"><BR><input type="hidden" value="<?php  echo $_GET['op']; ?>" name="op"></TD></TR></TABLE>

  </form>
    <div id='ModelModeMessageDiv' style='display:none' title='Message' ></div>
    <div id='ModelConfirmMessageDiv' style='display:none' title='Confirm Message' ></div>
    <input type="hidden" id="order" value="1">
    <script type="text/javascript">
function setTableWidth()
{
  var w = $("#maindata").attr("offsetWidth");
  $("#tableSave").attr("width",w);
}
setTableWidth();
    </script>
</BODY></HTML>

/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

Date.prototype.Format = function(fmt)
{
  var o = {
    "M+" : this.getMonth()+1,                 //月份
    "d+" : this.getDate(),                    //日
    "h+" : this.getHours(),                   //小时
    "m+" : this.getMinutes(),                 //分
    "s+" : this.getSeconds(),                 //秒
    "q+" : Math.floor((this.getMonth()+3)/3), //季度
    "S"  : this.getMilliseconds()             //毫秒
  };
  if(/(y+)/.test(fmt))
    fmt=fmt.replace(RegExp.$1, (this.getFullYear()+"").substr(4 - RegExp.$1.length));
  for(var k in o)
    if(new RegExp("("+ k +")").test(fmt))
  fmt = fmt.replace(RegExp.$1, (RegExp.$1.length==1) ? (o[k]) : (("00"+ o[k]).substr((""+ o[k]).length)));
  return fmt;
}

/* 调整数值小数点位数，不需执行四舍五入
 * @param len 保留小数点位数
 */
Number.prototype.myToFixed=function(len)
{
  var add = 0;
  var s,temp;
  var s1 = this + "";
  var start = s1.indexOf(".");
  var temp = Math.pow(10,len);
  var val = (this*temp).toFixed(len);
  s = Math.floor(val);
  return s/temp;
}
/*
Number.prototype.myToFixed=function(len)
{
  var add = 0;
  var s,temp;
  var s1 = this + "";
  var start = s1.indexOf(".");
  var temp = Math.pow(10,len);
  s = Math.floor(this * temp);
  return s/temp;
}
*/

/**
 * 日期添加,天，小时，月，年，分，秒，函数
 * @param strInterval 要添加的模式,是y:年,m:月,w:星期,d:天,h:小时
 * @param num 要添加的天数,月数和年数,
 * @param dtDate 原始日期.起始日期
 * Example:
 * var d = Date_Ex(strDateVal);//var d = Date_Ex("2007-7-1");
 * var newDateVal = DateAdd("d",term,d).Format("yyyy-MM-dd");
 */
function   DateAdd(strInterval,   NumDay,   dtDate)   {
  var   dtTmp   =   new   Date(dtDate);
  if   (isNaN(dtTmp))   dtTmp   =   new   Date();
  switch   (strInterval)   {
    case   "s":
      return   new   Date(Date.parse(dtTmp)   +   (1000   *   NumDay));
    case   "n":
      return   new   Date(Date.parse(dtTmp)   +   (60000   *   NumDay));
    case   "h":
      return   new   Date(Date.parse(dtTmp)   +   (3600000   *   NumDay));
    case   "d":
      return   new   Date(Date.parse(dtTmp)   +   (86400000   *   NumDay));
    case   "w":
      return   new   Date(Date.parse(dtTmp)   +   ((86400000   *   7)   *   NumDay));
    case   "m":
      return   new   Date(dtTmp.getFullYear(),   (dtTmp.getMonth())   +   NumDay,   dtTmp.getDate(),   dtTmp.getHours(),   dtTmp.getMinutes(),   dtTmp.getSeconds());
    case   "y":
      return   new   Date((dtTmp.getFullYear()   +   NumDay),   dtTmp.getMonth(),   dtTmp.getDate(),   dtTmp.getHours(),   dtTmp.getMinutes(),   dtTmp.getSeconds());
  }
}

//功能：扩展日期函数，支持YYYY-MM-DD或YYYY-MMDD hh:mm:ss字符串格式
//返回：如果正确，则返回javascript中支持UTC日期格式，如果错误，则返回false
//举例： var myDate = Date_Ex("2004-12-21 23:01:00"); //返回正确的日期
//       var myDate = Date_Ex("2004-12-21");     //返回正确的日期
//       var myDate = Date_Ex("2004-23-12 12:60:29");//返回false，且提示日期或时间超出有效范围
function Date_Ex(value1)
{
  var strDate = value1;
  if (strDate.length == 0)
    return false;
   
  //先判断是否为短日期格式：YYYY-MM-DD，如果是，将其后面加上00:00:00，转换为YYYY-MM-DD hh:mm:ss格式
  var reg = /^(\d{1,4})(-|\/)(\d{1,2})\2(\d{1,2})/;   //短日期格式的正则表达式
  var r = strDate.match(reg);

  if (r != null)   //说明strDate是短日期格式，改造成长日期格式
    strDate = strDate + " 00:00:00";

  reg = /^(\d{1,4})(-|\/)(\d{1,2})\2(\d{1,2}) (\d{1,2}):(\d{1,2}):(\d{1,2})/;
  r = strDate.match(reg);
  if (r == null)
  {
    alert("你输入的日期格式有误，正确格式为：2004-12-01 或 2004-12-01 12:23:45");
    return false;
  }
  
  var d = new Date(r[1], r[3]-1,r[4],r[5],r[6],r[7]);
  if (d.getFullYear()==r[1]&&(d.getMonth()+1)==r[3]&&d.getDate()==r[4]&&d.getHours()==r[5]&&d.getMinutes()==r[6]&&d.getSeconds()== r[7])
  {
    return d;
  }
  else
  {
    alert("你输入的日期或时间超出有效范围，请仔细检查！");
    return false;
  }
}

/**
 * 格式数值为货币格式
 * @param num 输入数值
 * @return 返回货币字符串
 */
function formatCurrency_bak(num) {
  num = num.toString().replace(/\$|\,/g,'');
  if(isNaN(num)) {
    num = "0";
  }
  sign = (num == (num = Math.abs(num)));
  num = Math.floor(num*100+0.50000000001);
  cents = num%100;
  num = Math.floor(num/100).toString();
  if(cents<10) {
    cents = "0" + cents;
  }
  for (var i = 0; i < Math.floor((num.length-(1+i))/3); i++) {
    num = num.substring(0,num.length-(4*i+3))+','+ num.substring(num.length-(4*i+3));
  }
  return (((sign)?'':'-') + num + '.' + cents);
}

function formatCurrency(nValue,decimalpoint){
	if(typeof decimalpoint == 'undefined' || decimalpoint == null){
		var s = nValue;
	} else {
		var s = nValue.toFixed(decimalpoint);
	}
	var negative = "";
	s = s.toString();
	if (s.indexOf("-")==0){
		negative = "-";
	}
	s = s.replace(/[^0123456789.]/g,"");
	
	var decimalpt = s.lastIndexOf(".");
	j = (decimalpt==-1)?0:s.length+3-decimalpt;
	for( j; j<15; j+=4 ) {  // insert commas
		if ( s.length > j ) { 
			s= s.substr(0,s.length-j)+','+ s.substr(s.length-j);
		}
	}
	if(decimalpt==-1){
		s = s.substr(0,s.length-1);
	}
    return negative+s;
}

function formatNumber(nValue){
	var negative = 1;
	var s = "";
        
        if (nValue == null) {
            return s;
        }
        
        if (nValue === 0) {
            return nValue;
        }
        
        if (!isNaN(nValue)) {
            s = nValue.toString();
        } else {
            s = nValue;
        }
        try {
            if (s.indexOf("-")===0){
                negative = -1;
            }
        } catch (err) {}
        
	s = s.replace(/[^0123456789.]/g,"");
	s = parseFloat(s*negative);
    return s;
}

function checkDecimals(value, decimals){
	var tmp = value.toString();
	var decimalpos = tmp.indexOf(".");
	if (decimalpos>-1){
		tmpdecimals = tmp.length-decimalpos-1;
		if(tmpdecimals <= decimals){
			return true;
		} else {
			return false;
		}
	}else{
		if(decimals >= 0){
			return true;
		} else {
			return false;
		}
	}
}


/** --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- **/
/**                  JQuery UI 对话框处理函数                                              */
/** --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- **/
/**
 * 显示提示框, 页面上必须有
 * @param msg 对话框显示的提示信息
 * @param callback 第二个参数为回调JS，即确定后执行的一段JS
 * @param noClose  第三个参数控制对话框是否需要 ESC键和关闭键
 * 页面上必须有 <div id='ModelModeMessageDiv' style='display:none' title='Message' ></div>
 */
function showModeDialog(msg){
  $('#ModelDialogMessageDiv').dialog("destroy"); //Remove the dialog functionality completely. This will return the element back to its pre-init state.
  if($('#ModelDialogMessageDiv').id==undefined){
    $("body").append("<div id='ModelDialogMessageDiv' title='Message' ></div>");
  }
  $('#ModelDialogMessageDiv').html(msg+"<br><br>");
  var callBack = "";
  if(arguments[1]!=undefined && arguments[1]!="" ){
    callBack = arguments[1];
  }
  // 构造一个对话框
  $('#ModelDialogMessageDiv').dialog({
    autoOpen: false,
    width: 300,
    modal:true,
    dialogClass: "button-center-dialog",
    resizable:false,
    buttons: {
      "Ok": function() {
        // 关闭当前对话框
        $(this).dialog("close");
        // 执行回调 JS
        if(callBack!=""){eval(callBack);}
        // 删除DIV,否则提示信息都是第一次生成时的信息
        $("#ModelDialogMessageDiv").remove();
      }
    }
  });
  if(arguments[2]!=undefined && arguments[2]=="Y" ){
    $('#ModelDialogMessageDiv').dialog('option', 'closeOnEscape', false);
    $('#ModelDialogMessageDiv').dialog('option', 'dialogClass', 'no-close-dialog button-center-dialog');
  }
  // 显示对话框 
  $('#ModelDialogMessageDiv').dialog('open');
}

/**
 * 显示选择提示信息框
 * @param msg 对话框显示的提示信息
 * @param callback 当客户端确认是的回调函数
 * 页面上必须有 <div id='ModelConfirmMessageDiv' style='display:none' title='Message' ></div>
 */
function showModeConfirm(msg, callback){
  $('#ModelConfirmMessageDiv').dialog("destroy"); //Remove the dialog functionality completely. This will return the element back to its pre-init state.
  $('#ModelConfirmMessageDiv').html(msg+"<br><br>");
  // 构造一个对话框
  $('#ModelConfirmMessageDiv').dialog({
    autoOpen: false,
    width: 300,
    modal:true,
    buttons: {
      "Cancel": function() {
        $(this).dialog("close");
      },
      "Ok": function() {
        // 关闭当前对话框，执行回调函数
        $(this).dialog("close");
        eval(callback);
      }
    }
  });
  // 显示对话框
  $('#ModelConfirmMessageDiv').dialog('open');
}

/**
 * 显示提示信息框，这个提示框不能关闭，只能通过程序关闭
 * @param msg 对话框显示的提示信息
 * 页面上必须有 <div id='ModelModeMessageDiv' style='display:none' title='Message' ></div>
 */
function showModeMessage(msg) {
  $('#ModelModeMessageDiv').html("<br>"+msg+"<br><br><br><div style='text-align:center;' ><img src='jqueryui/loading.gif' width='50' /></div>");
  // 构造一个对话框
  $('#ModelModeMessageDiv').dialog({
    autoOpen: false,
    width: 300,
    modal:true,
    dialogClass: "no-close-dialog",
    closeOnEscape:false
  });
  // 显示对话框
  $('#ModelModeMessageDiv').dialog('open');
}

/* 隐藏提示框,
 * @param objectId 对话框ID
 */
function hiddenModeDialog(objectId){
  if(objectId==undefined || objectId=="" ){
    $('#ModelModeMessageDiv').dialog('close');
  } else {
    $('#'+objectId).dialog('close');
  }
}

/** --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- **/
/**                  SWFUpload 上传控件处理函数                                            */
/** --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- --- **/

// swfUpload 对象数组， 主要是用于删除时能查询到对象实例
/*
var FLASH_UPLOAD_OBJECT = new Array();
*/
/**
 * 动态创建 SwfUpload 对象, 上传完成后并执行回调函数
 * @param index 上传文件序号
 * @button 与上传对象相关的html标签
 * @calback 回调函数
 */
/* 
function FlashUploadFile(index, button, callback){
  // 强制参数必须输入
  if(index==undefined || index==""){
    return;
  };
  if(button==undefined || button==""){
    return;
  };
  // 读取需要的参数
  var swfButton   = button+"Button_"+index;
  var swfProgress = button+"Progress_"+index;
  var swfCancel   = button+"Cancel_"+index;
  var sessionKey  = $("#MyAppKeyID").val();

  // 处理 undefined 值,为空字符串
  callback = ((callback==undefined)?'""':callback);
  sessionKey = ((sessionKey==undefined)?'""':sessionKey);

  var settings = {
    flash_url : "./swfupload/swfupload.swf",
    upload_url: "upload_files.php",
    post_params: {
      "PHPSESSID" :"",
      "FileIndex":index,
      "CallBack":callback
    },
    file_size_limit : "200 MB",
    file_types : "*.*",
    file_types_description : "All Files",
    file_upload_limit : 100,
    file_queue_limit : 0,
    custom_settings : {
      progressTarget : swfProgress,
      cancelButtonId : swfCancel,
      param_file_index:index,
      param_file_button:button
    },
    debug: false,
    // Button settings
    button_image_url: "./swfupload/TestImageNoText_77x22.png",
    button_width: "77",
    button_height: "22",
    button_placeholder_id: swfButton,
    button_text: '<span class="theFont">Upload</span>',
    button_text_style: ".theFont { font-size: 12;  }",
    button_text_left_padding: 16,
    button_text_top_padding: 1,
    button_action:SWFUpload.BUTTON_ACTION.SELECT_FILE,
    button_window_mode:SWFUpload.WINDOW_MODE.OPAQUE,
    // The event handler functions are defined in handlers.js
    swfupload_loaded_handler : swfuploadLoaded,
    file_dialog_start_handler : fileDialogStart,
    file_queued_handler : fileQueued,
    file_queue_error_handler : fileQueueError,
    file_dialog_complete_handler : fileDialogComplete,
    upload_start_handler : uploadStart,
    upload_progress_handler : uploadProgress,
    upload_error_handler : uploadError,
    upload_success_handler : uploadSuccess,
    upload_complete_handler : uploadComplete,
    queue_complete_handler : queueComplete	// Queue plugin event
  };
  var swfu = new SWFUpload(settings);
  FLASH_UPLOAD_OBJECT.push(swfu);
}

// 创建一个上传提示框
function FlashUploadWindow(fileIndex, buttonName, hidden ){
  if(hidden==undefined || hidden==""){
    var dialogPosition = new Array("right","top");
    $('#'+buttonName+"Progress_"+fileIndex).dialog({
      autoOpen: false,
      width: 260,
      height: 145,
      position: dialogPosition,
      resizable:false,
      dialogClass: "no-close-dialog",
      closeOnEscape:false,
      buttons: {
        "Cancel": function() {
          for(var i=0; i< FLASH_UPLOAD_OBJECT.length; i++ ){
            var swfu = FLASH_UPLOAD_OBJECT[i];
            if(swfu.customSettings.param_file_index==fileIndex &&
              swfu.customSettings.param_file_button==buttonName ){
              cancelQueue(swfu);
            }
          }
          $(this).dialog("close");
        }
      }
    });
    // 显示对话框
    $('#'+buttonName+"Progress_"+fileIndex).dialog('open');
  } else if(hidden=="Y") {
    // 隐藏对话框
    var dialogId = buttonName+"Progress_"+fileIndex;
    window.setTimeout("hiddenModeDialog('"+dialogId+"')", 2000 );
  //
  }
}

// 上传成功后调整页面
function FlashUploadSuccessful(fileIndex, buttonName, serverData){
  var swfObjectId = buttonName+"Object_"+fileIndex;
  var fileLabelId = buttonName+"FileName_"+fileIndex;
  eval("var backData = "+serverData+";");
  if(backData!=undefined && backData.Result=="OK"){
    $("#"+swfObjectId).css("display","none");
    var listStr = "<ul><li class='swf_list_left' title='"+backData.FileName+"' >"+backData.FileName+"</li><li class='swf_list_right' >"+
      "<a href='javascript:void(0)' onclick=\"FlashUploadMoveAttah('"+fileIndex+"','"+buttonName+"','"+backData.ID+"')\" title='Delete attachment' ></a></li></ul>";
    $("#"+fileLabelId).css("display","block");
    $("#"+fileLabelId).html(listStr);
    $("#"+fileLabelId).prev("INPUT")[0].value = backData.ID;
  }
}

// 删除已经上传成功的附件
function FlashUploadMoveAttah(fileIndex, buttonName, dataId ) {
  var swfObjectId = buttonName+"Object_"+fileIndex;
  var fileLabelId = buttonName+"FileName_"+fileIndex;
  var AttachId = $("#"+fileLabelId).prev("INPUT").val();
  $("#"+swfObjectId).css("display","block");
  $("#"+fileLabelId).css("display","none");
  $("#"+fileLabelId).html('');
  $("#"+fileLabelId).prev("INPUT").val("");
  // Ajax 删除数据库数据和附件
  var dataParam = "a=moveAttach&AttachId="+AttachId;
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam
  });
}

// 从数组中删除FlashUpload对象
function FlahsUploadMoveObject(index) {
  // splice
}
*/

/** --------------------------------------------------------------- **/
/**
 * 目的是页面自动刷新后台, 防止 Session 过期
 * 
 */
function PageAutoRefresh(url) {
  var obj =$("#SessionIframeObject");
  if(obj.length==0) {
    var iframeHtml = '<iframe id="SessionIframeObject" src="'+url+'" ></iframe>';
   // window.setInterval(PageAutoRefresh, 3000 );
    $("body").append(iframeHtml);
  }
  
  var oldSrc = $("#SessionIframeObject").attr("src");
  $("#SessionIframeObject").attr("src", oldSrc);
}

// 设置对象第一次访问时的值到属性中
function SetOldValueToAttribute(obj){
  var HtmlType = $(obj).attr("tagName").toLowerCase();
  var isFirst  = $(obj).attr("isfirst");
  
  if(isFirst!=undefined && isFirst=="N" ) {
    return;
  }
  // 读取元素
  var HtmlValue = "";
  if(HtmlType=="input" ) {
    HtmlValue = $.trim($(obj).val());
  } else if(HtmlType=="select"){
    HtmlValue = $(obj).val();
  } else if(HtmlType=="textarea") {
    HtmlValue = $.trim($(obj).html());
  }
  // 第一次访问后，设置属性值，设置标记
  $(obj).attr("isfirst", "N");
  $(obj).attr("oldvalue", HtmlValue);
}

function SetOldValueToAttribute_2(obj){
  var HtmlType = $(obj).attr("tagName").toLowerCase();
  var isFirst  = $(obj).attr("isfirst");
  
  if(isFirst!=undefined) {
    return;
  }
  // 读取元素
  var HtmlValue = "";
  if(HtmlType=="input" ) {
    HtmlValue = $.trim($(obj).val());
  } else if(HtmlType=="select"){
    HtmlValue = $(obj).val();
  } else if(HtmlType=="textarea") {
    HtmlValue = $.trim($(obj).html());
  }
  // 第一次访问后，设置属性值，设置标记
  //$(obj).attr("isfirst", "N");
  $(obj).attr("oldvalue", HtmlValue);
}

// 判断某个 HTML 元素的值是否修改了, 配合 SetOldValueToAttribute 使用的
function GetValueHasChanged(obj){
  if(typeof(obj)=="string"){
    // 如果是字符串，则必须是ID，然后读取为 jquery 对象
    obj = $("#"+obj);
  } else if(obj.length==undefined) {
    // 如果是标准的 DOM 对象, 则转化为 jquery 对象
    obj = $(obj);
  }
  
  var HtmlType = obj.attr("tagName").toLowerCase();
  var isFirst  = obj.attr("isfirst");
  var oldvalue  = obj.attr("oldvalue");
  if(isFirst==undefined){
    // 没有访问过这个对象，
    return false;
  }
  var HtmlValue = "";
  if(HtmlType=="input" ) {
    HtmlValue = $.trim($(obj).val());
  } else if(HtmlType=="select"){
    HtmlValue = $(obj).val();
  } else if(HtmlType=="textarea") {
    HtmlValue = $.trim($(obj).html());
  }
  if(HtmlValue != oldvalue){
    // 只有旧值和新值不相等时，就表示被修改了
    return true;
  }
  return false;
}

// 清除一个 HTML 对象的状态，
function ResetObjectAttribute(obj){
  if(typeof(obj)=="string"){
    // 如果是字符串，则必须是ID，然后读取为 jquery 对象
    obj = $("#"+obj);
  } else if(obj.length==undefined) {
    // 如果是标准的 DOM 对象, 则转化为 jquery 对象
    obj = $(obj);
  }
  // 删除已经设置的状态属性
  try {
    obj.removeAttr("isfirst");
    obj.removeAttr("oldvalue");
  } catch(e){ };
}


/** 设置一个对象为 readonly  */
function setObjectReadonly(obj) {
  if(typeof(obj)=="string"){
    // 如果是字符串，则必须是ID，然后读取为 jquery 对象
    obj = $("#"+obj);
  } else if(obj.length==undefined) {
    // 如果是标准的 DOM 对象, 则转化为 jquery 对象
    obj = $(obj);
  }
  var nodeName = obj.attr("nodeName");
  /*
  switch(nodeName) {
    case "SELECT":
      this.Level2.push(obj);
      break;
    case 3:
      this.Level3.push(obj);
      break;
    case 4:
      this.Level4.push(obj);
      break;
	default:
		nodeNameType = obj.attr("type");
		if(nodeNameType!="radio"){
			obj.attr("readonly", "readonly");
			obj.css("background-color", "#afafaf");
			
		}else{
			obj.attr("disabled", "disabled");
		}
		break;
  }
  */
  /*
  if(nodeName=="SELECT") {
    //obj.wrap("<span onmousemove='this.setCapture();' onmouseout='this.releaseCapture();' onfocus='this.blur();' ></span>");
	//obj.wrap("<span onmousemove='this.setCapture();' onmouseout='this.releaseCapture();' ></span>");
	obj.attr("disabled", "disabled");
    //obj.attr("onmousemove", "this.setCapture();");
	//obj.attr("onmouseout", "this.releaseCapture();");
	//obj.attr("onfocus", "this.blur();");
	//obj.attr("onfocus", "this.initialSelect = this.selectedIndex;");
	//obj.attr("onChange", "this.selectedIndex = this.initialSelect;");
	
	
	
	//obj.change( function(){
      this.selectedIndex = this.initialSelect;	  
    });
	
	obj.focus( function(){
      this.blur();
	  //this.initialSelect = this.selectedIndex;
    });
	
  } else {
	nodeNameType = obj.attr("type");
	if(nodeNameType!="radio"){
		obj.attr("readonly", "readonly");
		obj.css("background-color", "#afafaf");
		
	}else{
		obj.attr("disabled", "disabled");
	}
  }
  */

  
  nodeNameType = obj.attr("type");
  if(nodeNameType=="radio" || nodeName=="SELECT" || nodeNameType=="checkbox"){
	obj.attr("disabled", true);
  } else if (nodeName=="A"){
	obj.css("display","none");  
  } else {
	obj.attr("readonly", "readonly");
	obj.css("background-color", "#afafaf");
  }
  //$("#PaymentDataForm a[id='vendorbutton']").css("display","none");
  //$("#PaymentDataForm a[id='paytobutton']").css("display","none");
  document.body.focus();
}

/** 清除一个对象的readonly 状态  */
function clearObjectReadonly(obj) {
  if(typeof(obj)=="string"){
    // 如果是字符串，则必须是ID，然后读取为 jquery 对象
    obj = $("#"+obj);
  } else if(obj.length==undefined) {
    // 如果是标准的 DOM 对象, 则转化为 jquery 对象
    obj = $(obj);
  }
  var type = arguments[1];
  var nodeName = obj.attr("nodeName");
  var nodeNameType = obj.attr("type");
  if(nodeName=="SELECT" || nodeNameType=="checkbox") {
    /*
	var parentObj = obj.parent();
    if(parentObj.attr("nodeName")=="SPAN"){
      parentObj.replaceWith(parentObj.contents());
    }
	*/
	obj.removeAttr("disabled");
	//obj.removeAttr("onmousemove");
	//obj.removeAttr("onmouseout");
	//obj.removeAttr("onfocus");
	//obj.unbind("change");
    //obj.unbind("focus");
    /*
	obj.focus( function(){
      this.focus();
    } );
	*/
	
  } else {
    obj.removeAttr("readonly");
  }
  if(type==undefined) {
    obj.css("background-color", "");
  }
  document.body.focus();
}

function checkDupInvNum(vendor_code, inv_num, is_id) {
	var str_is_id = (is_id)?'&is_id='+is_id:'';
	var dataParam = 'a=checkDupInvNum&vendor_code='+vendor_code+'&inv_num='+rawurlencode(inv_num) + str_is_id;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		data: dataParam,
		success: function(serverData) {
			eval('var backServerData = '+serverData+';'); 
			alertObjectEles(backServerData);
			return backServerData;
		}
	});
}

function alertObjectEles(obj) {
	for (var key in obj) {
		alert(key + ' = ' + obj[key]);
	}
}

function rawurlencode(str) {
    var hexStr = function (dec) {
        return '%' + (dec < 16 ? '0' : '') + dec.toString(16).toUpperCase();
    };

    var ret = '',
            unreserved = /[\w.~-]/; // A-Za-z0-9_.~-
    str = (str+'').toString();

    for (var i = 0, dl = str.length; i < dl; i++) {
        var ch = str.charAt(i);
        if (unreserved.test(ch)) {
            ret += ch;
        }
        else {
            var code = str.charCodeAt(i);
            if (0xD800 <= code && code <= 0xDBFF) { // High surrogate (could change last hex to 0xDB7F to treat high private surrogates as single characters); https://developer.mozilla.org/index.php?title=en/Core_JavaScript_1.5_Reference/Global_Objects/String/charCodeAt
                ret += ((code - 0xD800) * 0x400) + (str.charCodeAt(i+1) - 0xDC00) + 0x10000;
                i++; // skip the next one as we just retrieved it as a low surrogate
            }
            // We never come across a low surrogate because we skip them, unless invalid
            // Reserved assumed to be in UTF-8, as in PHP
            else if (code < 128) { // 1 byte
                ret += hexStr(code);
            }
            else if (code >= 128 && code < 2048) { // 2 bytes
                ret += hexStr((code >> 6) | 0xC0);
                ret += hexStr((code & 0x3F) | 0x80);
            }
            else if (code >= 2048) { // 3 bytes (code < 65536)
                ret += hexStr((code >> 12) | 0xE0);
                ret += hexStr(((code >> 6) & 0x3F) | 0x80);
                ret += hexStr((code & 0x3F) | 0x80);
            }
        }
    }
    return ret;
}

function str_pad (input, pad_length, pad_string, pad_type) {
    // Returns input string padded on the left or right to specified length with pad_string  
    // 
    // version: 1004.2314
    // discuss at: http://phpjs.org/functions/str_pad    // +   original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // + namespaced by: Michael White (http://getsprink.com)
    // +      input by: Marco van Oort
    // +   bugfixed by: Brett Zamir (http://brett-zamir.me)
    // *     example 1: str_pad('Kevin van Zonneveld', 30, '-=', 'STR_PAD_LEFT');    // *     returns 1: '-=-=-=-=-=-Kevin van Zonneveld'
    // *     example 2: str_pad('Kevin van Zonneveld', 30, '-', 'STR_PAD_BOTH');
    // *     returns 2: '------Kevin van Zonneveld-----'
    var half = '', pad_to_go;
     var str_pad_repeater = function (s, len) {
        var collect = '', i;
 
        while (collect.length < len) {collect += s;}
        collect = collect.substr(0,len); 
        return collect;
    };
 
    input += '';    pad_string = pad_string !== undefined ? pad_string : ' ';
    
    if (pad_type != 'STR_PAD_LEFT' && pad_type != 'STR_PAD_RIGHT' && pad_type != 'STR_PAD_BOTH') { pad_type = 'STR_PAD_RIGHT'; }
    if ((pad_to_go = pad_length - input.length) > 0) {
        if (pad_type == 'STR_PAD_LEFT') { input = str_pad_repeater(pad_string, pad_to_go) + input; }        else if (pad_type == 'STR_PAD_RIGHT') { input = input + str_pad_repeater(pad_string, pad_to_go); }
        else if (pad_type == 'STR_PAD_BOTH') {
            half = str_pad_repeater(pad_string, Math.ceil(pad_to_go/2));
            input = half + input + half;
            input = input.substr(0, pad_length);        }
    }
 
    return input;
}

function confirmExit(){
	var agree=confirm("Data has not been saved. \n\nAre you sure to exit?");
	if(agree){
		window.close();
	}
}

function clearEventLogEmail(logno){
	str1Obj = document.getElementsByName('LogEmailAddress[]');
	str1Obj[logno].value = '';
    str2Obj = document.getElementsByName('LogEmailUserName[]');
	str2Obj[logno].value = '';
}

function clearInvEventLogEmail(logno){
	str1Obj = document.getElementsByName('InvLogEmailAddress[]');
	str1Obj[logno].value = '';
    str2Obj = document.getElementsByName('InvLogEmailUserName[]');
	str2Obj[logno].value = '';
}
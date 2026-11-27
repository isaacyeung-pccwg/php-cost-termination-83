//// File Holder Joseph Task 28194   
// File Holder Joseph Task no.35656 
// 提示常量
var msg_not_select_invoice = "Please select the Invoice Line ";

 

var TableRowDisplay = "block";
if(!($.browser.msie)){
  TableRowDisplay = "table-row";
}

// 设置当前编辑的块为红色边框
function SelectListPart(index) {
	var str = $(".ContentOuterDiv2").attr("id");
	if(str!=undefined){
		if(str.substr(16)==index){
			return;
		}
	}
  $(".ContentOuterDiv").each(function(i) {
    $(this).removeClass("ContentOuterDiv2");
  });
  $("#ContentOuterDiv_"+index).addClass("ContentOuterDiv2");
}

// 修改列表中当前行的背景，设置当前行参数
function SelectContentRow(obj,subLv) {
  var curIndex = $(obj).attr("DataIndex");
  // 清除所有行的背景颜色
  var TbodyObj = obj.parentNode;
  $(TbodyObj).children().each(function(i) {
    var dataIndex = $(this).attr("dataindex");
    if(dataIndex!=undefined && dataIndex!="") {
      $($(this)).children().each(function(i) {
        $(this).css("background-color","#e0e0e0");
      });
    }
  });
  // 改变背景颜色
  $(obj).children().each(function(i) {
    $(this).css("background-color","#5cf2bb");
  });

  // 保存当前行ID
  var TableObj = TbodyObj.parentNode;
  // 清除下层结构的当前行设置
  if(TableObj.id=="DataTableLevel2") {
    $("#DataTableLevel3"+subLv).attr("current_row_id", "");
    $("#DataTableLevel3"+subLv).attr("current_dataid", "");
  }
  $(TableObj).attr("current_row_id", $(obj).attr("id"));
  var dataid = ($(obj).attr("dataid")==undefined)?"":$(obj).attr("dataid");
  $(TableObj).attr("current_dataid", dataid );
}

// 根第二层中的当前行， 选择第三层中的数据
function SelectCostItemRow(subLv){
  var parentId = $("#DataTableLevel2").attr("current_row_id");
  
  if(subLv==""){
	var HideDataTable = "#DataTableLevel3 tr[parentid!="+parentId+"], #DataTableLevel3a tr";
  } else {
	var HideDataTable = "#DataTableLevel3"+subLv+" tr[parentid!="+parentId+"], #DataTableLevel3 tr";
  }
  // 隐藏掉父记录不是当前记录的子数据
  //$("#DataTableLevel3"+subLv+" tr[parentid!="+parentId+"]").each(
  $(HideDataTable).each(
    function(i) {
      var rowparentid = $(this).attr("parentid");
      if(rowparentid!=undefined && rowparentid!="" ){
        $(this).css("display","none");
      }
  });
  // 显示当前父记录的子数据, 并且修改Item
  $("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]").each(
    function(i){
      $(this).css("display", TableRowDisplay);
      $(this).children(":first").children("DIV").html(i+1);
   });
  // 如果子记录有数据时，使用脚本单击第一行
  if( $("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]").length > 0 ) {
    //$("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]:first").click();
	  //alert($("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]:first").attr("id"));
	  //alert($("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]:first").attr("dataid"));
	  var firstobj = $("#DataTableLevel3"+subLv+" tr[parentid="+parentId+"]:first");
	  var TableObj = $("#DataTableLevel3"+subLv);
	  $(TableObj).attr("current_row_id", $(firstobj).attr("id"));
	  var dataid = ($(firstobj).attr("dataid")==undefined)?"":$(firstobj).attr("dataid");
	  $(TableObj).attr("current_dataid", dataid );
  }
}

// 根据第三层中的当前行，选择第四层中的数据
function SelectReceivingRow(subLv) {
  var parentId = $("#DataTableLevel3"+subLv).attr("current_row_id");
  var parentdataid = $("#DataTableLevel3"+subLv).attr("current_dataid");
  
  if(subLv==""){
	var HideDataTable = "#DataTableLevel4a tr";
  } else {
	var HideDataTable = "#DataTableLevel4 tr";
  }
  
  $(HideDataTable).each(
    function(i) {
      var rowparentid = $(this).attr("parentid");
      if(rowparentid!=undefined && rowparentid!="" ){
        $(this).css("display","none");
      }
  });

  
  // 隐藏掉父记录不是当前记录的子数据
  $("#DataTableLevel4"+subLv+" tr").each(
    function(i){
      var curParentId = $(this).attr("parentid");
      var curParentdataid = $(this).attr("parentdataid");
      // 从行ID判断
      if(curParentId!=undefined && curParentId!="" && curParentId!=parentId) {
        $(this).css("display","none");
      }
      // 从行数据ID判断
      if(curParentdataid!=undefined && curParentdataid!="" && curParentdataid!=parentdataid) {
        $(this).css("display","none");
      }
    });

  // 必须要存在父级元素时， 才执行操作
  if(parentId!=undefined && parentId!="" && parentId!=null ) {
    // 显示当前父记录的子数据
    $("#DataTableLevel4"+subLv+" tr[parentid="+parentId+"]").each(
      function(i){
        $(this).css("display", TableRowDisplay );
        $(this).children(":first").children("DIV").html(i+1);
      });
    /**
    // 如果子记录有数据时，使用脚本单击第一行
    if( $("#DataTableLevel4 tr[parentid="+parentId+"]").length > 0 ) {
      $("#DataTableLevel4 tr[parentid="+parentId+"]:first").click();
    }
    **/
  }
}

// 根据第二层中当前行选中EventLog
function SelectEventLogRow(obj) {
  var dataid = $(obj).attr("dataid");
  var rowid = $(obj).attr("id");
  var ItemNumber = 1;
  // 隐藏列表上的所有行
  $("#InvEventLogListTable tr").each(function(i){
    var refid = $(this).attr("refid");
    if( refid!=undefined && refid!="" ){
      if(refid==dataid){
        $(this).css("display", TableRowDisplay);
        $(this).children(":first").children("DIV").html(ItemNumber);
        ItemNumber++;
      }else {
        $(this).css("display", "none");
      }
    }
  });
  // 隐藏编辑框中的行
  var ParentRowId = $("#DataTableLevel2").attr("current_row_id");
  $("#InvEventLogEditTable tr").each(function(i){
    var curParentId = $(this).attr("parentid");
    if( curParentId!=undefined && curParentId!="" ){
      if(curParentId==ParentRowId){
        $(this).css("display", TableRowDisplay);
      } else {
        $(this).css("display", "none");
      }
    }
  });
  var LogIndex = (parseInt($("#InvEventLogEditTable tr[parentid='"+ParentRowId+"']").attr("rownum")) || 0) + 1;
	if($("#InvEventLogEditTable tr[parentid='"+ParentRowId+"'] td span[id='InvUploadButton_"+LogIndex+"']").html()==null){
		return;
	}
	$("body").append($("<div id='InvUploadProgress_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div><div id='InvUploadCancel_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
//	FlashUploadFile(LogIndex, 'InvUpload', '');

}

// 创建提交到后台的数据
function PaymentDataSubmit(){
  // 单击第一行一次，确保最后一行的数据移到列表上
  //$("#DataTableLevel2 tr:last").click();
  // 查询是否是提交
  if(arguments[0]!=undefined && arguments[0]!="" ){
    $("#CurrentStep").val(arguments[0]);
  }
  
  var formObj = $("#PaymentDataForm");
  var AllrowDataStr = "";
  var InvDataID = $("#InvDataID").val();
  // 读取第二层数据
  $("#DataTableLevel2 tr[dataindex!='']").each( function(i){
    var rowDataStr = "rowid="+$(this).attr("id");
    rowDataStr += ";dataid="+$(this).attr("dataid");
    rowDataStr += ";parentdataid="+InvDataID;
    rowDataStr += ";CurrentStep="+$(this).attr("currentstep");

    $(this).children().each( function(i){
      var colName = $(this).attr("COL_NAME");
      //var colType = $(this).attr("COL_TYPE");
      var val = $(this).children(":first").html();
      rowDataStr+=";"+colName+"="+escapeCharacter(val);
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row2[]\" value=\""+rowDataStr+"\" />"; 
    //formObj.append( $(rowDataStr) );
  });
  
  // 读取第二层的 EventLog
  var InvEventRowCount = parseInt($("#InvEventLogEditTable").attr("totalrow"));
  for(var num=1; num<=InvEventRowCount; num++ ) {
    var EventLogData = "";
    var DocType     = "";
    var Description = "";
    var AttachId    = "";
	var Email       = "";
    var parentid    = "";
    var parentdataid = "";
    // 处理四行 TR 的数据为一行数据
    $("#InvEventLogEditTable tr[rownum='"+num+"']").each(function(i) {
      if($(this).find("select").length==1){
        DocType = $(this).find("select").attr("value");
      }
      if($(this).find("textarea").length==1){
        Description = escapeCharacter($(this).find("textarea").val());
      }
      if($(this).find("input[name='InvLogAttachment[]']").length==1){
        AttachId = $(this).find("input[name='InvLogAttachment[]']").attr("value");		
      }
	  if($(this).find("input[type!='hidden']").length==1){
        Email = $(this).find("input[name='InvLogEmailAddress[]']").attr("value");
		Email = Email.replace(/\;/g, ",");
      }
      parentid    = $(this).attr("parentid");
      parentdataid = $(this).attr("parentdataid");
    });
    
    if(DocType!=undefined && DocType!="" ) {
      EventLogData +="DocType="+DocType+";Description="+Description+";AttachId="+AttachId+";Email="+Email+
      ";parentid="+parentid+";parentdataid="+parentdataid; 
 
      //EventLogData="<input type=\"\" name=\"inv_event_log[]\" value=\""+EventLogData+"\" />";
	  AllrowDataStr+="<input type=\"\" name=\"inv_event_log[]\" value=\""+EventLogData+"\" />";      
      
      //formObj.append( $(EventLogData) );
    }
  }
  
  // 读取第三层数据
  $("#DataTableLevel3 tr[dataindex!='']").each( function(i){
    // 读取一行数据中的单元
    var rowDataStr = "rowid="+$(this).attr("id");
    rowDataStr+=";parentid="+$(this).attr("parentid");
    rowDataStr += ";dataid="+$(this).attr("dataid");
    rowDataStr += ";parentdataid="+$(this).attr("parentdataid");
	//rowDataStr += ";GLCode="+$(this).find("td[col_name='GLCode'] div").html();
    
    $(this).children().each( function(i){ 
	  var colName = $(this).attr("COL_NAME");      
	  if(colName=="GLCode"){
		var val = $(this).children(":first").html();
        rowDataStr+=";"+colName+"="+val;
		return true;
	  }
	  if(colName=="CostItemID"){
		var val = $(this).children(":first").children(":first").html();
        rowDataStr+=";"+colName+"="+val;
		return true;
	  }
	  var colType = $(this).attr("COL_TYPE");
      if(colType!=undefined && colType=="TEXT"){		
        //var val = $(this).children(":first").val();
        //if($(this).children(":first").attr("nodeName")=="DIV" ){
        var val = $(this).children(":first").children(":first").val();
        //}
        rowDataStr+=";"+colName+"="+escapeCharacter(val);
      }
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row3[]\" value=\""+rowDataStr+"\" />";
    //formObj.append( $(rowDataStr) );
  });

  // 读取第四层数据
  $("#DataTableLevel4 tr[dataindex!='']").each( function(i){
    // 读取一行数据中的单元
    var rowDataStr = "rowid="+$(this).attr("id");
    var parentdataid = $(this).attr("parentdataid");
    var parentid = $(this).attr("parentid");
    if(parentid==undefined){
      $("#DataTableLevel3 tr").each(function(j){
        if($(this).attr("dataid")!=undefined && $(this).attr("dataid")==parentdataid){
          parentid = $(this).attr("id");
          return false;
        }
      });
    }
    rowDataStr+=";parentid="+parentid;
    rowDataStr+= ";dataid="+$(this).attr("dataid");
    rowDataStr+= ";parentdataid="+parentdataid;
    rowDataStr+= ";ReceiptID="+$(this).attr("receiptid");
    
    $(this).children().each( function(i){      
      var colType = $(this).attr("COL_TYPE");
      if(colType!=undefined && colType=="TEXT"){
		var colName = $(this).attr("COL_NAME");
        //var val = $(this).children(":first").val();
        //if($(this).children(":first").attr("nodeName")=="DIV" ){
          var val = $(this).children(":first").children(":first").val();
        //}
        rowDataStr+=";"+colName+"="+escapeCharacter(val);
		return;
      }
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row4[]\" value=\""+rowDataStr+"\" />";
    //formObj.append( $(rowDataStr) );
  });
  
  // 读取第三层CN数据
  $("#DataTableLevel3a tr[dataindex!='']").each( function(i){
    // 读取一行数据中的单元
    var rowDataStr = "rowid="+$(this).attr("id");
    rowDataStr+=";parentid="+$(this).attr("parentid");
    rowDataStr += ";dataid="+$(this).attr("dataid");
    rowDataStr += ";parentdataid="+$(this).attr("parentdataid");
	//rowDataStr += ";GLCode="+$(this).find("td[col_name='GLCode'] div").html();
	//rowDataStr += ";OriginalInvoiceID="+$(this).find("td[col_name='OriginalInvoiceID'] div a").html();
	//rowDataStr += ";OriginalInvLineID="+$(this).find("td[col_name='OriginalInvLineID'] div").html();
	//rowDataStr += ";CostItemID="+$(this).find("td[col_name='CostItemID'] div").html();
    
    $(this).children().each( function(i){      
      var colName = $(this).attr("COL_NAME");	  
	  if(colName=="GLCode" || colName=="OriginalInvLineID" || colName=="CostItemID" || colName=="OriginalInvoiceID"){
		if(colName=="OriginalInvoiceID"){
			var val = $(this).children(":first").children(":first").html();
		} else {
			var val = $(this).children(":first").html();
		}
        rowDataStr+=";"+colName+"="+val;
		return true;
	  }
	  var colType = $(this).attr("COL_TYPE");
      if(colType!=undefined && colType=="TEXT"){
		//var val = $(this).children(":first").val();
        //if($(this).children(":first").attr("nodeName")=="DIV" ){
        var val = $(this).children(":first").children(":first").val();
        //}
        rowDataStr+=";"+colName+"="+escapeCharacter(val);
      }
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row3a[]\" value=\""+rowDataStr+"\" />";
    //formObj.append( $(rowDataStr) );
  });

  // 读取第四层CN数据
  $("#DataTableLevel4a tr[dataindex!='']").each( function(i){
    // 读取一行数据中的单元
    var rowDataStr = "rowid="+$(this).attr("id");
    var parentdataid = $(this).attr("parentdataid");
    var parentid = $(this).attr("parentid");
    if(parentid==undefined){
      $("#DataTableLevel3a tr").each(function(j){
        if($(this).attr("dataid")!=undefined && $(this).attr("dataid")==parentdataid){
          parentid = $(this).attr("id");
          return false;
        }
      });
    }
    rowDataStr+=";parentid="+parentid;
    rowDataStr+= ";dataid="+$(this).attr("dataid");
    rowDataStr+= ";parentdataid="+parentdataid;
    rowDataStr+= ";ReceiptID="+$(this).attr("receiptid");
    
    $(this).children().each( function(i){      
      var colType = $(this).attr("COL_TYPE");
      if(colType!=undefined && colType=="TEXT"){
		var colName = $(this).attr("COL_NAME");
        //var val = $(this).children(":first").val();
        //if($(this).children(":first").attr("nodeName")=="DIV" ){
        var val = $(this).children(":first").children(":first").val();
        //}
        rowDataStr+=";"+colName+"="+escapeCharacter(val);
		return;
      }
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row4a[]\" value=\""+rowDataStr+"\" />";
    //formObj.append( $(rowDataStr) );
  });
    formObj.append( $(AllrowDataStr) );
	$("#SignedCo").attr("disabled", "");
  // 表单提交
  formObj.submit();
  //alert("Form submitted");
// 完成数据提交
}

// 过滤特殊字符
function escapeCharacter(strVal) {
  // 转义双引号、等号、分号等特殊字符
  var regQuot = /\"/ig
  var regEq   = /=/ig
  var regSem  = /;/
  //strVal = strVal.replace(regQuot, "[val:quot]");
  strVal = strVal.replace(regQuot, "''");
  strVal = strVal.replace(regEq, "[val:equal]");
  strVal = strVal.replace(regSem, "[val:sem]");
  return strVal;
}

// 初始化对象
var PAYMENT_OBJECT = new PaymentObject();

// 创建一个 JS payment 对象
function PaymentObject () {
  this.Level2 = Array();
  this.Level3 = Array();
  this.Level4 = Array();
}
// 在对象的某一层中添加一个记录
PaymentObject.prototype.addRow = function(level, obj) {
  switch(level) {
    case 2:
      this.Level2.push(obj);
      break;
    case 3:
      this.Level3.push(obj);
      break;
    case 4:
      this.Level4.push(obj);
      break;
  }
};
// 在对象的某一层中删除某个记录
PaymentObject.prototype.moveRow = function(level, seqid ) {
  var oldKey = '';
  var newKey = '';
  var index = '';
  switch(level) {
    case 2:
      for(i=0; i<(this.Level2).length; i++ ) {
        var dataKey = this.Level2[i].RowSequenceID;
        oldKey += dataKey+",";
        if(dataKey == seqid ) {
          // 删除当前行数据
          this.Level2.splice(i, 1);
        }
      }
      break;
    case 3:
      this.Level3.splice(index, 1);
      break;
    case 4:
      this.Level4.splice(index, 1);
      break;
  }
};

// 添加一行 Invoice Line 数据
function AddInvoiceLine() {
  var rowObj = new LevelRowObject2();
  var ItemLength = $("#DataTableLevel2 tr").length+1;
  var trRowId = "row_"+rowObj.RowSequenceID;
  
  var subLv = "";
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
	var data = arguments[0];
	var colName = "RecordType";
	var RecordType = eval("data."+colName); 
	
	if (RecordType=="CN"){
		subLv = "a";
	}
  }
  //alert(subLv);
  // 创建行对象
  var trObj = $("<tr />");
  trObj.click( function() { 
	InvoiceLineOnClick(this,subLv);
  });
  trObj.attr("dataindex", ItemLength);
  trObj.attr("id", trRowId);
  trObj.attr("dataid", "");
  for (var FID in rowObj.HtmlTagType){
    var FiledType = eval("rowObj.HtmlTagType."+FID);
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="InvoiceLine"){
      divObj.attr("align", "center");
      divObj.css("font-weight", "bold");
      divObj.append(ItemLength);
    }
	//hide column in grid list 
	//if(FID=="ItemCreateUser" || FID=="ItemCreateDate" || FID=="ItemLastUpdUser" || FID=="ItemLastUpdDate" || FID=="ItemNetting" || FID=="PRID" || FID=="VoucherNo"){
	if(FID=="ItemCreateUser" || FID=="ItemCreateDate" || FID=="ItemLastUpdUser" || FID=="ItemLastUpdDate" || FID=="ItemNetting" || FID=="PRRequester" || FID=="PRID" || FID=="VoucherNo" || FID=="ChargeQty" || FID=="TaxFlag" || FID=="RecordType" || FID=="ItemTaxCode" || FID=="ItemTaxAmt" || FID=="TaxAccount" || FID=="ReverseTaxAccount" || FID=="ReverseTaxAmt" || FID=="NonDeductAccount"){
    	tdObj.attr("style", "display:none");
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  // 行对象加入到 Html中, 如果是新增和插入，则求取新增和插入的位置
  if(arguments[0]!=undefined && typeof(arguments[0])=="number"
    && arguments[0]==1 && $("#DataTableLevel2 tr").length>0 ) {
    var curRowId = $("#DataTableLevel2").attr("current_row_id");
    var curRowObj = $("#"+curRowId);
    if(curRowId==undefined || curRowId=="" ){
      // 没有指明是哪一行是，插入一行在表格的最前面
      curRowObj = $("#DataTableLevel2 tr:first");
    }
    curRowObj.before(trObj); 
  } else {
    $("#DataTableLevel2").append(trObj); 
  }
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    // 把数据写入到列表中
    InitDataToHtml(trRowId, arguments[0], "Y");
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    // 添加 CurrentStep 到属性中
    if(arguments[0].CurrentStep!=undefined){ 
      $("#"+trRowId).attr("currentstep", arguments[0].CurrentStep);
    }
    // 添加 Status 到 属性中
    if(arguments[0].Status!=undefined){
      $("#"+trRowId).attr("status", arguments[0].Status);
    }
	if(arguments[0].RecordType!=undefined){
      $("#"+trRowId).attr("recordtype", arguments[0].RecordType);
    }
  }
  
  var rowId = $("#InvoiveEditDataTable").attr("rowid");
  $("#InvoiveEditDataTable").attr("rowid", trRowId ); 
  // 把数据写入到编辑框中
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
	if(arguments[1]){
		CreateInvoiceEditPage(arguments[0]); 
	}
	InvEventLogAddRow(trRowId, arguments[0].ID);
  }
  // 如果是单击新增或插入按钮，则选择新行
  if(arguments[0]!=undefined && (typeof(arguments[0])=="number" || typeof(arguments[0])=="object")){
    $("#"+trRowId).click(); 
	InvEventLogAddRow();
  }

  // 更新 indexdata 和 Item 数据
  UpdateInvoiceLineData();
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="number"
    && arguments[0]>=1 && $("#DataTableLevel2 tr").length>0 ) {
	//set Default GLCode
	/*var ReadOnlyObj = $("#InvoiveEditDataTable td[col_name='GLCode'] INPUT, #InvoiveEditDataTable a[id='GLCodebutton']");
	ReadOnlyObj.each(function(i){
		setObjectReadonly($(this));
	});*/
	$("#GLCodeCol1, #GLCodeCol2").css("visibility","hidden");
	var GLCodeObj = $("#InvoiveEditDataTable td[col_name='GLCode'] INPUT");
	if(GLCodeObj.val() ==""){
		var defaultGLCode = $("#defaultGLCode").val();
		GLCodeObj.val(defaultGLCode);
	}
	
  }
  
  if(arguments[0]!=1){
	LineItemScroll(ItemLength);
  }
}

// 读取编辑框中的数据, 写入到将要离开的数据行中
function CheckDataChanged(obj,previousRowID){
  
  //var HasChanged = false;
  //var rowObj = $(obj);
  // 当前离开的数据行的ID
  //var LeaveRowId = $("#DataTableLevel2").attr("current_row_id");
  if(previousRowID==undefined || previousRowID=="" ){
    return;
  }
  // 把编辑框内的数据拷贝到列表中
  //$("#InvoiveEditDataTable .edit_row td").each(function(i){
  $("#InvLineEditTable .edit_row td").each(function(i){
    var EditColName = $(this).attr("COL_NAME");
    if(EditColName!=undefined){
      var EditCellVal = GetTableCellValue($(this));
      var rowCellObj = $("#"+previousRowID+" td[COL_NAME='"+EditColName+"']");
      if(rowCellObj.attr("COL_NAME")!=undefined ){
        // 如果行列表中也有对应的列时，更新数据
        SetTableCellValue(rowCellObj, EditCellVal, 'html');
      }
    }
  });
  // 查询是否有更改 ,#InvoiveEditDataTable .edit_row td TEXTAREA
  $("#InvoiveEditDataTable .edit_row td INPUT,#InvoiveEditDataTable .edit_row td TEXTAREA").each(function(i){
  //$("#InvoiveEditDataTable .edit_row td INPUT,#InvoiveEditDataTable .edit_row td TEXTAREA,#InvoiveEditDataTable SELECT[id='PRRequester']").each(function(i){
    /*if(HasChanged==false && GetValueHasChanged(this)){
      HasChanged = true;
    }*/
    // 清除当前状态
    ResetObjectAttribute(this);
  });
  // 如果数据已经改变了，则自动保存数据
  //if(HasChanged==true) {
    // SaveInvoiceLineData(LeaveRowId);
  //}
 
  FillInvoiceEditPage(obj);
}

// 读取当前点击的列表中的数据，并填充到编辑框中
function FillInvoiceEditPage(obj){
  var dataid = $(obj).attr("dataid");
  // 当前点击行的ID
  var rowid = $(obj).attr("id");
  // 设置编辑框所属 Invline 中的行号
  $("#InvoiveEditDataTable").attr("rowid", rowid);
  // 读取类别中当前行的数据
  // CreateInvoiceEditPage();
  //$("#"+rowid+" td").each(function(i){
  var targetobj = $("#DataTableLevel2 tr[id='"+rowid+"'] td");
  $(targetobj).each(function(i){
    var rowColName = $(this).attr("COL_NAME");
	
    if(rowColName!=undefined && rowColName!=""){
      var colVal = GetTableCellValue($(this), 'html');
      SetTableCellValue($("#InvoiveEditDataTable td[COL_NAME='"+rowColName+"']"), colVal);
    }
  });
  // 设置编辑框中当前数据的 ID
  //$("#InvoiveEditDataTable .edit_row td[COL_NAME='ID']").find("INPUT").val(dataid);
}

// 负责创建一个编辑页面。
// 目前没有创建新页面，只是初始化页面和清空页面
function CreateInvoiceEditPage(data) {
  
  $("#InvoiveEditDataTable .edit_row td").each(function(i){
    var ColName = $(this).attr("COL_NAME");
    var ColValue= "";
   
    if(ColName==undefined || ColName=="" ) {return;}
    if(data!=undefined && typeof(data)=="object"){
      eval("ColValue=data."+ColName);
    };
    // 设置一个TD单元的值
    SetTableCellValue($(this), ColValue);
  });
}

function MoveInvoiveDataAsk(){
  showModeConfirm("<br>Are you want to delete the data?<br>", "MoveInvoiveData()");
}

// 删除第二层数据
function MoveInvoiveData(){
  //var InvDataId = $("#InvoiveEditDataTable td[COL_NAME='ID'] INPUT").val();
  var rowid = $("#InvoiveEditDataTable").attr("rowid");
  // 更新数据行号
  var InvoiceLineParam = UpdateInvoiceLineData();
  MoveDataLine(2, rowid);
  
  // 如果是新增的数据，没有保存到数据库，则直接在界面上删除就可以了
  //##### EDITED BY JOSEPH VILLANUEVA - jmworx
  UpdateInvoiceLineData();
  //#####
  CreateInvoiceEditPage();
   // AddInvoiceLine(1);
   
}

function MoveCostItemLineAsk(){
  var rowid = $("#DataTableLevel3").attr("current_row_id");
  if(rowid!=undefined && rowid!="" ){
    showModeConfirm("<br>Are you want to delete the data?<br>", "MoveCostItemLine()");
  } else {
    showModeDialog("<br/>Please select the data <br/>");
  }
}

function MoveCostItemLine() {
  var rowid = $("#DataTableLevel3").attr("current_row_id");
  if(rowid!=undefined && rowid!="" ){
    MoveDataLine(3, rowid);
	/*
	var TableTotalRowLength = $("#DataTableLevel3 tr").length;
	if (TableTotalRowLength==0){
		clearObjectReadonly($("#Currency"));
	}
	*/
  }
  var oldPaymentAmount = getPaymentAmount();
  CalculateLeavel2PaymentAmount();
  
  CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
}

function MoveOrginalInvoiceLineAsk(){
  var rowid = $("#DataTableLevel3a").attr("current_row_id");
  if(rowid!=undefined && rowid!="" ){
    showModeConfirm("<br>Are you want to delete the data?<br>", "MoveOrginalInvoiceLine()");
  } else {
    showModeDialog("<br/>Please select the data <br/>");
  }
}

function MoveOrginalInvoiceLine() {
  var rowid = $("#DataTableLevel3a").attr("current_row_id");
  if(rowid!=undefined && rowid!="" ){
    MoveDataLine("3a", rowid);
	/*
	var TableTotalRowLength = $("#DataTableLevel3 tr").length;
	if (TableTotalRowLength==0){
		clearObjectReadonly($("#Currency"));
	}
	*/
  }
  //CalculateLeavel2PaymentAmount();
  
  //CalculateInvoiceLineTotalAmount();
}

// 设置某个单元格中的数据
function SetTableCellValue(jObject, Value){
  if(typeof(jObject)=="string"){
    jObject = $("#"+jObject);  // 如果参数不是对象而是ID时，读取对象
  }
  // 如果只是简单的设置HTML值时，不需要关注类型
  if(arguments[2]!=undefined && arguments[2]=='html'){
    if(jObject.children(":first").length>0){
      jObject.children(":first").html(Value);
    } else {
      jObject.html(Value);
    }
    return;
  }
  // 读取单元内的数据类型
  var ColType = jObject.attr("COL_TYPE");
  if(ColType=="TEXT"){
    // 查询 TD 中的一个文本输入框, 要求一个TD单元中只有一个文本输入框或是Hidden
    jObject.find("INPUT").val(Value);
  }else if(ColType=="LABEL"){
    jObject.html(Value);
  }else if(ColType=="TEXTAREA"){
    jObject.children(":first").val(Value);
  }else if(ColType=="DATE"){
    // 读取单元格中的第一个 SELECT 对象
    var yearId = jObject.find("SELECT")[0].id;
    var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
    if(Value!=undefined && Value!=""){
      // 设置日期
      setDataInputValue(dateElementId, Value);
    } else {
      // 清空日期
      clearDataInputValue(dateElementId);
    }
  }else if(ColType=="SELECT"){
    jObject.children(":first").val(Value);
	//jObject.html(Value);
  } else if (ColType=="CHECKBOX"){
    if(Value=="1"){
		jObject.children(":first").attr('checked', true);
	} else {
		jObject.children(":first").attr('checked', false);
	}
  } else {
    if(jObject.children(":first").length>0){
      jObject.children(":first").html(Value);
    } else {
      jObject.html(Value);
    }
  }
  
}

// 读取某个单元格中的数据
function GetTableCellValue(jObject){
  if(typeof(jObject)=="string"){
    jObject = $("#"+jObject);  // 如果参数不是对象而是ID时，读取对象
  }
  // 读取单元内的数据类型
  var CellVal = "";
  // 如果只是简单的设置HTML值时，不需要关注类型
  if(arguments[1]!=undefined && arguments[1]=='html'){
    if(jObject.children(":first").length>0){
      CellVal = jObject.children(":first").html();
    } else {
      CellVal = jObject.html();
    }
    return CellVal;
  }
  
  var ColType = jObject.attr("COL_TYPE");
  if(ColType=="TEXT"){
    CellVal = jObject.children(":first").val();
  }else if(ColType=="LABEL"){
    CellVal = jObject.html();
  }else if(ColType=="TEXTAREA"){
    CellVal = jObject.find("TEXTAREA").val();
  }else if(ColType=="DATE"){
    // 读取单元格中的第一个 SELECT 对象
    var yearId = jObject.find("SELECT")[0].id;
    var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
    CellVal = getDataInputValue(dateElementId);
  }else if(ColType=="SELECT"){
    CellVal = jObject.children(":first").val();
  }else if(ColType=="CHECKBOX"){
    if(jObject.children(":first").attr('checked')){
		CellVal = "1";
	} else {
		CellVal = "0";
	}
  } else {
    // 处理其它情况
    if(jObject.children(":first").length>0){
      CellVal = jObject.children(":first").html();
    } else {
      CellVal = jObject.html();
    }
  }
  // 返回结果值
  return CellVal;
}

// 添加一行 Cost Item  数据
function AddCostItemLine() {
  var rowObj = new LevelRowObject3();
  var TableTotalRowLength = $("#DataTableLevel3 tr").length;
  var subLv = "";
  var trRowId = "row_"+rowObj.RowSequenceID;
  // 读取父级数据中的当前行
  var ParentRowId = $("#DataTableLevel2").attr("current_row_id");
  var ParentDataId = $("#DataTableLevel2").attr("current_dataid");
  // 当有对象输入时，查询当前数据的父记录
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    var tblISInvLineID = arguments[0].InvLineID;
	var CostItemID = arguments[0].CostItemID;
    $("#DataTableLevel2 tr[dataindex!='']").each( function(i){
      var pDataId = $(this).attr("dataid");
      if(pDataId==tblISInvLineID) {
        ParentRowId = $(this).attr("id");
        ParentDataId = $(this).attr("dataid");
      }
    });
  } else {
    if(ParentRowId==undefined || ParentRowId==""){
      //alert("1"+msg_not_select_invoice)
	  alert(msg_not_select_invoice);
      return;
    }
  }
  
  // 当前子类别的数量
  ItemLength = $("#DataTableLevel3 tr[parentid="+ParentRowId+"]").length;
  var trObj = $("<tr />");
  trObj.click( function() {
    SelectContentRow(this,subLv);
    SelectReceivingRow(subLv);
  });
  
  trObj.attr("dataindex", TableTotalRowLength);
  trObj.attr("id", trRowId );
  trObj.attr("parentid", ParentRowId );
  trObj.attr("dataid", "");
  trObj.attr("parentdataid", ParentDataId );
  
  for (var FID in rowObj.HtmlTagType){
    var FiledType = eval("rowObj.HtmlTagType."+FID);
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="Item"){
      divObj.css("text-align", "center");
      divObj.css("font-weight", "bold");
      divObj.append( (ItemLength+1) );
    }
	if(FiledType!=undefined && FiledType=="URL") {
		if(FID=="CostItemID"){
			var textObj = $('<a href="javascript:openWindow(\'CI_popup.php?CIID='+CostItemID+'\',800,300,0,1)">'+CostItemID+'</a>');
			divObj.append(textObj);
		}
	}
    if(FiledType!=undefined && FiledType=="TEXT") {
      var onblur="";
      var search="";
      var readonly="";
      //if(FID=="CostItemID"){readonly='readonly="readonly"';search='<a href="javascript:void(0)" onclick="SearchLevel3CostItem(this)" ><img src="searchbutton.gif" /></a>';};
      //if(FID=="CostItemID"){readonly='readonly="readonly"';};
	  if(FID=="PaAmount"){onblur  = "onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel3Amount(this)'";}
      if(FID=="PaQuantity"){onblur = "onfocus='SetOldValueToAttribute_2(this)' onblur='ChangedLevel3Quantity(this)'";}
	  //if(FID=="PaQuantity"){onblur = "onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel3Quantity(this)'";}
      var textObj = $("<input type='text' "+onblur+" id='"+getElementObjectId()+"' "+readonly+"/>"+search);
      textObj.addClass("class_"+FID);
      divObj.append(textObj);
    }
    if(FiledType!=undefined && FiledType=="DATE") {
      var DateStr = $("#DateInputHtml").html();
      var regJs=/<script.*?>.*?<\/script>/ig;  // 去除 js 脚本
      var regName = /DateInputHtml/ig
      newDateStr = DateStr.replace(regJs, ""); // 交换每一对单词。
      newDateStr = newDateStr.replace(regName, FID+"_"+TableTotalRowLength); // 交换每一对单词。
      tdObj.attr("nowrap", "nowrap");
      tdObj.append($(newDateStr));
    }
	if(FID=="SignedCo" || FID=="VendorCode" || FID=="GLCode"){
    	tdObj.attr("style", "display:none");
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  
  // 行对象加入到 Html 中
  $("#DataTableLevel3").append(trObj);
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    InitDataToHtml(trRowId, arguments[0]);
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    if(arguments[1]!=undefined && arguments[1]=='Y'){
      $("#"+trRowId).css("display", TableRowDisplay );
    }else {
      $("#"+trRowId).css("display", "none");
    }
  // 隐藏当前行
  }
  var ReadOnlyObj = $("#Currency, #SignedCo, #InvHdrEditTable a[id='vendorbutton']");
  ReadOnlyObj.each(function(i){
	setObjectReadonly($(this));
  });
}

// 添加一行 Cost Item  数据
function AddCNCostItemLine() {
  var rowObj = new LevelRowObject3a();
  var TableTotalRowLength = $("#DataTableLevel3a tr").length;
  var subLv = "a";
  var trRowId = "row_"+rowObj.RowSequenceID;
  // 读取父级数据中的当前行
  var ParentRowId = $("#DataTableLevel2").attr("current_row_id");
  var ParentDataId = $("#DataTableLevel2").attr("current_dataid");
  // 当有对象输入时，查询当前数据的父记录
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    var tblISInvLineID = arguments[0].InvLineID;
	var OriginalInvLineID = arguments[0].OriginalInvLineID;
	var OriginalInvoiceID = arguments[0].OriginalInvoiceID;
	var OriginalInvLine = arguments[0].OriginalInvLine;
    $("#DataTableLevel2 tr[dataindex!='']").each( function(i){
      var pDataId = $(this).attr("dataid");
      if(pDataId==tblISInvLineID) {
        ParentRowId = $(this).attr("id");
        ParentDataId = $(this).attr("dataid");
      }
    });
  } else {
    if(ParentRowId==undefined || ParentRowId==""){
		//alert("1"+msg_not_select_invoice)
      alert(msg_not_select_invoice);
      return;
    }
  }
  
  // 当前子类别的数量
  ItemLength = $("#DataTableLevel3a tr[parentid="+ParentRowId+"]").length;
  var trObj = $("<tr />");
  trObj.click( function() {
    SelectContentRow(this,subLv);
    SelectReceivingRow(subLv);
  });
  
  trObj.attr("dataindex", TableTotalRowLength);
  trObj.attr("id", trRowId );
  trObj.attr("parentid", ParentRowId );
  trObj.attr("dataid", "");
  trObj.attr("parentdataid", ParentDataId );
  
  for (var FID in rowObj.HtmlTagType){
    var FiledType = eval("rowObj.HtmlTagType."+FID);
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="Item"){
      divObj.css("text-align", "center");
      divObj.css("font-weight", "bold");
      divObj.append( (ItemLength+1) );
    }
	if(FiledType!=undefined && FiledType=="URL") {
		if(FID=="OriginalInvoiceID" && OriginalInvoiceID!=undefined){
		  if (OriginalInvLine!=undefined){
			var textObj = $('<a href="payment.php?id='+OriginalInvoiceID+'&InvoiceLine='+OriginalInvLine+'" target="_blank">'+OriginalInvoiceID+'</a>');
		  } else {
			var textObj = $('<a href="payment.php?id='+OriginalInvoiceID+'" target="_blank">'+OriginalInvoiceID+'</a>');
		  }
		  divObj.append(textObj);
		}
	}
    if(FiledType!=undefined && FiledType=="TEXT") {
      var onblur="";
      var search="";
      var readonly="";	  
	  //if(FID=="OriginalInvLine"){readonly='readonly="readonly"';search='<a href="javascript:void(0)" onclick="SearchLevel3CNCostItem(this)" ><img src="searchbutton.gif" /></a>';};
      if(FID=="OriginalInvLine"){readonly='readonly="readonly"';};
      if(FID=="CrAmount"){onblur  = "onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel3aAmount(this)'";}
      if(FID=="CrQuantity"){
		if (OriginalInvLineID!=undefined){		
			readonly='readonly="readonly" style="background-color: rgb(175, 175, 175);"';			
		} else {
			onblur = "onfocus='SetOldValueToAttribute_2(this)' onblur='ChangedLevel3aQuantity(this)'";
		}
	  }
	  //if(FID=="PaQuantity"){onblur = "onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel3Quantity(this)'";}
      var textObj = $("<input type='text' "+onblur+" id='"+getElementObjectId()+"' "+readonly+"/>"+search);
      textObj.addClass("class_"+FID);
      divObj.append(textObj);
    }
    if(FiledType!=undefined && FiledType=="DATE") {
      var DateStr = $("#DateInputHtml").html();
      var regJs=/<script.*?>.*?<\/script>/ig;  // 去除 js 脚本
      var regName = /DateInputHtml/ig
      newDateStr = DateStr.replace(regJs, ""); // 交换每一对单词。
      newDateStr = newDateStr.replace(regName, FID+"_"+TableTotalRowLength); // 交换每一对单词。
      tdObj.attr("nowrap", "nowrap");
      tdObj.append($(newDateStr));
    }
	if(FID=="SignedCo" || FID=="VendorCode" || FID=="GLCode" || FID=="OriginalInvLineID"){
    	tdObj.attr("style", "display:none");
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  
  // 行对象加入到 Html 中
  $("#DataTableLevel3a").append(trObj);
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    InitDataToHtml(trRowId, arguments[0]);
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    if(arguments[1]!=undefined && arguments[1]=='Y'){
      $("#"+trRowId).css("display", TableRowDisplay );
    }else {
      $("#"+trRowId).css("display", "none");
    }
  // 隐藏当前行
  }
  var ReadOnlyObj = $("#Currency, #SignedCo, #InvHdrEditTable a[id='vendorbutton']");
  ReadOnlyObj.each(function(i){
	setObjectReadonly($(this));
  });
}

// 添加一行 Receiving 数据
function AddReceiving() {
  var rowObj = new LevelRowObject4();
  var TableTotalRowLength = $("#DataTableLevel4 tr").length;
  TableTotalRowLength = parseInt(TableTotalRowLength)-1;
  var trRowId = "row_"+rowObj.RowSequenceID;
  var subLv = "";
  // 读取父级数据中的当前行
  var ParentRowId = $("#DataTableLevel3").attr("current_row_id");
  var ParentDataId = $("#DataTableLevel3").attr("current_dataid");
  // 当有对象输入时，查询当前数据的父记录
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    var MatchingParentID = arguments[0].CostItemID;
	var MatchingParentDataId = arguments[0].CIMatchID;
    $("#DataTableLevel3 tr[dataindex!='']").each( function(i){
      var pDataId = $(this).children("td[COL_NAME='CostItemID']").children(":first").children(":first").val();
	  var CIDataId = $(this).attr("dataid");
      if(pDataId==MatchingParentID && CIDataId == MatchingParentDataId){
        ParentRowId = $(this).attr("id");
        if($(this).attr("dataid")!=undefined ){
          ParentDataId = $(this).attr("dataid");
        } else {
          ParentDataId = "";
        }
      }
    });
  }
  
  if(ParentRowId==undefined || ParentRowId=="") {
    alert(msg_not_select_invoice);
    return;
  }
  
  // 当前子类别的数量
  ItemLength = $("#DataTableLevel4 tr[parentid="+ParentRowId+"]").length;
  var trObj = $("<tr />");
  trObj.click( function() {
    SelectContentRow(this,subLv);
  });

  trObj.attr("dataindex", TableTotalRowLength);
  trObj.attr("id", trRowId );
  trObj.attr("parentid", ParentRowId );
  trObj.attr("dataid", "");
  //trObj.attr("parentdataid", arguments[0].CIMatchID );
  trObj.attr("parentdataid", ParentDataId );

  for (var FID in rowObj.HtmlTagType){ 
    var FiledType = eval("rowObj.HtmlTagType."+FID); 
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="Item"){
      divObj.css("text-align", "center");
      divObj.css("font-weight", "bold");
      divObj.append( (ItemLength+1) );
    }
    if(FiledType!=undefined && FiledType=="TEXT") {
	  //var onblur = ((FID=="PaQuantity")?"onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel4Amount(this)'":"");
      var onblur = ((FID=="PaQuantity")?"onfocus='SetOldValueToAttribute_2(this)' onblur='ChangedLevel4Amount(this)'":"");
	  //var onblur = ((FID=="PaQuantity")?" onblur='ChangedLevel4Amount(this)'":"");
      var textObj = $("<input type='text' "+onblur+" id='"+getElementObjectId()+"' /> "); 
      textObj.addClass("class_"+FID);
      divObj.append(textObj);
    }
    if(FiledType!=undefined && FiledType=="DATE") { 
      var DateStr = $("#DateInputHtml").html();
      var regJs=/<script.*?>.*?<\/script>/ig;  // 去除 js 脚本
      var regName = /DateInputHtml/ig
      newDateStr = DateStr.replace(regJs, ""); // 交换每一对单词。
      newDateStr = newDateStr.replace(regName, FID+"_"+TableTotalRowLength); // 交换每一对单词。
      tdObj.attr("nowrap", "nowrap");
      tdObj.append($(newDateStr));
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  
  // 行对象加入到 Html 中 CIMatchID
  $("#DataTableLevel4").append(trObj);
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    InitDataToHtml(trRowId, arguments[0]);
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    if(arguments[0].ReceiptID!=undefined ){
      $("#"+trRowId).attr("receiptid", arguments[0].ReceiptID);
    }
  
  // 隐藏当前行
  // $("#"+trRowId).css("display", "none");
  }
}

function AddCNReceiving() {
  var rowObj = new LevelRowObject4a();
  var TableTotalRowLength = $("#DataTableLevel4a tr").length;
  TableTotalRowLength = parseInt(TableTotalRowLength)-1;
  var trRowId = "row_"+rowObj.RowSequenceID;
  var subLv = "a";
  // 读取父级数据中的当前行
  var ParentRowId = $("#DataTableLevel3a").attr("current_row_id");
  var ParentDataId = $("#DataTableLevel3a").attr("current_dataid");
  // 当有对象输入时，查询当前数据的父记录
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    var MatchingParentID = arguments[0].CostItemID;
	var MatchingParentDataId = arguments[0].CIMatchID;
    $("#DataTableLevel3a tr[dataindex!='']").each( function(i){
      var pDataId = $(this).children("td[COL_NAME='CostItemID']").children(":first").html();
	  var CIDataId = $(this).attr("dataid");
      if(pDataId==MatchingParentID && CIDataId == MatchingParentDataId){
        ParentRowId = $(this).attr("id");
        if($(this).attr("dataid")!=undefined ){
          ParentDataId = $(this).attr("dataid");
        } else {
          ParentDataId = "";
        }
      }
    });
  }
  
  if(ParentRowId==undefined || ParentRowId=="") {
    alert(msg_not_select_invoice);
    return;
  }
  
  // 当前子类别的数量
  ItemLength = $("#DataTableLevel4a tr[parentid="+ParentRowId+"]").length;
  var trObj = $("<tr />");
  trObj.click( function() {
    SelectContentRow(this,subLv);
  });

  trObj.attr("dataindex", TableTotalRowLength);
  trObj.attr("id", trRowId );
  trObj.attr("parentid", ParentRowId );
  trObj.attr("dataid", "");
  //trObj.attr("parentdataid", arguments[0].CIMatchID );
  trObj.attr("parentdataid", ParentDataId );

  for (var FID in rowObj.HtmlTagType){ 
    var FiledType = eval("rowObj.HtmlTagType."+FID); 
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="Item"){
      divObj.css("text-align", "center");
      divObj.css("font-weight", "bold");
      divObj.append( (ItemLength+1) );
    }
    if(FiledType!=undefined && FiledType=="TEXT") {
	  //var onblur = ((FID=="PaQuantity")?"onfocus='SetOldValueToAttribute(this)' onblur='ChangedLevel4Amount(this)'":"");
      var onblur = ((FID=="MCrQuantity")?"onfocus='SetOldValueToAttribute_2(this)' onblur='ChangedLevel4aAmount(this)'":"");
	  //var onblur = ((FID=="PaQuantity")?" onblur='ChangedLevel4Amount(this)'":"");
      var textObj = $("<input type='text' "+onblur+" id='"+getElementObjectId()+"' /> "); 
      textObj.addClass("class_"+FID);
      divObj.append(textObj);
    }
    if(FiledType!=undefined && FiledType=="DATE") { 
      var DateStr = $("#DateInputHtml").html();
      var regJs=/<script.*?>.*?<\/script>/ig;  // 去除 js 脚本
      var regName = /DateInputHtml/ig
      newDateStr = DateStr.replace(regJs, ""); // 交换每一对单词。
      newDateStr = newDateStr.replace(regName, FID+"_"+TableTotalRowLength); // 交换每一对单词。
      tdObj.attr("nowrap", "nowrap");
      tdObj.append($(newDateStr));
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  
  // 行对象加入到 Html 中 CIMatchID
  $("#DataTableLevel4a").append(trObj);
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    InitDataToHtml(trRowId, arguments[0]);
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    if(arguments[0].ReceiptID!=undefined ){
      $("#"+trRowId).attr("receiptid", arguments[0].ReceiptID);
    }
  
  // 隐藏当前行
  // $("#"+trRowId).css("display", "none");
  }
}

// 显示数据到HTML中
function InitDataToHtml(objId, data, display) {
  var tdObj = $("#"+objId+" td");
  tdObj.each(
    function(i){
      var colType = $(this).attr("COL_TYPE");
      var colName = $(this).attr("COL_NAME");
      var colVal  = eval("data."+colName); 
      var cellObj =  $(this);
      if($(this).children(":first").attr("nodeName")!=undefined &&
        $(this).children(":first").attr("nodeName")=="DIV") {
        cellObj = $(this).children(":first");
      }
      // 分类别处理界面值
      if( colType=="" || (display != undefined && display=="Y")){
        cellObj.html(colVal);
      } else if(colType=="TEXT"){
        cellObj.children(":first").val(colVal);
      } else if(colType=="DATE"){
        var yearId = cellObj.children(":first").attr("id");
        var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
        setDataInputValue(dateElementId, colVal);
      } else if(colType=="SELECT"){
        cellObj.children(":first").val(colVal);
      }
    // 处理
    });
}

/**
 * 关联删除某层中指定的数据行
 * @param level 指定删除的层号
 * @param key 需要删除的行 ID
 */
function MoveDataLine(level, key){
  var rowId = key;
  // 把需要删除的数据行ID放置到数组中
  var MoveDataArr = new Array(level+":"+rowId);
  // 如果删除的是第二层
  if(level==2){
	var sublv = "";
	//var RecordType = $("#DataTableLevel2 tr[id='"+rowId+"'] td[COL_NAME='RecordType'] div").html();
	var RecordType = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("recordtype");
	if (RecordType=="CN"){
		sublv = "a";
	}
    // 查询第三层的子数据集
    $("#DataTableLevel3"+sublv+" tr[parentid="+rowId+"]").each(
      function(i) {
        var rowId3 = $(this).attr("id");
        MoveDataArr.push("3"+sublv+":"+rowId3);
        // 查询第四次的子数据集
        $("#DataTableLevel4"+sublv+" tr[parentid="+rowId3+"]").each(
          function(i) {
            var rowId4 = $(this).attr("id");
            MoveDataArr.push("4"+sublv+":"+rowId4);
          });
      });
  } else if(level==3) {  // 如果删除的是第三层
    // 查询第四次的子数据集
    $("#DataTableLevel4 tr[parentid="+rowId+"]").each(
      function(i) {
        var rowId4 = $(this).attr("id");
        MoveDataArr.push("4:"+rowId4);
      });
  } else if(level=="3a") {  // 如果删除的是第三层CN
    // 查询第四次的子数据集
    $("#DataTableLevel4a tr[parentid="+rowId+"]").each(
      function(i) {
        var rowId4 = $(this).attr("id");
        MoveDataArr.push("4a:"+rowId4);
      });
  }

  var MoveDataID ="";
  for(i=0; i<MoveDataArr.length; i++ ){
    // 读取被删除数据的ID
    var MoveRowIdArr = MoveDataArr[i].split(":");
    var MoveRowLevel = MoveRowIdArr[0];
    var MoveRowObjId = MoveRowIdArr[1];
    
    var dataid = $("body tr[id='"+MoveRowObjId+"']").attr("dataid");
    if(dataid!=undefined && dataid!=null && dataid!="" && dataid!="null" ){
      MoveDataID+=MoveRowLevel+":"+dataid+";";
    }
    // 删除需要删除的数据
    $("tr[id='"+MoveRowObjId+"']").remove();
  }
  
  // 删除数据的ID写到表单中
  var MoveDataStr="<input type=\"hidden\" name=\"data_move_ids[]\" value=\""+MoveDataID+"\" />";
  var formObj = $("#PaymentDataForm");
  formObj.append( $(MoveDataStr));


  TableRowItemUpdate("DataTableLevel"+level);
  /*
  // 行号修正参数
  var OffsetNum = Array(0, 0, 0, 1, 1);
  // 初始化 Html 中的 Item
  $("#DataTableLevel"+level+" tr").each(function(i){
    var dataindex = $(this).attr("dataindex");
    if(dataindex!=undefined && dataindex!=""){
      $(this).attr("dataindex", i);
      var ItemNum = i - OffsetNum[level];
      $(this).children(":first").html(ItemNum);
    }
  });
  */
}

/**
 * 调整某个表格中可视数据的序号
 */
function TableRowItemUpdate(tableId){
  var ItemNumber = 1;
  var dataIndexNumber = 1;

  $("#"+tableId+" tr").each(function(i){
    var dataindex = $(this).attr("dataindex");
    var display   = $(this).css("display");
    if(dataindex!=undefined && dataindex!="" ){
      // 顺序调整 Item
      $(this).attr("dataindex", dataIndexNumber );
      dataIndexNumber++;
      
      if(display!="none"){
        var cellObj = $(this).children(":first");
        if(cellObj.children("DIV").length==1 ){
          cellObj.children("DIV").html(ItemNumber);
        } else {
          $(this).children(":first").html(ItemNumber);
        }
        ItemNumber++;
      }
    }
  });
  
}

// ------------------------------------------------------
// 第二层数据对象
function LevelRowObject2() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "InvoiceLine":"TEXT",
    "LineStatus":"",
    "VendorRef":"TEXT",
    "PONum":"TEXT",
    "PeriodFrom":"DATE",
    "PeriodTo":"DATE",	
    "Description":"TEXT",
    "InvAmount":"TEXT",
    "InvoiceAmountUSD":"TEXT",
	"PaidAmount":"TEXT",
	"PaidAmountUSD":"TEXT",
	"PaymentAmount":"TEXT",
	"PaymentAmountUSD":"TEXT",
	"DisputeAmount":"TEXT",
	"DisputeAmountUSD":"TEXT",
	"CNOffSetAmount":"TEXT",
	"CNOffSetAmountUSD":"TEXT",
	"WithHoldAmount":"TEXT",
	"WithHoldAmountUSD":"TEXT",
	"GLCode":"TEXT",
	"ItemCreateUser":"",
	"ItemCreateDate":"",
	"ItemLastUpdUser":"",
	"ItemLastUpdDate":"",
	"PRRequester":"SELECT",
	"PRID":"",
	"VoucherNo":"",
	"ChargeQty":"TEXT",
	"TaxFlag":"SELECT",
	"RecordType":"",
        "ItemTaxCode":"SELECT",
        "ItemTaxAmt":"",
        "TaxAccount":"TEXT",
        "ReverseTaxAccount":"TEXT",
        "ReverseTaxAmt":"",
        "NonDeductAccount":"TEXT"
  };
  
  this.Item="";
  this.LineStatus="";
  this.VendorCode="";
  this.PONumber="";
  this.PeriodFrom="";
  this.PeriodTo="";
  this.Description="";
  this.UnitPrice="";
  this.Qty="";
  this.InvAmount="";
  this.InvoiceAmountUSD="";
  this.PaidAmount="";
  this.PaidAmountUSD="";
  this.PaymentAmount="";
  this.PaymentAmountUSD="";
  this.DisputeAmount="";
  this.DisputeAmountUSD="";
  this.CNOffSetAmount="";
  this.CNOffSetAmountUSD="";
  this.WithHoldAmount="";
  this.WithHoldAmountUSD="";
  this.GLCode="";
  this.ChargeQty="";
  this.TaxFlag="";
  this.RecordType ="";
  this.ItemTaxCode="";
  this.ItemTaxAmt="";
  this.TaxAccount="";
  this.ReverseTaxAccount="";
  this.ReverseTaxAmt="";
  this.NonDeductAccount="";
  // 生成行ID 
  this.RowSequenceID=getTableRowRandomId();
}

// -----------------------------------------------------------
// 第三层数据对象
function LevelRowObject3() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "Item":"",
	"CostType":"",
    "CostItemID":"URL",
    "VendorCircuitID":"",
	"VendorRefNo":"",
    "PONumber":"",
	"POLineNum":"",
    "OrCurrency":"",
    "OrUnitPrice":"",
    "OrQuantity":"",
    "OrAmount":"",
    "OrAmountUSD":"",
    "ReQuantity":"",
    "ReAmount":"",
    "ReAmountUSD":"",
    "SeQuantity":"",
    "SeAmount":"",
    "SeAmountUSD":"",
    //"SeActualAmountUSD":"",
    "PaQuantity":"TEXT",
    "PaAmount":"TEXT",
	"PaAmountUSD":"",
    "CreateUser":"",
	"CreateDate":"",	
	"LastUpdUser":"",
	"LastUpdDate":"",
	"SignedCo":"",
	"VendorCode":"",
	"GLCode":""
  };
  // 对象属性
  this.Item="";
  this.CostType="";
  this.CostItemID="";
  this.VendorCircuitID="";
  this.VendorRefNo="";
  this.PONumber="";
  this.POLineNum="";
  this.OrCurrency="";
  this.OrUnitPrice="";
  this.OrQuantity="";
  this.OrAmount="";
  this.OrAmountUSD="";
  this.ReQuantity="";
  this.ReAmount="";
  this.ReAmountUSD="";
  this.SeQuantity="";
  this.SeAmount="";
  this.SeAmountUSD="";
  //this.SeActualAmountUSD="";
  this.PaQuantity="";
  this.PaAmount="";
  this.PaAmountUSD="";
  this.ToQuantity="";
  this.ToAmount="";
  this.ToAmountUSD="";
  this.CreateUser="";
  this.CreateDate="";
  this.LastUpdUser="";
  this.LastUpdDate="";
  this.SignedCo="";
  this.VendorCode="";
  this.GLCode="";
  // 生成行ID
  this.RowSequenceID=getTableRowRandomId();
}

// --------------------------------------------------------------
// 第四层数据
function LevelRowObject4() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "Item":"",
	"ConfirmDate":"",
    "ReDateFrom":"",
    "ReDateTo":"",
    "ReQuantity":"",
    "SeQuantity":"",
    "SeRemainingQuantity":"",
    "PaQuantity":"TEXT",
	"CreateUser":"",
	"CreateDate":"",	
	"LastUpdUser":"",
	"LastUpdDate":""
  };
  
  this.Item="";
  this.ConfirmDate="";
  this.ReDateFrom="";
  this.ReDateTo="";
  this.ReQuantity="";
  this.SeQuantity="";
  this.SeRemainingQuantity="";
  this.PaQuantity="";
  this.CreateUser="";
  this.CreateDate="";
  this.LastUpdUser="";
  this.LastUpdDate="";
  // 生成行ID
  this.RowSequenceID=getTableRowRandomId();
}

// 第三层数据对象
function LevelRowObject3a() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "Item":"",
	"CNType":"",
	"OriginalInvoiceID":"URL",
	"OriginalInvLine":"TEXT",
	"CostType":"",
    "CostItemID":"",
    "VendorCircuitID":"",
	"VendorRefNo":"",
    "PONumber":"",
	"POLineNum":"",
    "PaidCurrency":"",
    "PaidUnitPrice":"",
    "PaidQuantity":"",
    "PaidAmount":"",
    "PaidAmountUSD":"",
    "CrdQuantity":"",
    "CrdAmount":"",
    "CrdAmountUSD":"",
	"WithholdAmount":"",
    "WithholdAmountUSD":"",
    "CrQuantity":"TEXT",
    "CrAmount":"TEXT",
	"CrAmountUSD":"",
	"DebitMemoNo":"",
    "CreateUser":"",
	"CreateDate":"",	
	"LastUpdUser":"",
	"LastUpdDate":"",
	"SignedCo":"",
	"VendorCode":"",
	"GLCode":"",
	"OriginalInvLineID":""
  };
  // 对象属性
  this.Item="";
  this.CNType="";
  this.OriginalInvoiceID="";
  this.OriginalInvLine="";
  this.CostType="";
  this.CostItemID="";
  this.VendorCircuitID="";
  this.VendorRefNo="";
  this.PONumber="";
  this.POLineNum="";
  this.PaidCurrency="";
  this.PaidUnitPrice="";
  this.PaidQuantity="";
  this.PaidAmount="";
  this.PaidAmountUSD="";
  this.CrdQuantity="";
  this.CrdAmount="";
  this.CrdAmountUSD="";
  this.CrQuantity="";
  this.CrAmount="";
  this.CrAmountUSD="";
  this.WithholdAmount="";
  this.WithholdAmountUSD="";
  this.DebitMemoNo="";
  this.CreateUser="";
  this.CreateDate="";
  this.LastUpdUser="";
  this.LastUpdDate="";
  this.SignedCo="";
  this.VendorCode="";
  this.GLCode="";
  this.OriginalInvLineID="";
  // 生成行ID
  this.RowSequenceID=getTableRowRandomId();
}

// --------------------------------------------------------------
// 第四层数据
function LevelRowObject4a() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "Item":"",
	"ConfirmDate":"",
    "ReDateFrom":"",
    "ReDateTo":"",
    "MPaidQuantity":"",
    "MCrdQuantity":"",
    "MCrdRemainingQuantity":"",
    "MCrQuantity":"TEXT",
	"CreateUser":"",
	"CreateDate":"",	
	"LastUpdUser":"",
	"LastUpdDate":""
  };
  
  this.Item="";
  this.ConfirmDate="";
  this.ReDateFrom="";
  this.ReDateTo="";
  this.MPaidQuantity="";
  this.MCrdQuantity="";
  this.MCrdRemainingQuantity="";
  this.MCrQuantity="";
  this.CreateUser="";
  this.CreateDate="";
  this.LastUpdUser="";
  this.LastUpdDate="";
  // 生成行ID
  this.RowSequenceID=getTableRowRandomId();
}

// 创建列表行ID随机字符串
function getTableRowRandomId(){
  return (new Date()).getTime()+""+Math.ceil(Math.random()*100);
}
// 动态创建一个对象的ID
var PAGE_ELEMENT_MAX_INDEX = 1;
function getElementObjectId(){
  var RandNum = Math.ceil(Math.random()*100000);
  var id = "obj_"+RandNum+"_"+PAGE_ELEMENT_MAX_INDEX;
  PAGE_ELEMENT_MAX_INDEX++;
  return id;
}

// 读取 CostItem 信息
var OLD_ChargeTo_Vendor_PONumberVal = "";
function getCostItemInfomation(obj) {
  var ChargeToVal  = $("#ChargeTo").val();
  var VendorRefVal = "";
  var PONumberVal  = "";
  
  var jqObj = $(obj);
  var className = jqObj.attr("class");
  if(className=="class_VendorRef"){
    VendorRefVal = jqObj.val();
    PONumberVal  = jqObj.parent().next("td").children("INPUT").val();
  } else {
    VendorRefVal =jqObj.parent().prev("td").children("INPUT").val();
    PONumberVal  = jqObj.val();
  }

  // 检查必须输入值的条件
  if(ChargeToVal=="" || VendorRefVal=="" || PONumberVal=="" ){
    return;
  }
  var NewInputVal = ChargeToVal+"|"+VendorRefVal+"|"+PONumberVal;
  if(OLD_ChargeTo_Vendor_PONumberVal==NewInputVal){
  // 如果值没有修改，则返回
  // return;
  }
  OLD_ChargeTo_Vendor_PONumberVal = NewInputVal;
  // 执行同步 ajax 查询
  var dataParam = "a=getCostItem&ChargeTo="+ChargeToVal+"&VendorRef="+VendorRefVal+"&PONumber="+PONumberVal;
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam,
    success:backCostItemInfomation,
    async:false
  });
  
}

// 当拉动滚动条时，调整表头同步滚动
function InvoiceContentScroll(obj) {
  $("#ListContentHeader_1")[0].scrollLeft = obj.scrollLeft;
}
function CostItemContentScroll(obj){
  $("#ListContentHeader_2")[0].scrollLeft = obj.scrollLeft;
}
function CNCostItemContentScroll(obj){
  $("#ListContentHeader_2a")[0].scrollLeft = obj.scrollLeft;
}
function MatchReceivingContentScroll(obj){
  $("#ListContentHeader_3")[0].scrollLeft = obj.scrollLeft;
}
function CNMatchReceivingContentScroll(obj){
  $("#ListContentHeader_3a")[0].scrollLeft = obj.scrollLeft;
}
function PaymentHistoryContentScroll(obj){
  $("#ListContentHeader_4")[0].scrollLeft = obj.scrollLeft;
}

//**  更新第二层表格中的 indexdata 和 Item 
function UpdateInvoiceLineData() {
  var InvoiveLineParam = "";
  unsaved=true;
  $("#DataTableLevel2 tr").each( function(i) { 
  
	 // alert(document.getElementById('pagefrom').value);
	  if(i==null){
		  
		  }
	  i=i+parseInt(document.getElementById('pagefrom').value);		 
    $(this).attr("dataindex", i+1);
    $(this).children(":first").children(":first").html( i+1 );
    if( $(this).attr("dataid")!=undefined && $(this).attr("dataid")!=""){
      InvoiveLineParam +=$(this).attr("dataid")+":"+(i+1)+";";
    }
  // $(this).children(":first DIV").html(i+1);
  });
  return InvoiveLineParam;
}

// 增加多行 Event log 
function EventLogMoreRow(obj){
  var len = parseInt($(obj).next("INPUT").val());
  len = (isNaN(len) || len <=0 )? 1 : len;
  for(i=0; i<len; i++) {
    EventLogAddRow();
  }
}

// Event log 新增一行
function EventLogAddRow(){
  // EventLogAddRow
  var prefix = "swfUpload";
  var LogIndex =  parseInt( $("#EventLogEditTable").attr("totalrow"));
  var rowClass = "EventLogEvenRow";
  if( LogIndex%2 == 0 ){
    rowClass = "EventLogOddRow";
  }
  var RandomId = "row_"+getTableRowRandomId();
  
  // 如果 EventLog 行没有存在则创建行
  if($("#"+prefix+"Button_"+LogIndex).attr("id")==undefined){
    LogIndex = LogIndex+1;
    var TrRow1 = $("<tr class='"+rowClass+"' id='"+RandomId+"' rownum='"+LogIndex+"' >");
    TrRow1.append($("<td>Event/Doc Type :</td>"));
    var tdObj = $("<td />");
    tdObj.append( $( $("#EventLogEditTable select:first").parent().html()) );
    TrRow1.append(tdObj);
    $("#EventLogButtonRow").before(TrRow1);
    var TrRow2 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow2.append($("<td>Event/Doc Details :</td><td><textarea name='LogDescription[]' cols='55' rows='3' ></textarea></td>"));
    $("#EventLogButtonRow").before(TrRow2);
    var TrRow3 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow3.append($("<td>Attachment :</td><td align='left' ><input type='hidden' name='LogAttachment[]' id='log_attm"+LogIndex+"' value=''/>"+
      "<table><tr><td><input type='button' name='uploadButton' value='Upload' onClick='javascript:openWindow(\"file_upload.php?atchName=log_attm&pathName=log_attm_path&indexValue="+LogIndex+"\",600,500,0,1)'></td><td><span id='log_attm_path"+LogIndex+"'></span>"+
      "<span id='"+prefix+"FileName_"+LogIndex+"'></span><span style='display: none;' id='"+prefix+"Object_"+LogIndex+"'>"+
      "<span id='"+prefix+"Button_"+LogIndex+"' ></span></span></td></tr></table></td>"));
    $("#EventLogButtonRow").before(TrRow3);
	var TrRow4 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow4.append($("<td>Email Address : <br/></td><td><input type=\"hidden\" name=\"LogEmailAddress[]\"><input type='text' name='LogEmailUserName[]' size='55' disabled /> <a href=\"javascript:openWindow('/Lib/GetMgtToEventLog.php?FormName=Input&FieldID=LogEmailAddress[]&FieldName=LogEmailUserName[]&ID="+(LogIndex-1)+"',300,200,1,1)\"><img src=\"../../../Lib/search.gif\" style=\"border-width:0px\"></a> <a href=\"javascript:clearEventLogEmail("+(LogIndex-1)+")\"><img src=\"../../../Lib/del.gif\" style=\"border-width:0px\"></a></td>"));
    $("#EventLogButtonRow").before(TrRow4);
  }
  // 创建进度对话框
  if($("#"+prefix+"Progress_"+LogIndex).attr("id")==undefined || $("#"+prefix+"Progress_"+LogIndex).attr("id")==""){
    $("body").append($("<div id='"+prefix+"Progress_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
    $("body").append($("<div id='"+prefix+"Cancel_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
  }
  $("#EventLogEditTable").attr("totalrow", LogIndex);
  
/*
  FlashUploadFile(LogIndex, "swfUpload", "");
*/
}

// 增加多行 Event log
function InvEventLogMoreRow(obj){
  var len = parseInt($(obj).next("INPUT").val());
  len = (isNaN(len) || len <=0 )? 1 : len;
  for(i=0; i<len; i++) {
    InvEventLogAddRow();
  }
}

// Event log 上新增一行数据
function InvEventLogAddRow(ParentRowId, ParentRowDataId) {
  var prefix = "InvUpload";
  var LogIndex =  parseInt( $("#InvEventLogEditTable").attr("totalrow"));
  var RandomId = "row_"+getTableRowRandomId();
  
  // 如果沒有參数, 就是第一次加载
  if(ParentRowId==undefined || ParentRowId=="" ){
	ParentRowId = $("#DataTableLevel2").attr("current_row_id"); 
	ParentRowDataId = $("#DataTableLevel2").attr("current_dataid"); 
  }
  // 如果是第一次加载时，需要给第一行设置ID 和父对象
  if(ParentRowId==undefined || ParentRowId=="" ){
    // showModeDialog("<br />Please add invoice line infomation<br />");
    return;
  }
  // 处理奇偶行变色
  var curDataRowLength = $("#InvEventLogEditTable tr[parentid='"+ParentRowId+"']").length;
  var rowClass = "EventLogEvenRow";
  if( curDataRowLength%2 == 0 ){
    rowClass = "EventLogOddRow";
  }
  // 如果 EventLog 行没有存在则创建行
  LogIndex = LogIndex+1;
  //LogIndex = LogIndex+2;
  var RandomId = "row_"+getTableRowRandomId();
  var TrRow1 = $("<tr class='"+rowClass+"' id='"+RandomId+"' parentid='"+ParentRowId+"' parentdataid='"+ParentRowDataId+"' rownum='"+LogIndex+"' >");
  TrRow1.append($("<td>Event/Doc Type :</td>"));
  var tdObj = $("<td />");
  tdObj.append( $( $("#SelectEventLogDocTypeHtml").html()) );
  TrRow1.append(tdObj);
  $("#InvEventLogButtonRow").before(TrRow1);
  var TrRow2 = $("<tr class='"+rowClass+"' parentid='"+ParentRowId+"' parentdataid='"+ParentRowDataId+"' rownum='"+LogIndex+"' >");
  TrRow2.append($("<td>Event/Doc Details : </td><td><textarea name='InvLogDescription[]' cols='55' rows='3' ></textarea></td>"));
  $("#InvEventLogButtonRow").before(TrRow2);
  var TrRow3 = $("<tr class='"+rowClass+"' parentid='"+ParentRowId+"' parentdataid='"+ParentRowDataId+"' rownum='"+LogIndex+"' >");
  TrRow3.append($("<td>Attachment :</td><td align='left'><input type='hidden' name='InvLogAttachment[]' id='inv_attm"+LogIndex+"' value=''/><table><tr><td><input type='button' name='uploadButton' value='Upload' onClick='javascript:openWindow(\"file_upload.php?atchName=inv_attm&pathName=inv_attm_path&indexValue="+LogIndex+"\",600,500,0,1)'><input style='display: none;' type='' name='dummy'></td><td><span id='inv_attm_path"+LogIndex+"'></span><span id='"+prefix+"FileName_"+(LogIndex+1)+"'></span>"+
    "<span style='display: none;' id='"+prefix+"Object_"+(LogIndex+1)+"'><span id='"+prefix+"Button_"+(LogIndex+1)+"' ></span></span></td></tr></table></td>"));
  $("#InvEventLogButtonRow").before(TrRow3);
  var TrRow4 = $("<tr class='"+rowClass+"' parentid='"+ParentRowId+"' parentdataid='"+ParentRowDataId+"' rownum='"+LogIndex+"' >");
  TrRow4.append($("<td>Email Address : <br/></td><td><input type=\"hidden\" name=\"InvLogEmailAddress[]\"><input type='text' name='InvLogEmailUserName[]' size='55' disabled /> <a href=\"javascript:openWindow('/Lib/GetMgtToEventLog.php?FormName=Input&FieldID=InvLogEmailAddress[]&FieldName=InvLogEmailUserName[]&ID="+(LogIndex-1)+"',300,200,1,1)\"><img src=\"../../../Lib/search.gif\" style=\"border-width:0px\"></a> <a href=\"javascript:clearInvEventLogEmail("+(LogIndex-1)+")\"><img src=\"../../../Lib/del.gif\" style=\"border-width:0px\"></a></td>"));
  $("#InvEventLogButtonRow").before(TrRow4);
  
  // 创建进度对话框
  if($("#"+prefix+"Progress_"+(LogIndex+1)).attr("id")==undefined || $("#"+prefix+"Progress_"+(LogIndex+1)).attr("id")==""){
    $("body").append($("<div id='"+prefix+"Progress_"+(LogIndex+1)+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
    $("body").append($("<div id='"+prefix+"Cancel_"+(LogIndex+1)+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
  }
  
  // 更新行号计数器
  $("#InvEventLogEditTable").attr("totalrow", LogIndex);
//  FlashUploadFile((LogIndex+1), "InvUpload", "");
}

// Event log 列表里面显示一行
function InvEventLogListRow(objectId, data){
  var item = $("#"+objectId+" tr").lengt;
  var eventRow = "";
  eventRow+='<TR style="DISPLAY: block" refid="33" >';
  eventRow+='<TD height=23 align=left valing="top"><DIV align=center>'+item+'</DIV></TD>';
  eventRow+='<TD align=left valing="top"><DIV align=center>'+data.DocType+'</DIV></TD>';
  eventRow+='<TD align=left valing="top"><DIV align=center>'+data.Description+' </DIV></TD>';
  eventRow+='<TD align=left valing="top"><DIV align=center><A href="File/pietty0327.exe" target=_blank>'+data.Attachment+'</A></DIV></TD>';
  eventRow+='<TD align=left valing="top"><DIV align=center>'+data.CreateDate+'</DIV></TD>';
  eventRow+='<TD align=left valing="top"><DIV align=center>'+data.CreateUser+'</DIV></TD>';
  eventRow+='</TR>';

  $("#"+objectId+" tbody").append($(eventRow));
}

/** 查询 Cost Item 数据 */
function LoadCostItemInfo(CostItemID,RowID) {
  /*
  var VendorRef = $("#InvoiveEditDataTable td[col_name='VendorRef']").children("INPUT:first").val();
  var PoNumVal  = $("#InvoiveEditDataTable td[col_name='PONum']").children("INPUT:first").val();
  var VendorCode = $("#VendorCode").val();
  var Currency   = $("#Currency").val();
  var SignedCo   = $("#SignedCo").val();
  
  if(SignedCo=="") {
    showModeDialog("Please select Charge To Company.");
    return;
  }
  if(VendorCode=="") {
    showModeDialog("Please select Vendor");
    return;
  }
  if(Currency=="") {
    showModeDialog("Please select Currency");
    return;
  }
  if(VendorRef=="" && PoNumVal=="" ) {
    showModeDialog("Please Input PO Number and Vendor Reference");
    return;
  }

  */
  var CurrentRowID = $("#DataTableLevel2").attr("current_row_id");
  showModeMessage("Please wait...");
  
  if (CurrentRowID!=RowID){
	$("#DataTableLevel2 tr[id='"+RowID+"']").click();
  }
  
	//Auto match receive period
	var PeriodFrom_year = document.getElementById("PeriodFrom_year").value;
	var PeriodFrom_month = document.getElementById("PeriodFrom_month").value;
	var PeriodFrom_day = document.getElementById("PeriodFrom_day").value;

	var PeriodTo_year = document.getElementById("PeriodTo_year").value;
	var PeriodTo_month = document.getElementById("PeriodTo_month").value;
	var PeriodTo_day = document.getElementById("PeriodTo_day").value;
	
	if (PeriodFrom_year !='' && PeriodTo_year !=''){
		var noofmonth = CalculateQuantityByPeriod(PeriodFrom_year,PeriodFrom_month,PeriodFrom_day,PeriodTo_year,PeriodTo_month,PeriodTo_day);
	}
  
  var dataParam = "a=ajaxCostItemInfo&CostItemID="+CostItemID+"&PeriodQty="+noofmonth;
  //var dataParam = "a=ajaxCostItemInfo&VendorRef="+VendorRef+"&PoNum="+PoNumVal+
  //"&VendorCode="+VendorCode+"&Currency="+Currency+"&SignedCo="+SignedCo;

  $.ajax({
	type: "POST",
	url: "ajax_call.php",
	data:dataParam,
	success:backLoadCostItemInfo,
	async:false
  });
  // 隐藏提示窗口
  window.setTimeout("hiddenModeDialog()", 1000);
}

function backLoadCostItemInfo(serverData){
  try{
    //eval("var backServerData = "+serverData+";");
	console.log(serverData.toString());
 
	var backServerData = JSON.parse(serverData);
    var CostItemData = backServerData.CostItem;
    var MatchData = backServerData.Match;
	if (CostItemData==''){
		showModeDialog("No Cost Item find.");
		return false;
	}
	/*
	if( CostItemData!=undefined && CostItemData!="" ){
      //var CostItemIdArr = new Array();
      var HasCostItemRow = false;
	  //var RowDataId = $("#DataTableLevel2").attr("current_dataid");
	  $("#DataTableLevel3 tr[parentdataid='"+RowDataId+"']").each(function(i){
        var IdVal = $(this).find("td[COL_NAME='CostItemID'] INPUT").val();
        if(CostItemData.CostItemID==IdVal) {
          HasCostItemRow=true;
        }
      });
      // 如果已经
      if(HasCostItemRow){
        //$("#"+RowId+" td[COL_NAME='CostItemID'] INPUT").val("");
        showModeDialog("<br>Cost Item has selected<br>");
        return;
      }
    }
	*/
    var CostItemIDArr = new Array();
	var RowDataId = $("#DataTableLevel2").attr("current_dataid");
    // 查询页面已经显示了多少 CostItem
    //$("#DataTableLevel3 td[COL_NAME='CostItemID'] INPUT").each(function(i){
	$("#DataTableLevel3 tr[parentdataid='"+RowDataId+"'] td[COL_NAME='CostItemID'] div a").each(function(i){
      var IdVal = $(this).html();
      if(IdVal!=""){
        CostItemIDArr.push(IdVal);
      }
    });
    
    for(var i=0; i<CostItemData.length; i++ ) {
      // 去除已经显示了的 CostItem
      var NoCostItemId = true;
      var CostItemID = CostItemData[i].CostItemID;
      for(j=0; j<CostItemIDArr.length; j++ ){
        if(CostItemIDArr[j]==CostItemID){
          NoCostItemId = false;
        }
      }
      if(NoCostItemId) {
        AddCostItemLine(CostItemData[i], 'Y');
		$("#DataTableLevel3 tr:last").click();
		var noReceiving = true;
		for(var k=0; k<MatchData.length; k++ ){
			// 去除已经显示了的 CostItem
			var NoReceiptId = true;
			var ReceiptID = MatchData[k].ReceiptID;
			var MatchCostItemID = MatchData[k].CostItemID;
			if(MatchCostItemID != CostItemID){
				NoReceiptId = false;
			}
			if(NoReceiptId) {
				AddReceiving(MatchData[k]);				
				noReceiving = false;
			}		  
		}
		if(noReceiving){
			LockLv3Input("3");
		} else {
			var Lv3RowDataId = $("#DataTableLevel3").attr("current_row_id");
			var PaQobj = $("#"+Lv3RowDataId).find("td[COL_NAME='PaQuantity'] INPUT");
			noofmonth = PaQobj.val();
			if(noofmonth){
				ChangedLevel3Quantity(PaQobj);
			}
		}
      }
    }
    // 单击第三层第一行
	//$("#DataTableLevel3 tr[parentdataid='"+RowDataId+"']:last").click();
	/*
	var Level3CurrentRowId = $("#DataTableLevel3").attr("current_row_id");
    if(Level3CurrentRowId==undefined || Level3CurrentRowId==""){
      if($("#DataTableLevel3 tr").length > 0) {
        //$("#DataTableLevel3 tr:first").click();
		$("#DataTableLevel3 tr:last").click();
		//$("#DataTableLevel3 tr[id="+Level3CurrentRowId+"]").click();
      }
    }
	*/
	
	//var CIRowIDArr = new Array();
	//$("#DataTableLevel3 tr[parentdataid='"+RowDataId+"']").each(function(i){
		/*var CIDataID = $(this).attr('dataid');
		if(CIDataID!=""){
			CIDataIDArr.push(CIDataID);
		}*/
		/*var CIRowID = $(this).attr('id');
		if(CIRowID!=""){
			CIRowIDArr.push(CIRowID);
		}
    });
	
	
    // 查询页面已经显示了多少 收货ID
    var ReceiptIDArr = new Array();
	var DataIDArr = new Array();
	//var RowDataId2 = $("#DataTableLevel3").attr("current_dataid");
    $("#DataTableLevel4 tr").each(function(i){
	//$("#DataTableLevel4 tr[parentdataid='"+RowDataId2+"']").each(function(i){
      var receiptid = $(this).attr("receiptid");
	  var parentid = $(this).attr("parentid");
      if(receiptid!=undefined && receiptid!="" ) {
        ReceiptIDArr.push(receiptid);
		DataIDArr.push(parentid);
      }
    });
    for(var i=0; i<MatchData.length; i++ ){
      // 去除已经显示了的 CostItem
      var NoReceiptId = true;
      var ReceiptID = MatchData[i].ReceiptID;
      for(j=0; j<ReceiptIDArr.length; j++ ){
		//alert(CIDataIDArr.indexOf(DataIDArr[j]));
        if(ReceiptIDArr[j]==ReceiptID && CIRowIDArr.indexOf(DataIDArr[j]) !=-1){
          NoReceiptId = false;
        }
      }
      if(NoReceiptId) {
        AddReceiving(MatchData[i]);
      }
	  
    }*/
  } catch(e) {
	  console.log(e.toString());
  // do nothing
  }
}

// 指定 CostItemId, 查询CostItem相关信息及Receiving信息
function LoadCostItemInfoFromID(objId){
  // 显示等待提示框
  showModeMessage("Please wait...");
  // 延迟异步调用
  window.setTimeout("LoadCostItemInfoData('"+objId+"')", 500);
}
// 实现应该是 LoadCostItemInfoFromID 函数的功能，
// 分离代码是为了使查询窗口的JS与父窗口的JS异步执行
function LoadCostItemInfoData(objId)
{
  var CostItemID = $("#"+objId).val();
  var RowId = $("#"+objId).parent().parent().parent().attr("id");
  var Currency   = $("#Currency").val();
  // 清除当前 CostItem 的值, 目的是方便查询是否有相同的 CostItem
  $("#"+objId).val("");
  var dataParam = "a=ajaxCostItemFromID&CostItemID="+CostItemID+"&RowId="+RowId+"&Currency="+Currency;
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam,
    success:backCostItemFromID,
    async:false
  });
  window.setTimeout("hiddenModeDialog()", 1000);
}
function backCostItemFromID(serverData) {
  try{
    eval("var backServerData = "+serverData+";");
    var CostItemData = backServerData.CostItem[0];
    var MatchData = backServerData.Match;
    var RowId = backServerData.RowId;
    // 查询一下是否已经有了相同的行, 如果有了则不需要再加入
    if( CostItemData.CostItemID!=undefined && CostItemData.CostItemID!="" ){
      var CostItemIdArr = new Array();
      var HasCostItemRow = false;
	  var RowDataId = $("#DataTableLevel2").attr("current_dataid");
      //$("#DataTableLevel3 td[COL_NAME='CostItemID'] INPUT").each(function(i){
	  $("#DataTableLevel3 tr[parentdataid='"+RowDataId+"']").each(function(i){
        var IdVal = $(this).find("td[COL_NAME='CostItemID'] INPUT").val();
        if(CostItemData.CostItemID==IdVal) {
          HasCostItemRow=true;
        }
      });
      // 如果已经
      if(HasCostItemRow){
        $("#"+RowId+" td[COL_NAME='CostItemID'] INPUT").val("");
        showModeDialog("<br>Cost Item has selected<br>");
        return;
      }
    }
    
    // 更新 CostItem 信息
    if(CostItemData!=undefined) {
      $("#"+RowId+" td ").each(function(i){
        var ColName = $(this).attr("COL_NAME");
        eval("var ColValue=CostItemData."+ColName);
        if(ColValue!=undefined && ColValue!="" ){
          SetTableCellValue($(this), ColValue);
        }
      });
    }
    
    // 更新或是新增一行数据
    if(MatchData!=undefined) {
      for(var i=0; i<MatchData.length; i++ ){
        AddReceiving(MatchData[i]);
      }
    }
  } catch(e) {
   // do nothing
  }
}

/** 查询 Original Invoice 数据 */
function LoadOriginalInvoiceInfo(ID,RowID,InvoiceLineID,SignedCo) {
  /* 
  var VendorRef = $("#InvoiveEditDataTable td[col_name='VendorRef']").children("INPUT:first").val();
  var PoNum  = $("#InvoiveEditDataTable td[col_name='PONum']").children("INPUT:first").val();
  var SignedCo   = $("#SignedCo").val();
  var VendorCode = $("#VendorCode").val();
  var Currency   = $("#Currency").val();
  
  if(SignedCo=="") {
    showModeDialog("Please select Charge To Company.");
    return;
  }
  if(VendorCode=="") {
    showModeDialog("Please select Vendor");
    return;
  }
  if(Currency=="") {
    showModeDialog("Please select Currency");
    return;
  }
  if(VendorRef=="" && PoNum=="" ) {
    showModeDialog("Please Input PO Number and Vendor Reference");
    return;
  }
   */
  
  var CurrentRowID = $("#DataTableLevel2").attr("current_row_id");
  showModeMessage("Please wait...");
  
  if (CurrentRowID!=RowID){
	$("#DataTableLevel2 tr[id='"+RowID+"']").click();
  }
 
  //var dataParam = "a=ajaxOriginalInvoiceInfo&InvoiceLineId="+InvoiceLineId+"&Currency="+Currency+"&VendorCode="+VendorCode+"&SignedCo="+SignedCo+"&VendorRef="+VendorRef+"&PoNum="+PoNum;
  var dataParam = "a=ajaxOriginalInvoiceInfo&ID="+ID+"&InvoiceLineID="+InvoiceLineID+"&SignedCo="+SignedCo;

//alert("dataParam : " + dataParam);

  $.ajax({
	type: "POST",
	url: "ajax_call.php",
	data:dataParam,
	success:backLoadOriginalInvoiceInfo,
	async:false
  });
  // 隐藏提示窗口
  window.setTimeout("hiddenModeDialog()", 1000);
}

function backLoadOriginalInvoiceInfo(serverData){
  try{
    eval("var backServerData = "+serverData+";");
    var OriginalInvoiceData = backServerData.OriginalInvoice;
    var CNMatchData = backServerData.CNMatch;
    
	if (OriginalInvoiceData==''){
		showModeDialog("No Original Invoice find.");
		return false;
	}


    var CostItemIDArr = new Array();
	var OriginalInvoiceValArr = new Array();
	var OriginalLineValArr = new Array();
	var RowDataId = $("#DataTableLevel2").attr("current_dataid");
    // 查询页面已经显示了多少 CostItem
    //$("#DataTableLevel3 td[COL_NAME='CostItemID'] INPUT").each(function(i){
	$("#DataTableLevel3a tr[parentdataid='"+RowDataId+"'] td[COL_NAME='CostItemID'] DIV").each(function(i){
      var Obj = $(this);
	  var OriginalInvoiceVal = Obj.parent().prev().prev().prev().find("DIV A").html();
	  var IdVal = $(this).html();
      if(IdVal!=""){
        CostItemIDArr.push(OriginalInvoiceVal+":"+IdVal);
      } else {		
		var Obj = $(this);
		var OriginalInvoiceVal = Obj.parent().prev().prev().prev().find("DIV A").html();
		var OriginalLineVal = Obj.parent().prev().prev().find("DIV INPUT").val();
		//OriginalInvoiceValArr.push(OriginalInvoiceVal);
		//OriginalLineValArr.push(OriginalLineVal);
		if (OriginalInvoiceVal!="" && OriginalLineVal !=""){
			CostItemIDArr.push(OriginalInvoiceVal+":"+OriginalLineVal);
		}
	  }
    });
    
    for(var i=0; i<OriginalInvoiceData.length; i++ ) {
      // 去除已经显示了的 CostItem
      var NoCostItemId = true;
      var CostItemID = OriginalInvoiceData[i].CostItemID;
	  var OriginalInvoice = OriginalInvoiceData[i].OriginalInvoiceID;
	  var OriginalLine = OriginalInvoiceData[i].OriginalInvLine;
      for(j=0; j<CostItemIDArr.length; j++ ){
        if(CostItemIDArr[j]==OriginalInvoice+":"+CostItemID || CostItemIDArr[j]==OriginalInvoice+":"+OriginalLine){
			NoCostItemId = false;
        }
      }
      if(NoCostItemId) {
        AddCNCostItemLine(OriginalInvoiceData[i], 'Y');
		//$("#DataTableLevel3a tr[parentdataid='"+RowDataId+"']:last").click();
		$("#DataTableLevel3a tr:last").click();
		var noReceiving = true;
		for(var k=0; k<CNMatchData.length; k++ ){
			// 去除已经显示了的 CostItem
			var NoReceiptId = true;
			var ReceiptID = CNMatchData[k].ReceiptID;
			var MatchCostItemID = CNMatchData[k].CostItemID;
			var MatchOriginalInvoice = CNMatchData[k].OriginalInvoiceID;
			//for(j=0; j<ReceiptIDArr.length; j++ ){
				//alert(CIDataIDArr.indexOf(DataIDArr[j]));
			if(MatchCostItemID != CostItemID || MatchOriginalInvoice !=OriginalInvoice){
				NoReceiptId = false;
			}
			//}
			if(NoReceiptId) {
				AddCNReceiving(CNMatchData[k]);
				noReceiving = false;
			}			
		}
		
		if(noReceiving && OriginalLine==undefined){
			LockLv3Input("3a");
		}
		//$("#DataTableLevel3 tr:last").click();
		//AddReceiving(MatchData[i]);
      }
    }
    // 单击第三层第一行
	//$("#DataTableLevel3a tr[parentdataid='"+RowDataId+"']:last").click();
	/*
	var Level3CurrentRowId = $("#DataTableLevel3").attr("current_row_id");
    if(Level3CurrentRowId==undefined || Level3CurrentRowId==""){
      if($("#DataTableLevel3 tr").length > 0) {
        //$("#DataTableLevel3 tr:first").click();
		$("#DataTableLevel3 tr:last").click();
		//$("#DataTableLevel3 tr[id="+Level3CurrentRowId+"]").click();
      }
    }
	*/
	/*
	var CIRowIDArr = new Array();
	$("#DataTableLevel3a tr[parentdataid='"+RowDataId+"']").each(function(i){
		var CIRowID = $(this).attr('id');
		if(CIRowID!=""){
			CIRowIDArr.push(CIRowID);
		}
    });
	
	
    // 查询页面已经显示了多少 收货ID
    var ReceiptIDArr = new Array();
	var DataIDArr = new Array();
	//var RowDataId2 = $("#DataTableLevel3").attr("current_dataid");
    $("#DataTableLevel4a tr").each(function(i){
	//$("#DataTableLevel4 tr[parentdataid='"+RowDataId2+"']").each(function(i){
      var receiptid = $(this).attr("receiptid");
	  var parentid = $(this).attr("parentid");
      if(receiptid!=undefined && receiptid!="" ) {
        ReceiptIDArr.push(receiptid);
		DataIDArr.push(parentid);
      }
    });
    for(var i=0; i<CNMatchData.length; i++ ){
      // 去除已经显示了的 CostItem
      var NoReceiptId = true;
      var ReceiptID = CNMatchData[i].ReceiptID;
      for(j=0; j<ReceiptIDArr.length; j++ ){
		//alert(CIDataIDArr.indexOf(DataIDArr[j]));
        if(ReceiptIDArr[j]==ReceiptID && CIRowIDArr.indexOf(DataIDArr[j]) !=-1){
          NoReceiptId = false;
        }
      }
      if(NoReceiptId) {
        AddCNReceiving(CNMatchData[i]);
      }
	  
    }*/
  } catch(e) {
  // do nothing
  }
}

// 指定 CostItemId, 查询CostItem相关信息及Receiving信息
function LoadOriginalInvoiceInfoFromID(objId){
  // 显示等待提示框
  showModeMessage("Please wait...");
  // 延迟异步调用
  window.setTimeout("LoadOriginalInvoiceInfoData('"+objId+"')", 500);
}
// 实现应该是 LoadCostItemInfoFromID 函数的功能，
// 分离代码是为了使查询窗口的JS与父窗口的JS异步执行
function LoadOriginalInvoiceInfoData(objId)
{
  var InvoiceLineId = $("#DataTableLevel2").attr("current_dataid");
  var CostItemID = $("#"+objId).val();
  var RowId = $("#"+objId).parent().parent().parent().attr("id");
  var SignedCo   = $("#SignedCo").val();
  var VendorCode = $("#VendorCode").val();
  var Currency   = $("#Currency").val(); 
  // 清除当前 CostItem 的值, 目的是方便查询是否有相同的 CostItem
  $("#"+objId).val("");
  var dataParam = "a=ajaxOriginalInvoiceFromID&CostItemID="+CostItemID+"&RowId="+RowId+"&Currency="+Currency+"&InvoiceLineId="+InvoiceLineId+"&SignedCo="+SignedCo+"&VendorCode="+VendorCode;
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam,
    success:backOriginalInvoiceFromID,
    async:false
  });
  window.setTimeout("hiddenModeDialog()", 1000);
}
function backOriginalInvoiceFromID(serverData) {
  try{
    eval("var backServerData = "+serverData+";");
    var OriginalInvoiceData = backServerData.OriginalInvoice[0];
    var CNMatchData = backServerData.CNMatch;
    var RowId = backServerData.RowId;
    // 查询一下是否已经有了相同的行, 如果有了则不需要再加入
    if( OriginalInvoiceData.CostItemID!=undefined && OriginalInvoiceData.CostItemID!="" ){
      //var CostItemIdArr = new Array();
      var HasCostItemRow = false;
	  var RowDataId = $("#DataTableLevel2").attr("current_dataid");
      //$("#DataTableLevel3 td[COL_NAME='CostItemID'] INPUT").each(function(i){
	  $("#DataTableLevel3a tr[parentdataid='"+RowDataId+"']").each(function(i){
	    var OIVal = $(this).find("td[COL_NAME='OriginalInvoiceID'] DIV A").html();
        var IdVal = $(this).find("td[COL_NAME='CostItemID'] DIV").html();
        if(OriginalInvoiceData.CostItemID==IdVal && OriginalInvoiceData.OriginalInvoiceID==OIVal) {
          HasCostItemRow=true;
        }
      });
      // 如果已经
      if(HasCostItemRow){
        $("#"+RowId+" td[COL_NAME='OriginalInvLine'] INPUT").val("");
        showModeDialog("<br>Original Invoice with same Cost Item has selected<br>");
        return;
      }
    } else {
	  var HasCostItemRow = false;
	  var RowDataId = $("#DataTableLevel2").attr("current_dataid");
	  $("#DataTableLevel3a tr[parentdataid='"+RowDataId+"']").each(function(i){
        var OIVal = $(this).find("td[COL_NAME='OriginalInvoiceID'] DIV A").html();
		var OILineVal = $(this).find("td[COL_NAME='OriginalInvLine'] INPUT").val();
        if(OriginalInvoiceData.OriginalInvoiceID==OIVal && OriginalInvoiceData.OriginalInvLine==OILineVal) {
          HasCostItemRow=true;
        }
      });
	  // 如果已经
      if(HasCostItemRow){
        $("#"+RowId+" td[COL_NAME='OriginalInvLine'] INPUT").val("");
        showModeDialog("<br>Original Invoice with same Original Line has selected<br>");
        return;
      }
	}
    
    // 更新 CostItem 信息
    if(OriginalInvoiceData!=undefined) {
      $("#"+RowId+" td ").each(function(i){
        var ColName = $(this).attr("COL_NAME");
        eval("var ColValue=OriginalInvoiceData."+ColName);
        if(ColValue!=undefined && ColValue!="" ){
		  if(ColName=="OriginalInvoiceID"){
			eval("var OriginalInvLine=OriginalInvoiceData.OriginalInvLine");			
			if (OriginalInvLine!=undefined){
				ColValue = '<a href="payment.php?id='+ColValue+'&InvoiceLine='+OriginalInvLine+'" target="_blank">'+ColValue+'</a>';
			} else {
				ColValue = '<a href="payment.php?id='+ColValue+'" target="_blank">'+ColValue+'</a>';
			}
		  }
          SetTableCellValue($(this), ColValue);
        }
      });
	  if (OriginalInvoiceData.OriginalInvLine > 0) {
		var current_row_id = $("#DataTableLevel3a").attr("current_row_id");
		var CrQuantityInputObj = $("#DataTableLevel3a tr[id='"+current_row_id+"'] td[COL_NAME='CrQuantity'] DIV INPUT");
		//CrQuantityInputObj.attr("readonly", "readonly");
		CrQuantityInputObj.removeAttr("onblur");
		CrQuantityInputObj.removeAttr("onfocus");
		setObjectReadonly(CrQuantityInputObj);
	  }
    }
    
    // 更新或是新增一行数据
    if(CNMatchData!=undefined) {
      for(var i=0; i<CNMatchData.length; i++ ){
        AddCNReceiving(CNMatchData[i]);
      }
    }
  } catch(e) {
   // do nothing
  }
}

/*
function LoadTaxFlagCostItemInfo(){

  var rowObj = new LevelRowObject3();
  var TableTotalRowLength = $("#DataTableLevel3 tr").length;
  
  var trRowId = "row_"+rowObj.RowSequenceID;
  // 读取父级数据中的当前行
  var ParentRowId = $("#DataTableLevel2").attr("current_row_id");
  var ParentDataId = $("#DataTableLevel2").attr("current_dataid");
  // 当有对象输入时，查询当前数据的父记录
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    var tblISInvLineID = arguments[0].InvLineID;
    $("#DataTableLevel2 tr[dataindex!='']").each( function(i){
      var pDataId = $(this).attr("dataid");
      if(pDataId==tblISInvLineID) {
        ParentRowId = $(this).attr("id");
        ParentDataId = $(this).attr("dataid");
      }
    });
  } else {
    if(ParentRowId==undefined || ParentRowId==""){
      alert("1"+msg_not_select_invoice);
      return;
    }
  }
  
  // 当前子类别的数量
  ItemLength = $("#DataTableLevel3 tr[parentid="+ParentRowId+"]").length;
  var trObj = $("<tr />");
  trObj.click( function() {
    SelectContentRow(this);
    SelectReceivingRow();
  });
  
  trObj.attr("dataindex", TableTotalRowLength);
  trObj.attr("id", trRowId );
  trObj.attr("parentid", ParentRowId );
  trObj.attr("dataid", "");
  trObj.attr("parentdataid", ParentDataId );
  trObj.attr("taxflag", "true");
  trObj.css("display","none");
  
  for (var FID in rowObj.HtmlTagType){
    var FiledType = eval("rowObj.HtmlTagType."+FID);
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="Item"){
      divObj.css("text-align", "center");
      divObj.css("font-weight", "bold");
      divObj.append( (ItemLength+1) );
    }
    if(FiledType!=undefined && FiledType=="TEXT") {
      var onblur="";
      var readonly="";
	  var value="";
	  var PaAmount=parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT").val());
      if(FID=="CostItemID"){readonly='readonly="readonly"';};
      if(FID=="PaAmount"){readonly='readonly="readonly"';value='value="'+PaAmount+'"';}
      if(FID=="PaQuantity"){readonly='readonly="readonly"';value='value="1"';}
      var textObj = $("<input type='text' "+onblur+" id='"+getElementObjectId()+"' "+readonly+value+"/>");
      textObj.addClass("class_"+FID);
      divObj.append(textObj);
    }
    if(FiledType!=undefined && FiledType=="DATE") {
      var DateStr = $("#DateInputHtml").html();
      var regJs=/<script.*?>.*?<\/script>/ig;  // 去除 js 脚本
      var regName = /DateInputHtml/ig
      newDateStr = DateStr.replace(regJs, ""); // 交换每一对单词。
      newDateStr = newDateStr.replace(regName, FID+"_"+TableTotalRowLength); // 交换每一对单词。
      tdObj.attr("nowrap", "nowrap");
      tdObj.append($(newDateStr));
    }
	if(FID=="SignedCo" || FID=="VendorCode" || FID=="GLCode"){
    	tdObj.attr("style", "display:none");
    }
    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  
  // 行对象加入到 Html 中
  $("#DataTableLevel3").append(trObj);
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    InitDataToHtml(trRowId, arguments[0]);
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    if(arguments[1]!=undefined && arguments[1]=='Y'){
      $("#"+trRowId).css("display", TableRowDisplay );
    }else {
      $("#"+trRowId).css("display", "none");
    }
  // 隐藏当前行
  }
  var CurrencyObj = $("#Currency");
  setObjectReadonly(CurrencyObj);

}
*/

// JS 计算第三层中数量 分配到第四层中
function ChangedLevel3Quantity(obj) {
  // 如果是只读状态下，则不处理结果
  if(obj.readOnly==true) {
    return;
  }

  var quantity = $(obj).val();
  var CurL3RowId =  $(obj).parent().parent().parent().attr("id");
  var oldvalue = $(obj).attr("oldvalue");
  
  if(parseFloat(oldvalue)==quantity) {
    return;
  }
  
  // 验证输入是否有效
  if( isNaN(parseFloat(quantity)) || parseFloat(quantity)<=0 ) {
	if(quantity<0) {
		var showMsg = "Input Error <br /><br />Quantity have changed to 0 as inputed quantity is less than 0.";
		showModeDialog(showMsg);
	}
    quantity = 0;
  } else {
  // 输入有效但是不规整时，强制设置为规整格式
  quantity = parseFloat(quantity);
  quantity = quantity.myToFixed(4); // 保留两位小数点
  }
  $(obj).val(quantity);
  // 判断输入值大小是否在允许范围
  var ReQuantity = $("#"+CurL3RowId+" td[COL_NAME='ReQuantity'] div").html();
  var SeQuantity = $("#"+CurL3RowId+" td[COL_NAME='SeQuantity'] div").html();
  SeQuantity = parseFloat(SeQuantity);
  ReQuantity = parseFloat(ReQuantity);
  // 修正数据
  SeQuantity = isNaN(SeQuantity)?0:SeQuantity;
  ReQuantity = isNaN(ReQuantity)?0:ReQuantity;
  var MaxQuantity = ReQuantity-SeQuantity;
  if(quantity > MaxQuantity ) {
    var callback = 'SetObjectToFocus()';
    LAST_ACTIVE_OBJECT_ID = obj.id;
    var showMsg = "Input Error <br /><br />Quantity must less than or equal to \""+MaxQuantity+"\".";
    showModeDialog(showMsg, callback, "Y");
    return;
  }
  
  // 如果数量已经修改了，则需要修改相关的数据
  if( parseFloat(oldvalue) != parseFloat($(obj).val()) ) {
    var oldPaymentAmount = getPaymentAmount();
	// 调整第三层中价格数量
    CalculateLeavel3Amount(CurL3RowId);
    // 调整第三层中美元数量
    CalculateLeavel3AmountUSD(CurL3RowId);
    // 动态调整第四层中的数量
    CalculateLeavel4Quantity(CurL3RowId);
	
	CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
  }
}

// JS 计算第三层中数量 分配到第四层中
function ChangedLevel3aQuantity(obj) {
  // 如果是只读状态下，则不处理结果
  if(obj.readOnly==true) {
    return;
  }

  var quantity = $(obj).val();
  var CurL3RowId =  $(obj).parent().parent().parent().attr("id");
  var oldvalue = $(obj).attr("oldvalue");
  
  if(parseFloat(oldvalue)==quantity) {
    return;
  }
  
  var OriginalInvLineID = $(obj).parent().parent().parent().find("td[COL_NAME='OriginalInvLineID'] DIV").html();

  if (OriginalInvLineID > 0) {
	  // 验证输入是否有效
	  if( isNaN(parseFloat(quantity)) || parseFloat(quantity)>=0 ) {
		quantity = 0;
	  } else {
	  // 输入有效但是不规整时，强制设置为规整格式
	  quantity = parseFloat(quantity);
	  quantity = quantity.myToFixed(4); // 保留两位小数点
	  }
	  $(obj).val(quantity);

  } else {
	  // 验证输入是否有效
	  if( isNaN(parseFloat(quantity)) || parseFloat(quantity)>=0 ) {
		if(quantity>0) {
			var showMsg = "Input Error <br /><br />Quantity have changed to 0 as inputed quantity is larger than 0.";
			showModeDialog(showMsg);
		}
		quantity = 0;
	  } else {
	  // 输入有效但是不规整时，强制设置为规整格式
	  quantity = parseFloat(quantity);
	  quantity = quantity.myToFixed(4); // 保留两位小数点
	  }
	  $(obj).val(quantity);
	  // 判断输入值大小是否在允许范围
	  var PaidQuantity = $("#"+CurL3RowId+" td[COL_NAME='PaidQuantity'] div").html();
	  var CrdQuantity = $("#"+CurL3RowId+" td[COL_NAME='CrdQuantity'] div").html();
	  CrdQuantity = parseFloat(CrdQuantity);
	  PaidQuantity = parseFloat(PaidQuantity);
	  // 修正数据
	  CrdQuantity = isNaN(CrdQuantity)?0:CrdQuantity;
	  PaidQuantity = isNaN(PaidQuantity)?0:PaidQuantity;
	  var CompareVal = ((PaidQuantity+CrdQuantity)*-1).toFixed(4);
	  
	  if(quantity < CompareVal) {
		var callback = 'SetObjectToFocus()';
		LAST_ACTIVE_OBJECT_ID = obj.id;
		var showMsg = "Input Error <br /><br />Credited quantity excess original quantity. \""+CompareVal+"\"";
		showModeDialog(showMsg, callback, "Y");
		return;
	  }
  }
  // 如果数量已经修改了，则需要修改相关的数据
  if( parseFloat(oldvalue) != parseFloat($(obj).val()) ) {
    // 调整第三层中价格数量
    CalculateLeavel3aAmount(CurL3RowId);
    // 调整第三层中美元数量
    CalculateLeavel3aAmountUSD(CurL3RowId);
    // 动态调整第四层中的数量
    //CalculateLeavel4aQuantity(CurL3RowId);
	
	//CalculateInvoiceLineTotalAmount();
  }
}

// JS把第三层中的价格换算为美元
function ChangedLevel3Amount(obj){
  // 如果是只读状态下，则不处理结果
  if(obj.readOnly==true) {
    return;
  }
  
  var CurL3RowId =  $(obj).parent().parent().parent().attr("id");
  //var UnitPrice = $("#"+CurL3RowId+" td[COL_NAME='OrUnitPrice'] div").html();
  var UnitPrice = formatNumber($("#"+CurL3RowId+" td[COL_NAME='OrUnitPrice'] div").html());
  var Quantity  = $("#"+CurL3RowId+" td[COL_NAME='PaQuantity'] INPUT").val();
  var Currency = $("#"+CurL3RowId+" td[COL_NAME='OrCurrency'] div").html();
  //var Amount   = parseFloat($(obj).val());
  var OldAmount = formatNumber($(obj).val());
  
  var Exchange  = eval("InvCurExchangeData."+Currency);
  var CalculateAmout = parseFloat(UnitPrice * Quantity * Exchange);
  Amount = (isNaN(OldAmount) || OldAmount < 0)?0:OldAmount;
  if(OldAmount<0) {
	var showMsg = "Input Error <br /><br />Amount have changed to 0 as inputed amount is less than 0.";
	showModeDialog(showMsg);
  }
  CalculateAmout = (isNaN(CalculateAmout))?0:(CalculateAmout*1.035).toFixed(5);
    
  if( Amount > CalculateAmout) {
    var callback = 'SetObjectToFocus()';
    LAST_ACTIVE_OBJECT_ID = obj.id;
	var decimals = findDecimalsByCurrency(Currency);
    var showMsg = "<br>Payment amount exceeds cost item unit price more than 3.5% (Maximum: "+formatCurrency(CalculateAmout,decimals)+").<br />";
    showModeDialog(showMsg, callback, "Y");
    return;
  }
  // 输出数据结果
  
  var decimals = findDecimalsByCurrency(Currency);
  $(obj).val(formatCurrency(Amount,decimals));
  var oldPaymentAmount = getPaymentAmount();
  // 调整第三层中美元数量
  CalculateLeavel3AmountUSD();
  
  CalculateLeavel2PaymentAmount();
  
  CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
}

// JS把第三层CN中的价格换算为美元
function ChangedLevel3aAmount(obj){
  // 如果是只读状态下，则不处理结果
  if(obj.readOnly==true) {
    return;
  }
  
  var CurL3RowId =  $(obj).parent().parent().parent().attr("id");
  
  
  var OriginalInvLineID = $(obj).parent().parent().parent().find("td[COL_NAME='OriginalInvLineID'] DIV").html();
  var OldAmount = formatNumber($(obj).val());
  Amount = (isNaN(OldAmount) || OldAmount > 0)?0:OldAmount;
  if(OldAmount>0) {
	var showMsg = "Input Error <br /><br />Amount have changed to 0 as inputed amount is larger than 0.";
	showModeDialog(showMsg);
  }
  if (OriginalInvLineID > 0) {
	//var Amount = parseFloat($(obj).val());	
	//var WithholdAmount = parseFloat($("#"+CurL3RowId+" td[COL_NAME='WithholdAmount'] div").html())*-1;		
	var WithholdAmount = formatNumber($("#"+CurL3RowId+" td[COL_NAME='WithholdAmount'] div").html())*-1;	
	
	if(Amount < WithholdAmount) {
		var callback = 'SetObjectToFocus()';
		LAST_ACTIVE_OBJECT_ID = obj.id;
		var showMsg = "Input Error <br /><br />Offset amount must larger than or equal to \""+WithholdAmount+"\"";
		showModeDialog(showMsg, callback, "Y");
		return;
	}
	if (Amount<0){
		$("#"+CurL3RowId+" td[COL_NAME='CrQuantity'] INPUT").val("-1");
	} else {
		$("#"+CurL3RowId+" td[COL_NAME='CrQuantity'] INPUT").val("0");
	}
  } /*else {
	  var UnitPrice = formatNumber($("#"+CurL3RowId+" td[COL_NAME='PaidUnitPrice'] div").html());
	  var Quantity  = $("#"+CurL3RowId+" td[COL_NAME='CrQuantity'] INPUT").val();
	  
	  var Currency = $("#"+CurL3RowId+" td[COL_NAME='PaidCurrency'] div").html();
	  var Exchange  = eval("InvCurExchangeData."+Currency);
	  var CalculateAmout = parseFloat(UnitPrice * Quantity * Exchange);
	  Amount = (isNaN(Amount) || Amount > 0)?0:Amount;
	  CalculateAmout = (isNaN(CalculateAmout))?0:CalculateAmout;
		
	  if( Amount > CalculateAmout+1 || Amount < CalculateAmout-1) {
		var callback = 'SetObjectToFocus()';
		LAST_ACTIVE_OBJECT_ID = obj.id;
		var showMsg = "<br>Amount only allow +/- $1 difference<br />";
		showModeDialog(showMsg, callback, "Y");
		return;
	  }
  }*/
  // 输出数据结果
  var decimals = findDecimals();
  $(obj).val(formatCurrency(Amount,decimals));
  // 调整第三层中美元数量
  CalculateLeavel3aAmountUSD(CurL3RowId);
  
  /*if (OriginalInvLineID > 0) {
	CalculateLeavel2CNOffSetAmount();
  }*/
  //CalculateInvoiceLineTotalAmount();
}

// JS 计算第四层中数量的总和并更新到第三层中
var CURRENT_ERROR_LEVEL4_AMOUNT = "";
function ChangedLevel4Amount(obj){
  // 如果是只读状态下，则不处理
  if(obj.readOnly==true) {
    return;
  }

  // 如果出错的输入框， 没有消除错误则必须消除这个错误
  if(CURRENT_ERROR_LEVEL4_AMOUNT!="" && obj.id != CURRENT_ERROR_LEVEL4_AMOUNT) {
    CURRENT_ERROR_LEVEL4_AMOUNT = ""; // obj = $("#"+CURRENT_ERROR_LEVEL4_AMOUNT)[0]; 
  }
  var TotalQuantity = 0;
  var Quantity = parseFloat($(obj).val()); 
  var OldVal = $(obj).attr("oldvalue");
  var ParentRowId = $("#DataTableLevel3").attr("current_row_id");
  var CurrRowId   = $(obj).parent().parent().parent().attr("id");
  var RemainVal   = parseFloat($("#"+CurrRowId).find("td[COL_NAME='SeRemainingQuantity'] div").html());
  
  if(parseFloat(OldVal)==Quantity) {
    return;
  }
  
  // 查询输入是否有效
  if( isNaN(Quantity) || Quantity < 0 ) {
	if(Quantity<0) {
		var showMsg = "Input Error <br /><br />Amount have changed to 0 as inputed amount is less than 0.";
		showModeDialog(showMsg);
	}
    Quantity = 0;
  } else {
    Quantity = Quantity.myToFixed(4);
  }
  
  $(obj).val(Quantity); 
  // 判断输入的数值是否大于了，未付清数量
  if( isNaN(RemainVal)==true ||  Quantity > RemainVal) { 
    LAST_ACTIVE_OBJECT_ID = obj.id;
    var callback = 'SetObjectToFocus()';
    //var showMsg = "<br>Quantity Input Error \""+Quantity+"\" <br />";
	var showMsg = "Input Error <br /><br />Amount have changed to "+RemainVal+" as inputed amount is larger than remaining quantity.";
    showModeDialog(showMsg);
    $(obj).val(RemainVal);
    CURRENT_ERROR_LEVEL4_AMOUNT = obj.id;
    // return;
  }
  
  // 计算第四层数量总和
  var OrQuantity = $("#"+ParentRowId).find("td[COL_NAME='OrQuantity'] div").html();
  var ReQuantity = $("#"+ParentRowId).find("td[COL_NAME='ReQuantity'] div").html();
  OrQuantity = parseFloat(OrQuantity);
  ReQuantity = parseFloat(ReQuantity);
  var NewQuantity = OrQuantity-ReQuantity;
  
  $("#DataTableLevel4 tr[parentid='"+ParentRowId+"']").each( function(i){
    var qtyval = parseFloat($(this).find("INPUT").val());
    if(isNaN(qtyval)==true || qtyval < 0 ) qtyval = 0;
    TotalQuantity += qtyval; 
    if(TotalQuantity > NewQuantity ) { 
      LAST_ACTIVE_OBJECT_ID = obj.id;
      var callback = 'SetObjectToFocus()';
      var showMsg = "<br>Quantity Input Error \""+qtyval+"\".<br />"
      
      CURRENT_ERROR_LEVEL4_AMOUNT = obj.id;
      return;
    } else {
      $(this).find("INPUT").val(qtyval.myToFixed(4)); 
    }
  });

  if(CURRENT_ERROR_LEVEL4_AMOUNT!="" && obj.id == CURRENT_ERROR_LEVEL4_AMOUNT) {
    CURRENT_ERROR_LEVEL4_AMOUNT = "";
  }
  
  if(parseFloat(OldVal)!=Quantity) {
    // 更新第三层中的数量
    var PayQuantityObj = $("#DataTableLevel3 tr[id='"+ParentRowId+"'] td[COL_NAME='PaQuantity']").find("INPUT");
    TotalQuantity = TotalQuantity.myToFixed(4);
    PayQuantityObj.val(TotalQuantity);
	var oldPaymentAmount = getPaymentAmount();
     // 调整第三层中价格数量
    CalculateLeavel3Amount();
    // 调整第三层中美元数量
    CalculateLeavel3AmountUSD();
	
	CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
  }
  
}

// JS 计算第四层中数量的总和并更新到第三层中
var CURRENT_ERROR_LEVEL4a_AMOUNT = "";
function ChangedLevel4aAmount(obj){
  // 如果是只读状态下，则不处理
  if(obj.readOnly==true) {
    return;
  }

  // 如果出错的输入框， 没有消除错误则必须消除这个错误
  if(CURRENT_ERROR_LEVEL4a_AMOUNT!="" && obj.id != CURRENT_ERROR_LEVEL4a_AMOUNT) {
    CURRENT_ERROR_LEVEL4a_AMOUNT = ""; // obj = $("#"+CURRENT_ERROR_LEVEL4_AMOUNT)[0]; 
  }
  var TotalQuantity = 0;
  var Quantity = parseFloat($(obj).val()); 
  var OldVal = $(obj).attr("oldvalue");
  var ParentRowId = $("#DataTableLevel3a").attr("current_row_id");
  var CurrRowId   = $(obj).parent().parent().parent().attr("id");
  var RemainVal   = parseFloat($("#"+CurrRowId).find("td[COL_NAME='MCrdRemainingQuantity'] div").html());
  
  if(parseFloat(OldVal)==Quantity) {
    return;
  }
  
  // 查询输入是否有效
  //if( isNaN(Quantity) || Quantity < 0 ) {
  if( isNaN(Quantity) || Quantity > 0 || RemainVal < 0) {
	if(Quantity>0) {
		var showMsg = "Input Error <br /><br />Amount have changed to 0 as inputed amount is larger than 0.";
		showModeDialog(showMsg);
	}
    Quantity = 0;
  } else {
    Quantity = Quantity.myToFixed(4);
  }
  
  $(obj).val(Quantity); 
  // 判断输入的数值是否大于了，未付清数量
  if( (isNaN(RemainVal)==true ||  Quantity < (RemainVal)*-1 ) && RemainVal>=0) { 
    LAST_ACTIVE_OBJECT_ID = obj.id;
    var callback = 'SetObjectToFocus()';
    //var showMsg = "<br>Quantity Input Error \""+Quantity+"\" <br />";
    var showMsg = "Input Error <br /><br />Amount have changed to "+(RemainVal)*-1+" as inputed amount is less than remaining quantity.";
    showModeDialog(showMsg);
    $(obj).val(RemainVal*-1);
    CURRENT_ERROR_LEVEL4a_AMOUNT = obj.id;
    // return;
  }
  
  // 计算第四层数量总和
  var PaidQuantity = $("#"+ParentRowId).find("td[COL_NAME='PaidQuantity'] div").html();
  var CrdQuantity = $("#"+ParentRowId).find("td[COL_NAME='CrdQuantity'] div").html();
  PaidQuantity = parseFloat(PaidQuantity);
  CrdQuantity = parseFloat(CrdQuantity);
  var NewQuantity = (PaidQuantity+CrdQuantity).toFixed(5);
  
  $("#DataTableLevel4a tr[parentid='"+ParentRowId+"']").each( function(i){
    var qtyval = parseFloat($(this).find("INPUT").val());
    //if(isNaN(qtyval)==true || qtyval < 0 ) qtyval = 0;
	if(isNaN(qtyval)==true || qtyval > 0) qtyval = 0;
    TotalQuantity += qtyval; 
    if(TotalQuantity > NewQuantity ) { 
      LAST_ACTIVE_OBJECT_ID = obj.id;
      var callback = 'SetObjectToFocus()';
      var showMsg = "<br>Quantity Input Error \""+qtyval+"\".<br />"
      
      CURRENT_ERROR_LEVEL4a_AMOUNT = obj.id;
      return;
    } else {
      $(this).find("INPUT").val(qtyval.myToFixed(4)); 
    }
  });

  if(CURRENT_ERROR_LEVEL4a_AMOUNT!="" && obj.id == CURRENT_ERROR_LEVEL4a_AMOUNT) {
    CURRENT_ERROR_LEVEL4a_AMOUNT = "";
  }
  
  if(parseFloat(OldVal)!=Quantity) {
    // 更新第三层中的数量
    var PayQuantityObj = $("#DataTableLevel3a tr[id='"+ParentRowId+"'] td[COL_NAME='CrQuantity']").find("INPUT");
    TotalQuantity = TotalQuantity.myToFixed(4);
    PayQuantityObj.val(TotalQuantity);
     // 调整第三层中价格数量
    CalculateLeavel3aAmount();
    // 调整第三层中美元数量
    CalculateLeavel3aAmountUSD();
	
	//CalculateInvoiceLineTotalAmount();
  }
  
}

// 计算第一层中数量的美元
function CalculateLeavel1TotalAmountUSD(){
  //var InvAmount = parseFloat($("#InvoiceAmount").val());
  var InvAmount = formatNumber($("#InvoiceAmount").val());
  var Currency = $("#Currency").val();
  
  var Exchange  = eval("CurExchangeData."+Currency);
  if(isNaN(InvAmount)){
    $("#InvoiceAmount").val("0.00");
    $("#InvoiceAmountUSD").val("0.00");
  }
  var InvAmountUSD = parseFloat(InvAmount*Exchange);
  //InvAmountUSD = InvAmountUSD.myToFixed(2);
  InvAmountUSD = formatCurrency(InvAmountUSD,2);
  $("#InvoiceAmount").val(formatCurrency(InvAmount));
  $("#InvoiceAmountUSD").html(InvAmountUSD);
}

// 计算第二层收款数量美元
function CalculateLeavel2InvoiceAmountUSD(){
  var AmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT");
  var AmountUSDObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvoiceAmountUSD']");
  //var Amount = parseFloat(AmountObj.val());
  var Amount = formatNumber(AmountObj.val());
  if(isNaN(Amount)){
    AmountObj.val("0.0000");
    AmountUSDObj.html("0.0000");
    return;
  }
  //Amount = Amount.myToFixed(2);
  AmountObj.val(formatCurrency(Amount));
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var AmountUSD = parseFloat(Amount*Exchange);
  AmountUSD = AmountUSD.myToFixed(2);
  AmountUSD = formatCurrency(AmountUSD);
  AmountUSDObj.html(AmountUSD);
}

// 计算第二层中付款数据美元值
function CalculateLeavel2PaidAmountUSD(){
  var PaidAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaidAmount']");
  var PaidAmountUSDObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaidAmountUSD']");
  //var PaidAmount = parseFloat(PaidAmountObj.val());
  var PaidAmount = formatNumber(PaidAmountObj.val());
  if(isNaN(PaidAmount)){
    PaidAmountObj.val("0.00");
    PaidAmountUSDObj.html("0.00");
    return;
  }
  //PaidAmount = PaidAmount.myToFixed(2);
  PaidAmountObj.val(formatCurrency(PaidAmount));
  
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var PaidAmountUSD = parseFloat(PaidAmount*Exchange);
  //PaidAmountUSD = PaidAmountUSD.myToFixed(2);
  PaidAmountUSD = formatCurrency(PaidAmountUSD,2);
  PaidAmountUSDObj.html(PaidAmountUSD);
}

// 计算第二层中Payment数据值
function CalculateLeavel2PaymentAmount(){
	var rowid = $("#DataTableLevel2").attr("current_dataid");
	var PaymentAmount = 0;
	$("#DataTableLevel3 tr[parentdataid='"+rowid+"']").each(function(i){
		//PaAmount = parseFloat($(this).find("td[COL_NAME='PaAmount'] INPUT").val());
		PaAmount = formatNumber($(this).find("td[COL_NAME='PaAmount'] INPUT").val());
		PaAmount = isNaN(PaAmount)?0:PaAmount;
		PaymentAmount += PaAmount;
	});
		
	var PaymentAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']");
	var decimals = findDecimals();
	PaymentAmountObj.html(formatCurrency(PaymentAmount,decimals));
	CalculateLeavel2PaymentAmountUSD();
}

// 计算第二层中Payment数据美元值
function CalculateLeavel2PaymentAmountUSD(){
  var PaymentAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']");
  var PaymentAmountUSDObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmountUSD']");
  //var PaymentAmount = parseFloat(PaymentAmountObj.html());
  var PaymentAmount = formatNumber(PaymentAmountObj.html());
  if(isNaN(PaymentAmount)){
    PaymentAmountObj.html("0.00");
    PaymentAmountUSDObj.html("0.00");
    return;
  }
  //PaymentAmount = PaymentAmount.myToFixed(2);
  PaymentAmountObj.val(formatCurrency(PaymentAmount));
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var PaymentAmountUSD = parseFloat(PaymentAmount*Exchange);
  //PaymentAmountUSD = PaymentAmountUSD.myToFixed(2);
  PaymentAmountUSD = formatCurrency(PaymentAmountUSD,2);
  PaymentAmountUSDObj.html(PaymentAmountUSD);
}

// 计算第二层中Dispute数据值
function CalculateLeavel2DisputeAmount(){
	//JM unsave
			 //console.log('unsave triggered 2');
			unsaved = true;
	var DisputeAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='DisputeAmount'] INPUT");

	//var InvAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT").val());
	//var PaidAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaidAmount']").html());
	//var PaymentAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']").html());
	//var CNOffSetAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmount']").html());
	
	var InvAmount = formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT").val());
	var PaidAmount = formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaidAmount']").html());
	var PaymentAmount = formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']").html());
	var CNOffSetAmount = formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmount']").html());
	
	InvAmount = isNaN(InvAmount)?0:InvAmount;
	PaidAmount = isNaN(PaidAmount)?0:PaidAmount;
	PaymentAmount = isNaN(PaymentAmount)?0:PaymentAmount;
	CNOffSetAmount = isNaN(CNOffSetAmount)?0:CNOffSetAmount*-1;	
	
	var DisputeAmount = (InvAmount-PaidAmount-PaymentAmount-CNOffSetAmount).toFixed(5);
	
	DisputeAmountObj.val(formatCurrency(DisputeAmount));
	CalculateLeavel2DisputeAmountUSD();
}

// 计算第二层中Dispute数据美元值
function CalculateLeavel2DisputeAmountUSD(){
  var DisputeAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='DisputeAmount'] INPUT");
  var DisputeAmountUSDObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='DisputeAmountUSD']");
  //var DisputeAmount = parseFloat(DisputeAmountObj.val());
  var DisputeAmount = formatNumber(DisputeAmountObj.val());
  if(isNaN(DisputeAmount)){
    DisputeAmountObj.val("0.00");
    DisputeAmountUSDObj.html("0.00");
    return;
  }
  //DisputeAmount = DisputeAmount.myToFixed(2);
  DisputeAmountObj.val(formatCurrency(DisputeAmount));
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var DisputeAmountUSD = parseFloat(DisputeAmount*Exchange);
  //DisputeAmountUSD = DisputeAmountUSD.myToFixed(2);
  DisputeAmountUSD = formatCurrency(DisputeAmountUSD,2);
  DisputeAmountUSDObj.html(DisputeAmountUSD);
}


// 计算第二层中CNOffSet数据值
function CalculateLeavel2CNOffSetAmount(){
	var rowid = $("#DataTableLevel2").attr("current_dataid");
	var CNOffSetAmount = 0;
	$("#DataTableLevel3a tr[parentdataid='"+rowid+"']").each(function(i){
		OriginalInvLineID = $(this).find("td[COL_NAME='OriginalInvLineID'] DIV").html();		
		if (OriginalInvLineID > 0) {
			CrAmount = parseFloat($(this).find("td[COL_NAME='CrAmount'] INPUT").val());
			CrAmount = isNaN(CrAmount)?0:CrAmount;
			CNOffSetAmount += CrAmount;
		}
	});
		
	var CNOffSetAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmount']");

	CNOffSetAmountObj.html(formatCurrency(CNOffSetAmount));
	CalculateLeavel2CNOffSetAmountUSD();
}

// 计算第二层中CNOffSet数据美元值
function CalculateLeavel2CNOffSetAmountUSD(){
  var CNOffSetAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmount']");
  var CNOffSetAmountUSDObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmountUSD']");
  var CNOffSetAmount = formatNumber(CNOffSetAmountObj.html());
  if(isNaN(CNOffSetAmount)){
    CNOffSetAmountObj.html("0.00");
    CNOffSetAmountUSDObj.html("0.00");
    return;
  }
  //CNOffSetAmount = CNOffSetAmount.myToFixed(2);
  CNOffSetAmountObj.html(formatCurrency(CNOffSetAmount));
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var CNOffSetAmountUSD = parseFloat(CNOffSetAmount*Exchange);
  //CNOffSetAmountUSD = CNOffSetAmountUSD.myToFixed(2);
  CNOffSetAmountUSD = formatCurrency(CNOffSetAmountUSD,2);
  CNOffSetAmountUSDObj.html(CNOffSetAmountUSD);
}

function CalculateLeavel2EditDataTableAllUSDAmount(){
	CalculateLeavel2InvoiceAmountUSD();
	CalculateLeavel2PaidAmountUSD();
	CalculateLeavel2PaymentAmountUSD();
	CalculateLeavel2DisputeAmountUSD();
	CalculateLeavel2CNOffSetAmountUSD();
}

//Pay amount

// 更新第三层中价格的数量
function CalculateLeavel3Amount(CurL3RowId) {
  // 读取第三层中当前行
  var CurrRowId = "";
  if(CurL3RowId==undefined || CurL3RowId=="" ) {
    CurrRowId = $("#DataTableLevel3").attr("current_row_id");
  } else {
    CurrRowId = CurL3RowId
  }
  
  var UnitPrice = $("#"+CurrRowId).find("td[COL_NAME='OrUnitPrice'] div").html();
  var Quantity = $("#"+CurrRowId).find("td[COL_NAME='PaQuantity'] INPUT").val();
  var AmountObj = $("#"+CurrRowId).find("td[COL_NAME='PaAmount'] INPUT");
  /*fung edit*/
  //var AmountUSD = $("#"+CurrRowId).find("td[COL_NAME='OrAmount'] div").html();
  /*fung edit end*/
  
  //UnitPrice = parseFloat(UnitPrice);
  UnitPrice = formatNumber(UnitPrice);  
  Quantity = parseFloat(Quantity);
  //AmountUSD = parseFloat(AmountUSD);
  
  var Currency = $("#"+CurrRowId+" td[COL_NAME='OrCurrency'] div").html();
  var Exchange  = eval("InvCurExchangeData."+Currency);
    
  var Amount = parseFloat(UnitPrice * Quantity * Exchange);
  if(isNaN(Amount)) {
    AmountObj.val("0");
  } else {
    //AmountObj.val(Amount.myToFixed(2));
	var decimals = findDecimalsByCurrency(Currency);
	AmountObj.val(formatCurrency(Amount,decimals));
  }
  // 调整滚动条，否则出现表头和数据不对齐的情况
  CostItemContentScroll($("#ListContent_2")[0]);
  CalculateLeavel2PaymentAmount();
}

// 更新第三层中美元的数量
function CalculateLeavel3AmountUSD(CurL3RowId) {
  // 读取第三层中当前行
  var CurrRowId = "";
  if(CurL3RowId==undefined || CurL3RowId=="" ) {
    CurrRowId = $("#DataTableLevel3").attr("current_row_id");
  } else {
    CurrRowId = CurL3RowId
  }
  var Amount = formatNumber($("#"+CurrRowId).find("td[COL_NAME='PaAmount'] INPUT").val());
  var USDObj = $("#"+CurrRowId).find("td[COL_NAME='PaAmountUSD'] div");

  var OrAmountObj= $("#"+CurrRowId).find("td[COL_NAME='OrAmountUSD'] div");

  try {
    var Currency = $("#Currency").val();
    var Exchange  = eval("CurExchangeData."+Currency);
    var AmountUSD = parseFloat(Amount*Exchange);
    if(isNaN(AmountUSD) || AmountUSD==0 ) {
      USDObj.html("0.00");
    } else {
	  var decimals = findDecimalsByCurrency(Currency);
      AmountUSD = formatCurrency(AmountUSD,decimals);
      USDObj.html(AmountUSD);	  
    }
  }catch(e) {
    // 汇率，输入数值，计算出错时，美元数量都为零
    USDObj.html("0.00");
  }
}

// 更新第三层CN中价格的数量
function CalculateLeavel3aAmount(CurL3RowId) {
  // 读取第三层中当前行
  var CurrRowId = "";
  if(CurL3RowId==undefined || CurL3RowId=="" ) {
    CurrRowId = $("#DataTableLevel3a").attr("current_row_id");
  } else {
    CurrRowId = CurL3RowId
  }
  
  var UnitPrice = $("#"+CurrRowId).find("td[COL_NAME='PaidUnitPrice'] div").html();
  var Quantity = $("#"+CurrRowId).find("td[COL_NAME='CrQuantity'] INPUT").val();
  var AmountObj = $("#"+CurrRowId).find("td[COL_NAME='CrAmount'] INPUT");
  /*fung edit*/
  //var AmountUSD = $("#"+CurrRowId).find("td[COL_NAME='OrAmount'] div").html();
  /*fung edit end*/
  
  UnitPrice = formatNumber(UnitPrice);
  Quantity = parseFloat(Quantity);
  //AmountUSD = parseFloat(AmountUSD);
  
  //201005105
  var Currency = $("#"+CurrRowId+" td[COL_NAME='PaidCurrency'] div").html();
  var Exchange  = eval("InvCurExchangeData."+Currency);
  //
  
  var Amount = parseFloat(UnitPrice * Quantity * Exchange);
  if(isNaN(Amount)) {
    AmountObj.val("0");
  } else {
    //AmountObj.val(Amount.myToFixed(2));
	var decimals = findDecimalsByCurrency(Currency);
	AmountObj.val(formatCurrency(Amount,decimals));
  }
  // 调整滚动条，否则出现表头和数据不对齐的情况
  CostItemContentScroll($("#ListContent_2")[0]);
  //CalculateLeavel2PaymentAmount();
}

// 更新第三层CN中美元的数量
function CalculateLeavel3aAmountUSD(CurL3RowId) {
  // 读取第三层中当前行
  var CurrRowId = "";
  if(CurL3RowId==undefined || CurL3RowId=="" ) {
    CurrRowId = $("#DataTableLevel3a").attr("current_row_id");
  } else {
    CurrRowId = CurL3RowId;
  }
  var Amount = formatNumber($("#"+CurrRowId).find("td[COL_NAME='CrAmount'] INPUT").val());
  var USDObj = $("#"+CurrRowId).find("td[COL_NAME='CrAmountUSD'] div");

  try {
    var Currency = $("#Currency").val();
    var Exchange  = eval("CurExchangeData."+Currency);
    var AmountUSD = parseFloat(Amount*Exchange);
    if(isNaN(AmountUSD) || AmountUSD==0 ) {
      USDObj.html("0.00");
    } else {
	  var decimals = findDecimalsByCurrency(Currency);
      AmountUSD = formatCurrency(AmountUSD,decimals);
      USDObj.html(AmountUSD);	  
    }
  }catch(e) {
    // 汇率，输入数值，计算出错时，美元数量都为零
    USDObj.html("0.00");
  }
}


// 动态分配总数量到第四层中
function CalculateLeavel4Quantity(CurL3RowId) {
	// 读取第三层中当前行
	var CurrRowId = "";
	if(CurL3RowId==undefined || CurL3RowId=="" ) {
		CurrRowId = $("#DataTableLevel3").attr("current_row_id");
	} else {
		CurrRowId = CurL3RowId
	}
	var Quantity = $("#"+CurrRowId).find("td[COL_NAME='PaQuantity'] INPUT").val();
	Quantity = parseFloat(Quantity);
	
	var validPeriod = false;
	
	if(Quantity>0){
		var StartMonth = false;
		var PeriodFrom_year = document.getElementById("PeriodFrom_year").value;
		var PeriodTo_year = document.getElementById("PeriodTo_year").value;
		
		if(PeriodFrom_year!="" && PeriodTo_year !=""){
			var PeriodFrom_month = document.getElementById("PeriodFrom_month").value;
			var PeriodFrom_day = document.getElementById("PeriodFrom_day").value;
			
			var PeriodTo_month = document.getElementById("PeriodTo_month").value;
			var PeriodTo_day = document.getElementById("PeriodTo_day").value;
			
			var PeriodFrom = new Date();
			PeriodFrom.setFullYear(PeriodFrom_year,PeriodFrom_month-1,PeriodFrom_day);
			var PeriodTo = new Date();
			PeriodTo.setFullYear(PeriodTo_year,PeriodTo_month-1,PeriodTo_day);
			
			if(PeriodFrom<=PeriodTo){
				var validPeriod = true;
			}
		}
	}
  
  $("#DataTableLevel4 tr[parentid='"+CurrRowId+"']").each( function(i){
    var qtyObj = $(this).find("INPUT");
    if( Quantity>0 && validPeriod) {		
		
		//if(!StartMonth){
			var ReDateFrom = $(this).find("td[COL_NAME='ReDateFrom'] div").html();
			var ReDateTo = $(this).find("td[COL_NAME='ReDateTo'] div").html();			
			
			var ReDateFrom_day = parseInt(ReDateFrom.substr(0,2));
			var ReDateFrom_month = ReDateFrom.substr(ReDateFrom.indexOf('-')+1,3);
			ReDateFrom_month = jQuery.inArray(ReDateFrom_month, DATA_INPUT_MONTHS.month)+1;
			var ReDateFrom_year = ReDateFrom.substr(7);
			
			var ReDateTo_day = parseInt(ReDateTo.substr(0,2));
			var ReDateTo_month = ReDateTo.substr(ReDateTo.indexOf('-')+1,3);
			ReDateTo_month = jQuery.inArray(ReDateTo_month, DATA_INPUT_MONTHS.month)+1;
			var ReDateTo_year = ReDateTo.substr(7);
			
			var ReDateFrom = new Date();
			ReDateFrom.setFullYear(ReDateFrom_year,ReDateFrom_month-1,ReDateFrom_day);
			var ReDateTo = new Date();
			ReDateTo.setFullYear(ReDateTo_year,ReDateTo_month-1,ReDateTo_day);
			
		//}

		if((ReDateTo >= PeriodFrom && ReDateFrom <= PeriodTo) || StartMonth){
			
			var Remain = $(this).find("td[COL_NAME='SeRemainingQuantity'] div").html();
			Remain = (isNaN(parseFloat(Remain))==false)?parseFloat(Remain):0;
			
			var ReQuantity = $(this).find("td[COL_NAME='ReQuantity'] div").html();
			ReQuantity = (isNaN(parseFloat(ReQuantity))==false)?parseFloat(ReQuantity):0;
			
			if((ReDateTo >= PeriodFrom && ReDateFrom <= PeriodTo) && !StartMonth){
				if(ReDateTo <= PeriodTo){
					var RemainDay = CalculateQuantityByPeriod(PeriodFrom_year,PeriodFrom_month,PeriodFrom_day,ReDateTo_year,ReDateTo_month,ReDateTo_day);
				} else {
					var RemainDay = CalculateQuantityByPeriod(PeriodFrom_year,PeriodFrom_month,PeriodFrom_day,PeriodTo_year,PeriodTo_month,PeriodTo_day);
				}
				//alert(RemainDay);
				Remain = Math.min(Remain, RemainDay*ReQuantity);
			}
			
			if(PeriodTo >= ReDateFrom){
				//if(ReDateTo<=PeriodTo){
					var setVal = Math.min(Remain, Quantity);
				//} else {
				//	Quantity = CalculateQuantityByPeriod(ReDateFrom_year,ReDateFrom_month,ReDateFrom_day,PeriodTo_year,PeriodTo_month,PeriodTo_day);
				//	var setVal = Math.min(Remain, Quantity);
				//}
				setVal = setVal.myToFixed(4);
				qtyObj.val(setVal);
				Quantity = Quantity-setVal;
				
			} else {
				qtyObj.val("0");
				Quantity = 0;
			}
			
			StartMonth = true;
			
		} else {
			qtyObj.val("0");
		}
    } else {
		qtyObj.val("0");
    }
  });
}

// 动态分配总数量到第四层CN中
function CalculateLeavel4aQuantity(CurL3RowId) {
  // 读取第三层CN中当前行
  var CurrRowId = "";
  if(CurL3RowId==undefined || CurL3RowId=="" ) {
    CurrRowId = $("#DataTableLevel3a").attr("current_row_id");
  } else {
    CurrRowId = CurL3RowId
  }
  var Quantity = $("#"+CurrRowId).find("td[COL_NAME='CrQuantity'] INPUT").val();
  Quantity = parseFloat(Quantity);
  $("#DataTableLevel4a tr[parentid='"+CurrRowId+"']").each( function(i){
    var qtyObj = $(this).find("INPUT");
    if( Quantity<0 ) {
      var Remain = $(this).find("td[COL_NAME='MCrdRemainingQuantity'] div").html();
      Remain = (isNaN(parseFloat(Remain))==false)?parseFloat(Remain):0;
      var setVal = Math.max(Remain, Quantity);
      setVal = setVal.myToFixed(4);
      qtyObj.val(setVal);
      Quantity = Quantity+setVal;
    } else {
      qtyObj.val("0");
    }
  });
}

/** 计算种数量和 Line 中数据是否相等,同时分类统计  */
function CalculateInvoiceLineAmount(){
  var TotalAmount = parseFloat($("#InvoiceAmount").val());
  var LineLength  = $("#DataTableLevel2 tr").length;
  var LineTotalAmount = 0;
  var TotalAmountStatus = {"Processing":0, "Processed":0, "Dropped":0, "OnHold":0, "Dispute":0};
  var TotalAmountItem   = {"Processing":0, "Processed":0, "Dropped":0, "OnHold":0, "Dispute":0};
  
  $("#DataTableLevel2 tr").each(function(i){
    var Amount = parseFloat($(this).find("td[COL_NAME='InvAmount'] div").html());
    LineTotalAmount += Amount;
    
    var Status = $(this).find("td[COL_NAME='LineStatus'] div").html();
    if( Status!="Vouchered"){
      TotalAmountStatus.Processing = parseFloat(TotalAmountStatus.Processing) + Amount;
      TotalAmountItem.Processing   = parseFloat(TotalAmountItem.Processing) + 1;
    }
    if(Status=="Dropped"){
      TotalAmountStatus.Dropped = parseFloat(TotalAmountStatus.Dropped) + Amount;
      TotalAmountItem.Dropped = parseFloat(TotalAmountItem.Dropped) + 1;
    }
    if(Status=="On-hold"){
      TotalAmountStatus.OnHold = parseFloat(TotalAmountStatus.OnHold) + Amount;
      TotalAmountItem.OnHold = parseFloat(TotalAmountItem.OnHold) + 1;
    }
    if(Status=="Dispute") {
      TotalAmountStatus.Dispute = parseFloat(TotalAmountStatus.Dispute) + Amount;
      TotalAmountItem.Dispute = parseFloat(TotalAmountItem.Dispute) + 1;
    }
    if(Status=="Vouchered" ){
      TotalAmountStatus.Processed = parseFloat(TotalAmountStatus.Processed) + Amount;
      TotalAmountItem.Processed = parseFloat(TotalAmountItem.Processed) + 1;
    }
  });
  
  $("#InvoiceAmountProcessing").html(TotalAmountItem.Processing+"/"+TotalAmountStatus.Processing);
  $("#InvoiceAmountProcessed").html(TotalAmountItem.Processed+"/"+TotalAmountStatus.Processed);
  $("#InvoiceAmountDropped").html(TotalAmountItem.Dropped+"/"+TotalAmountStatus.Dropped);
  $("#InvoiceAmountOnHold").html(TotalAmountItem.OnHold+"/"+TotalAmountStatus.OnHold+" "+ TotalAmountItem.Dispute+"/"+TotalAmountStatus.Dispute); 
}

function CalculateInvoiceLineTotalAmount(OldAmount,ChangedObj,NewAmount){
	
	if(ChangedObj=="PaymentAmount"){
		
		var OrgPaymentTotalAmount = formatNumber($("#TotalPaymentAmount").html());
		var OrgWithHoldTotalAmount = formatNumber($("#TotalWithholdAmount").html());

		var NewPaymentAmount = formatNumber($("#InvLineEditTable tr td[COL_NAME='PaymentAmount']").html());
		if (NewPaymentAmount==''){
			NewPaymentAmount = 0;
		}

		var TotalPaymentAmount = OrgPaymentTotalAmount-formatNumber(OldAmount)+NewPaymentAmount;  
		$("#TotalPaymentAmount").html(formatCurrency(TotalPaymentAmount,2));

		var TotalWithholdAmount = parseFloat(OrgWithHoldTotalAmount-OrgPaymentTotalAmount+TotalPaymentAmount);
		$("#TotalWithholdAmount").html(formatCurrency(TotalWithholdAmount,2));
		
	} else if(ChangedObj=="InvAmount"){
		
		var OrgInvTotalAmount = parseFloat($("#TotalInvAmount").val());
		var OrgWithHoldTotalAmount = formatNumber($("#TotalWithholdAmount").html());

		var TotalInvAmount = OrgInvTotalAmount-formatNumber(OldAmount)+formatNumber(NewAmount);  
		$("#TotalInvAmount").val(TotalInvAmount);

		var TotalWithholdAmount = OrgWithHoldTotalAmount-OrgInvTotalAmount+TotalInvAmount;
		$("#TotalWithholdAmount").html(formatCurrency(TotalWithholdAmount,2));
		
	}
}
/*
function CalculateInvoiceTotalAmount(){
  //var TotalAmount = parseFloat($("#InvoiceAmount").val());
  //var LineLength  = $("#DataTableLevel2 tr").length;
  var InvAmountLineTotalAmount = 0;
  
  $("#DataTableLevel2 tr").each(function(i){
    var InvAmount = formatNumber($(this).find("td[COL_NAME='InvAmount'] div").html());
    InvAmountLineTotalAmount += InvAmount;	


  });
  
  return InvAmountLineTotalAmount.myToFixed(4);

}
*/
function CalculateLevel2AllUSDAmount(){
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
 
  $("#DataTableLevel2 tr").each(function(i){
    var InvAmount = formatNumber($(this).find("td[COL_NAME='InvAmount'] div").html());
	var InvoiceAmountUSD = parseFloat(InvAmount*Exchange);
	$(this).find("td[COL_NAME='InvoiceAmountUSD'] div").html(formatCurrency(InvoiceAmountUSD,2));
	
	var PaidAmount = formatNumber($(this).find("td[COL_NAME='PaidAmount'] div").html());
	var PaidAmountUSD = parseFloat(PaidAmount*Exchange);
	$(this).find("td[COL_NAME='PaidAmountUSD'] div").html(formatCurrency(PaidAmountUSD,2));
	
	var PaymentAmount = formatNumber($(this).find("td[COL_NAME='PaymentAmount'] div").html());
	var PaymentAmountUSD = parseFloat(PaymentAmount*Exchange);
	$(this).find("td[COL_NAME='PaymentAmountUSD'] div").html(formatCurrency(PaymentAmountUSD,2));
	
	var CNOffSetAmount = formatNumber($(this).find("td[COL_NAME='CNOffSetAmount'] div").html());
	var CNOffSetAmountUSD = parseFloat(CNOffSetAmount*Exchange);
	$(this).find("td[COL_NAME='CNOffSetAmountUSD'] div").html(formatCurrency(CNOffSetAmountUSD,2));
	
	var DisputeAmount = formatNumber($(this).find("td[COL_NAME='DisputeAmount'] div").html());
	var DisputeAmountUSD = parseFloat(DisputeAmount*Exchange);
	$(this).find("td[COL_NAME='DisputeAmountUSD'] div").html(formatCurrency(DisputeAmountUSD,2));
  });

}


// 设置一个对象获得焦距
var LAST_ACTIVE_OBJECT_ID = "";
function SetObjectToFocus(objId) {
  if(objId!=undefined && objId!="" ) {
    $("#"+objId).focus();
    $("#"+objId).select();
  } else if(LAST_ACTIVE_OBJECT_ID!="") {
    $("#"+LAST_ACTIVE_OBJECT_ID).focus();
    $("#"+LAST_ACTIVE_OBJECT_ID).select();
    LAST_ACTIVE_OBJECT_ID = "";
  }
}

// 在第三层中查询 CostItemID
function SearchLevel3CostItem() {
  //var CostItemObj = $(obj).prev("INPUT");
  var CurrentRowID = $("#DataTableLevel2").attr("current_row_id");
  var VendorRef = $("#InvoiveEditDataTable td[col_name='VendorRef']").children("INPUT:first").val();
  var PoNumVal  = $("#InvoiveEditDataTable td[col_name='PONum']").children("INPUT:first").val();
  var PRID = $("#"+CurrentRowID).attr("prid");
  var VendorCode = $("#VendorCode").val();
  var Currency   = $("#Currency").val();
  var SignedCo   = $("#SignedCo").val();
  
  	var PeriodFrom_year = document.getElementById("PeriodFrom_year").value;
	var PeriodFrom_month = document.getElementById("PeriodFrom_month").value;
	var PeriodFrom_day = document.getElementById("PeriodFrom_day").value;
	
	if(PeriodFrom_year ==""){
		var DateFrom = "";
	} else {
		var DateFrom = PeriodFrom_year+"-"+str_pad(PeriodFrom_month,2,"0","STR_PAD_LEFT")+"-"+str_pad(PeriodFrom_day,2,"0","STR_PAD_LEFT");
	}
	
	var PeriodTo_year = document.getElementById("PeriodTo_year").value;
	var PeriodTo_month = document.getElementById("PeriodTo_month").value;
	var PeriodTo_day = document.getElementById("PeriodTo_day").value;
	if(PeriodTo_year ==""){
		var DateTo = "";
	} else {
		var DateTo = PeriodTo_year+"-"+str_pad(PeriodTo_month,2,"0","STR_PAD_LEFT")+"-"+str_pad(PeriodTo_day,2,"0","STR_PAD_LEFT");
	}
  
  if(SignedCo=="") {
    showModeDialog("Please select Charge To Company.");
    return;
  }
  if(VendorCode=="") {
    showModeDialog("Please select Vendor");
    return;
  }
  if(Currency=="") {
    showModeDialog("Please select Currency");
    return;
  }
  
  var sumbit = true;
  if($.trim(VendorRef)=="" && $.trim(PoNumVal)=="" ) {
    sumbit = false;
  }
  
  var url="search_costitem.php?CurrentRowID="+CurrentRowID+"&SignedCo="+SignedCo+"&VendorCode="+VendorCode+"&Currency="+Currency+"&VendorRef="+VendorRef+"&PoNumVal="+PoNumVal+"&PRID="+PRID+"&DateFrom="+DateFrom+"&DateTo="+DateTo+"&sumbit="+sumbit;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=790,height=400,left=0,top=0";
  //var signed = document.getElementById("SignedCo").value;
  window.open(url,'', WinInterface);
}

// 在第三层中查询 Original Invoice
function SearchLevel3CNCostItem() {
  //var CostItemObj = $(obj).prev("INPUT");
  var InvoiceLineID = $("#DataTableLevel2").attr("current_dataid");
  var CurrentRowID = $("#DataTableLevel2").attr("current_row_id");
  //var toObj = CostItemObj.attr("id");  
  var VendorRef = $("#InvoiveEditDataTable td[col_name='VendorRef']").children("INPUT:first").val();
  var PoNumVal  = $("#InvoiveEditDataTable td[col_name='PONum']").children("INPUT:first").val();
  
  var SignedCo   = $("#SignedCo").val();
  var VendorCode = $("#VendorCode").val();
  var Currency   = $("#Currency").val();  
  
  if(SignedCo=="") {
    showModeDialog("Please select Charge To Company.");
    return;
  }
  if(VendorCode=="") {
    showModeDialog("Please select Vendor");
    return;
  }
  if(Currency=="") {
    showModeDialog("Please select Currency");
    return;
  }
  
  var sumbit = true;
  if($.trim(VendorRef)=="" && $.trim(PoNumVal)=="" ) {
    sumbit = false;
  }

  //var url="search_CNcostitem.php?InvoiceLineID="+InvoiceLineID+"&to="+toObj+"&Currency="+Currency+"&VendorCode="+VendorCode+"&SignedCo="+SignedCo;
  var url="search_CNcostitem.php?CurrentRowID="+CurrentRowID+"&InvoiceLineID="+InvoiceLineID+"&Currency="+Currency+"&VendorCode="+VendorCode+"&SignedCo="+SignedCo+"&VendorRef="+VendorRef+"&PoNumVal="+PoNumVal+"&sumbit="+sumbit;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=700,height=400,left=0,top=0";
  //var signed = document.getElementById("SignedCo").value;
  window.open(url,'', WinInterface);
}

// 打开选择 Pay to 选择的窗口
function getPaytoCode(obj) {
  var VendorCode = $("#VendorCode").val();
  var SignedCo = $("#SignedCo").val();
  var url ="search_payto.php?VendorCode="+VendorCode+"&SignedCo="+SignedCo;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=500,height=400,left=0,top=0";
  window.open(url,'', WinInterface);
}

// 当用户选择了 Vendor 后， 就查询 PayTo
function getPaytoCodeAuto() {
  var VendorCode = $("#VendorCode").val();
  var SignedCo = $("#SignedCo").val();
  var dataParam="a=getPaytoCodeAuto&VendorCode="+VendorCode+"&SignedCo="+SignedCo;
  $.ajax({
      type: "POST",
      url: "ajax_call.php",
      data:dataParam,
      success: function(serverData){
        if(serverData!=undefined) {
          $("#PaytoCode").val(serverData);
        }
      }
    });
}

// 打开Vendor选择框
/*
function getVendorCode() {
  var VendorCode = $("#VendorCode").val();
  var SignedCo = $("#SignedCo").val();
  var url ="/Lib/PopSelect.php?p=vendor&type=EXTERNAL&CR_filtered=1";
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
  var url ="/Lib/PopSelect.php?p=gl&f=ISGL&i="+i+"&co="+SignedCo;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=500,left=0,top=0";
  window.open(url, '', WinInterface);
}
*/


// 修改天数
function changedPaymentTerm(obj){
  var DueDate ="";
  var InvDate = getDataInputValue("InvoiceDate");
  var DayNum = parseInt($(obj).val());
  DayNum = (isNaN(DayNum)==true)?0:DayNum;
  $(obj).val(DayNum);
  if(InvDate!="" && DayNum > 0) {
    DueDate = getSeveralDay(DayNum, InvDate);
  }
  // 设置新的日期
  setDataInputValue("PaymentDueDate", DueDate);
}

// 修改了 Invoice Date 日期
function changedPaymentTerm(obj) {
  var InvDate = getDataInputValue("InvoiceDate");
  var DayNum = parseInt($("#PaymentTerm").val()); 
  if(isNaN(DayNum)==false ) {
    var newDate = getSeveralDay(DayNum, InvDate);
    // 设置新的日期
    setDataInputValue("PaymentDueDate", newDate);
  }
}

// 选择第二层中的某行时, 根据其状态显示控制按钮
function SelectStatusButton(obj){
  var RowId = obj.id;
  var DataId = $(obj).attr("dataid");
  var RowStep = parseFloat($("#"+RowId).attr("currentstep"));
  var RoleCode = document.getElementById('RoleCode').value;
  var InvCurrentStep = parseFloat(document.getElementById('InvCurrentStep').value);
  var RecordType = $(obj).attr("recordtype");
  
  $("#InvoiveEditDataTable .LineStatusButtom, #DataTableLevel3ButtonTable .LineStatusButtom, #DataTableLevel4ButtonTable .LineStatusButtom").each(function(i){
    $(this).css("display", "none");
  });
  
  var DisplayButton = new Array();
  
  if (RoleCode=="ISC" && RowStep ==1 && InvCurrentStep<=RowStep){
	 // console.log(RoleCode+"=ISC | "+RowStep+"=1 | "+InvCurrentStep+" <= "+RowStep);
	 //DisplayButton.push("Submit");
	 $("#InvoiveEditDataTable .LineStatusButtom[button='Submit']").css("display", "inline");
	 //var RecordType = $("#DataTableLevel2 tr[dataid='"+DataId+"'] td[COL_NAME='RecordType'] div").html();

	 var RecordType = $(obj).attr("recordtype");
	// console.log(RecordType+"= Charge");
	 if (RecordType == "Charge"){
		 
		//if(!$("#TaxFlag").attr('checked')){
			//DisplayButton.push("SearchCostItem");
			//DisplayButton.push("AddCostItem");
			$("#InvoiveEditDataTable .LineStatusButtom[button='SearchCostItem']").css("display", "inline");
		//}
		//DisplayButton.push("DeleteCostItem");
		$("#DataTableLevel3ButtonTable .LineStatusButtom[button='DeleteCostItem']").css("display", "inline");
	 } else if(RecordType == "CN"){
		//DisplayButton.push("SearchOriginalInvoice");
		//DisplayButton.push("AddOrginalInvoice");
		//DisplayButton.push("DeleteOrginalInvoice");
		 $("#InvoiveEditDataTable .LineStatusButtom[button='SearchOriginalInvoice'], #DataTableLevel4ButtonTable .LineStatusButtom[button='DeleteOrginalInvoice']").css("display", "inline");
		 //$("#DataTableLevel3ButtonTable .LineStatusButtom[button='DeleteOrginalInvoice']").css("display", "inline");
	 }
  //} else if (RoleCode=="ISV" && RowStep ==4 && (InvCurrentStep<=RowStep || InvCurrentStep==11 || InvCurrentStep==12) ){ [20160714:Ken:IT36945] Buds fixed - if IS status became "Fin. Verified" or "Pre-Processed", Functional verifier can still match the cost item in the dispute line.
  } else if (RoleCode=="ISV" && RowStep ==4 && InvCurrentStep<=RowStep){      
	 //DisplayButton.push("Confirm");
	 //DisplayButton.push("Deny");
	 //DisplayButton.push("Calculate");
	 $("#InvoiveEditDataTable .LineStatusButtom[button='Confirm'], #InvoiveEditDataTable .LineStatusButtom[button='Calculate'], #InvoiveEditDataTable .LineStatusButtom[button='SearchCostItem']").css("display", "inline");
	 if(InvCurrentStep<=RowStep){
		 //DisplayButton.push("SearchCostItem");
		 //DisplayButton.push("AddCostItem");
		 $("#InvoiveEditDataTable .LineStatusButtom[button='Deny']").css("display", "inline");
	 }
	 //DisplayButton.push("DeleteCostItem");
	 $("#DataTableLevel3ButtonTable .LineStatusButtom[button='DeleteCostItem']").css("display", "inline");
  } else if (RoleCode=="ISVC" && RowStep ==3 && InvCurrentStep<=RowStep){
	 //DisplayButton.push("Confirm");
	 //DisplayButton.push("Deny");
	 $("#InvoiveEditDataTable .LineStatusButtom[button='Confirm'], #InvoiveEditDataTable .LineStatusButtom[button='Deny'], #InvoiveEditDataTable .LineStatusButtom[button='SearchOriginalInvoice'], #DataTableLevel4ButtonTable .LineStatusButtom[button='DeleteOrginalInvoice']").css("display", "inline");
  } else if (RoleCode=="ISPP" && RowStep ==10 && InvCurrentStep<=RowStep){
	 //DisplayButton.push("Deny");
	$("#InvoiveEditDataTable .LineStatusButtom[button='Deny']").css("display", "inline");
  }
	
	
	if(RowStep==10 && RoleCode=="ISV" && InvCurrentStep!=10 && RecordType=="Charge"){
		$("#InvoiveEditDataTable .LineStatusButtom[button='Withdraw']").css("display", "inline");
	}
    
  if(DataId!=undefined && DataId!="" ){
    var LineStatus = $("#"+RowId).attr("status");
    if(LineStatus=="Unprocessed" || LineStatus=="" || LineStatus=="Deny" || LineStatus=="Withdraw"){
		if (RowStep==1 && RoleCode=="ISC"){
			//DisplayButton.push("Hold");
			$("#InvoiveEditDataTable .LineStatusButtom[button='Hold']").css("display", "inline");
		} else if (RowStep==4 && RoleCode=="ISV"){
			if(InvCurrentStep<=RowStep){
				$("#InvoiveEditDataTable .LineStatusButtom[button='Hold']").css("display", "inline");
			}
		} else if (RowStep==3 && RoleCode=="ISVC"){
			$("#InvoiveEditDataTable .LineStatusButtom[button='Hold']").css("display", "inline");
		} else if (RowStep==10 && RoleCode=="ISPP"){
			$("#InvoiveEditDataTable .LineStatusButtom[button='Hold']").css("display", "inline");
		} else if (RowStep==11 && RoleCode=="ISVP"){
			$("#InvoiveEditDataTable .LineStatusButtom[button='Hold']").css("display", "inline");
		}
	}
  }
}

// 选择第二层中的某行时, 根据其RecordType状态显示DataTableLevel3/DataTableLevel4
function SelectRecordType(obj,previousRecordType){

	var RowId = $(obj).attr("id");

	var RecordType = $(obj).attr("recordtype");
	if(previousRecordType == RecordType){
		return;
	}
	//var ReadOnlyObj = $("#InvoiveEditDataTable td[col_name='GLCode'] INPUT, #InvoiveEditDataTable a[id='GLCodebutton']");
	if (RecordType=="Charge"){
		/*ReadOnlyObj.each(function(i){
			setObjectReadonly($(this));
		});*/
		$("#TaxFlag").attr("disabled", "");
                $("#ItemTaxCode").attr("disabled", "");
                
		$("#GLCodeCol1, #GLCodeCol2").css("visibility","hidden");
		$("#DataTableLevel3aTR").css("display","none");
		$("#DataTableLevel4aTR").css("display","none");
		$("#DataTableLevel3TR").css("display","inline");
		$("#DataTableLevel4TR").css("display","inline");
	} else if (RecordType=="CN") {
		$("#TaxFlag").attr("disabled", "");
                $("#ItemTaxCode").attr("disabled", "");
                
		//clearObjectReadonly(GLCodeobj);
		$("#GLCodeCol1, #GLCodeCol2").css("visibility","visible");
		//$("#InvoiveEditDataTable a[id='GLCodebutton']").css("display","inline");
		$("#DataTableLevel3TR").css("display","none");
		$("#DataTableLevel4TR").css("display","none");
		$("#DataTableLevel3aTR").css("display","inline");
		$("#DataTableLevel4aTR").css("display","inline");
	} else if (RecordType=="" || RecordType==undefined){		
		/*ReadOnlyObj.each(function(i){
			setObjectReadonly($(this));
		});*/
		$("#TaxFlag").attr("disabled", "");
                $("#ItemTaxCode").attr("disabled", "");
		$("#GLCodeCol1, #GLCodeCol2").css("visibility","hidden");
	}

}


// 设置第二层中某行状态
function SetInvoiceLineStatus(ActionCode) {

  var RowDataId = $("#DataTableLevel2").attr("current_dataid");
  var RowId = $("#DataTableLevel2").attr("current_row_id");
  var CurrentStep = $("#"+RowId).attr("currentstep");
  var inv_status_org = document.getElementById('InvoiceStatusValue').value;
  var inv_current_step_org = document.getElementById('InvCurrentStep').value;
  
  var goforward = false;
  
  if(RowDataId!=undefined && RowDataId!="" ){
    var dataParam = "a=setInvLineStatus&RowDataId="+RowDataId+"&ActionCode="+ActionCode+
       "&RowId="+RowId+"&CurrentStep="+CurrentStep+"&inv_status_org="+inv_status_org+"&inv_current_step_org="+inv_current_step_org;
    $.ajax({
      type: "POST",
      url: "ajax_call.php",
      data:dataParam,
      async:false,
      success:function(serverData){
        eval("var ResultData ="+serverData);
        var StatusName = ResultData.StatusName;
        var Status = ResultData.Status;
		var InvoiceStatus = ResultData.InvoiceStatus;
        $("#InvoiveEditDataTable tr td[COL_NAME='LineStatus']").html(StatusName);
        $("#"+RowId).attr("status", Status);
        $("#"+RowId).click();
		document.getElementById('InvoiceStatus').textContent = InvoiceStatus;
		goforward = true;
      }
    });
  }
  // 隐藏提示窗口
  //window.setTimeout("hiddenModeDialog()", 1000);
  // 处理分类统计数据
  CalculateInvoiceLineAmount();
  return goforward;
}
// 回退状态处理  Line 
function SetInvoiceLineDeny(obj,noofrow) {
  var ObjStep = obj;
  //showModeMessage("Please wait...");
  var RowDataId = $("#DataTableLevel2").attr("current_dataid");
  //var RowId = $("#DataTableLevel2").attr("current_row_id");
  //var inv_status_org = document.getElementById('InvoiceStatusValue').value;
  //var inv_current_step_org = document.getElementById('InvCurrentStep').value;
  
  trdata = document.getElementById('DataTableLevel2').getElementsByTagName('TR');
  datalength = trdata.length;
  
    if(noofrow == 1){
		datalength = 1;
		RowId = $("#DataTableLevel2").attr("current_row_id");
	}else{
		trdata = document.getElementById('DataTableLevel2').getElementsByTagName('TR');
		datalength = trdata.length;
	}
	
	for(var i=0;i<datalength;i++)
	{
	   var inv_status_org = document.getElementById('InvoiceStatusValue').value;
	   var inv_current_step_org = document.getElementById('InvCurrentStep').value;
	   if(noofrow != 1){
		RowId = trdata[i].id;
	   }
	   
		RowDataId = $("#"+RowId).attr("dataid");
		var line_current_step = $("#"+RowId).attr("currentstep");
		
		var InvAmount = formatNumber($("#"+RowId+" td[COL_NAME='InvAmount'] div").html());
	    InvAmount = isNaN(InvAmount)?0:InvAmount;
		
		if(RowDataId!=undefined && RowDataId!="" && ObjStep == line_current_step){
			var dataParam = "a=SetInvoiceLineDeny&RowDataId="+RowDataId+"&RowId="+RowId+"&inv_status_org="+inv_status_org+"&inv_current_step_org="+inv_current_step_org+"&charged_amount="+InvAmount;
			$.ajax({
			  type: "POST",
			  url: "ajax_call.php",
			  data:dataParam,
			  success:backSetInvoiceLineDeny,
			  async:false
			});
		}
	}
  /*
  if(RowDataId!=undefined && RowDataId!="" ){
     var dataParam = "a=SetInvoiceLineDeny&RowDataId="+RowDataId+"&RowId="+RowId+"&inv_status_org="+inv_status_org+"&inv_current_step_org="+inv_current_step_org;
    $.ajax({
      type: "POST",
      url: "ajax_call.php",
      data:dataParam,
      success:backSetInvoiceLineDeny,
      async:false
    });
  }
  */
  // 隐藏提示窗口
  //window.setTimeout("hiddenModeDialog()", 1000);
  return true;
}

function backSetInvoiceLineDeny(serverData) {
  eval("var ResultData ="+serverData);
  var RowId = ResultData.RowId;
  var Status = ResultData.Status;
  var CurrentStep = ResultData.CurrentStep;
  var InvoiceStatus = ResultData.InvoiceStatus;
  
  if(RowId!=undefined && Status!=undefined ){
    $("#InvoiveEditDataTable tr td[COL_NAME='LineStatus']").html(Status);
    $("#"+RowId).attr("currentstep", CurrentStep);
    $("#"+RowId).click();
	
	// set invoice header status
	document.getElementById('InvCurrentStep').value = CurrentStep;
	document.getElementById('InvoiceStatusValue').value = InvoiceStatus;
	document.getElementById('InvoiceStatus').textContent = InvoiceStatus;
  }
}

// 保存 Line 中当前行的数据
function SaveCurInvoiceLine(){
	
  
  var CurRowId = $("#InvoiveEditDataTable").attr("rowid");
  SaveInvoiceLineData(CurRowId);
  // 清除编辑框中各个字段的状态
  $("#InvoiveEditDataTable .edit_row INPUT").each(function(i){
    ResetObjectAttribute(this);
  });
  $("#InvoiveEditDataTable .edit_row TEXTAREA").each(function(i){
    ResetObjectAttribute(this);
  });
  $("#InvoiveEditDataTable .edit_row SELECT").each(function(i){
    ResetObjectAttribute(this);
  });
}

/** 自动保存 Line 中某行的数据 和 EventLog  */
function SaveInvoiceLineData(RowId){
  var ValString = "";
  
 
  // 读取 Invoice Line 上一行的数据，这行是将要离开的那行
  $("#InvoiveEditDataTable .edit_row td").each(function(i){
    var ColName = $(this).attr("COL_NAME");
    if(ColName==undefined || ColName==""){
      return;
    }
    var ColValue= GetTableCellValue($(this));
    if(ColValue!=""){
      // 特殊字符转义
      ColValue = escapeCharacter(ColValue);
    }
    ValString += "&"+ColName+"="+ColValue;
  });
  
  // 读取父级ID
  var InvDataID = $("#InvDataID").val();
  var rowid = $("#DataTableLevel2").attr("current_row_id");
  var dataindex = $("#"+rowid).attr("dataindex");
  var InvoiceLineParam = UpdateInvoiceLineData();
  if(InvDataID==undefined || InvDataID=="" ) {
    showModeDialog("<br>Invoice data is empty, can not save line.<br>");
    return;
  }
  ValString += "&InvoiceID="+InvDataID+"&rowid="+rowid+"&InvoiceLine="+dataindex+
  "&InvoiceLineParam="+InvoiceLineParam;
  
  // 读取 需要保存的EventLog 数据
  var EventLogData = "";
  var oldRowNum = "";
  var EventLogLength = parseInt($("#InvEventLogEditTable .EventLogOddRow, #InvEventLogEditTable .EventLogEvenRow").length)/3;
  // 处理 EventLog 数据
  for(i=1; i<=EventLogLength; i++ ){
    var DocType     = "";
    var Description = "";
    var AttachId    = "";
    $("#InvEventLogEditTable tr[rownum='"+i+"']").each(function(i){
      // 只选择 Invoice Line 中当前行的 EventLog 
      var ParentRowId = $(this).attr("parentid");
      var Level2CurRowId = $("#DataTableLevel2").attr("current_row_id");
      if( ParentRowId==undefined || ParentRowId!=Level2CurRowId){
        return;
      }
      // 处理行数据为列数据
      if($(this).find("select").length==1) {
        DocType = $(this).find("select").attr("value");
      }
      if($(this).find("textarea").length==1){
        Description = $(this).find("textarea").val();
      }
      if($(this).find("input").length==1) {
        AttachId = $(this).find("input").attr("value");
      }
    });
    if(DocType!=undefined && DocType!="" ) {
      EventLogData +=DocType+"[:]"+Description+"[:]"+AttachId+"[;]";
    }
  }
  if(EventLogData!=""){
    ValString += "&EventLog="+EventLogData;
  }
  // AJAX 提交表单数据
  
  var dataParam = "a=saveInvoiceData"+ValString;
  // 显示模态提示窗口
  
  
  
  showModeMessage("Please wait...");
 
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam,
    success:backSaveInvoiveEditData,
    async:false
	 
  });
  // hiddenModeDialog();
   PaymentDataSubmit();
  window.setTimeout("hiddenModeDialog()", 1000);
}

// Ajax 返回处理
function backSaveInvoiveEditData(dataStr){
	
	 
  eval(" var data="+dataStr);
  var id = data.ID;
  var rowid = data.rowid;
  var rowdata = data.RowData;
  // 更新第二层数据的 json 对象
  var HasUpdate = false;
  for (var i=0; i<InvLineJsonData.length; i++ ){
    var row = InvLineJsonData[i];
    if(row.ID==rowdata.ID){
      InvLineJsonData[i]=rowdata;
      HasUpdate = true;
      break;
    }
  }
  // 如果没有找到配置数据行，则是新的数据行，需要加入到 json 对象中
  InvLineJsonData[InvLineJsonData.length]=rowdata;
  // 更新第二层列表中的数据
  if(rowid!=undefined && rowid!="" ){
    $("#"+rowid+" td").each(function(i){
      var ColName = $(this).attr("COL_NAME");
      eval("var ColValue= rowdata."+ ColName);
      if(ColValue!=undefined ){
        // 如果通过列名能取到数据，则更新列表的数据
        $(this).children("DIV").html(ColValue);
      }
    });
    // 如果是新增状态下，dataid 是空的，则必须更新
    var dataid = $("#"+rowid).attr("dataid");
    if(dataid==undefined || dataid==""){
      $("#"+rowid).attr("dataid", id);
    }
    var step = rowdata.CurrentStep;
    if(step==undefined || step==""){step = 1;}
    $("#"+rowid).attr("currentstep", step);
    
  }
}

function SaveInvoiceLineStep(obj,noofrow){
	//var ValString = "";
	var ValString = new Array;	
	//var rowid = $("#DataTableLevel2").attr("current_row_id");
	//var dataid = $("#"+rowid).attr("dataid");
	var inv_status_org = document.getElementById('InvoiceStatusValue').value;
	var inv_current_step_org = document.getElementById('InvCurrentStep').value;
	var ObjStep = obj;
	var RoleCode = document.getElementById('RoleCode').value;
	var $this;
	
	//var goforward = false;
	
	if(noofrow == 1){
		datalength = 1;		
		rowid = $("#DataTableLevel2").attr("current_row_id");
		$this = $("#DataTableLevel2 tr[id='"+rowid+"']");
		//currentstep = $("#"+rowid).attr("currentstep");
		currentstep = $this.attr("currentstep");
	}else{
		trdata = document.getElementById('DataTableLevel2').getElementsByTagName('TR');
		datalength = trdata.length;
		//$("#DataTableLevel2 tr:last").click();
	}	
	//var ValStringSize = datalength;
	
	for(var i=0;i<datalength;i++)
	{		
		
		if(noofrow != 1){
			rowid = trdata[i].id;
			$this = $("#DataTableLevel2 tr[id='"+rowid+"']");
			//currentstep = $("#"+rowid).attr("currentstep");	
			currentstep = $this.attr("currentstep");	
			if (currentstep==undefined){
				currentstep =1;
			}
			/*
			if (currentstep > ObjStep){
				//ValStringSize = ValStringSize -1;
				continue;
			}
			*/
		}
		
		if (currentstep != ObjStep){
			continue;
		}
		//$("#DataTableLevel2 tr[id='"+rowid+"']").click();
		
		
		//$("#DataTableLevel2 tr[id='"+rowid+"']").each(function(i){
		//var InvAmount = parseFloat($("#DataTableLevel2 tr[id='"+rowid+"'] td[COL_NAME='InvAmount'] div").html());
		var InvAmount = formatNumber($this.find("td[COL_NAME='InvAmount'] div").html());

		//});
		/*
		var InvAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT").val());
		var PaidAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaidAmount']").html());
		var PaymentAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']").html());
		var DisputeAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='DisputeAmount'] INPUT").val());
		//var DisputeAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='DisputeAmount']").html());
		var CNOffSetAmount = parseFloat($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='CNOffSetAmount']").html());
		*/
		InvAmount = isNaN(InvAmount)?0:InvAmount;
	 	// alert('test mode'+InvAmount);
		  	 
		if(InvAmount>=0){
			 
			
			//var PaymentAmount = parseFloat($("#DataTableLevel2 tr[id='"+rowid+"'] td[COL_NAME='PaymentAmount'] div").html());
			var PaymentAmount = formatNumber($this.find("td[COL_NAME='PaymentAmount'] div").html());

			PaymentAmount = isNaN(PaymentAmount)?0:PaymentAmount;
		 
			if(PaymentAmount > InvAmount){
				if(noofrow ==1){
					//var lineno = $("#"+rowid).attr("dataindex");
					var lineno = $this.attr("dataindex");
				} else {
					var lineno = i+1;
				}
				showModeDialog("Payment amount is larger than invoice amount in line "+(lineno)+". Please validate.");
				return false;
			}			
	
			 if(RoleCode!="ISC") {
				 
			
				var TaxFlag = $this.find("td[COL_NAME='TaxFlag'] div").html();
				 
				if(TaxFlag==""){				
					var PaidAmount = formatNumber($this.find("td[COL_NAME='PaidAmount'] div").html());
					var DisputeAmount = formatNumber($this.find("td[COL_NAME='DisputeAmount'] div").html());			
					var CNOffSetAmount = formatNumber($this.find("td[COL_NAME='CNOffSetAmount'] div").html());
					
					PaidAmount = isNaN(PaidAmount)?0:PaidAmount;			
					DisputeAmount = isNaN(DisputeAmount)?0:DisputeAmount;
					CNOffSetAmount = isNaN(CNOffSetAmount)?0:CNOffSetAmount*-1;
					var checkValue = (PaidAmount+PaymentAmount+DisputeAmount+CNOffSetAmount).toFixed(5);
					var InvAmountToFixed = InvAmount.toFixed(5);
					 //console.log(InvAmountToFixed.toString()+" * "+checkValue.toString());
					if (InvAmountToFixed!=checkValue){		
						if(noofrow ==1){
							var lineno = $this.attr("dataindex");
						} else {
							var lineno = i+1;
						}
						showModeDialog("Amounts not matched in line "+(lineno)+". Please validate.");
						return false;
					}
				}
			} /*else {
			
				if (currentstep==1){
					var WithHoldAmount = InvAmount-PaidAmount-PaymentAmount-CNOffSetAmount;
					var TaxFlagValue = $("#DataTableLevel2 tr[id='"+rowid+"'] td[COL_NAME='TaxFlag'] div").html();
					if (InvAmount==0){
						ObjStep = 12;
					} else if(WithHoldAmount==0 && TaxFlagValue !=1){					
						ObjStep = 2;
					} else {
						ObjStep = currentstep;
					}
				} else {
					if (PaymentAmount <= 0){
						//showModeDialog("Payment amount is <= 0");
						continue;
						//return false;
					}
				}
				
				//dataid = $("#"+rowid).attr("dataid");

				//ValString[i] = "&step="+ObjStep+"&dataid="+dataid+"&rowid="+rowid+"&inv_status_org="+inv_status_org+"&inv_current_step_org="+inv_current_step_org+"&charged_amount="+InvAmount;

			}*/
		 }
		 else if (InvAmount<0){
	
			//document.getElementById('ListContent_1').innerHTML=origISlines;
			var TotalCrAmount = 0;
			$("#DataTableLevel3a tr[parentid='"+rowid+"'] td[COL_NAME='CrAmount']").each(function(i){
				TotalCrAmount += parseFloat($(this).find("div INPUT").val());
			});
			//var WithholdAmount =0;
			//$("#DataTableLevel3a tr[parentid='"+rowid+"'] td[COL_NAME='WithholdAmount']").each(function(i){
				//WithholdAmount += parseFloat($(".column_WithholdAmountUSD").text());
			//});
			 
			 
			//&&RoleCode=="ISVC"
			//alert(TotalCrAmount);
		//	var WithholdAmount = formatNumber($("#"+CurL3RowId+" td[COL_NAME='WithholdAmount'] div").html())*-1;	
	
			// alert(WithholdAmount);
			TotalCrAmount = TotalCrAmount.toFixed(5)
		     if(TotalCrAmount==0&&RoleCode=="ISVC"){
				if(noofrow ==1){
					 //var lineno = $this.attr("dataindex");
				} else {
					// var lineno = i+1;
				}
				// showModeDialog("Error !! Credit Amount is 0.00 in line "+(lineno)+". Please check it. ");
				// return false;
			}
			if (TotalCrAmount < InvAmount){
				if(noofrow ==1){
					var lineno = $this.attr("dataindex");
				} else {
					var lineno = i+1;
				}
				showModeDialog("Total credit amount is larger than invoice amount in line "+(lineno)+". Please validate.");
				return false;
			}
		}
		//dataid = $("#"+rowid).attr("dataid");

		//ValString[i] = "&step="+ObjStep+"&dataid="+dataid+"&rowid="+rowid+"&inv_status_org="+inv_status_org+"&inv_current_step_org="+inv_current_step_org+"&charged_amount="+InvAmount;
		
	}
	
	if(noofrow == 1){
		//parm = $("#"+rowid).attr("dataid");
		parm = $this.attr("dataid");
	}else{
		parm = "ALL";
	}
	
	addNextAction("NextStep", parm, ObjStep);
/*
	for(var i=0;i<datalength;i++)
	{
		if(ValString[i] !=undefined){
			// AJAX 提交表单数据
			var dataParam = "a=saveInvoiceLineStep"+ValString[i]; 
			// 显示模态提示窗口
			//showModeMessage("Please wait...");
			$.ajax({
			type: "POST",
			url: "ajax_call.php",
			data:dataParam,
			async:false,
			success:backSaveInvoiceLineStep
			 //success: function(msg){
			//	 goforward = true;
			 //}			
			});
		}
	}
*/
  // hiddenModeDialog();
  //window.setTimeout("hiddenModeDialog()", 1000);
  return true;
  //alert("ready to submit");
  //PaymentDataSubmit();
}
// 回调处理
function backSaveInvoiceLineStep(dataStr) {
  eval(" var data="+dataStr);
  var id = data.ID;
  var rowid = data.rowid;
  var step = data.step;
  var LineStatus = data.LineStatus;
  var InvoiceStatus = data.InvoiceStatus;
  
  if(rowid!=undefined && rowid!="" ) {
    $("#"+rowid).attr("currentstep", step);
	$("#"+rowid+" td[COL_NAME='LineStatus'] div ").html(LineStatus);
	$("#"+rowid).click();
	SelectStatusButton($("#"+rowid)[0]);
	$("#InvoiveEditDataTable tr td[COL_NAME='LineStatus']").html(LineStatus);      
	
	// set invoice header status
	document.getElementById('InvoiceStatus').textContent = InvoiceStatus;
  }  
}

function LockupAndUnlockData(previousRowStep,previousPRID) {
  var CurrentLineID = $("#DataTableLevel2").attr("current_row_id");
  var RowCurrentStep = parseInt($("#"+CurrentLineID).attr("currentstep"));
  var PRID = $("#"+CurrentLineID).attr("prid");
  var checkLv2EditRight = true;
  if(previousPRID==undefined){
	previousPRID = "";
  }
  if(PRID==undefined){
	PRID = "";
  }
  if ( (previousRowStep == RowCurrentStep || (isNaN(previousRowStep) && isNaN(RowCurrentStep)) ) && (previousPRID == "" && PRID =="" || previousPRID != "" && PRID !="") ){
	//return;
	checkLv2EditRight = false;
  } else if (RowCurrentStep==undefined || isNaN(RowCurrentStep)){
	if(previousRowStep!="1"){
		unlockInvoiceLineData(); 
	}
    return;  
  }
  /*
  if (RowCurrentStep==undefined || isNaN(RowCurrentStep)) { 
	  if(previousRowStep!="1"){
		unlockInvoiceLineData(); 
	  }
    return;
  }
  */
  
  var RoleCode = document.getElementById('RoleCode').value;
  var InvCurrentStep = parseInt(document.getElementById('InvCurrentStep').value);
  
    switch(RoleCode)
	{
	case 'ISC':
		if(RowCurrentStep > 1 || RowCurrentStep == 0){
			lockupInvoiceLineData(checkLv2EditRight);
		} else {
			unlockInvoiceLineData();
			setObjectReadonly($("#InvoiveEditDataTable .edit_row td[COL_NAME='DisputeAmount'] INPUT"));
			return;
		}
		break;
	case 'ISV':
		lockupInvoiceLineData(checkLv2EditRight);
		if(RowCurrentStep == 4 && (InvCurrentStep<=RowCurrentStep || InvCurrentStep==11 || InvCurrentStep==12)){
			unlockInvoiceLineData();
			return;
		}		
		break;
	case 'ISVC':
		lockupInvoiceLineData(checkLv2EditRight);
		if(RowCurrentStep == 3 && (InvCurrentStep<=RowCurrentStep)){
			unlockLv3aAnd4aData();
			return;
		}		
		break;
	/*case 'ISVP':
		lockupInvoiceLineData();
		break;*/
	default:
		lockupInvoiceLineData(checkLv2EditRight);
		break; 
	}
  
  // 锁定界面上的 标签
  //lockupInvoiceLineData();
}

function lockupISData() {
  var InvCurrentStep = document.getElementById('InvCurrentStep').value;
  var RoleCode = document.getElementById('RoleCode').value;
  var InvoiceStatusValue = document.getElementById('InvoiceStatusValue').value;
  
  switch(RoleCode)
	{
	case 'ISC':
		if(InvCurrentStep == 1){
			var ObjectList = $("#InvHdrEditTable SELECT[id='Verified_1']");
		} else if(InvCurrentStep == 4){
			var ObjectList = $("#InvHdrEditTable SELECT[id^='Verified'], #InvHdrEditTable SELECT[id='SignedCo'], #InvHdrEditTable INPUT[id='othersignedco'], #InvHdrEditTable SELECT[id='Currency'], #InvHdrEditTable INPUT[id='VendorCodeName'], #InvHdrEditTable INPUT[id='InvoiceAmount'], #InvHdrEditTable SELECT[id='InvoiceDate_year'], #InvHdrEditTable SELECT[id='InvoiceDate_month'], #InvHdrEditTable SELECT[id='InvoiceDate_day'], #InvHdrEditTable SELECT[id='PaymentDueDate_year'], #InvHdrEditTable SELECT[id='PaymentDueDate_month'], #InvHdrEditTable SELECT[id='PaymentDueDate_day'], #InvHdrEditTable a[id='vendorbutton']");
		} else {
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}
		break;
	case 'ISV':
		if (InvCurrentStep == 4){
			var ObjectList = $("#InvHdrEditTable SELECT[id!='Verified_4'], #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		} else {
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}
		break;
	case 'ISVC':
		if(InvCurrentStep == 3){
			var ObjectList = $("#InvHdrEditTable SELECT[id!='Verified_3'], #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}else{
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}
		break;
	case 'ISPA':
		if(InvCurrentStep == 7){
			var ObjectList = $("#InvHdrEditTable SELECT[id!='Verified_7'], #InvHdrEditTable SELECT[id='Verified_4'], #InvHdrEditTable SELECT[id='Verified_3'], #InvHdrEditTable SELECT[id='Verified_10'], #InvHdrEditTable SELECT[id='Verified_11'], #InvHdrEditTable SELECT[id='SignedCo'], #InvHdrEditTable INPUT[id='othersignedco'], #InvHdrEditTable SELECT[id='Currency'], #InvHdrEditTable INPUT[id='VendorCodeName'], #InvHdrEditTable INPUT[id='InvoiceAmount'], #InvHdrEditTable SELECT[id='ReceiveDate_year'], #InvHdrEditTable SELECT[id='ReceiveDate_month'], #InvHdrEditTable SELECT[id='ReceiveDate_day'], #InvHdrEditTable a[id='vendorbutton']");
		}else{
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}		
		break;
	case 'ISPP':
		if(InvCurrentStep == 10){
			var ObjectList = $("#InvHdrEditTable SELECT[id='Verified_1'], #InvHdrEditTable SELECT[id='Verified_4'], #InvHdrEditTable SELECT[id='Verified_3'], #InvHdrEditTable SELECT[id='Verified_7'], #InvHdrEditTable SELECT[id='Verified_11'], #InvHdrEditTable SELECT[id='SignedCo'], #InvHdrEditTable INPUT[id='othersignedco'], #InvHdrEditTable SELECT[id='Currency'], #InvHdrEditTable INPUT[id='VendorCodeName'], #InvHdrEditTable INPUT[id='InvoiceAmount'], #InvHdrEditTable SELECT[id='ReceiveDate_year'], #InvHdrEditTable SELECT[id='ReceiveDate_month'], #InvHdrEditTable SELECT[id='ReceiveDate_day'], #InvHdrEditTable a[id='vendorbutton']");
		}else{
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}		
		break;
	case 'ISVP':
		if(InvCurrentStep == 11){
			var ObjectList = $("#InvHdrEditTable SELECT[id!='Verified_11'], #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}else{
			var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		}
		break;
	case 'ISO':
		var ObjectList = $("#InvHdrEditTable SELECT, #InvHdrEditTable INPUT, #InvHdrEditTable a[id='vendorbutton'], #InvHdrEditTable a[id='paytobutton']");
		break;
	default:	  
	}
	if(ObjectList !==undefined){
		ObjectList.each(function(i){
			setObjectReadonly($(this));
		});
	}
  

}

/** 锁住 Invoice line 中的数据 */
function lockupInvoiceLineData(checkLv2EditRight) {
  var CurrentLineID = $("#DataTableLevel2").attr("current_row_id");
  
  if(checkLv2EditRight){
	  var RowCurrentStep = parseInt($("#"+CurrentLineID).attr("currentstep"));
	  var RoleCode = document.getElementById('RoleCode').value;  
	  var InvCurrentStep = parseInt(document.getElementById('InvCurrentStep').value);
	  
	  if (RoleCode=="ISV" && RowCurrentStep ==4 && InvCurrentStep<=RowCurrentStep){
		//var PRRequester = $("#InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT").val();
		var PRID = $("#InvoiveEditDataTable .edit_row td[COL_NAME='PRID']").html();
		if(PRID == ''){
			var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='InvAmount'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodFrom'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodTo'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='ChargeQty'] INPUT, #InvoiveEditDataTable .edit_row TEXTAREA, #InvoiveEditDataTable .edit_row td[COL_NAME='TaxFlag'] SELECT");		
		} else {
			var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='InvAmount'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodFrom'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodTo'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='ChargeQty'] INPUT, #InvoiveEditDataTable .edit_row TEXTAREA, #InvoiveEditDataTable .edit_row td[COL_NAME='TaxFlag'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT");
		}	
	  } else {
		var ObjectList = $("#InvoiveEditDataTable .edit_row INPUT[type='text'], #InvoiveEditDataTable .edit_row SELECT, #InvoiveEditDataTable .edit_row TEXTAREA, #InvoiveEditDataTable .edit_row td[COL_NAME='TaxFlag'] SELECT, #InvoiveEditDataTable a[id='GLCodebutton']");
	  }
	  
	  // 锁住第二层 Invoice Line 数据
	  //var ObjectList = $("#InvoiveEditDataTable .edit_row INPUT[type='text'], #InvoiveEditDataTable .edit_row SELECT, #InvoiveEditDataTable .edit_row TEXTAREA");
	  ObjectList.each(function(i){
		setObjectReadonly($(this));
	  });  
  }
  lockLv3And4Data(CurrentLineID);
  
  // 锁住第三层 Cost Item Infomation
  /*$("#DataTableLevel3 tr").each(function(i){
    var CurL3RowId = $(this).attr("id");
    var ParentDataId = $("#"+CurrentLineID).attr("dataid");
    if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
      var PaQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='PaQuantity'] INPUT");
      var PaAmountObj = $("#"+CurL3RowId+" td[COL_NAME='PaAmount'] INPUT");
      var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='CostItemID'] A");
      setObjectReadonly(PaQuantityObj);
      setObjectReadonly(PaAmountObj);
      SearchObj.css("display", "none");
	  
	  	$("#DataTableLevel4 tr[parentid='"+CurL3RowId+"']").each(function(i){
		  var PaQuantityObj = $(this).find("td[COL_NAME='PaQuantity'] INPUT");
		  setObjectReadonly(PaQuantityObj);
		});
    }
  });*/
  /*
  // 锁住第四层 Receiving Infomation
  var CurrentCostItemRowID = $("#DataTableLevel3").attr("current_row_id");
  if(CurrentCostItemRowID!=undefined && CurrentCostItemRowID!=""){
	  $("#DataTableLevel4 tr").each(function(i){
		var CurL4RowId = $(this).attr("id");
		var ParentDataId = $("#"+CurrentCostItemRowID).attr("dataid");
		if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
		  var PaQuantityObj = $("#"+CurL4RowId+" td[COL_NAME='PaQuantity'] INPUT");
		  setObjectReadonly(PaQuantityObj);
		}
	  });
  }
  */
  // 锁住第三层 CN Infomation
  /*$("#DataTableLevel3a tr").each(function(i){
    var CurL3RowId = $(this).attr("id");
    var ParentDataId = $("#"+CurrentLineID).attr("dataid");
    if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
      var CrQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='CrQuantity'] INPUT");
      var CrAmountObj = $("#"+CurL3RowId+" td[COL_NAME='CrAmount'] INPUT");
      var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='OriginalInvLine'] A");
      setObjectReadonly(CrQuantityObj);
      setObjectReadonly(CrAmountObj);
      SearchObj.css("display", "none");
    
	
	$("#DataTableLevel4a tr[parentid='"+CurL3RowId+"']").each(function(i){
		//var CurL4RowId = $(this).attr("id");
		//var CurL4parentId = $(this).attr("parentid");
		//if(CurL3RowId==CurL4parentId ){
		  //var MCrQuantityObj = $("#"+CurL4RowId+" td[COL_NAME='MCrQuantity'] INPUT");
		  var MCrQuantityObj = $(this).find("td[COL_NAME='MCrQuantity'] INPUT");
		  setObjectReadonly(MCrQuantityObj);
		//}
	});
	
	}
  });*/
  /*
  // 锁住第四层 CN Receiving Infomation
  var CurrentCostItemRowID = $("#DataTableLevel3a").attr("current_row_id");
  if(CurrentCostItemRowID!=undefined && CurrentCostItemRowID!=""){
	  $("#DataTableLevel4a tr").each(function(i){
		var CurL4RowId = $(this).attr("id");
		var ParentDataId = $("#"+CurrentCostItemRowID).attr("dataid");
		if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
		  var MCrQuantityObj = $("#"+CurL4RowId+" td[COL_NAME='MCrQuantity'] INPUT");
		  setObjectReadonly(MCrQuantityObj);
		}
	  });
  }*/
}

function lockLv3And4Data(Lv2LineID){
  var RecordType = $("#"+Lv2LineID).attr("recordtype");
  // 锁住第三层 Cost Item Infomation
  $("#DataTableLevel3 tr").each(function(i){
    var CurL3RowId = $(this).attr("id");
    var ParentDataId = $("#"+Lv2LineID).attr("dataid");
    if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
      var PaQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='PaQuantity'] INPUT");
      var PaAmountObj = $("#"+CurL3RowId+" td[COL_NAME='PaAmount'] INPUT");
      //var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='CostItemID'] A");
      setObjectReadonly(PaQuantityObj);
      setObjectReadonly(PaAmountObj);
      //SearchObj.css("display", "none");
	  
	  	$("#DataTableLevel4 tr[parentid='"+CurL3RowId+"']").each(function(i){
		  var PaQuantityObj = $(this).find("td[COL_NAME='PaQuantity'] INPUT");
		  setObjectReadonly(PaQuantityObj);
		});
    }
  });

  // 锁住第三层 CN Infomation
  $("#DataTableLevel3a tr").each(function(i){
    var CurL3RowId = $(this).attr("id");
    var ParentDataId = $("#"+Lv2LineID).attr("dataid");
    if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
      var CrQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='CrQuantity'] INPUT");
      var CrAmountObj = $("#"+CurL3RowId+" td[COL_NAME='CrAmount'] INPUT");
      var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='OriginalInvLine'] A");
      setObjectReadonly(CrQuantityObj);
      setObjectReadonly(CrAmountObj);
      SearchObj.css("display", "none");
    
	
	$("#DataTableLevel4a tr[parentid='"+CurL3RowId+"']").each(function(i){
		  var MCrQuantityObj = $(this).find("td[COL_NAME='MCrQuantity'] INPUT");
		  setObjectReadonly(MCrQuantityObj);
	});
	
	}
  });
}

/** 锁住 Invoice line 中的数据 */
function unlockInvoiceLineData() {
  var CurrentLineID = $("#DataTableLevel2").attr("current_row_id");
  
  var RowCurrentStep = parseInt($("#"+CurrentLineID).attr("currentstep"));
  var RoleCode = document.getElementById('RoleCode').value;
  var PRID = $("#InvoiveEditDataTable .edit_row td[COL_NAME='PRID']").html();
  
  if (RoleCode=="ISV" && RowCurrentStep =="4"){
	if(PRID == ''){
		var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='VendorRef'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PONum'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='DisputeAmount'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT");
	} else {
		var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='VendorRef'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PONum'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='DisputeAmount'] INPUT");
	}	
  } else if (RoleCode=="ISC" && RowCurrentStep =="1" && PRID == ''){	
		var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='VendorRef'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PONum'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='InvAmount'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodFrom'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodTo'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='ChargeQty'] INPUT, #InvoiveEditDataTable .edit_row TEXTAREA, #InvoiveEditDataTable .edit_row td[COL_NAME='TaxFlag'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='GLCode'] INPUT, , #InvoiveEditDataTable a[id='GLCodebutton'], #InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='ItemTaxCode'] SELECT");
  } else {
	var ObjectList = $("#InvoiveEditDataTable .edit_row td[COL_NAME='VendorRef'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PONum'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='InvAmount'] INPUT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodFrom'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='PeriodTo'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='ChargeQty'] INPUT, #InvoiveEditDataTable .edit_row TEXTAREA, #InvoiveEditDataTable .edit_row td[COL_NAME='TaxFlag'] SELECT, #InvoiveEditDataTable .edit_row td[COL_NAME='GLCode'] INPUT, #InvoiveEditDataTable a[id='GLCodebutton']");
  }

  // 锁住第二层 Invoice Line 数据
  //var ObjectList = $("#InvoiveEditDataTable .edit_row INPUT[type='text'], #InvoiveEditDataTable .edit_row SELECT, #InvoiveEditDataTable .edit_row TEXTAREA");
  ObjectList.each(function(i){
    clearObjectReadonly($(this));
  });
  
  //lock PRRequester list for RoleCode!="ISC" / "ISV"
  if((RoleCode!="ISC" && RoleCode!="ISV") || PRID != ''){
	var PRRequesterObject = $("#InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT");
	PRRequesterObject.each(function(i){
    setObjectReadonly($(this));
	});
  }

  
  //lock isputeAmount for RoleCode!="ISV"
  if(RoleCode!="ISV"){
	var DisputeAmountObject = $("#InvoiveEditDataTable .edit_row td[COL_NAME='DisputeAmount'] INPUT");
	DisputeAmountObject.each(function(i){
    setObjectReadonly($(this));
	});
  }
  
  if(!isNaN(RowCurrentStep)){
	  $("#DataTableLevel3 tr").each(function(i){
		var CurL3RowId = $(this).attr("id");
		var ParentDataId = $("#"+CurrentLineID).attr("dataid");
		var MatchObj = $("#DataTableLevel4 tr[parentid='"+CurL3RowId+"']");
		if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") && MatchObj.length!=0){
		  var PaQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='PaQuantity'] INPUT");
		  var PaAmountObj = $("#"+CurL3RowId+" td[COL_NAME='PaAmount'] INPUT");
		  //var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='CostItemID'] A");
		  clearObjectReadonly(PaQuantityObj);
		  clearObjectReadonly(PaAmountObj);
		  //SearchObj.css("display", "inline");
		  
			$("#DataTableLevel4 tr[parentid='"+CurL3RowId+"']").each(function(i){
			  var PaQuantityObj = $(this).find("td[COL_NAME='PaQuantity'] INPUT");
			  clearObjectReadonly(PaQuantityObj);
			});
		}
	  });
  }
  /*
  // 锁住第三层 Cost Item Infomation
  $("#DataTableLevel3 tr").each(function(i){
    var CurL3RowId = $(this).attr("id");
    var ParentDataId = $("#"+CurrentLineID).attr("dataid");
    if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
      var PaQuantityObj = $("#"+CurL3RowId+" td[COL_NAME='PaQuantity'] INPUT");
      var PaAmountObj = $("#"+CurL3RowId+" td[COL_NAME='PaAmount'] INPUT");
      var SearchObj = $("#"+CurL3RowId+" td[COL_NAME='CostItemID'] A");
      clearObjectReadonly(PaQuantityObj);
      clearObjectReadonly(PaAmountObj);
      SearchObj.css("display", "inline");
    }
  });

  // 锁住第四层 Receiving Infomation
  var CurrentCostItemRowID = $("#DataTableLevel3").attr("current_row_id");
  if(CurrentCostItemRowID!=undefined && CurrentCostItemRowID!=""){  
	  $("#DataTableLevel4 tr").each(function(i){
		var CurL4RowId = $(this).attr("id"); 
		if (CurrentCostItemRowID) {
			var ParentDataId = $("#"+CurrentCostItemRowID).attr("dataid"); 
			if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid") ){
			  var PaQuantityObj = $("#"+CurL4RowId+" td[COL_NAME='PaQuantity'] INPUT");
			  clearObjectReadonly(PaQuantityObj);
			}
		}
	  });
  }
  */
}

function unlockLv3aAnd4aData() {
  var CurrentLineID = $("#DataTableLevel2").attr("current_row_id");
  
  var RowCurrentStep = parseInt($("#"+CurrentLineID).attr("currentstep"));
 
  if(!isNaN(RowCurrentStep)){
	  $("#DataTableLevel3a tr").each(function(i){
		var CurL3RowId = $(this).attr("id");
		var ParentDataId = $("#"+CurrentLineID).attr("dataid");
		var MatchObj = $("#DataTableLevel4a tr[parentid='"+CurL3RowId+"']");
		if(ParentDataId!=undefined && ParentDataId!="" && ParentDataId==$(this).attr("parentdataid")){		  
		  var CrAmountObj = $(this).find("td[COL_NAME='CrAmount'] INPUT");		  
		  clearObjectReadonly(CrAmountObj);
		  
			if(MatchObj.length>0){
				var CrQuantityObj = $(this).find("td[COL_NAME='CrQuantity'] INPUT");
				clearObjectReadonly(CrQuantityObj);
				
				$("#DataTableLevel4a tr[parentid='"+CurL3RowId+"']").each(function(i){
				  var MCrQuantity = $(this).find("td[COL_NAME='MCrQuantity'] INPUT");
				  clearObjectReadonly(MCrQuantity);
				});
			}
		}
	  });
  }

}

function confirmSubmit(command,obj){
        var msg = "";
    
	if (command=="Save"){
		//var agree = true;
		showModeMessage("Please wait...");
                
	} else {
		
		if ($(obj).attr("seq")>0 && $(obj).attr("class")!="LineStatusButtom" ){
			var OnHoldItem = OnHoldItemCount(obj);
			if (OnHoldItem >0){
				msg = OnHoldItem+" line item(s) is On-hold.\n\n";
			}	
		}
            
			msg += "Are you sure to proceed?";
					 
		var agree = confirm(msg);
		if (agree){
			showModeMessage("Please wait...");
		} else {
			return false;
		}
	}
}

function checkForm(command,parm,obj){	
var origISlines='';
     //   console.log('checkForm '+command); 
 //JM ADDED SHOW ALL START
showModeMessage("Please wait...");
					   	//$.ajax({
		//type: "POST",
		//url: "nopaging.php",
		//data:  { id:document.getElementById('InvDataID').value},   		 
		//cache: true,
		//success: function(response) 
		{
		origISlines=document.getElementById('ListContent_1').innerHTML;
					
 
		//console.log(unsaved.toString());

				
		if(parm==1){
			 //console.log('parm trigger unsave false '+parm.toString());
			 unsaved=false;
		}
		if(unsaved!=true){	
		
			if(parm!=1){
				
			//document.getElementById('ListContent_1').innerHTML=response;
			document.getElementById('pagefrom').value=0;
		    UpdateInvoiceLineData();
				//*CreateInvoiceEditPage(); 
				//*ClickInvoiceLine('1');
				//*LineItemScroll('1');
				//console.log('is submit button trigger unsave false');
				unsaved=false;
			}
			
		}


//JM END ==================					
	//if (agree){	
		//showModeMessage("Please wait...");
		clickLv2SelectedData();
		if (checkInvoiceNum() == false) {
			window.setTimeout("hiddenModeDialog()", 0);
			return false;
		}
		if (command == "SaveInvoiceLineStep"){		
               
			if(checkStatus() == false){
			 
//				document.getElementById('ListContent_1').innerHTML=origISlines; // added by jm
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(check() == false){
			 
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkInvoiceAttachment() == false){
				 
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			/*} else if(checkAllEventLogEmail() == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;*/
			} else if(checkChargeableItem() == false){
			 
//			    document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkCostItem() == false){ 
			 
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkCreditNote() == false){
				 
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkInvNum() == false){
				 
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			}
			else if(checkOverMatch(obj, parm) == false){
//				document.getElementById('ListContent_1').innerHTML=origISlines;
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else {
       			
                                if (checkInvoiceTaxAmount()) {
                                    
                                    // All form check finish
                                    var goforward = SaveInvoiceLineStep(obj,parm);	
												
                                    //var goforward = true;
                                    if (goforward == true){

                                        if (document.getElementById("btnFinVerify") !=null) {
                                            document.getElementById("btnFinVerify").disabled = true;  // prevent double click on "Verify IS"
                                            document.getElementById("btnFinVerify").value = "Please wait...";
                                        }
                                        
                                        setCurrentInvoiceLine();
									
								 
                                        PaymentDataSubmit();
                                        return;
                                    }
                                else{
//									document.getElementById('ListContent_1').innerHTML=origISlines;
									}
                                } 

			}
        
		} else {
/*                    
			if(checkStatus() == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkInvoiceAmount() == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
*/        
			/*} else if(checkAllEventLogEmail() == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;*/
/*        
			} else if(checkChargeableItem("Save") == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
			} else if(checkInvNum() == false){
				window.setTimeout("hiddenModeDialog()", 0);
				return false;
                                
			} else {
*/                            
				switch(command) {
					case 'SetInvoiceLineStatus':
					  //var goforward = SetInvoiceLineStatus(parm);
					  addNextAction("On-hold", parm);
					  var goforward = true;
					  break;
					case 'SetInvoiceLineDeny':
					  //var goforward = SetInvoiceLineDeny(obj,parm);					  
					  addNextAction("Deny", parm, obj);
					  var goforward = true;
					  break;
					case 'SetInvoiceLineWithdraw':			  
					  addNextAction("Withdraw", parm, obj);
					  var goforward = true;
					  break;
					case 'Save':
					  var goforward = true;
					  break;
					case 'Cancel':
					  changeISStatus('Cancelled',0);
					  var goforward = true;
					  break;
					case 'Reject':
					  changeISStatus('Rejected',0);
					  var goforward = true;
					  break;
					case 'GeneratePR':
					  var is_atf_pr = document.getElementById('is_atf_pr');
					  is_atf_pr.value = "true";
					  var goforward = true;
					  break;
					default:
					  alert("ERROR");
					}
					

					if (goforward == true){
                                            
                                            if (document.getElementById("btnFinVerify") != null) {
                                                document.getElementById("btnFinVerify").disabled = true;  // prevent double click on "Verify IS"
                                                document.getElementById("btnFinVerify").value = "Please wait...";
                                            }
                                            
						setCurrentInvoiceLine();
						PaymentDataSubmit();
                   
						return;
					}
			//}
				
		}		
		window.setTimeout("hiddenModeDialog()", 0);
		//JM END SHOW ALL
			
			}
		
		//});
		//jm end show all =============
	//}
}

function checkFormNewInv(){
	/*
	if(check() == false){
		return false;
	} else if(checkInvoiceAttachment() == false){
		return false;
	} else if(checkInvNum() == false){
		return false;
	} else {
		PaymentDataSubmit();
	}
	*/
	if(checkInvoiceAttachment('Y') == false){
		return false;
	} else if(checkInvoiceNum() == false) {
		return false;
	} else {
		var formObj = $("#PaymentDataForm");
		formObj.submit();
	}
}

//验证必须要填写的数据项
function isVaild(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
    if($(this).val() =='')
    {
      showModeDialog(desc);
      status=1;
      return false;
    }
  });

  if(status == 1)
  {
    status=0;
    return false;
  }else
  {
	return true;
  }
}

function check()
{
  var status=0;
  var Chargefound = checkRecordType("Charge");
  var CNfound = checkRecordType("CN");
  //$("#PaymentDataForm td").each(function()
  $("#InvHdrEditTable td").each(function()
  {
    if(isVaild(this,"select[name='Verified_1']","Please select Creator.") == false)
    {

      status=1;
      return false;
    }
	
	if (Chargefound){
		if(isVaild(this,"select[name='Verified_4']","Please select Functional Verifier.") == false)
		{
		  status=1;
		  return false;
		}
	}
	
	if (CNfound){
		if(isVaild(this,"select[name='Verified_3']","Please select CN Verifier.") == false)
		{
		  status=1;
		  return false;
		}
	}
	
	TotalChargedAmountUSD = parseFloat($('#TotalChargedAmountUSD').html().replaceAll(',',''));
	if (TotalChargedAmountUSD >= overallMinAmount) {
		if (isVaild (this, "select[name='Verified_7']", "Please select Payment Approver.") == false) {
			status = 1;
			return false;
		}
	}

	if(isVaild(this,"select[name='Verified_10']","Please select Payment Processor.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"select[name='Verified_11']","Please select Voucher Processor.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"select[name='SignedCo']","Please select Charge To Company.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"input[name='VendorCode']","Please select Vendor.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"select[name='PaymentCode']","Please select Payment type.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"input[name='InvoiceNum']","Please input Invoice Number.") == false)
    {
      status=1;
      return false;
    }
	if(isVaild(this,"select[name^='ReceiveDate']","Please select Invoice Receive Date.") == false)
    {
      status=1;
      return false;
    }else{
		var myDate = getDateObj_2('ReceiveDate_year', 'ReceiveDate_month', 'ReceiveDate_day');
		var today = ServerDate;
		if (myDate>today)
		  {
			showModeDialog("Invoice receive date should not be set after today.");
			status=1;
			return false;
		  }
	}
	
	if(isVaild(this,"select[name^='InvoiceDate']","Please select Invoice Date.") == false)
    {
      status=1;
      return false;
    }else{
		var myDate = getDateObj_2('InvoiceDate_year', 'InvoiceDate_month', 'InvoiceDate_day');
		var today = ServerDate;
		if (myDate>today)
		  {
			showModeDialog("Invoice date should not be set after today.");
			status=1;
			return false;
		  }
	}
	
	if(isVaild(this,"select[name^='PaymentDueDate']","Please select Payment Due Date.") == false)
    {
      status=1;
      return false;
    }else{		
		var InvoiceDate = getDateObj_2('InvoiceDate_year', 'InvoiceDate_month', 'InvoiceDate_day');
		var PaymentDueDate = getDateObj_2('PaymentDueDate_year', 'PaymentDueDate_month', 'PaymentDueDate_day');
		if (PaymentDueDate<=InvoiceDate)
		  {
			showModeDialog("Payment Due Date should not be set before / equal to Invoice Date.");
			status=1;
			return false;
		  }
	}
	
	if(isVaild(this,"select[name^='Currency']","Please select Currency.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"input[name='InvoiceAmount']","Please input Invoiced amount.") == false)
    {
      status=1;
      return false;
    }

  });
  
  //clickLv2SelectedData();  
  if(!checkInvoiceAmount()){
	  status=1;
      return false;
  }
  /*
  var InvoiceAmount = formatNumber($("#InvoiceAmount").val());
  var InvoiceTotalAmount = CalculateInvoiceTotalAmount();
  var id = document.getElementById('InvDataID').value;
    if(InvoiceAmount!= InvoiceTotalAmount && id !='')
    {
      showModeDialog("Sum of Invoice Line Items must be equal to Invoiced amount.");
      status=1;
      return false;
    }
  */
  if(status == 1)
  {
    status=0;
    return false;
  }else
  {
    return true;
  }
}
/*
function checkAllEventLogEmail(){
	var notfind = true;

	$("#EventLogEditTable tr td select[name='LogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();		
		var EmailAddress = TypeObj.parent().parent().next().next().next().find("td INPUT").val();		
		if (TypeValue!="" && EmailAddress!=""){
			if (!checkEmailForErrors(EmailAddress)){
				notfind = false;
				return false;
			}
		}
	});
	
	$("#InvEventLogEditTable tr td select[name='InvLogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();
		var EmailAddress = TypeObj.parent().parent().next().next().next().find("td INPUT").val();		
		if (TypeValue!="" && EmailAddress!=""){			
			if (!checkEmailForErrors(EmailAddress)){
				notfind = false;
				return false;
			}
		}
	});
	
	if(notfind){		
		return true;
	} else {
		showModeDialog("Please validate Email address.");
		return false;
	}
}

function checkEmailForErrors(Field) {
	var emailFilter=/^[A-Z0-9\._%-]+@[A-Z0-9\.-]+\.[A-Z]{2,4}(?:[,;][A-Z0-9\._%-]+@[A-Z0-9\.-]+\.[A-Z]{2,4})*$/i;
	if (!(emailFilter.test(Field))) {
		return false;
	}else{
		return true;
	}
}
*/
function checkInvoiceAttachment(newinvoice){
	var notfind = true;
	
	if (newinvoice!="Y"){
		$("#EventLogListTable tr td[tdclass='DocType'] div").each(function(i){		
			var Value = $(this).html();
			if (Value=="Scanned invoice image"){				
				notfind = false;
				return false;
			}
		});
	}
	
	if(notfind){
		$("#EventLogEditTable tr").each(function(i){
			var TypeObj = $(this).find("td select[name='LogDocType[]']");
			var TypeValue = TypeObj.val();		
			if (TypeValue=="INVOICE"){
				//var TextArea = $(this).find("td textarea[name='LogDescription[]']").val();
				//var UploadFile = $(this).find("td ul li[class='swf_list_left']").html();
				var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
				if (UploadFile!=null){
					notfind = false;
					return false;
				}
			}
		});
	}
	
	if(!notfind){
		return true;
	} else {
		showModeDialog("Please upload invoice attachment.");
		return false;
	}
}

function checkOnHoldReason(){
	var rowid = $("#DataTableLevel2").attr("current_dataid");
	var notfind = true;
	/*$("#InvEventLogListTable tr[refid='"+rowid+"']").each(function(i){
		
		var OnHold = $(this).find("td[id='InvEventLogDocType'] div").html();
		if (OnHold=="On-hold reason"){		
			notfind = false;
			return false;
		}
	});	
	
	if(notfind){
	*/
	/*
	$("#InvEventLogEditTable").each(function(i){
		var OnHold = $(this).find("tr[parentdataid='"+rowid+"'] select[name='InvLogDocType[]']").val();		
		if (OnHold=="HOLD"){
			var OnHoldTextArea = $(this).find("tr[parentdataid='"+rowid+"'] textarea[name='InvLogDescription[]']").val();
			var OnHoldFile = $(this).find("tr[parentdataid='"+rowid+"'] li[class='swf_list_left']").html();
			if (OnHoldTextArea!='' || OnHoldFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	*/
	$("#InvEventLogEditTable tr[parentdataid='"+rowid+"'] td select[name='InvLogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();		
		if (TypeValue=="HOLD"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='InvLogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});

	//}
	
	if(!notfind){
		//checkForm('SetInvoiceLineStatus','','21');
		checkForm('SetInvoiceLineStatus',rowid);
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input On-Hold reason.");
		return false;
	}
}

function checkWithdrawReason(ObjStep){
	var rowid = $("#DataTableLevel2").attr("current_dataid");
	var notfind = true;

	$("#InvEventLogEditTable tr[parentdataid='"+rowid+"'] td select[name='InvLogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();		
		if (TypeValue=="CANCEL"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='InvLogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){
		checkForm('SetInvoiceLineWithdraw',rowid, ObjStep);
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input Cancel reason.");
		return false;
	}
}

function checkDenyReason(ObjStep){
	var rowid = $("#DataTableLevel2").attr("current_dataid");
	var notfind = true;
/*
	$("#InvEventLogEditTable").each(function(i){
		var Deny = $(this).find("tr[parentdataid='"+rowid+"'] select[name='InvLogDocType[]']").val();		
		if (Deny=="DENY"){
			var DenyTextArea = $(this).find("tr[parentdataid='"+rowid+"'] textarea[name='InvLogDescription[]']").val();
			var DenyFile = $(this).find("tr[parentdataid='"+rowid+"'] li[class='swf_list_left']").html();
			if (DenyTextArea!='' || DenyFile!=null){
				notfind = false;
				return false;
			}
		}
	});
*/	
	$("#InvEventLogEditTable tr[parentdataid='"+rowid+"'] td select[name='InvLogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();		
		if (TypeValue=="DENY"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='InvLogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){
		//checkForm('SetInvoiceLineDeny',obj,'1');
		//var ObjStep = $(obj).attr("seq");
		checkForm('SetInvoiceLineDeny',rowid, ObjStep);
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input Deny reason.");
		return false;
	}
}

function checkHeaderDenyReason(ObjStep){
	var notfind = true;
	$("#EventLogEditTable tr").each(function(i){
		var TypeObj = $(this).find("td select[name='LogDocType[]']");
		var TypeValue = TypeObj.val();		
		if (TypeValue=="DENY"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='LogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){
		//var ObjStep = $(obj).attr("seq");
		checkForm('SetInvoiceLineDeny',"ALL", ObjStep);
		//checkForm('SetInvoiceLineDeny',obj,'');
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input Deny reason.");
		return false;
	}
}

function checkHeaderCancelReason(){
	/*
	var notfind = true;

	$("#EventLogEditTable tr").each(function(i){
		var Cancel = $(this).find("td select[name='LogDocType[]']").val();		
		if (Cancel=="CANCEL"){
			var CancelTextArea = $(this).find("td textarea[name='LogDescription[]']").val();
			var CancelFile = $(this).find("td li[class='swf_list_left']").html();
			if (CancelTextArea!='' || CancelFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){		
		checkForm('Cancel');
		return true;
	} else {
		showModeDialog("Please input Cancel reason.");
		return false;
	}
	*/
	var notfind = true;
	$("#EventLogEditTable tr").each(function(i){
		var TypeObj = $(this).find("td select[name='LogDocType[]']");
		var TypeValue = TypeObj.val();		
		if (TypeValue=="CANCEL"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='LogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){		
		checkForm('Cancel');
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input Cancel reason.");
		return false;
	}
}

function checkHeaderRejectReason(){
	/*var notfind = true;

	$("#EventLogEditTable tr").each(function(i){
		var Reject = $(this).find("td select[name='LogDocType[]']").val();		
		if (Reject=="REJECT"){
			var RejectTextArea = $(this).find("td textarea[name='LogDescription[]']").val();
			var RejectFile = $(this).find("td li[class='swf_list_left']").html();
			if (RejectTextArea!='' || RejectFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){		
		checkForm('Reject');
		return true;
	} else {
		showModeDialog("Please input Reject reason.");
		return false;
	}
	*/
	var notfind = true;
	$("#EventLogEditTable tr").each(function(i){
		var TypeObj = $(this).find("td select[name='LogDocType[]']");
		var TypeValue = TypeObj.val();		
		if (TypeValue=="REJECT"){
			var TextArea = TypeObj.parent().parent().next().find("td textarea[name='LogDescription[]']").val();
			var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
			if (TextArea!='' || UploadFile!=null){
				notfind = false;
				return false;
			}
		}
	});
	
	if(!notfind){
		checkForm('Reject');
		return true;
	} else {
		window.setTimeout("hiddenModeDialog()", 0);
		showModeDialog("Please input Reject reason.");
		return false;
	}
}

function checkDisputeReason(){
	var goforward = true;
	
	$("#DataTableLevel2 tr").each(function(i){			
		var isfind = false;
		var InvAmount = formatNumber($(this).find("td[COL_NAME='InvAmount'] div").html());
		var PaidAmount = formatNumber($(this).find("td[COL_NAME='PaidAmount'] div").html());
		var PaymentAmount = formatNumber($(this).find("td[COL_NAME='PaymentAmount'] div").html());
		var DisputeAmount = formatNumber($(this).find("td[COL_NAME='DisputeAmount'] div").html());			
		var CNOffSetAmount = formatNumber($(this).find("td[COL_NAME='CNOffSetAmount'] div").html());
		
		InvAmount = isNaN(InvAmount)?0:InvAmount;
		PaidAmount = isNaN(PaidAmount)?0:PaidAmount;
		PaymentAmount = isNaN(PaymentAmount)?0:PaymentAmount;
		DisputeAmount = isNaN(DisputeAmount)?0:DisputeAmount;
		CNOffSetAmount = isNaN(CNOffSetAmount)?0:CNOffSetAmount*-1;
	
		if(DisputeAmount>0 && PaymentAmount == 0 && (DisputeAmount == InvAmount-PaidAmount-CNOffSetAmount)){
			var rowid = $(this).attr('dataid');
			$("#InvEventLogListTable tr[refid='"+rowid+"']").each(function(i){		
				var Dispute = $(this).find("td[id='InvEventLogDocType'] div").html();
				if (Dispute=="Dispute reason"){				
					isfind = true;
					return false;
				}
			});	
			
			var currentrowid = $("#DataTableLevel2").attr("current_dataid");
			
			if(!isfind){
				$("#InvEventLogEditTable tr[parentdataid='"+rowid+"'] td select[name='InvLogDocType[]']").each(function(i){
					var TypeObj = $(this);
					var TypeValue = TypeObj.val();		
					if (TypeValue=="DISPUTE"){
						var TextArea = TypeObj.parent().parent().next().find("td textarea[name='InvLogDescription[]']").val();
						var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
						if (TextArea!='' || UploadFile!=null){
							isfind = true;
							return false;
						}
					}
				});

			}
			
			if(!isfind){
				var ItemNo = $(this).attr("dataindex")
				showModeDialog("Please input Dispute reason in line "+ItemNo+".");
				goforward = false;
				return false;
			} else {
				goforward = true;
			}
			
		} else {
			goforward = true;
		}		
		
	});
	
	if(goforward){
		return true;
	} else {
		return false;
	}
	
}

 

function checkChargeableItem(mode){
 
	var status=0;
	var $this;
	trdata = document.getElementById('DataTableLevel2').getElementsByTagName('TR');

	datalength = trdata.length;
	
	if(mode=="Save"){
		NoSavemode = false;
	} else {

		NoSavemode = true;
		var InvoiceTotalAmount = 0;
		//var TaxFlagExist = false;
	}
	 
	var decimals = findDecimals();



 for(var i=0;i<datalength;i++){ 
	//$("#DataTableLevel2 tr").each(function(i){
		rowid = trdata[i].id;
		$this = $("#DataTableLevel2 tr[id='"+rowid+"']");
		//var $this = $(this);
		var isfind = false;
		
		var InvAmountOrg = $this.find("td[COL_NAME='InvAmount'] div").html();
		var InvAmount = formatNumber(InvAmountOrg);
		InvAmount = isNaN(InvAmount)?0:InvAmount;
		
		
		if(!checkDecimals(InvAmount, decimals)){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("Invoiced amount in line "+ItemNo+" must be in "+decimals+" decimal places.");
			status=1;
			return false;
		}

		var DisputeAmount = formatNumber($this.find("td[COL_NAME='DisputeAmount'] div").html());	
		DisputeAmount = isNaN(DisputeAmount)?0:DisputeAmount;		
	
		if(DisputeAmount>0){
			var PaymentAmount = formatNumber($this.find("td[COL_NAME='PaymentAmount'] div").html());
			PaymentAmount = isNaN(PaymentAmount)?0:PaymentAmount;
			if(PaymentAmount == 0 ){
				
				var PaidAmount = formatNumber($this.find("td[COL_NAME='PaidAmount'] div").html());
				var CNOffSetAmount = formatNumber($this.find("td[COL_NAME='CNOffSetAmount'] div").html());				
				
				PaidAmount = isNaN(PaidAmount)?0:PaidAmount;
				CNOffSetAmount = isNaN(CNOffSetAmount)?0:CNOffSetAmount*-1;
				
				if(DisputeAmount == InvAmount-PaidAmount-CNOffSetAmount){
					var rowid = $this.attr('dataid');
					$("#InvEventLogListTable tr[refid='"+rowid+"']").each(function(i){		
						var Dispute = $(this).find("td[id='InvEventLogDocType'] div").html();
						if (Dispute=="Dispute reason"){				
							isfind = true;
							return false;
						}
					});	
					
					if(!isfind){
						$("#InvEventLogEditTable tr[parentdataid='"+rowid+"'] td select[name='InvLogDocType[]']").each(function(i){
							var TypeObj = $(this);
							var TypeValue = TypeObj.val();		
							if (TypeValue=="DISPUTE"){
								var TextArea = TypeObj.parent().parent().next().find("td textarea[name='InvLogDescription[]']").val();
								var UploadFile = TypeObj.parent().parent().next().next().find("ul li[class='swf_list_left']").html();
								if (TextArea!='' || UploadFile!=null){
									isfind = true;
									return false;
								}
							}
						});

					}
					
					if(!isfind){
						var ItemNo = $this.attr("dataindex");
						showModeDialog("Please input Dispute reason in line "+ItemNo+".");
						status=1;
						return false;
					}
				}
			}
		}
				
		if(NoSavemode){
	
			var PeriodFrom = $this.find("td[COL_NAME='PeriodFrom'] div").html();
			var PeriodTo = $this.find("td[COL_NAME='PeriodTo'] div").html();	
			if (PeriodFrom>PeriodTo){
				var ItemNo = $this.attr("dataindex");
				showModeDialog("Period From > Period To in line "+ItemNo+".");
				status=1;
				return false;
			}
			
			var Description = $this.find("td[COL_NAME='Description'] div").html();	
			if (Description.trim()==""){
				var ItemNo = $this.attr("dataindex");
				showModeDialog("NO Description in line "+ItemNo+".");
				status=1;
				return false;
			}	
			
			//var InvAmount = $this.find("td[COL_NAME='InvAmount'] div").html();	
		
			if (InvAmountOrg==""){
				var ItemNo = $this.attr("dataindex");
				showModeDialog("NO Charged Amount in line "+ItemNo+".");
				status=1; 
				return false;
			}
			
			
			//var RecordType = $(this).find("td[COL_NAME='RecordType'] div").html();
			var RecordType = $this.attr("recordtype");
			if (RecordType=="CN"){
				var GLCode = $this.find("td[COL_NAME='GLCode'] div").html();
				if(GLCode==""){
					var ItemNo = $this.attr("dataindex");
					showModeDialog("NO GLCode in line "+ItemNo+".");
					status=1;
					return false;
				}
			} else {
						var GLCode = $this.find("td[COL_NAME='GLCode'] INPUT").val();
						if(GLCode==""){
						   $this.find("td[col_name='GLCode'] INPUT").val($("#defaultGLCode").val());
							
						}
                            
            }
			/*
			if(!TaxFlagExist){
				var TaxFlag = $this.find("td[COL_NAME='TaxFlag'] div").html();
				if(TaxFlag == "1"){
					TaxFlagExist = true;
				}
			}*/
            
			InvoiceTotalAmount += InvAmount;
			 
		}
	//});
	}
	

	//Added by JM ====== task 35584 
	if(NoSavemode){
		 if(unsaved&&status!=1){ 
			$('#pageaction').val('Submit');
			 
		 	confirmSubmit('Save');setTimeout('checkForm(\'Save\')',500);
			status=1;
			return false;
		 }else{
		 
	
		 
		 }
	}
	var TaxErr=[];
	var TaxErrNo1=[];
	var TaxErrNo2=[];
	//TaxErr.push("tae");
	//TaxErr.splice(TaxErr.indexOf("Apple"), 1);
//var energy = TaxErr.join();
//console.log(energy);
	var iscutoff = document.getElementById('iscutoff').value;
	
 	var CurTaxCodeItem='';
	var	CurTaxCodeCount='';
	var	CurTaxMatchItem='';
	var	CurTaxMatchCount='';							
	var	CurMissingTaxLine='';
	var	CurExcessTaxLine='';
	var	CurTaxLine='';
	
	var CurItemTaxCode='';
	var CurItemTaxMatchCode='';

	var InvLineData = $.parseJSON(JSON.stringify(InvLineJsonData, "\t")); 
	var totalLine=InvLineJsonData.length;
	 
	var ITCList=document.getElementById('ITCList').length;
	 	
			 	InvoiceTotalAmount=0;
   for(var i=0;i<totalLine;i++){

		var InvAmountOrg = InvLineData[i]["InvAmount"]; 
		var InvAmount = formatNumber(InvAmountOrg);
		InvAmount = isNaN(InvAmount)?0:InvAmount;
		InvoiceTotalAmount += InvAmount;

				var ItemTaxCode = InvLineData[i]["ItemTaxCode"];
				var TaxFlag = InvLineData[i]["TaxFlag"]; 	
				var ItemNo = InvLineData[i]["InvoiceLine"];
				var ReverseTaxAmt=InvLineData[i]["ReverseTaxAmt"];
				
					var ItemTaxAmt=InvLineData[i]["ItemTaxAmt"];
				
 			if (InvAmountOrg==""){
				 
				showModeDialog("NO Charged Amount in line "+ItemNo+".");
				status=1;
				return false;
			}
			 
			 if(ITCList>1&&ItemTaxCode==''&&TaxFlag==''&&(ReverseTaxAmt==''||ReverseTaxAmt==null)){
				var TaxCodeNo=ItemTaxCode.replace(/[^\d\.]/g,'');
			 
				if(TaxErrNo1.indexOf(ItemNo)==-1){
				 TaxErrNo1.push(ItemNo); 
				 
				}
					 
			 }
			  if((ITCList>1||ItemTaxCode)&&(ReverseTaxAmt==''||ReverseTaxAmt==null)){
					var TaxCodeNo=ItemTaxCode.replace(/[^\d\.]/g,'');
					// console.log(i+". "+ItemTaxCode+"========="+TaxErr.indexOf(ItemTaxCode)); 
					 
					  if(TaxErr.indexOf(ItemTaxCode)==-1){
					 
					 	if(ItemTaxAmt>=1){
							 TaxErr.push(ItemTaxCode); 
						}
					  }
					for(var j=0;j<totalLine;j++){
						var ItemTaxCode_b = InvLineData[j]["ItemTaxCode"];
						var TaxFlag_b = InvLineData[j]["TaxFlag"];
				
						 if(ItemTaxCode==ItemTaxCode_b&&TaxFlag_b==1){
							//console.log(j+". "+ItemTaxCode+" - "+ItemTaxCode_b+" flag: "+TaxFlag_b);
							CurMissingTaxLine=ItemTaxCode;
							
						//	console.log(CurMissingTaxLine+" Removed -"+TaxErr.indexOf(CurMissingTaxLine));
							if(TaxErr.indexOf(CurMissingTaxLine)!=-1){
							 TaxErr.splice(TaxErr.indexOf(CurMissingTaxLine), 1);
							}
						 }
					}
					 
			}	
			 if(ITCList>1&&ItemTaxCode==''&&TaxFlag!=''&&(ReverseTaxAmt==''||ReverseTaxAmt==null)){
					var TaxCodeNo=ItemTaxCode.replace(/[^\d\.]/g,'');
					//  console.log(i+". "+ItemTaxCode+"========="+TaxErr.indexOf(ItemTaxCode)); 
					 //&&(ItemTaxCode==''||ItemTaxCode==null)&&(ReverseTaxAmt==''||ReverseTaxAmt==null)
					  if(TaxErrNo2.indexOf(ItemNo)==-1){
					 		 TaxErrNo2.push(ItemNo); 
					 		  
							 	
					  }

			 }

	  }
	 

	//Added by JM ====== end
	//check InvoiceTotalAmount = InvoiceAmount with tax ceiling when sumbit
	if(NoSavemode){
			//Check Tax Line
			var Miss = TaxErr.join();
			var Miss1 = TaxErrNo1.join();
			var Miss2 = TaxErrNo2.join();
			var totalmiss=TaxErr.length+TaxErrNo1.length+TaxErrNo2.length;
			var MissMsg="";
			
			if(TaxErrNo1.length>=1){ 
				MissMsg="<br>Line item "+Miss1+" is missing Tax Code, please select one of them in the Tax Code list. ";
 
			 }
		  if(TaxErr.length>=1&&Miss!=''){ 
			
				MissMsg=MissMsg+"<br>Tax line item is missing: "+Miss+", Please add back the missing Tax line item. ";	
			 
			 } 
		 if(TaxErrNo2.length>=1){ 
				MissMsg=MissMsg+"<br>Tax line item "+Miss2+" is missing Tax Code, please select one of them in the Tax Code list. ";		
 
			 }
			//if(RoleCode!="ISC") {
				  var RoleCode = document.getElementById('RoleCode').value;
			//alert(RoleCode);
			if(totalmiss>=1&&iscutoff==1&&RoleCode=="ISC"){
			 
				showModeDialog("Error !! "+MissMsg);		
				status=1;
				return false;	
			}
			
 
			 
			 //Check Tax Line
			
			var InvoiceAmount = formatNumber($("#InvoiceAmount").val());
			InvoiceTotalAmount = InvoiceTotalAmount.myToFixed(2); 
			//InvoiceTotalAmount  = InvoiceTotalAmount+formatNumber($("#TotalRemInvAmount").val());
			//InvoiceTotalAmount  =InvoiceTotalAmount.myToFixed(2);
			//console.log(InvoiceAmount+"="+InvoiceTotalAmount);
			if(InvoiceAmount!= InvoiceTotalAmount){
				
				 showModeDialog("Sum of Invoice Line Items must be equal to Invoiced amount.");
				status=1;
				return false;
			}
			else if(InvoiceTotalAmount){
				//showModeDialog("Test Mode. Under Development");
				// status=1;
			 	// return false;
			}
	}

	if(status == 1){
		status=0;
		return false;
		 
	}else{
		return true;
	}
}
/*
function checkUnsaved(eid){
  
			if(unsaved){	

			 $("#dialog-confirm").html("Changes will not reflect unless you save IS first, Are you sure you want to continue?");
      		 $("#dialog-confirm").dialog({
					resizable: false,
					modal: true,
					title: "Print IS without saving?",
					height: 150,
					width: 450,
					buttons: {

						"Stay here": function () {
							
							$(this).dialog('close');
							status=1;
							return false;
						},
						"Print without saving": function () {
							
						 window.open('print.php?id='+eid)
						
						}
					}
				});
	 
			 
			}
			else{
					 window.open('print.php?id='+eid)
				}
		 
	
	}
*/
function checkCostItem(){
	var status=0;
	var ISSignedCo = document.getElementById('SignedCo').value;
	var dataParam = "a=findCrossEntitiesMapping&signedCo="+ISSignedCo+"&codeCat=CostItem";
	var mappedSignedCo = "";
	$.ajax({
		type: "POST",
		url: "ajax_call.php",
		async: false,
		data:dataParam,
		success: function(serverData){
			console.log("serverData: " + serverData + ", signedCo: " + ISSignedCo + ", codeCat: CostItem");
			mappedSignedCo = serverData;
		},
		error: function(jqXHR, textStatus, errorThrown){
		}
	});
	console.log("mappedSignedCo: [" + mappedSignedCo + "]");
	var ISCurrency = document.getElementById('Currency').value;
	//var ISVendorCode = document.getElementById('VendorCode').value;
	$("#DataTableLevel3 tr").each(function(i){
		$this = $(this);
		var CISignedCo = $this.find("td[COL_NAME='SignedCo'] div").html();	
//		if (CISignedCo!=ISSignedCo){
		if (mappedSignedCo != "ALL" && mappedSignedCo.indexOf(","+CISignedCo+",") == -1) {
//			showModeDialog("Signed company of cost item does not match with charge to company.");
			showModeDialog("Signed company of cost item does not match with charge to company!");
			status=1;
			return false;
		}
		
		var CICurrency = $this.find("td[COL_NAME='OrCurrency'] div").html();	
		if (CICurrency!=ISCurrency){
			showModeDialog("Currency of cost item does not match with invoice.");
			status=1;
			return false;
		}
		
		var MPaQuantity = 0;
		RowID = $this.attr("id");
		PaQuantity = formatNumber($this.find("td[COL_NAME='PaQuantity'] div INPUT").val());
		$("#DataTableLevel4 tr[parentid='"+RowID+"'] td[COL_NAME='PaQuantity']").each(function(i){
			MPaQuantity += formatNumber($(this).find("div INPUT").val());			
		});
		MPaQuantity = MPaQuantity.myToFixed(4);
		if (PaQuantity !=MPaQuantity){
			var CIID = $this.find("td[COL_NAME='CostItemID'] div a").html();
			var parentid = $this.attr("parentid");
			var ItemNo = $("#DataTableLevel2 tr[id='"+parentid+"']").attr("dataindex");			
			showModeDialog("In Item "+ItemNo+", Cost Item ("+CIID+") quantity does not match receiving quantity.");
			status=1;
			return false;
		}
		
		/*
		var CIVendorCode = $(this).find("td[COL_NAME='VendorCode'] div").html();	
		if (CIVendorCode!=ISVendorCode){
			showModeDialog("Vendor Code of cost item does not match with Vendor Code of invoice currency.");
			status=1;
			return false;
		}*/	

	});
	
	if(status == 1){
		status=0;
		return false;
	}else{
		return true;
	}
}

function checkCreditNote(){
	 
	var status=0;
	var CrQuantity;
	var RowID;
	var OriginalInvLineID;
	
	$("#DataTableLevel3a tr td[COL_NAME='CrQuantity']").each(function(i){
		$this = $(this);
		OriginalInvLineID = $this.parent().find("td[COL_NAME='OriginalInvLineID'] div").html();
		if (OriginalInvLineID==""){
			RowID = $this.parent().attr("id");
			CrQuantity = formatNumber($this.find("div INPUT").val());
			
			
			var MCrQuantity = 0;
			$("#DataTableLevel4a tr[parentid='"+RowID+"'] td[COL_NAME='MCrQuantity']").each(function(i){
				MCrQuantity += formatNumber($(this).find("div INPUT").val());
				
			});
			MCrQuantity = MCrQuantity.myToFixed(4);
			//alert(MCrQuantity);
			//alert(CrQuantity);
			if (CrQuantity !=MCrQuantity){
				var parentid = $this.parent().attr("parentid");
				var ItemNo = $("#DataTableLevel2 tr[id='"+parentid+"']").attr("dataindex");			
				showModeDialog("In Item "+ItemNo+", Original IS ("+OriginalInvLineID+") does not match receiving quantity.");
				//showModeDialog("Original invoice's quantiy is not equal to sum of receiving's quantity.");
				status=1;
				return false;
			}
		}
	});
	
	if(status == 1){
		status=0;
		return false;
	}else{
		return true;
	}
}

function checkOverMatch(obj, noofrow){
	console.log("49. checkOverMatch - obj: " + obj + ", noofrow: " + noofrow);
	if (obj == 1 || obj == 4) {
		var allCallSuccess = true;
		var invoiceid = $("#InvDataID").val();
		console.log("obj = 4 - invoiceid: " + invoiceid);
		var cnArray = new Array();
		trdata4a = document.getElementById('DataTableLevel4a').getElementsByTagName('TR');
		datalength4a = trdata4a.length;
		for(var i=0; i<datalength4a; i++) {
			rowid4a = trdata4a[i].id;
			$this4a = $("#DataTableLevel4a tr[id='"+rowid4a+"']");
			var cnqty = formatNumber($this4a.find("td[COL_NAME='MCrQuantity'] INPUT").val());
			if (!(cnqty == 0)) {
				var receiptid = $this4a.attr("receiptid");
				console.log("cnqty: " + cnqty + ", receiptid: " + receiptid);
				if (cnArray[receiptid])
					cnArray[receiptid] += cnqty;
				else
					cnArray[receiptid] = cnqty;
			}
		}
		var osqtyArray = new Array();
		var pqtySumArray = new Array();
		trdata4 = document.getElementById('DataTableLevel4').getElementsByTagName('TR');
		datalength4 = trdata4.length;
		for(var i=0; i<datalength4; i++) {
			var currentRow = true;
			rowid4 = trdata4[i].id;
			$this4 = $("#DataTableLevel4 tr[id='"+rowid4+"']");
			var parentid4 = $this4.attr("parentid");
			var parentid3 = $("#DataTableLevel3 tr[id='"+parentid4+"']").attr("parentid");
			var currentstep2 = parseInt($("#DataTableLevel2 tr[id='"+parentid3+"']").attr("currentstep"));
			currentstep2 = isNaN(currentstep2)?0:currentstep2;
			if (noofrow == 1){
				rowid2 = $("#DataTableLevel2").attr("current_row_id");
				if (rowid2 != parentid3)
					currentRow = false;
			}
			console.log("currentRow: " + currentRow + ", currentstep2: " + currentstep2);
			var pqty = formatNumber($this4.find("td[COL_NAME='PaQuantity'] INPUT").val());
			if (!(pqty == 0)) {
				var receiptid = $this4.attr("receiptid");
				console.log("pqty: " + pqty + ", receiptid: " + receiptid);
				if (!osqtyArray[receiptid] && currentRow) {
					var dataParam = "a=checkOthersSettledQty&invoiceid="+invoiceid+"&receiptid="+receiptid;
					$.ajax({
						type: "POST",
						url: "ajax_call.php",
						async: false,
						data:dataParam,
						success: function(serverData){
							console.log("serverData: " + serverData + ", invoiceid: " + invoiceid + ", receiptid: " + receiptid);
							osqtyArray[receiptid] = parseFloat(serverData);
							osqtyArray[receiptid] = isNaN(osqtyArray[receiptid])?0:osqtyArray[receiptid];
						},
						error: function(jqXHR, textStatus, errorThrown){
							allCallSuccess = false;
						}
					});
				}
				if (!pqtySumArray[receiptid])
					pqtySumArray[receiptid] = pqty;
				else
					pqtySumArray[receiptid] += pqty;
			}
		}
		for(var i=0; i<datalength4; i++) {
			var currentRow = true;
			rowid4 = trdata4[i].id;
			$this4 = $("#DataTableLevel4 tr[id='"+rowid4+"']");
			var parentid4 = $this4.attr("parentid");
			var parentid3 = $("#DataTableLevel3 tr[id='"+parentid4+"']").attr("parentid");
			var currentstep2 = parseInt($("#DataTableLevel2 tr[id='"+parentid3+"']").attr("currentstep"));
			currentstep2 = isNaN(currentstep2)?0:currentstep2;
			if (noofrow == 1){
				rowid2 = $("#DataTableLevel2").attr("current_row_id");
				if (rowid2 != parentid3)
					currentRow = false;
			}
			console.log("currentRow: " + currentRow + ", currentstep2: " + currentstep2);
			var pqty = formatNumber($this4.find("td[COL_NAME='PaQuantity'] INPUT").val());
			if (!(pqty == 0)) {
				var receiptid = $this4.attr("receiptid");
				var rqty = parseFloat($this4.find("td[COL_NAME='ReQuantity'] div").html());
				rqty = isNaN(rqty)?0:rqty;
				if (!cnArray[receiptid])
					cnArray[receiptid] = 0;
				console.log("pqtySumArray[receiptid]: " + pqtySumArray[receiptid] + ", osqtyArray[receiptid]: " + osqtyArray[receiptid] + ", rqty: " + rqty + ", receiptid: " + receiptid + ", cnArray[receiptid]: " + cnArray[receiptid]);
				if (currentRow && (pqtySumArray[receiptid] + osqtyArray[receiptid] + cnArray[receiptid] > rqty)) {
					var ciItem;
					var lineItem;
					trdata3 = document.getElementById('DataTableLevel3').getElementsByTagName('TR');
					datalength3 = trdata3.length;
					for (var j=0; j<datalength3; j++) {
						rowid3 = trdata3[j].id;
						if (rowid3 == parentid4) {
							$this3 = $("#DataTableLevel3 tr[id='"+rowid3+"']");
							ciItem = $this3.find("td[COL_NAME='Item'] div").html();
							parentid3 = $this3.attr("parentid");
							trdata2 = document.getElementById('DataTableLevel2').getElementsByTagName('TR');
							datalength2 = trdata2.length;
							for (var k=0; k<datalength2; k++) {
								rowid2 = trdata2[k].id;
								if (rowid2 == parentid3) {
									$this2 = $("#DataTableLevel2 tr[id='"+rowid2+"']");
									lineItem = $this2.find("td[COL_NAME='InvoiceLine'] div").html();
								}
							}
						}
					}
					var CIID = $this3.find("td[COL_NAME='CostItemID'] div a").html();
					showModeDialog("Over match found in Item " + lineItem + ", Cost Item (" + CIID + ")");
					return false;
				}
			}
		}
	}
	return true;
}

function toggleOtherChargeCompany(val) {
	var o = document.getElementById('othersignedco');
	var isb = document.getElementById('SubmitISbtn');
	var itb = document.getElementById('SubmitItembtn');
	if (val == '0'){
		o.style.display = 'block';
		if (isb !=null || itb !=null){
			isb.style.display = 'none';
			itb.style.display = 'none';
		}
	} else {
		o.style.display = 'none';
		o.value = '';
		if (isb !=null || itb !=null){
			isb.style.display = 'inline';
			itb.style.display = 'inline';
		}
	}
}

function hideother() {
	var s = document.getElementById('SignedCo');
	var o = document.getElementById('othersignedco');
	var isb = document.getElementById('SubmitISbtn');
	var itb = document.getElementById('SubmitItembtn');
	if (s.value == '0'){
		o.style.display = 'block';
		if (isb !=null || itb !=null){
			isb.style.display = 'none';
			itb.style.display = 'none';
		}
	} else {
		o.style.display = 'none';
	}
}

function changeISStatus(is_status, invcurrentstep) {	
	var isv = document.getElementById('InvoiceStatusValue');
	var ics = document.getElementById('InvCurrentStep');
	isv.value = is_status;
	ics.value = invcurrentstep;
}
/*
function changeEventType(obj) {	
	var EventType = obj.value;
	var EmailTextobj = $(obj).parent().parent().next().next().next().find("td INPUT");
	if(EventType=="EMAIL"){
		var EmailAddress = document.getElementById('UserEmail').value;
		EmailTextobj.val(EmailAddress);
	} else {
		EmailTextobj.val('');
	}
}
*/
function GeneratePR() {	
	/*
	var PRRequesterObject = $("#InvoiveEditDataTable .edit_row td[COL_NAME='PRRequester'] SELECT");
	var PRRequester = PRRequesterObject.val();	
	if (PRRequester==''){
		showModeDialog("Please select Requester");
		return false;
	} else {
		var PRRequesterDisabled = PRRequesterObject.attr("disabled");
		if (PRRequesterDisabled){
			showModeDialog("Requester generated already");
			return false;
		} else {
			return checkForm('GeneratePR');
		}
	}
	*/
	return checkForm('GeneratePR');
}

function checkInvoiceNum() {
	var invoiceNum = jQuery.trim(document.getElementById("InvoiceNum").value);
	if (invoiceNum.indexOf("'") >= 0) {
		showModeDialog("Invoice Number not allow single quote!");
		return false;
	}
	return true;
}

function checkInvNum() {

	var vendor_code = document.getElementById("VendorCode").value;
	var inv_num = jQuery.trim(document.getElementById("InvoiceNum").value);
	var InvDataID = document.getElementById("InvDataID").value;
	//checkDupInvNum(vendor_code,inv_num,InvDataID);
	
	var str_is_id = (InvDataID)?'&is_id='+InvDataID:'';
	var dataParam = 'a=checkDupInvNum&vendor_code='+vendor_code+'&inv_num='+rawurlencode(inv_num) + str_is_id;
	var goforward = false;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: false,
		data: dataParam,
		success: function(serverData) {
			eval('var backServerData = '+serverData+';');
			
			var message = backServerData.message;
			var DupID = backServerData.ID;
			var DupVendorCode = backServerData.VendorCode;
			var DupSignedCo = backServerData.SignedCo;
			var NormalizedInvoiceNum = backServerData.NormalizedInvoiceNum;
			/*
			alert(message);
			alert(DupID);
			alert(DupVendorCode);
			alert(DupSignedCo);
			alert(NormalizedInvoiceNum);
			*/
			document.getElementById('NormalizedInvoiceNum').value = NormalizedInvoiceNum;
			
			if(message == "error"){
				if (DupSignedCo==undefined){
					showModeDialog("Invoice number "+inv_num+" is duplicated with legacy invoice data.");
				} else {
					showModeDialog("Invoice number "+inv_num+" is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+".");
				}
				goforward = false;
			} else if(message == "warning"){
				var confirmmessage;
				if (DupSignedCo==undefined){
					confirmmessage = "Normalized Invoice number "+NormalizedInvoiceNum+" is duplicated with legacy invoice data. Are you sure to proceed?";
				} else {
					confirmmessage = "Normalized Invoice number "+NormalizedInvoiceNum+" is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+". Are you sure to proceed?";
				}
				var agree=confirm(confirmmessage);
				if (agree){
					//return false;
					goforward = true;
				}
			} else {
				//PaymentDataSubmit();
				goforward = true;
			}
			
			/*
			if(message == "error"){
				showModeDialog("Invoice number is duplicated with "+DupID+", Vendor "+DupVendorCode+".");
				goforward = false;
			} else if(DupID!=undefined && DupVendorCode!=undefined && DupSignedCo!=undefined){
				//showModeConfirm("Invoice number is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+". Are you sure to proceed?","PaymentDataSubmit()");
				var agree=confirm("Invoice number is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+". Are you sure to proceed?");
				if (agree){
					//return false;
					goforward = true;
				}
			} else if (DupVendorCode!=undefined){
				//showModeConfirm("Invoice number is duplicated with legacy invoice data. Are you sure to proceed?","PaymentDataSubmit()");
				var agree=confirm("Invoice number is duplicated with legacy invoice data. Are you sure to proceed?");
				if (agree){
					goforward = true;
				}
			} else {
				//PaymentDataSubmit();
				goforward = true;
			}
			*/
			
			

			//alertObjectEles(backServerData);
			//return backServerData;
		}
	});
	
	return goforward;
}

function CopyCurrency(){
	var Currency = document.getElementById("Currency").value;
	document.getElementById("CurrencyCopy").value = Currency;
}

function clickLv2SelectedData(){
	var current_row_id =$("#DataTableLevel2").attr('current_row_id');
	//var lv3_current_row_id =$("#DataTableLevel3").attr('current_row_id');
	//var lv3a_current_row_id =$("#DataTableLevel3a").attr('current_row_id');
	//var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"'] td[COL_NAME='RecordType'] div").html();
	//var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"']").attr("recordtype");
	
	//$("#DataTableLevel2 tr[id='"+current_row_id+"']").click();
	  // 把编辑框内的数据拷贝到列表中
  //$("#InvoiveEditDataTable .edit_row td").each(function(i){
  $("#InvLineEditTable .edit_row td").each(function(i){
    var EditColName = $(this).attr("COL_NAME");
    if(EditColName!=undefined){
      var EditCellVal = GetTableCellValue($(this));
      var rowCellObj = $("#"+current_row_id+" td[COL_NAME='"+EditColName+"']");
      if(rowCellObj.attr("COL_NAME")!=undefined ){
        // 如果行列表中也有对应的列时，更新数据
        SetTableCellValue(rowCellObj, EditCellVal, 'html');
      }
    }
  });

	/*if (RecordType=="Charge" && lv3_current_row_id !=""){
		$("#DataTableLevel3 tr[id='"+lv3_current_row_id+"']").click();
	} else if (RecordType=="CN" && lv3a_current_row_id !="") {
		$("#DataTableLevel3a tr[id='"+lv3a_current_row_id+"']").click();
	}*/
}

function CalculateDateQuantity(){
	var PeriodFrom_year = document.getElementById("PeriodFrom_year").value;
	var PeriodFrom_month = document.getElementById("PeriodFrom_month").value;
	var PeriodFrom_day = document.getElementById("PeriodFrom_day").value;
	
	var PeriodTo_year = document.getElementById("PeriodTo_year").value;
	var PeriodTo_month = document.getElementById("PeriodTo_month").value;
	var PeriodTo_day = document.getElementById("PeriodTo_day").value;
	
	if (PeriodFrom_year !='' && PeriodTo_year !=''){	

		var noofmonth = CalculateQuantityByPeriod(PeriodFrom_year,PeriodFrom_month,PeriodFrom_day,PeriodTo_year,PeriodTo_month,PeriodTo_day);
		
		if(noofmonth){
			var ChargeQtyObject = $("#InvoiveEditDataTable .edit_row td[COL_NAME='ChargeQty'] INPUT");
			ChargeQtyObject.val(noofmonth);
		}
		
	}
}

function CalculateQuantityByPeriod(PeriodFrom_year,PeriodFrom_month,PeriodFrom_day,PeriodTo_year,PeriodTo_month,PeriodTo_day){
	
	startdate=new Date();
	enddate=new Date();
	startdate.setFullYear(PeriodFrom_year,PeriodFrom_month-1,PeriodFrom_day);

	enddate.setFullYear(PeriodTo_year,PeriodTo_month-1,PeriodTo_day);
	//enddate.setHours(23,59,59,0);
	//var adjenddate = new Date();
	//adjenddate.setTime(enddate.getTime() + 1);
	//adjenddate.setTime(enddate.getTime());
	//alert(adjenddate);
	st=startdate.valueOf();
	en=enddate.valueOf();
	//en=adjenddate.valueOf();
	
	if (en>=st){
		
		var yeardiff = PeriodTo_year-PeriodFrom_year;
		var monthdiff = PeriodTo_month-PeriodFrom_month;
		var daydiff = PeriodTo_day - PeriodFrom_day+1;
		var noofday = 32 - new Date(PeriodTo_year, PeriodTo_month-1, 32).getDate();	
		
		if (monthdiff<0){
			yeardiff = yeardiff -1;
			monthdiff = monthdiff +12;
		}
		
		if (daydiff <0){
			monthdiff = monthdiff -1;
			daydiff = daydiff + noofday;
		}
		
		//var noofday = 32 - new Date(PeriodTo_year, PeriodTo_month-1, 32).getDate();	
		var noofmonth = (monthdiff+yeardiff*12+daydiff/noofday).myToFixed(4);
		
		return noofmonth;
	}
}
/*
function changeTaxFlagAction() {	
	if ($("#TaxFlag").attr('checked')){
		var ParentDataId = $("#DataTableLevel2").attr("current_dataid");
		var trhtml = $("#DataTableLevel3 tr[parentdataid='"+ParentDataId+"']").html();
		if (trhtml==null || trhtml==""){
			$(".LineStatusButtom[button='SearchCostItem']").css("display", "none");
			$(".LineStatusButtom[button='AddCostItem']").css("display", "none");
			//LoadTaxFlagCostItemInfo();			
			var PaAmount=formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT").val());
			var PaymentAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']");
			var oldPaymentAmount = PaymentAmountObj.html();
			PaymentAmountObj.html(PaAmount);
			CalculateLeavel2PaymentAmountUSD();
			//CalculateLeavel2PaymentAmount();  
			CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
		} else {
			$("#TaxFlag").attr('checked',false);
			showModeDialog("Please remove all cost item of selected invoice line as tax flag is ticked. Please tick tax flag again after removed");			
		}
	} else {
		//$("#DataTableLevel3 tr[taxflag='true']").remove();
		$(".LineStatusButtom[button='SearchCostItem']").css("display", "inline");
		$(".LineStatusButtom[button='AddCostItem']").css("display", "inline");
		//CalculateLeavel2PaymentAmount();
		var PaymentAmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='PaymentAmount']");
		var oldPaymentAmount = PaymentAmountObj.html();
		PaymentAmountObj.html('0');
		CalculateLeavel2PaymentAmountUSD();
		CalculateInvoiceLineTotalAmount(oldPaymentAmount,"PaymentAmount");
	}
}
*/
function formatPONum(obj){
	var PONum = obj.value;
	var readonly = $(obj).attr("readonly");
	if(PONum!="" && !readonly){
		var CoCode = document.getElementById('CoCode').value;
		if (CoCode!=""){
			PONumLen = PONum.length;
			PONum = PONum.substring(PONumLen-7);
			PONum = PONum.replace(/([^0-9])/g,"");
			PONum = str_pad(PONum,7,"0","STR_PAD_LEFT")
			var formatedPONum ="PO"+CoCode+PONum;
			$(obj).val(formatedPONum);
		}
	}
}

function checkRecordType(RecordType){
	var foundRecordType = false;
	
	if (RecordType == "Charge"){
		$("#DataTableLevel2 tr").each(function(i){
			var ChargedAmount = formatNumber($(this).find("td[COL_NAME='InvAmount'] div").html());
			if (ChargedAmount>=0){
				foundRecordType = true;
				return false;
			}
		});
	}else if (RecordType == "CN"){
		$("#DataTableLevel2 tr").each(function(i){
			var ChargedAmount = formatNumber($(this).find("td[COL_NAME='InvAmount'] div").html());
			if (ChargedAmount<0){
				foundRecordType = true;
				return false;
			}
		});
	}
	
	return foundRecordType;

}

function checkChargedAmount(obj){
	//var Amount = parseFloat(obj.value);
	var Amount = formatNumber(obj.value);
	var current_row_id = $("#DataTableLevel2").attr("current_row_id");
	//var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"'] td[COL_NAME='RecordType'] div").html();
	var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"']").attr("recordtype");
	
	if ((Amount<0 || isNaN(Amount) )&& RecordType=="Charge"){
		showModeDialog("Charge amount cannot be less than 0.");
		var oldvalue = $(obj).attr("oldvalue");
		$(obj).val(oldvalue);
	} else if  ( (Amount>=0 || isNaN(Amount) ) && RecordType=="CN"){
		showModeDialog("Charge amount cannot be larger than 0.");
		var oldvalue = $(obj).attr("oldvalue");
		$(obj).val(oldvalue);
	}
}

function setCurrentInvoiceLine(){
	var current_row_id = $("#DataTableLevel2").attr("current_row_id");
	var CurrentInvoiceLine = $("#DataTableLevel2 tr[id='"+current_row_id+"']").attr("dataindex");
	$('#CurrentInvoiceLine').val(CurrentInvoiceLine);
}

function OnHoldItemCount(obj){
	var ObjStep = $(obj).attr("seq");
	var OnHoldItem = 0;
	$("#DataTableLevel2 tr[status='On-hold'][currentstep='"+ObjStep+"']").each(function(i){
		OnHoldItem = OnHoldItem +1;
	});
	return OnHoldItem;
}

function LockLv3Input(sublv){
	if(sublv=="3"){
		var QuantityCol = "PaQuantity";
		var AmountCol = "PaAmount";
	} else if (sublv=="3a"){
		var QuantityCol = "CrQuantity";
		var AmountCol = "CrAmount";
	}
	var current_row_id = $("#DataTableLevel"+sublv+"").attr("current_row_id");
	var QuantityInputObj = $("#DataTableLevel"+sublv+" tr[id='"+current_row_id+"'] td[COL_NAME='"+QuantityCol+"'] DIV INPUT");
	var AmountInputObj = $("#DataTableLevel"+sublv+" tr[id='"+current_row_id+"'] td[COL_NAME='"+AmountCol+"'] DIV INPUT");
	QuantityInputObj.removeAttr("onblur");
	QuantityInputObj.removeAttr("onfocus");
	setObjectReadonly(QuantityInputObj);
	AmountInputObj.removeAttr("onblur");
	AmountInputObj.removeAttr("onfocus");
	setObjectReadonly(AmountInputObj);
}

function SignedCoChanged() {
	var SignedCo = $("#SignedCo").val();
	var InvDataID = $("#InvDataID").val();
	if(SignedCo=='' || SignedCo=='0'){
		return;
	}
	var dataParam = 'a=SignedCoChanged&SignedCo='+SignedCo+'&InvDataID='+InvDataID;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: true,
		data: dataParam,
		success: backSignedCoChanged
	});

}

function backSignedCoChanged(dataStr){
	eval('var backServerData = '+dataStr+';');
	var defaultGLCode = backServerData.defaultGLCode;
	var defaultISPP = backServerData.defaultISPP;
	var defaultISVP = backServerData.defaultISVP;
	
	//alert(defaultGLCode);
	//alert(defaultISPP);
	//alert(defaultISVP);
	
	document.getElementById('defaultGLCode').value = defaultGLCode;
	
	var ISPPobj = $("#Verified_10");	
	var ISVPobj = $("#Verified_11");
	
	var ISPP = ISPPobj.val();
	var ISVP = ISVPobj.val();
	var ISPPChanged = false;
	var ISVPChanged = false;
	
	if (defaultISPP!="" && ISPP!=defaultISPP){
		ISPPobj.val(defaultISPP);
		ISPPChanged = true;
	}
	
	if (defaultISVP!="" && ISVP!=defaultISVP){
		ISVPobj.val(defaultISVP);
		ISVPChanged = true;
	}
	
	var msg = "";
	if(ISPPChanged && ISVPChanged){
		msg += "payment processor & voucher processor";
	} else if (ISPPChanged){
		msg += "payment processor";
	} else if (ISVPChanged){
		msg += "voucher processor";
	}	
	
	if (msg!=""){
		showModeDialog("Default "+msg+" has been changed as signed company changed.");
	}
}

function setDefaultGLCode(obj) {
	var GLCodeObj = $("#InvoiveEditDataTable td[col_name='GLCode'] INPUT");
	if(GLCodeObj.val() ==""){
		var defaultGLCode = $("#defaultGLCode").val();
		GLCodeObj.val(defaultGLCode);
	}
}

function VendorCodeChanged() {
	var VendorCode = $("#VendorCode").val();
	if(VendorCode==''){
		return;
	}
	var dataParam = 'a=VendorCodeChanged&VendorCode='+VendorCode;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: true,
		data: dataParam,
		success: backVendorCodeChanged
	});

}

function backVendorCodeChanged(dataStr){
	eval('var backServerData = '+dataStr+';');
	var defaultISV = backServerData.defaultISV;
	var VIPVendor = backServerData.VIPVendor;
	//alert(VIPVendor);
	if(VIPVendor =="1"){
		document.getElementById("VIPVendorTag").innerHTML = "<font color='red'><b>[VIP]</b></font> ";
	} else {
		document.getElementById("VIPVendorTag").innerHTML = "";
	}
	var ISVobj = $("#Verified_4");		
	var ISV = ISVobj.val();

	if (ISV!=defaultISV){
		ISVobj.val(defaultISV);
		showModeDialog("Default functional verifier has been changed as signed company changed.");
	}

}
/*
function getTaxCeiling() {
	var SignedCo = $("#SignedCo").val();
	var VendorCode = $("#VendorCode").val();
	var TaxRate = 0;
	if(SignedCo=='' || VendorCode==''){
		return;
	}
	var dataParam = 'a=getTaxCeiling&SignedCo='+SignedCo+'&VendorCode='+VendorCode;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: false,
		data: dataParam,
		success: function(serverData) {
			eval('var backServerData = '+serverData+';');			
			TaxRate = parseFloat(backServerData.TaxRate);
		}
	});
	return TaxRate;
}
*/
function lockNoRecevingRecords(){
	var parentid = [];
	var tempparentid;
	$("#DataTableLevel4 tr, #DataTableLevel4a tr").each(function(i){
		parentid1 = $(this).attr("parentid");
		if(tempparentid!=parentid1){
			parentid.push(parentid1);
			tempparentid=parentid1;
		}		
	});
	
	//parentid = jQuery.unique(parentid);
	//alert(parentid);
	
	$("#DataTableLevel3 tr").each(function(i){
		RowID = $(this).attr("id");
		//alert(jQuery.inArray(RowID, parentid));
		if (jQuery.inArray(RowID, parentid) =='-1'){
			var ReadOnlyObj = $(this).find("td[COL_NAME$='Quantity'] INPUT, td[COL_NAME$='Amount'] INPUT");
		    setObjectReadonly(ReadOnlyObj);
			ReadOnlyObj.removeAttr("onblur");
			ReadOnlyObj.removeAttr("onfocus");
		}
	});
	
	$("#DataTableLevel3a tr").each(function(i){
		RowID = $(this).attr("id");
		OriginalInvLineID = $(this).find("td[COL_NAME='OriginalInvLineID'] div").html();
		//alert(jQuery.inArray(RowID, parentid));
		if (jQuery.inArray(RowID, parentid) =='-1' && OriginalInvLineID==""){
			var ReadOnlyObj = $(this).find("td[COL_NAME$='Quantity'] INPUT, td[COL_NAME$='Amount'] INPUT");
		    setObjectReadonly(ReadOnlyObj);
			ReadOnlyObj.removeAttr("onblur");
			ReadOnlyObj.removeAttr("onfocus");
		}
	});
	
	
}

function CopyInvoiceLine(){
	//var row_data_Id = $("#DataTableLevel2").attr("current_dataid");
	var rowId = $("#DataTableLevel2").attr("current_row_id");
	var ID = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("dataid");
	var CurrentStep = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("currentStep");
	var Status = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("status");
	var InvoiceID = $("#InvDataID").val();
	var rowDataStr = "[{\"ID\":\"\"";
	rowDataStr += ",\"InvoiceID\":\""+InvoiceID+"\"";
	//rowDataStr += ",\"CurrentStep\":\"1\"";
	rowDataStr += ",\"Status\":\"\"";
	//rowDataStr += ",\"LineStatus\":\"Saved\"";
	
    $("#DataTableLevel2 tr[id='"+rowId+"']").children().each( function(i){
      var colName = $(this).attr("COL_NAME");
	  if(colName != "LineStatus" && colName != "PRRequester" && colName != "PRID" && colName!="PaymentAmount" && colName!="PaymentAmountUSD" && colName!="ItemCreateUser" && colName!="ItemCreateDate" && colName!="ItemLastUpdUser" && colName!="ItemLastUpdDate"){
		  //var colType = $(this).attr("COL_TYPE");
		  var val = $(this).children(":first").html();
		  rowDataStr+=",\""+colName+"\":\""+escapeCharacter(val)+"\"";
	  }
    });
	rowDataStr+="}]";
	//alert(rowDataStr);
	AddInvoiceLine(eval(rowDataStr+"[0]"));
}

function checkGLAC(obj, v, a) { 
	//disableALLbtn(true);
	var SignedCo = $("#SignedCo").val();
	var d = loadJSONDoc('../../Lib/respone.php?p=GLAC&glac='+v+'&SignedCo='+SignedCo);
	var readdata = function (data) {
		gl_corr = data.correct;
		
		//set_wo_name(n,data.type);
		if (!data.correct && !a) {
			if (!a){
				showModeDialog('GL Account Code Not found!'); 
				$(obj).val("");
			}
		} else {
			$(obj).val(formatAccCode(v));
		}
		//disableALLbtn(false);
	};
	d.addCallback(readdata);
	d.addErrback(function (data) { 
		showModeDialog('a'+data);
	});
}

function formatAccCode(code) {
	if (code) {
		code = code.replace(/-/g, '');
		
////		var seg1, seg2, seg3, seg4;
////		seg1 = code.substr(0, 5);
////		seg2 = code.substr(5, 4);
////		seg3 = code.substr(9, 4);
////		seg4 = code.substr(13);
		
////		code = seg1+'-'+seg2+'-'+seg3+'-'+seg4;
	}
	return code;
}

function InvoiceLineOnClick(obj,subLv){
	var previousRowID = $("#DataTableLevel2").attr("current_row_id");
	var previousRowStep = parseInt($("#"+previousRowID).attr("currentstep"));
	var previousRecordType = $("#"+previousRowID).attr("recordtype");
	var previousPRID = $("#"+previousRowID).attr("prid");
	CheckDataChanged(obj,previousRowID);
    SelectContentRow(obj,subLv);	
    SelectCostItemRow(subLv);
    SelectReceivingRow(subLv);
    SelectEventLogRow(obj);
    SelectStatusButton(obj);	
    LockupAndUnlockData(previousRowStep,previousPRID);	
	SelectRecordType(obj,previousRecordType);
}

function addNextAction(action, parm, ObjStep){
	var formObj = $("#PaymentDataForm");
	var NextAction = "<input type=\"hidden\" name=\"nextaction\" value=\""+action+"\" />";
	NextAction += "<input type=\"hidden\" name=\"nextaction_parm\" value=\""+parm+"\" />";
	if(ObjStep!=undefined){
		NextAction += "<input type=\"hidden\" name=\"nextaction_objstep\" value=\""+ObjStep+"\" />";
	}
	formObj.append( $(NextAction) );
}

function getPaymentAmount(){
	var PaymentAmount = formatNumber($("#InvLineEditTable tr td[COL_NAME='PaymentAmount']").html());
	if (PaymentAmount==''){
		PaymentAmount = 0;
	}
	return PaymentAmount;
}

function SetCurrentValueToAttribute(obj){
	Value = $(obj).val();
	$(obj).attr("oldvalue2", Value);
}

function checkCurrency(obj){
	var Currency = $("#Currency").val();
	if(Currency=="") {
		showModeDialog("Please select Currency");
	}
}

function findDecimals(){
  var Currency = $("#Currency").val();
  if(Currency == "JPY" || Currency == "KRW"){
	return 0;
  } else {
	return 2;
  }
}

function findDecimalsByCurrency(Currency){
  if(Currency == "JPY" || Currency == "KRW"){
	return 0;
  } else {
	return 2;
  }
}

function checkInvoiceAmount(){
  var InvoiceAmount = formatNumber($("#InvoiceAmount").val());
  var decimals = findDecimals();

  if(!checkDecimals(InvoiceAmount, decimals)){
	  showModeDialog("Invoiced amount must be in "+decimals+" decimal places.");
      return false;
  } else {
	  return true;
  }
}

function checkStatus() {
	var goforward = false;
	var InvoiceID = $("#InvDataID").val();
	var InvoiceStatus = $("#InvoiceStatusValue").val();
	
	if(InvoiceID!=""){
		var InvLineStatusData = JSON.stringify(InvLineStatusJsonData);
		var dataParam = 'a=checkStatus&InvoiceID='+InvoiceID+'&InvoiceStatus='+InvoiceStatus+'&InvLineStatus='+InvLineStatusData;
		$.ajax({
			type: 'POST',
			url: 'ajax_call.php',
			async: false,
			data: dataParam,
			success: function(serverData) {
				eval('var backServerData = '+serverData+';');
				var ErrorMsg = backServerData.ErrorMsg;

				if (ErrorMsg=="error"){
					showModeDialog("This IS had been updated by others. Action cancelled. Please exit and re-open again.");
				} else if(ErrorMsg=="false"){
					goforward = true;
				}			
			
			}
		});
	} else {
		goforward = true;	
	}
	
	return goforward;

}

function LineItemScroll(ItemNo){
	$("#ListContent_1").scrollTop(ItemNo*34-180);
}

Date.prototype.lastday = function() {
    var d = new Date(this.getFullYear(), this.getMonth() + 1, 0);
    return d.getDate();
};

                


function calItemTaxAmount(taxCode) {
    
        //alert("TaxCode :" + taxCode);
        
        //alert("TaxFlag: " + $('#InvoiveEditDataTable .edit_row td[COL_NAME=TaxFlag] SELECT').val() );
        
        var SignedCo = $("#SignedCo").val();
        
        //alert ("SignedCo : " + SignedCo);
    
	if(taxCode=='' || taxCode=='0' || $('#InvoiveEditDataTable .edit_row td[COL_NAME=TaxFlag] SELECT').val() == '1'){
            
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html("");
            //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='TaxAccount']").html(taxAccount);
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html("");
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='NonDeductAccount']").html("");        
            
            return;
	}
	var dataParam = 'a=getTaxRate&ItemTaxCode='+taxCode+"&SignedCo="+SignedCo;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: true,
		data: dataParam,
		success: updateItemTaxAmount
	});


}


function updateItemTaxAmount(dataStr) {
    
        eval('var backServerData = '+ dataStr + ';');
	var taxRate = backServerData.taxRate;
        var taxAccount = backServerData.taxAccount;
        var reverseTaxAccount = backServerData.reverseTaxAccount;
        var nonDeductAccount = backServerData.nonDeductAccount;
        var reverseRate = backServerData.reverseRate;
        var reverseTaxAmt = 0;
        var rTaxAmt = 0;
        var calclatedTaxAmt = 0;    
        //var diffTaxAmt = 0;
        var newTotalInvTaxAmt = 0;
        var decimals = findDecimals();
        
        //alert("taxRate: " + taxRate);
        
        var TaxFlag = $('#InvoiveEditDataTable .edit_row td[COL_NAME=TaxFlag] SELECT').val();
        
        
        if (TaxFlag == '1') {
            
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html("");
            //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='TaxAccount']").html(taxAccount);
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html("");
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='NonDeductAccount']").html("");        
            
            
            return;
        }
        
        
        
        
        var oldItemTaxAmt = formatNumber($("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html());
        var orgTotalInvTaxAmt = formatNumber($("#TotalInvTaxAmount").html());
        
        var AmountObj = $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='InvAmount'] INPUT");
        var Amount = formatNumber(AmountObj.val());
        
        if(isNaN(Amount)){
            AmountObj.val("0.0000");
        }
        
        AmountObj.val(formatCurrency(Amount));
        
        //alert("InvAmount: " + Amount);
    
        calclatedTaxAmt = Amount * parseFloat(taxRate);
        
        //alert("calclatedTaxAmt: " + calclatedTaxAmt);
        
        if (reverseTaxAccount != "") {
            
            rTaxAmt = calclatedTaxAmt * parseFloat(reverseRate);
            
            reverseTaxAmt = 0 - rTaxAmt;
        }
        
        if (calclatedTaxAmt == 0) {
            
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html("");
            //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='TaxAccount']").html(taxAccount);
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html("");
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='NonDeductAccount']").html("");        
        
        } else {
            
            //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html(formatCurrency(calclatedTaxAmt,decimals) + " (" + taxAccount + ")");
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ItemTaxAmt']").html(formatCurrency(calclatedTaxAmt,decimals));
            //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='TaxAccount']").html(taxAccount);

            if (reverseTaxAmt == 0) {
                $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html("");
            } else {
                //$("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html(formatCurrency(reverseTaxAmt,decimals) + " (" + reverseTaxAccount + ")");
                $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='ReverseTaxAmt']").html(formatCurrency(reverseTaxAmt,decimals));
            }
            
            
            $("#InvoiveEditDataTable tr[class='edit_row'] td[COL_NAME='NonDeductAccount']").html(nonDeductAccount);        
            
        }
        
        
        newTotalInvTaxAmt = orgTotalInvTaxAmt - formatNumber(oldItemTaxAmt) + formatNumber(calclatedTaxAmt) + formatNumber(reverseTaxAmt);
        $("#TotalInvTaxAmount").html(formatCurrency(newTotalInvTaxAmt,decimals));
        
        
}

function checkInvoiceTaxAmount(){
    
    //updateTotalChgTaxAmount();
    //updateTotalCalTaxAmount();
    
    //var callback = 'SetObjectToFocus()';
    var totalInvTaxAmt = formatNumber($("#TotalInvTaxAmount").html());
    var totalInvChgTaxAmt = formatNumber($("#TotalInvChgTaxAmount").html());
    //var ItemTaxCode = $('#InvoiveEditDataTable .edit_row td[COL_NAME=ItemTaxCode] SELECT').val();
    
    //alert("totalInvTaxAmt :" + totalInvTaxAmt);
    //alert("totalInvChgTaxAmt :" + totalInvChgTaxAmt);
    //alert("ItemTaxCode :" + ItemTaxCode);
    
    if (totalInvTaxAmt == totalInvChgTaxAmt) {
        return true;
    }
    
    
    if (totalInvTaxAmt > 0) {

        if (totalInvChgTaxAmt == 0 || totalInvChgTaxAmt == "") {
            
            //showModeConfirm("Missing Charged Tax item or Total Charged Tax Amount is not equal to Total Calcuated Tax Amount!", "moveForward()");
            if(confirm("Missing Charged Tax item or Total Charged Tax Amount is not equal to Total Calcuated Tax Amount! Press [OK] to submit or press [Cancel] to return.")) {
                return true;
            } else {
                return false;
            }
            
            
        } else if (totalInvTaxAmt != totalInvChgTaxAmt) {
            //showModeConfirm("Total Charged Tax Amount is not equal to Total Calcuated Tax Amount!", "moveForward()");
            if(confirm("Total Charged Tax Amount is not equal to Total Calcuated Tax Amount! Press [OK] to submit or press [Cancel] to return.")) {
                return true;
            } else {
                return false;
            }

/*        } else {
            
            return true;
*/            
        }
    } else {
  
        return true;
        
    }
}

function upTotalChgTaxAmount(oldAmount,newAmount){
    
    var newInvChgTotalAmount = 0;
    var decimals = findDecimals();
    
    var TaxFlag = $('#InvoiveEditDataTable .edit_row td[COL_NAME=TaxFlag] SELECT').val();
    var orgTotalInvChgTaxAmount = formatNumber($("#TotalInvChgTaxAmount").html());
    
    //alert("TaxFlag :" + TaxFlag);
    //alert("oldAmount :" + oldAmount);
    //alert("newAmount :" + newAmount);
    //alert("orgTotalInvChgTaxAmount : "+ orgTotalInvChgTaxAmount);

    if (TaxFlag == "1") {
    
        newInvChgTotalAmount = orgTotalInvChgTaxAmount-formatNumber(oldAmount)+formatNumber(newAmount);  
        
        $("#TotalInvChgTaxAmount").html(formatCurrency(newInvChgTotalAmount,decimals));
    
    }
    
}


function updateTaxCodeList(invAmount,signedCo,selectedTaxCode) {

    var chargeType;
    var taxCodeOptionHTML = '';
    var taxCodeList = new Array();
    var i;
    
    invAmount = formatNumber(invAmount);

    if (invAmount < 0) {
        chargeType = 'CreditNote';
    } else {
        chargeType = 'Charge';
    }

    //alert("Change Tax Code List !!" + invAmount + " " + signedCo + " " + chargeType);
    
    //alert("selectedTaxCode : " + selectedTaxCode);
    //jm taxcode option
    taxCodeOptionHTML = '<select id="ITCList" onFocus=SetOldValueToAttribute(this) onChange=calItemTaxAmount(this.value);><option value=""></option>';
    
    
    var dataParam = 'a=getTaxCodeListRT&ChargeType='+chargeType+"&SignedCo="+signedCo;
    $.ajax({
            type: 'POST',
            url: 'ajax_call.php',
            async: true,
            data: dataParam,
            success: function(serverData) {
			eval('var backServerData = '+serverData+';');
			
			taxCodeList = backServerData.taxCodeListData;
                        
                        for(i=0;i<taxCodeList.length;i++) {
                            
                            var taxCodeListVal = taxCodeList[i].TaxCodeVal;
                            var taxCodeListDesc= taxCodeList[i].TaxCodeDesc;                            
                            
                            
                            
                            if (selectedTaxCode === taxCodeListVal) {
                                //alert("taxCodeListVal :" + taxCodeListVal);
                                taxCodeOptionHTML += '<option value="' +  taxCodeListVal + '" title="' +  taxCodeListDesc + '" selected>' + taxCodeListVal + ' - ' +  taxCodeListDesc + '</option>';
                            } else {
                                taxCodeOptionHTML += '<option value="' +  taxCodeListVal + '" title="' +  taxCodeListDesc + '">' + taxCodeListVal + ' - ' +  taxCodeListDesc + '</option>';
                            }
                        }
                        
                        taxCodeOptionHTML += '</select>';

                        $("#ItemTaxCode").html(taxCodeOptionHTML);
                        
                        
                        
                    }
    });
    
    
    
    
    
    
}


/*
function updateTotalChgTaxAmount() {
    
        //alert("TaxCode :" + taxCode);
        var InvoiceID = $("#InvDataID").val();
    
	var dataParam = 'a=getTotalInvChgTaxAmount&InvoiceID='+InvoiceID;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: true,
		data: dataParam,
		success: updateTotalInvChgTaxAmount
	});


}


function updateTotalInvChgTaxAmount(dataStr) {
        eval('var backServerData = '+ dataStr + ';');
	var TotalChgTaxAmount = parseFloat(backServerData.TotalChgTaxAmount);
        
        var decimals = findDecimals();

        alert("TotalChgTaxAmount:" + TotalChgTaxAmount);

        $("#TotalInvChgTaxAmount").html(formatCurrency(TotalChgTaxAmount,decimals));

}

function updateTotalCalTaxAmount() {
    
        //alert("TaxCode :" + taxCode);
        var InvoiceID = $("#InvDataID").val();
    
	var dataParam = 'a=getTotalInvCalTaxAmount&InvoiceID='+InvoiceID;
	$.ajax({
		type: 'POST',
		url: 'ajax_call.php',
		async: true,
		data: dataParam,
		success: updateTotalInvCalTaxAmount
	});


}


function updateTotalInvCalTaxAmount(dataStr) {
        eval('var backServerData = '+ dataStr + ';');
	var TotalCalTaxAmount = parseFloat(backServerData.TotalCalTaxAmount);

        var decimals = findDecimals();

        alert("TotalCalTaxAmount:" + TotalCalTaxAmount);

        $("#TotalInvTaxAmount").html(formatCurrency(TotalCalTaxAmount,decimals));

}
*/




/*
  事件处理程序
  if(window.event){
    obj = event.srcElement;
  }else {
    var evt = arguments.callee.caller.arguments[0];
    obj = evt.target;
  }
*/
 
function CalculateTotalChargedAmount(minAmount, showDialog, OldAmount = "0", NewAmount = "0"){
  if (showDialog) {
    showModeDialog("Payment Approver has been changed as charged amount changed.");
    $("#Verified_7").val("");
  }
  var LineTotalAmount = 0;
  $("#DataTableLevel2 tr").each(function(i){
    var Amount = parseFloat($(this).find("td[COL_NAME='InvAmount'] div").html().replaceAll(',',''));
	if (Amount > 0)
      LineTotalAmount += Amount;
  });
  if (!OldAmount || OldAmount == "")
    OldAmount = "0";
  oldFloatAmount = parseFloat(OldAmount.replaceAll(',',''));
  if (oldFloatAmount > 0)
    LineTotalAmount = LineTotalAmount - oldFloatAmount
  newFloatAmount = parseFloat(NewAmount.replaceAll(',',''));
  if (newFloatAmount > 0)
    LineTotalAmount = LineTotalAmount + newFloatAmount;
  var Currency = $("#Currency").val();
  var Exchange  = eval("CurExchangeData."+Currency);
  var TotalChargedAmountUSD = parseFloat(LineTotalAmount*Exchange);
  TotalChargedAmountUSDStr = formatCurrency(TotalChargedAmountUSD,2);
  $("#TotalChargedAmountUSD").html(TotalChargedAmountUSDStr);
  if(TotalChargedAmountUSD < minAmount)
    setObjectReadonly($("#InvHdrEditTable SELECT[id='Verified_7']"));
  else
    clearObjectReadonly($("#InvHdrEditTable SELECT[id='Verified_7']"));
  updateApproverDropdown(TotalChargedAmountUSD);
}

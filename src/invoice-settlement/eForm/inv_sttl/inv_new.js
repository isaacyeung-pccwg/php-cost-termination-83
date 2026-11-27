//Form Validation

function checkForm(){
  if(check() == false){
    return false;
  } else if(checkInvAmount() == false){
	return false;
  } else if(checkInvNumDup() == false){
	return false;
  } else if(checkInvNum() == false){
	//alert("checkInvNum false");
	return false;
  } else {
	//alert("form submit");
	removeHiddenFirst();
	var formObj = $("#NewInvtDataForm");
    formObj.submit();
  }

  /*if(checkInvNum() == false){
	alert("checkInvNum false");
	return false;
  } else {
	alert("form submit");
	//var formObj = $("#NewInvtDataForm");
    //formObj.submit();
  }*/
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

function hasSingleQuote(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
    if($(this).val().indexOf("'") >= 0)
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

function ReceiveDateCompareisVaild(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
    //var DateYearID = $(this).attr('id');
	//var DateMonthID = $(this).next().attr('id');
	//var DateDayID = $(this).next().next().attr('id');
	
	var DateYearID = $(this).val();
	var DateMonthID = $(this).next().val()-1;
	var DateDayID = $(this).next().next().val();
	
	//var myDate = getDateObj(DateYearID, DateMonthID, DateDayID);
	var myDate = new Date(DateYearID, DateMonthID, DateDayID);
	var today = ServerDate;

	if (myDate>today)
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

function InvoiceDateCompareisVaild(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
	var DateYearID = $(this).val();
	var DateMonthID = $(this).next().val()-1;
	var DateDayID = $(this).next().next().val();
	
	var today = ServerDate;
	var myDate = new Date(DateYearID, DateMonthID, DateDayID);
	
	if (myDate>=today)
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

function PaymentDueDateCompareisVaild(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
	var DateYearID = $(this).val();
	var DateMonthID = $(this).next().val()-1;
	var DateDayID = $(this).next().next().val();
	var PaymentDueDate = new Date(DateYearID, DateMonthID, DateDayID);
	
	var InvoiceDateYearID = $(this).parent().prev().find("select[id$='_year']").val();
	var InvoiceDateMonthID = $(this).parent().prev().find("select[id$='_month']").val()-1;
	var InvoiceDateDayID = $(this).parent().prev().find("select[id$='_day']").val();
	var InvoiceDate = new Date(InvoiceDateYearID, InvoiceDateMonthID, InvoiceDateDayID);
	
	if (PaymentDueDate<=InvoiceDate)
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
  $("#maindata tr[class!='hiddenFirst'] td").each(function()
  {
    if(isVaild(this,"select[name='signedco[]']","Charge To Company missing!") == false)
    {
      status=1;
      return false;
    }

    if(isVaild(this,"input[name='vendorcode[]']","Vendor missing !") == false)
    {
      status=1;
      return false;
    }    

    if(isVaild(this,"input[name='invoicenumber[]']","Invoice Number missing!") == false)
    {
      status=1;
      return false;
    }

    if(hasSingleQuote(this,"input[name='invoicenumber[]']","Invoice Number not allow single quote!") == false)
    {
      status=1;
      return false;
    }

    if(isVaild(this,"select[name^='ReceiveDate']","Receive Date missing!") == false)
    {
      status=1;
      return false;
    }/*else{
		var ReceiveDateYearID = $(this).attr('id');
		alert(ReceiveDateYearID);
		/*var myDate = getDateObj('ReceiveDate_year', 'ReceiveDate_month', 'ReceiveDate_day');
		var today = new Date();
		if (myDate>today)
		  {
			showModeDialog("Invoice receive date should not be set after today.");
			status=1;
			return false;
		  }
		  
	}*/
	
	if(ReceiveDateCompareisVaild(this,"select[name^='ReceiveDate'][name$='year']","Receive Date should not be set after today.") == false)
    {
      status=1;
      return false;
    }

    if(isVaild(this,"select[name^='InvoiceDate']","Invoice Date missing!") == false)
    {
      status=1;
      return false;
    }/*else{
		var myDate = getDateObj('InvoiceDate_year', 'InvoiceDate_month', 'InvoiceDate_day');
		var today = new Date();
		if (myDate>=today)
		  {
			showModeDialog("Invoice date should not be set after/on today.");
			status=1;
			return false;
		  }
	}*/
	
	if(InvoiceDateCompareisVaild(this,"select[name^='InvoiceDate'][name$='year']","Invoice date should not be set after/on today.") == false)
    {
      status=1;
      return false;
    }
/*
    if(isVaild(this,"input[name='pay_term[]']","Payment Term missing!") == false)
    {
      status=1;
      return false;
    }
*/
    if(isVaild(this,"select[name^='PaymentDueDate']","Payment Due Date missing!") == false)
    {
      status=1;
      return false;
    }/*else{		
		var InvoiceDate = getDateObj('InvoiceDate_year', 'InvoiceDate_month', 'InvoiceDate_day');
		var PaymentDueDate = getDateObj('PaymentDueDate_year', 'PaymentDueDate_month', 'PaymentDueDate_day');
		if (PaymentDueDate<InvoiceDate)
		  {
			showModeDialog("Payment Due Date should not be set before Invoice Date.");
			status=1;
			return false;
		  }
	}*/
	
	if(PaymentDueDateCompareisVaild(this,"select[name^='PaymentDueDate'][name$='year']","Payment Due Date should not be set before Invoice Date.") == false)
    {
      status=1;
      return false;
    }

    if(isVaild(this,"select[name='currency[]']","Currency missing!") == false)
    {
      status=1;
      return false;
    }

    if(isVaild(this,"input[name='total_amount[]']","Invoice amount missing!") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"input[name='attachment[]']","Attachment missing!") == false)
    {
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

function appendItem(destElement,elementId)
{
  //客户输入要添加的行数
  var len = parseInt($("#items").val());

  //隐藏的Hidden值
  var tmp = parseInt($("#order").val());

  var className = $("#NewInv1").attr("className");
  if(className =="hiddenFirst")
  {
    $("#NewInv1").attr("className","displayFirst");

    for(var i=0;i<len-1;i++)
    {
      addNewINV(destElement,elementId,i+2);
    }
    return;
  }else if(len ==1 )
  {
    tmp = tmp+1;
    addNewINV(destElement,elementId,tmp);
  }
  else
  {
    tmp = tmp+1;
    len = len+tmp;
    for(tmp;tmp<len;tmp++)
    {
      addNewINV(destElement,elementId,tmp);
    }
  }  
}

function addNewINV(destElement,elementId,order)
{  
  $("#order").val(order);
  
  var sHtml = getHtmlById(elementId,order);
  $("#"+destElement).append(sHtml);
  buildUploadControl(destElement);
}

function buildUploadControl(e)
{
  var tbContainer = $("#"+e);
  var TDUpload = tbContainer.find("td:last").prev();

  var len =  $("#"+e+" tr").length;
  var UploadString ="<input type='hidden' name='attachment[]' >";
  UploadString+="<div id='btnFileName_"+len+"'></div>";
  UploadString+="<span id='btnObject_"+len+"'><span id='btnButton_"+len+"'></span></span>";
  UploadString+="<div id='btnProgress_"+len+"'></div><div id='btnCancel_"+len+"'></div>";
  TDUpload.html(UploadString);
//  FlashUploadFile(len,"btn");
}





var initRow=1;

//得到要复制的行的HTML代码 Add One Item
function getHtmlById(elementId,orderid)
{
  var sHTML = $("#"+elementId).html();


  var d = new Date();
  var tmpid = d.getHours()+""+d.getMinutes()+""+d.getSeconds()+""+d.getMilliseconds();
  sHTML = sHTML.replace(/ReceiveDate/g,"ReceiveDate_"+tmpid);
  sHTML = sHTML.replace(/InvoiceDate/g,"InvoiceDate_"+tmpid);
  sHTML = sHTML.replace(/PaymentDueDate/g,"PaymentDueDate_"+tmpid);
  

  initRow++;

  //Remove Button Setting visible
  var newRemoveId = "buttonRemove"+initRow;
  sHTML = sHTML.replace(/buttonRemove1/g,newRemoveId);
  
  var newVendorValueId = "vendorvalue"+initRow;
  sHTML = sHTML.replace(/vendorvalue1/g,newVendorValueId);

  var newVendorCodeId = "vendorcode"+initRow;
  sHTML = sHTML.replace(/vendorcode1/g,newVendorCodeId);
  
  var newOtherSignedCo = "othersignedco"+initRow;
  sHTML = sHTML.replace(/othersignedco1/g,newOtherSignedCo);
  
  var newNormalizedInvoiceNum = "NormalizedInvoiceNum"+initRow;
  sHTML = sHTML.replace(/NormalizedInvoiceNum1/g,newNormalizedInvoiceNum);

  //列序号
  var src = /<td class=Bold>1[^<>]+<\/td>/gi;//<td class="Bold">1.
  var des = "<td class=\"Bold\">"+orderid+".</td>";  
  sHTML = sHTML.replace(src,des);  
  sHTML="<tr>"+sHTML+"</tr>";


  return sHTML;
}


//货币改变的时候,USD跟着改变
function currency_change(e)
{
  var currency = $(e).val();
  currency = eval("currencyList."+currency);
  var amount =  $(e).parent().next().find("input").val();

  var AmountUSD =currency*amount;  

  AmountUSD = formatCurrency(AmountUSD,2);
  $(e).parent().next().next().children().text(AmountUSD);
}
  
//删除一行 Delete Button
function removeElement(element)
{
  //sHTML = sHTML.replace(/hiddenRemove/g,"displayRemove");
  var currentRow = $(element).parent().parent().attr("id");
  if(currentRow =="NewInv1")
  {
    $("#"+currentRow).attr("className","hiddenFirst");
	//var i = 2;
  }
  else
  {
    var i=element.parentNode.parentNode.rowIndex;
	document.getElementById("maindata").deleteRow(i);
	//$(element).parent().parent().remove();
	//$("#"+currentRow).remove();
	//alert("removed");
  }

  var trCollection = $("#maindata tr[class!='hiddenFirst']");
  trCollection.each(function(i){
    if(i>1)
    {
      //$(this).children("td:first").html(i-1);
	  $(this).children("td[class='Bold']").html(i-1);
    }
  });

  tmpOrder = parseInt(trCollection.length)-2;
  $("#order").val(tmpOrder);
  setTableWidth();
}

function setTableWidth()
{
  var w = $("#maindata").attr("offsetWidth");
  $("#tableSave").attr("width",w);
}

//USD计算表示
function calculateAmount(element)
{
  var strVal = formatNumber($(element).val());

  
  var currency = $(element).parent().prev().children().val();//attr("tagName")
  if(currency =='')
  {
    return ;
  }
  currency = eval("currencyList."+currency);

    
  var AmountUSD =currency*strVal;
   
  var AmountUSD = formatCurrency(AmountUSD,2);
  $(element).parent().next().children().text(AmountUSD);
  $(element).val(formatCurrency(strVal))
}














//------------------------过期函数----------------------------------------------------------------------------
//计算日期加天数
function calcPlusDay(e)
{
  var strVal = $(e).val();

  //得到InvoiceDate元素的ID
  var strId = $(e).parent().prev().find("select").attr("id");
  var nIndex = strId.lastIndexOf("_");
  strId = strId.substring(0,nIndex);

  var strDateVal = getDataInputValue(strId);
  var d = Date_Ex(strDateVal);
  var newDateVal = DateAdd("d",strVal,d).Format("yyyy-MM-dd");//toLocaleDateString());

  //得到Payment Due Date元素的ID
  var PDDId = $(e).parent().next().find("select").attr("id");
  nIndex = PDDId.lastIndexOf("_");
  PDDId = PDDId.substring(0,nIndex);

  setDataInputValue(PDDId,newDateVal);
}


function Date_Change()
{
  var objEvent = window.event || arguments.callee.caller.arguments[0];
  var srcElement = objEvent.srcElement;
  if (!srcElement)
  {
    srcElement = objEvent.target;
  }

  var strId = $(srcElement).attr("id");
  var nIndex = strId.lastIndexOf("_");
  strId = strId.substring(0,nIndex);
  var strDateVal = getDataInputValue(strId);


  var term = $(srcElement).parent().next().children().val();

  var PaymentDueDateId = $(srcElement).parent().next().next().find("select").attr("id");
  nIndex = PaymentDueDateId.lastIndexOf("_");
  PaymentDueDateId = PaymentDueDateId.substring(0,nIndex);


  var d = Date_Ex(strDateVal);

  var newDateVal = DateAdd("d",term,d).Format("yyyy-MM-dd");

  setDataInputValue(PaymentDueDateId,newDateVal);
}

function toggleOtherChargeCompany(val,id) {
	//var tmp = parseInt($("#order").val());
	//var tmp = parseInt($("#order").val());
	//var tmp = 
	var o = document.getElementById('othersignedco'+id);
	//var signedcoid = $(this).attr('id');
	//var o = document.getElementById("other"+signedcoid);
	(val == '0')? o.style.display = 'block' : o.style.display = 'none'; o.value = '';
}
function checkInvNumDup() {
	var goforward = true;
	
	var InvNumArray = [[],[],[],[]];
	
	//var inv_num = new Array();
	//var nor_inv_num = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='invoicenumber[]']").each(function(k,v)
	{	
		var str = v.value;
		InvNumArray[0][k] = jQuery.trim(str);
		InvNumArray[1][k] = str.replace(/[^a-zA-Z 0-9]+/g, "");
		//inv_num[k] = jQuery.trim(str);
		//nor_inv_num[k] = str.replace(/[^a-zA-Z 0-9]+/g, "");
	});		
	
	//var vendor_code = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='vendorcode[]']").each(function(k,v)
	{	
		InvNumArray[2][k] = v.value;
		//vendor_code[k] = v.value;
	});
	
	//var VendorGroupID = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='VendorGroupID[]']").each(function(k,v)
	{	
		InvNumArray[3][k] = v.value;
		//VendorGroupID[k] = v.value;
	});
	
	//alert(InvNumArray[2][1]);

	/*
	var inv_num_tmp = inv_num;
	for (i=0;i<=inv_num.length;i++){
		alert(jQuery.inArray(inv_num[i], inv_num_tmp.splice(i,1)));
		inv_num_tmp = inv_num;
	}
	*/
	//var arr = [9, 9, 111, 2, 3, 4, 4, 5, 7];
	//var sorted_arr = InvNumArray[0].sort(); // You can define the comparing function here. JS default uses a crappy string compare.
	//var results = [];
	/*(for (var i = 0; i < InvNumArray[0].length - 1; i += 1) {
		//if (sorted_arr[i + 1] == sorted_arr[i]) {
		if (InvNumArray[0][i + 1] == InvNumArray[0][i]) {
			//results.push(sorted_arr[i]);
			var goforward = false;
			showModeDialog("Invoice number of Item "+(i+1)+" & Item "+(i+2)+" are duplicated.");
			return goforward;
		}
	}*/
	var arr = InvNumArray[0];
	var arr2 = InvNumArray[2];

	var r = new Array();
	var r1 = new Array();
	var dupArray = [];
    
	o:for(var i = 0, n = arr.length; i < n; i++)
    {
        for(var x = 0, y = r.length; x < y; x++)
        {
                if(r[x]==arr[i] && r1[x]==arr2[i])
                {
					//alert(arr2[i]);
					dupArray.push(x+1);
					dupArray.push(i+1);
					continue o;
                }
        }
        r[r.length] = arr[i];
		r1[r1.length] = arr2[i];
    }
	if(dupArray.length>0){
		showModeDialog("Invoice number in Item "+dupArray.unique()+" are duplicated.");
		var goforward = false;
		return goforward;
	}
	
	var arr = InvNumArray[1];
	var arr2 = InvNumArray[2];
	//var arr3 = InvNumArray[3];
	var arr4 = InvNumArray[0];

	var r = new Array();
	var r1 = new Array();
	//var r2 = new Array();
	var r3 = new Array();
	var dupArray1 = [];
	var dupArray2 = [];
	//var dupArray3 = [];
    
	o:for(var i = 0, n = arr.length; i < n; i++)
    {
        for(var x = 0, y = r.length; x < y; x++)
        {
                if(r[x]==arr[i] && r1[x]==arr2[i])
                {
					dupArray1.push(x+1);
					dupArray1.push(i+1);
					continue o;
                } else if(r[x]==arr[i] && r3[x]==arr4[i])
				{
					dupArray2.push(x+1);
					dupArray2.push(i+1);
					continue o;
				} /*else if(r[x]==arr[i] && r2[x]==arr3[i])
				{
					dupArray3.push(x+1);
					dupArray3.push(i+1);
					continue o;
				} */
        }
        r[r.length] = arr[i];
		r1[r1.length] = arr2[i];
		//r2[r2.length] = arr3[i];
		r3[r3.length] = arr4[i];
    }
	
	var arr = InvNumArray[1];
	var arr3 = InvNumArray[3];

	var r = new Array();
	var r2 = new Array();
	var dupArray3 = [];
    
	o:for(var i = 0, n = arr.length; i < n; i++)
    {
        for(var x = 0, y = r.length; x < y; x++)
        {
                if(r[x]==arr[i] && r2[x]==arr3[i])
				{
					dupArray3.push(x+1);
					dupArray3.push(i+1);
					continue o;
				}
        }
        r[r.length] = arr[i];
		r2[r2.length] = arr3[i];
    }
	
	if(dupArray1.length>0){
		var confirmmessage = "Normalized Invoice number in Item "+dupArray1.unique()+" are duplicated. Are you sure to proceed?";
		var agree=confirm(confirmmessage);
		if (agree){
			goforward = true;
		} else {
			goforward = false;
			return goforward;
		}
	}

	if(dupArray2.length>0){
		var confirmmessage = "Invoice number in Item "+dupArray2.unique()+" are duplicated with same vendor group. Are you sure to proceed?";
		var agree=confirm(confirmmessage);
		if (agree){
			goforward = true;
		} else {
			goforward = false;
			return goforward;
		}
	}
	
	if(dupArray3.length>0){
		var confirmmessage = "Normalized Invoice number in Item "+dupArray3.unique()+" are duplicated with same vendor group. Are you sure to proceed?";
		var agree=confirm(confirmmessage);
		if (agree){
			goforward = true;
		} else {
			goforward = false;
			return goforward;
		}
	}
	
	
//var unique = arr.unique();
//alert(unique);
	//alert(results);

	/*
	var p, i, j;
    for(i = inv_num.length; i;){
        for(p = --i; p > 0;){
			//alert(inv_num[i]); alert(inv_num[--p]); alert(vendor_code[i]); alert(vendor_code[--p+1]);
            if(inv_num[i] === inv_num[--p] && vendor_code[i] === vendor_code[--p+1]){
				for(j = p; --p && (inv_num[i] === inv_num[p] && vendor_code[i] === vendor_code[--p+1]););
                i -= inv_num.splice(p + 1, j - p).length;
				var goforward = false;
                showModeDialog("Invoice number of Item "+(j+2)+" & Item "+(i+2)+" are duplicated.");
				return goforward;
            }
        }
    }
*/
    return goforward;
}

Array.prototype.unique = function () {
    var r = new Array();
    o:for(var i = 0, n = this.length; i < n; i++)
    {
        for(var x = 0, y = r.length; x < y; x++)
        {
            if(r[x]==this[i])
            {
                continue o;
            }
        }
        r[r.length] = this[i];
    }
    return r;
}

function checkInvAmount() {
	var status=0;
	
	$("#maindata tr[class!='hiddenFirst'] td input[name='total_amount[]']").each(function(k,v)
	{	
		var InvAmount = formatNumber(v.value);
		var Currency = $(this).parent().prev().children().val();
		if(Currency == "JPY" || Currency == "KRW"){
			var decimals = 0;
		} else {
			var decimals = 2;
		}
		if(!checkDecimals(InvAmount, decimals)){
			var ItemNo = k+1;
			showModeDialog("On item "+ItemNo+", invoiced amount must be in "+decimals+" decimal places.");
			status=1;
			return false;
		}
	});
  
	if(status == 1){
		status=0;
		return false;
	}else{
		return true;
	}
	
}

function checkInvNum() {
	var goforward = false;
	
	var NormalizedInvoiceNumID = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='NormalizedInvoiceNum[]']").each(function(k,v)
	{	
		NormalizedInvoiceNumID[k] = $(this).attr('id');
	});
	
	var vendor_code = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='vendorcode[]']").each(function(k,v)
	{	
		vendor_code[k] = v.value;
	});
	
	var inv_num = new Array();
	$("#maindata tr[class!='hiddenFirst'] td input[name='invoicenumber[]']").each(function(k,v)
	{	
		inv_num[k] = jQuery.trim(v.value);
	});	
	
	for(i=0; i<inv_num.length; i++ ) {
		//var vendor_code = vendor_code[i];
		//var inv_num = inv_num[i];		
		
		//var str_is_id = (InvDataID)?'&is_id='+InvDataID:'';
		//var dataParam = 'a=checkDupInvNum&vendor_code='+vendor_code+'&inv_num='+inv_num + str_is_id;
		var dataParam = 'a=checkDupInvNum&vendor_code='+vendor_code[i]+'&inv_num='+inv_num[i];
		/*
		$.ajax({
			type: 'POST',
			url: 'ajax_call.php',
			data: dataParam,
			success: function(serverData) {
				eval('var backServerData = '+serverData+';');

				var DupID = backServerData.ID;
				var DupVendorCode = backServerData.VendorCode;
				var DupSignedCo = backServerData.SignedCo;
				var NormalizedInvoiceNum = backServerData.NormalizedInvoiceNum;
				
				document.getElementById('NormalizedInvoiceNum'+i).value = NormalizedInvoiceNum;
				alert(DupID);
				alert(DupVendorCode);
				alert(DupSignedCo);
				alert(NormalizedInvoiceNum);
				
				if(DupID!=undefined && DupVendorCode!=undefined && DupSignedCo!=undefined){
					var agree=confirm("Invoice number is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+". Are you sure to proceed?");
					if (agree){
						goforward = true;
						alert("agree="+goforward);
					} else {
						return false;
					}
				} else if (DupVendorCode!=undefined){
					var agree=confirm("IInvoice number is duplicated with legacy invoice data. Are you sure to proceed?");
					if (agree){
						goforward = true;
					} else {
						return false;
					}
				} else {
					goforward = true;
					alert(goforward);
				}
			
			}
		});
		*/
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
			//document.getElementById('NormalizedInvoiceNum'+(i+1)).value = NormalizedInvoiceNum;
			document.getElementById(NormalizedInvoiceNumID[i]).value = NormalizedInvoiceNum;
			var ItemNo = i+1;
			if(message == "error"){
				if (DupSignedCo==undefined){
					showModeDialog("On item "+ItemNo+", invoice number "+inv_num[i]+" is duplicated with legacy invoice data.");
				} else {
					showModeDialog("On item "+ItemNo+", invoice number "+inv_num[i]+" is duplicated with "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+".");
				}
				goforward = false;
				//return false;				
			} else if(message == "warning"){
				var confirmmessage;
				if (DupSignedCo==undefined){
					confirmmessage = "On item "+ItemNo+", normalized invoice number "+NormalizedInvoiceNum+" is duplicated with legacy invoice data. Are you sure to proceed?";
				} else {
					confirmmessage = "On item "+ItemNo+", normalized invoice number "+NormalizedInvoiceNum+" is duplicated with Invoice number "+DupID+", Vendor "+DupVendorCode+", charge to company "+DupSignedCo+". Are you sure to proceed?";
				}
				var agree=confirm(confirmmessage);
				if (agree){
					goforward = true;
				} else {
					goforward = false;
					//return false;
				}
			} else {
				goforward = true;
			}		
		}
		});
		
		if (!goforward){
			break;
		}
	}
	//alert(goforward);
	return goforward;

}

function addTableRow(table) {
	var len = parseInt($("#items").val());
    //var $tr = $(table).find('tr:last').clone();
	/*var className = $("#NewInv1").attr("className");
	if(className =="hiddenFirst"){
		$("#NewInv1").attr("className","displayFirst");
		len = len -1;
	}*/
	
	for(var k=0;k<len;k++){
	
		var tr = $(table).find("tr[id='NewInv1']:first").clone();
		var className = tr.attr("class");
		if(className =="hiddenFirst"){
			tr.removeAttr("class");
			//tr.find("tr td[class='Bold']:last").html('1');
		}
		var lastid = parseInt($(table).find("tr[class!='hiddenFirst'] td[class='Bold']:last").attr('id'));
		if(isNaN(lastid)){
			lastid = 1;
			var lastrownum = 0;
		} else {
			var lastrownum = parseInt($(table).find("td[id='"+lastid+"']").html());
		}
		var d = new Date();
		var tmpid = d.getHours()+""+d.getMinutes()+""+d.getSeconds()+""+d.getMilliseconds();
		$(tr).attr('id',"NewInv"+(lastid+1));
		$(tr).each(function(i){
			//$(this).find("input[type!='button']").val('');
			
			//var Receiveattr = $(this).find("select[id^='ReceiveDate']").attr('id');
			//var ReceiveObj = $(this).find("select[id^='ReceiveDate']");
			//var ReceiveObjattr = ReceiveObj.attr('id');
			//ReceiveObj.attr('id',ReceiveObjattr.replace(/ReceiveDate/g, "ReceiveDate_"+tmpid));
			/*var yearattr = $(this).find("select[id$='_year']" && "select[id^='ReceiveDate']").attr('id');
			$(this).find("select[id$='_year']" && "select[id^='ReceiveDate']").attr('id',yearattr.replace("_year", "_"+tmpid+"_year"));
			$(this).find("select[id$='_year']" && "select[id^='ReceiveDate']").attr('name',yearattr.replace("_year", "_"+tmpid+"_year"));
			
			var monthattr = $(this).find("select[id$='_month']").attr('id');
			$(this).find("select[id$='_month']").attr('id',monthattr.replace("_month", "_"+tmpid+"_month"));
			$(this).find("select[id$='_month']").attr('name',monthattr.replace("_month", "_"+tmpid+"_month"));
			
			var dayattr = $(this).find("select[id$='_day']").attr('id');
			$(this).find("select[id$='_day']").attr('id',dayattr.replace("_day", "_"+tmpid+"_day"));
			$(this).find("select[id$='_day']").attr('name',dayattr.replace("_day", "_"+tmpid+"_day"));
			*/
			//var id = parseInt($(this).find("td[class='Bold']").attr('id'));
			$(this).find("td[id='1']").html(lastrownum+1);
			$(this).find("td[id='1']").attr('id',(lastid+1));		
			
			$(this).find("input[id='vendorvalue1']").attr('id',"vendorvalue"+(lastid+1));
			$(this).find("input[id='vendorcode1']").attr('id',"vendorcode"+(lastid+1));			
			$(this).find("input[id='VendorGroupID1']").attr('id',"VendorGroupID"+(lastid+1));
			
			//$(this).find("select[id='signedco']").attr('id',"signedco"+tmpid);
			$(this).find("input[id='othersignedco1']").css("display", "none");
			$(this).find("input[id='othersignedco1']").attr('id',"othersignedco"+(lastid+1));
			$(this).find("input[id='NormalizedInvoiceNum1']").attr('id',"NormalizedInvoiceNum"+(lastid+1));				
			$(this).find("select[id='signedco']").attr('onChange',"toggleOtherChargeCompany(this.value,"+(lastid+1)+");");
			
			$(this).find("div[id='ReceiveDateDiv']").attr('id','ReceiveDateDiv_'+tmpid);
//			$(this).find("select[id='ReceiveDate_year']").attr('id','ReceiveDate_'+tmpid+'_year');
//			$(this).find("select[id='ReceiveDate_month']").attr('id','ReceiveDate_'+tmpid+'_month');
			
//			$(this).find("select[id='ReceiveDate_day']").attr('id','ReceiveDate_'+tmpid+'_day');
			//var ReceiveDatehtml = $(table).find("td[id='ReceiveDate']").html();
			//$(this).find("td[id='ReceiveDate']").html("<script type='text/javascript' >dateInput('ReceiveDate','','5','3')</script>"+ReceiveDatehtml);
			
//			$(this).find("select[name='ReceiveDate_year']").attr('name','ReceiveDate_'+tmpid+'_year');
//			$(this).find("select[name='ReceiveDate_month']").attr('name','ReceiveDate_'+tmpid+'_month');
//			$(this).find("select[name='ReceiveDate_day']").attr('name','ReceiveDate_'+tmpid+'_day');
			
			$(this).find("div[id='InvoiceDateDiv']").attr('id','InvoiceDateDiv_'+tmpid);
//			$(this).find("select[id='InvoiceDate_year']").prev().remove();
//			$(this).find("select[id='InvoiceDate_year']").attr('id','InvoiceDate_'+tmpid+'_year');
//			$(this).find("select[id='InvoiceDate_month']").attr('id','InvoiceDate_'+tmpid+'_month');
//			$(this).find("select[id='InvoiceDate_day']").attr('id','InvoiceDate_'+tmpid+'_day');
			
//			$(this).find("select[name='InvoiceDate_year']").attr('name','InvoiceDate_'+tmpid+'_year');
//			$(this).find("select[name='InvoiceDate_month']").attr('name','InvoiceDate_'+tmpid+'_month');
//			$(this).find("select[name='InvoiceDate_day']").attr('name','InvoiceDate_'+tmpid+'_day');
			
			$(this).find("div[id='PaymentDueDateDiv']").attr('id','PaymentDueDateDiv_'+tmpid);
//			$(this).find("select[id='PaymentDueDate_year']").prev().remove();
//			$(this).find("select[id='PaymentDueDate_year']").attr('id','PaymentDueDate_'+tmpid+'_year');
//			$(this).find("select[id='PaymentDueDate_month']").attr('id','PaymentDueDate_'+tmpid+'_month');
//			$(this).find("select[id='PaymentDueDate_day']").attr('id','PaymentDueDate_'+tmpid+'_day');
			
//			$(this).find("select[name='PaymentDueDate_year']").attr('name','PaymentDueDate_'+tmpid+'_year');
//			$(this).find("select[name='PaymentDueDate_month']").attr('name','PaymentDueDate_'+tmpid+'_month');
//			$(this).find("select[name='PaymentDueDate_day']").attr('name','PaymentDueDate_'+tmpid+'_day');
			
			$(this).find("span[id='USDAmount']").html("0.00");
			$(this).find("input[type!='button']").val('');
			$(this).find("select").val('');
			$(this).find("select[id$='_month']").html('');
			$(this).find("select[id$='_day']").html('');
			//$(this).find("select[id='ReceiveDate_day']").val('');	
			
			$(this).find("td:last").prev().html('');
			var UploadString ="<input type='hidden' name='attachment[]' id='atch"+lastid+"'>";
			UploadString+="<table><tr><td>";
			UploadString+="<input type='button' name='uploadButton' value='Upload' onClick='javascript:window.open(\"file_upload.php?atchName=atch&pathName=file_path&indexValue="+(lastid)+"\",\"\",\"toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=600,height=500\")'>";
			UploadString+="</td><td>";
			UploadString+="<span id='file_path"+lastid+"'></span>";
			UploadString+="<div id='btnFileName_"+tmpid+"'></div>";
			UploadString+="<span style='display: none;' id='btnObject_"+tmpid+"'><span id='btnButton_"+tmpid+"'></span></span>";
			UploadString+="</td></tr></table>";
			UploadString+="<div id='btnProgress_"+tmpid+"'></div><div id='btnCancel_"+tmpid+"'></div>";
			
			$(this).find("td:last").prev().html(UploadString);
			
			//$(this).find("div[id^='btnFileName_']").attr('id','btnFileName_'+tmpid);
			//$(this).find("span[id^='btnObject_']").html("<span id='btnButton_"+tmpid+"'></span>");
			//$(this).find("span[id^='btnObject_']").attr('id','btnObject_'+tmpid);
			//$(this).find("div[id^='btnProgress_']").attr('id','btnProgress_'+tmpid);
			//$(this).find("div[id^='btnCancel_']").attr('id','btnCancel_'+tmpid);
			
			//$(this).find("input[id='order']").attr('id',(id+1));
			
			//UploadString+="<div id='btnFileName_"+len+"'></div>";
			
			//UploadString+="<span id='btnObject_"+len+"'><span id='btnButton_"+len+"'></span></span>";
			//UploadString+="<div id='btnProgress_"+len+"'></div><div id='btnCancel_"+len+"'></div>";
			
		});
		 $(table).append(tr);	
		dateInput('ReceiveDateDiv_'+tmpid,'ReceiveDate_'+tmpid,'','5','3');
		dateInput('InvoiceDateDiv_'+tmpid,'InvoiceDate_'+tmpid,'','5','3');
		dateInput('PaymentDueDateDiv_'+tmpid,'PaymentDueDate_'+tmpid,'','5','3');
//		 FlashUploadFile(tmpid,"btn");
	 }
	 //$(table).append($tr);	
	 

	 //buildUploadControl(table);
     return true;
}

function removeHiddenFirst(){
	var NewInv1Obj = $("#NewInv1");
	var className = NewInv1Obj.attr("className");
	if(className =="hiddenFirst"){
		var NextReceiveDateObj = NewInv1Obj.next().find("td[id='ReceiveDate']");
		NextReceiveDateObj.find("select[id$='_year']").attr('id','ReceiveDate_year');
		NextReceiveDateObj.find("select[id$='_year']").attr('name','ReceiveDate_year');
		NextReceiveDateObj.find("select[id$='_month']").attr('id','ReceiveDate_month');
		NextReceiveDateObj.find("select[id$='_month']").attr('name','ReceiveDate_month');
		NextReceiveDateObj.find("select[id$='_day']").attr('id','ReceiveDate_day');
		NextReceiveDateObj.find("select[id$='_day']").attr('name','ReceiveDate_day');
		
		var NextInvoiceDateObj = NextReceiveDateObj.next();		
		NextInvoiceDateObj.find("select[id$='_year']").attr('id','InvoiceDate_year');
		NextInvoiceDateObj.find("select[id$='_year']").attr('name','InvoiceDate_year');
		NextInvoiceDateObj.find("select[id$='_month']").attr('id','InvoiceDate_month');
		NextInvoiceDateObj.find("select[id$='_month']").attr('name','InvoiceDate_month');
		NextInvoiceDateObj.find("select[id$='_day']").attr('id','InvoiceDate_day');
		NextInvoiceDateObj.find("select[id$='_day']").attr('name','InvoiceDate_day');
		
		var NextPaymentDueDateObj = NextInvoiceDateObj.next();		
		NextPaymentDueDateObj.find("select[id$='_year']").attr('id','PaymentDueDate_year');
		NextPaymentDueDateObj.find("select[id$='_year']").attr('name','PaymentDueDate_year');
		NextPaymentDueDateObj.find("select[id$='_month']").attr('id','PaymentDueDate_month');
		NextPaymentDueDateObj.find("select[id$='_month']").attr('name','PaymentDueDate_month');
		NextPaymentDueDateObj.find("select[id$='_day']").attr('id','PaymentDueDate_day');
		NextPaymentDueDateObj.find("select[id$='_day']").attr('name','PaymentDueDate_day');
		
		NewInv1Obj.remove();
	}
}



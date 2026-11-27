// start - kit chu - 2011-03-22
function checkBudgetApprover(GroupID, USD_Amt, CoCode) {
	GroupID = typeof(GroupID) != 'undefined' ? GroupID : '';
	USD_Amt = typeof(USD_Amt) != 'undefined' ? USD_Amt : 0;
	CoCode = typeof(CoCode) != 'undefined' ? CoCode : '';

	var params = "Type=GetApproverList&GroupID="+GroupID+"&USD_Amt="+USD_Amt+"&CoCode="+CoCode;
	//alert(params);
	var xmlhttp;
	if (window.XMLHttpRequest)
		xmlhttp = new XMLHttpRequest();
	else if (window.ActiveXObject)
		xmlhttp = new ActiveXObject('Microsoft.XMLHTTP');
	else xmlhttp = null;
	if (xmlhttp == null) alert('Your Browswer does not support real time checking the status of old cost item.');
	var url = 'response_finance.php';
	//alert(url);
	if (params) {
		xmlhttp.open('POST', url, false);
		xmlhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xmlhttp.setRequestHeader('Content-length', params.length);
		xmlhttp.setRequestHeader('Connection', 'close');
		xmlhttp.send(params);
		
		if (xmlhttp.readyState == 4) {
			return xmlhttp.responseText;
		}
	}
}
// end - kit chu - 2011-03-22
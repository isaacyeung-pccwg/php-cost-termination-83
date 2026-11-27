function openWindowForAttachment (file, width=800, height=500, scroll='yes') {
	window.open (file, '', "menubar=yes,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
}

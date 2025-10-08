<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Рабочий тест");
?>

<!-- /* ------------- Пример:установим get-параметр userId в url -- */
	/* -------------- И перезагрузим всю страницу ---------------- */
	const urlSearch = new URL(location.href);
	urlSearch.searchParams.set("userId", eSelect.value);
	location.assign(urlSearch); 
-->

<!-- ---------- -->	
<!-- ------------------------------------- Запрос нормализации имен на ресурсе dadata -->
<?php
	$reqValue = "левчеенко петр сергеевич";		
	
	$cHandle = curl_init();
	curl_setopt($cHandle, CURLOPT_URL, "https://cleaner.dadata.ru/api/v1/clean/name");
	curl_setopt($cHandle, CURLOPT_POST, 1);
	curl_setopt($cHandle, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cHandle, CURLOPT_POSTFIELDS, json_encode(array($reqValue)));
	curl_setopt($cHandle, CURLOPT_HTTPHEADER, array(
	    "Content-Type: application/json",
	    "Accept: application/json",
	    "Authorization: Token ", // . $this->token,
	    "X-Secret: ", // . $this->secret,
	));

	$result = curl_exec($cHandle);
	$info = curl_getinfo($cHandle);
	curl_close($cHandle);

	echo "<pre>";
	print_r(json_decode($result, JSON_PRETTY_PRINT));
	echo "</pre>";
?>

<!-- ------------------------------------- footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>

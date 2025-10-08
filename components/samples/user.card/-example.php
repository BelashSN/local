<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Рабочий тест");
	session_start();
	/* ------------- -- */
	$minUsid = PHP_INT_MAX;
	$maxUsid = 0;
?>

<!-- --------------------- ================= - Вывод копмонента - (Заголовок + Меню файлов) -->
<?php
	$arComponent = $APPLICATION->IncludeComponent(
		"samples:inner.header", 
		".default", 
		[
			"AJAX_MODE" => "N",			
			"SHOW_FILES_MENU" => "Y",
			"SHOW_HEADER_TEXT" => "Y",						
			"HEADER_UNDERLINE" => "Y",			
			"ACTIVE_FILES_MENU" => "Y",
			"HORIZONTAL_POSITION" => "1",
			"RECURSIVE_FILES_MENU" => "Y",
			"COMPONENT_TEMPLATE" => ".default",
			"HEADER_TEXT" => "Компонент: Карточка пользователя",	
			"FILES_PATCHES" => "/local/components/samples/user.card",				
		], false,
	);
?>

<!-- ------------------------------------- список активных пользователей-->
<?php
	/* ------------- запрос списка пользователей -- */
	use Bitrix\Main\UserTable;	
	/* ------------- -- */
	$arUsers = UserTable::getList([  
		"select" => ["ID", "NAME"],  
		"filter" => ["ACTIVE" => "Y"]  
	])->fetchAll(); 
	/* ------------- поиск мин-максимального id -- */
	foreach ($arUsers as $user) {
		$minUsid = min($minUsid, $user["ID"]); 
		$maxUsid = max($maxUsid, $user["ID"]);   
	}
?>

<!-- ---------- -->	
<div style="display: block;">	
	<!-- ------------------------------------- выбор пользователя с шаблоном default -->
	<?php $ajaxMode = "N"?>
	<!-- ---------- -->
	<div style="display: inline-block; padding-left: 10px;">
		<!-- ---------- -->
		<h3 style="margin-top: -5px;"> Шаблон: .default</h3>
		<label for="user_select_default">
			<?php if($ajaxMode === "Y"): ?>
				Пользователь:&nbsp;
			<?php else: ?>
				Режим ajax отключен...
			<?php endif; ?>
		</label>
		<select id="user_select_default" style="min-width: 160px; 
			<?php if($ajaxMode === "Y"): ?>
				" 
			<?php else: ?>
				display: none;" 
			<?php endif; ?>	
			onchange="userSelectOnChangeDefault(this)">
		<!-- ------------- заполнение строк выбора --  -->
			<?php
				/* ------------- -- -- */
				$userId = $_SESSION["defaultCardUid"];	
				$userId ??= $maxUsid;
				/* ------------- -- -- */
				foreach ($arUsers as $user) {
					$sOption = "<option value=" . $user["ID"];
					$sOption .= $user["ID"] == $userId ? " selected" : "";
					echo $sOption . ">" . $user["NAME"] . "</option>"; 
				}
			?>
		</select>
		<br><br>
		<!-- ------------------------------------- Вызов компонента user.card с шаблоном default -->
		<?php
			$APPLICATION->IncludeComponent(
				"samples:user.card", 
				".default", 
				[
					"USER_ID" => $userId,
					"AJAX_MODE" => $ajaxMode,
					"SHOW_EMAIL" => "Y",
					"MIN_USER_ID" => "N",			
				],
				false
			);
		?>
	</div>

	<!-- ------------------------------------- выбор пользователя с шаблоном horizontal -->
	<?php $ajaxMode = "Y"?>
	<!-- ---------- -->
	<div style="display: inline-block; vertical-align: top; padding-left: 50px;">
		<!-- ---------- -->		
		<h3 style="margin-top: -5px;">Шаблон: horizontal</h3>
		<label for="user_select_horizontal">
			<?php if($ajaxMode === "Y"): ?>
				Пользователь:&nbsp;
			<?php else: ?>
				Режим ajax отключен...
			<?php endif; ?>
		</label>
		<select id="user_select_horizontal" style="min-width: 160px; 
			<?php if($ajaxMode === "Y"): ?>
				" 
			<?php else: ?>
				display: none;" 
			<?php endif; ?>	
			onchange="userSelectOnChangeHorizontal(this)">
		<!-- ------------- заполнение строк выбора --  -->
			<?php
				/* ------------- -- -- */
				$userId = $_SESSION["horizontalCardUid"];	
				$userId ??= $minUsid;
				/* ------------- -- -- */
				foreach ($arUsers as $user) {
					$sOption = "<option value=" . $user["ID"];
					$sOption .= $user["ID"] == $userId ? " selected" : "";
					echo $sOption . ">" . $user["NAME"] . "</option>"; 
				}
			?>
		</select>
		<br><br>
		<!-- ------------------------------------- вызов компонента user.card с шаблоном horizontal -->
		<?php
			$APPLICATION->IncludeComponent(
				"samples:user.card", 
				"horizontal", 
				[
					//"USER_ID" => $userId, // при MIN_USER_ID не работает
					"AJAX_MODE" => $ajaxMode,
					"SHOW_EMAIL" => "Y",
					"MIN_USER_ID" => "Y",			
				],
				false
			);
		?>		
	</div>
</div>

<!-- ------------------------------------- При выборе пользователя -->
<script>
    /* ------------------------------------- Ajax-метод компонента с выбранным Id для шаблона default -- */
	function userSelectOnChangeDefault(eSelect) {
        eventData = { user_id: eSelect.value,  template: "default" };
		BX.onCustomEvent("globalUserCardCangeId", eventData);
    }

	/* ------------------------------------- Ajax-метод компонента с выбранным Id для шаблона horizontal -- */
	function userSelectOnChangeHorizontal(eSelect) {
		eventData = { user_id: eSelect.value,  template: "horizontal" };
		BX.onCustomEvent("globalUserCardCangeId", eventData);
    }
</script>

<!-- ------------------------------------- footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>

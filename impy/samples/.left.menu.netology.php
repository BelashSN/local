<?php
	if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

	// -------------------- -  Определим папку динамического меню */
	$thisDir = "/local/impy/samples/netology/";
	$fullDir = $_SERVER["DOCUMENT_ROOT"] . $thisDir;

	// -------------------- - Отсканируем корневую папку динамического меню
	$firstDirIncludes = scandir($fullDir);
	if($firstDirIncludes) {
		// -------------------- - Отфильтруем верхние уровни
		$firstDirIncludes = array_diff($firstDirIncludes, ["..", "."]);
		foreach($firstDirIncludes as $firstName) {
			// -------------------- - Определим полный путь и отсеем файлы
			$firstMenuName = $firstName;
			$fullFirstName = $fullDir . $firstName;
			if(!is_dir($fullFirstName)) continue;

			// -------------------- - Отсканируем папку разделов динамического меню			
			$secondDirIncludes = scandir($fullFirstName);
			if($secondDirIncludes) {
				// -------------------- - Подготовим массив элементов раздела и отфильтруем верхние уровни	
				$aMenuLinksSecond = [];
				$secondDirIncludes = array_diff($secondDirIncludes, ["..", "."]);
				foreach($secondDirIncludes as $secondName) {
					// -------------------- - Если найден description раздела, загрузим имя раздела, иначе - из путей	
					$fullSecondName = $fullFirstName . "/" . $secondName;
					if(!is_dir($fullSecondName) && $secondName === "description.md")
						$firstMenuName = file_get_contents($fullSecondName);

					// --------------------	- Если обнаружена папка элемента в разделе
					if(is_dir($fullSecondName)) {		
						// -------------------- - Отсканируем папку элементов динамического меню	
						$secondMenuName	= $firstName . " - " . $secondName;	
						$innerDirIncludes = scandir($fullSecondName);
						if($innerDirIncludes) {
							// -------------------- - Отфильтруем верхние уровни
							$innerDirIncludes = array_diff($innerDirIncludes, ["..", "."]);
							foreach($innerDirIncludes as $innerName) {
								// -------------------- - Если найден description элемента, загрузим имя элемента, иначе - из путей	
								$fullInnerName = $fullSecondName . "/" . $innerName;
								if(!is_dir($fullInnerName) && $innerName === "description.md")
									$secondMenuName = file_get_contents($fullInnerName);
							}

							// -------------------- - Добавим путь в массив элементов раздела
							$aMenuLinksSecond[] = [
								$secondMenuName,
								$thisDir . $firstName . "/" . $secondName . "/",
								[$thisDir . $firstName . "/" . $secondName . "/"],
								["FROM_IBLOCK"=>"0", "IS_PARENT"=>"0", "DEPTH_LEVEL"=>"2"],
								""
							];						
						}
					}
				}

				// -------------------- - Добавим в меню раздел и присоеденим его элементы, если они есть
				if(count($aMenuLinksSecond) > 0) {
					$aMenuLinks[] = [$firstMenuName, "", [], [], "",];
					$aMenuLinks = array_merge($aMenuLinks, $aMenuLinksSecond);
				}
			}
		}
	}
?>
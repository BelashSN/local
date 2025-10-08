<?php
	if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    // -------------------- -  Определим папку динамического меню */
	$thisDir = $APPLICATION->sDirPath;
	$fullDir = $_SERVER["DOCUMENT_ROOT"] . $thisDir;

    // -------------------- - Отсканируем корневую папку динамического меню
	$firstDirIncludes = scandir($fullDir);
	if($firstDirIncludes) {
        
        echo "<div id='samples_components_result'>";

        // -------------------- - Отфильтруем верхние уровни
		$firstDirIncludes = array_diff($firstDirIncludes, ["..", "."]);
		foreach($firstDirIncludes as $MenuName) {
            // -------------------- - Определим полный путь и отсеем файлы
            $fullFirstName = $fullDir . $MenuName;
            $thisMenuName = substr($MenuName, 3);			
			if(!is_dir($fullFirstName)) continue;
            // -------------------- - Отсканируем папку элементов динамического меню			
			$secondDirIncludes = scandir($fullFirstName);
			if($secondDirIncludes) {
                // -------------------- - Отфильтруем верхние уровни
                $secondDirIncludes = array_diff($secondDirIncludes, ["..", "."]);
				foreach($secondDirIncludes as $innerName) { 
                    // -------------------- - Если найден description элемента, загрузим имя элемента, иначе - из путей	
                    $fullInnerName = $fullFirstName . "/" . $innerName;
                    if(!is_dir($fullInnerName) && $innerName === "description.md")
                        $thisMenuName = file_get_contents($fullInnerName);
                }
            }

            // -------------------- - Выведем элемент меню
            echo "<li><span id='round_comp_user.card'";
            if($_GET["example"] === $MenuName) echo " class='rounded_active'";
            echo " data-dir='" . $MenuName . "'";
            echo " onClick='roundedRowClick(this)'>";
            echo $thisMenuName . "</span></li>";
        }

        echo "</div";
    }
?>


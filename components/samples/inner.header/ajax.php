<?php
    // ------------------ ================ - Если есть один из двух возможных post-параметров
    if($_POST["Files_Patches"] || $_POST["Class_Patches"]) {
        $arFileNames = [];
        $arFileDatas = [];
        
        /* -------------------- - Разберем переданный параметр (Files_Patches - в приоритете) */
        $strPatches = !$_POST["Files_Patches"] ? $_POST["Class_Patches"]: $_POST["Files_Patches"];
        $arPatches = explode ("|", $strPatches);
        
        /* -------------------- - Перебор массива путей подбора списка файлов */
        foreach($arPatches as $curDir) {    
            if(trim($curDir) === "") continue;  

            /* -------------------- - Если парамер не пустой составим текущий путь */ 
            $fullpatch = $_SERVER["DOCUMENT_ROOT"] . "/" . trim($curDir); 
            $newCurDir = $fullpatch . "/";  
            /* -------------------- - Если по пути папака - вызов функции подбора */          
            if(is_dir($newCurDir)) 
                files_recursion($newCurDir, $arFileNames, $arFileDatas);
            /* -------------------- - Иначе - заполним массивы имен и содержимого файла */ 
            else  {                 
                $fileName = basename($fullpatch);
                $thisId = str_replace(".", "_",  $fileName);
                $arFileNames[$thisId] = $fileName;
                $arFileDatas[$thisId] = file_get_contents($fullpatch);
            }
        }

        /* -------------------- - Заполнение параметров результата */
        $arResult["fileNames"] = $arFileNames;
        $arResult["fileDatas"] = $arFileDatas;
    }
    
    /* -------------------- - Вернем результат способом, зависящим от вида параметра */
    if($_POST["Files_Patches"]) die(json_encode($arResult)); 
    elseif($_POST["Class_Patches"]) return $arResult;        
        
    // ------------------ ================ - Рекурсивный подбор списка файлов на всю глубину вложенности
    function files_recursion(&$curDir, &$arFileNames, &$arFileDatas)  {   
        /* -------------------- - Соберем и отсотрируем содержимое папаки */
        $curFiles = array_diff(scandir($curDir), array("..", "."));
        sort($curFiles);
        /* -------------------- - Перебор массива содржимого папаки */
        foreach($curFiles as $fileName) {
            $newCurDir = $curDir . $fileName;            
            /* -------------------- - Если текущий элемент - папка: рекурсивный вызов */
            if(is_dir($newCurDir)) {
                if($_POST["No_Recursion"] != "Y") { 
                    $newCurDir .= "/";
                    files_recursion($newCurDir, $arFileNames, $arFileDatas);
                }
            }
            /* -------------------- - Иначе: заполним массивы имен и содержимого файла */
            else  {                 
                $thisId = str_replace(".", "_", $fileName);
                $arFileNames[$thisId] = $fileName;
                $arFileDatas[$thisId] = file_get_contents($curDir . "/" . $fileName);
            }
        }
    }
?> 



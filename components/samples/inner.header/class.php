<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    /* --------------- ====================== - Описание класса InnerHeaderComponent */
    class InnerHeaderComponent extends CBitrixComponent
    {               
        /** Подготавливаем входные параметры
         * @param array $arParams
         * @return array
         ** ----------------------------- */
        public function onPrepareComponentParams($arParams)
        {
            return $arParams;
        }

        /** Основной метод выполнения компонента
         * @return array
         ** ----------------------------- */
        public function executeComponent()
        {
            /* ------------------- - Кешируем результат, чтобы не делать постоянные запросы к базе */
            if ($this->startResultCache())
            {             
                $this->initResult();
                $this->includeComponentTemplate();
            }

            /* --------------------- - Возвращаем параметры результат при подключении */
            return ["arParams" => $this->arParams, "arResult" => $this->arResult];
        }
                
        /** Инициализируем результат
         * @return void
         ** ----------------------------- */
        private function initResult(): void
        {            
            /* --------------------- - Определим путь серверного скрипта ajax */
            $curHttp = (isset($_SERVER["HTTPS"]) ? "https://" : "http://") . $_SERVER["SERVER_NAME"]; 
            $this->arResult = ["SCRIPT_AJAX" => $curHttp . $this->__path . "/ajax.php"]; 

            /* --------------------- - Определим пути чтения файлов меню */                   
            $_POST["Class_Patches"] = trim($this->arParams["FILES_PATCHES"]) === "" ? $this->__path : $this->arParams["FILES_PATCHES"];
            $_POST["No_Recursion"] = $this->arParams["RECURSIVE_FILES_MENU"] != "Y" ? "Y" : "N";
            $this->arResult["classPathches"] = $_POST["Class_Patches"];
            
            /* --------------------- - Заполним данные для меню файлов */
            $curResult = require_once "ajax.php";
            $this->arResult["isFileDatas"] = is_array($curResult["fileDatas"]) && is_array($curResult["fileNames"]);
            $this->arResult["fileDatas"] = $curResult["fileDatas"];
            $this->arResult["fileNames"] = $curResult["fileNames"]; 
            
            /* --------------------- - Добавим  параметры меню настроек */
            $this->addMenuParamsToResult();                     
        }

                
        /** Добавляем меню парраметров в результат
         * @return void
         ** ----------------------------- */
        private function addMenuParamsToResult(): void { 
            /* --------------------- - Определим параметры меню настроек */
            $arMenuParams = [
                [
                    "img" => "📱",     
                    "name" => "Настройки статусов",                    
                    "onClick" => 'openStagesSlider();', 
                ],
                [
                    "img" => "📋",    
                    "name" => "Настройки полей",                     
                    "onClick" => 'BX.SidePanel.Instance.open("/configs/userfield_list.php?moduleId=crm&entityId=CRM_4");', 
                ],
            ];

            $this->arResult["MENU_PARAMS"] = $arMenuParams;           
        }
    }
?>

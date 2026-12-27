<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    /* --------------- ====================== - Описание класса InnerLogoComponent */
    class InnerLogoComponent extends CBitrixComponent
    {
        /** Подготавливаем входные параметры
         * @param array $arParams
         * @return array
         ** ----------------------------- */
        public function onPrepareComponentParams($arParams) {
            return $arParams;
        }

        /** Основной метод выполнения компонента
         * @return void
         ** ----------------------------- */
        public function executeComponent() {
             /* ------------------- - Кешируем результат, чтобы не делать постоянные запросы к базе */
            if($this->startResultCache())
            {             
                $this->initResult();
                $this->includeComponentTemplate();
            }
        }
                
        /** Инициализируем результат
         * @return void
         ** ----------------------------- */
        private function initResult(): void { 
            /* --------------------- - Определим адреса изображений по-умолчанию */
            $this->arResult["LOGO_LINK"] = $this->arParams["LOGO_LINK"];           
            $this->arResult["LINK_LOGO_IMAGE"] = $this->arParams["LINK_LOGO_IMAGE"];
            $this->arResult["BACKGROUND_IMAGE"] = $this->arParams["BACKGROUND_IMAGE"];
            
            /* --------------------- - Определим полные пути изображений */           
            $logoPath = $_SERVER["DOCUMENT_ROOT"] . $this->arParams["LOGO_IMAGE"];
            $backPath = $_SERVER["DOCUMENT_ROOT"] . $this->arParams["BACKGROUND_IMAGE"];
            
            /* --------------------- - Параметр - наличие изображения подложки логотипа */
            $this->arResult["EXIST_BACKGROUND"] = (file_exists($backPath) && !is_dir($backPath));  
           
            /* --------------------- - Если есть ссылка логотипа, но нет файла картинки поменяем параметры */ 
            if(($this->arParams["LINK_LOGO_IMAGE"] == "Y") && empty(trim($this->arParams["LOGO_LINK"]))) {              
                if(!file_exists($logoPath)) $this->arResult["LINK_LOGO_IMAGE"] = "N"; 
                if($this->arResult["LINK_LOGO_IMAGE"] == "Y") $this->arResult["LOGO_LINK"] = $this->arParams["LOGO_IMAGE"];
            } 

            /* --------------------- - Определим пути чтения файлов меню */
            $this->arResult["FILES_PATCHES"] = $this->arParams["FILES_PATCHES"];
            if(empty(trim($this->arResult["FILES_PATCHES"]))) $this->arResult["FILES_PATCHES"] = $this->__path;
        }

    }
?>

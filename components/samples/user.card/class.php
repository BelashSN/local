<?php
    if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

    /* --------------------------- описание класса компонента -- */
    class UserCardComponent extends CBitrixComponent {
        
        /* --------------------------- Подготавливаем входные параметры -- */
        /**
         * @param array $arParams
         * @return array
         */
        public function onPrepareComponentParams($arParams) {
            $arParams["USER_ID"] ??= 0;
            $arParams["AJAX_MODE"] ??= "Y";
            $arParams["SHOW_EMAIL"] ??= "Y";
            $arParams["MIN_USER_ID"] ??= "N";
            /* ------------- */
            return $arParams;
        }

        /* --------------------------- Основной метод выполнения компонента -- */
        /**
         * @return void
         */
        public function executeComponent() {
            /* ------------- инициация параметров сессии -- */
            session_start();
            /* ------------- кешируем результат -- */
            if ($this->startResultCache())
            {                
                $this->initResult();                
                /* ------------- если ничего не найдено, отменяем кеширование -- */
                if ($this->arResult["ERROR"]) 
                {
                    $this->abortResultCache();
                    /* ------------- включим в результат сообщение ошибки -- */
                    $this->arResult["ERROR"] = "Не найден (" . "Id: " . $currentData["USER_ID"] . ")";
                }
                /* ------------- подключает шаблон компонента -- */
                $this->includeComponentTemplate();
            }
        }

        /* --------------------------- Инициализируем результат -- */
        /**
         * @return void
         */
        private function initResult(): void {             
            /* ------------- получим пути файлов и userId -- */           
            $defaultPic = $this->initPathes();
            if($this->arParams["AJAX_MODE"] !== "Y") 
                unset($_SESSION[$this->arResult["SESSION_PARAM"]]); 
            /* ------------- */
            $userId = $this->initUserId();
            
            /* ------------- если userId пустой, завершим с ошибкой -- */
            if($userId < 1) {
                $this->arResult["ERROR"] = "Y";
                return;
            }
            /* ------------- сохраним параметр сессии -- */          
            if($this->arParams["AJAX_MODE"] === "Y")
                $_SESSION[$this->arResult["SESSION_PARAM"]] = $userId;
            
            /* ------------- получим данные выбранного пользователя -- */
            $user = \Bitrix\Main\UserTable::query()
                ->setSelect([
                    "LOGIN", "NAME", "LAST_NAME",
                    "EMAIL", "PERSONAL_PHOTO",
                ])
                ->where("ID", $userId)
                ->fetch()
            ;
            /* ------------- если данные пользователя пустые, завершим с ошибкой -- */
            if (empty($user))  {
                $this->arResult["ERROR"] = "Y";
                return;
            }
            /* ------------- получим путь до аватара -- */
            $user["PERSONAL_PHOTO_SRC"] = \CFile::GetPath($user["PERSONAL_PHOTO"]);
            $user["PERSONAL_PHOTO_SRC"] ??= $defaultPic;
            unset($user["PERSONAL_PHOTO"]);
            /* ------------- сформируем итоговый массив результата -- */
            $this->arResult += $user;
        }

        /* --------------------------- Инициализируем пути служебных файлов -- */
        /**
         * @return string
         */
        private function initPathes(): string {
            /* ------------- внутренний путь до пустой картинки пользователя и скрипта ajax.js -- */
            $siteRoot = \Bitrix\Main\Loader::getDocumentRoot();    
            $defaultPic = str_replace($siteRoot, "", __DIR__ . "/img/.nouser.png");
            $ajaxPath = str_replace($siteRoot, "", __DIR__ . "/ajax.js");
            
            /* ------------- внешний путь до скрипта ajax.php -- */
            $ajaxPhpPath = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") ? "https://" : "http://";
            $ajaxPhpPath .= $_SERVER["HTTP_HOST"] . str_replace($siteRoot, "", __DIR__ . "/ajax.php");
            
            /* ------------- сформируем имя параметра по  имени шаблона -- */
            $tempName = str_replace(".", "", $this->GetTemplateName());
            
            /* ------------- первичная инициализация результата -- */
            $this->arResult = [               
                "AJAX_PATH" => $ajaxPath,                  
                "TEMLLATE_NAME" => $tempName,
                "AJAX_PHP_PATH" => $ajaxPhpPath,                                            
                "DEFAULT_PHOTO_SRC" => $defaultPic,                
                "SESSION_PARAM"     => $tempName . "CardUid",              
            ];
            /* ------------- вернем путь до пустой картинки -- */
            return $defaultPic;
        }

        /* --------------------------- Инициализируем userId -- */
        /**
         * @return string
         */
        private function initUserId(): string {
            /* ------------- userId из настроек компонента -- */
            $userId = $this->arParams["USER_ID"];            
            
            /* ------------- если AJAX_MODE и есть сохраненный параметр сеанса, возьмем userId из него -- */
            if(($this->arParams["AJAX_MODE"] === "Y") && isset($_SESSION[$this->arResult["SESSION_PARAM"]]))
                $userId = $_SESSION[$this->arResult["SESSION_PARAM"]];
            /* ------------- если настроено получение userId как миниимально-возможный -- */
            elseif($this->arParams["MIN_USER_ID"] === "Y") {
                /* ------------- */
                $userId = PHP_INT_MAX;
                /* ------------- запрос списка пользователей -- */
                $arUsers = Bitrix\Main\UserTable::getList([  
                    "select" => ["ID"],  
                    "filter" => ["ACTIVE" => "Y"]  
                ])->fetchAll(); 
                /* ------------- поиск минимального id -- */
                foreach ($arUsers as $user) {                   
                    $userId = min($userId, $user["ID"]);
                }
            }
            /* ------------- установим найденный userId -- */
            $this->arResult["USER_ID"] = $userId;
            return $userId;
        }
    }
?>

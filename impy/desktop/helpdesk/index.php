<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); 
    $APPLICATION->SetTitle("IdeaLinks хелпдеск");
    //------------------
    \Bitrix\Main\Loader::includeModule('crm');
    //------------------
    use Bitrix\Main\Grid\Options;
    use Bitrix\Main\UI\PageNavigation;
    //------------------
	use Bitrix\Main\Page\Asset;	
    Asset::getInstance()->AddJS($APPLICATION->sDirPath . "index.js");
	Asset::getInstance()->addCss($APPLICATION->sDirPath . "style.css");
    //------------------
    require __DIR__ . '/getGridData.php';
    $gridId = 'IDEALINKS_HELPDESK_LIST';    
    //\Bitrix\Main\Diag\Debug::writeToFile($iHelpColumns, 'iHelpColumns', '/local/debug.log');
?>

<!-- --------------------- ================= - Тело страницы -->
<div id="desktop_helpdesk_body">
    <!-- --------------------- - Вывод копмонента - Логотип страницы -->
    <div id="desktop_helpdesk_header">
        <?php
            $APPLICATION->IncludeComponent(
                "samples:inner.logo",
                ".default",
                Array(
                    "SHOW_FILES_MENU" => "N",   
                    "SHOW_LOGO_IMAGE" => "Y",			
                    "LINK_LOGO_IMAGE" => "N",
                    "SHOW_HEADER_TEXT" => "Y",
                    "SHOW_PARAMS_MENU" => "Y",
                    "COMPONENT_TEMPLATE" => ".default",
                    "ALT_IMAGE" => "Императорский дом",
                    "HEADER_TEXT" => "IdeaLinks хелпдеск",                    
                    "FILES_PATCHES" => $APPLICATION->sDirPath,
                    "ADDRESS_PARAMS_MENU" => ".params.menu.php",
                    "LOGO_IMAGE" => "/local/img/impyheadercron.png",
                    "BACKGROUND_IMAGE" => "/local/img/impyheaderback.webp",
                )
            );
        ?>
    </div>

    <!-- --------------------- - Вывод копмонента - Хелпдеск -->
    <div class="desktop_helpdesk_content">

        <!-- --------------------- - Копмонент Хелпдеск - шапка -->
        <div class="desktop_helpdesk_toolbar">
            <!-- ------- -->
            <div class="desktop_helpdesk_toolbar_filters">
                <button id="desktop_helpdesk_work_btn" type="button" 
                class="desktop_helpdesk_btn" data-checked='false' onClick="toggleWorkFilter()">
                    ⚪ Рабочие <!-- 🟢 -->
                </button>
                <label class="desktop_helpdesk_flt_filters">Статус:&nbsp;
                    <select name="flt_status">
                        <option value="">— все —</option>
                        <?php foreach ($iHelpStFilters as $stageId => $stageName): ?>
                            <option value="<?= htmlspecialchars($stageId) ?>"
                                <?= (($_GET['flt_status'] ?? '') === $stageId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($stageName) ?>
                            </option>
                        <?php endforeach; ?>                        
                    </select>
                </label>                
                <label class="desktop_helpdesk_flt_filters">Окружение:&nbsp;
                    <select name="flt_env">
                        <option value="">— все —</option>
                        <?php foreach ($iHelpEnvFilters as $envId => $envName): ?>
                            <option value="<?= htmlspecialchars($envId) ?>"
                                <?= (($_GET['flt_env'] ?? '') === $envId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($envName) ?>
                            </option>
                        <?php endforeach; ?>                        
                    </select>
                </label>
                <label class="desktop_helpdesk_flt_filters">Источник:&nbsp;
                    <select name="flt_source">
                        <option value="">— все —</option>
                        <?php foreach ($iHelpSrcFilters as $sourceId => $sourceName): ?>
                            <option value="<?= htmlspecialchars($sourceId) ?>"
                                <?= (($_GET['flt_source'] ?? '') === $sourceId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sourceName) ?>
                            </option>
                        <?php endforeach; ?>                        
                    </select>
                </label>
            </div>
            <!-- ------- -->
            <label class="desktop_helpdesk_flt_search">Поиск:&nbsp;
                    <input type="text" name="flt_search" value="<?= htmlspecialchars($_GET['flt_search'] ?? '') ?>">
                </label>
            </div>

        <!-- --------------------- - Копмонент Хелпдеск - компонент -->
        <div class="desktop_helpdesk_table">
            <?php
                //var_dump(array_keys($iHelpDataClass::getEntity()->getFields()));
                $gridOptions = new Options($gridId);               
                //------------------
                $navParams = new PageNavigation('grid_nav');
                $navParams->setRecordCount(count($iHelpRows));
                $navParams->allowAllRecords(false);
                $navParams->setPageSize((int)$gridOptions->getNavParams(['nPageSize' => 10])['nPageSize']);
                $navParams->setPageSizes($pageSizes);
                $navParams->initFromUri();
                //------------------
                $APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
                    'GRID_ID' => $gridId,
                    'ROWS'    => $iHelpRows,
                    'COLUMNS' => $iHelpColumns,
                    'PAGE_SIZES' => $pageSizes,
                    'NAV_OBJECT' => $navParams,   
                    'TOTAL_ROWS_COUNT' => count($iHelpRows),
                    'SHOW_SELECT_ALL_RECORDS_COUNTER' => true,                             
                    'SHOW_GRID_SETTINGS_MENU'   => true,
                    'SHOW_PAGINATION'           => true,
                    'ENABLE_NEXT_PAGE'          => true,                    
                    'SHOW_ACTION_PANEL'         => true,                    
                    'SHOW_PAGESIZE'             => true,
                    'SHOW_TOTAL_COUNTER'        => true,                    
                    'SHOW_ROW_CHECKBOXES'       => true,   // галка в каждой строке
                    'SHOW_CHECK_ALL_CHECKBOXES' => true,   // галка «выбрать все» в шапке
                    'SHOW_SELECTED_COUNTER'     => true,   // счётчик «выбрано: N» над таблицей                    
                    'SHOW_ROW_ACTIONS_MENU'     => false,  // включите, когда появятся actions
                    'ACTION_PANEL'              => [],
                    
                ]);
            ?>
        </div>
    </div>
</div>

<!-- --------------------- ================= - Блок вывода настроек статусов -->
<div id="desktop_helpdesk_stages" style="display: none;">
    <?php
        $factory = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1038);
        $dataClass = $factory->getDataClass();
        echo $iHelpStNodes ;
    ?>
    <!-- ------------------- -->     
    <?php
        global $USER;
        if ($USER->IsAdmin()):
    ?>
    <hr />
    <p class="desktop_helpdesk_st_link_container">
        <a class="desktop_helpdesk_stages_link"
        href="/crm/configs/status/?ACTIVE_TAB=status_tab_DYNAMIC_1038_STAGE_8" target="_blank">
            Настройка статусов
        </a>
    </p>
    <hr />
    <p class="desktop_helpdesk_st_link_container">
        <a class="desktop_helpdesk_stages_link"
        href="/crm/type/1038/list/category/0/" target="_blank">
            Полное управление смарт-процессом
        </a>
    </p>
    <?php endif; ?>
</div>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>
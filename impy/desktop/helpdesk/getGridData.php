<!-- --------------------- ================= - Получение данных вебхука IdeaLinks -->
<?php
    \Bitrix\Main\Loader::includeModule('crm');
    // ------------------
    $iHelpFactory = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1038);
    $iHelpDataClass = $iHelpFactory->getDataClass();
    // ------------- Количество на странице
    $pageSizes = [
        ['NAME' => '10', 'VALUE' => 10],
        ['NAME' => '20', 'VALUE' => 20],
        ['NAME' => '30', 'VALUE' => 30],
        ['NAME' => '50', 'VALUE' => 50],
    ];

    // ------------- Получаем текущие настроенные статусы    
    $ind = 0;
    $HelpStNodes = '';
    $iHelpStages = [];
    $iHelpStColors = [];
    foreach ($iHelpFactory->getStages(8) as $stage) {
        $ind++;
        $iHelpStages[$stage->getStatusId()] = $stage->getName();
        $iHelpStColors[$stage->getStatusId()] = $stage->getColor() ? $stage->getColor() : '#000000'; 
        $iHelpStNodes .= '<p style="color:' . $iHelpStColors[$stage->getStatusId()] . '; font-size: 1rem;">'
            . $ind . '. ' . $stage->getStatusId() . ' - ' . $stage->getName() . '</p>';
    }

    // ------------- Получаем список заявок
    $iHelpRes = $iHelpDataClass::getList([
        'select' => ['ID', 'TITLE', 'STAGE_ID', 'CREATED_TIME', 'CREATED_BY', 'UPDATED_TIME', 'UPDATED_BY',
        'UF_CRM_4_RELEASE', 'UF_CRM_4_FINGERPRINT', 'UF_CRM_4_ENV', 'UF_CRM_4_SOURCE', 'UF_CRM_4_DUP_COUNT', 
        'UF_CRM_4_MAP_FILE','UF_CRM_4_STACK', 'UF_CRM_4_DECODED_STACK', 'UF_CRM_4_SITE_USER'],
        'order'  => ['ID' => 'ASC'],
    ]);
    $iHelpList = $iHelpRes->fetchAll();   // вычитали курсор один раз и зафиксировали

    // ------------- Получим УИДы пользователей    
    $iHelpUIds = [];
    foreach ($iHelpList as $r) {
        if ($r['CREATED_BY']) $iHelpUIds[$r['ID'] . '_CREATED'] = $r['CREATED_BY'];
        if ($r['UPDATED_BY']) $iHelpUIds[$r['ID'] . '_UPDATED'] = $r['UPDATED_BY'];
    }

    // ------------- Получим список пользователей
    $iHelpUsers = [];
    if ($iHelpUIds) {
        $uIds = array_unique(array_values($iHelpUIds));
        $uRes = \Bitrix\Main\UserTable::getList([
            'filter' => ['ID' => $uIds],
            'select' => ['ID', 'NAME', 'LAST_NAME', 'LOGIN'],
        ]);
        while ($u = $uRes->fetch()) {
            $iHelpUsers[$u['ID']] = [
                'ID' => $u['ID'],
                'NAME' => trim($u['NAME'] . ' ' . $u['LAST_NAME']) ?: NULL,
                'LOGIN' => $u['LOGIN'],
            ];
        }
    }

    // ------------- Преобразуем в нужный формат
    $iHelpRows = [];
    $iHelpStFilters = [];
    $iHelpEnvFilters = [];
    $iHelpSrcFilters = [];
    // ------------- 
    foreach ($iHelpList as $row) {
        $iHelpRows[] = [
            'ID'   => $row['ID'],
            'data' => [
                'ID'          => $row['ID'],
                'TITLE'       => $row['TITLE'],
                'RELEASE'     => $row['UF_CRM_4_RELEASE'] ?: '0.0',
                'FINGERPRINT' => $row['UF_CRM_4_FINGERPRINT'] ?: 'None',
                'ENV'         => $row['UF_CRM_4_ENV'] ?: 'None',
                'SOURCE'      => $row['UF_CRM_4_SOURCE'] ?: 'None', 
                'STACK'       => $row['UF_CRM_4_STACK'] ? 'Y' : 'N',  
                'DUP_COUNT'   => $row['UF_CRM_4_DUP_COUNT'] ?: 1,                         
                'STAGE_ID'    => $row['STAGE_ID'] ?: NULL,                
                'STAGE'       => $iHelpStages[$row['STAGE_ID']] ?: NULL,
                'STAGE_CL'    => $iHelpStColors[$row['STAGE_ID']] ?: '#000000',                             
                'CREATED_ID'  => $iHelpUsers[$row['CREATED_BY']]['ID'] ?: NULL,
                'UPDATED_ID'  => $iHelpUsers[$row['UPDATED_BY']]['ID'] ?: NULL,
                'CREATED_BY'  => $iHelpUsers[$row['CREATED_BY']]['NAME'] ?: NULL,
                'UPDATED_BY'  => $iHelpUsers[$row['UPDATED_BY']]['NAME'] ?: NULL,
                'CREATED_LG'  => $iHelpUsers[$row['CREATED_BY']]['LOGIN'] ?: NULL,
                'UPDATED_LG'  => $iHelpUsers[$row['UPDATED_BY']]['LOGIN'] ?: NULL,
                'CREATED_TM'  => $row['CREATED_TIME'] ? $row['CREATED_TIME']->format('Y-m-d_H-i-s') : NULL,
                'UPDATED_TM'  => $row['UPDATED_TIME'] ? $row['UPDATED_TIME']->format('Y-m-d_H-i-s') : NULL,
                'CREATED_AT'  => $row['CREATED_TIME'] ? $row['CREATED_TIME']->format('d.m.Y H:i') : NULL,
                'UPDATED_AT'  => $row['UPDATED_TIME'] ? $row['UPDATED_TIME']->format('d.m.Y H:i') : NULL,
                'MAP_FILES'   => is_array($row['UF_CRM_4_MAP_FILE'])  ? count(array_filter($row['UF_CRM_4_MAP_FILE'])) : 0,                  
            ],
            'actions' => [],   // пока пусто, потом сюда лягут «открыть карточку» и т.п.
        ];
        // ------------- 
        $iHelpEnvFilters[] = $row['UF_CRM_4_ENV'] ?: 'None';
        $iHelpSrcFilters[] = $row['UF_CRM_4_SOURCE'] ?: 'None';
        $iHelpStFilters[$row['STAGE_ID']] = $iHelpStages[$row['STAGE_ID']] ?? NULL;
    }
    // ------------- Получим список фильтров
    $iHelpStFilters = array_values(array_unique(array_filter($iHelpStFilters, fn($v) => $v !== NULL)));
    $iHelpSrcFilters = array_values(array_unique(array_filter($iHelpSrcFilters, fn($v) => $v !== NULL)));
    $iHelpEnvFilters = array_values(array_unique(array_filter($iHelpEnvFilters, fn($v) => $v !== NULL)));  

    // ------------- Установка цвета строки по статусу
    foreach ($iHelpRows as &$row) {
        $color = (string)($row['data']['STAGE_CL'] ?? '');
        // ---- страховка: пропускаем только валидный hex, чтобы мусор не утёк в HTML
        if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
            foreach ($row['data'] as $key => &$val) {
                if ($key === 'STAGE_CL' || $key === 'ID' || $key === 'SELECT') continue;
                $val = '<span style="color:' . $color . '">'
                    . htmlspecialchars((string)$val) . '</span>';
            }
            unset($val);
        }
    }
    unset($row);

    // ------------- Определение колонок грида
    $iHelpColumns = [
        ['id' => 'ID',          'name' => 'ID',                 'default' => true,  'prevent_default' => false,  'sort' => 'ID'],
        ['id' => 'TITLE',       'name' => 'Сообщение',          'default' => true,  'prevent_default' => false,  'sort' => 'TITLE'],
        ['id' => 'STAGE',       'name' => 'Статус',             'default' => true,  'prevent_default' => false],
        ['id' => 'ENV',         'name' => 'Окружение',          'default' => true,  'prevent_default' => false], 
        ['id' => 'RELEASE',     'name' => 'Релиз',              'default' => true,  'prevent_default' => false],       
        ['id' => 'SOURCE',      'name' => 'Источник',           'default' => true,  'prevent_default' => false], 
        ['id' => 'DUP_COUNT',   'name' => 'Дубли',              'default' => true,  'prevent_default' => false],       
        ['id' => 'STACK',       'name' => 'Стек',               'default' => true,  'prevent_default' => false],
        ['id' => 'MAP_FILES',   'name' => 'Файлы',              'default' => true,  'prevent_default' => false],
        ['id' => 'FINGERPRINT', 'name' => 'Ключ',               'default' => true,  'prevent_default' => false],
        ['id' => 'CREATED_AT',  'name' => 'Дата создания',      'default' => true,  'prevent_default' => false],
        ['id' => 'UPDATED_AT',  'name' => 'Дата обновления',    'default' => true,  'prevent_default' => false],
        ['id' => 'UPDATED_BY',  'name' => 'Обновил',            'default' => true,  'prevent_default' => false],
        ['id' => 'CREATED_BY',  'name' => 'Создал',             'default' => false, 'prevent_default' => false],        
        ['id' => 'CREATED_TM',  'name' => 'Время создания',     'default' => false, 'prevent_default' => false],
        ['id' => 'UPDATED_TM',  'name' => 'Время обновления',   'default' => false, 'prevent_default' => false],        
        ['id' => 'STAGE_ID',    'name' => 'ID Статуса',         'default' => false, 'prevent_default' => false],
        // ['id' => 'CREATED_LG',  'name' => 'Логин создавшего',   'default' => false, 'prevent_default' => false],
        // ['id' => 'UPDATED_LG',  'name' => 'Логин обновления',   'default' => false, 'prevent_default' => false,
        // ['id' => 'CREATED_ID',  'name' => 'ID создавшего',      'default' => false, 'prevent_default' => false],
        // ['id' => 'UPDATED_ID',  'name' => 'ID обновления',      'default' => false, 'prevent_default' => false],        
        // ['id' => 'STAGE_CL',    'name' => 'Цвет',               'default' => false, 'prevent_default' => false],
    ];

    
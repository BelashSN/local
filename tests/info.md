Смарт-процесс — создаём новый (тогда какое название и состав полей: fingerprint, стек, env, счётчик дубликатов, статус?) или в существующем? Ф"манж0л. Какой entityTypeId?
Формат входящего payload от IdeaLinks — вы определяете его сами, или мне предложить структуру (поле/строка, стек, message, env, release, sourcemap-ref) на согласование?
Вебхук — входящий REST от имени какого пользователя? Создать отдельного технического пользователя под вебхук или от вашего?
Хелпдеск — вы имеете в виду штатный модуль «Техподдержка» (helpdesk) коробки или задачи (crm/tasks)? Какая связь: один хелпдеск-тикет на fingerprint или на группу?
Sourcemap — хранить в чём: Диск Битрикс, инфоблоки или просто файлы на сервере? И как определяется маппинг release → файл карты?
Компонент — для какого сайта/шаблона в local: страницы в списке старого шаблона или отдельный шаблон под API-страницы?


\Bitrix\Main\Diag\Debug::writeToFile($this->arParams, 'arParams', '/local/debug.log');

<?php
\Bitrix\Main\Diag\Debug::writeToFile($arParams, 'arParams', '/local/debug.log');
?>

    
\Bitrix\Main\Diag\Debug::writeToFile(
    array_keys($iHelpDataClass::getEntity()->getFields()),
    'iHelpFields',
    '/local/debug.log'
);


iHelpFields:
Array
(
    [0] => ID
    [1] => XML_ID
    [2] => TITLE
    [3] => CREATED_BY
    [4] => UPDATED_BY
    [5] => MOVED_BY
    [6] => CREATED_TIME
    [7] => UPDATED_TIME
    [8] => MOVED_TIME
    [9] => CATEGORY_ID
    [10] => OPENED
    [11] => STAGE_ID
    [12] => PREVIOUS_STAGE_ID
    [13] => BEGINDATE
    [14] => CLOSEDATE
    [15] => COMPANY_ID
    [16] => COMPANY
    [17] => CONTACT_ID
    [18] => CONTACT
    [19] => OPPORTUNITY
    [20] => IS_MANUAL_OPPORTUNITY
    [21] => TAX_VALUE
    [22] => CURRENCY_ID
    [23] => OPPORTUNITY_ACCOUNT
    [24] => TAX_VALUE_ACCOUNT
    [25] => ACCOUNT_CURRENCY_ID
    [26] => MYCOMPANY_ID
    [27] => MYCOMPANY
    [28] => SOURCE_ID
    [29] => SOURCE_DESCRIPTION
    [30] => WEBFORM_ID
    [31] => UF_CRM_4_FINGERPRINT
    [32] => UF_CRM_4_STACK
    [33] => UF_CRM_4_ENV
    [34] => UF_CRM_4_DUP_COUNT
    [35] => UF_CRM_4_RELEASE
    [36] => UF_CRM_4_MAP_FILE
    [37] => ASSIGNED_BY_ID
    [38] => STAGE
    [39] => ASSIGNED
    [40] => CONTACT_BINDINGS
    [41] => PRODUCT_ROWS
    [42] => OBSERVERS
    [43] => LAST_ACTIVITY_BY
    [44] => LAST_ACTIVITY_TIME
    [45] => LAST_COMMUNICATION_TIME
    [46] => LAST_COMMUNICATION_CALL_TIME
    [47] => LAST_COMMUNICATION_EMAIL_TIME
    [48] => LAST_COMMUNICATION_IMOL_TIME
    [49] => LAST_COMMUNICATION_WEBFORM_TIME
)
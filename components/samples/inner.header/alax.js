// ------------------ ================ - Глобальные переменные модуля
var arParams = [];
var arResult = [];
var menuAviabled;
var menuEnabled = false;

// ------------------ ================ - При полной загрузке страницы
BX.ready(() => {   
    // ----------------------------- - По-умолчанию меню файлов недосупно      
    BX.addClass(BX("samples_inner_button_menu"), "lock_header_button_menu");
    BX.addClass(BX("params_inner_button_menu"), "work_header_button_menu");
    
    // ----------------------------- - Получим параметры и результат копмонента
    arParams = BX.message("arParams");
    arResult = BX.message("arResult");

    // ----------------------------- - Загрузим доступность меню файлов
    const isMenuAviabled = (arParams["SHOW_PARAMS_MENU"] == "Y") && (arParams["ACTIVE_FILES_MENU"] == "Y") && arResult["isFileDatas"];
    // --------------
    const tmpMenuAviabled = !isMenuAviabled 
    ? arParams["ACTIVE_FILES_MENU"] == "Y" 
    : sessionStorage.getItem("menuBx24FilesAviabled") || undefined;
    // --------------
    if (tmpMenuAviabled !== undefined) menuAviabled = JSON.parse(tmpMenuAviabled);
    if (tmpMenuAviabled !== undefined) setAviableMenu();

    // ----------------------------- - Если данные получим, разрешим меню файлов
    menuEnabled = arResult["isFileDatas"] && (arParams["ACTIVE_FILES_MENU"] == "Y");
    if(menuEnabled) BX.addClass(BX("samples_inner_button_menu"), "work_header_button_menu");

    // ----------------------------- - Событие (глобальное) - ajax обновление списка меню
    BX.addCustomEvent("globalUpdateMenu", function(eventData) {       
        /* -------------------- - Проверим режим ajax и включение меню файлов */
        if(arParams["AJAX_MODE"] != "Y") return;
        if(arParams["ACTIVE_FILES_MENU"] != "Y") return;

        /* -------------------- - Обновим заголовок страницы из переданного параметра */
        if((arParams["SHOW_HEADER_TEXT"] == "Y") && eventData.data["header"])
            BX("samples_inner_header_text").innerText = eventData.data["header".trim()];

       /*  -------------------- - Установим папки просмотра файлов (если не переданы - по-умолчанию) */
        let filesPatches = (eventData.data["patches"]).trim() === "" 
            ? arResult["classPathches"] : eventData.data["patches"].trim();

       /*  -------------------- - Запрос ajax.post */
        BX.ajax.post(
            arResult["SCRIPT_AJAX"],
            { Files_Patches: filesPatches },
            (respData) => {
                /* -------------------- - Если получен результат, включим меню файлов */
                menuEnabled = (arParams["ACTIVE_FILES_MENU"] == "Y");                        
                BX.addClass(BX("samples_inner_button_menu"), "work_header_button_menu");

                /* -------------------- - расшифруем и сохраним полученный результат */
                let curResult = JSON.parse(respData);
                arResult["fileNames"] = curResult["fileNames"];
                arResult["fileDatas"] = curResult["fileDatas"];
                
                //------------------ - Очистим форму меню файлов
                menuList = "";
                /* -------------------- - Если получен пустой результат, отключим меню файлов */
                if(Object.entries(curResult["fileNames"]).length === 0) {
                    menuEnabled = false;
                    BX.removeClass(BX("samples_inner_button_menu"), "work_header_button_menu");
                }
                /* -------------------- - Иначе, заполним форму меню файлов */
                else for (let [fKey, fValue] of Object.entries(arResult["fileNames"])) 
                    menuList += "<li id='" + fKey + "' onclick='openHeaderMenu(this)'>" + fValue + "</li> ";

                /* -------------------- - Применим форму меню файлов */
                BX("samples_inner_menu_dropdown").innerHTML = menuList;
            }
        );
    });

    
    // ------------------ ================ // - Установка режима меню доступности меню файлов
    function setAviableMenu() {
        /* -------------------- - */ 
        if(menuAviabled) { 
            if (BX("samples_inner_button_menu")) BX.show(BX("samples_inner_button_menu"));
            if (BX("VisibleFl")) BX("VisibleFl").innerText = "Скрыть меню файлов";
        } else {
            if (BX("samples_inner_button_menu")) BX.hide(BX("samples_inner_button_menu"));
            if (BX("VisibleFl")) BX("VisibleFl").innerText = "Показать меню файлов";
        }
    };

     // ------------------ ================ // - Событие - нажатие меню доступности меню файлов
    BX.Event.bind(BX("VisibleFl"), "click", (e) => {
        /* -------------------- - */ 
        menuAviabled = !menuAviabled;
        /* -------------------- - */ 
        setAviableMenu();
        if (!isMenuAviabled) return;
        sessionStorage.setItem("menuBx24FilesAviabled", menuAviabled);
    });

    // ------------------ ================ // - Событие - нажатие кнопки меню, откроем форму меню
    BX.Event.bind(BX("params_inner_button_menu"), "click", (e) => {
        /* -------------------- - */ 
        if(BX.isNodeHidden(BX("params_inner_menu_dropdown")))
            BX.show(BX("params_inner_menu_dropdown"));
        /* -------------------- - */
        else BX.hide(BX("params_inner_menu_dropdown"));
    });
    
    // ------------------ ================ // - Событие - нажатие кнопки меню, откроем форму меню
    BX.Event.bind(BX("samples_inner_button_menu"), "click", (e) => {
        /* -------------------- - */
        if(!menuEnabled) return;
        /* -------------------- - */
        else if(BX.isNodeHidden(BX("samples_inner_menu_dropdown")))
            BX.show(BX("samples_inner_menu_dropdown"));
        /* -------------------- - */
        else BX.hide(BX("samples_inner_menu_dropdown"));
    });
    
    // ------------------ ================ // - Событие - нажатие любого места страницы, кроме формы меню файлов
    BX.bind(window, "click", (e) => {
        if(e.target.id !== "samples_inner_button_menu") 
            BX.hide(BX("samples_inner_menu_dropdown"));	
        if(e.target.id !== "params_inner_button_menu") 
            BX.hide(BX("params_inner_menu_dropdown"));
    });
    
});

// ------------------ ================ // - Обработка выбора файла в меню - открытие окна содержимого файла
function openHeaderMenu(e) {
    /* -------------------- - Проверим наличие содержимого файла */ 
    if(!arResult["fileDatas"][e.id]) return;

    //------------------ // - Преобразуем содержимое файла в читаемый формат
    let curFileData =arResult["fileDatas"][e.id]
    .replaceAll("	", "&nbsp;&nbsp;&nbsp;&nbsp;")
    .replaceAll("    ", "&nbsp;&nbsp;&nbsp;&nbsp;")
    .replaceAll("<", "&lt;") .replaceAll(">", "&gt;")
    .replaceAll("\n", "<br>"); 

    /* -------------------- - Откроем окно содержимого файла */
    let dialogPopup  = new BX.CDialog({                        
        "draggable": true,
        "resizable": true,
        "content": curFileData,
        "buttons": [BX.CDialog.btnClose],
        "title": "Содержимое файла" + (!arResult["fileNames"][e.id] ? "..." : ": " + arResult["fileNames"][e.id])
    });
    
    /* -------------------- - Закроем форму меню */
    BX.hide(BX("samples_inner_menu_dropdown"));
    dialogPopup.Show();
}

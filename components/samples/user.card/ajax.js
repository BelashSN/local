BX.ready(() => {
    /* --------------------------- Событие (глобальное) - При выборе пользователя -- */
    BX.addCustomEvent("globalUserCardCangeId", (eventData) => { 
        //------------------
        if(!eventData.data.user_id) return;
        else if(!eventData.data.template) return;

        //------------------ // - определим текущие параметры
        var tmpName = eventData.data.template.replace(".", "");
        //------------------
        var addSel = "-" + tmpName;
        var arParams = BX.message("arParams_" + tmpName);
        var arResult = BX.message("arResult_" + tmpName);
        //------------------
        if(!(arParams["AJAX_MODE"] && arParams["AJAX_MODE"] === "Y")) return;
        if(!(arResult["TEMLLATE_NAME"] && arResult["TEMLLATE_NAME"] === eventData.data.template)) return;

        //------------------ // - сохраним новый Id в coockie
        arResult["USER_ID"] = eventData.data.user_id;

        //------------------ // - post-запрос по новому Id    
        BX.ajax.post(
            arResult["AJAX_PHP_PATH"],
            { queryData: JSON.stringify(arResult) }, 
            (respData) => {                    
                //------------------ // - сохраним json-ответ сервера
                arResult = JSON.parse(respData);
                //------------------
                ////////////////////if(arResult["LOGIN"] === "nikolay2") arResult["ERROR"] = "its test error: ---";

                //------------------ // - если есть ошибка сообщим и изменим содержимое страницы
                if(arResult["ERROR"]) { 
                     eventData = { template: tmpName, msgText: arResult["ERROR"] };
                     BX.onCustomEvent("globalUserCardEroorMessage", eventData);
                     delete arResult["ERROR"];
                }
                //------------------ // - нет ошибок - выведем результат и изменим содержимое страницы
                else {                     
                    BX.removeClass(BX("samples_user_card_id" + addSel), "samples_user_lock" + addSel); 
                    BX.removeClass(BX("samples_user_card_email_id" + addSel), "samples_user_hide" + addSel);
                    BX.removeClass(BX("samples_user_card_login_label_id" + addSel), "samples_user_hide" + addSel);
                    BX.removeClass(BX("samples_user_card_email_label_id" + addSel), "samples_user_hide" + addSel);
                    //------------------                                                                               
                    BX("samples_user_card_login_id" + addSel).innerText = arResult["LOGIN"];
                    BX("samples_user_card_email_id" + addSel).innerText = arResult["EMAIL"];
                    BX("samples_user_card_avatar_id" + addSel).src = arResult["PERSONAL_PHOTO_SRC"];
                    BX("samples_user_card_name_id" + addSel).innerText = arResult["NAME"] + " " + arResult["LAST_NAME"];     
                }
            }
        );
    });

    /* --------------------------- Событие (глобальное) - ******** -- */
    BX.addCustomEvent("globalUserCardEroorMessage", (eventData) => {
        //------------------
        if(!eventData.data.msgText) return;
        else if(!eventData.data.template) return;
        //------------------
        var addSel = "-" + eventData.data.template.replace(".", "");
        //------------------
        BX.addClass(BX("samples_user_card_id" + addSel), "samples_user_lock" + addSel);
        BX.addClass(BX("samples_user_card_email_id" + addSel), "samples_user_hide" + addSel);
        BX.addClass(BX("samples_user_card_login_label_id" + addSel), "samples_user_hide" + addSel);
        BX.addClass(BX("samples_user_card_email_label_id" + addSel), "samples_user_hide" + addSel);                  
        //------------------  
        BX("samples_user_card_name_id" + addSel).innerText = eventData.data.msgText;
        BX("samples_user_card_avatar_id" + addSel).src =  BX.message("defaultPhotoCrs");
    });
});
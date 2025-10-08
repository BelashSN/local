BX.ready(() => {
    //------------------ // - если есть ошибка - сообщим
    let arResultStart = BX.message("arResult_horizontal");
    if(arResultStart["ERROR"]) {
        BX.hide(BX("samples_user_card_email_label_id-horizontal"));
        BX.addClass(BX("samples_user_card_id-horizontal"), "samples_user_lock");
        delete arResultStart["ERROR"];
    }
        
    /* --------------------------- При клике на фото пользователя -- */
    document.querySelectorAll(".samples_user_card_avatar_img-horizontal").forEach((item) => {
        BX.Event.bind(item, "click", (e) => {
            let arResult = BX.message("arResult_horizontal");
            window.open(arResult["PERSONAL_PHOTO_SRC"], "_blank");
        });
    });
        
    /* --------------------------- При клике на email пользователя -- */
    BX.Event.bind(BX("samples_user_card_email_id-horizontal"), "click", (e) => {
        let arResult = BX.message("arResult_horizontal");
        alert("Отпарвлено на: " + arResult["EMAIL"]);
        e.preventDefault();
    });
});
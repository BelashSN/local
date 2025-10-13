//------------------ ================= - Глобальные переменные
var contactsId = []; // - Список добавленных контактов

//------------------ ================= - Создание диалога выбора с динамическим наполнением
var dialogEntity = new BX.UI.EntitySelector.Dialog({
    targetNode: BX("contact_select_button"),
    context: "MY_PAGE_CONTEXT",   
    enableSearch: true,
    multiple: false,
    searchOptions: {
            allowCreateItem: false
    }, 	
    entities: [
        {
            id: "contact",
            dynamicLoad: true,
            dynamicSearch: true
        }, 
    ],
    tabs: [ { id: "project", title: "Группы" } ],
    //------------------ - Событие: при выборе контакта
    events: {
        "Item:onSelect": (event) => {
            const selectedItem = event.getData();
            if(!contactsId.includes(selectedItem.item.id)) {
                const newContLink = BX.create("a", {
                    attrs: {
                        href: selectedItem.item.link,
                        className : "contact_select_links",
                    },
                    text: "(" + selectedItem.item.id 
                    + ") " + selectedItem.item.title.text
                    + ". " + selectedItem.item.subtitle.text 
                });
                //------------------ - Доавление ссылки в список
                BX.append(newContLink, BX("contact_select_body"));
                contactsId.push(selectedItem.item.id);
            }
        },
    }
});

//------------------ ================= - событие: при полной загрузке страницы 
BX.ready(() => {
    //------------------ - Инициализируем событие: клик по кнопке "добавить"
    BX("contact_select_button").addEventListener("click", () => { 
        dialogEntity.show();            
    });
});
<!-- --------------------- ================= - Подключение bitrix-header -->
<?php
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
	$APPLICATION->SetTitle("Тест выбора контакта...");
    //------------------
	CJSCore::Init(array("window", "ajax", "jquery3"));
	\Bitrix\Main\UI\Extension::load("ui.entity-selector");
?>

<!-- --------------------- ================= - !!!!! -->
<style>
    .contact_select_links {
        display: block;
        margin-top: 20px;
    }
</style>

<!-- --------------------- ================= - !!!!! -->
<div id="contact_select_body">
    <button id="contact_select_button">Добавить в список</button>
</div>

<!-- --------------------- ================= - !!!!! -->
 <script>
    //------------------ =================
    var contactsId = [];

    //------------------ =================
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
        //------------------ 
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
                    BX.append(newContLink, BX("contact_select_body"));
                    contactsId.push(selectedItem.item.id);
                }
            },
        }
	});
    
    //------------------ =================
    BX.ready(() => {
        //------------------ //------------------
        BX("contact_select_button").addEventListener("click", () => { 
            dialogEntity.show();            
        });
    });
 </script>

<!-- --------------------- ================= - Подключение bitrix-footer -->
<?php 
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); 
?>
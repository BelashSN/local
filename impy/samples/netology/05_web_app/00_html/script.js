//---------------- // ------------------ - Глобальные переменные
var dadata = "";
const submitElm = document.getElementById("netology_submit");
const elmRes = document.getElementById("netology_homeworks_text");
const elmCap = document.getElementById("netology_homeworks_caption");
const blockRes = document.getElementById("netology_homeworks_result");

//---------------- // ------------------ - Событие: При нажатии кнопки submit
submitElm.addEventListener("click", (event) => { 
    //------------------ - Отменим стандартную процедуру
    event.preventDefault();

    //------------------ - Параметры результата по-умолчанию
    var respOk = true;
    var txtRes = "Неизвестная ошибка...";

    //------------------ - Подготовим элементы и включим индикацию запроса
    submitElm.value = "Идет запрос...";
    submitElm.classList.add("netology_submit_process");
    blockRes.classList.remove("netology_homeworks_error");
    elmRes.innerHTML = "<pre style='white-space: pre-wrap;'>Ожидайте выполнения запроса...</pre>";

    //------------------ - Подготовим и выполним Post-запрос
    var url = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/country";		
    var query = (document.getElementById("netology_country_code").value).toUpperCase();
    //------------------
    var options = {
        method: "POST",
        mode: "cors",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "Authorization": "Token " + JSON.parse(atob(atob(dadata)))["token"]
        },
        body: JSON.stringify({query: query})
    }	
    
    //------------------ - Получим результат запроса
    fetch(url, options)
    .then((response) => {
        respOk = response.ok; 
        return response.text();
    })
    //------------------ - если результат получен 
    .then((result) => {         
        curRes = JSON.parse(result);
        txtRes = JSON.stringify(curRes, undefined, 4);	
        //------------------ - если результат содержит ошбки, применим их
        if (!respOk) throw new Error(txtRes);
        if (!curRes.suggestions.length) throw new Error("Страна по указанным данным не обнаружена...");
        //------------------ - выведем результат
        setTimeout(() => {
            submitElm.value = "Запросить данные";				           
            elmCap.innerHTML = "Результат выполнения запроса:";
            submitElm.classList.toggle("netology_submit_process");
            elmRes.innerHTML = "<pre style='white-space: pre-wrap;'>" + txtRes + "</pre>";	
        }, 500);		
    })
    //------------------ - если получена ошибка
    .catch((errMsg) => {
        setTimeout(() => {
            submitElm.value = "Запросить данные";
            elmCap.innerHTML = "Ошибка выполнения запроса:";
            submitElm.classList.toggle("netology_submit_process");
            blockRes.classList.add("netology_homeworks_error");	
            //------------------ - выведем ошибку
            let txtErr = (errMsg.message.replace("Error: ", "Error: <br>"))+ "</pre>";
            elmRes.innerHTML = "<pre style='white-space: pre-wrap;'>" + txtErr + "</pre>";				
        }, 500);		
    });	
});


//BX.ready(() => {
    //---------------- // ------------------ - Клик по стандартному элементу левого меню
    function roundedRowClick(e) {
        //------------------
        let queryString = window.location.search;
        let urlParams = new URLSearchParams(queryString);

        //------------------
        BX.removeClass(BX("samples_components_result_block"), "components_result_error");

        //------------------ - текст
        if(urlParams.get("example") === e.dataset["dir"])  urlParams.delete("example");
        //------------------ - текст
        else urlParams.set("example", e.dataset["dir"]);
        
        //------------------ - текст
        let location = window.location;
        let search = urlParams.toString();
        search = (search.trim().length > 0) ? "?" + search : "";
        window.location = location.protocol + '//' + location.host + location.pathname + search;
    };   
//});
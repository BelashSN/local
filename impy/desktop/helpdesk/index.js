// ------------------ ================ - Окно настроек статусов - SidePanel.Instance
function openStagesSlider() {
  BX.SidePanel.Instance.open("custom_helpdesk_stages", {
    width: 500,
    cacheable: false,
    contentCallback: function (slider) {
      // -------------- Берем готовый HTML из вашего скрытого блока на странице
      const stagesHtml = BX("desktop_helpdesk_stages").innerHTML;
      // -------------- Оборачиваем в стандартную верстку слайдера Битрикс24
      return `
        <div class="ui-slider-page">
            <div class="ui-slider-header">
                <div class="ui-slider-title">Статусы IdeaLinks хелпдеск</div>
            </div>
            <div class="ui-slider-content-box" >
                ${stagesHtml}
            </div>
        </div>`;
    },
  });
}

// ------------------ ================ - Изменение кнопки фильтра по гл.статусам
function toggleWorkFilter() {
  let checked = BX('desktop_helpdesk_work_btn').dataset.checked !== 'true';
  BX('desktop_helpdesk_work_btn').dataset.checked = checked ? 'true' : 'false';
  BX("desktop_helpdesk_work_btn").innerHTML = checked ? '🟢 Рабочие' : '⚪ Рабочие';
}

// ------------------ ================ - При полной загрузке страницы
BX.ready(() => {
  // ---------------- ---------------- - Колонки таблица Grid
  const headCells = document.querySelectorAll('.desktop_helpdesk_table thead th');
  const colIds = Array.from(headCells).map(th => th.dataset.name || null);

  // ================   Открытие карточки записи + блокировка чекбокса на ячейках  ================
  document.querySelector('.desktop_helpdesk_table tbody').addEventListener('click', (e) => {
    e.stopPropagation();
    // ----- ищем ячейкипервая ячейка — чекбокс
    const cell = e.target.closest('td');
    if (!cell) return;
    // ----- если у ячейки нет имени
    const colId = colIds[cell.cellIndex];    
    if (!colId) return;
    // ----- если первая ячейка — чекбокс
    const cb = cell.querySelector('input[type="checkbox"]');
    if (cb) return;
    // ----- остальные ячейки — откроем карточку записи
    const id = cell.closest('tr').dataset.id;
    BX.SidePanel.Instance.open('/crm/type/1038/details/' + id + '/', { allowChangeHistory: false });
  });  
});
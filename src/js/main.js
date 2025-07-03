import Alpine from "alpinejs";
import flatpickr from "flatpickr";

import DataTable from "datatables.net-dt";
import "datatables.net-responsive/js/dataTables.responsive.mjs";
import "datatables.net-buttons/js/dataTables.buttons.min.mjs";
import "datatables.net-buttons/js/buttons.html5.mjs";
import "datatables.net-buttons/js/buttons.print.mjs";
import "datatables.net-buttons/js/buttons.colVis.mjs";

let tableElement = document.querySelector(".table");
let datePicker = document.querySelector(".datepicker");
let searchLabel = tableElement ? tableElement.getAttribute("data-search-label") : null;

let table = new DataTable("#myTable", {
    dom: '<"top-wrapper"<"button-container"B>f>rtip',

    buttons: [
        {
            text: "Filter",
            className: "dt-filter",
            action: function () {
                alert("Filter button clicked!");
            },
        },
        {
            text: "Last 30 days",
            className: "dt-month",
            action: function () {
                alert("soon");
            },
        },
        { extend: "csv", text: "Export" },
    ],
    order: [],
    scrollX: true,
    responsive: false,
    lengthChange: false,
    searching: true,
    paging: false,
    info: false,
    language: {
        search: searchLabel,
    },
});

let tableRange = new DataTable("#tableRange", {
    dom: '<"top-wrapper"<"button-container"B>f>rt<"bottom-wrapper"ilp>',
    language: {
        info: "_START_ - _END_ of _TOTAL_",
        infoFiltered: "",
        infoEmpty: "0-0 of 0",
        infoPostFix: "",
        lengthMenu: "Show entries _MENU_",
        search: searchLabel,
    },
    buttons: [
        { extend: "csv", text: "Export" },
        {
            text: "Add new",
            className: "dt-add-new",
            action: function () {
                alert("soon!");
            },
        },
    ],
    order: [],
    scrollX: true,
    responsive: false,
    lengthChange: true,
    pageLength: 10,
    searching: true,
    paging: true,
    info: true,
});

if (tableElement) {
    if (tableElement.contains(datePicker)) {
        let buttonContainer = document.querySelector(".button-container");
        let dateInput = document.createElement("input");
        dateInput.type = "text";
        dateInput.placeholder = "Select date";
        dateInput.className = "form-flatpickr";
        buttonContainer.appendChild(dateInput);
    }
}

let tableNav = new DataTable("#table-nav", {
    // B – buttons,
    // l – "entries per page",
    // f – search field
    // dom bottom-wrapper near remove - if paging/info true
    dom: '<"top-wrapper"Bf>rt<"bottom-wrapper"ilp>',
    language: {
        info: "_START_ - _END_ of _TOTAL_",
        infoFiltered: "",
        infoEmpty: "0-0 of 0",
        infoPostFix: "",
        lengthMenu: "Show entries _MENU_",
        search: searchLabel,
    },
    buttons: [
        // 'copy',
        // 'excel',
        {
            text: "Filter",
            className: "dt-filter",
            action: function () {
                // alert('');
            },
        },
        {
            text: "Last 30 days",
            className: "dt-month",
            action: function () {
                alert("soon");
            },
        },
        { extend: "csv", text: "Export" },
    ],
    order: [],
    scrollX: true,
    responsive: false,
    lengthChange: true,
    pageLength: 10,
    searching: true, // hidden search field
    paging: true,
    info: true,
});

let tableTabs = new DataTable("#table-tabs", {
    // B – buttons,
    // l – "entries per page",
    // f – search field
    // dom bottom-wrapper near remove - if paging/info true
    dom: '<"top-wrapper"Bf>rt<"bottom-wrapper-"ilp>',
    language: {
        info: "_START_ - _END_ of _TOTAL_",
        infoFiltered: "",
        infoEmpty: "0-0 of 0",
        infoPostFix: "",
        lengthMenu: "Show entries _MENU_",
        search: searchLabel,
    },
    buttons: [
        // 'copy',
        // 'excel',
        {
            text: "Filter",
            className: "dt-filter",
            action: function () {
                alert("soon");
            },
        },
        {
            text: "Last 30 days",
            className: "dt-month",
            action: function () {
                alert("soon");
            },
        },
        { extend: "csv", text: "Export" },
    ],
    order: [],
    scrollX: true,
    responsive: false,
    lengthChange: false,
    pageLength: 10,
    searching: true, // hidden search field
    paging: false,
    info: false,
});

var searchInput = document.querySelector(".dt-empty-footer .dt-input");
if (searchInput) {
    searchInput.placeholder = "Search";
}

flatpickr(".form-flatpickr", {
    dateFormat: "Y.m.d",
    mode: "range",
    altInput: true,
    allowInput: true,
    altFormat: "M j, Y",
    locale: {
        rangeSeparator: " - ",
        firstDayOfWeek: 1,
    },
    onChange: function (selectedDates) {
        if (selectedDates.length === 2) {
            filterByDateRange(selectedDates[0], selectedDates[1]);
        } else {
            tableRange.search("").draw();
        }
    },
});

function filterByDateRange(startDate, endDate) {
    let dateColumnIndex = Array.from(datePicker.querySelectorAll("thead th")).findIndex((th) => th.classList.contains("dt-type-date"));

    if (dateColumnIndex === -1) {
        console.warn("Data column with class 'dt-type-date' not found.");
        return;
    }

    tableRange.rows().every(function () {
        let rowData = this.data();
        let rowDate = new Date(rowData[dateColumnIndex]);

        if (rowDate >= startDate && rowDate <= endDate) {
            this.node().style.display = "";
        } else {
            this.node().style.display = "none";
        }
    });
}

window.Alpine = Alpine;

Alpine.start();

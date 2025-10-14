
$(document).ready(function () {
    // Initialize Select2 for fields outside of modals
    $('select.select2').each(function () {
        // Only initialize if not inside a modal
        if ($(this).closest('.modal').length === 0) {
            $(this).select2();
        }
    });
});

// Dynamically initialize Select2 inside modals

$(document).on('shown.bs.modal', '.modal', function () {
    $(this).find('select.select2').each(function () {
        // Destroy if already initialized
        if ($(this).hasClass("select2-hidden-accessible")) {
            $(this).select2('destroy');
        }
        // Re-initialize with modal as dropdown parent
        $(this).select2({
            dropdownParent: $(this).closest('.modal')
        });
    });
});




flatpickr(".flatpickr-date, .flatpickr-validation", {
    dateFormat: "Y-m-d",
    disableMobile: true,
    allowInput: true,
    minDate: "today" // <-- this restricts selection to today and future only
});



// this script for autocomplete= off  every input field

document.addEventListener("DOMContentLoaded", function () {
    flatpickr(".flatpickr-date", {
        dateFormat: "Y-m-d",
        disableMobile: true // <-- Force Flatpickr UI on all devices
    });
    document.querySelectorAll("input").forEach(function (input) {
        input.setAttribute("autocomplete", "off");
    });
});



// date range
$(function() {

    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    cb(start, end);

});




$(document).ready(function () {
    //  Initialize Select2 for dropdowns
    $('select.select2').select2();

    //  Initialize DataTable
    $('.datatables-ajax').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf'],
        pageLength: 10,
        ordering: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search ..."
        }
    });

    // Toastr options
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
    };
});


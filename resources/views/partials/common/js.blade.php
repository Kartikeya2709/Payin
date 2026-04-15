<script src="{{ asset('assets/vendor/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/flatpickr/dist/flatpickr.min.js') }}"></script>
<script>
    var datepicker = $.fn.datepicker.noConflict(); // return $.fn.datepicker to previously assigned value
    $.fn.bootstrapDP = datepicker;                 // give $().bootstrapDP the bootstrap-datepicker functionality
</script>
<script>
    $(".flatpickr").flatpickr({
        defaultDate : "today",
        dateFormat: "Y-m-d"
    });
    $(".flatpickr_blank").flatpickr({
        dateFormat: "Y-m-d"
    });
    const oneMonthFromNow = new Date();
    oneMonthFromNow.setMonth(oneMonthFromNow.getMonth() - 1);

    // Convert oneMonthFromNow to a string in YYYY-MM-DD format
    const minDateFormatted = oneMonthFromNow.toISOString().split("T")[0];
    $(".flatpickr_oneMonth_range").flatpickr({
        mode: "range",
        // maxDate: "today",
        // minDate: minDateFormatted,
        defaultDate : "today",
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            // Validate the selected range
            if (selectedDates.length === 2) {
                const [startDate, endDate] = selectedDates;
                const differenceInDays = (endDate - startDate) / (1000 * 60 * 60 * 24); // Calculate difference in days
                
                // Check if the range exceeds 30 days
                if (differenceInDays > 50) {
                    alert_toast("You cannot select a range longer than 30 days.","warning");
                    instance.setDate(new Date()); // Clear the selection
                }
            }
        },
        
    });
</script>
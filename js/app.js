document.querySelectorAll('.status-form select').forEach(function (select) {
    select.addEventListener('change', function () {
        select.form.submit();
    });
});

document.querySelectorAll('[data-print]').forEach(function (button) {
    button.addEventListener('click', function () {
        window.print();
    });
});

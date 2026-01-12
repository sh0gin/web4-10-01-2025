$(() => {

    $("#choise-user").on('change', function(elem) {
        window.location.replace(`http://web4-10-01-2025/course-admin/user?id=${$(this).val()}`);
        elem.preventDefault();
        
    })
})
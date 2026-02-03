$(document).on('click', '.editMenu', function () {
    var menuId = $(this).data('id');
    $.ajax({
        url: '/menus/' + menuId + '/edit', // Endpoint to fetch modal content
        method: 'GET',
        success: function (data) {
            $('#EditMenuModal .modal-content').html(data); // Populate modal with response
        },
        error: function () {
            alert('Failed to load data.');
        }
    });
});

$(function () {
  function loadItems() {
    $.get('?route=items/list', function (data) {
      $('#list').empty();
      data.forEach(item => {
        $('#list').append(`
          <li>
            <strong>${item.name}</strong> - $${item.price}
            <div class="actions">
              <button class="edit"
                data-id="${item.id}"
                data-name="${item.name}"
                data-price="${item.price}">
                Edit
              </button>
              <button class="delete" data-id="${item.id}">
                Delete
              </button>
            </div>
          </li>
        `);
      });
    });
  }
  $('#save').click(function () {
    const name = $('#name').val().trim();
    const price = $('#price').val().trim();
    $('#status').text('Saving...');
    $.post('?route=items/store', { name, price })
      .done(() => {
        $('#name').val('');
        $('#price').val('');
        $('#status').text('Item created');
        loadItems();
      })
      .fail(xhr => {
        $('#status').text(xhr.responseJSON?.error || 'Error');
      });
  });
  $(document).on('click', '.delete', function () {
    const id = $(this).data('id');
    if (!confirm('Delete this item?')) return;
    $.post('?route=items/delete', { id }, function () {
      loadItems();
    });
  });
  $(document).on('click', '.edit', function () {
    $('#name').val($(this).data('name'));
    $('#price').val($(this).data('price'));
    $('#save').hide();
    $('#status').text('Editing item...');
    const id = $(this).data('id');
    if (!$('#update').length) {
      $('<button id="update">Update Item</button>').insertAfter('#save');
    }
    $('#update').off().click(function () {
      $.post('?route=items/update', {
        id,
        name: $('#name').val(),
        price: $('#price').val()
      }, function () {
        $('#update').remove();
        $('#save').show();
        $('#name').val('');
        $('#price').val('');
        $('#status').text('Item updated');
        loadItems();
      });
    });
  });
  loadItems();
});

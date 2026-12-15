let base_url=$('#base_url').val();
$(document).on('click', '.editbanner', function () {
    let id = $(this).data('id');
    $.ajax({
        url: base_url+'/admin/banner/edit/' + id,
        type: 'GET',
        success: function (res) {

            // Fill form fields
            $('#banner_id').val(res.id);
            $('#banner_position').val(res.position);
            $('#banner_preview').attr('src', base_url+'/banner/' + res.image);

            // 🔥 Show modal
            $('#edit_admin_banner').modal('show');
        },
        error: function () {
            alert('Failed to load banner data');
        }
    });
});

// banner complated 
$(document).on('click', '.editpincode', function () {
    let id = $(this).data('id');
    $.ajax({
        url: base_url+'/admin/pincode/edit/' + id,
        type: 'GET',
        success: function (res) {

            // Fill form fields
            $('#pincode_id').val(res.pincode_id);
            $('#pincode_city_town').val(res.city_town);
            $('#pincode_pincode').val(res.pincode);

        },
        error: function () {
            alert('Failed to load banner data');
        }
    });
});
//   end pincode

// start wallet admin
$('#mobile').on('keyup', function(){
    let val = $(this).val().toLowerCase();
    $('#listItem').show();
    $('#listItem li').filter(function(){
        $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
    });
});

$('#listItem').on('click', 'li', function(){
    let mob = $(this).text();
    $('#mobile').val(mob);
    $('#listItem').hide();
    $.get(base_url + '/admin/wallet/check-mobile', { mob: mob })
        .done(function (data) {

            if (data) {
                $('#wallet_user_id').val(data.user_id); // ✅ FIXED
                $('#userBox').show();
                $('#userDetails').html(`
                    Shop: ${data.shopname} | Wallet: ₹${data.wallet}<br>
                    Email: ${data.email}<br>
                    Mobile: ${data.mobile}
                `);
            }
        })
        .fail(function (xhr) {
            alert('AJAX failed: ' + xhr.status);
            console.log(xhr.responseText);
        });
});

// ck editer for all textarea 
ClassicEditor
  .create(document.querySelector('#product_description'))
  .catch(error => console.error(error));

ClassicEditor
  .create(document.querySelector('#product_disclaimer'))
  .catch(error => console.error(error));


//   category edit
$(document).on('click', '.editcategory', function () {
    let id = $(this).data('id');

    $.ajax({
        url: base_url + '/admin/categories/' + id + '/edit',
        type: 'GET',
        success: function (res) {
            $('#category_id').val(res.id);
            $('#category_name').val(res.name);
            $('#category_preview').attr('src', res.img);
        },
        error: function () {
            alert('Failed to load category data');
        }
    });
});

// DataTables JS
$(document).ready(function() {
    $('.all_data_tables').DataTable();
} );
// sale by address
$(document).on('click', '.editsale_by_address', function () {
    let id = $(this).data('id');

    $.ajax({
        url: base_url + '/admin/sale-by-address/' + id + '/edit',
        type: 'GET',
        success: function (res) {
            $('#sale_for_address_id').val(res.id);
            $('#sale_for_address_address').val(res.address);
            // if (saleAddressEditor) {
            //     saleAddressEditor.setData(res.address);
            // }

            // 🔥 Important: set form action for update
            $('#editAddressForm').attr('action', base_url + '/admin/sale-by-address/' + res.id);
        },
        error: function () {
            alert('Failed to load address data');
        }
    });
});

// sale by pincode
$(document).on('click','.editPincode',function(){
    let id = $(this).data('id');
     $.ajax({
        url: base_url + '/admin/sale-by-pincode/' + id + '/edit',
        type: 'GET',
       success: function (res) {

            let row = res.data;
            let pincodes = res.pincodes;
            let addresses = res.addresses;
          

            $('#edit_pincode').html('');
            $('#edit_address_pincode').html('');

            pincodes.forEach(p => {
                $('#edit_pincode').append(
                `<option value="${p.pincode_id}" ${p.pincode_id == row.pincode_id ? 'selected' : ''}>${p.city_town}</option>`
                );
            });

            addresses.forEach(a => {
                let shortText = a.address.length > 50 
                    ? a.address.substring(0, 50) + '...' 
                    : a.address;

                $('#edit_address_pincode').append(
                    `<option value="${a.id}" 
                        title="${a.address}" 
                        ${a.id == row.sale_by_address_id ? 'selected' : ''}>
                        ${shortText}
                    </option>`
                );
            });

            $('#editPincodeForm').attr('action', base_url + '/admin/sale-by-pincode/' + row.id);
        },
        error: function () {
            alert('Failed to load pincode data');
        }
    });
});

// user on change function
// function changeStatus(userId, status) {
//     alert(base_url);
//     const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

//     fetch(`${base_url}/admin/users/${userId}/status/${status}`, {
//         method: 'PATCH',
//         headers: {
//             'X-CSRF-TOKEN': token,
//             'Accept': 'application/json',
//         }
//     })
//     .then(res => res.json())
//     .then(data => {
//         if (data.success) {
//             alert('Status updated successfully ✅');
//             window.location.reload();
//         } else {
//             alert('Failed ❌');
//         }
//     });
    
// }
function changeStatus(userId, status) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`${base_url}/admin/users/${userId}/status/${status}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        const text = await res.text();

        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.log(text);
            alert('Laravel HTML error page return kar raha hai. Route/Auth/Permission issue hai.');
            return;
        }

        if (!res.ok) {
            alert(data.message || 'Permission denied');
            return;
        }

        if (data.success) {
            alert('Status updated successfully ✅');
            window.location.reload();
        }
    })
    .catch(error => {
        console.log(error);
        alert('Something went wrong');
    });
}
// change order status 

$(document).on('change', '.change-status', function(){
    let confirmChange = confirm("Are you sure you want to change order status?");

    if(confirmChange){
        $(this).closest('form').submit();
    }else{
        location.reload(); // revert dropdown
    }

});


// update user passwrod
document.addEventListener('DOMContentLoaded', function () {

    var changePasswordModal = document.getElementById('changePasswordModal');

    // ✅ check added (IMPORTANT)
    if (changePasswordModal) {

        changePasswordModal.addEventListener('show.bs.modal', function (event) {

            var button = event.relatedTarget;

            if(button){
                var userId = button.getAttribute('data-user-id');
                var userName = button.getAttribute('data-user-name');

                let userIdField = document.getElementById('modalUserId');
                let userNameField = document.getElementById('modalUserName');
                let form = document.getElementById('changePasswordForm');

                if(userIdField) userIdField.value = userId;
                if(userNameField) userNameField.textContent = userName;
                if(form) form.action = "/admin/users/" + userId + "/change-password";
            }

        });

    }

});

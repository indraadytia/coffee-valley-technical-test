
function get_data_distributor(distributor_id) {
    $.ajax({
        url: alamat + "admin/get_data_distributor/" + distributor_id,
        type: "POST",
        dataType: "json",
        success: function (data) {
            console.log(data);
            $("#distributor_id").val(data.distributor_id);
            $("#edit_distributor_name").val(data.distributor_name);
            $("#edit_country").val(data.country);
            $("#edit_state").val(data.state);
            $("#edit_city").val(data.city);
            $("#edit_phone").val(data.phone);
            $("#edit_email").val(data.email);
        },
    });
};

function get_data_catalog(bean_id) {
    $.ajax({
        url: alamat + "admin/get_data_catalog/" + bean_id,
        type: "POST",
        dataType: "json",
        success: function (data) {
            console.log(data);
            $("#bean_id").val(data.bean_id);
            $("#edit_bean_name").val(data.bean_name);
            $("#edit_description").val(data.description);
            $("#edit_price").val(data.price);
        },


    });
};


function get_data_order(order_id) {
    $.ajax({
        url: alamat + "admin/get_data_order/" + order_id,
        type: "POST",
        dataType: "json",
        success: function (data) {
            console.log(data);

            $("#edit_order_id").val(data.order_id);
            $("#edit_distributor_id").val(data.distributor_id);
            $("#edit_bean_id").val(data.bean_id);
            $("#edit_quantity").val(data.quantity);
            $("#edit_notes").val(data.notes);

            $("#modal_edit").modal("show");
        }
    });
}


// LOAD COUNTRY
$(document).ready(function(){
    $.ajax({
        url: "https://countriesnow.space/api/v0.1/countries/positions",
        method: "GET",
        success: function(res){
            let countries = res.data;

            $('#country').html('<option value="">-- Select Country --</option>');
            $.each(countries, function(i, item){
                $('#country').append('<option value="'+item.name+'">'+item.name+'</option>');
            });
        }
    });
});

// GET STATE
$('#country').change(function(){
    let country = $(this).val();

    $.ajax({
        url: "https://countriesnow.space/api/v0.1/countries/states",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ country: country }),
        success: function(res){
            let states = res.data.states;

            $('#state').html('<option value="">-- Select State --</option>');
            $('#city').html('<option value="">-- Select City --</option>');

            $.each(states, function(i, item){
                $('#state').append('<option value="'+item.name+'">'+item.name+'</option>');
            });
        }
    });
});

// GET CITY
$('#state').change(function(){
    let country = $('#country').val();
    let state = $(this).val();

    $.ajax({
        url: "https://countriesnow.space/api/v0.1/countries/state/cities",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({
            country: country,
            state: state
        }),
        success: function(res){
            let cities = res.data;

            $('#city').html('<option value="">-- Select City --</option>');

            $.each(cities, function(i, item){
                $('#city').append('<option value="'+item+'">'+item+'</option>');
            });
        }
    });
});

$('#country').change(function(){
    $('#state').html('<option>Loading...</option>');
});

$('#state').change(function(){
    $('#city').html('<option>Loading...</option>');
});
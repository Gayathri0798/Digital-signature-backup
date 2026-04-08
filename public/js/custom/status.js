
$(document).on('click', '.status-button', function (e) {
    e.preventDefault();
   
    var check      = $(this).data('role');
    
    var id         = $(this).data('id');
    var Token      = document.getElementById('token').value;
    var url_status = document.getElementById('url_value_status').value;
    var url        = url_status+'/'+id;
    //alert(Token);
    function myFunction() {
        if (check) {
            return 'Are you sure you want to '+check+' this record?';
        }
    }
    swal({
            title: "",
            text: myFunction(),
            type: null,
            confirmButtonColor: "#0d01fb",
            confirmButtonText: 'Yes',
            cancelButtonText: 'No', 
            showCancelButton: true,
            
            cancelButtonColor: "#21262c",
            customClass: "custom_Cancel",
            animation: true,
            allowOutsideClick: true,
        },
        function() {
             $('#pleaseWaitDialog').modal();
            $.ajax({
                type: 'POST',
                url: url,
                dataType : "json",
                data: {
                    "_token": Token,
                    "id": id
                },
                success: function (data) { 
                   // console.log(data);
                setTimeout(function() {$('#pleaseWaitDialog').modal('hide');}, 100);
                   alert(data['message']);
                   location.reload(); 
                },
            });
        });
});


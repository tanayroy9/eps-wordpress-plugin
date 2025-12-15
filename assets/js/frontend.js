jQuery(document).ready(function($){

    var dt = $('#eps_transections_show').DataTable({    
        ajax: {
            url: datatablesajax.transection_url+"?action=eps_transection_endpoint",
            cache:false,
        },
        columns: [
            { data: 'id' },        
            { data: 'order_id' },    
            { data: 'amount' },
            { data: 'customer_account' },
            { data: 'transection_id' },
            { data: 'response_description' },
            { data: 'created_at' },    
        ],
        pageLength: 25,
        "order": [[ 1, "desc" ]]
    }); //.DataTable()
});

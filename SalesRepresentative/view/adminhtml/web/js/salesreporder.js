define(['jquery', 'Magento_Ui/js/modal/modal'], function($, modal) {
    $(document).on('click', '#assign-sales-rep-button', function(e) {
        var ajxurl = $('#assign-sales-rep').attr('action');

        var order_id = $("#order_id").val();
        var salesrep = $("#salesrep").val();
        var salesrepname = $("#salesrep option:selected").text();

        // console.log(salesrep +" -----" + salesrepname);

        var formdata = {order_id:order_id,salesrep:salesrep};
        $.ajax({
            url: ajxurl,
            type: "POST",
            cache: false,
            data: {orderId:order_id,salesRep:salesrep,salesRepName:salesrepname},
            showLoader: true,
            success: function(data){
                if(salesrep == 0) {
                    $("#sales_rep_message_content").html("Sales representative was unassigned from this order");
                } else {
                    $("#sales_rep_message_content").html($.trim(salesrepname) + " was assigned to this order");
                }

                var options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: false,
                    title: '',
                    buttons: [{
                        text: $.mage.__('Close'),
                        class: 'modal-close',
                        click: function (){
                            this.closeModal();
                        }
                    }]
                };

                modal(options, $('#sales_rep_success'));
                $("#sales_rep_success").modal("openModal");
            }
        });
        e.preventDefault();
    });

    // Payment Status
    $(document).on('click', '#update-payment-status-button', function(e){
        var ajxurl = $('#update-payment-status').attr('action');

        var order_id = $("#order_id").val();
        var salesrep = $("#paymentstatus").val();
        var paymentStatus = $("#paymentstatus option:selected").text();

        // console.log(salesrep +" -----" + salesrepname);

        var formdata = {order_id:order_id,salesrep:paymentStatus};
        $.ajax({
            url: ajxurl,
            type: "POST",
            cache: false,
            data: {orderId:order_id,paymentStatus:paymentStatus},
            showLoader: true,
            success: function(data){
                $("#sales_rep_message_content").html("Payment Status has been updated for this order");

                var options = {
                    type: 'popup',
                    responsive: true,
                    innerScroll: false,
                    title: '',
                    buttons: [{
                        text: $.mage.__('Close'),
                        class: 'modal-close',
                        click: function (){
                            this.closeModal();
                        }
                    }]
                };

                modal(options, $('#sales_rep_success'));
                $("#sales_rep_success").modal("openModal");
            }
        });
        e.preventDefault();
    });
});
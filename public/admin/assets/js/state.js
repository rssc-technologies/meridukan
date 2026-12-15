// update state 
var base_url=$("#url").val();
$( document ).ready(function() {
    $(".update_state_modal").click(function(){
        var id=$(this).attr("data-id");
        $.ajax({
            type:"GET",
            url:base_url+"/admin/state_edit",            
            data:{id:id},
            async: false,
            success:function(res){
                $("#state_update").val(res.state);
                $("#state_id").val(res.id);
                $("#State_modalupdate").modal("show");
            }
        })
    });    
})
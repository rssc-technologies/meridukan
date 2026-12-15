// update state 
var base_url=$("#url").val();
$( document ).ready(function() {
    $("#District_modal_open").click(function(){
        $.ajax({
            type:"GET",
            url:base_url+"/admin/district_create",   
            async: false,
            success:function(res){
                var length=res.state.length;
                var html="<option></option>";
                for(var i=0;i<length; i++)
                {
                    html+="<option value="+res.state[i].id+">"+res.state[i].state+"</option>";
                }
                $("#state_data").html(html);
                $("#District_modal").modal("show");
            }
        })
    });    

    // edit district 
    $(".district_modalupdate").click(function(){
        var id=$(this).attr("data-id");
        $.ajax({
            type:"GET",
            url:base_url+"/admin/district_create",   
            async: false,
            success:function(res){
                var length=res.state.length;
                var html="";
                for(var i=0;i<length; i++)
                {
                    html+="<option value="+res.state[i].id+">"+res.state[i].state+"</option>";
                }
                $("#state_data_up").html(html);
            }
        })
        $.ajax({
            type:"GET",
            url:base_url+"/admin/district_edit",   
            async: false,
            data:{id:id},
            success:function(res){                
                $("#state_data_up").val(res.st_id);  
                $('#dist_id').val(res.id);      
                $("#district_up").val(res.district); 
                $("#district_modalupdate").modal("show");
            }
        })
    });
})
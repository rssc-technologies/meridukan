// update state 
var base_url=$("#url").val();
$( document ).ready(function() {
    function StateGet() 
    {
        $.ajax({
            type:"GET",
            url:base_url+"/admin/service_create",   
            async: false,
            success:function(res){
                var length=res.state.length;
                var html="<option></option>";
                for(var i=0;i<length; i++)
                {
                    html+="<option value="+res.state[i].id+">"+res.state[i].state+"</option>";
                }
                $(".state_data_s").html(html);
                var length2=res.district.length;
                var html2="<option></option>";
                for(var i=0;i<length2; i++)
                {
                    html2+="<option value="+res.district[i].id+">"+res.district[i].district+"</option>";
                }
                $("#district_cust_care_update").html(html2);
            }
        });
    }
   
    $("#customer_care_open").click(function(){
        StateGet();
        $("#cust_care_modal_open").modal("show");
    }); 
    
   $('.GetDistrict').on('change',function(){
        var id = $(this).find(":selected").val();
        var name=$(this).attr('data-name');
        $.ajax({
            type:"GET",
            url:base_url+"/admin/service_create",   
            async: false,
            data:{'state_id':id},
            success:function(res){
                var length=res.dis.length;
                var html="<option></option>";
                for(var i=0;i<length; i++)
                {
                    html+="<option value="+res.dis[i].id+">"+res.dis[i].district+"</option>";
                }
                $(".district_s").html(html);
                if(name=="district_cust_care_update")
                {
                    $("#district_cust_care_update").html(html);
                }
            }
        });
    });

    // edit service center 
    $(".cust_care_modal_edit").click(function(){
        var id=$(this).attr("data-id");
        StateGet();
        $.ajax({
            type:"GET",
            url:base_url+"/admin/cust_care_edit",   
            async: false,
            data:{id:id},
            success:function(res){                
                $("#edit_cust_care_id").val(res.id);   
                $("#edit_cust_careuser_id").val(res.user_id);       
                $("#cust_care_name_update").val(res.owner_name);      
                $("#emailcust_care_update").val(res.email);      
                $("#password_ser_update").val(res.show_password);      
                $("#phone_cust_care_update").val(res.mobile);      
                $("#state_cust_care_update").val(res.state_id);      
                $("#district_cust_care_update").val(res.district_id);      
                $("#pincode_cust_care_update").val(res.pine_code);       
                $("#land_mark_cust_care_update").val(res.land_mark);    
                $("#customer_care_modal_edit").modal("show");
            }
        });
    });

    // view data 
    $(".cust_care_modal_view").click(function(){
        var id=$(this).attr("data-id");
        $.ajax({
            type:"GET",
            url:base_url+"/admin/cust_care_view",   
            async: false,
            data:{id:id},
            success:function(res){
                if (res.adhar_f_type=='pdf' ) 
                {
                    var adhar_f_type='<a href="'+base_url+'/admin/Customer_care/AdharCardFront/'+res.adhar_front+'" target="_blank">Download PDF</a>';
                   
                } 
                else if(res.adhar_f_type=='img' ) 
                {
                    var adhar_f_type='<a href="'+base_url+'/admin/Customer_care/AdharCardFront/'+res.adhar_front+'" target="_blank"><img src="'+base_url+'/admin/Customer_care/AdharCardFront/'+res.adhar_front+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var adhar_f_type="";  
                }

                if (res.addhar_b_type=='pdf' ) 
                {
                    var addhar_b_type='<a href="'+base_url+'/admin/Customer_care/AdharCardBack/'+res.adhar_back+'" target="_blank">Download PDF</a>';
                } 
                else if(res.addhar_b_type=='img' ) 
                {
                    var addhar_b_type='<a href="'+base_url+'/admin/Customer_care/AdharCardBack/'+res.adhar_back+'" target="_blank"><img src="'+base_url+'/admin/Customer_care/AdharCardBack/'+res.adhar_back+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var addhar_b_type="";  
                }

                if (res.pan_c_type=='pdf' ) 
                {
                    var pan_c_type='<a href="'+base_url+'/admin/Customer_care/PanCard/'+res.pan_card+'" target="_blank">Download PDF</a>';
                } 
                else if(res.pan_c_type=='img' ) 
                {
                    var pan_c_type='<a href="'+base_url+'/admin/Customer_care/PanCard/'+res.pan_card+'" target="_blank"><img src="'+base_url+'/admin/Customer_care/PanCard/'+res.pan_card+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var pan_c_type="";  
                }

                if (res.bank_d_type=='pdf' ) 
                {
                    var bank_d_type='<a href="'+base_url+'/admin/Customer_care/BankDetails/'+res.bank_passbook+'" target="_blank">Download PDF</a>';
                } 
                else if(res.bank_d_type=='img' ) 
                {
                    var bank_d_type='<a href="'+base_url+'/admin/Customer_care/BankDetails/'+res.bank_passbook+'" target="_blank"><img src="'+base_url+'/admin/Customer_care/BankDetails/'+res.bank_passbook+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var bank_d_type="";  
                }

                if (res.pro_type=='pdf' ) 
                {
                    var pro_type='<a href="'+base_url+'/admin/Customer_care/PassportPhoto/'+res.profile_foto+'" target="_blank">Download PDF</a>';
                } 
                else if(res.pro_type=='img' ) 
                {
                    var pro_type='<a href="'+base_url+'/admin/Customer_care/PassportPhoto/'+res.profile_foto+'" target="_blank"><img src="'+base_url+'/admin/Customer_care/PassportPhoto/'+res.profile_foto+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var pro_type="";  
                }
                $("#view_cust_care_name").text(res.owner_name);      
                $("#cust_care_view_email").text(res.email);      
                $("#cust_care_view_password").text(res.show_password);      
                $("#cust_care_view_phone").text(res.mobile);      
                $("#cust_care_view_state").text(res.st_name);      
                $("#cust_care_view_district").text(res.dis_name);      
                $("#cust_care_view_pine").text(res.pine_code);       
                $("#land_mark_cust_care_update").text(res.land_mark);
                $("#cust_care_view_adhar_front").html(adhar_f_type);  
                $("#cust_care_view_adhar_back").html(addhar_b_type);  
                $("#cust_care_view_pancard").html(pan_c_type);  
                $("#cust_care_view_bank_detail").html(bank_d_type);  
                $("#cust_care_viewPassport").html(pro_type);  
                // $("#cust_care_view_quli").html(visiting_type);    
                $("#customer_care_modal_view").modal("show");
            }
        });
    })
});
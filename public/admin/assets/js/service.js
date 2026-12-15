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
                console.log(html2);
                $("#district_ser_update").html(html2);
            }
        });
    }
   
    $("#service_open").click(function(){
        StateGet();
        $("#service_modal_open").modal("show");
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
                if(name=="update_service_state")
                {
                    $("#district_ser_update").html(html);
                }
            }
        });
    });

    // edit service center 
    $(".service_modal_edit").click(function(){
        var id=$(this).attr("data-id");
        StateGet();
        $.ajax({
            type:"GET",
            url:base_url+"/admin/service_edit",   
            async: false,
            data:{id:id},
            success:function(res){                
                $("#edit_service_id").val(res.id);   
                $("#edit_user_id").val(res.center_id);       
                $("#farm_name_update").val(res.farm_name);      
                $("#owner_name_update").val(res.owner_name);      
                $("#emailservice_update").val(res.email);      
                $("#password_ser_update").val(res.show_password);      
                $("#phone_ser_update").val(res.mobile);      
                $("#state_ser_update").val(res.state_id);      
                $("#district_ser_update").val(res.district_id);      
                $("#pincode_ser_update").val(res.pine_code);      
                $("#area_ser_update").val(res.area);      
                $("#land_mark_ser_update").val(res.land_mark);    
                $("#service_modal_edit").modal("show");
            }
        });
    });

    // view data 
    $(".service_modal_view").click(function(){
        var id=$(this).attr("data-id");
        $.ajax({
            type:"GET",
            url:base_url+"/admin/service_view",   
            async: false,
            data:{id:id},
            success:function(res){
               
                if (res.gst_type=='pdf' ) 
                {
                    var gst='<a href="'+base_url+'/admin/service_center_doc/GSTcertificate/'+res.gst_certificate+'" target="_blank">Download PDF</a>';
                   
                } 
                else if(res.gst_type=='img' ) 
                {
                    var gst='<a href="'+base_url+'/admin/service_center_doc/GSTcertificate/'+res.gst_certificate+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/GSTcertificate/'+res.gst_certificate+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var gst="";  
                }

                if (res.reg_photo_type=='pdf' ) 
                {
                    var reg_photo_ty='<a href="'+base_url+'/admin/service_center_doc/RegistrionPhoto_copy/'+res.registion_photo+'" target="_blank">Download PDF</a>';                   
                } 
                else if(res.reg_photo_type=='img' ) 
                {
                    var reg_photo_ty='<a href="'+base_url+'/admin/service_center_doc/RegistrionPhoto_copy/'+res.registion_photo+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/RegistrionPhoto_copy/'+res.registion_photo+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var reg_photo_ty="";  
                }
               
                if (res.adhar_f_type=='pdf' ) 
                {
                    var adhar_f_type='<a href="'+base_url+'/admin/service_center_doc/AdharCardFront/'+res.adhar_front+'" target="_blank">Download PDF</a>';
                   
                } 
                else if(res.adhar_f_type=='img' ) 
                {
                    var adhar_f_type='<a href="'+base_url+'/admin/service_center_doc/AdharCardFront/'+res.adhar_front+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/AdharCardFront/'+res.adhar_front+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var adhar_f_type="";  
                }

                if (res.addhar_b_type=='pdf' ) 
                {
                    var addhar_b_type='<a href="'+base_url+'/admin/service_center_doc/AdharCardBack/'+res.adhar_back+'" target="_blank">Download PDF</a>';
                } 
                else if(res.addhar_b_type=='img' ) 
                {
                    var addhar_b_type='<a href="'+base_url+'/admin/service_center_doc/AdharCardBack/'+res.adhar_back+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/AdharCardBack/'+res.adhar_back+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var addhar_b_type="";  
                }

                if (res.pan_c_type=='pdf' ) 
                {
                    var pan_c_type='<a href="'+base_url+'/admin/service_center_doc/PanCard/'+res.pan_card+'" target="_blank">Download PDF</a>';
                } 
                else if(res.pan_c_type=='img' ) 
                {
                    var pan_c_type='<a href="'+base_url+'/admin/service_center_doc/PanCard/'+res.pan_card+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/PanCard/'+res.pan_card+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var pan_c_type="";  
                }

                if (res.bank_d_type=='pdf' ) 
                {
                    var bank_d_type='<a href="'+base_url+'/admin/service_center_doc/BankDetails/'+res.bank_details+'" target="_blank">Download PDF</a>';
                } 
                else if(res.bank_d_type=='img' ) 
                {
                    var bank_d_type='<a href="'+base_url+'/admin/service_center_doc/BankDetails/'+res.bank_details+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/BankDetails/'+res.bank_details+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var bank_d_type="";  
                }

                if (res.pro_type=='pdf' ) 
                {
                    var pro_type='<a href="'+base_url+'/admin/service_center_doc/PassportPhoto/'+res.profile_foto+'" target="_blank">Download PDF</a>';
                } 
                else if(res.pro_type=='img' ) 
                {
                    var pro_type='<a href="'+base_url+'/admin/service_center_doc/PassportPhoto/'+res.profile_foto+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/PassportPhoto/'+res.profile_foto+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var pro_type="";  
                }
                   
                if (res.visiting_type=='pdf' ) 
                {
                    var visiting_type='<a href="'+base_url+'/admin/service_center_doc/VisitingCard/'+res.visiting_card+'" target="_blank">Download PDF</a>';
                } 
                else if(res.visiting_type=='img' ) 
                {
                    var visiting_type='<a href="'+base_url+'/admin/service_center_doc/VisitingCard/'+res.visiting_card+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/VisitingCard/'+res.visiting_card+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var visiting_type="";  
                }

                if (res.bank_check_type=='pdf' ) 
                {
                    var bank_check_type='<a href="'+base_url+'/admin/service_center_doc/BankCheck/'+res.bank_check+'" target="_blank">Download PDF</a>';
                } 
                else if(res.bank_check_type=='img' ) 
                {
                    var bank_check_type='<a href="'+base_url+'/admin/service_center_doc/BankCheck/'+res.bank_check+'" target="_blank"><img src="'+base_url+'/admin/service_center_doc/BankCheck/'+res.bank_check+'" alt="File" width="200px" height="200px"></a>';
                }
                else
                {
                    var bank_check_type="";  
                }
                $("#ser_view_farm_name").text(res.farm_name);      
                $("#ser_view_owner_name").text(res.owner_name);      
                $("#ser_view_email").text(res.email);      
                $("#ser_view_password").text(res.show_password);      
                $("#ser_view_phone").text(res.mobile);      
                $("#ser_view_state").text(res.state);      
                $("#ser_view_district").text(res.district);      
                $("#ser_view_pine").text(res.pine_code);      
                $("#ser_view_area").text(res.area);      
                $("#ser_view_land_mark").text(res.land_mark);  
                $("#ser_view_gst").html(gst);  
                $("#ser_view_registrion_copy").html(reg_photo_ty);  
                $("#ser_view_adhar_front").html(adhar_f_type);  
                $("#ser_view_adhar_back").html(addhar_b_type);  
                $("#ser_view_pancard").html(pan_c_type);  
                $("#ser_view_bank_detail").html(bank_d_type);  
                $("#ser_viewPassport").html(pro_type);  
                $("#ser_view_visiting_card").html(visiting_type);  
                $("#ser_view_Bank_check").html(bank_check_type);   
                $("#service_modal_view").modal("show");
            }
        });
    });

});

    // phone number validation 
    function validatePhone(event) {
        var charCode = event.which || event.keyCode;
        if (charCode < 48 || charCode > 57) { // Ensure only numeric characters (0-9)
            event.preventDefault();
            return false;
        }
        return true;
    }
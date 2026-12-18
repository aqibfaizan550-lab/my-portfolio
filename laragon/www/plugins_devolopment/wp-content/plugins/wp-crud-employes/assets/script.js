jQuery(document).ready(function($) {
    loademployedata();

    $('#frm_add_employe').validate();

    jQuery("#frm_add_employe").on('submit', function(event){
        event.preventDefault();

        if (!jQuery(this).valid()) {
            return false;
        }

        var formdata = new FormData(this); 

        jQuery.ajax({
            url: wce_object.ajax_url,
            data: formdata,
            method: "POST", 
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(response){ 
                if(response.status){
                    alert(response.message);
                    $('#frm_add_employe')[0].reset(); 
                    jQuery(".frm_add_employe").addClass('hide_element'); // Form hide karein save ke baad
                    jQuery("#open_employe_form_data").removeClass('hide_element'); // Add button wapas dikhayein
                    loademployedata(); 
                } else {
                    alert(response.message);
                }
            }
        });
    });

    jQuery(document).on('click', '.btn_delete_employee', function(e){
        e.preventDefault();
        
        if(confirm('Are you sure you want to delete this employee?')){
            var employeeid = jQuery(this).data('id');
            
            jQuery.ajax({
                url: wce_object.ajax_url,
                data: { action: "wce_delete_employe", empId: employeeid },
                method: "GET",
                dataType: "JSON",
                success: function(response){
                    if(response){
                        alert(response.message);
                        loademployedata();
                    }
                },
                error: function(err) {
                    console.log("Error deleting employee:", err);
                }
            });
        }
    });

    function loademployedata(){
        jQuery.ajax({
            url: wce_object.ajax_url,
            data: { action: "wce_load_employe_data" },
            method: "GET",
            dataType: "json",
            success: function(response){
                var employeesDataHTML = ""; 
                
                if(response.status && response.employees && response.employees.length > 0) {
                    jQuery.each(response.employees, function(index, employee){
                        var imageHTML = employee.profile_image ? `<img src="${employee.profile_image}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">` : `<span class="no-image">--</span>`;

                        employeesDataHTML += `
                            <tr>
                                <td>${employee.id}</td>
                                <td><strong class="emp-name">${employee.name}</strong></td>
                                <td>${employee.email}</td>
                                <td><span class="badge-designation">${employee.designation}</span></td>
                                <td>${imageHTML}</td>
                                <td class="table-actions">
                                    <button data-id="${employee.id}" class="btn_edit_employee" id="open_edit_employe_form">Edit</button>
                                    <button data-id="${employee.id}" class="btn_delete_employee">Delete</button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    employeesDataHTML = '<tr><td colspan="6" style="text-align:center;">No employees found.</td></tr>';
                }

                jQuery("#wce_load_employe_tbody").html(employeesDataHTML);
            }
        });
    }

    jQuery(document).on('click', "#open_employe_form_data", function(){
        jQuery(".frm_add_employe").removeClass('hide_element');
        jQuery(this).addClass('hide_element');
    });

    jQuery(document).on('click', "#close_employe_form_data", function(e){
        e.preventDefault();
        jQuery(".frm_add_employe").addClass('hide_element');
        jQuery("#open_employe_form_data").removeClass('hide_element');
    });

   jQuery(document).on('click', '.btn_edit_employee', function(e){
    e.preventDefault();
    
    jQuery(".frm_edit_employe").removeClass('hide_element');
    jQuery("#open_employe_form_data").addClass('hide_element');

    var employeeid = jQuery(this).data('id');
        
    jQuery.ajax({
        url: wce_object.ajax_url,
        data: { action: "wce_get_employe_data", empId: employeeid }, // empId bhej rahe hain
        method: "GET",
        dataType: "JSON",
        success: function(response){
            if(response && response.status && response.data) {
                jQuery("#edit_emp_name").val(response.data.name);
                jQuery("#edit_emp_email").val(response.data.email);
                jQuery("#edit_emp_designation").val(response.data.designation); 
                jQuery("#employe_id").val(response.data.id); 
            } else {
                console.log(response.message);
            }
        },
        error: function(err) {
            console.log("Error fetching employee data:", err);
            }
    });

jQuery('#frm_edit_employe').on('submit', function(e) {
    e.preventDefault();

    // FormData ka use karein taake files submit ho sakein
    var formData = new FormData(this);

    jQuery.ajax({
        url: wce_object.ajax_url,
        type: 'POST',
        data: formData,
        contentType: false, // File upload ke liye zaroori hai
        processData: false, // File upload ke liye zaroori hai
        success: function(response) {
            if (response.status) {
                alert(response.message);
                // Table reload / form hide logic yahan add karein
            } else {
                alert(response.message);
            }
        }
    });
});
    });

    jQuery(document).on('click', "#close_edit_employe_form_data", function(e){
            e.preventDefault(); 
            
            jQuery(".frm_edit_employe").addClass('hide_element'); 
            jQuery("#open_employe_form_data").removeClass('hide_element'); 
    });
});
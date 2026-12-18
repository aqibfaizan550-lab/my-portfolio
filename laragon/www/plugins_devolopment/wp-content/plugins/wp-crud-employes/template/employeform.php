<form class="frm_add_employe hide_element" id="frm_add_employe" enctype="multipart/form-data">
    <button id="close_employe_form_data" style="float: right;" type="button">Close Employe Form</button>

    <input type="hidden" name="action" value="wce_add_employe">
    <h2 class="form-title">Add New Employee</h2>
    
    <div class="form-group">
        <label for="emp_name">Full Name</label>
        <input type="text" required id="emp_name" name="emp_name" placeholder="e.g. John Doe">
    </div>

    <div class="form-group">
        <label for="emp_email">Email Address</label>
        <input type="email" required id="emp_email" name="emp_email" placeholder="e.g. john@example.com">
    </div>

    <div class="form-group">
        <label for="emp_designation">Designation</label>
        <input type="text" required id="emp_designation" name="emp_designation" placeholder="e.g. PHP Developer">
    </div>

    <div class="form-group">
        <label for="profile_image">Profile Image</label>
        <div class="file-input-wrapper">
            <input type="file" id="profile_image" name="profile_image">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" id="btn_save_data" class="btn-submit">Save Employee</button>
    </div>
</form>

<form class="frm_edit_employe hide_element" id="frm_edit_employe" enctype="multipart/form-data">
    <button id="close_edit_employe_form_data" style="float: right;" type="button">Close Employe Form</button>

    <input type="hidden" name="action" value="wce_edit_employe">
    <input type="hidden" name="employe_id" id="employe_id">

    <h2 class="form-title">Edit Employee</h2>
    
    <div class="form-group">
        <label for="edit_emp_name">Full Name</label>
        <input type="text" required id="edit_emp_name" name="emp_name" placeholder="e.g. John Doe">
    </div>

    <div class="form-group">
        <label for="edit_emp_email">Email Address</label>
        <input type="email" required id="edit_emp_email" name="emp_email" placeholder="e.g. john@example.com">
    </div>

    <div class="form-group">
        <label for="edit_emp_designation">Designation</label>
        <input type="text" required id="edit_emp_designation" name="emp_designation" placeholder="e.g. PHP Developer">
    </div>

    <div class="form-group">
        <label for="edit_profile_image">Profile Image</label>
        <div class="file-input-wrapper">
    <!-- inputs -->
    <input type="file" id="edit_profile_image" name="profile_image">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" id="btn_update_data" class="btn-submit">Save Employee</button>
    </div>
</form>


<div class="employee-table-wrapper">
    <button id="open_employe_form_data" style="float: right;">Add Employee</button>
    <h3 class="table-title">Employee List</h3>
    <table class="tbl_employee_list">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>Profile Image</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody id="wce_load_employe_tbody">
        </tbody>
    </table>
</div>



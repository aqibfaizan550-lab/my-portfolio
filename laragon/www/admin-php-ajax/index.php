<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <title>php - ajax - crud</title>
  </head>
  <body>
    <!-- Store Student Modal -->
    <div class="modal fade" id="studentform" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5">Store student</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="error-message"></div>

            <label for="name">name</label>    
            <input type="text" id="name" placeholder="Enter student name.." class="form-control"><br>
            
            <label for="sirname">sirname</label>
            <input type="text" id="sirname" placeholder="Enter student sirname.." class="form-control"><br>
            
            <label for="class">class</label>
            <input type="text" id="class" placeholder="Enter student class.." class="form-control"><br>
            
            <label for="section">section</label>
            <input type="text" id="section" placeholder="Enter student section.." class="form-control"><br>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
            <button type="button" class="btn btn-primary student_insert_data">save changes</button>
          </div>
        </div>
      </div>
    </div>

    <!-- View Student Modal -->
    <div class="modal fade" id="studentview" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5">View student</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label>name</label>    
            <input type="text" id="view_name" readonly class="form-control"><br>
            
            <label>sirname</label>
            <input type="text" id="view_sirname" readonly class="form-control"><br>
            
            <label>class</label>
            <input type="text" id="view_class" readonly class="form-control"><br>
            
            <label>section</label>
            <input type="text" id="view_section" readonly class="form-control"><br>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Student Modal -->
    <div class="modal fade" id="studentedit" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form id="updateStudentForm">
            <div class="modal-header">
              <h1 class="modal-title fs-5">Edit student</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="edit-error-message"></div>

              <!-- Hidden ID Input -->
              <input type="hidden" name="id" id="edit_id">

              <label for="edit_name">name</label>    
              <input type="text" name="name" id="edit_name" class="form-control"><br>
              
              <label for="edit_sirname">sirname</label>
              <input type="text" name="sirname" id="edit_sirname" class="form-control"><br>
              
              <label for="edit_class">class</label>
              <input type="text" name="class" id="edit_class" class="form-control"><br>
              
              <label for="edit_section">section</label>
              <input type="text" name="section" id="edit_section" class="form-control"><br>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="updatesubmitform">Update</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    
    <!-- Main Container -->
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="show-message"></div>

                <div class="card">
                    <div class="card-header">
                        <h4>how to store data using ajax</h4>
                        <button class="btn btn-primary" data-bs-target="#studentform" data-bs-toggle="modal" style="float: right;">Add</button>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                  <th scope="col">#</th>
                                  <th scope="col">First</th>
                                  <th scope="col">Last</th>
                                  <th scope="col">Class</th>
                                  <th scope="col">Section</th>
                                  <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody class="StudentData">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    
    <script>
    $(document).ready(function(){
        // Data Load On Ready
        getdata();

        // Save Data Click Event
        $(document).on('click', '.student_insert_data', function (e) { 
            e.preventDefault();

            const sname = $('#name').val().trim();
            const ssirname = $('#sirname').val().trim();
            const sclass = $('#class').val().trim();
            const ssection = $('#section').val().trim();

            if(sname !== '' && ssirname !== '' && sclass !== '' && ssection !== ''){
                $.ajax({
                    type: "POST",
                    url: "ajx/insert.php",
                    data: {
                        "name": sname,
                        "sirname": ssirname,
                        "class": sclass,
                        "section": ssection
                    },
                    dataType: "json",
                    success: function (response) {
                        if(response.status == 200){
                            $('#studentform').modal('hide');
                            $('#name, #sirname, #class, #section').val('');
                            $('.error-message').html('');

                            $('.show-message').html(`
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Success!</strong> ${response.message}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>                        
                            `);

                            getdata();
                        } else {
                            $('.error-message').html(`
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> ${response.message}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("XHR Response:", xhr.responseText);
                    }
                });
            } else {
                $('.error-message').html(`
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Warning!</strong> All fields are required.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
            }
        });

        // Fetch Data For Edit
        $(document).on('click', '.edit-btn', function (e) {
            e.preventDefault();
            const student_id = $(this).attr('data-id');

            $.ajax({
                type: "POST",
                url: "ajx/fetch_edit.php",
                data: { id: student_id },
                dataType: "json",
                success: function (response) {
                    console.log("Fetch Edit Response:", response);
                    if (response.status == 200) {
                        $('#edit_id').val(response.data.id);
                        $('#edit_name').val(response.data.name);
                        $('#edit_sirname').val(response.data.sirname);
                        $('#edit_class').val(response.data.class);
                        $('#edit_section').val(response.data.section);

                        // Modal Show
                        $('#studentedit').modal('show');
                    } else {
                        alert("Data load nahi hua: " + (response.message || "Unknown error"));
                    }
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", xhr.responseText);
                    alert("ajx/fetch_edit.php file nahi mili ya PHP error hai. Console (F12) check karein!");
                }
            });
        });

        // Update Data Form Submit
        $(document).on('submit', '#updateStudentForm', function (e) { 
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: "ajx/update.php",
                data: {
                    id: $('#edit_id').val(),
                    name: $('#edit_name').val(),
                    sirname: $('#edit_sirname').val(),
                    class: $('#edit_class').val(),
                    section: $('#edit_section').val()
                },
                dataType: "json",
                success: function (response) {
                    console.log("Update Response:", response);
                    if(response.status == 200){
                        $('#studentedit').modal('hide');
                        $('.show-message').html(`
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> ${response.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        getdata(); // Table Refresh
                    } else {
                        alert("Error: " + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log("PHP Error Log:", xhr.responseText);
                    alert("Backend script mein error hai. Console (F12) check karein.");
                }
            });
        });
        // View Data Click
        $(document).on('click', '.view-btn', function () {
            const student_id = $(this).attr('data-id');

            $.ajax({
                type: "POST",
                url: "fetch_single.php",
                data: { 'id': student_id },
                dataType: "json",
                success: function (response) {
                    if (response.status == 200) {
                        $('#view_name').val(response.data.name);
                        $('#view_sirname').val(response.data.sirname);
                        $('#view_class').val(response.data.class);
                        $('#view_section').val(response.data.section);

                        $('#studentview').modal('show');
                    }
                }
            });
        });
    });

    // Fetch All Data
    function getdata(){
        $.ajax({
            type: "GET",
            url: "ajx/fetch.php",
            dataType: "json",    
            success: function (response) {
                $('.StudentData').html('');
                if(response.length > 0){
                    $.each(response, function (key, value) { 
                        $('.StudentData').append(`
                            <tr>
                                <th scope="row">${value.id}</th>
                                <td>${value.name}</td>
                                <td>${value.sirname}</td>
                                <td>${value.class}</td>
                                <td>${value.section}</td>
                                <td>
                                    <button class="btn btn-sm btn-info text-white edit-btn" data-id="${value.id}">Edit</button>
                                    <button class="btn btn-sm btn-primary view-btn" data-id="${value.id}">View</button>
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="${value.id}">Delete</button>
                                </td>                           
                            </tr>
                        `);
                    });
                } else {
                    $('.StudentData').html(`<tr><td colspan="6" class="text-center">No Data Found</td></tr>`);
                }
            },
            error: function(xhr, status, error) {
                console.log("Fetch Error: " + error);
            }
        });
    }

    // Delete Data Click Event
    $(document).on('click', '.delete-btn', function (e) { 
    e.preventDefault();

    let student_id = $(this).attr('data-id');
    let element = this;

    if (confirm("Kya aap is record ko delete karna chahte hain?")) {
        $.ajax({
            type: "POST", // ya GET (backend script ke mutabiq)
            url: "ajx/delete.php",
            data: {
                id: student_id
            },
            success: function (response) {
                if (response == 1) {
                    $(element).closest("tr").fadeOut(500, function() {
                        $(this).remove();
                        getdata(); // Fresh data reload
                    });
                } else {
                    alert("Delete nahi ho saka!");
                }
            },
            error: function (xhr, status, error) {
                console.log("Delete Error:", xhr.responseText);
            }
        });
    }
    });
    </script>
  </body>
</html>
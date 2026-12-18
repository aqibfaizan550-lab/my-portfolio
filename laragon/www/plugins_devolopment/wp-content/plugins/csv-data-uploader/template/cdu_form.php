<h3 style="color: black; font-weight: 700; font-size: 24px;">Form Data:</h3>
<p id="show_uploaded_message"></p>
<form name="createform" action="javascript:void(0)" id="createform" enctype="multipart/form-data">
    <p>
        <label for="csv-file">upload your csv file here</label>
        <!-- Name is csv-file -->
        <input type="file" name="csv-file" id="csv-file">
        <input type="hidden" name="action" value="cdu_submit_form_data">
    </p>
    <p>
        <button type="submit" style="color:white; padding:15px; font-size: 20px; background-color: blue;">Submit</button>
    </p>    
</form>
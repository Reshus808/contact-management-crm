<!doctype html>
<html lang="en">
  <head>
    <title>Contact Create</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.7.1.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.5/jquery.validate.min.js"></script>
  </head>
  <body>
    <div class="container mt-4">
      <div class="row justify-content-center">
        <h3>Add Contact</h3>
        <ul class="d-none text-danger" id="error-message">
        </ul>
        <form enctype="multipart/form-data" id="createForm">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" type="text" placeholder="Name" aria-label="Name" required name="name">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Email</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input class="form-control" type="number" placeholder="Phone" aria-label="Phone" name="phone_no">
          </div>
          <div class="mb-3">
            <label class="form-label">Gender</label>
            <select class="form-select" aria-label="Default select example" name="gender">
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Profile Image</label>
            <input class="form-control" type="file" name="profile_image" accept="image/*">
          </div>
          <div class="mb-3">
            <label class="form-label">Additional File</label>
            <input class="form-control" type="file" name="additional_file" accept=".jpg,.jpeg,.png,.webp,.pdf,.csv,.xlsx">
          </div>
          <div id="customFieldsContainer" class="mb-3"></div>
          <div class="mb-3">
            <button type="button" class="btn btn-primary" id="addCustomField">
              + Custom Fields
            </button>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </body>
</html>
<script>
  document.getElementById('createForm').addEventListener('submit', function(event) {
    event.preventDefault();
    let errorList = document.getElementById("error-message");
    const formData = new FormData(this);
    $.ajax({
        url: '/contacts',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
          if (response.success === true) {
            errorList.classList.add("d-none");
            document.dispatchEvent(new Event('contact-created'));
            alert(response.message);
          }else{
            errorList.innerHTML = "";
            errorList.classList.remove("d-none");
            const messages = response.message;
            Object.values(messages).forEach(fieldErrors => {
                fieldErrors.forEach(errorMessage => {
                    const listItem = document.createElement("li");
                    listItem.textContent = errorMessage;
                    errorList.appendChild(listItem);
                });
            });
          }            
        },
        error: function(xhr, status, error) {
            alert("Error loading content: " + error);
        }
    })
  });

  $(document).ready(function () {
    $('#addCustomField').on('click', function () {

      let row = `
        <div class="row mb-2 align-items-end custom-field-row">
          <div class="col-md-4">
            <label class="form-label">Label Name</label>
            <input type="text" class="form-control" name="custom_label[]" placeholder="Label name" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Type</label>
            <select class="form-select custom-type" name="custom_type[]">
              <option value="string" selected>String</option>
              <option value="number">Number</option>
              <option value="date">Date</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Value</label>
            <input type="text" class="form-control custom-value" name="custom_value[]" placeholder="Enter value">
          </div>

          <div class="col-md-1">
            <button type="button" class="btn btn-danger removeRow">×</button>
          </div>
        </div>
      `;

      $('#customFieldsContainer').append(row);
    });

    $(document).on('change', '.custom-type', function () {
      let selectedType = $(this).val();
      let valueInput = $(this).closest('.custom-field-row').find('.custom-value');

      if (selectedType === 'number') {
        valueInput.attr('type', 'number');
      } else if (selectedType === 'date') {
        valueInput.attr('type', 'date');
      } else {
        valueInput.attr('type', 'text');
      }
    });

    $(document).on('click', '.removeRow', function () {
      $(this).closest('.custom-field-row').remove();
    });
  });
</script>
<!doctype html>
<html lang="en">
  <head>
    <title>Contact Update</title>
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
        <h3>Edit Contact</h3>
        <ul class="d-none text-danger" id="error-message">
        </ul>
        <form enctype="multipart/form-data" id="updateForm">
          <input type="hidden" name="contact_id" id="contact_id" value="{{$contact->id}}">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" type="text" placeholder="Name" aria-label="Name" required name="name" value="{{$contact->name}}">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Email</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" name="email" value="{{$contact->email}}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input class="form-control" type="number" placeholder="Phone" aria-label="Phone" name="phone_no" value="{{$contact->phone_no}}">
          </div>
          <div class="mb-3">
            <label class="form-label">Gender</label>
            <select class="form-select" aria-label="Default select example" name="gender">
              <option value="">Select Gender</option>
              <option {{$contact->gender == "Male" ? 'selected' : ''}} value="Male">Male</option>
              <option {{$contact->gender == "Female" ? 'selected' : ''}} value="Female">Female</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Profile Image</label>
            <img src="{{ asset('storage/' . $contact->profile_image) }}" width="100px" height="100px" style="border-radius: 50%;" alt="Description">
            <input class="form-control" type="file" name="profile_image" value="{{$contact->profile_image}}" accept="image/*">
          </div>
          <div class="mb-3">
            <label class="form-label">Additional File</label>
            @if($contact->additional_file)
              <a href="{{ Storage::url($contact->additional_file['path']) }}"
                 target="_blank">
                  {{ $contact->additional_file['name'] }}
              </a>
            @endif
            <input class="form-control" type="file" name="additional_file" value="{{$contact->additional_file ? $contact->additional_file['name'] : ''}}" accept=".jpg,.jpeg,.png,.webp,.pdf,.csv,.xlsx">
          </div>
          <div id="customFieldsContainer" class="mb-3">
            @foreach($contact->contactCustomValues as $customVal)
              <div class="row mb-2 align-items-end custom-field-row">
                <div class="col-md-4">
                  <label class="form-label">Label Name</label>
                  <input type="text" class="form-control" name="custom_label[]" placeholder="Label name" value="{{$customVal->contactCustomField->name}}" required>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Type</label>
                  <select class="form-select custom-type" name="custom_type[]">
                    <option {{$customVal->contactCustomField->type == "string" ? 'selected' : ''}} value="string" selected>String</option>
                    <option {{$customVal->contactCustomField->type == "number" ? 'selected' : ''}} value="number">Number</option>
                    <option {{$customVal->contactCustomField->type == "date" ? 'selected' : ''}} value="date">Date</option>
                  </select>
                </div>

                <div class="col-md-3">
                  <label class="form-label">Value</label>
                  <input type="text" class="form-control custom-value" name="custom_value[]" placeholder="Enter value" value="{{$customVal->value}}">
                </div>

                <div class="col-md-1">
                  <button type="button" class="btn btn-danger removeRow">×</button>
                </div>
              </div>
            @endforeach
          </div>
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
  document.getElementById('updateForm').addEventListener('submit', function(event) {
    event.preventDefault();
    const contactId = document.getElementById("contact_id").value;
    let formData = new FormData(this);
    formData.append('_method', 'PUT');
    let errorList = document.getElementById("error-message");
    $.ajax({
        url: '/contacts/'+contactId,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
          if (response.success === true) {
            errorList.classList.add("d-none");
            document.dispatchEvent(new Event('contact-updated'));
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
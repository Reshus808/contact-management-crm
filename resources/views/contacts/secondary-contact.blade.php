<!doctype html>
<html lang="en">
  <head>
    <title>Merge Contact</title>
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
        <h3>Merge Secondary Contact</h3>
        <ul class="d-none text-danger" id="error-message">
        </ul>
        <form enctype="multipart/form-data" id="mergeContact">
          <div class="mb-3 mt-4">
            <input type="hidden" name="master_contact_id" id="master_contact_id" value="{{$contactId}}">
            <select class="form-select" aria-label="Default select example" name="secondary_contact_id">
              <option value="">Select Contact</option>
              @foreach($contacts as $id => $name)
                <option value="{{$id}}">{{$name}}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </body>
</html>
<script>
  document.getElementById('mergeContact').addEventListener('submit', function(event) {
    event.preventDefault();
    const secondaryContactId = document.getElementsByName("secondary_contact_id")[0].value;
    let errorList = document.getElementById("error-message");
    if(secondaryContactId === "" || secondaryContactId === undefined || secondaryContactId === null){
      errorList.innerHTML = "";
      errorList.classList.remove("d-none");
      const listItem = document.createElement("li");
      listItem.textContent = "secondary contact is required";
      errorList.appendChild(listItem);
      return;
    }else{
      const confirmMerge = confirm("Are you sure you want to merge the contacts?");
      if(!confirmMerge){
          return;
      }
      const formData = new FormData(this);
      $.ajax({
          url: '/merge-contact',
          method: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
          success: function(response) {
            if (response.success === true) {
              errorList.classList.add("d-none");
              document.dispatchEvent(new Event('contact-merged'));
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
    }
  });
</script>
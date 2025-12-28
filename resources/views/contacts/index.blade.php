<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listing Page</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.7.1.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.5/jquery.validate.min.js"></script>
  </head>
  <style>
    .action-col {
      white-space: nowrap;
    }

    .message-box {
      width: 100%;
      min-height: 52px;
      padding: 10px 15px;
      margin-bottom: 15px;
      box-sizing: border-box;
    }
    .search-data {
      width: 30%;
      min-height: 52px;
      box-sizing: border-box;
    }

    .filter-data {
      padding-right: 15px;
    }
    .hidden-msg {
      visibility: hidden;
    }
    .show-msg {
      visibility: visible;
    }
  </style>
  <body>
    <div class="container mt-5">
      <div id="show_message" class="alert alert-success message-box hidden-msg"></div>
      <div class="d-flex justify-content-between">
        <div class="">
          <h3>Show All Contacts</h3>
        </div>
        <div class="">
          <button type="button" class="btn btn-primary" onClick="addContact()">
            Add Contact
          </button>
        </div>
      </div>
      <div class="d-flex mb-4 mt-4">
        <div class="filter-data">
          <select class="form-select" aria-label="Default select example" name="gender" onchange="filterData(this.name, this.value)">
            <option value="">All</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>
        <div class="search-data">
          <input type="text" class="form-control" placeholder="Search By name, email and custome fields" onkeyup="filterData('search', this.value)"/>
        </div>
      </div>
      <div>
        <div class="table-responsive" id="listing-data">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Profile Image</th>
                <th>Additional File</th>
                <th>Custom Fields</th>
                <th class="action-col">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($contacts as $index => $contact)
                <tr>
                  <td>{{$contact->id}}</td>
                  <td>{{$contact->name}}</td>
                  <td>{{$contact->email}}</td>
                  <td>{{$contact->phone_no}}</td>
                  <td>{{$contact->gender}}</td>
                  <td>
                    <img src="{{ asset('storage/' . $contact->profile_image) }}" width="50px" height="50px" style="border-radius: 50%;" alt="Profile Image">
                  </td>
                  <td>
                    @if($contact->additional_file)
                      <a href="{{ Storage::url($contact->additional_file['path']) }}"
                         target="_blank">
                          {{ $contact->additional_file['name'] }}
                      </a>
                    @endif
                  </td>
                  <td>
                    @foreach($contact->contactCustomValues as $customVal)
                      <strong>{{ $customVal->contactCustomField->name }}:</strong> {{ $customVal->value }} <br>
                    @endforeach
                  </td>
                  <td class="action-col">
                    @if($contact->deleted_at == null)
                      <a class="btn btn-primary" href="javascript:void(0);" onclick="editContact({{$contact->id}})">Edit</a>
                      <a href="javascript:void(0);" class="btn btn-warning" onclick="return confirm('Are you sure you want to archive this item?') ? userAction('archive', {{$contact->id}}) : false;">Archive</a>
                      @if($mergeFlag)
                        <a href="javascript:void(0);" class="btn btn-success" onclick="selectContact({{$contact->id}})">Merge</a>
                      @endif
                      <a href="javascript:void(0);" class="btn btn-info" onclick="viewContact({{$contact->id}})">View</a>
                    @else
                      <a href="javascript:void(0);" class="btn btn-secondary" onclick="return confirm('Are you sure you want to restore this item?') ? userAction('restore', {{$contact->id}}) : false;">Restore</a>
                    @endif
                    <a href="javascript:void(0);" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?') ? userAction('delete', {{$contact->id}}) : false;">Delete</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        {{ $contacts->links() }}
      </div>
      <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="model-content">
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>

<script>
  let createModalInstance = null;
  let updateModalInstance = null;
  let mergeContactModalInstance = null;
  let activeFilters = {
    gender: "",
    search: ""
  };

  function loadContacts(url='/contacts') {
    $.ajax({
      url: url,
      type: 'GET',
      success: function(response) {
        $('#listing-data').html(response);
      },
      error: function(xhr, status, error) {
          alert("Error loading content: " + error);
      }
    })
  }

  function filterData(name, value){
    let url = '/contacts';
    activeFilters[name] = value;
    let params = [];
    if (activeFilters.gender !== "") {
      params.push(`filters[$and][0][gender][$eq]=${activeFilters.gender}`);
    }

    if (activeFilters.search !== "") {
      params.push(`filters[$and][1][$or][0][name][$contains]=${activeFilters.search}`);
      params.push(`filters[$and][1][$or][1][email][$contains]=${activeFilters.search}`);
      params.push(`filters[$and][1][$or][2][contactCustomValues][value][$contains]=${activeFilters.search}`);
    }
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    loadContacts(url);
  }
  
  document.addEventListener('contact-created', function () {
    if (createModalInstance) {
        createModalInstance.hide();
    }
    loadContacts();
  });

  document.addEventListener('contact-updated', function () {
    if (updateModalInstance) {
        updateModalInstance.hide();
    }
    loadContacts();
  });

  document.addEventListener('contact-merged', function () {
    if (mergeContactModalInstance) {
        mergeContactModalInstance.hide();
    }
    loadContacts();
  });

  function addContact() {
    $.ajax({
        url: '/contacts/create',
        type: 'GET',
        success: function(response) {
            $('#model-content').html(response);
            const createModal = document.getElementById('contactModal');
            createModalInstance = new bootstrap.Modal(createModal);
            createModalInstance.show();
        },
        error: function(xhr, status, error) {
            alert("Error loading content: " + error);
        }
    })
  }

  function editContact(id) {
    $.ajax({
        url: '/contacts/'+id+'/edit',
        type: 'GET',
        success: function(response) {
            $('#model-content').html(response);
            const updateModal = document.getElementById('contactModal');
            updateModalInstance = new bootstrap.Modal(updateModal);
            updateModalInstance.show();
        },
        error: function(xhr, status, error) {
            alert("Error loading content: " + error);
        }
    })
  }

  function viewContact(id) {
    $.ajax({
        url: '/contacts/'+id,
        type: 'GET',
        success: function(response) {
            $('#model-content').html(response);
            const viewModal = document.getElementById('contactModal');
            updateModalInstance = new bootstrap.Modal(viewModal);
            updateModalInstance.show();
        },
        error: function(xhr, status, error) {
            alert("Error loading content: " + error);
        }
    })
  }

  function userAction(action, id) {
    let showMsg = document.getElementById("show_message");
    let userActionOption = {};
    if(action === "archive"){
      userActionOption = {
        url: '/contacts/'+id,
        type: 'DELETE',
      };
    }else if(action === "restore"){
      userActionOption = {
        url: '/contacts/'+id+'/restore',
        type: 'POST',
      };
    }else if(action === "delete"){
      userActionOption = {
        url: '/contacts/'+id+'/delete',
        type: 'DELETE',
      };
    }
    $.ajax({
      ...userActionOption,
      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
      success: function(response) {
        if(response.success === true){
          showMsg.classList.remove('hidden-msg');
          showMsg.classList.add('show-msg');
          showMsg.innerHTML = response.message;
        }else{
          showMsg.innerHTML = "something went wrong!";
        }
        setTimeout(()=>{
          showMsg.classList.add('hidden-msg');
          showMsg.classList.remove('show-msg');
        }, 5000);
      },
      error: function(xhr, status, error) {
          alert("Error loading content: " + error);
      }
    })
    loadContacts();
  }

  function selectContact(id){
    $.ajax({
        url: '/merge-contacts/list/'+id,
        type: 'GET',
        success: function(response) {
            $('#model-content').html(response);
            const mergeModal = document.getElementById('contactModal');
            mergeContactModalInstance = new bootstrap.Modal(mergeModal);
            mergeContactModalInstance.show();
        },
        error: function(xhr, status, error) {
            alert("Error loading content: " + error);
        }
    })
  }
  
</script>
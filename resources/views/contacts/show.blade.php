<!doctype html>
<html lang="en">
  <head>
    <title>Contact View</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.7.1.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.5/jquery.validate.min.js"></script>
  </head>
  <body>
    <div class="container">
      <div class="row justify-content-center">
        <h3>View Contact</h3>
        <table class="table table-bordered">
        <thead>
          <tr>
            <th>Name</th>
            <td>{{$contact->name}}</td>
          </tr>
          <tr>
            <th>Email</th>
            <td>{{$contact->email}}</td>
          </tr>
          <tr>
            <th>Phone</th>
            <td>{{$contact->phone_no}}</td>
          </tr>
          <tr>
            <th>Gender</th>
            <td>{{$contact->gender}}</td>
          </tr>
          <tr>
            <th>Profile Image</th>
            <td><img src="{{ asset('storage/' . $contact->profile_image) }}" width="70px" height="70px" style="border-radius: 10%;" alt="Profile Image"></td>
          </tr>
          <tr>
            <th>Additional File</th>
            <td>
              @if($contact->additional_file)
                  <a href="{{ Storage::url($contact->additional_file['path']) }}"
                     target="_blank">
                      {{ $contact->additional_file['name'] }}
                  </a>
                @endif
            </td>
          </tr>
          <tr>
            <th>Custom Fields</th>
            <td>
                @if(isset($contact->contactCustomValues) && count($contact->contactCustomValues))
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Label</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contact->contactCustomValues as $customVal)
                                <tr>
                                    <td>{{ $customVal->contactCustomField->name }}</td>
                                    <td>{{ $customVal->value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <span>No custom fields found</span>
                @endif
            </td>
        </tr>
        </thead>
      </table>
      </div>
    </div>
  </body>
</html>
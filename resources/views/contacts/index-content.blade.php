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
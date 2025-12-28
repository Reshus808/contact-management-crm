<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContactService;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class MergeContactController extends Controller
{
    public function __construct(protected ContactService $contactService) {}

    /**
     * Display a listing of the resource.
     */
    public function index($contactId)
    {
        $contacts = Contact::whereNot('id',$contactId)->where('is_merged', 0)->pluck('name','id')->toArray();

        return view('contacts.secondary-contact', compact('contacts', 'contactId'));
    }

    /**
     * merge contact to master contact.
     */
    public function merge(Request $request)
    {        
        $validator = Validator::make($request->all(), [
            'master_contact_id' => 'required|exists:contacts,id',
            'secondary_contact_id' => 'required|exists:contacts,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success'=>false,'message' => $validator->errors()]);
        }
        $contacts = $this->contactService->merge($request);

        return response()->json(['success'=>true,'message' => 'Contact merged successfully!']);
    }
}

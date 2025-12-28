<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContactService;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function __construct(protected ContactService $contactService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $allContacts = Contact::where('is_merged', 0);
        $mergeFlag = $allContacts->count() >= 2;
        $contacts = $allContacts->filter()->withTrashed()->paginate(10);
        
        if ($request->ajax()) {
            return view('contacts.index-content', compact('contacts', 'mergeFlag'))->render();
        }
        return view('contacts.index', compact('contacts', 'mergeFlag'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {        
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone_no' => 'sometimes|nullable|digits_between:10,15',
            'gender' => 'required',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'additional_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,csv,xlsx|max:5120',
            'custom_label' => 'sometimes|nullable|array',
            'custom_label.*' => 'required',
            'custom_type' => 'sometimes|nullable|array',
            'custom_type.*' => 'required',
            'custom_value' => 'sometimes|nullable|array',
            'custom_value.*' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['success'=>false,'message' => $validator->errors()]);
        }
        $contacts = $this->contactService->store($request);

        return response()->json(['success'=>true,'message' => 'Contact created successfully!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {

        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone_no' => 'sometimes|nullable|digits_between:10,15',
            'gender' => 'required',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'additional_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,csv,xlsx|max:5120',
            'custom_label' => 'sometimes|nullable|array',
            'custom_label.*' => 'required',
            'custom_type' => 'sometimes|nullable|array',
            'custom_type.*' => 'required',
            'custom_value' => 'sometimes|nullable|array',
            'custom_value.*' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['success'=>false,'message' => $validator->errors()]);
        }

        $contact = $this->contactService->update($request, $contact);

        return response()->json(['success'=>true,'message' => 'Contact Updated successfully!']);
    }

    /**
     * Archive the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return response()->json(['success'=>true,'message' => 'Contact Archived successfully!']);
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $contact = Contact::withTrashed()->where('id', $id)->first();
        $contact->restore();
        return response()->json(['success'=>true,'message' => 'Contact Restored successfully!']);
    }

    /**
     * deletePermanently the specified resource from storage.
     */
    public function deletePermanently(string $id)
    {
        $contact = Contact::withTrashed()->where('id', $id)->first();
        $contact->forceDelete();
        return response()->json(['success'=>true,'message' => 'Contact Deleted successfully!']);
    }
}

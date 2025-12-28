<?php

namespace App\Services;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Models\ContactCustomField;
use App\Models\ContactCustomValue;

class ContactService
{
    public function store(Request $data): Contact
    {
        $filePath = null;
        $uploadPath = null;
        if ($data->hasFile('profile_image')) {
            $filePath = $data->file('profile_image')->store('images', 'public');
        }
        if ($data->hasFile('additional_file')) {
            $file = $data->file('additional_file');
            $uploadPath = [
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('additional_files', 'public'),
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ];
        }

        $contact = new Contact;
        $contact->name = $data->name;
        $contact->email = $data->email;
        $contact->phone_no = $data->phone_no;
        $contact->gender = $data->gender;
        $contact->profile_image = $filePath;
        $contact->additional_file = $uploadPath ?? null;
        $contact->save();

        foreach ($data->custom_label ?? [] as $key => $label) {
            $contactCustomField = ContactCustomField::create([
                'contact_id' => $contact->id,
                'name' => $label,
                'type' => $data->custom_type[$key] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ContactCustomValue::create([
                'contact_id' => $contact->id,
                'contact_custom_field_id' => $contactCustomField->id,
                'value' => $data->custom_value[$key] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $contact;
    }

    public function update(Request $data, Contact $contact): Contact
    {
        $filePath = null;
        $uploadPath = null;
        if ($data->hasFile('profile_image')) {
            $filePath = $data->file('profile_image')->store('images', 'public');
        }
        if ($data->hasFile('additional_file')) {
            $file = $data->file('additional_file');
            $uploadPath = [
                'name' => $file->getClientOriginalName(),
                'path' => $file->store('additional_files', 'public'),
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ];
        }

        $contact->name = $data->name ?? $contact?->name;
        $contact->email = $data->email ?? $contact?->email;
        $contact->phone_no = $data->phone_no ?? $contact?->phone_no;
        $contact->gender = $data->gender ?? $contact?->gender;
        $contact->profile_image = $filePath ?? $contact?->profile_image;
        $contact->additional_file = $uploadPath ?? $contact?->additional_file;
        $contact->save();

        if(isset($data->custom_label)){
            $contact->contactCustomValues()->delete();
            $contact->contactCustomFields()->delete();
            foreach ($data->custom_label ?? [] as $key => $label) {
                $contactCustomField = ContactCustomField::create([
                    'contact_id' => $contact->id,
                    'name' => $label,
                    'type' => $data->custom_type[$key] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                ContactCustomValue::create([
                    'contact_id' => $contact->id,
                    'contact_custom_field_id' => $contactCustomField->id,
                    'value' => $data->custom_value[$key] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return $contact;
    }

    public function merge(Request $request)
    {
        $masterContact = Contact::findOrFail($request->master_contact_id);
        $secondaryContact = Contact::findOrFail($request->secondary_contact_id);

        foreach ($secondaryContact->contactCustomValues as $secContactVal) {
            $isDuplicate = false;
            if(count($masterContact->contactCustomValues)){
                foreach ($masterContact->contactCustomValues as $key => $masterContactVal) {
                    if($masterContactVal->value == $secContactVal->value && $masterContactVal->contactCustomField->name == $secContactVal->contactCustomField->name){
                        $secContactVal->delete();
                        $isDuplicate = true;
                        break;
                    }
                }
            }

            if ($isDuplicate) {
                continue;
            }
            $secContactVal->update([
                'contact_id' => $masterContact->id
            ]);
        }
        $secondaryContact->update([
            'is_merged' => 1,
            'merged_with' => $masterContact->id
        ]);
    }
}

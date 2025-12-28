<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ContactCustomValue;
use App\Models\ContactCustomField;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Abbasudo\Purity\Traits\Filterable;

class Contact extends Model
{
    use SoftDeletes, Filterable;

    protected $casts = [
        'additional_file' => 'array',
    ];
    protected $with = ['contactCustomValues', 'contactCustomFields'];
    protected $fillable = ['name', 'email', 'phone_no', 'gender', 'profile_image', 'additional_file', 'is_merged', 'merged_with'];

    public function contactCustomValues(): HasMany
    {
        return $this->hasMany(ContactCustomValue::class);
    }

    public function contactCustomFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }
}

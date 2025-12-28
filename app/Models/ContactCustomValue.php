<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Abbasudo\Purity\Traits\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\ContactCustomField;

class ContactCustomValue extends Model
{
    use SoftDeletes, Filterable;

    protected $fillable = ['contact_id', 'contact_custom_field_id', 'value'];

    protected $with = ['contactCustomField'];

    public function contactCustomField(): BelongsTo 
    {
        return $this->belongsTo(ContactCustomField::class, 'contact_custom_field_id');
    }
}

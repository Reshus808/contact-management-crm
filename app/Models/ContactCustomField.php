<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Abbasudo\Purity\Traits\Filterable;


class ContactCustomField extends Model
{
    use SoftDeletes, Filterable;

    protected $fillable = ['contact_id', 'name', 'type'];
}

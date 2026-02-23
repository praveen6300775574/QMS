<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
    'title',
    'slug',
    'user_id'
];

public function versions()
{
    return $this->hasMany(DocumentVersion::class);
}

public function latestVersion()
{
    return $this->hasOne(DocumentVersion::class)
        ->latestOfMany('version_number');
}
}

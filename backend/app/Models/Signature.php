<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signature extends Model
{
    use HasFactory;
    protected $fillable = ['project_id','signer_name', 'signer_role', 'signature_date'];
    protected $casts = ['signature_date' => 'date'];

     public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
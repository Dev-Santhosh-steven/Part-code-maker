<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Description extends Model
{
    use HasFactory;

    protected $table = 'descriptions';
    protected $fillable = ['part_description','description_code'];

    public function standardPartName()
{
    return $this->belongsTo(StandardPartName::class, 'standard_part_id', 'id');
}

    
}

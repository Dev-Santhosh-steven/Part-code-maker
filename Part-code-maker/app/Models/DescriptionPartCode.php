<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DescriptionPartCode extends Model
{
     protected $table = 'description_part_code';
    protected $fillable = ['part_description_id','standard_part_id','varient'];

    public function description()
    {
        return $this->belongsTo(Description::class, 'part_description_id');
    }

    public function standardPartName()
    {
        return $this->belongsTo(StandardPartName::class, 'standard_part_id');
    }
}


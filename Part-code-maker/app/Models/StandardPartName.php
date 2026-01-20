<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandardPartName extends Model
{
    use HasFactory;

    protected $table = 'standard_part_names';
    protected $fillable = ['standard_part_name',''];


    public function model()
    {
        return $this->belongsTo(ModelEntry::class, 'model_id', 'id');
    }

    public function partName()
    {
        return $this->belongsTo(PartName::class, 'standard_part_id', 'id');
    }
    
}

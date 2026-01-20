<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartName extends Model
{
    use HasFactory;

    protected $table = 'part_names';
    protected $fillable = ['model_id', 'part_name','standard_part_id'];


    public function model()
    {
        return $this->belongsTo(ModelEntry::class, 'model_id', 'id');
    }

        public function StandardPart()
    {
        return $this->belongsTo(StandardPartName::class, 'standard_part_id', 'id');
    }
}

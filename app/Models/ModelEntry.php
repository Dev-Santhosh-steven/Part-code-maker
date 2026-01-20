<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelEntry extends Model
{
    use HasFactory;

    protected $table = 'models'; 
    protected $fillable = ['model_no'];

    public function partNames()
    {
        return $this->hasMany(PartName::class, 'model_id', 'id');
    }
}

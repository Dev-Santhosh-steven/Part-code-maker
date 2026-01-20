<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    use HasFactory;


    protected $table = 'part_code';
    protected $fillable = [
        's_no_bom',
        'model_no_id',
        'part_name_id',
        'standard_part_id',
        'part_category_id',
        'capacity_id',
        'part_description_id',
        'brand_id',
        'supplier_id',
        'varient',
        'unique_number',
        'final_part_code',
    ];
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartCodeController;

Route::get('/create', [PartCodeController::class, 'create'])->name('part.create');
Route::post('/store', [PartCodeController::class, 'store'])->name('part.store');

Route::get('/models', [PartCodeController::class, 'createModel'])->name('models.create');
Route::post('/storemodel', [PartCodeController::class, 'storeModel'])->name('models.store');

Route::get('/capacities', [PartCodeController::class, 'createCapacity'])->name('capacity.create');
Route::post('/storeCapacities', [PartCodeController::class, 'storeCapacity'])->name('capacity.store');

Route::get('/descriptions', [PartCodeController::class, 'createDescription'])->name('description.create');
Route::post('/storeDescriptions', [PartCodeController::class, 'storeDescription'])->name('description.store');

Route::get('/Varients', [PartCodeController::class, 'createVarients'])->name('varients.create');

Route::post('/varients/validate', [PartCodeController::class, 'validateVarient'])->name('varients.validate');
Route::post('/storeVarients', [PartCodeController::class, 'storeVarients'])->name('varients.store');

Route::get('/brands', [PartCodeController::class, 'createBrands'])->name('brands.create');
Route::post('/storeBrands', [PartCodeController::class, 'storeBrands'])->name('brands.store');

Route::get('/suppliers', [PartCodeController::class, 'createSuppliers'])->name('suppliers.create');
Route::post('/storeSuppliers', [PartCodeController::class, 'storeSuppliers'])->name('suppliers.store');

Route::get('/categories', [PartCodeController::class, 'createCategories'])->name('categories.create');
Route::post('/storeCategories', [PartCodeController::class, 'storeCategories'])->name('categories.store');

Route::get('/PartName', [PartCodeController::class, 'createPartNames'])->name('part_names.create');
Route::post('/storePartNames', [PartCodeController::class, 'storePartNames'])->name('part_names.store');

Route::get('/StandardPartNames', [PartCodeController::class, 'createStandardPartName'])->name('standard_part_names.create');
Route::post('/storeStandardPartNames', [PartCodeController::class, 'storeStandardPartName'])->name('standard_part_names.store');


Route::post('/validate-part-standard', [PartCodeController::class, 'validatePartStandard'])->name('validate.part.standard');

Route::post('/generate-final-part-code', [PartCodeController::class, 'generateFinalPartCode'])->name('generate.final.part.code');

Route::get('/partcodes/check-final-code', [PartCodeController::class, 'checkFinalPartCode'])->name('partcodes.checkFinalCode');

Route::post('/check-unique-number', [PartCodeController::class, 'checkUnique'])->name('partcode.checkUnique');





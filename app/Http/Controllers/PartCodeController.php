<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelEntry;
use App\Models\Capacity;
use App\Models\Description;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\PartName;
use App\Models\Part;
use App\Models\StandardPartName;
use App\Models\DescriptionPartCode;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class PartCodeController extends Controller
{
    public function create()
    {
        $models = ModelEntry::all();
        $partNames = PartName::all();
        $standardPartNames = StandardPartName::all();
        $categories = Category::all();
        $capacities = Capacity::all();
        $descriptions = Description::all();
        $brands = Brand::all();
        $suppliers = Supplier::all();
        $descriptionPartCodes = DescriptionPartCode::with(['description', 'standardPartName'])->get();
        return view('part_code_creator', compact('models', 'partNames', 'standardPartNames', 'categories', 'capacities', 'descriptions', 'brands', 'suppliers','descriptionPartCodes'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        's_no_bom'           => 'required|numeric',
        'model_no_id'        => 'required|numeric',
        'part_name_id'       => 'required|numeric',
        'standard_part_id'   => 'required|numeric',
        'part_category_id'   => 'required|numeric',
        'capacity_id'        => 'required|numeric',
        'part_description_id'=> 'required|numeric',
        'brand_id'           => 'required|numeric',
        'supplier_id'        => 'required|numeric',
        'varient'            => 'required|numeric',
        'unique_number'      => 'required|numeric',
        'final_part_code'    => 'required|string|size:14|unique:part_code,final_part_code',
    ]);

    try {
        $part = \App\Models\Part::create($validated);

        return redirect()->back()->with('success', 'Part saved successfully with code: ' . $part->final_part_code);

    } catch (\Illuminate\Database\QueryException $e) {

        $errorMessage = $e->getMessage();
        return redirect()->back()->with('error', 'Failed to save part code. Error: ' . $errorMessage);

    } catch (\Exception $e) {

        $errorMessage = $e->getMessage();
        return redirect()->back()->with('error', 'An unexpected error occurred: ' . $errorMessage);
    }
}

    public function createModel()
    {

        $models = ModelEntry::orderBy('created_at', 'desc')->get();

        return view('models', compact('models'));
    }

    public function storeModel(Request $request)
    {
        $request->validate([
            'model_no' => 'required|string|max:255|unique:models,model_no',
        ]);

        ModelEntry::create([
            'model_no' => $request->model_no,   
        ]);

        return redirect()->back()->with('success', 'New Model Added');
    }

    public function createCapacity()
    {
        $capacities = Capacity::orderBy('created_at', 'desc')->get();

        return view('capacities', compact('capacities'));
    }

    public function storeCapacity(Request $request)
    {
        $request->validate([
            'capacity' => 'required|numeric',
            'capacity_code' => 'required|numeric',
        ]);

        Capacity::create([
            'capacity' => $request->capacity,
            'capacity_code' => $request->capacity_code,
        ]);

        return redirect()->back()->with('success', 'New Capacity Added');
    }

    public function createDescription()
    {
        $descriptions= Description::orderBy('created_at', 'desc')->get();
        $standardPartNames = StandardPartName::all();

        return view('descriptions', compact('descriptions', 'standardPartNames'));
    }

    public function storeDescription(Request $request)
    {
        $request->validate([
            'part_description' => 'required|string|max:255',
            'description_code' => 'required|string|max:2',
        ]);

        Description::create([
            'part_description' => $request->part_description,
            'description_code' => $request->description_code,
        ]);

        return redirect()->back()->with('success', 'New Description Added');
    }


        public function createVarients()
    {
        $descriptionPartCode = DescriptionPartCode::with(['description','standardPartName'])->orderBy('created_at','desc')->get();
        $descriptions = Description::all(); 
        $standardPartNames = StandardPartName::all(); 
        
        return view('varients', compact('descriptionPartCode','descriptions','standardPartNames'));
    }


  public function validateVarient(Request $request)
{
    $request->validate([
        'part_description_id' => 'required|exists:descriptions,id',
        'standard_part_id'    => 'required|exists:standard_part_names,id',
        'varient'             => 'required|numeric|digits:1',
    ]);

    $part_description_id = $request->part_description_id;
    $standard_part_id    = $request->standard_part_id;
    $varient             = (int)$request->varient;

    // 1) Exact triple exists
    $existsExact = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('standard_part_id', $standard_part_id)
        ->where('varient', $varient)
        ->exists();

    if ($existsExact) {
        return response()->json(['status' => 'error', 'message' => 'This entry is already taken.']);
    }

    // 2) Pair (part_description_id + standard_part_id) already exists
    $existsPair = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('standard_part_id', $standard_part_id)
        ->exists();

    if ($existsPair) {
        return response()->json(['status' => 'error', 'message' => 'This standard part already has a varient assigned for the selected description.']);
    }

    // 3) Varient already used for same description
    $existsVarientInDescription = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('varient', $varient)
        ->exists();

    if ($existsVarientInDescription) {
        return response()->json(['status' => 'error', 'message' => 'This varient number is already used for the selected Part Description.']);
    }

    // 4) Standard part already used in ANY description
    $existsStandardPartGlobal = DescriptionPartCode::where('standard_part_id', $standard_part_id)->exists();

    if ($existsStandardPartGlobal) {
        return response()->json(['status' => 'error', 'message' => 'This Standard Part is already used in another description.']);
    }

    return response()->json(['status' => 'success', 'message' => 'Validated successfully.']);
}


public function storeVarients(Request $request)
{
    $request->validate([
        'part_description_id' => 'required|exists:descriptions,id',
        'standard_part_id'    => 'required|exists:standard_part_names,id',
        'varient'             => 'required|numeric|digits:1',
    ]);

    $part_description_id = $request->part_description_id;
    $standard_part_id    = $request->standard_part_id;
    $varient             = (int)$request->varient;

    // 1) Exact triple
    $existsExact = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('standard_part_id', $standard_part_id)
        ->where('varient', $varient)
        ->exists();

    if ($existsExact) {
        return back()->withInput()->withErrors(['varient' => 'This entry is already taken.']);
    }

    // 2) Same description + same standard part
    $existsPair = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('standard_part_id', $standard_part_id)
        ->exists();

    if ($existsPair) {
        return back()->withInput()->withErrors(['varient' => 'This standard part already has a varient assigned for the selected description.']);
    }

    // 3) Same description + same varient
    $existsVarientInDescription = DescriptionPartCode::where('part_description_id', $part_description_id)
        ->where('varient', $varient)
        ->exists();

    if ($existsVarientInDescription) {
        return back()->withInput()->withErrors(['varient' => 'This varient number is already used for the selected Part Description.']);
    }

    // 4) Standard part already used in ANY description
    $existsStandardPartGlobal = DescriptionPartCode::where('standard_part_id', $standard_part_id)->exists();

    if ($existsStandardPartGlobal) {
        return back()->withInput()->withErrors(['standard_part_id' => 'This Standard Part is already used in another description.']);
    }

    DescriptionPartCode::create([
        'part_description_id' => $part_description_id,
        'standard_part_id'    => $standard_part_id,
        'varient'             => $varient,
    ]);

    return redirect()->back()->with('success', 'Varient added successfully.');
}


    public function createBrands()
    {
        $brands = Brand::orderBy('created_at','desc')->get();

        return view('brands', compact('brands'));
    }

    public function storeBrands(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|string|max:255',
            'brand_code' => 'required|string|max:2',
        ]);

        Brand::create([
            'brand_name' => $request->brand_name,
            'brand_code' => $request->brand_code,
        ]);

        return redirect()->back()->with('success', 'New Brand Added');
    }

        public function createSuppliers()
    {
        $suppliers = Supplier::orderBy('created_at','desc')->get();

        return view('suppliers', compact('suppliers'));
    }

    public function storeSuppliers(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_code' => 'required|string|max:2',
        ]);

        Supplier::create([
            'supplier_name' => $request->supplier_name,
            'supplier_code' => $request->supplier_code,
        ]);

        return redirect()->back()->with('success', 'New Supplier Added');
    }


    public function createCategories()
    {
        $categories = Category::orderBy('created_at','desc')->get();

        return view('categories', compact('categories'));
    }

    public function storeCategories(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'category_code' => 'required|string|max:2',
            
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'category_code' => $request->category_code,
        ]);

        return redirect()->back()->with('success', 'New Categories Added');
    }

    public function createPartNames()
    {
        $partNames = PartName::with(['model', 'standardPart'])->orderBy('created_at','desc')->get();
        $models = ModelEntry::all();
        $standardPartNames = StandardPartName::all();

        return view('part_name', compact('partNames','models','standardPartNames'));
    }

public function storePartNames(Request $request)
{
    $request->validate([
        'part_name' => 'required|string|max:255',
        'model_id' => 'required|exists:models,id',
        'standard_part_id' => 'required|exists:standard_part_names,id',
    ]);

    // Check if part_name already exists with a different standard_part_id
    $existingPart = PartName::where('part_name', $request->part_name)->first();

    if ($existingPart && $existingPart->standard_part_id != $request->standard_part_id) {
        return redirect()->back()
            ->withErrors(['standard_part_id' => 'Selected Standard Part Name does not match with this Part Name'])
            ->withInput();
    }

    PartName::create([
        'part_name' => $request->part_name,
        'model_id' => $request->model_id,
        'standard_part_id' => $request->standard_part_id,
    ]);

    return redirect()->back()->with('success', 'New Part Name Added');
}


        public function createStandardPartName()
    {
        $standardPartNames = StandardPartName::orderBy('created_at','desc')->get();

        return view('standard_part_name', compact('standardPartNames'));
    }

    public function storeStandardPartName(Request $request)
    {
        $request->validate([
            'standard_part_name' => 'string|max:255'
        ]);

        StandardPartName::create([
            'standard_part_name' => $request->standard_part_name
        ]);

        return redirect()->back()->with('success', 'New Standard Part Name Added');
    }


    public function validatePartStandard(Request $request)
    {
        $partNameId = $request->part_name_id;
        $standardPartId = $request->standard_part_id;

        $part = \App\Models\PartName::find($partNameId);

        if (!$part) {
            return response()->json(['valid' => false, 'message' => 'Invalid Part Name selected.']);
        }

        if ($part->standard_part_id != $standardPartId) {
            return response()->json([
                'valid' => false,
                'message' => '⚠️ The selected Standard Part Name does not match this Part Name.'
            ]);
        }

        return response()->json(['valid' => true, 'message' => '✅ Correct match.']);
    }


  public function generateFinalPartCode(Request $request) 
  
    {  
        $categoryCode = $request->input('category_code');
        $capacityCode = $request->input('capacity_code'); 
        $descriptionCode = $request->input('description_code'); 
        $brandCode = $request->input('brand_code');
        $supplierCode = $request->input('supplier_code'); 
        $variantCode = $request->input('variant_code'); 
        $uniqueNumber = $request->input('unique_number');  
        
            $codes = array_filter([ 
                $categoryCode, 
                $capacityCode, 
                $descriptionCode,
                $brandCode,  
                $supplierCode,
                $variantCode, 
                $uniqueNumber, ]); 
                
                $finalCode = implode('', $codes); 
        
        return response()->json(['final_part_code' => $finalCode]); 
    }
    
    public function checkFinalPartCode(Request $request)
{
    $finalCode = $request->input('final_part_code');

    $exists = PartCode::where('final_part_code', $finalCode)->exists();

    return response()->json(['exists' => $exists]);
}

public function checkUnique(Request $request)
{
    $uniqueNumber = (int) $request->unique_number;
    $finalPartCode = $request->final_part_code;

    // If finalPartCode is missing, just fall back to global
    if(!$finalPartCode){
        $exists = \DB::table('part_code')->where('unique_number', $uniqueNumber)->exists();

        $usedNumbers = \DB::table('part_code')->pluck('unique_number')->toArray();
    } else {
        // Extract prefix (everything except last 3 digits)
        $prefix = substr($finalPartCode, 0, -3);

        // Collect all unique_numbers belonging to this family
        $usedNumbers = \DB::table('part_code')->where('final_part_code', 'LIKE', $prefix.'%')->pluck('unique_number')->toArray();

        $exists = in_array($uniqueNumber, $usedNumbers);
    }

    // Find next available number
    $next = $uniqueNumber;
    while (in_array($next, $usedNumbers)) {
        $next++;
    }

    return response()->json([
        'exists' => $exists,
        'next'   => $next
    ]);
}


}

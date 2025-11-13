<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index(Request $request) {
        $brands = Brand::latest('id');

        if ($request->get('keyword')) {
            $brands = $brands->where('name', 'like', '%' . $request->get('keyword') . '%');
        }

        $brands = $brands->paginate(10);

        return view('admin.brands.list', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:brands,name',
            'slug' => 'required|unique:brands,slug',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $brand = new Brand();
        $brand->name = $request->name; 
        $brand->slug = $request->slug;
        $brand->status = $request->filled('status') ? $request->status : 1;
        $brand->save();

        return response()->json([
            'status' => true,
            'message' => 'Brand added successfully'
        ]);
    }

    public function edit($id, Request $request)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            $request->session()->flash('error', 'Record not found.');
            return redirect()->route('brands.index');
        }

        return view('admin.brands.edit', compact('brand'));
    }

    public function update($id, Request $request)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json([
                'status'=> false,
                'notFound'=> true,
                'message'=> 'Brand not found'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:brands,name,' . $brand->id,
            'slug' => 'required|unique:brands,slug,' . $brand->id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $brand->name = $request->name; 
        $brand->slug = $request->slug;
        $brand->status = $request->filled('status') ? $request->status : 1;
        $brand->save();

        return response()->json([
            'status' => true,
            'message' => 'Brand updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json([
                'status' => false,
                'message' => 'Brand not found'
            ]);
        }

        $brand->delete();

        return response()->json([
            'status' => true,
            'message' => 'Brand deleted successfully'
        ]);
    }

    // ✅ Added missing getSlug method
    public function getSlug(Request $request)
    {
        return response()->json([
            'status' => true,
            'slug' => Str::slug($request->title)
        ]);
    }
}

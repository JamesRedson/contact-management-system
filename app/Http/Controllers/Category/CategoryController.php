<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Http\Request;

use App\Models\Category;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index(Request $request)
	{

		// search input from user
		$searchKeyword = $request->search ?? null;

		$categories = Category::select('id', 'name', 'description')
												->where('name', 'LIKE', "%{$searchKeyword}%")
												->orWhere('description', 'LIKE', "%{$searchKeyword}%")
												->paginate(5)
												->withQueryString();

		return view('category.index', compact('categories', 'searchKeyword'));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return view('category.create');
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(StoreCategoryRequest $request)
	{
		// validation
		$data = $request->validated();

		// insert data
		$category = new Category;
		$category->name = $data['name'];
		$category->description = $data['description'];
		$category->save();

		// redirect
		return redirect()->route('categories.index')->with('status', 'Category created successfully!');
	}

	/**
	 * Display the specified resource.
	 */
	public function show(string $id)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Category $category)
	{
		return view('category.edit', compact('category'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(UpdateCategoryRequest $request, Category $category)
	{
		//validation
		$data = $request->validated();

		// update record
		$category->name 				= $data['name'];
		$category->description 	= $data['description'];
		$category->save();

		// redirect
		return redirect()->route('categories.index')->with('status', 'Category updated successfully!');
		
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Request $request, Category $category)
	{

		if ( $request->ajax() ) {

			//delete record
			$category->delete();

			return response()->json([
				'success'  => true,
				'message'  => 'Category has been deleted successfully'
			], Response::HTTP_OK);

		}

		// 

		// redirect
		// return redirect()->route('categories.index')->with('status', 'Category deleted successfully!');
	}
}

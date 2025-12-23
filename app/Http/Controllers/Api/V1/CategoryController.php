<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Services\V1\CategoryService;
use App\Http\Requests\V1\CategoryRequest;

class CategoryController extends Controller
{
    protected $categoryService;
    public function __construct(CategoryService $categoryService){
        $this->categoryService = $categoryService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return self::success($this->categoryService->getAllCategories(),'the categories in the blog:',200);
    }

    // get gategory with his posts
    public function getCategoriesWithPosts(){
        $categories = Category::with('posts:id,name')->get();
        return self::success($categories, 'Category with his posts :', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
         $data = $this->categoryService->createCategory($request->validated());
        return self::success($data, 'Category created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
    return self::success($category, 'Category retrieved successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */

     public function update(Category $category, CategoryRequest $request){
       $updatedCategory = $this->categoryService->updateCategory($category,$request->validated()
    );
    return self::success($updatedCategory,'Category updated successfully', 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
    $this->categoryService->deleteCategory($category);

    return self::success(null, 'Category deleted successfully', 200);
   }

}

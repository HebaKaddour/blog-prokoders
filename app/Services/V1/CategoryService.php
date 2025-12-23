<?php
namespace App\Services\V1;

use App\Models\Category;

class CategoryService {

    public function getAllCategories()
    {
      return Category::all();
    }

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

        public function updateCategory(Category $category, array $data): ?Category
    {
        $category->update($data);
        return $category;
    }

    public function deleteCategory(Category $category): void
    {
        $category->delete();
    }


}

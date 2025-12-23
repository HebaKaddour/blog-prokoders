<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Post;
use App\Services\V1\PostService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Post\StorePostRequest;
use App\Http\Requests\V1\Post\UpdatePostRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $postService;
    public function __construct(PostService $postService){
        $this->postService = $postService;
    }
    public function index()
    {
         return self::success($this->postService->getAllPosts(),'the posts in the blog:',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $this->postService->createPost($request->validated());
        return self::success($data, 'Post created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
    return self::success($post, 'post retrieved successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
    $updatedpost = $this->postService->updateCategory($post,$request->validated()
    );
    return self::success($updatedpost,'Post updated successfully', 200);

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->postService->deleteCategory($post);

    return self::success
    (null, 'Post deleted successfully', 200);
    }
}

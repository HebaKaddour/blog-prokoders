<?php
namespace App\Services\V1;

use App\Models\Post;

class PostService{

     public function getAllPosts()
    {
      return Post::all();
    }

     public function createPost(array $data)
    {
        return Post::create($data);
    }

        public function updateCategory(Post $post, array $data): ?Post
    {
        $post->update($data);
        return $post;
    }

    public function deleteCategory(Post $post): void
    {
        $post->delete();
    }


}

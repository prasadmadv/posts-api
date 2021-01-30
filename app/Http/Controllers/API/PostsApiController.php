<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostsApiController extends Controller
{
    public function index(){
    	return Post::all();
    }

    public function store(Post $post){
    	request()->validate([
			'title'=>'required',
			'content'=>'required',
		]);

		return Post::create([
			'title'=> request('title'),
			'content'=> request('content'),
		]);
    }

    public function update(Post $post){
    	request()->validate([
			'title'=>'required',
			'content'=>'required',
		]);
		$post->update([
			'title'=> request('title'),
			'content'=> request('content'),
		]);
		return $post;
    }
    
    public function destroy(Post $post){
    	$post->delete();
		return ['message'=>'Successfully deleted!'];
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\BaseController as BaseController;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class PostController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['posts'] = Post::all();

        // return response()->json([
        //     'status' => true,
        //     'message' => 'All post data.',
        //     'data' => $data,
        // ],200);

        return $this->sendResponse($data, 'All post data');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateUser  = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'required|mimes:png,jpg,jpeg,gif',
            ]
            );

        if($validateUser->fails())
        {
            // return response()->json([
            //     'status' =>false,
            //     'message' =>'Validation Error',
            //     'error' => $validateUser->errors()->all()
            // ],401);

            return $this->sendError('Validation Error',$validateUser->errors()->all());

        }

        $img = $request->image;
        $ext = $img->getClientOriginalExtension();
        $imageName = time().'.'.$ext;
        $img->move(public_path(). '/uploads',$imageName);


        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        // return response()->json([
        //     'status' =>true,
        //     'message' =>'Post Created Successfully',
        //     'post' => $post,
        // ],200);

        return $this->sendResponse($post, 'Post Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['post'] = Post::select(
            'id',
            'title',
            'description',
            'image',
        )->where(['id'=> $id])->get();

        // return response()->json([
        //     'status' =>true,
        //     'message' =>'Single Post Created Successfully',
        //     'data' => $data,
        // ],200);

        return $this->sendResponse($data, 'Single Post Created Successfully');
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateUser  = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'required|mimes:png,jpg,jpeg,gif',
            ]
            );

        if($validateUser->fails())
        {
            // return response()->json([
            //     'status' =>false,
            //     'message' =>'Validation Error',
            //     'error' => $validateUser->errors()->all()
            // ],401);

            return $this->sendError('Validation Error',$validateUser->errors()->all());
        }

        $postImage = Post::select('id','image')
        ->where(['id' => $id])->get();

        if($request->image != '')
        {
            $path = public_path(). '/uploads';

            if($postImage[0]->image != '' && $postImage[0]->image != null)
            {
                $old_file = $path.$postImage[0]->image;

                if(file_exists($old_file))
                {
                    unlink($old_file);
                }
            }

            $img = $request->image;
            $ext = $img->getClientOriginalExtension();
            $imageName = time().'.'.$ext;
            $img->move(public_path(). '/uploads',$imageName); 
            
        }else{
            $imageName = $postImage->image; 
        }

        $post = Post::where(['id' => $id])->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        // return response()->json([
        //     'status' =>true,
        //     'message' =>'Post Updated Successfully',
        //     'post' => $post,
        // ],200);

        return $this->sendResponse($post, 'Post Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $imagePath = Post::select('image')->where('id',$id)->get();

        $filePath = public_path(). '/uploads/'. $imagePath[0]['image'];

        unlink($filePath);

        $post = Post::where('id',$id)->delete();

        // return response()->json([
        //     'status' =>true,
        //     'message' =>'Your post removed Successfully',
        //     'post' => $post,
        // ],200);


        return $this->sendResponse($post, 'Your post removed Successfully');

    }
}

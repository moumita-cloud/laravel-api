<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['post'] = Post::all();
        
        return $this->sendResponse($data,'All Post Data');
       /*  return response()->json([
            'status' => true,
            'message'=> 'All Post Data',
            'data' => $data,
            
        ],200); */
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'nullable'
            ]
        );

        if($validation->fails()){
           /*  return response()->json([
                'status' =>false,
                'messege' => 'validation error',
                'error' => $validation->errors()->all()
            ],404); */
            return $this->errorResponse('Validation Error',$validation->errors()->all());

        }

        $image = $request->image;
        if($image !="" && $image !=null){
            $extension = $image->getClientOriginalExtension();
            $imageName = time().'.'.$extension;
            $path = $image->move(public_path().'/uploads',$imageName);
        }
        

        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName ?? NULL,
        ]);


       /*  return response()->json([
            'status'=> true,
            'message' => 'post created Successfully',
            'data' => $post,

        ],200); */
        return $this->sendResponse($post,'post created Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['post'] = Post::select('id','title','description','image')->where('id',$id)->get();
    
        /* return response()->json([
            'status' => true,
            'message' => 'Single post  Data',
            'data' => $data
        ],200); */

        return $this->sendResponse($data,'Single post Data');

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $validation = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'description' => 'required',
                'image' => 'nullable|image|mimes:jpeg,png,jpg'
            ]
        );

        if($validation->fails()){
           /*  return response()->json([
                'status' =>false,
                'messege' => 'validation error',
                'error' => $validation->errors()->all()
            ],404); */
            return $this->errorResponse('Validation Error',$validation->errors()->all());

        }

        $postData = Post::select('image')->where('id',$id)->get();
        $imageName = $postData[0]['image'];
        if( $request->image !=''){

            if($postData !='' &&  $postData !=null){
                $old_image = public_path('uploads/'.$imageName);

               if(file_exists($old_image)){
                    unlink($old_image);
               } 
            }
           
            $image = $request->image;
            $extension = $image->getClientOriginalExtension();
            $imageName = time().'.'.$extension;
            $path = $image->move(public_path().'/uploads',$imageName);
        }
        

        $post = Post::where('id',$id)->Update([
            'title' => $request->title,
            'description' => $request->description,
            'image' =>$imageName
        ]);

         return $this->sendResponse($post,'post updated Successfully');

        /* return response()->json([
            'status'=> true,
            'message' => 'post updated Successfully',
            'data' => $post,

        ],200); */
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $image = Post::select('image')->where('id',$id)->get();
        $file_path = public_path('uploads/'.$image[0]['image']);
        //echo $file_path;exit;
        if(file_exists($file_path,)){
            unlink($file_path);
        }
        $post = Post::where('id',$id)->delete();

       /*  return response()->json([
            'status' => true,
            'message' => 'Post Deleted Successfully',
            'data' => $post,
        ],200); */

        return $this->sendResponse($post,'Post Deleted Successfully');

    }
}

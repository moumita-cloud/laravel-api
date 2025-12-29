@extends('layouts')

@section('title')
    <h2>Dashboard Now</h2>   
@endsection

@section('content')
    <div class="container">
        <div class="row col-5">
            <button class="btn btn-primary" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPostModal">Add new</button>
            <button class="btn btn-sm btn-danger" id="logout">Logout</button>
        </div>
        <div class="row col-8" id="showallpost">
           
        </div>
    
    </div>

    <!-- addpost Modal -->
    <div class="modal fade" id="addPostModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addPost">
                <div class="modal-body">
                
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title">
                        
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="textarea" class="form-control" id="description">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="">Upload Image</label>
                        <br>
                        <input type="file" class="form-control" id="image">
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="form-submit">Submit</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <!-- updatepost Modal -->
    <div class="modal fade" id="updatePostModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="updateModalLabel">Update Post</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updatePost">
                <div class="modal-body">
                
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Title</label>
                        <input type="text" class="form-control" id="edittitle" value="">
                        <input type="hidden" id="postid" value="">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <input type="textarea" class="form-control" id="editdescription" value="">
                    </div>
                    <div class="mb-3">
                        <img src="" alt="image" id="postImage" width="50px" height="50px">
                        <label class="form-label" for="">Upload Image</label>
                        <br>
                        <input type="file" class="form-control" id="editimage" accept="image/*">
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="update-submit">Submit</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
            </div>
        </div>
    </div>
    <!-- singlepost Modal -->
    <div class="modal fade" id="singlePost" tabindex="-1" aria-labelledby="singleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="singleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>
    <!-- Delete -modal -->
    <div class="modal fade" id="deletePost" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="deleteModalLabel">Delete Post</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deletePostModal">
                <div class="modal-body">
                    <p>Are you sure you want to delete this post?</p>
                    <input type="hidden" id="post-id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-danger" id="delete-post" data-bs-dismiss="modal">Yes</button>

                </div>
            </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelector('#logout').addEventListener('click',function(){
            const token = localStorage.getItem('api_token');
            fetch('/api/logout',{
                method: 'POST',
                headers:{
                    'Authorization': `Bearer ${token}`,
                }
                
            }).then(response => response.json()).then(data =>{
               // console.log(data);
                window.location.href="http://localhost:8000/";
            });
        })

        function loadData(){
            const token = localStorage.getItem('api_token');

            fetch('api/post/',{
                method:'GET',
                headers:{
                    'Authorization' : `Bearer ${token}`,
                    'contentType' : 'apllication/json'
                }
            }).then(res =>res.json())
            .then(data=>{
                
                var postData = data.data.post;
                //console.log(postData)
             const postContainer = document.querySelector('#showallpost');
                postContainer.innerHTML ="";
             var tableData = `<table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>`;
                postData.forEach(post => {
                       
                    tableData += `<tr>
                                    <td>${post.id}</td>
                                    <td>${post.image && post.image !== '' ? `<img src="uploads/${post.image}" width="50" height="50">`: '<span>No Image</span>'}</td>
                                    <td>${post.title}</td>
                                    <td>${post.description}</td>
                                    <td>
                                       <button class="btn btn-primary" class="btn btn-primary" data-bs-postid="${post.id}" data-bs-toggle="modal" data-bs-target="#singlePost">View</button>
                                       <button type="button" class="btn btn-success" data-bs-postid="${post.id}" data-bs-toggle="modal" data-bs-target="#updatePostModal">Update</button>
                                       <button type="button" class="btn btn-danger" data-bs-postid="${post.id}" data-bs-toggle="modal" data-bs-target="#deletePost">Delete</button>    

                                    </td>
                                </tr>`;
                });
                
            tableData += `</table>`;
 
            postContainer.innerHTML = tableData;
            })
             
        }
        loadData();

        //let deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        let addPostClose = new bootstrap.Modal(document.getElementById('addPostModal'));
        var singleModal = document.querySelector('#singlePost');
        if (singleModal) {
            singleModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget
                const postid = button.getAttribute('data-bs-postid')
                const token = localStorage.getItem('api_token');
                const modalBody = document.querySelector('#singlePost .modal-body');
                modalBody.innerHTML = "";
                //console.log(token);

                fetch(`/api/post/${postid}`,{
                    method : 'GET',
                    headers : {
                        'Authorization' : `Bearer ${token}`,
                        'Content-Type' : 'application/json'
                    }
                }).then(response => response.json())
                .then(data =>{
                    var postData = data.data.post[0];

                    modalBody.innerHTML =`
                                Title: ${postData.title},
                                <br>
                                Description: <p>${postData.description}</p>
                                <br>
                                <img src="uploads/${postData.image}" width="50px" height="50px">
                    `;

                })
            })
        }

        const addPost = document.querySelector('#addPostModal');

        if(addPost){
            addPost.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget
                const token = localStorage.getItem('api_token');
                
            })
        }

        var addForm = document.querySelector("#form-submit").addEventListener('click',function(e){
            e.preventDefault();
            const token = localStorage.getItem('api_token');
            var title= document.querySelector('#title').value;
            var description = document.querySelector('#description').value;
            var image = document.querySelector('#image').files[0];

            var formData = new FormData();

            formData.append('title',title);
            formData.append('description',description);

            formData.append('image',image);

            //console.log(description);
            if(name !="" || description !="" ){
                fetch('/api/post',{
                    method: 'POST',
                    body:formData,
                    headers:{
                        'Authorization' : `Bearer ${token}`,
                    }
                })
                .then(response => response.json()).then(data => {
                    if(data.status == true){
                        addPost.hide();
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                        loadData();
                    }
                    
                })
            }  

        })

        var updateModal = document.querySelector('#updatePostModal');
        if(updateModal){
            updateModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget
                const id = button.getAttribute('data-bs-postid');
                const token = localStorage.getItem('api_token');

                fetch(`/api/post/${id}`,{
                    method: 'GET',
                    headers:{
                        'Authorization' : `Bearer ${token}`,
                        'Content-Type' : 'application/json',
                    }
                }).then(response => response.json()).then(data =>{
                    const postData = data.data.post[0];
                    document.querySelector('#postid').value = postData.id;
                    document.querySelector('#edittitle').value = postData.title;
                    document.querySelector('#editdescription').value=postData.description;
                    document.querySelector('#postImage').src=`/uploads/${postData.image}`;

                })
                
            })

        }

        //updateForm modal
        var updatePost = document.querySelector('#updatePost');

        updatePost.onsubmit = async (e) =>{
            e.preventDefault();
             var id = document.querySelector('#postid').value;
             var title = document.querySelector('#edittitle').value;
            var description = document.querySelector('#editdescription').value;
            console.log(id);
            const token = localStorage.getItem('api_token');

            var formdata = new FormData();

            formdata.append('id',id);
            formdata.append('title',title);
            formdata.append('description',description);
            if(!document.querySelector('#editimage').files[0] == ''){
                 var image = document.querySelector('#editimage').files[0];
                 formdata.append('image',image)
            }

            let response = await fetch(`/api/post/${id}`,{
                method: 'POST',
                body : formdata,
                headers:{
                    'Authorization' : `Bearer ${token}`,
                    'X-HTTP-Method-Override' : 'PUT'
                }
            }).then(response => response.json()).then(data => {
                console.log(data);
                window.location.href="http://127.0.0.1:8000/allpost";
            })
           

        }
        
        var deleteId ="";
        const deleteModal = document.querySelector('#deletePost');
        if(deleteModal){
             deleteModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget
                deleteId = button.getAttribute('data-bs-postid');
                
                //deleteId =  document.querySelector('#post-id').value = id;
             })
        }

        document.querySelector('#delete-post').addEventListener('click',function(){
           
            const token = localStorage.getItem('api_token');
            
            fetch(`/api/post/${deleteId}`,{
                method:'DELETE',
                headers:{
                    'Authorization' : `Bearer ${token}`
                }
            }).then(response => response.json()).then(data => {
                console.log(data);
            })
        })

       /*  updatePost.addEventListener('click',function(e){
            e.preventDefault();
            console.log(123);
            var title = document.querySelector('#edittitle').value;
            var description = document.querySelector('#editdescription').value;
            var title = document.querySelector('#editimage').value;

            console.log(description);
        }) */





            

        
    </script>
@endpush
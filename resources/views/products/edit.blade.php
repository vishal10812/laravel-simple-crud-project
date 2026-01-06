<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple Laravel 12 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="bg-dark py-3">
        <h3 class="text-white text-center">Simple Laravel 12 CRUD </h3>
</div>
  <div class="container">
     <div class="row justify-content-center mt-4">
        <div class="col-md-10 d-flex justify-content-end">
             <a href="{{route('products.index')}}"class="btn btn-dark">Back</a>
        </div>
      <div class="row d-flex justify-content-center">
            <div class="col-md-10">
                 <div class="card borde-0 shadow-lg my-5">
                    <div class="card-header bg-dark">
                        <h3 class="text-white">Edit Product</h3>
                    </div>
                    <form enctype ="multipart/form-data" action="{{route('products.update',$product->id)}}" method="post">
                       @method('put')
                        @csrf
                    <div class="card-boady">
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Name</lable>
                            <input value="{{old('name',$product->name)}}" type="text" class="@error('name')is-invalid @enderror form-control form-control-lg" placeholder="Name" name="name">
                            @error('name')
                               <p class="invalid-feedback">{{$message}}</p>
                               @enderror
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Category</lable>
                            <input  value="{{old('category',$product->category)}}" type="text" class=" @error('category')is-invalid @enderror form-control form-control-lg" placeholder="Category" name="category">
                            @error('category')
                               <p class="invalid-feedback">{{$message}}</p>
                               @enderror
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Price</lable>
                            <input  value="{{old('Price',$product->price)}}" type="text" class="  @error('price')is-invalid @enderror form-control form-control-lg" placeholder="Price" name="price">
                             @error('price')
                               <p class="invalid-feedback">{{$message}}</p>
                               @enderror
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Description</lable>
                            <textarea placeholder="Description" class="form-control" name="description" cols="30" rows="3"> {{old('Description',$product->description)}}</textarea>
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label">Image</lable>
                            <input type="file" class="form-control form-control-lg" placeholder="Image" name="image">
                             @if ($product->image != "")
                                   <img class="w-2 my-1" src="{{asset('uploads/products/'.$product->image)}}" alt="">
                                @endif
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-lg btn-primary">Update</button>
                        </div>
                    </div>
                   </form>
                 </div>
</div>
</div>
</div>
  </body>
</html>
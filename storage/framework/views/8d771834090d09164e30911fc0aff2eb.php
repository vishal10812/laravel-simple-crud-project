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
             <a href="<?php echo e(route('products.index')); ?>"class="btn btn-dark">Back</a>
        </div>
      <div class="row d-flex justify-content-center">
            <div class="col-md-10">
                 <div class="card borde-0 shadow-lg my-5">
                    <div class="card-header bg-dark">
                        <h3 class="text-white">Edit Product</h3>
                    </div>
                    <form enctype ="multipart/form-data" action="<?php echo e(route('products.update',$product->id)); ?>" method="post">
                       <?php echo method_field('put'); ?>
                        <?php echo csrf_field(); ?>
                    <div class="card-boady">
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Name</lable>
                            <input value="<?php echo e(old('name',$product->name)); ?>" type="text" class="<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> form-control form-control-lg" placeholder="Name" name="name">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                               <p class="invalid-feedback"><?php echo e($message); ?></p>
                               <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Category</lable>
                            <input  value="<?php echo e(old('category',$product->category)); ?>" type="text" class=" <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> form-control form-control-lg" placeholder="Category" name="category">
                            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                               <p class="invalid-feedback"><?php echo e($message); ?></p>
                               <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Price</lable>
                            <input  value="<?php echo e(old('Price',$product->price)); ?>" type="text" class="  <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> form-control form-control-lg" placeholder="Price" name="price">
                             <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                               <p class="invalid-feedback"><?php echo e($message); ?></p>
                               <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label h5">Description</lable>
                            <textarea placeholder="Description" class="form-control" name="description" cols="30" rows="3"> <?php echo e(old('Description',$product->description)); ?></textarea>
                        </div>
                        <div class="mb-3>
                            <lable for=" class="form-label">Image</lable>
                            <input type="file" class="form-control form-control-lg" placeholder="Image" name="image">
                             <?php if($product->image != ""): ?>
                                   <img class="w-2 my-1" src="<?php echo e(asset('uploads/products/'.$product->image)); ?>" alt="">
                                <?php endif; ?>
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
</html><?php /**PATH C:\xampp\htdocs\myproject\resources\views/products/edit.blade.php ENDPATH**/ ?>
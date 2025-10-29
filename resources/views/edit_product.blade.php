@extends('layouts')

@section('title', 'Edit Product | TechPartsHub')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
  <h2 class="mb-4 text-center">Edit Product</h2>

  <form action="" method="" enctype="multipart/form-data">

    <div class="mb-3">
      <label class="form-label">Product ID</label>
      <input type="text" class="form-control" name="product_id" value="" >
    </div>

    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" class="form-control" name="name" value="">
    </div>

    <div class="mb-3">
      <label class="form-label">Product Category</label>
      <select class="form-select" name="cat" required>
          <option value="">Select a Category</option>
          <option value="Processor">Processor</option>
          <option value="Motherboard" >Motherboard</option>
          <option value="RAM" >RAM</option>
          <option value="Storage" >Storage</option>
          <option value="GPU" >GPU</option>
          <option value="Power Supply">Power Supply</option>
          <option value="Peripherals">Peripherals</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Quantity</label>
      <input type="number" class="form-control" name="qty" value="">
    </div>

    <div class="mb-3">
      <label class="form-label">Price (₱)</label>
      <input type="number" step="0.01" class="form-control" name="price" value="">
    </div>

    <div class="mb-3">
      <label class="form-label">Current Picture</label><br>
             
      <input type="" class="form-control" name="picture" accept="image/*">
    </div>

    <div class="d-flex justify-content-between">
      <a href="" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-warning">Update Product</button>
    </div>
  </form>
</div>
@endsection

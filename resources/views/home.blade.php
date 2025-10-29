@extends('layouts')

@section('title', 'Home | TechPartsHub')

@section('content')
<!-- Hero Section -->
<section class="bg-light py-5 text-center">
  <div class="container">
    <h1 class="display-4 fw-bold">Welcome to TechPartsHub</h1>
    <p class="lead">Your trusted source for high-quality computer components and accessories.</p>
    <form class="d-flex justify-content-center mt-4" style="max-width: 500px; margin: auto;">
      <input class="form-control me-2" type="search" placeholder="Search products...">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
  </div>
</section>

<!-- Featured Products -->
<section class="py-5">
  <div class="container">
    <h2 class="mb-4 text-center">Available Products</h2>
    <div class="row g-4">
      <!-- Example Product Card -->
      <div class="col-md-4">
        <div class="card h-100">
          <img src="https://via.placeholder.com/300" class="card-img-top" alt="Product">
          <div class="card-body text-center">
            <h5 class="card-title">Gaming Mouse</h5>
            <p class="card-text">Category: Accessories</p>
            <p class="fw-bold">₱850.00</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

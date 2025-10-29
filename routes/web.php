<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productcontroller;

route::get('/viewproduct', [productcontroller::class, 'index'])->name('product.view');
route::get('/productview', [productcontroller::class, 'product_manage'])->name('product.list');
route::get('/products/add',[productcontroller::class, 'product_create'])->name('product.create');
route::post('/product/add', [productcontroller::class, 'product_save'])->name('product.save');
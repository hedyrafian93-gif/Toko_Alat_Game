<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryModel; 

class CategoryController extends Controller
{
    public function index()
    {
        $data = CategoryModel::all();
        return view('Category.index', compact('data'));
    }
}

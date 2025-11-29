<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    public function index()
    {
        return view('superadmin.store/new-store-enquiries');
    }

    
    public function allStore()
    {
        return view('superadmin.store/all-store');
    }

}
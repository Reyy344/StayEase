<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
class UserController extends Controller
{
    /**
     * 
     * 
     * 
     * 
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        return view('dashboard');
    }
}
?>
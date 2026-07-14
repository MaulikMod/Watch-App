<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Users;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function admin(){
        $c_count=Category::count();
        $p_count=Product::count();
        $o_count=Cart::where('status',1)->count();
        $u_count=Users::count();
        $r=Cart::where('status',1)->sum('total');
        $orders=Cart::where('status',1)->latest()->get();
        return view('adminhome',compact('c_count','p_count','o_count','u_count','r','orders'));
    }
    
    //
    public function index()
    {
        return view('register');
    }
    public function index1()
    {
        return view('login');
    }
    public function register(Request $request)
    {
        $request->validate(
            [
                "fullname" => "required",
                "username" => "required | unique:user",
                "password" => "required | min:6",
                "cpwd" => "required | same:password",
                "email" => "required | email | unique:user",
                "address" => "required",
                "mobileno" => "required | numeric | digits:10"
            ]
        );


        $table = new Users();
        $table->username = $request->username;
        $table->password = $request->password;
        $table->fullname = $request->fullname;
        $table->email = $request->email;
        $table->mobileno = $request->moblieno;
        $table->address = $request->address;
        $table->save();

        return redirect("login")->withSuccess("Registed");
    }
    public function login(Request $request)
    {

        if (strcmp($request->username, "admin") == 0 && strcmp($request->password, "admin") == 0) {
            return redirect('/admin');
        } else {
            $data = Users::where("username", $request->username)
                ->where("password", $request->password)->first();

            if ($data == null) {
                return redirect("login")->withSuccess("Invalid Username/Password");
            } else {
                session()->put('user',$data);
                return redirect("/");
            }
        }
    }
    public function getAllUser() {
        $data=Users::get();
        return view('adminuser',compact('data'));
    }

    
    public function shop(){
        $cats=Category::get();
        $prods=Product::get();
        return view('shop',compact('cats','prods'));
    }

    public function shop1($id){
        $cats=Category::get();
        $prods=Product::where('category',$id)->get();
        return view('shop',compact('cats','prods'));
    }

    public function home(){
        $cats=Category::get();
        $prods=Product::get();
        return view('home',compact('cats','prods'));
    }

    public function search(Request $request){
        // $cats=Category::get();
        $prods=Product::where('product_name','LIKE','%'.$request->search."%")->get();
        return view('shop',compact('prods'));
    }

    public function more($id){
        $product=Product::where("_id",$id)->first();
        return view('productdetail',compact('product'));
    }   

    public function dispOrders(){
        $orders=Cart::where('status',1)->latest()->get();
        return view('adminorders',compact('orders'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    
public function home(){

return view ("store.home");

}

public function about(){

return view ("store.about");

}

public function contact(){

return view ("store.contact");

}
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    public function emailPreview(Request $request)
    {
        // Validate form data
        $productname = "(unspecified)";
        $username = "(unspecified)";
        $organisation = "(unspecified)";
        $phonenumber = "(not provided)";
        $email = "(not provided)";
        $address = "(not provided)";

        if($request->productname != "" && $request->productname != NULL) {
            $productname = $request->productname;
        }
        if($request->username != "" && $request->username != NULL) {
            $username = $request->username;
        }
        if($request->organisation != "" && $request->organisation != NULL) {
            $organisation = $request->organisation;
        }
        if($request->phonenumber != "" && $request->phonenumber != NULL) {
            $phonenumber = $request->phonenumber;
        }
        if($request->email != "" && $request->email != NULL) {
            $email = $request->email;
        }
        if($request->address != "" && $request->address != NULL) {
            $address = $request->address;
        }

        return view('product.preview', ['productname' => $productname, 'username' => $username, 'organisation' => $organisation, 'phonenumber' => $phonenumber, 'email' => $email, 'address' => $address]);
    }
}

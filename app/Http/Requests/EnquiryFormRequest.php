<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class EnquiryFormRequest extends FormRequest
{
    public function rules(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'productname' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'organisation' => 'required|string|max:255',
            'phonenumber' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'address' => 'required|string',
        ]);
        
        return [$validated];
    }
}
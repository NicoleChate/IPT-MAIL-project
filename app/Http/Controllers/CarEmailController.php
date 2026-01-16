<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer; 
use Illuminate\Support\Facades\Mail;
use App\Mail\NewcarproductEmail;

class CarEmailController extends Controller
{
    public function send(Car $car)
    {
        // Get all customers' emails dynamically
        $emails = Customer::pluck('email')->toArray();

        //  Filter invalid emails
        $emails = array_filter($emails, fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL));

        if (!empty($emails)) {
            try {
                Mail::to($emails)->send(new NewcarproductEmail($car));
            } catch (\Exception $e) {
                \Log::error('Mail send error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Emails sent successfully!');
    }
}

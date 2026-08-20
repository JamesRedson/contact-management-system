<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
	/**
	 * Handle the incoming request.
	 */
	public function __invoke(Request $request)
	{

		$totalUsers 				= User::count();
		$totalContacts 			= Contact::count();
		$totalCategories 		= Category::count();

		return view('dashboard', compact('totalUsers', 'totalContacts', 'totalCategories'));
	}
}

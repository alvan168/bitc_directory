<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCompanies = Company::approved()
            ->latest('approved_at')
            ->take(6)
            ->get();
        
        $categories = Company::approved()
            ->select('category')
            ->distinct()
            ->pluck('category');
        
        $stats = [
            'total_companies' => Company::approved()->count(),
            'total_categories' => Company::approved()->distinct('category')->count('category'),
            'total_cities' => Company::approved()->distinct('city')->count('city'),
        ];

        return view('home', compact('featuredCompanies', 'categories', 'stats'));
    }

    public function directory(Request $request)
    {
        $query = Company::approved()->with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $companies = $query->latest('approved_at')->paginate(12);
        
        $categories = Company::approved()
            ->select('category')
            ->distinct()
            ->pluck('category');
        
        $cities = Company::approved()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('directory', compact('companies', 'categories', 'cities'));
    }

    public function show(Company $company)
    {
        // Only show approved companies
        if ($company->status !== 'approved') {
            abort(404);
        }

        $company->load('user');
        
        $relatedCompanies = Company::approved()
            ->where('category', $company->category)
            ->where('id', '!=', $company->id)
            ->take(3)
            ->get();

        return view('company-detail', compact('company', 'relatedCompanies'));
    }

    public function category($category)
    {
        $companies = Company::approved()
            ->where('category', $category)
            ->latest('approved_at')
            ->paginate(12);

        return view('category', compact('companies', 'category'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
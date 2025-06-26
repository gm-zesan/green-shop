<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search()
    {
        return view('website.search.index');
    }

    public function handleSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $query = $request->input('query');

        $relatedProducts = Product::where('name', 'like', '%' . $query . '%')
                                ->orWhere('short_description', 'like', '%' . $query . '%')
                                ->orWhere('long_description', 'like', '%' . $query . '%')
                                ->orderBy('id', 'desc')
                                ->limit(12)
                                ->get();
        return view('website.search.index', [
            'query' => $query,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}

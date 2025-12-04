<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dictionary;
use App\Services\ScraperService;

class PortalController extends Controller
{
    public function index() {
        return view('portal.index');
    }

    public function search(Request $request, ScraperService $scraper) {
        $term = $request->input('term');
        $source = $request->input('source');
        
        $data = [];

        if ($source == 'local') {
            $data = Dictionary::where('term', 'LIKE', "%$term%")->get();
        } else {
            $data = $scraper->searchExternal($term, $source);
        }

        return response()->json($data);
    }
}
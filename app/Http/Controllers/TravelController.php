<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use Illuminate\Http\Request;

class TravelController extends Controller
{
    public function index()
    {
        $travels = Travel::with(['user', 'culturalHeritageSites', 'placesToVisit'])
            ->paginate(10);
        return view('index', ['travels' => $travels]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'latitude'                              => 'required|numeric',
            'longitude'                             => 'required|numeric',
            'cost'                                  => 'required|numeric',
            'transport_convenience_rating'          => 'nullable|integer|min:1|max:5',
            'safety_rating'                         => 'nullable|integer|min:1|max:5',
            'population_density_rating'             => 'nullable|integer|min:1|max:5',
            'vegetation_rating'                     => 'nullable|integer|min:1|max:5',
            'cultural_heritage_sites'               => 'nullable|array',
            'cultural_heritage_sites.*.name'        => 'required_with:cultural_heritage_sites|string|max:255',
            'cultural_heritage_sites.*.description' => 'nullable|string|max:255',
            'places_to_visit'                       => 'nullable|array',
            'places_to_visit.*.name'                => 'required_with:places_to_visit|string|max:255',
            'places_to_visit.*.description'         => 'nullable|string|max:255',
        ]);

        $travel = new Travel($validatedData);
        $travel->user_id = auth()->id();

        if (isset($validatedData['cultural_heritage_sites'])) {
            $travel->culturalHeritageSites()->delete();
            foreach ($validatedData['cultural_heritage_sites'] as $siteData) {
                $travel->culturalHeritageSites()->create($siteData);
            }
        } else {
            $travel->culturalHeritageSites()->delete();
        }

        if (isset($validatedData['places_to_visit'])) {
            $travel->placesToVisit()->delete();
            foreach ($validatedData['places_to_visit'] as $placeData) {
                $travel->placesToVisit()->create($placeData);
            }
        } else {
            $travel->placesToVisit()->delete();
        }

        $travel->save();

        return redirect()->route('home')
            ->with('success', 'Путешествие успешно создано!');
    }

    public function update(Request $request, Travel $travel)
    {
        $validatedData = $request->validate([
            'latitude'                              => 'required|numeric',
            'longitude'                             => 'required|numeric',
            'cost'                                  => 'required|numeric',
            'transport_convenience_rating'          => 'nullable|integer|min:1|max:5',
            'safety_rating'                         => 'nullable|integer|min:1|max:5',
            'population_density_rating'             => 'nullable|integer|min:1|max:5',
            'vegetation_rating'                     => 'nullable|integer|min:1|max:5',
            'cultural_heritage_sites'               => 'nullable|array',
            'cultural_heritage_sites.*.name'        => 'required_with:cultural_heritage_sites|string|max:255',
            'cultural_heritage_sites.*.description' => 'nullable|string|max:255',
            'places_to_visit'                       => 'nullable|array',
            'places_to_visit.*.name'                => 'required_with:places_to_visit|string|max:255',
            'places_to_visit.*.description'         => 'nullable|string|max:255',
        ]);

        $travel->update($validatedData);

        if (isset($validatedData['cultural_heritage_sites'])) {
            $travel->culturalHeritageSites()->delete();
            foreach ($validatedData['cultural_heritage_sites'] as $siteData) {
                $travel->culturalHeritageSites()->create($siteData);
            }
        } else {
            $travel->culturalHeritageSites()->delete();
        }

        if (isset($validatedData['places_to_visit'])) {
            $travel->placesToVisit()->delete();
            foreach ($validatedData['places_to_visit'] as $placeData) {
                $travel->placesToVisit()->create($placeData);
            }
        } else {
            $travel->placesToVisit()->delete();
        }

        return response()->json($travel->load(['user', 'culturalHeritageSites', 'placesToVisit']));
    }
}

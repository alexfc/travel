<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use Illuminate\Http\Request;

class TravelController extends Controller
{
    public function index()
    {
        $travels = Travel::with(['user', 'culturalHeritageSites', 'placesToVisit'])
            ->orderBy('created_at', 'desc')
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
            'name'                                  => 'required|string|max:255',
            'latitude'                              => 'required|numeric',
            'longitude'                             => 'required|numeric',
            'cost'                                  => 'required|numeric',
            'transport_convenience_rating'          => 'nullable|integer|min:1|max:5',
            'safety_rating'                         => 'nullable|integer|min:1|max:5',
            'population_density_rating'             => 'nullable|integer|min:1|max:5',
            'vegetation_rating'                     => 'nullable|integer|min:1|max:5',
            'cultural_heritage_sites'               => 'nullable|array',
            'places_to_visit'                       => 'nullable|array',
        ]);

        $travel = new Travel($validatedData);
        $travel->user_id = auth()->id();
        $travel->save();

        if (isset($validatedData['cultural_heritage_sites'])) {
            foreach ($validatedData['cultural_heritage_sites'] as $siteData) {
                $travel->culturalHeritageSites()->create($siteData);
            }
        }

        if (isset($validatedData['places_to_visit'])) {
            foreach ($validatedData['places_to_visit'] as $placeData) {
                $travel->placesToVisit()->create($placeData);
            }
        }

        return redirect()->route('home')
            ->with('success', 'Путешествие успешно создано!');
    }

    public function edit(Travel $travel)
    {
        $this->authorize('update', $travel);

        return view('travels.edit', ['travel' => $travel]);
    }

    public function update(Request $request, Travel $travel)
    {
        $this->authorize('update', $travel);

        $validatedData = $request->validate([
            'name'                                  => 'required|string|max:255',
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

        return redirect()->route('travels.show', $travel)->with('success', 'Путешествие успешно обновлено!');
    }

    public function show(Travel $travel)
    {
        return view('travels.show', ['travel' => $travel]);
    }
}

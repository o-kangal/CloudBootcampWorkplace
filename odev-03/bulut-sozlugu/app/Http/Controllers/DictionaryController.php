<?php

namespace App\Http\Controllers;

use App\Support\ServiceDictionary;
use Illuminate\Contracts\View\View;

class DictionaryController extends Controller
{
    public function index(ServiceDictionary $dictionary): View
    {
        return view('dictionary.index', [
            'groups' => $dictionary->all()->groupBy(fn (array $service) => mb_substr($service['term'], 0, 1)),
        ]);
    }

    public function show(ServiceDictionary $dictionary, string $slug): View
    {
        $service = $dictionary->find($slug) ?? abort(404);

        return view('dictionary.show', [
            'service' => $service,
            'related' => $dictionary->all()
                ->where('category', $service['category'])
                ->where('slug', '!=', $slug),
        ]);
    }
}

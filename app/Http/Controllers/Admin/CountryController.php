<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryCreateRequest;
use App\Http\Requests\Admin\CountryUpdateRequest;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $countries = Country::withCount('companies')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('persian_name', 'like', "%{$search}%")
                        ->orWhere('english_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.country.index', compact('countries', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CountryCreateRequest $request)
    {
        Country::create($request->validated());

        return redirect()
            ->route('admin.country.index')
            ->with('success', 'کشور جدید ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        $country->loadCount('companies');

        return view('admin.country.show', compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        return view('admin.country.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CountryUpdateRequest $request, Country $country)
    {
        $country->update($request->validated());

        return redirect()
            ->route('admin.country.index')
            ->with('success', 'اطلاعات کشور به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        $country->delete();

        return redirect()
            ->route('admin.country.index')
            ->with('success', 'کشور حذف شد.');
    }
}

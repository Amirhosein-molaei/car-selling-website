<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyCreateRequest;
use App\Http\Requests\Admin\CompanyUpdateRequest;
use App\Models\Company;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $companies = Company::with('country')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('persian_name', 'like', "%{$search}%")
                        ->orWhere('english_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.company.index', compact('companies', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('persian_name')->get();
        return view('admin.company.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        $inputs = $request->validated();

        if ($request->hasFile('logo')) {
            $inputs['logo'] = $request->file('logo')->store('companies', 'public');
        }

        Company::create($inputs);

        return redirect()
            ->route('admin.company.index')
            ->with('success', 'شرکت سازنده جدید ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        $company->load('country');
        return view('admin.company.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        $countries = Country::orderBy('persian_name')->get();
        return view('admin.company.edit', compact('company', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyUpdateRequest $request, Company $company)
    {
        $inputs = $request->validated();

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $inputs['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $company->update($inputs);

        return redirect()
            ->route('admin.company.index')
            ->with('success', 'اطلاعات شرکت سازنده به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()
            ->route('admin.company.index')
            ->with('success', 'شرکت سازنده حذف شد.');
    }
}

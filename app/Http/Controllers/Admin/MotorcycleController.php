<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MotorcycleCreateRequest;
use App\Http\Requests\Admin\MotorcycleUpdateRequest;
use App\Models\Company;
use App\Models\Motorcycle;
use Illuminate\Http\Request;

class MotorcycleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $motorcycles = Motorcycle::with('company')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($query) use ($search) {
                            $query->where('persian_name', 'like', "%{$search}%")
                                ->orWhere('english_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.motorcycle.index', compact('motorcycles', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::orderBy('persian_name')->get();

        return view('admin.motorcycle.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MotorcycleCreateRequest $request)
    {
        Motorcycle::create($request->validated());

        return redirect()
            ->route('admin.motorcycle.index')
            ->with('success', 'موتورسیکلت جدید ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Motorcycle $motorcycle)
    {
        $motorcycle->load('company.country');

        return view('admin.motorcycle.show', compact('motorcycle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Motorcycle $motorcycle)
    {
        $companies = Company::orderBy('persian_name')->get();

        return view('admin.motorcycle.edit', compact('motorcycle', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MotorcycleUpdateRequest $request, Motorcycle $motorcycle)
    {
        $motorcycle->update($request->validated());

        return redirect()
            ->route('admin.motorcycle.index')
            ->with('success', 'اطلاعات موتورسیکلت به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Motorcycle $motorcycle)
    {
        $motorcycle->delete();

        return redirect()
            ->route('admin.motorcycle.index')
            ->with('success', 'موتورسیکلت حذف شد.');
    }
}

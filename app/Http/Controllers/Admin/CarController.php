<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CarCreateRequest;
use App\Http\Requests\Admin\CarUpdateRequest;
use App\Models\Car;
use App\Models\Company;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $cars = Car::with('company')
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

        return view('admin.car.index', compact('cars', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::orderBy('persian_name')->get();

        return view('admin.car.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarCreateRequest $request)
    {
        Car::create($request->validated());

        return redirect()
            ->route('admin.car.index')
            ->with('success', 'خودروی جدید ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        $car->load('company.country');

        return view('admin.car.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        $companies = Company::orderBy('persian_name')->get();

        return view('admin.car.edit', compact('car', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarUpdateRequest $request, Car $car)
    {
        $car->update($request->validated());

        return redirect()
            ->route('admin.car.index')
            ->with('success', 'اطلاعات خودرو به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()
            ->route('admin.car.index')
            ->with('success', 'خودرو حذف شد.');
    }
}

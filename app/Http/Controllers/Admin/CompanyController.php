<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::paginate(10);
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'commercial_number' => 'required|string|unique:companies,commercial_number',
            'tax_number' => 'required|string|unique:companies,tax_number',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:companies,email',
            'address' => 'required|string',
            'status' => 'required|in:active,suspended',
        ]);

        \App\Models\Company::create($data);

        return redirect()->back()->with('success', 'تم إضافة الشركة بنجاح');
    }

    public function show($id)
    {
        $company = Company::findOrFail($id);
        return view('admin.companies.show', compact('company'));
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        return view('admin.companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, $id)
    {
        $company = Company::findOrFail($id);
        $company->update($request->validated());
        return redirect()->route('admin.companies.index')->with('success', 'Company updated');
    }

    public function destroy($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->route('admin.companies.index')->with('success', 'Company deleted');
    }
}

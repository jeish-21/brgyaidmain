<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScholarshipController extends Controller
{
    private const STATUSES = ['active', 'inactive', 'closed'];

    public function index(): View
    {
        $scholarships = Scholarship::latest()->paginate(15);

        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create(): View
    {
        return view('admin.scholarships.create', ['statuses' => self::STATUSES]);
    }

    public function store(Request $request): RedirectResponse
    {
        Scholarship::create($this->validatedScholarship($request));

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Scholarship created successfully.');
    }

    public function show(Scholarship $scholarship): View
    {
        return view('admin.scholarships.show', compact('scholarship'));
    }

    public function edit(Scholarship $scholarship): View
    {
        return view('admin.scholarships.edit', [
            'scholarship' => $scholarship,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $scholarship->update($this->validatedScholarship($request));

        return redirect()->route('admin.scholarships.show', $scholarship)
            ->with('success', 'Scholarship updated successfully.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Scholarship deleted successfully.');
    }

    private function validatedScholarship(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'scholarship_type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'amount' => ['required', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:5000'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);
    }
}

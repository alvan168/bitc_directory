    <?php

    namespace App\Http\Controllers;

    use App\Models\Company;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    class CompanyController extends Controller
    {
        public function create()
        {
            return view('company.create');
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'website' => 'nullable|url|max:255',
                'address' => 'required|string',
                'city' => 'required|string|max:100',
                'province' => 'required|string|max:100',
                'postal_code' => 'nullable|string|max:10',
                'description' => 'required|string|min:50',
                'category' => 'required|string|max:100',
                'employee_count' => 'nullable|integer|min:1',
                'founded_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            ]);

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $validated['logo'] = $request->file('logo')->store('logos', 'public');
            }

            // Generate slug
            $validated['slug'] = Str::slug($validated['name']);
            
            // Make sure slug is unique
            $count = Company::where('slug', 'like', $validated['slug'] . '%')->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }

            // Set user_id and status
            $validated['user_id'] = auth()->id();
            $validated['status'] = 'pending';

            Company::create($validated);

            return redirect()->route('dashboard')
                ->with('success', 'Company created successfully! Please wait for admin approval.');
        }

        public function edit(Company $company)
        {
            // Make sure user can only edit their own company
            if ($company->user_id !== auth()->id()) {
                abort(403, 'Unauthorized action.');
            }

            return view('company.edit', compact('company'));
        }

        public function update(Request $request, Company $company)
        {
            // Make sure user can only update their own company
            if ($company->user_id !== auth()->id()) {
                abort(403, 'Unauthorized action.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'website' => 'nullable|url|max:255',
                'address' => 'required|string',
                'city' => 'required|string|max:100',
                'province' => 'required|string|max:100',
                'postal_code' => 'nullable|string|max:10',
                'description' => 'required|string|min:50',
                'category' => 'required|string|max:100',
                'employee_count' => 'nullable|integer|min:1',
                'founded_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            ]);

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo
                if ($company->logo) {
                    Storage::disk('public')->delete($company->logo);
                }
                $validated['logo'] = $request->file('logo')->store('logos', 'public');
            }

            // Update slug if name changed
            if ($validated['name'] !== $company->name) {
                $validated['slug'] = Str::slug($validated['name']);
                
                // Make sure slug is unique
                $count = Company::where('slug', 'like', $validated['slug'] . '%')
                    ->where('id', '!=', $company->id)
                    ->count();
                if ($count > 0) {
                    $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
                }
            }

            // If company was rejected and being updated, reset to pending
            if ($company->status === 'rejected') {
                $validated['status'] = 'pending';
                $validated['rejection_reason'] = null;
            }

            $company->update($validated);

            return redirect()->route('dashboard')
                ->with('success', 'Company updated successfully!');
        }

        public function destroy(Company $company)
        {
            // Make sure user can only delete their own company
            if ($company->user_id !== auth()->id()) {
                abort(403, 'Unauthorized action.');
            }

            // Delete logo
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $company->delete();

            return redirect()->route('dashboard')
                ->with('success', 'Company deleted successfully.');
        }
    }
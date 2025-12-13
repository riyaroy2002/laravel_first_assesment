<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny',Employee::class);
        $employees = Employee::orderBy('id','ASC')->paginate(10);
        return view('employees.index',compact('employees'));
    }

    public function create()
    {
        $this->authorize('create',Employee::class);
        return view('employees.create');
    }

    public function store(Request $request)
    {
           $this->authorize('create',Employee::class);

           $validated = $request->validate([
                'name'        => 'required|string|max:255',
                'email'       => ['required','email'    ,Rule::unique('employees','email')],
                'phone'       => ['required','digits:10',Rule::unique('employees','phone')],
                'designation' => 'required|string|max:100',
                'salary'      => 'required|numeric',
                'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            DB::beginTransaction();

            try {
                    $photo = null;
                    $photo = $this->customSaveImage($request->file('photo'),'employees/employees_photo');
                    if ($request->hasFile('photo')) {
                        $validated['photo'] = $photo;
                    }
                    Employee::create($validated);
                    DB::commit();
                    return redirect()->route('index')->with('success', 'Employee created successfully.');
            }catch(\Exception $e){
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Something went wrong. Please try again later.')->withInput();
            }
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $this->authorize('update', $employee);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request,$id)
    {
        $employee = Employee::findOrFail($id);
        $this->authorize('update', $employee);

        DB::beginTransaction();
        try {

                $validated = $request->validate([
                    'name'        => 'required|string|max:255',
                    'email'       => ['required','email'    ,Rule::unique('employees', 'email')->ignore($id)],
                    'phone'       => ['required','digits:10',Rule::unique('employees','phone')->ignore($id)],
                    'designation' => 'required|string|max:100',
                    'salary'      => 'required|numeric',
                    'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
                ]);

                if ($request->hasFile('photo')){
                    $oldPhoto = $employee->photo;
                    if(file_exists($oldPhoto)) @unlink($oldPhoto);
                    $photo = $this->customSaveImage($request->file('photo'),'employees/employees_photo');
                    $validated['photo'] = $photo;
                }
                $employee->update($validated);

            DB::commit();
            return redirect()->route('index')->with('success','Employee updated successfully.');
        }catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.')->withInput();
        }
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $this->authorize('delete', $employee);

        DB::beginTransaction();
        try {
                $oldPhoto = $employee->photo;
                if(file_exists($oldPhoto)) @unlink($oldPhoto);
                $employee->delete();
                DB::commit();
                return redirect()->back()->with('success','Employee Deleted Successfully.');
            }catch(\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error', 'Something went wrong. Please try again later.')->withInput();
            }
    }

    private function customSaveImage($file,$path)
    {
        $filename = uniqid() . time() . rand(10,1000000) . '.' .$file->getClientOriginalExtension();
        Storage::disk('public')->putFileAs($path, $file, $filename);
        $fileUrl = 'storage/' . $path . '/' . $filename;
        return $fileUrl;
    }
}

<?php

namespace App\Http\Controllers;
use App\Events\EmployeeCreated;
use App\Events\EmployeeUpdated;
use App\Events\EmployeeDeleted;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{

         public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('testMiddleware')->only('Test');
    }
    // List
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    // Create form
    public function create()
    {
        return view('employees.create');
    }

    // Store
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:employees',
        'phone' => 'required',
    ]);

    $employee = Employee::create($request->all());

    //Trigger EmployeeCreated event
    $employeeData = [
        'name'  => $employee->name,
        'email' => $employee->email,
        'phone' => $employee->phone,
    ];

    event(new EmployeeCreated($employeeData));

    return redirect()->route('employees.index')
        ->with('success', 'Employee added successfully');
}


  
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required',
        
        ]);

        $employee->update($request->all());
         //  Trigger EmployeeUpdated event
    $employeeData = [
        'name'  => $employee->name,
        'email' => $employee->email,
        'phone' => $employee->phone,
    ];
     event(new EmployeeUpdated($employeeData));
        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully');
    }

    
   public function destroy($id)
{
   
    $employee = Employee::findOrFail($id);

    
    $employeeData = [
        'name'  => $employee->name,
        'email' => $employee->email,
        'phone' => $employee->phone,
    ];
    event(new EmployeeDeleted($employeeData));
    $employee->delete();
   
    return redirect()->route('employees.index')
        ->with('success', 'Employee deleted successfully');
}
 public function Test()
    {
       dd('Tests');
    
    }
 

}


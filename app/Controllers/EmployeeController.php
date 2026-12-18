<?php
namespace App\Controllers;

use App\Models\EmployeeModel;

class EmployeeController extends BaseController
{

    public function index()
    {
        $employee = new EmployeeModel();
        $data['employee'] = $employee->findAll();
        return view('employee/index', $data);
    }

    public function create()
    {
        return view('employee/create');
    }

    public function store()
    {


        $rules = [
            'employee_name' => 'required|min_length[3]|max_length[100]',
            'employee_email' => 'required|valid_email|is_unique[employees.employee_email]',
            'employee_phone' => 'required|numeric|min_length[10]|max_length[15]',
            'employee_designation' => 'required|max_length[100]',
            'employee_salary' => 'required|numeric',
            'employee_access_level' => 'required',
            'employee_status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }



        $employee = new EmployeeModel();


        $data = [
            'employee_name' => $this->request->getPost('employee_name'),
            'employee_email' => $this->request->getPost('employee_email'),
            'employee_phone' => $this->request->getPost('employee_phone'),
            'employee_designation' => $this->request->getPost('employee_designation'),
            'employee_salary' => $this->request->getPost('employee_salary'),
            'employee_access_level' => $this->request->getPost('employee_access_level'),
            'employee_status' => $this->request->getPost('employee_status'),
        ];

        $employee->save($data);
        return redirect()->to(base_url('employee'))->with('status', 'Employee Added successfully');
    }

    public function edit($id)
    {
        $employee = new EmployeeModel();
        $data['employee'] = $employee->find($id);
        return view('employee/edit', $data);

    }

    public function update($id)
    {


        $rules = [
            'employee_name' => 'required|min_length[3]|max_length[100]',
            'employee_email' => 'required|valid_email',
            'employee_phone' => 'required|numeric|min_length[10]|max_length[15]',
            'employee_designation' => 'required|max_length[100]',
            'employee_salary' => 'required|numeric',
            'employee_access_level' => 'required',
            'employee_status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }


        $employee = new EmployeeModel();

        $data = [
            'employee_name' => $this->request->getPost('employee_name'),
            'employee_email' => $this->request->getPost('employee_email'),
            'employee_phone' => $this->request->getPost('employee_phone'),
            'employee_designation' => $this->request->getPost('employee_designation'),
            'employee_salary' => $this->request->getPost('employee_salary'),
            'employee_access_level' => $this->request->getPost('employee_access_level'),
            'employee_status' => $this->request->getPost('employee_status'),


        ];
        $employee->update($id, $data);
        return redirect()->to(base_url('employee'))->with('status', 'Employee Updated Successfully');
    }

    public function delete($id)
    {
        $employee = new EmployeeModel();
        $employee->delete($id);
        return redirect()->to(base_url('employee'))->with('status', 'Employee Deleted successfully');

    }

}

?>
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
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[employeedata.email]',
            'phone' => 'required|numeric|min_length[10]|max_length[15]',
            'designation' => 'required|max_length[100]',
            'salary' => 'required|numeric',
            'access_level' => 'required',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }



        $employee = new EmployeeModel();


        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'salary' => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status' => $this->request->getPost('status'),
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
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[employeedata.email]',
            'phone' => 'required|numeric|min_length[10]|max_length[15]',
            'designation' => 'required|max_length[100]',
            'salary' => 'required|numeric',
            'access_level' => 'required',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }


        $employee = new EmployeeModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'salary' => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status' => $this->request->getPost('status'),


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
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
        $employee = new EmployeeModel();


        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'salary' => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status' => $this->request->getPost('status'),
            // 'created_at' => $this->request->getPost('created_at'),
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
        $employee = new EmployeeModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'salary' => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status' => $this->request->getPost('status'),
            // 'created_at' => $this->request->getPost('created_at'),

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
<?php
namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EmployeeController extends BaseController
{

    public function index()
    {
        $employee = new EmployeeModel();

        $data['employee'] = $employee->orderBy('employee_id', 'DESC')->findAll();

        return view('employee/index', $data);
    }


    public function create()
    {
        return view('employee/create');
    }

    public function store()
    {


        $rules = [
            'employee_name' => 'required|alpha_space|min_length[1]|max_length[100]',
            'employee_email' => 'required|valid_email|is_unique[employees.employee_email]',
            'employee_phone' => 'required|numeric|min_length[10]|max_length[10]',
            'employee_designation' => 'required|in_list[Php Developer,Frontend Developer,Backend Developer,Full Stack Developer,Developer,Senior Developer,Junior Developer,Tester,Management,Intern,Team Lead]',
            'employee_salary' => 'required|decimal|greater_than[0]',
            'employee_access_level' => 'required|in_list[admin,manager,employee]',
            'employee_status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }


        $employee = new EmployeeModel();


        $data = [
            'employee_internal_code' => $this->generateInternalCode($employee),
            'employee_name' => $this->request->getPost('employee_name'),
            'employee_email' => $this->request->getPost('employee_email'),
            'employee_phone' => $this->request->getPost('employee_phone'),
            'employee_designation' => $this->request->getPost('employee_designation'),
            'employee_salary' => $this->request->getPost('employee_salary'),
            'employee_access_level' => $this->request->getPost('employee_access_level'),
            'employee_status' => $this->request->getPost('employee_status'),
        ];

        $employee->insert($data);

        return redirect()->to(base_url('employee'))->with('status', 'Employee Added successfully');
    }

    public function edit($code)
    {
        $employee = new EmployeeModel();
        $record = $employee->find($code);

        if (!$record) {
            throw PageNotFoundException::forPageNotFound('Employee not found.');
        }

        $data['employee'] = $record;
        return view('employee/edit', $data);
    }

    public function update($code)
    {
        $employee = new EmployeeModel();
        if (!$employee->find($code)) {
            throw PageNotFoundException::forPageNotFound('Employee not found.');
        }

        $rules = [
            'employee_name' => 'required|alpha_space|min_length[1]|max_length[100]',
            'employee_email' => 'required|valid_email|',
            'employee_phone' => 'required|numeric|min_length[10]|max_length[10]',
            'employee_designation' => 'required|in_list[Php Developer,Frontend Developer,Backend Developer,Full Stack Developer,Developer,Senior Developer,Junior Developer,Tester,Management,Intern,Team Lead]',
            'employee_salary' => 'required|decimal|greater_than[0]',
            'employee_access_level' => 'required|in_list[admin,manager,employee]',
            'employee_status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }


        $data = [
            'employee_name' => $this->request->getPost('employee_name'),
            'employee_email' => $this->request->getPost('employee_email'),
            'employee_phone' => $this->request->getPost('employee_phone'),
            'employee_designation' => $this->request->getPost('employee_designation'),
            'employee_salary' => $this->request->getPost('employee_salary'),
            'employee_access_level' => $this->request->getPost('employee_access_level'),
            'employee_status' => $this->request->getPost('employee_status'),


        ];
        $employee->update($code, $data);
        return redirect()->to(base_url('employee'))->with('status', 'Employee Updated Successfully');
    }

    public function delete($code)
    {
        $employee = new EmployeeModel();
        if (!$employee->find($code)) {
            throw PageNotFoundException::forPageNotFound('Employee not found.');
        }

        $employee->update($code, ['employee_status' => 'inactive']);
        $employee->delete($code);
        return redirect()->to(base_url('employee'))->with('status', 'Employee Deleted successfully');
    }

    private function generateInternalCode(EmployeeModel $employee): string
    {
        $lastEmployee = $employee->withDeleted()
            ->selectMax('employee_id')
            ->first();

        $nextId = ($lastEmployee['employee_id'] ?? 0) + 1;

        return 'SEHWH-' . $nextId;
    }

}

?>
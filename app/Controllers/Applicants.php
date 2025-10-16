<?php namespace App\Controllers;

use App\Models\ApplicantModel;

class Applicants extends BaseController
{
    protected $applicantModel;

    public function __construct()
    {
        $this->applicantModel = new ApplicantModel();
    }

    private function checkLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->send();
        }
    }

    public function index()
    {
        $this->checkLogin();

        $data['applicants'] = $this->applicantModel->orderBy('id', 'DESC')->findAll();

        echo view('template/header');
        echo view('applicants/index', $data);
        echo view('template/footer');
    }

    public function create()
    {
        $this->checkLogin();

        echo view('template/header');
        echo view('applicants/create');
        echo view('template/footer');
    }

    public function store()
    {
        $this->checkLogin();

        $data = [
            'name' => $this->request->getPost('name'),
            'graduated_from' => $this->request->getPost('graduated_from'),
            'gpa' => $this->request->getPost('gpa'),
            'portfolio' => $this->request->getPost('portfolio'),
            'created_by' => session()->get('user_id') ?? null
        ];

        if ($this->applicantModel->save($data)) {
            session()->setFlashdata('success', 'Data pelamar berhasil disimpan');
            return redirect()->to('/applicants');
        } else {
            session()->setFlashdata('error', 'Gagal menyimpan data');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $this->checkLogin();

        $data['applicant'] = $this->applicantModel->find($id);

        if (!$data['applicant']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pelamar tidak ditemukan");
        }

        echo view('template/header');
        echo view('applicants/edit', $data);
        echo view('template/footer');
    }

    public function update($id)
    {
        $this->checkLogin();

        $data = [
            'name' => $this->request->getPost('name'),
            'graduated_from' => $this->request->getPost('graduated_from'),
            'gpa' => $this->request->getPost('gpa'),
            'portfolio' => $this->request->getPost('portfolio'),
        ];

        $this->applicantModel->update($id, $data);

        session()->setFlashdata('success', 'Data pelamar berhasil diperbarui');
        return redirect()->to('/applicants');
    }

    public function delete($id)
    {
        $this->checkLogin();

        $this->applicantModel->delete($id);

        session()->setFlashdata('success', 'Data pelamar berhasil dihapus');
        return redirect()->to('/applicants');
    }
}

<?php namespace App\Controllers;
use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;
    public function __construct(){ $this->userModel = new UserModel(); }

    private function checkAdmin(){
        if(!session()->get('logged_in') || session()->get('role') != 'administrator'){
            session()->setFlashdata('error','Akses Ditolak'); 
            return redirect()->to('/applicants')->send();
        }
    }

    public function index(){
        $this->checkAdmin();
        $data['users']=$this->userModel->findAll();
        echo view('template/header'); echo view('users/index',$data); echo view('template/footer');
    }

    public function create(){ $this->checkAdmin(); echo view('template/header'); echo view('users/create'); echo view('template/footer'); }
    public function store(){ 
        $this->checkAdmin();
        $this->userModel->save([
            'username'=>$this->request->getVar('username'),
            'password'=>password_hash($this->request->getVar('password'),PASSWORD_DEFAULT),
            'role'=>$this->request->getVar('role')
        ]);
        return redirect()->to('/users');
    }
    public function edit($id){ $this->checkAdmin(); $data['user']=$this->userModel->find($id); echo view('template/header'); echo view('users/edit',$data); echo view('template/footer'); }
    public function update($id){
        $this->checkAdmin();
        $update=['username'=>$this->request->getVar('username'),'role'=>$this->request->getVar('role')];
        $pwd=$this->request->getVar('password'); if($pwd) $update['password']=password_hash($pwd,PASSWORD_DEFAULT);
        $this->userModel->update($id,$update); return redirect()->to('/users');
    }
    public function delete($id){ $this->checkAdmin(); $this->userModel->delete($id); return redirect()->to('/users'); }
}

<?php
class AdminController extends BaseController {
    private function requireAdmin() {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') { $this->redirect('login'); }
    }
    public function index() {
        $this->requireAdmin();
        $vendors = Vendor::all();
        $orders = $_SESSION['admin_orders'] ?? [
            ['id'=>'UP-20491','student'=>'Maya R.','vendor'=>'Falcon Tacos','total'=>'$18.25','status'=>'Preparing'],
            ['id'=>'UP-20492','student'=>'Noah K.','vendor'=>'Green Lab Kitchen','total'=>'$13.50','status'=>'Ready']
        ];
        $this->view('admin/index', ['title' => 'Admin', 'vendors' => $vendors, 'orders' => $orders]);
    }
    public function toggleVendor() { $this->requireAdmin(); $this->redirect('admin'); }
}

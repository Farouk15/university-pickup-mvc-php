<?php
class VendorController extends BaseController {
    public function show(int $id) {
        $vendor = Vendor::find($id);
        if (!$vendor) { http_response_code(404); $this->view('home/404', ['title' => 'Vendor Not Found']); return; }
        $this->view('vendors/show', ['title' => $vendor['name'], 'vendor' => $vendor]);
    }
}

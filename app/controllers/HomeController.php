<?php
class HomeController extends BaseController {
    public function index() {
        $vendors = Vendor::all();
        $featured = array_slice($vendors, 0, 3);
        $this->view('home/index', ['title' => 'Home', 'vendors' => $vendors, 'featured' => $featured]);
    }
}

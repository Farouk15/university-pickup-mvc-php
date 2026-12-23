<?php
class CartController extends BaseController {
    public function index() { $this->view('cart/index', ['title' => 'Cart', 'cart' => Cart::items(), 'totals' => Cart::totals()]); }
    public function add() {
        Cart::add((int)$_POST['vendor_id'], (int)$_POST['item_id']);
        header('Location: ?route=vendor&id=' . (int)$_POST['vendor_id']); exit;
    }
    public function remove() { Cart::remove((int)($_POST['item_id'] ?? 0)); $this->redirect('cart'); }
    public function checkout() { $this->view('cart/checkout', ['title' => 'Checkout', 'cart' => Cart::items(), 'totals' => Cart::totals()]); }
    public function placeOrder() {
        $_SESSION['last_order'] = ['number' => 'UP-' . rand(10000, 99999), 'pickup' => $_POST['pickup_time'] ?? 'ASAP'];
        $_SESSION['cart'] = [];
        $this->view('cart/success', ['title' => 'Order Placed', 'order' => $_SESSION['last_order']]);
    }
}

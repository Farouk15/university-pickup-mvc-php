<?php
class Cart {
    public static function items(): array {
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        foreach ($cart as $itemId => $row) {
            $item = Vendor::findMenuItem((int)$row['vendor_id'], (int)$itemId);
            if ($item) { $item['qty'] = (int)$row['qty']; $item['line_total'] = $item['qty'] * $item['price']; $items[] = $item; }
        }
        return $items;
    }
    public static function add(int $vendorId, int $itemId): void {
        $_SESSION['cart'][$itemId] = $_SESSION['cart'][$itemId] ?? ['vendor_id' => $vendorId, 'qty' => 0];
        $_SESSION['cart'][$itemId]['qty']++;
    }
    public static function remove(int $itemId): void { unset($_SESSION['cart'][$itemId]); }
    public static function totals(): array {
        $subtotal = array_sum(array_map(fn($i) => $i['line_total'], self::items()));
        $tax = $subtotal * TAX_RATE;
        return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax];
    }
}

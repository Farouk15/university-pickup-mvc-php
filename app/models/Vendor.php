<?php
class Vendor {
    public static function all(): array {
        return json_decode(file_get_contents(__DIR__ . '/../../data/vendors.json'), true) ?? [];
    }
    public static function find(int $id): ?array {
        foreach (self::all() as $vendor) if ((int)$vendor['id'] === $id) return $vendor;
        return null;
    }
    public static function findMenuItem(int $vendorId, int $itemId): ?array {
        $vendor = self::find($vendorId);
        if (!$vendor) return null;
        foreach ($vendor['menu'] as $item) if ((int)$item['id'] === $itemId) return array_merge($item, ['vendor' => $vendor['name'], 'vendor_id' => $vendorId]);
        return null;
    }
}

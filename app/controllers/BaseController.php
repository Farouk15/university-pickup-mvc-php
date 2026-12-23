<?php
class BaseController {
    public function view(string $view, array $data = []) {
        extract($data);
        $currentUser = $_SESSION['user'] ?? null;
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
    public function redirect(string $route) {
        header('Location: ?route=' . $route);
        exit;
    }
}

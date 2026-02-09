<?php

declare(strict_types=1);

class ProductoController
{
    private PDO $pdo;
    private string $basePath;

    public function __construct()
    {
        $this->pdo = getConnection();
        $this->basePath = dirname(__DIR__) . '/views';
    }

    public function run(string $action, ?int $id): void
    {
        if ($action === 'store' || $action === 'update') {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?controller=producto&action=index');
                exit;
            }
        }

        match ($action) {
            'index' => $this->index(),
            'create' => $this->create(),
            'store' => $this->store(),
            'show' => $this->show($id),
            'edit' => $this->edit($id),
            'update' => $this->update($id),
            'confirmDelete' => $this->confirmDelete($id),
            'delete' => $this->delete($id),
            default => $this->index(),
        };
    }

    private function index(): void
    {
        $productos = Producto::all($this->pdo);
        $this->render('productos/index', ['productos' => $productos]);
    }

    private function create(): void
    {
        $this->render('productos/form', ['producto' => null, 'errors' => []]);
    }

    private function store(): void
    {
        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? '',
            'stock' => $_POST['stock'] ?? '0',
        ];
        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->render('productos/form', ['producto' => null, 'errors' => $errors, 'old' => $data]);
            return;
        }
        Producto::create($this->pdo, $data);
        header('Location: index.php?controller=producto&action=index&created=1');
        exit;
    }

    private function show(?int $id): void
    {
        $producto = $id ? Producto::find($this->pdo, $id) : null;
        if (!$producto) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        $this->render('productos/show', ['producto' => $producto]);
    }

    private function edit(?int $id): void
    {
        $producto = $id ? Producto::find($this->pdo, $id) : null;
        if (!$producto) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        $this->render('productos/form', ['producto' => $producto, 'errors' => []]);
    }

    private function update(?int $id): void
    {
        if (!$id) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        $producto = Producto::find($this->pdo, $id);
        if (!$producto) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? '',
            'stock' => $_POST['stock'] ?? '0',
        ];
        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->render('productos/form', ['producto' => $producto, 'errors' => $errors, 'old' => $data]);
            return;
        }
        Producto::update($this->pdo, $id, $data);
        header('Location: index.php?controller=producto&action=index&updated=1');
        exit;
    }

    private function confirmDelete(?int $id): void
    {
        $producto = $id ? Producto::find($this->pdo, $id) : null;
        if (!$producto) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        $this->render('productos/confirmDelete', ['producto' => $producto]);
    }

    private function delete(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id) {
            header('Location: index.php?controller=producto&action=index');
            exit;
        }
        Producto::delete($this->pdo, $id);
        header('Location: index.php?controller=producto&action=index&deleted=1');
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (strlen($data['nombre']) < 3) {
            $errors['nombre'] = 'El nombre es obligatorio y debe tener al menos 3 caracteres.';
        }
        $precio = is_numeric($data['precio']) ? (float) $data['precio'] : null;
        if ($precio === null || $precio <= 0) {
            $errors['precio'] = 'El precio es obligatorio y debe ser mayor que 0.';
        }
        $stock = filter_var($data['stock'], FILTER_VALIDATE_INT);
        if ($stock === false || $stock < 0) {
            $errors['stock'] = 'El stock debe ser un número entero no negativo.';
        }
        return $errors;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require $this->basePath . '/layout/header.php';
        require $this->basePath . '/' . $view . '.php';
        require $this->basePath . '/layout/footer.php';
    }
}

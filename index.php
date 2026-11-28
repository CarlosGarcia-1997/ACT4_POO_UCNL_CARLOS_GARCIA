<?php
// Importamos el archivo con la interfaz, clase abstracta y subclases
require_once 'Inventario.php';

/**
 * DEMOSTRACIÓN DE POLIMORFISMO:
 * Creamos un arreglo de tipo Producto que almacena instancias de diferentes subclases
 * (Electronico, Alimento y Ropa). Todas serán tratadas de manera uniforme.
 */
$inventario = [
    new Electronico("EL-001", "Laptop Gamer 16GB RAM", 18500.00, 5, 24),
    new Electronico("EL-002", "Monitor 27'' 144Hz", 4200.00, 8, 12),
    new Alimento("AL-001", "Café de Grano 1kg", 280.00, 30, "2027-05-15"),
    new Alimento("AL-002", "Caja de Barras Proteicas", 350.00, 20, "2026-12-30"),
    new Ropa("RP-001", "Chamarra Impermeable", 1200.00, 12, "L", "Poliéster"),
    new Ropa("RP-002", "Playera Básica", 250.00, 40, "M", "100% Algodón")
];

// Función polimórfica: acepta cualquier objeto que herede de Producto
function calcularTotalGeneral(array $productos): float {
    $total = 0.0;
    foreach ($productos as $producto) {
        $total += $producto->obtenerValorInventario();
    }
    return $total;
}

$valorTotalAlmacen = calcularTotalGeneral($inventario);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Inventarios - POO PHP</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; padding: 30px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 5px; }
        p.subtitulo { text-align: center; color: #7f8c8d; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; }
        .cat-Electronico { background-color: #3498db; }
        .cat-Alimento { background-color: #27ae60; }
        .cat-Ropa { background-color: #9b59b6; }
        .resumen { text-align: right; font-size: 20px; font-weight: bold; color: #2c3e50; padding-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Sistema de Gestión de Inventarios</h1>
    <p class="subtitulo">Demostración de Polimorfismo, Clases Abstractas e Interfaces en PHP</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Producto</th>
                <th>Precio Base</th>
                <th>Precio Final (Polimórfico)</th>
                <th>Stock</th>
                <th>Valor en Almacén</th>
                <th>Detalles Específicos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inventario as $item): ?>
                <?php 
                    // Llamamos a los mismos métodos de manera uniforme sin importar la subclase
                    $categoria = $item->obtenerCategoria();
                    $claseCss = str_replace('ó', 'o', $categoria);
                ?>
                <tr>
                    <td><strong><?= $item->getId() ?></strong></td>
                    <td><span class="badge cat-<?= $claseCss ?>"><?= $categoria ?></span></td>
                    <td><?= $item->getNombre() ?></td>
                    <td>$<?= number_format($item->getPrecioBase(), 2) ?></td>
                    <td><strong>$<?= number_format($item->calcularPrecioFinal(), 2) ?></strong></td>
                    <td><?= $item->getStock() ?></td>
                    <td>$<?= number_format($item->obtenerValorInventario(), 2) ?></td>
                    <td><?= $item->obtenerDetalles() ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="resumen">
        Valor Total del Inventario: $<?= number_format($valorTotalAlmacen, 2) ?> MXN
    </div>
</div>

</body>
</html>
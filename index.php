<?php
require_once "../modelo/Producto.php";
require_once "../modelo/Cliente.php";


$clientes = Cliente::listar();
$productos = Producto::listar();
$productosSinStock = Producto::listarSinStock();

$editarCliente = null;
if (isset($_GET["editarCliente"])) {
    $editarCliente = Cliente::obtenerPorId($_GET["editarCliente"]);
}

$editar = null;
if (isset($_GET["editar"])) {
    $editar = Producto::obtenerPorId($_GET["editar"]);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo | Repartos Catalina</title>
    <link rel="stylesheet" href="../css/Estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <h1>Repartos Catalina</h1>
    <div class="user">
        <i class="fas fa-user-circle"></i>
        <span>Administrador</span>
    </div>
</header>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <button class="menu-btn active" onclick="showSection('inventario', this)">
            <i class="fas fa-box"></i> Inventario
        </button>
        <button class="menu-btn" onclick="showSection('sin-stock', this)">
            <i class="fas fa-exclamation-triangle"></i> Sin stock
        </button>

        <button class="menu-btn" onclick="showSection('caja', this)">
            <i class="fas fa-cash-register"></i> Control de Caja
        </button>

        <button class="menu-btn" onclick="showSection('clientes', this)">
            <i class="fas fa-users"></i> Clientes
        </button>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">

        <!-- INVENTARIO -->
<section id="inventario" class="section active">
    <h2>Inventario</h2>

    <!-- FORMULARIO CRUD -->
    <form class="form" method="post" action="../controlador/productoControlador.php">
        <input type="hidden" name="accion" value="<?= $editar ? 'actualizar' : 'crear' ?>">
        <input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre del producto"
               value="<?= $editar['nombre'] ?? '' ?>" required>

        <input type="number" name="stock" placeholder="Stock"
               value="<?= $editar['stock'] ?? '' ?>" required>

        <input type="number" name="precio" placeholder="Precio"
               value="<?= $editar['precio'] ?? '' ?>" required>

        <button type="submit">
            <?= $editar ? 'Actualizar producto' : 'Agregar producto' ?>
        </button>
    </form>

    <!-- BUSCADOR -->
    <input
        type="text"
        id="buscador"
        placeholder="🔍 Buscar producto..."
        style="margin: 20px 0; padding: 10px; width: 300px;"
    >

    <!-- TABLA -->
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($productos as $p): ?>
            <?php
                $claseStock = '';
                $estadoStock = '';

                if ($p['stock'] == 0) {
                    $claseStock = 'stock-cero';
                    $estadoStock = 'SIN STOCK';
                } elseif ($p['stock'] <= 5) {
                    $claseStock = 'stock-bajo';
                    $estadoStock = 'STOCK BAJO';
                }
            ?>
            <tr class="<?= $claseStock ?>" data-nombre="<?= strtolower($p['nombre']) ?>">
                <td><?= htmlspecialchars($p["nombre"]) ?></td>
                <td>
                    <?= $p["stock"] ?>
                    <?php if ($estadoStock): ?>
                        <span class="badge"><?= $estadoStock ?></span>
                    <?php endif; ?>
                </td>
                <td>$<?= number_format($p["precio"]) ?></td>
                <td>
                    <a href="index.php?editar=<?= $p["id"] ?>" class="update">
                        Actualizar
                    </a>

                    <form method="post"
                          action="../controlador/productoControlador.php"
                          style="display:inline">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <button type="submit" class="delete">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</section>
        <!-- PRODUCTOS SIN STOCK -->
<section id="sin-stock" class="section">
    <h2>Productos sin stock</h2>

    <?php if (count($productosSinStock) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productosSinStock as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p["nombre"]) ?></td>
                        <td style="color:red; font-weight:bold;">
                            Sin stock
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color:green; font-weight:bold;">
            ✅ No hay productos sin stock
        </p>
    <?php endif; ?>
        <div style="margin-top:15px;">
            <a href="pdf_productos_sin_stock.php" target="_blank" class="btn-pdf">
                <i class="fas fa-file-pdf"></i> Generar PDF
            </a>
        </div>
</section>



    




<!-- CLIENTES -->
<section id="clientes" class="section">
    <h2>Clientes</h2>

    <!-- BUSCADOR CLIENTES -->
    <input
    type="text"
    id="buscador-clientes"
    class="input-buscador"
    placeholder="🔍 Buscar cliente..."
    accept="">

    <!-- FORMULARIO -->
    <form class="form" method="post" action="../controlador/clienteControlador.php">
        <input type="hidden" name="accion"
               value="<?= $editarCliente ? 'actualizar' : 'crear' ?>">

        <input type="hidden" name="id"
               value="<?= $editarCliente['id'] ?? '' ?>">

        <input type="text" name="nombre" placeholder="Nombre"
               value="<?= $editarCliente['nombre'] ?? '' ?>" required>

        <input type="text" name="telefono" placeholder="Teléfono"
               value="<?= $editarCliente['telefono'] ?? '' ?>" required>

        <input type="text" name="direccion" placeholder="Dirección"
               value="<?= $editarCliente['direccion'] ?? '' ?>" required>

        <button type="submit">
            <?= $editarCliente ? 'Actualizar cliente' : 'Agregar cliente' ?>
        </button>
    </form>

    <!-- TABLA -->
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($clientes as $c): ?>
            <tr data-nombre="<?= strtolower($c['nombre']) ?>">
                <td><?= htmlspecialchars($c["nombre"]) ?></td>
                <td><?= htmlspecialchars($c["telefono"]) ?></td>
                <td><?= htmlspecialchars($c["direccion"]) ?></td>
                <td>
                    <a href="index.php?editarCliente=<?= $c["id"] ?>" class="update">
                        Actualizar
                    </a>

                    <form method="post"
                          action="../controlador/clienteControlador.php"
                          style="display:inline"
                          onsubmit="return confirm('¿Eliminar este cliente?')">

                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $c["id"] ?>">

                        <button class="delete">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</section>



    </main>
</div>

<script src="../js/admin.js"></script>
</body>
</html>
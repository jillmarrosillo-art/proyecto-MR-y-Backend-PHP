<?php

require_once 'conexion.php';
$db = (new Conexion())->conectar();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';

    try {
        if ($accion === 'registrar') {
            $stmt = $db->prepare("INSERT INTO usuarios (nombre, email) VALUES (:nom, :em)");
            $stmt->execute(['nom' => $nombre, 'em' => $email]);
            $mensaje = "Usuario registrado con éxito.";
        }
        elseif ($accion === 'actualizar') {
            if (empty($id)) {
                $mensaje = "Error: Debes ingresar el ID del usuario para actualizarlo.";
            } else {
                $stmt = $db->prepare("UPDATE usuarios SET nombre = :nom, email = :em WHERE id = :id");
                $stmt->execute(['nom' => $nombre, 'em' => $email, 'id' => $id]);
                $mensaje = "Usuario actualizado con éxito.";
            }
        }
        elseif ($accion === 'eliminar') {
            if (empty($id)) {
                $mensaje = "Error: Debes colocar el número de ID del usuario que deseas eliminar.";
            } else {
                $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
                $stmt->execute(['id' => $id]);
                $mensaje = "Usuario eliminado con éxito.";
            }
        }
    } catch (PDOException $e) {
        $mensaje = "Error en la operación: " . $e->getMessage();
    }
}


$usuarios = $db->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Lenguaje IV</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans min-h-screen">

    
    <header class="bg-slate-800 text-white shadow-md py-6">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">Panel de Control Académico</h1>
            <span class="bg-slate-700 px-3 py-1 rounded-full text-xs font-medium">Módulo: Gestión de Usuarios</span>
        </div>
    </header>

    
    <main class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
       
         
        <section class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span>⚙️</span> Operaciones CRUD
                </h2>

                
                <?php if (!empty($mensaje)): ?>
                    <div class="p-4 mb-4 text-sm rounded-lg <?= strpos($mensaje, 'Error') !== false ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' ?>">
                        <?= htmlspecialchars($mensaje) ?>
                    </div>
                <?php endif; ?>

                
                <form action="gestion_usuarios.php" method="POST" class="space-y-4">
                    <div>
                        <label for="id" class="block text-xs font-semibold uppercase text-gray-500 mb-1">
                            ID Usuario <span class="text-rose-500 font-bold">(Requerido para Actualizar/Eliminar)</span>
                        </label>
                        <input type="number" id="id" name="id" placeholder="Ej: 1" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:outline-none text-sm text-gray-700 font-bold bg-slate-50">
                    </div>

                    <div>
                        <label for="nombre" class="block text-xs font-semibold uppercase text-gray-500 mb-1">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Juan Pérez" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:outline-none text-sm text-gray-700">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase text-gray-500 mb-1">Correo Electrónico</label>
                        <input type="email" id="email" name="email" placeholder="Ej: juan@correo.com" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:outline-none text-sm text-gray-700">
                    </div>

                    
                    <div class="pt-4 flex flex-col gap-2">
                        <button type="submit" name="accion" value="registrar" 
                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg text-sm shadow-sm transition duration-150">
                            Registrar
                        </button>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <button type="submit" name="accion" value="actualizar" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-xs shadow-sm transition duration-150">
                                Actualizar
                            </button>
                            <button type="submit" name="accion" value="eliminar" 
                                    class="bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 rounded-lg text-xs shadow-sm transition duration-150">
                                Eliminar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        
        <section class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100 min-h-[400px]">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span>📊</span> Registros Actuales
                    </h3>
                    <span class="bg-slate-100 text-slate-800 text-xs font-bold px-2.5 py-1 rounded-full">
                        Total: <?= count($usuarios) ?>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 text-xs font-semibold uppercase">
                                <th class="p-3 rounded-l-lg w-16">ID</th>
                                <th class="p-3">Nombre</th>
                                <th class="p-3 rounded-r-lg">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <?php if (count($usuarios) > 0): ?>
                                <?php foreach ($usuarios as $u): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-3 font-semibold text-gray-700"><?= htmlspecialchars($u['id']) ?></td>
                                        <td class="p-3 text-gray-600"><?= htmlspecialchars($u['nombre']) ?></td>
                                        <td class="p-3 text-gray-500 font-mono text-xs"><?= htmlspecialchars($u['email']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-12 text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="text-4xl mb-2">📁</span>
                                            <p class="text-sm font-medium">No hay registros disponibles en la base de datos.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <footer class="text-center text-xs text-gray-400 py-8 mt-12 border-t border-gray-100">
        Lenguaje de Programación IV &bull; Sistema Unificado Single-File 
    </footer>

</body>
</html>
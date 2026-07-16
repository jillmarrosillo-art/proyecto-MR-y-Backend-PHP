<?php

require_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$mensaje = "";
$tipo_mensaje = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    $cedula = htmlspecialchars(strip_tags($_POST['cedula']));
    $nombre = htmlspecialchars(strip_tags($_POST['nombre']));
    $apellido = htmlspecialchars(strip_tags($_POST['apellido']));
    $correo = htmlspecialchars(strip_tags($_POST['correo']));
    $carrera_id = htmlspecialchars(strip_tags($_POST['carrera_id']));

    try {
        $queryInsert = "INSERT INTO estudiantes (cedula, nombre, apellido, correo, carrera_id) 
                        VALUES (:cedula, :nombre, :apellido, :correo, :carrera_id)";
        $stmtInsert = $db->prepare($queryInsert);
        
        $stmtInsert->bindParam(":cedula", $cedula);
        $stmtInsert->bindParam(":nombre", $nombre);
        $stmtInsert->bindParam(":apellido", $apellido);
        $stmtInsert->bindParam(":correo", $correo);
        $stmtInsert->bindParam(":carrera_id", $carrera_id);

        if ($stmtInsert->execute()) {
            $mensaje = "¡Estudiante registrado exitosamente en la base de datos!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "No se pudo completar el registro.";
            $tipo_mensaje = "error";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { 
            $mensaje = "Error: La cédula o el correo electrónico ya se encuentran registrados.";
        } else {
            $mensaje = "Error en el sistema: " . $e->getMessage();
        }
        $tipo_mensaje = "error";
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'deleted') {
    $mensaje = "¡Estudiante eliminado de manera exitosa!";
    $tipo_mensaje = "success";
}

$queryCarreras = "SELECT id, nombre FROM carreras ORDER BY nombre ASC";
$stmtCarreras = $db->prepare($queryCarreras);
$stmtCarreras->execute();
$carreras = $stmtCarreras->fetchAll(PDO::FETCH_ASSOC);

$queryEstudiantes = "SELECT e.id, e.cedula, e.nombre, e.apellido, e.correo, c.nombre AS carrera_nombre 
                     FROM estudiantes e 
                     INNER JOIN carreras c ON e.carrera_id = c.id 
                     ORDER BY e.creado_en DESC";
$stmtEstudiantes = $db->prepare($queryEstudiantes);
$stmtEstudiantes->execute();
$total_estudiantes = $stmtEstudiantes->rowCount();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Universitaria - Universidad DB</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans min-h-screen">

    <header class="bg-indigo-700 text-white shadow-md py-6">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">Sistema Académico IUTEPAL</h1>
            <span class="bg-indigo-600 px-3 py-1 rounded-full text-xs font-medium">Asignación: Programación IV</span>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        
        <section class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span>📝</span> Registrar Estudiante
                </h2>

                
                <?php if ($mensaje): ?>
                    <div class="p-4 mb-4 text-sm rounded-lg <?php echo $tipo_mensaje === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form action="index.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Cédula de Identidad</label>
                        <input type="text" name="cedula" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm text-gray-700" placeholder="V-12345678">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Nombre</label>
                            <input type="text" name="nombre" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm text-gray-700" placeholder="Carlos">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Apellido</label>
                            <input type="text" name="apellido" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm text-gray-700" placeholder="Pérez">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Correo Electrónico</label>
                        <input type="email" name="correo" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm text-gray-700" placeholder="carlos@correo.com">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Carrera a cursar</label>
                        <select name="carrera_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm text-gray-700 bg-white">
                            <option value="">Seleccione una opción...</option>
                            <?php foreach ($carreras as $carrera): ?>
                                <option value="<?php echo $carrera['id']; ?>"><?php echo $carrera['nombre']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" name="registrar" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow-sm transition duration-150 text-sm">
                        Registrar Estudiante
                    </button>
                </form>
            </div>
        </section>

        
        <section class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100 min-h-[400px]">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span>📊</span> Estudiantes Matriculados
                    </h2>
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2.5 py-1 rounded-full">
                        Total: <?php echo $total_estudiantes; ?>
                    </span>
                </div>

                <?php if ($total_estudiantes > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-xs font-semibold uppercase">
                                    <th class="p-3 rounded-l-lg">Cédula</th>
                                    <th class="p-3">Nombre Completo</th>
                                    <th class="p-3">Correo</th>
                                    <th class="p-3">Carrera Cursada</th>
                                    <th class="p-3 text-center rounded-r-lg">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                <?php while ($row = $stmtEstudiantes->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-3 font-semibold text-gray-700"><?php echo htmlspecialchars($row['cedula']); ?></td>
                                        <td class="p-3 text-gray-600"><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellido']); ?></td>
                                        <td class="p-3 text-gray-500"><?php echo htmlspecialchars($row['correo']); ?></td>
                                        <td class="p-3">
                                            <span class="px-2 py-1 bg-green-50 text-green-700 rounded-full text-xs font-semibold border border-green-100">
                                                <?php echo htmlspecialchars($row['carrera_nombre']); ?>
                                            </span>
                                        </td>
                                        <td class="p-3 text-center">
                                            <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                                               onclick="return confirm('¿De verdad deseas eliminar a este estudiante?')" 
                                               class="text-red-500 hover:text-red-700 font-medium text-xs transition duration-150">
                                                Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                        <span class="text-5xl mb-3">📁</span>
                        <p class="text-sm font-medium">No hay estudiantes registrados en el sistema.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <footer class="text-center text-xs text-gray-400 py-8 mt-12 border-t border-gray-100">
        Diseñado bajo arquitectura POO y PDO en PHP &bull; 2026
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos del Sitio Turístico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f6ff;
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #003366;
        }
        table {
            width: 70%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background-color: #0059b3;
            color: white;
            text-align: left;
        }
        td img {
            width: 200px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <h2>Datos Registrados del Sitio Turístico</h2>
    <table>
        <tr><th>Campo</th><th>Valor</th></tr>
        <tr><td>Nombre del sitio turístico</td><td><?= htmlspecialchars($_POST['nombre']) ?></td></tr>
        <tr><td>Descripción</td><td><?= nl2br(htmlspecialchars($_POST['descripcion'])) ?></td></tr>
        <tr><td>Provincia</td><td><?= htmlspecialchars($_POST['provincia']) ?></td></tr>
        <tr><td>Tipo de turismo</td><td><?= htmlspecialchars($_POST['tipo']) ?></td></tr>
        <tr><td>Servicios disponibles</td>
            <td>
                <?php
                    if (isset($_POST['servicios'])) {
                        echo implode(", ", $_POST['servicios']);
                    } else {
                        echo "Ninguno";
                    }
                ?>
            </td>
        </tr>
        <tr>
            <td>Imagen representativa</td>
            <td>
                <?php
                    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
                        $nombreTemp = $_FILES['imagen']['tmp_name'];
                        $nombreArchivo = basename($_FILES['imagen']['name']);
                        $destino = "uploads/" . $nombreArchivo;
                        if (!is_dir("uploads")) {
                            mkdir("uploads");
                        }
                        move_uploaded_file($nombreTemp, $destino);
                        echo "<img src='$destino' alt='Imagen del sitio'>";
                    } else {
                        echo "No se subió ninguna imagen.";
                    }
                ?>
            </td>
        </tr>
        <tr><td>Correo de contacto</td><td><?= htmlspecialchars($_POST['correo']) ?></td></tr>
        <tr><td>Fecha de registro</td><td><?= htmlspecialchars($_POST['fecha']) ?></td></tr>
    </table>
</body>
</html>

<?php
/**
 * Archivo de prueba para verificar la conexión a la base de datos
 */

// Incluir la configuración de base de datos
include_once 'backend/config/database.php';

echo "<h2>🔧 Prueba de Conexión a la Base de Datos</h2>";

try {
    // Crear conexión usando la clase Database
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<div style='color: green; font-weight: bold;'>✅ ¡Conexión exitosa a la base de datos!</div><br>";
        
        // Verificar si la tabla usuarios existe
        $query = "SHOW TABLES LIKE 'usuarios'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "<div style='color: green;'>✅ Tabla 'usuarios' encontrada</div><br>";
            
            // Contar usuarios
            $query = "SELECT COUNT(*) as total FROM usuarios WHERE estado = 'activo'";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<div style='color: blue;'>📊 Usuarios activos: <strong>" . $result['total'] . "</strong></div><br>";
            
            // Mostrar algunos usuarios
            if ($result['total'] > 0) {
                $query = "SELECT nombres, apellidos, email FROM usuarios WHERE estado = 'activo' LIMIT 3";
                $stmt = $db->prepare($query);
                $stmt->execute();
                
                echo "<h3>👥 Usuarios de ejemplo:</h3>";
                echo "<ul>";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<li><strong>" . htmlspecialchars($row['nombres']) . " " . htmlspecialchars($row['apellidos']) . "</strong> - " . htmlspecialchars($row['email']) . "</li>";
                }
                echo "</ul>";
            }
            
        } else {
            echo "<div style='color: orange; font-weight: bold;'>⚠️ La tabla 'usuarios' no existe</div>";
            echo "<div style='margin: 10px 0;'>Necesitas importar el archivo usuarios.sql</div>";
        }
        
        echo "<div style='color: green; margin-top: 20px;'>🎉 <strong>¡Conexión a MySQL exitosa!</strong></div>";
        echo "<div style='margin-top: 10px;'>";
        echo "<a href='frontend/index.html' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🚀 Ir a la Aplicación</a>";
        echo "<a href='backend/api/usuarios.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔌 Probar API</a>";
        echo "</div>";
        
    } else {
        echo "<div style='color: red; font-weight: bold;'>❌ Error: No se pudo establecer conexión</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red; font-weight: bold;'>❌ Error de conexión: " . $e->getMessage() . "</div>";
    echo "<br><h3>🔧 Posibles soluciones:</h3>";
    echo "<ul>";
    echo "<li>Verifica que MySQL esté ejecutándose en XAMPP</li>";
    echo "<li>Confirma que la base de datos 'crud_usuarios' exista en phpMyAdmin</li>";
    echo "<li>Importa el archivo db/usuarios.sql</li>";
    echo "<li>Revisa las credenciales en backend/config/database.php</li>";
    echo "</ul>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background-color: #f8f9fa;
}
a {
    text-decoration: none !important;
}
</style>

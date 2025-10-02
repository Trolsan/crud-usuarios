<?php
/**
 * Configuración de la base de datos
 * Archivo de configuración para la conexión a MySQL
 */

class Database {
    // Configuración de la base de datos
    private $host = 'localhost';
    private $db_name = 'crud_usuarios';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    public $conn;

    /**
     * Método para obtener la conexión a la base de datos
     * @return PDO|null Retorna la conexión PDO o null en caso de error
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // DSN (Data Source Name) para la conexión
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            // Opciones de PDO para mejor manejo de errores y seguridad
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            // Crear la conexión PDO
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $exception) {
            // En caso de error, mostrar mensaje
            echo "Error de conexión: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>

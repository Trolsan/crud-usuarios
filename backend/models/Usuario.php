<?php
/**
 * Modelo Usuario
 * Clase para manejar todas las operaciones CRUD de usuarios
 */

class Usuario {
    // Conexión a la base de datos y nombre de la tabla
    private $conn;
    private $table_name = "usuarios";

    // Propiedades del usuario
    public $id;
    public $nombres;
    public $apellidos;
    public $telefono;
    public $email;
    public $estado;
    public $fecha_registro;
    public $fecha_modificacion;

    /**
     * Constructor de la clase
     * @param PDO $db Conexión a la base de datos
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtener todos los usuarios activos ordenados alfabéticamente
     * @return PDOStatement Resultado de la consulta
     */
    public function leer() {
        // Query SQL para obtener usuarios activos ordenados por apellidos y nombres
        $query = "SELECT id, nombres, apellidos, telefono, email, estado, 
                         fecha_registro, fecha_modificacion 
                  FROM " . $this->table_name . " 
                  WHERE estado = 'activo' 
                  ORDER BY apellidos ASC, nombres ASC";

        // Preparar la consulta
        $stmt = $this->conn->prepare($query);
        
        // Ejecutar la consulta
        $stmt->execute();
        
        return $stmt;
    }

    /**
     * Crear un nuevo usuario
     * @return bool True si se creó correctamente, false en caso contrario
     */
    public function crear() {
        // Query SQL para insertar nuevo usuario
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombres, apellidos, telefono, email) 
                  VALUES (:nombres, :apellidos, :telefono, :email)";

        // Preparar la consulta
        $stmt = $this->conn->prepare($query);

        // Limpiar los datos de entrada
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->apellidos = htmlspecialchars(strip_tags($this->apellidos));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Vincular los parámetros
        $stmt->bindParam(':nombres', $this->nombres);
        $stmt->bindParam(':apellidos', $this->apellidos);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':email', $this->email);

        // Ejecutar la consulta
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Obtener un usuario por su ID
     * @return bool True si se encontró el usuario, false en caso contrario
     */
    public function leerUno() {
        // Query SQL para obtener un usuario específico
        $query = "SELECT nombres, apellidos, telefono, email, estado, 
                         fecha_registro, fecha_modificacion 
                  FROM " . $this->table_name . " 
                  WHERE id = :id AND estado = 'activo' 
                  LIMIT 0,1";

        // Preparar la consulta
        $stmt = $this->conn->prepare($query);
        
        // Vincular el parámetro ID
        $stmt->bindParam(':id', $this->id);
        
        // Ejecutar la consulta
        $stmt->execute();

        // Obtener la fila
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si se encontró el usuario, asignar los valores a las propiedades
        if($row) {
            $this->nombres = $row['nombres'];
            $this->apellidos = $row['apellidos'];
            $this->telefono = $row['telefono'];
            $this->email = $row['email'];
            $this->estado = $row['estado'];
            $this->fecha_registro = $row['fecha_registro'];
            $this->fecha_modificacion = $row['fecha_modificacion'];
            return true;
        }
        return false;
    }

    /**
     * Actualizar un usuario existente
     * @return bool True si se actualizó correctamente, false en caso contrario
     */
    public function actualizar() {
        // Query SQL para actualizar usuario
        $query = "UPDATE " . $this->table_name . " 
                  SET nombres = :nombres, 
                      apellidos = :apellidos, 
                      telefono = :telefono, 
                      email = :email 
                  WHERE id = :id AND estado = 'activo'";

        // Preparar la consulta
        $stmt = $this->conn->prepare($query);

        // Limpiar los datos de entrada
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->apellidos = htmlspecialchars(strip_tags($this->apellidos));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Vincular los parámetros
        $stmt->bindParam(':nombres', $this->nombres);
        $stmt->bindParam(':apellidos', $this->apellidos);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);

        // Ejecutar la consulta
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Eliminar un usuario (borrado lógico)
     * @return bool True si se eliminó correctamente, false en caso contrario
     */
    public function eliminar() {
        // Query SQL para borrado lógico (cambiar estado a inactivo)
        $query = "UPDATE " . $this->table_name . " 
                  SET estado = 'inactivo' 
                  WHERE id = :id";

        // Preparar la consulta
        $stmt = $this->conn->prepare($query);

        // Limpiar el dato de entrada
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Vincular el parámetro ID
        $stmt->bindParam(':id', $this->id);

        // Ejecutar la consulta
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Verificar si un email ya existe en la base de datos
     * @param string $email Email a verificar
     * @param int $id ID del usuario a excluir (para edición)
     * @return bool True si el email existe, false en caso contrario
     */
    public function emailExiste($email, $id = null) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE email = :email AND estado = 'activo'";
        
        // Si se proporciona un ID, excluirlo de la búsqueda (para edición)
        if($id !== null) {
            $query .= " AND id != :id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        
        if($id !== null) {
            $stmt->bindParam(':id', $id);
        }
        
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
}
?>

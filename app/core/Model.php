<?php
/**
 * Model - Clase base para todos los modelos
 */
class Model
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = $this->getConnection();
    }

    /**
     * Obtener conexión a la base de datos
     *
     * @return PDO|null
     */
    protected function getConnection()
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            return new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En producción, registrar el error en lugar de mostrarlo
            error_log("Error de conexión: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Ejecutar una consulta preparada
     *
     * @param string $query Consulta SQL
     * @param array $params Parámetros de la consulta
     * @return PDOStatement|false
     */
    protected function query($query, $params = [])
    {
        if ($this->db === null) {
            return false;
        }

        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Error en consulta: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todos los registros de una tabla
     *
     * @return array
     */
    public function getAll()
    {
        $stmt = $this->query("SELECT * FROM {$this->table}");
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Obtener un registro por ID
     *
     * @param int $id ID del registro
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Insertar un registro
     *
     * @param array $data Datos a insertar
     * @return int|false ID del registro insertado o false
     */
    public function insert($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $query = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->query($query, array_values($data));

        return $stmt ? $this->db->lastInsertId() : false;
    }

    /**
     * Actualizar un registro
     *
     * @param int $id ID del registro
     * @param array $data Datos a actualizar
     * @return bool
     */
    public function update($id, $data)
    {
        $sets = [];
        foreach (array_keys($data) as $column) {
            $sets[] = "$column = ?";
        }
        $setString = implode(', ', $sets);

        $query = "UPDATE {$this->table} SET $setString WHERE id = ?";
        $params = array_merge(array_values($data), [$id]);

        return $this->query($query, $params) !== false;
    }

    /**
     * Eliminar un registro
     *
     * @param int $id ID del registro
     * @return bool
     */
    public function delete($id)
    {
        return $this->query("DELETE FROM {$this->table} WHERE id = ?", [$id]) !== false;
    }
}

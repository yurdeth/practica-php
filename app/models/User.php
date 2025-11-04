<?php
/**
 * User - Modelo de usuarios
 */
class User extends Model
{
    protected $table = 'users';

    /**
     * Obtener todos los usuarios
     * Por ahora retorna datos de ejemplo (sin base de datos)
     *
     * @return array
     */
    public function getAllUsers()
    {
        // Datos de ejemplo (simulando base de datos)
        // En producción, esto vendría de: return $this->getAll();
        return [
            [
                'id' => 1,
                'name' => 'Juan Pérez',
                'email' => 'juan@example.com',
                'created_at' => '2025-01-01'
            ],
            [
                'id' => 2,
                'name' => 'María García',
                'email' => 'maria@example.com',
                'created_at' => '2025-01-02'
            ],
            [
                'id' => 3,
                'name' => 'Carlos López',
                'email' => 'carlos@example.com',
                'created_at' => '2025-01-03'
            ]
        ];
    }

    /**
     * Obtener usuario por email
     *
     * @param string $email Email del usuario
     * @return array|false
     */
    public function getByEmail($email)
    {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE email = ?", [$email]);
        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Crear un nuevo usuario
     *
     * @param array $userData Datos del usuario
     * @return int|false
     */
    public function createUser($userData)
    {
        return $this->insert($userData);
    }

    /**
     * Actualizar usuario
     *
     * @param int $id ID del usuario
     * @param array $userData Datos a actualizar
     * @return bool
     */
    public function updateUser($id, $userData)
    {
        return $this->update($id, $userData);
    }

    /**
     * Eliminar usuario
     *
     * @param int $id ID del usuario
     * @return bool
     */
    public function deleteUser($id)
    {
        return $this->delete($id);
    }
}

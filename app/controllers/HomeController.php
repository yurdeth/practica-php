<?php
/**
 * HomeController - Controlador de la página principal
 */
class HomeController extends Controller
{
    /**
     * Página de inicio
     */
    public function index()
    {
        $data = [
            'title' => 'Inicio',
            'message' => '¡Bienvenido a tu aplicación PHP MVC!',
            'description' => 'Esta es una estructura MVC completa en PHP puro sin frameworks.'
        ];

        $this->view('home/index', $data);
    }

    /**
     * Página "Acerca de"
     */
    public function about()
    {
        $data = [
            'title' => 'Acerca de',
            'message' => 'Sobre este proyecto',
            'description' => 'Este proyecto utiliza el patrón MVC (Modelo-Vista-Controlador) implementado en PHP puro.'
        ];

        $this->view('home/about', $data);
    }

    /**
     * Ejemplo de uso de modelo
     */
    public function users()
    {
        // Cargar el modelo
        $userModel = $this->model('User');

        // Obtener usuarios
        $users = $userModel->getAllUsers();

        $data = [
            'title' => 'Usuarios',
            'users' => $users
        ];

        $this->view('home/users', $data);
    }
}

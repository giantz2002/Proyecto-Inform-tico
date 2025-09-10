<?php
class Usuario {
    public $nombre;
    public $email;
    public $telefono;
    public $username;
    public $password;

    public function __construct($datos = []) {
        $this->nombre   = $datos['nombre'] ?? '';
        $this->email    = $datos['email'] ?? '';
        $this->telefono = $datos['telefono'] ?? '';
        $this->username = $datos['username'] ?? '';
        $this->password = $datos['password'] ?? '';
    }

    public function validar() {
        $errores = [];

        // Validar campos obligatorios
        if (!$this->nombre)   $errores[] = "El nombre es obligatorio.";
        if (!$this->email)    $errores[] = "El email es obligatorio.";
        if (!$this->telefono) $errores[] = "El teléfono es obligatorio.";
        if (!$this->username) $errores[] = "El nombre de usuario es obligatorio.";
        if (!$this->password) $errores[] = "La contraseña es obligatoria.";

        // Validar email con filter_var
        if ($this->email && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El email no es válido.";
        }

        return $errores;
    }
}

// Procesar formulario
$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($_POST);
    $errores = $usuario->validar();

    if (empty($errores)) {
        $exito = true;
        // Aquí podrías guardar el usuario en la base de datos
    }
}
?>

<?php include_once 'templates/_header.php' ?>
<div class="app">
    <?php include_once 'templates/_sidebar.php' ?>
    <div class="contenido contenedor">
        <h1>Registrar Usuario</h1>

        <!-- Mostrar errores -->
        <?php if (!empty($errores)): ?>
            <div style="color: red;">
                <ul>
                    <?php foreach($errores as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($exito): ?>
            <div style="color: green;">
                ✅ Registro exitoso
            </div>
        <?php endif; ?>

        <form class="formulario" method="POST">
            <div class="form__control">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre" value="<?php echo $_POST['nombre'] ?? ''; ?>">
            </div>
            <div class="form__control">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?php echo $_POST['email'] ?? ''; ?>">
            </div>
            <div class="form__control">
                <label for="telefono">Teléfono:</label>
                <input type="tel" name="telefono" id="telefono" value="<?php echo $_POST['telefono'] ?? ''; ?>">
            </div>
            <div class="form__control">
                <label for="username">Nombre de usuario:</label>
                <input type="text" name="username" id="username" value="<?php echo $_POST['username'] ?? ''; ?>">
            </div>
            <div class="form__control">
                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password">
            </div>
            <div class="form__control">
                <input type="submit" value="Registrar">
            </div>
        </form>
    </div>
</div>
<?php include_once 'templates/_footer.php' ?>

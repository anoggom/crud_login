<?php

session_start();

include_once "../../config/database.php";
include_once "../../controllers/AuthController.php";

$pdo = getDbConnection();
$auth = new AuthController($pdo);

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email === "" || $password === "") {
        $errors[] = "Todos los campos son obligatorios.";
    } else {
        $result = $auth->login($email, $password);

        if ($result === true) {
            header("Location: ../../index.php");
            exit;
        } else {
            $errors[] = $result; 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'base-dark': '#0F0F15',
                        'panel-dark': 'rgba(36,36,46,0.65)',
                        'border-glow': '#4F46E5',
                        'text-light': '#E0E0E0',
                        'accent-blue': '#3B82F6'
                    },
                    backdropBlur: {
                        xs: '2px'
                    }
                }
            }
        };
    </script>

    <style>
        
        .glow-border {
            box-shadow: 0 0 18px rgba(79, 70, 229, 0.45);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up {
            animation: fadeUp 0.7s ease forwards;
        }
    </style>
</head>

<body class="bg-base-dark min-h-screen flex items-center justify-center relative overflow-hidden">

    <div class="absolute w-[380px] h-[380px] bg-blue-700/20 rounded-full blur-3xl top-10 left-14"></div>
    <div class="absolute w-[280px] h-[280px] bg-indigo-600/20 rounded-full blur-3xl bottom-10 right-10"></div> 

    <?php if (!empty($errors)): ?>
            <div class="absolute right-5 top-5 p-4 mb-5 rounded-xl border border-red-500/40 bg-red-900/30 text-red-200 shadow-[0_0_20px_rgba(255,0,0,0.15)] animate-[slideIn_.4s_ease]">
                <div class="flex items-start gap-3">
                    <div class="text-red-400 text-xl">
                        ⚠️
                    </div>

                    <div class="flex-1">
                        <p class="font-semibold text-red-300 mb-1">Ha ocurrido un error</p>
                        <?php foreach ($errors as $error): ?>
                            <p class="text-sm"><?= $error ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <style>
                @keyframes slideIn {
                    from { opacity: 0; transform: translateY(-10px); }
                    to   { opacity: 1; transform: translateY(0); }
                }
            </style>
        <?php endif; ?>


    <div class="relative bg-panel-dark backdrop-blur-xl border border-border-glow rounded-2xl glow-border p-10 w-full max-w-md animate-fade-up">

        <h1 class="text-3xl font-extrabold text-text-light text-center tracking-wide mb-8">
            Bienvenido de nuevo
        </h1>

        <form action="" method="POST" class="flex flex-col gap-6">

            <div class="flex flex-col">
                <label class="text-text-light mb-1 font-medium">Correo Electrónico</label>
                <input 
                    type="email" name="email" class="p-3 rounded-lg bg-base-dark/40 border border-[#333344] text-text-light focus:outline-none focus:ring-2 focus:ring-accent-blue 
                    focus:border-accent-blue transition" placeholder="tucorreo@ejemplo.com" required
                >
            </div>

            
            <div class="flex flex-col">
                <label class="text-text-light mb-1 font-medium">Contraseña</label>
                <input type="password" name="password" class="p-3 rounded-lg bg-base-dark/40 border border-[#333344] text-text-light focus:outline-none focus:ring-2
                 focus:ring-accent-blue focus:border-accent-blue transition" placeholder="**********" required
                >
            </div>

            
            <button 
                type="submit"class="w-full mt-2 py-3 bg-accent-blue hover:bg-blue-700 transition font-semibold text-white rounded-lg shadow-lg hover:shadow-blue-600/40">
                Entrar
            </button>
        </form>
        <div class="mt-6 text-center">
            <a href="register.php" class="text-accent-blue hover:underline text-sm">¿No tienes cuenta? Regístrate</a>
        </div>

    </div>

</body>
</html>

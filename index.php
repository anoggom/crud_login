<?php
    
include('./config/database.php');
include('./controllers/UserController.php');
include('./controllers/AuthController.php');

AuthController::requireLogin();

ob_start();

$users = [];
$db_error = null;

try {
    $pdo = getDbConnection();
    $userController = new UserController($pdo);
    $users = $userController->getAllUsers();
} catch (Exception $e) {
    error_log("Error de base de datos: " . $e->getMessage());
    $db_error = "❌ No fue posible conectar con la base de datos.";
    $pdo = null;
}


if (isset($_GET['action']) && $_GET['action'] === 'user_show' && isset($_GET['id'])) {
    $id = (int)$_GET['id']; 
    include __DIR__ . '/views/users/info.php'; 
    exit; 
}


if (isset($_GET['action']) && $_GET['action'] === 'user_show' && isset($_GET['id'])) {
    $id = (int)$_GET['id']; 
    include __DIR__ . '/views/users/info.php'; 
    exit; 
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>CRUD de usuarios con PHP con Login</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
        
        body {
            font-family: "Montserrat", sans-serif;
        }
        
        td, th{
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    </style>
</head>
<body class="bg-[#111110] text-white">
    <header class="w-full sticky top-4 z-50">
        <div class="max-w-4xl mx-auto px-6 py-3 
                    bg-white/5 backdrop-blur-xl 
                    border border-gray-700/50 rounded-2xl 
                    shadow-2xl shadow-black/40 
                    flex justify-between items-center transition-all duration-300">
            
            <div class="flex items-center space-x-8">
                <a href="#" class="text-xl font-extrabold text-white tracking-wider">
                    APP <span class="text-teal-400">BDD</span>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400 hidden sm:block">
                    <?= htmlspecialchars($_SESSION["user"]["name"]) ?>
                </span>
                
                <a href="./views/auth/logout.php" class="bg-transparent border border-red-500 text-red-400 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium transition duration-300 ease-in-out">
                    Cerrar sesión
                </a>
            </div>
        </div>
    </header>

    <div class="flex flex-col mx-16">
        <h3 class="text-xl font-semibold mt-12 mb-6">
            Lista de usuarios registrados
        </h3>

        <div class="container h-full">
        
            <button id="openModalBtn" class="text-stone-200 hover:text-stone-400 border-2 px-2 py-1 rounded mb-4 inline-block disabled:opacity-65 disabled:hover:text-stone-200" disabled>
                Añadir usuario
            </button>

            <div id="userModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden">
                <div class="bg-[#24242E] rounded-lg p-8 shadow-lg relative w-full max-w-2xl">
                    <button id="closeModalBtn" class="absolute top-2 right-2 text-white text-xl font-bold hover:text-red-400">&times;</button>
                    <?php include './views/users/create.php'; ?>
                </div>
            </div>

            <div id="modalEditUser" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden" style="display:none;">
                <div class="bg-[#24242E] rounded-lg p-8 shadow-lg relative w-full max-w-2xl">
                    <button id="closeModalEditUser" class="absolute top-2 right-2 text-white text-xl font-bold hover:text-red-400">&times;</button>
                    <?php include './views/users/edit.php'; ?>
                </div>
            </div>

            <div id="deleteModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-99" style="display:none;">
                <?php include 'views/users/delete.php'; ?>
            </div>

            <div class="overflow-y-auto mb-10 max-h-[500px] rounded-lg relative">
                <?php if ($db_error): ?>
                    <div class="bg-[#24242E] my-6 p-4 rounded-lg text-center text-red-400 font-semibold border border-red-400/50">
                        <?= $db_error ?>
                    </div>
                    
                <?php else: ?>
                    <table class="min-w-full table-auto">
                        <thead class="sticky top-0 bg-[#1E1E2F] text-gray-300 uppercase text-xs font-semibold tracking-wider border-b border-gray-700">
                            <tr class="text-center border-b border-[#333344]">
                                <th class="py-3 px-4 w-12">ID</th>
                                <th class="py-3 px-4 text-left">Nombre</th>
                                <th class="py-3 px-4 text-left">Email</th>
                                <th class="py-3 px-4">Rol</th>
                                <th class="py-3 px-4">Registro</th>
                                <th class="py-3 px-4 w-16">Ver</th>
                                <th class="py-3 px-4 w-16">Editar</th>
                                <th class="py-3 px-4 w-16">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $index => $fila): ?>
                                    <?php $bg_color = ($index % 2 === 0) ? 'bg-[#1a1a24] hover:bg-[#20202a]' : 'bg-[#24242E] hover:bg-[#2a2a35]'; ?>
                                    <tr class="text-center transition duration-150 <?= $bg_color ?>">
                                        <td class="py-3 px-4 font-mono text-gray-400"><?= htmlspecialchars($fila["id"]) ?></td>
                                        <td class="py-3 px-4 font-medium text-left"><?= htmlspecialchars($fila["name"]) ?></td>
                                        <td class="py-3 px-4 text-left text-gray-300"><?= htmlspecialchars($fila["email"]) ?></td>
                                        
                                        <td class="py-3 px-4 font-semibold">
                                            <?php
                                                $role = $fila["role"];
                                                $roleColor = match($role) {
                                                    'Administrador' => 'bg-amber-500/20 text-amber-300 rounded-full px-3 py-0.5',
                                                    'Editor'        => 'bg-blue-500/20 text-blue-300 rounded-full px-3 py-0.5 ',
                                                    'Visitante'     => 'bg-emerald-500/20 text-emerald-300 rounded-full px-3 py-0.5 ',
                                                    default         => 'bg-gray-500/20 text-gray-300 rounded-full px-3 py-0.5',
                                                };
                                            ?>
                                            <span class="<?= $roleColor ?>">
                                                <?= htmlspecialchars($role) ?>
                                            </span>
                                        </td>
                                        <td class="py-2 px-4 text-stone-400"><?= htmlspecialchars(date('d/m/Y', strtotime($fila["registration_date"]))) ?></td>
                                        
                                        <td class="py-3 px-4">
                                            <a href="index.php?action=user_show&id=<?= urlencode($fila["id"]) ?>" 
                                                class="bg-indigo-600/60 hover:bg-indigo-600 text-white p-2 rounded-full transition block w-fit mx-auto"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        </td>

                                        <td class="py-3 px-4">
                                            <a href="#" 
                                                class="edit-btn bg-violet-600/60 hover:bg-violet-600 text-white p-2 rounded-full transition block w-fit mx-auto"
                                                data-id="<?= $fila['id'] ?>"
                                                data-nombre="<?= htmlspecialchars($fila['name'], ENT_QUOTES) ?>"
                                                data-email="<?= htmlspecialchars($fila['email'], ENT_QUOTES) ?>"
                                                data-rol="<?= $fila['role'] ?>"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-9-4l9-9m-4 9l4 4m-4-4l-9-9"/></svg>
                                            </a>
                                        </td>
                                        
                                        <td class="py-3 px-4">
                                            <button 
                                                class="openDeleteModal bg-red-600/60 hover:bg-red-600 text-white p-2 rounded-full transition block w-fit mx-auto"
                                                data-id="<?= htmlspecialchars($fila["id"]) ?>"
                                                data-name="<?= htmlspecialchars($fila["name"]) ?>"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php elseif(isset($error)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-red-600 py-4"><?= $error ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="assets/user_delete.js"></script>
    <script src="assets/user_create.js"></script>
    <script src="assets/user_edit.js"></script>
</body>
</html>
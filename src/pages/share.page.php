<?php 

use App\Controllers\ProyectController;

if (!isset($_GET['proyect'])) {
    header('Location: ?page=/');
    exit();
}

use App\Controllers\UserController;



 $proyect = $_GET['proyect'];

 $controller = new UserController();
 $pControllers = new ProyectController();
?>
<section class="vh-100">
    <section class="d-flex justify-content-between align-items-center p-2">
        <h1 class="text-title p-3 italic"> Compartir Con :</h1>
        <a class="btn btn-eclipse" href="?page=/table&proyect=<?php echo $proyect ?>">Volver</a>
    </section>
    <section class="w-50 d-flex justify-content-center align-items-center gap-5 p-4" id="users">
        
    </section>
</section>
<script>
const users = <?= json_encode($controller->list($_SESSION['id']['$oid'])); ?>;
const email = <?=  json_encode(['email' => $_SESSION['email']]) ?>;
const proyect = <?=  json_encode(['proyect' => $proyect]) ?>;
const listProyect = <?=  json_encode($pControllers->getProyect($proyect)) ?>;
console.log(users);
const container = document.getElementById('users');

    users.forEach(user => {

        if (user.email === email.email) return;
        
        if (listProyect.colabs.includes(user.email)) return;

        const a = document.createElement('a');
        const ttl = document.createElement('h5');
        const data = document.createElement('p');
        console.log(user)
        a.className = 'proyect-container p-4 h-25';

        ttl.textContent = user.name;
        data.textContent = user.email;

        a.appendChild(ttl);
        a.appendChild(data);
        a.addEventListener('click', async () => {
            const resp = await fetch(
            `/api/proyectos.php/?action=share&proyect=${proyect.proyect.replaceAll("'", '')}&colab=${user.email}`
            );
        });

        a.href = '?page=/table&proyect=' + proyect.proyect.replaceAll("'", '');

        container.appendChild(a);
    });

if (container.children.length == 0) {
    const msg = document.createElement('h2');
    msg.className = 'text-white-lg';
    msg.textContent = 'Vaya NO hay Usuarios a los que compartir el Proyecto'
    container.appendChild(msg);
}

</script>
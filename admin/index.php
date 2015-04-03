<?php

/*=============================================
Administración del blog: login y CRUD
de entradas con formularios PHP
=============================================*/

session_start();

require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/Post.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

/* Cierre de sesión */
if($action === 'logout'){
	session_destroy();
	redirect('index.php');
}

/* Procesar login */
$error = '';

if($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	$user = User::login(
		isset($_POST['email']) ? $_POST['email'] : '',
		isset($_POST['password']) ? $_POST['password'] : ''
	);

	if($user){

		$_SESSION['user_id'] = $user['id'];
		$_SESSION['user_name'] = $user['name'];

		redirect('index.php');

	}

	$error = 'Correo o contraseña incorrectos';

}

/* Vista de login */
if(empty($_SESSION['user_id'])){

	$pageTitle = 'Ingresar';

	require __DIR__.'/../views/header.php';
	?>

	<div class="container">
		<div class="row">
			<div class="col-md-4 col-md-offset-4">
				<div class="panel panel-default">
					<div class="panel-body">
						<h2 class="text-center">Administrar</h2>

						<?php if($error != ''): ?>
							<div class="alert alert-danger"><?php echo e($error) ?></div>
						<?php endif ?>

						<form method="POST" action="index.php?action=login">
							<div class="form-group">
								<label>Correo</label>
								<input type="email" class="form-control" name="email" required autofocus>
							</div>
							<div class="form-group">
								<label>Contraseña</label>
								<input type="password" class="form-control" name="password" required>
							</div>
							<button type="submit" class="btn btn-primary btn-block">Ingresar</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php
	require __DIR__.'/../views/footer.php';
	exit;

}

/* Guardar entrada nueva */
if($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	Post::create($_POST, $_SESSION['user_id']);

	flash('ok', 'Entrada creada');
	redirect('index.php');

}

/* Actualizar entrada */
if($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST'){

	Post::update($_GET['id'], $_POST);

	flash('ok', 'Entrada actualizada');
	redirect('index.php');

}

/* Eliminar entrada */
if($action === 'delete'){

	Post::delete($_GET['id']);

	flash('ok', 'Entrada eliminada');
	redirect('index.php');

}

/* Formulario de edición */
if($action === 'edit'){

	$post = Post::find($_GET['id']);

	if(!$post){
		redirect('index.php');
	}

	$pageTitle = 'Editar entrada';

	require __DIR__.'/../views/header.php';
	require __DIR__.'/form.php';
	require __DIR__.'/../views/footer.php';
	exit;

}

/* Formulario de nueva entrada */
if($action === 'new'){

	$post = array('id' => '', 'title' => '', 'body' => '');

	$pageTitle = 'Nueva entrada';

	require __DIR__.'/../views/header.php';
	require __DIR__.'/form.php';
	require __DIR__.'/../views/footer.php';
	exit;

}

/* Listado de entradas */
$posts = Post::all();
$ok = flash('ok');

$pageTitle = 'Administrar';

require __DIR__.'/../views/header.php';
?>

<div class="container">

	<div class="page-header clearfix">
		<h1 class="pull-left">Entradas <small><?php echo count($posts) ?> publicada<?php echo count($posts) == 1 ? '' : 's' ?></small></h1>
		<div class="pull-right" style="margin-top: 25px">
			<span class="text-muted">Hola, <?php echo e($_SESSION['user_name']) ?></span>
			<a href="index.php?action=new" class="btn btn-success btn-sm">
				<i class="fa fa-plus"></i> Nueva entrada
			</a>
			<a href="index.php?action=logout" class="btn btn-danger btn-sm">
				<i class="fa fa-sign-out"></i> Salir
			</a>
		</div>
	</div>

	<?php if($ok != ''): ?>
		<div class="alert alert-success"><?php echo e($ok) ?></div>
	<?php endif ?>

	<table class="table table-striped table-hover">
		<thead>
			<tr>
				<th>Título</th>
				<th>Autor</th>
				<th>Fecha</th>
				<th class="text-right">Acciones</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($posts as $post): ?>
				<tr>
					<td><?php echo e($post['title']) ?></td>
					<td><?php echo e($post['author_name']) ?></td>
					<td><?php echo format_date($post['created_at']) ?></td>
					<td class="text-right">
						<a href="../post.php?id=<?php echo $post['id'] ?>" class="btn btn-default btn-xs" target="_blank">
							<i class="fa fa-eye"></i>
						</a>
						<a href="index.php?action=edit&id=<?php echo $post['id'] ?>" class="btn btn-primary btn-xs">
							<i class="fa fa-pencil"></i>
						</a>
						<a href="index.php?action=delete&id=<?php echo $post['id'] ?>"
						   class="btn btn-danger btn-xs"
						   onclick="return confirm('¿Eliminar esta entrada?')">
							<i class="fa fa-trash"></i>
						</a>
					</td>
				</tr>
			<?php endforeach ?>
		</tbody>
	</table>

</div>

<?php require __DIR__.'/../views/footer.php' ?>

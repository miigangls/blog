<?php

/*=============================================
Detalle de una entrada
=============================================*/

require_once __DIR__.'/app/config.php';
require_once __DIR__.'/app/helpers.php';
require_once __DIR__.'/app/models/Post.php';

$post = Post::find(isset($_GET['id']) ? $_GET['id'] : 0);

if(!$post){
	http_response_code(404);
	exit('Entrada no encontrada');
}

$pageTitle = $post['title'];

require __DIR__.'/views/header.php';
?>

<div class="container">

	<ol class="breadcrumb">
		<li><a href="index.php">Inicio</a></li>
		<li class="active"><?php echo e($post['title']) ?></li>
	</ol>

	<article>
		<h1><?php echo e($post['title']) ?></h1>
		<p class="text-muted">
			<i class="fa fa-user"></i> <?php echo e($post['author_name']) ?> —
			<i class="fa fa-calendar"></i> <?php echo format_date($post['created_at']) ?>
		</p>
		<hr>
		<div class="entrada-contenido">
			<?php echo nl2br(e($post['body'])) ?>
		</div>
	</article>

</div>

<?php require __DIR__.'/views/footer.php' ?>

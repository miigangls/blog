<?php

/*=============================================
Portada del blog: listado de entradas
=============================================*/

require_once __DIR__.'/app/config.php';
require_once __DIR__.'/app/helpers.php';
require_once __DIR__.'/app/models/Post.php';

$perPage = 5;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

$total = Post::count();
$pages = max(1, ceil($total / $perPage));

if($page > $pages){
	$page = $pages;
}

$posts = Post::page($page, $perPage);

$pageTitle = 'Inicio';

require __DIR__.'/views/header.php';
?>

<div class="container">

	<div class="page-header">
		<h1>Últimas entradas</h1>
	</div>

	<?php if(empty($posts)): ?>
		<p class="text-muted">Aún no hay entradas publicadas.</p>
	<?php endif ?>

	<?php foreach($posts as $post): ?>
		<article class="panel panel-default">
			<div class="panel-body">
				<h2>
					<a href="post.php?id=<?php echo $post['id'] ?>">
						<?php echo e($post['title']) ?>
					</a>
				</h2>
				<p class="text-muted small">
					<i class="fa fa-user"></i> <?php echo e($post['author_name']) ?> —
					<i class="fa fa-calendar"></i> <?php echo format_date($post['created_at']) ?>
				</p>
				<p><?php echo e(excerpt($post['body'], 220)) ?>...</p>
				<a href="post.php?id=<?php echo $post['id'] ?>" class="btn btn-primary btn-sm">
					Leer más <i class="fa fa-arrow-right"></i>
				</a>
			</div>
		</article>
	<?php endforeach ?>

	<?php if($pages > 1): ?>
		<nav>
			<ul class="pager">
				<li class="<?php echo $page <= 1 ? 'disabled' : '' ?>">
					<a href="index.php?page=<?php echo $page - 1 ?>">&larr; Anteriores</a>
				</li>
				<li class="text-muted">Página <?php echo $page ?> de <?php echo $pages ?></li>
				<li class="<?php echo $page >= $pages ? 'disabled' : '' ?>">
					<a href="index.php?page=<?php echo $page + 1 ?>">Siguientes &rarr;</a>
				</li>
			</ul>
		</nav>
	<?php endif ?>

</div>

<?php require __DIR__.'/views/footer.php' ?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo e($pageTitle) ?> | <?php echo APP_NAME ?></title>

	<!-- Bootstrap 3 -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav class="navbar navbar-inverse">
	<div class="container">
		<div class="navbar-header">
			<a class="navbar-brand" href="index.php"><i class="fa fa-pencil-square-o"></i> <?php echo APP_NAME ?></a>
		</div>
		<ul class="nav navbar-nav navbar-right">
			<li><a href="admin/"><i class="fa fa-lock"></i> Administrar</a></li>
		</ul>
	</div>
</nav>

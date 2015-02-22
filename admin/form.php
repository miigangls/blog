<?php
/* Formulario compartido de nueva/editar entrada.
   Espera la variable $post con id, title y body. */
$isEdit = $post['id'] !== '';
$formAction = $isEdit ? 'index.php?action=update&id='.$post['id'] : 'index.php?action=create';
?>

<div class="container">
	<div class="row">
		<div class="col-md-8 col-md-offset-2">

			<h2><?php echo $isEdit ? 'Editar entrada' : 'Nueva entrada' ?></h2>

			<form method="POST" action="<?php echo $formAction ?>">
				<div class="form-group">
					<label>Título *</label>
					<input type="text" class="form-control" name="title"
						   value="<?php echo e($post['title']) ?>" required>
				</div>
				<div class="form-group">
					<label>Contenido *</label>
					<textarea class="form-control" name="body" rows="12" required><?php echo e($post['body']) ?></textarea>
				</div>
				<button type="submit" class="btn btn-primary">
					<i class="fa fa-save"></i> Guardar
				</button>
				<a href="index.php" class="btn btn-default">Cancelar</a>
			</form>

		</div>
	</div>
</div>

	<div class="container__login">
		<div class="container__login-bg">
			<h3 class="form__login-title"><b>Iniciar Sesión</b></h3>
		
			<form class="form__login" action="" method="POST">
				<div class="form__login-box1">
					<label class="form__login-label">Correo</label>
					<input class="form__login-input" type="text" name="email" placeholder="Correo" value="">
					<div class="form__login-text">Nunca compartiremos tu correo con nadie.</div>
				</div>
				<div class="form__login-box2">
					<label class="form__login-label">Contraseña</label>
					<input class="form__login-input" type="password" name="password" placeholder="Contraseña">
				</div>

				<?php if (!empty($errors['empty_login'])): ?>
				<?php echo '<p class="form__login-error">' . $errors['empty_login'] . "</p>"; ?>
				<?php endif; ?>

				<?php if (!empty($errors['error_login'])): ?>
					<?php echo '<p class="form__login-error">' . $errors['error_login'] . "</p>"; ?>
							<?php endif; ?>

				<input class="form__login-btn" type="submit" name="btn-login" value="Iniciar">

				<p class="form__login-not_account">¿No tienes cuenta? <a href="index.php?logup='true'">Haz clic aqui</a></p>
			</form>
		</div>
	</div>


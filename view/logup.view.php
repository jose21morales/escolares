
	<div class="container__logup-backgroud">
		<div class="container__logup">

						<?php

						if (!empty($errors['msg'])) {
							echo "<p class='msg'>" . $errors['msg'] . "</p>";
						}

						?>
			<form class="form__logup" action="" method="POST">
				<h3 class="form__logup-title"><b>Registro</b></h3>
			
				<div class="content__info">
					<label class="form__logup-label">Nombre: *</label>
					<div class="content__info-input">
						<input type="text" name="name" placeholder="Escribe tu nombre..." value="">
						<?php

						if (!empty($errors['name'])) {
							echo "<p class='error'>" . $errors['name'] . "</p>";
						}

						?>
					</div>
				</div>

				<div class="content__info">
					<label class="form__logup-label">Apellido:</label>
					<div class="content__info-input">
						<input type="text" name="last_name" placeholder="Escribe tu apellido..." value="">
					</div>
				</div>

				<div class="content__info">
					<label class="form__logup-label">Telefono: *</label>
					<div class="content__info-input">
						<input type="text" name="phone" placeholder="Escribe tu telefono..." value="">
						<?php

						if (!empty($errors['phone'])) {
							echo "<p class='error'>" . $errors['phone'] . "</p>";
						}

						?>
					</div>
				</div>

				<div class="content__info">
					<label class="form__logup-label">Correo: *</label>
					<div class="content__info-input">
						<input type="text" name="mail" placeholder="Escribe tu correo..." value="">
						<?php

						if (!empty($errors['mail'])) {
							echo "<p class='error'>" . $errors['mail'] . "</p>";
						}

						if (!empty($errors['mail_invalid'])) {
							echo "<p class='error'>" . $errors['mail_invalid'] . "</p>";
						}

						if (!empty($errors['mail_exist'])) {
							echo "<p class='error'>" . $errors['mail_exist'] . "</p>";
						}

						?>
					</div>
				</div>

				<div class="content__info">
					<label class="form__logup-label">Contraseña: *</label>
					<div class="content__info-input">
						<input type="password" name="password" placeholder="Escribe tu contraseña...">
						<?php

						if (!empty($errors['password'])) {
							echo "<p class='error'>" . $errors['password'] . "</p>";
						}

						?>
					</div>
				</div>

				<div class="content__info">
					<label class="form__logup-label">Confirmar contraseña: *</label>
					<div class="content__info-input">
						<input type="password" name="password2" placeholder="Confirma tu contraseña...">
						<?php

						if (!empty($errors['password2'])) {
							echo "<p class='error'>" . $errors['password2'] . "</p>";
						}

						if (!empty($errors['password_characters'])) {
							echo "<p class='error'>" . $errors['password_characters'] . "</p>";
						}

						if (!empty($errors['password_confirm'])) {
							echo "<p class='error'>" . $errors['password_confirm'] . "</p>";
						}

						if (!empty($errors['password_uppercase'])) {
							echo "<p class='error'>" . $errors['password_uppercase'] . "</p>";
						}
						if (!empty($errors['password_lowercase'])) {
							echo "<p class='error'>" . $errors['password_lowercase'] . "</p>";
						}
						if (!empty($errors['password_number'])) {
							echo "<p class='error'>" . $errors['password_number'] . "</p>";
						}

						?>
					</div>
				</div>



				<input class="btn-primary" type="submit" name="btn-registro" value="Registrarse">
				<p class="register-p">¿Ya tienes una cuenta? <a href="index.php?login='true'">Haz clic aqui</a></p>
			</form>
		</div>
	</div>

<div id="login-form-wrapper">
    <form id="login-form" name="login-form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <div id="form-title">
            <h1>Prijavite se:</h1>
        </div>
        <div class="input-title">
            <label for="input-username">Korisničko ime:</label>
        </div>
        <div class="input-wrapper">
            <input type="text" name="username" id="input-username">
        </div>
        <div class="input-title">
            <label for="input-password">Lozinka:</label>
        </div>
        <div class="input-wrapper">
            <input type="password" name="password" id="input-password">
        </div>
        <div id="button-wrapper">
            <input type="submit" value="Prijavi se" name="login">
        </div>
		<br>
		<a href="#" id="forgot-pass-click">Zaboravili ste lozinku?</a>
		<div id="forgot-pass-info">
			<p>Javite se putem e-maila na <b>podrska@javnipoziv.com</b> ili putem telefona na broj <b>098 382 884.</b></p>
		</div>
    </form>
</div>

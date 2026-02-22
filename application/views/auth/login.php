<div class="login">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Авторизация</h2>
        <h3 class="text-center mb-4text-danger"><?php echo $this->session->flashdata('error');?></h3>
        <h3 class="text-center mb-4text-success"><?php echo $this->session->flashdata('reg');?></h3>
        <form action="auth/do_login" class="card p-4 mb-4" method="post">
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" class="form-control" required placeholder="Введите логин">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" minlength="8" class="form-control" required placeholder="Введите пароль">
            </div>
            <button type="submit" class="btn btn-primary">Войти</button>
        </form>
    </div>
</div>
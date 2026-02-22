<div class="reg">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Регистрация</h2>
        <h3 class="text-center mb-4 text-danger"><?php echo $this->session->flashdata('login');?></h3>
        <h3 class="text-center mb-4 text-danger"><?php echo $this->session->flashdata('error');?></h3>
        <form action="auth/do_register" class="card p-4 mb-4" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="last_name" class="form-label">Фамилия</label>
                <input type="text" name="last_name" class="form-control" required placeholder="Введите свою фамилию">
            </div>
            <div class="mb-3">
                <label for="first_name" class="form-label">Имя</label>
                <input type="text" name="first_name" class="form-control" required placeholder="Введите свое имя">
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Отчество</label>
                <input type="text" name="patronymic" class="form-control" required placeholder="Введите свое отчество">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" required placeholder="Введите E-mail">
            </div>
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" class="form-control" required placeholder="Придумайте логин">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required placeholder="Придумайте пароль">
            </div>
            <div class="mb-3">
                <label for="repass" class="form-label">Подтвердите пароль</label>
                <input type="password" name="repass" class="form-control" required placeholder="Введите еще раз пароль">
            </div>
            <div class="mb-3">
                <label for="education" class="form-label">Образование</label>
                <select name="education" class="form-select" required>
                    <option value="Общее основное образование">Общее основное образование</option>
                    <option value="Общее среднее образование">Общее среднее образование</option>
                    <option value="Среднее профессиональное образование">Среднее профессиональное образование</option>
                    <option value="Высшее образование">Высшее образование</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="educational_institution" class="form-label">Учебное заведение</label>
                <input type="text" name="educational_institution" class="form-control" required placeholder="Введите учебное заведение">
            </div>
            <div class="mb-3">
                <label for="id_region" class="form-label">Выберите регион</label>
                <select name="id_region" class="form-select" required>
                    <?php
                    foreach($regions as $row){
                        echo '<option value="'.$row['id_region'].'">'.$row['region_name'].'</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Загрузите фото</label>
                <input type="file" name="photo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="id_role" class="form-label">Выберите роль</label>
                <select name="id_role" class="form-select" required>
                    <option value="1">Участник</option>
                    <option value="4">Лидер команды</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Создать</button>
        </form>
    </div>
</div>
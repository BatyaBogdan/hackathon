<div class="dashboard">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Панель лидера команды</h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#create_team">+ Создать команду</button>
        <div class="modal fade" id="create_team" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Создание новой команды</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="leader/create_team" method="post">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Название команды</label>
                                <input type="text" name="team_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-primary">Создать</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <h5 class="mb-3">Мои команды:</h5>
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
            <?php
            if(empty($teams)){
                echo '<div class="col-12"><p class="text-muted">У вас пока нет команд</p></div>';
            } else {
                foreach($teams as $row){
                    echo '<div class="col">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Команда "'.$row['team_name'].'"</h5>
                                <p class="card-text">Участников: '.$row['members_count'].'</p>
                            </div>
                            <div class="card-footer">
                                <a href="leader/team/'.$row['id_team'].'" class="btn btn-primary btn-sm">Управлять</a>
                            </div>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
        
        <h5 class="mb-3">Активные мероприятия:</h5>
        <div class="row row-cols-1 row-cols-md-4 g-4">
            <?php
            if(empty($events)){
                echo '<div class="col-12"><p class="text-muted">Нет активных мероприятий</p></div>';
            } else {
                foreach($events as $row){
                    echo '<div class="col">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">'.$row['event_name'].'</h5>
                                <p class="card-text">Регистрация до: '.date('d.m.Y', strtotime($row['registration_deadline'])).'</p>
                                <p class="card-text"><small>'.mb_substr($row['description'], 0, 50).'...</small></p>
                            </div>
                            <div class="card-footer">
                                <a href="home/direction/'.$row['id_event'].'" class="btn btn-outline-primary btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
    </div>
</div>
<div class="dashboard">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Управление командой: <?php echo $team['team_name']; ?></h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Участники команды</h5>
                    </div>
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-md-2 g-3">
                            <?php
                            if(empty($members)){
                                echo '<div class="col-12"><p class="text-muted">Нет участников</p></div>';
                            } else {
                                foreach($members as $row){
                                    $leader = '';
                                    if($row['id_user'] == $team['id_leader']){
                                        $leader = ' <span class="badge bg-primary">Лидер</span>';
                                    }
                                    
                                    echo '<div class="col">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h6 class="card-title">'.$row['last_name'].' '.$row['first_name'].$leader.'</h6>
                                                <p class="card-text"><small>Принят: '.date('d.m.Y', strtotime($row['invited_at'])).'</small></p>
                                            </div>
                                        </div>
                                    </div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Пригласить участника</h5>
                    </div>
                    <div class="card-body">
                        <form action="leader/invite_member" method="post">
                            <input type="hidden" name="id_team" value="<?php echo $team['id_team']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Email участника</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success">Пригласить</button>
                        </form>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">Ожидающие приглашения</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($pending)) { ?>
                            <p class="text-muted">Нет ожидающих приглашений</p>
                        <?php } else { ?>
                            <table class="table table-sm">
                                <tr>
                                    <th>ФИО</th>
                                    <th>Email</th>
                                </tr>
                                <?php foreach($pending as $row) { ?>
                                    <tr>
                                        <td><?php echo $row['last_name'].' '.$row['first_name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                    </tr>
                                <?php } ?>
                            </table>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Доступные кейсы</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($cases)) { ?>
                            <p class="text-muted">Нет доступных кейсов</p>
                        <?php } else { ?>
                            <div class="row row-cols-1 g-3">
                                <?php foreach($cases as $row) { ?>
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo $row['case_name']; ?></h6>
                                                <p class="card-text"><small>Мероприятие: <?php echo $row['event_name']; ?></small></p>
                                                <p class="card-text"><small><?php echo mb_substr($row['description'], 0, 100); ?>...</small></p>
                                            </div>
                                            <div class="card-footer">
                                                <form action="leader/apply_case" method="post">
                                                    <input type="hidden" name="id_team" value="<?php echo $team['id_team']; ?>">
                                                    <input type="hidden" name="id_case" value="<?php echo $row['id_case']; ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm">Подать заявку</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Заявки на кейсы</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($applications)) { ?>
                            <p class="text-muted">Нет поданных заявок</p>
                        <?php } else { ?>
                            <div class="row row-cols-1 g-3">
                                <?php foreach($applications as $row) { 
                                    $status_class = '';
                                    if($row['status'] == 'Одобрено') $status_class = 'success';
                                    else if($row['status'] == 'Отклонено') $status_class = 'danger';
                                    else $status_class = 'warning';
                                ?>
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo $row['case_name']; ?></h6>
                                                <p class="card-text"><small>Мероприятие: <?php echo $row['event_name']; ?></small></p>
                                                <p class="card-text">
                                                    <span class="badge bg-<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                                                </p>
                                            </div>
                                            <?php if($row['status'] == 'Одобрено') { ?>
                                                <div class="card-footer">
                                                    <a href="leader/work/<?php echo $row['id_application']; ?>" class="btn btn-success btn-sm">Работать</a>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="leader/dashboard" class="btn btn-secondary">← Назад</a>
        </div>
    </div>
</div>
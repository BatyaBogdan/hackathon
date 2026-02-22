<div class="lk">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">ЛИЧНЫЙ КАБИНЕТ УЧАСТНИКА</h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h4 class="mb-0">ПРИГЛАШЕНИЯ В КОМАНДЫ</h4>
            </div>
            <div class="card-body">
                <?php if(empty($invitations)) { ?>
                    <p class="text-muted">Нет приглашений</p>
                <?php } else { ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Команда</th>
                            <th>Лидер</th>
                            <th>Email лидера</th>
                            <th>Дата приглашения</th>
                            <th>Действие</th>
                        </tr>
                        <?php foreach($invitations as $row) { ?>
                            <tr>
                                <td><?php echo $row['team_name']; ?></td>
                                <td><?php echo $row['leader_name'].' '.$row['leader_lastname']; ?></td>
                                <td><?php echo $row['leader_email']; ?></td>
                                <td><?php echo $row['invited_at']; ?></td>
                                <td>
                                    <a href="user/accept_invite/<?php echo $row['id_team']; ?>" class="btn btn-success btn-sm">Принять</a>
                                    <a href="user/reject_invite/<?php echo $row['id_team']; ?>" class="btn btn-danger btn-sm">Отклонить</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">МОИ КОМАНДЫ</h4>
            </div>
            <div class="card-body">
                <?php if(empty($my_teams)) { ?>
                    <p class="text-muted">Вы не состоите ни в одной команде</p>
                <?php } else { ?>
                    <div class="row">
                        <?php foreach($my_teams as $row) { ?>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $row['team_name']; ?></h5>
                                        <p class="card-text">
                                            <strong>Лидер:</strong> <?php echo $row['leader_name'].' '.$row['leader_lastname']; ?><br>
                                            <strong>Дата вступления:</strong> <?php echo $row['invited_at']; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">ЗАЯВКИ МОИХ КОМАНД</h4>
            </div>
            <div class="card-body">
                <?php if(empty($applications)) { ?>
                    <p class="text-muted">Нет заявок</p>
                <?php } else { ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Команда</th>
                            <th>Мероприятие</th>
                            <th>Кейс</th>
                            <th>Дата подачи</th>
                            <th>Статус</th>
                            <th>Действие</th>
                        </tr>
                        <?php foreach($applications as $row) { ?>
                            <tr>
                                <td><?php echo $row['team_name']; ?></td>
                                <td><?php echo $row['event_name']; ?></td>
                                <td><?php echo $row['case_name']; ?></td>
                                <td><?php echo $row['applied_at']; ?></td>
                                <td>
                                    <?php 
                                    if($row['status'] == 'Одобрено') {
                                        echo '<span class="badge bg-success">Одобрено</span>';
                                    } else if($row['status'] == 'Отклонено') {
                                        echo '<span class="badge bg-danger">Отклонено</span>';
                                    } else {
                                        echo '<span class="badge bg-warning">'.$row['status'].'</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'Одобрено') { ?>
                                        <a href="user/view_work/<?php echo $row['id_application']; ?>" class="btn btn-info btn-sm">Результаты</a>
                                    <?php } else { ?>
                                        <span class="text-muted">-</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
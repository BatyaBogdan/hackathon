<div class="view_application">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">ДЕТАЛИ ЗАЯВКИ №<?php echo $application['id_application']; ?></h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">ИНФОРМАЦИЯ О КОМАНДЕ</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Команда:</strong> <?php echo $application['team_name']; ?></p>
                        <p><strong>Лидер:</strong> <?php echo $application['leader_name'].' '.$application['leader_lastname']; ?></p>
                        <p><strong>Email лидера:</strong> <?php echo $application['leader_email']; ?></p>
                        
                        <h6 class="mt-3">Участники:</h6>
                        <ul>
                            <?php
                            if(empty($team_members)){
                                echo '<li>Нет участников</li>';
                            } else {
                                foreach($team_members as $member){
                                    echo '<li>'.$member['last_name'].' '.$member['first_name'].'</li>';
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">ИНФОРМАЦИЯ О ЗАЯВКЕ</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Мероприятие:</strong> <?php echo $application['event_name']; ?></p>
                        <p><strong>Кейс:</strong> <?php echo $application['case_name']; ?></p>
                        <p><strong>Дата подачи:</strong> <?php echo $application['applied_at']; ?></p>
                        <p><strong>Текущий статус:</strong> 
                            <span class="badge <?php 
                                if($application['status'] == 'Одобрено') echo 'bg-success';
                                else if($application['status'] == 'Отклонено') echo 'bg-danger';
                                else echo 'bg-warning';
                            ?>">
                                <?php echo $application['status']; ?>
                            </span>
                        </p>
                        
                        <?php if($application['task_file']) { ?>
                            <p><strong>Задание:</strong> <a href="<?php echo $application['task_file']; ?>" target="_blank">Скачать</a></p>
                        <?php } ?>
                        
                        <div class="mt-3">
                            <?php if($application['status'] == 'Ожидает рассмотрения') { ?>
                                <form action="admin/approve_application" method="post" style="display:inline-block">
                                    <input type="hidden" name="id_application" value="<?php echo $application['id_application']; ?>">
                                    <button type="submit" class="btn btn-success">ОДОБРИТЬ</button>
                                </form>
                                <form action="admin/reject_application" method="post" style="display:inline-block">
                                    <input type="hidden" name="id_application" value="<?php echo $application['id_application']; ?>">
                                    <button type="submit" class="btn btn-danger">ОТКЛОНИТЬ</button>
                                </form>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">РЕЗУЛЬТАТЫ РАБОТЫ</h5>
            </div>
            <div class="card-body">
                <?php if(empty($results)) { ?>
                    <p class="text-muted">Команда еще не загрузила результаты</p>
                <?php } else { ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Дата загрузки</th>
                            <th>Ссылка</th>
                            <th>Описание</th>
                        </tr>
                        <?php foreach($results as $row) { ?>
                            <tr>
                                <td><?php echo $row['uploaded_at']; ?></td>
                                <td>
                                    <?php if($row['result_link']) { ?>
                                        <a href="<?php echo $row['result_link']; ?>" target="_blank"><?php echo $row['result_link']; ?></a>
                                    <?php } else { ?>
                                        -
                                    <?php } ?>
                                </td>
                                <td><?php echo $row['description'] ?: '-'; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
        
        <div class="text-center">
            <a href="admin/applications" class="btn btn-primary">← Назад к заявкам</a>
        </div>
    </div>
</div>
<div class="view_work">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">РЕЗУЛЬТАТЫ РАБОТЫ</h2>
        
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">ИНФОРМАЦИЯ О ЗАЯВКЕ</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Команда:</strong> <?php echo $application['team_name']; ?></p>
                                <p><strong>Мероприятие:</strong> <?php echo $application['event_name']; ?></p>
                                <p><strong>Кейс:</strong> <?php echo $application['case_name']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Дата подачи:</strong> <?php echo $application['applied_at']; ?></p>
                                <p><strong>Статус:</strong> 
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">ЗАГРУЖЕННЫЕ РЕЗУЛЬТАТЫ</h4>
                    </div>
                    <div class="card-body">
                        <?php if(empty($results)) { ?>
                            <p class="text-muted">Результаты еще не загружены</p>
                        <?php } else { ?>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Дата</th>
                                    <th>Ссылка</th>
                                    <th>Описание</th>
                                </tr>
                                <?php foreach($results as $row) { ?>
                                    <tr>
                                        <td><?php echo $row['uploaded_at']; ?></td>
                                        <td>
                                            <?php if($row['result_link']) { ?>
                                                <a href="<?php echo $row['result_link']; ?>" target="_blank">Перейти</a>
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
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">ОЦЕНКИ ЭКСПЕРТОВ</h4>
                    </div>
                    <div class="card-body">
                        <?php if(empty($evaluations)) { ?>
                            <p class="text-muted">Оценок пока нет</p>
                        <?php } else { ?>
                            <?php 
                            $total = 0;
                            foreach($evaluations as $row) { 
                                $total += intval($row['scores']);
                            ?>
                                <div class="border-bottom mb-3 pb-2">
                                    <p><strong><?php echo $row['first_name'].' '.$row['last_name']; ?></strong></p>
                                    <p><strong>Оценка:</strong> <?php echo $row['scores']; ?>/10</p>
                                    <?php if($row['comment']) { ?>
                                        <p><strong>Комментарий:</strong> <?php echo $row['comment']; ?></p>
                                    <?php } ?>
                                    <small class="text-muted"><?php echo $row['evaluated_at']; ?></small>
                                </div>
                            <?php } ?>
                            
                            <div class="mt-3">
                                <strong>Средняя оценка:</strong> 
                                <?php echo round($total / count($evaluations), 1); ?>/10
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center">
            <a href="user/lk" class="btn btn-primary">← Назад в личный кабинет</a>
        </div>
    </div>
</div>
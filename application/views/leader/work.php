<div class="dashboard">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Работа над кейсом: <?php echo $application['case_name']; ?></h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Информация</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Мероприятие:</strong> <?php echo $application['event_name']; ?></p>
                        <p><strong>Команда:</strong> <?php echo $application['team_name']; ?></p>
                        <p><strong>Статус:</strong> <span class="badge bg-success"><?php echo $application['status']; ?></span></p>
                        <?php if($application['task_file']) { ?>
                            <p><a href="<?php echo $application['task_file']; ?>" class="btn btn-outline-primary btn-sm" target="_blank">Скачать задание</a></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Загрузить результат</h5>
                    </div>
                    <div class="card-body">
                        <form action="leader/upload_result" method="post">
                            <input type="hidden" name="id_application" value="<?php echo $application['id_application']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Ссылка на GitHub</label>
                                <input type="url" class="form-control" name="result_link" placeholder="https://github.com/..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Загрузить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Загруженные результаты</h5>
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
                                <td><?php echo date('d.m.Y H:i', strtotime($row['uploaded_at'])); ?></td>
                                <td><a href="<?php echo $row['result_link']; ?>" target="_blank"><?php echo $row['result_link']; ?></a></td>
                                <td><?php echo $row['description']; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Оценки экспертов</h5>
            </div>
            <div class="card-body">
                <?php if(empty($evaluations)) { ?>
                    <p class="text-muted">Оценок пока нет</p>
                <?php } else { ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Эксперт</th>
                            <th>Оценка</th>
                            <th>Комментарий</th>
                            <th>Дата</th>
                        </tr>
                        <?php foreach($evaluations as $row) { ?>
                            <tr>
                                <td><?php echo $row['last_name'].' '.$row['first_name']; ?></td>
                                <td><span class="badge bg-primary"><?php echo $row['scores']; ?>/10</span></td>
                                <td><?php echo $row['comment']; ?></td>
                                <td><?php echo date('d.m.Y H:i', strtotime($row['evaluated_at'])); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
        
        <div class="text-center">
            <a href="leader/team/<?php echo $application['id_team']; ?>" class="btn btn-secondary">← Назад к команде</a>
        </div>
    </div>
</div>
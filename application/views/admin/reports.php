<div class="reports">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">ОТЧЕТЫ И СТАТИСТИКА</h2>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Всего пользователей</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3><?php echo $total_teams; ?></h3>
                        <p>Всего команд</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3><?php echo $total_events; ?></h3>
                        <p>Всего мероприятий</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3><?php echo $total_applications; ?></h3>
                        <p>Всего заявок</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">СТАТИСТИКА ПО ЗАЯВКАМ</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td><strong>Одобрено:</strong></td>
                                <td><?php echo $approved_applications; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Отклонено:</strong></td>
                                <td><?php echo $rejected_applications; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Ожидает рассмотрения:</strong></td>
                                <td><?php echo $total_applications - $approved_applications - $rejected_applications; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">СТАТИСТИКА ПО МЕРОПРИЯТИЯМ</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Мероприятие</th>
                        <th>Заявок</th>
                        <th>Одобрено</th>
                        <th>Отклонено</th>
                        <th>Команд</th>
                    </tr>
                    <?php
                    if(empty($events_stats)){
                        echo '<tr><td colspan="5" class="text-center">Нет данных</td></tr>';
                    } else {
                        foreach($events_stats as $row){
                            echo '<tr>
                                <td>'.$row['event_name'].'</td>
                                <td>'.$row['total_applications'].'</td>
                                <td>'.$row['approved'].'</td>
                                <td>'.$row['rejected'].'</td>
                                <td>'.$row['teams_count'].'</td>
                            </tr>';
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0">СТАТИСТИКА ПО ЭКСПЕРТАМ</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Эксперт</th>
                        <th>Кейсов</th>
                        <th>Оценено</th>
                        <th>Средняя оценка</th>
                    </tr>
                    <?php
                    if(empty($experts_stats)){
                        echo '<tr><td colspan="4" class="text-center">Нет данных</td></tr>';
                    } else {
                        foreach($experts_stats as $row){
                            echo '<tr>
                                <td>'.$row['last_name'].' '.$row['first_name'].'</td>
                                <td>'.$row['cases_count'].'</td>
                                <td>'.$row['evaluations_count'].'</td>
                                <td>'.($row['average_score'] ? number_format($row['average_score'], 1) : '0').'</td>
                            </tr>';
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>
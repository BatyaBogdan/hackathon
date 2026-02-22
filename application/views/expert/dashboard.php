<div class="dashboard">
    <div class="container">
        <h2 class="text-center">Панель эксперта</h2>
        <h5>Заявки для оценки:</h5>
        <table class="table">
            <tr>
                <th>№</th>
                <th>Команда</th>
                <th>Кейс</th>
                <th>Мероприятие</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
            <?php
            foreach($applications as $row){
                if($row['status'] == 'Одобрено'){
                    if($row['is_evaluated']){
                        $status_badge = '<span class="badge bg-success">Оценено</span>';
                        $action = '<a href="expert/evaluate/'.$row['id_application'].'" class="btn btn-warning btn-sm">Изменить</a> <a href="expert/view_results/'.$row['id_application'].'" class="btn btn-info btn-sm">Просмотр</a>';
                    } else {
                        $status_badge = '<span class="badge bg-warning">Ожидает оценки</span>';
                        $action = '<a href="expert/evaluate/'.$row['id_application'].'" class="btn btn-primary btn-sm">Оценить</a>';
                    }
                }
                echo '<tr>
                <td>'.$row['id_application'].'</td>
                <td>'.$row['team_name'].'</td>
                <td>'.$row['case_name'].'</td>
                <td>'.$row['event_name'].'</td>
                <td>'.$status_badge.'</td>
                <td>'.$action.'</td>
                </tr>';
            }
            ?>
        </table>
        <h5>Мои кейсы:</h5>
        <div class="row row-cols-1 row-cols-md-4 g-4">
            <?php
            foreach($cases as $row){
                echo '<div class="col">
                <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">'.$row['event_name'].'</h5>
                    <p class="card-text">Мероприятие: '.$row['case_name'].'</p>
                    <p class="card-text">Даты: '.$row['start_date'].' — '.$row['start_date'].'</p>
                </div>
                </div>
                </div>';
            }
            ?>
        </div>
    </div>
</div>
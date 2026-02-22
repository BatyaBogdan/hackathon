<div class="view_results">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Результаты и оценки</h2>
        
        <?php
        echo '
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Информация о заявке</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Команда:</strong> '.$application['team_name'].'</p>
                        <p><strong>Лидер:</strong> '.$application['first_name'].' '.$application['last_name'].'</p>
                        <p><strong>Кейс:</strong> '.$application['case_name'].'</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Мероприятие:</strong> '.$application['event_name'].'</p>
                        <p><strong>Дата подачи:</strong> '.$application['applied_at'].'</p>';
                        
        if($application['task_file']){
            echo '<p><strong>Задание:</strong> <a href="'.$application['task_file'].'" target="_blank" class="btn btn-sm btn-outline-primary">Скачать</a></p>';
        }
        
        echo '
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Результаты работы команды</h4>
            </div>
            <div class="card-body">';
        
        if(empty($results)){
            echo '<p class="text-muted">Команда еще не загрузила результаты</p>';
        } else {
            echo '
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Дата загрузки</th>
                                <th>Ссылка</th>
                                <th>Описание</th>
                            </tr>
                        </thead>
                        <tbody>';
            
            foreach($results as $result){
                echo '
                            <tr>
                                <td>'.$result['uploaded_at'].'</td>
                                <td>'.($result['result_link'] ? '<a href="'.$result['result_link'].'" target="_blank">'.$result['result_link'].'</a>' : '-').'</td>
                                <td>'.($result['description'] ?: '-').'</td>
                            </tr>';
            }
            
            echo '
                        </tbody>
                    </table>
                </div>';
        }
        
        echo '
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Оценки экспертов</h4>
            </div>
            <div class="card-body">';
        
        if(empty($evaluations)){
            echo '<p class="text-muted">Пока нет оценок</p>';
        } else {
            $total = 0;
            $count = 0;
            
            echo '
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Эксперт</th>
                                <th>Оценка</th>
                                <th>Комментарий</th>
                                <th>Дата оценки</th>
                            </tr>
                        </thead>
                        <tbody>';
            
            foreach($evaluations as $eval){
                $total += intval($eval['scores']);
                $count++;
                echo '
                            <tr>
                                <td>'.$eval['first_name'].' '.$eval['last_name'].'</td>
                                <td class="text-center"><span class="badge bg-primary fs-6">'.$eval['scores'].'/10</span></td>
                                <td>'.($eval['comment'] ?: '-').'</td>
                                <td>'.$eval['evaluated_at'].'</td>
                            </tr>';
            }
            
            $average = round($total / $count, 1);
            
            echo '
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <th colspan="2" class="text-end">Средняя оценка:</th>
                                <th colspan="2"><span class="badge bg-success fs-6">'.$average.'/10</span></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>';
        }
        
        echo '
            </div>
        </div>
        
        <div class="text-center mt-4 mb-4">
            <a href="expert/dashboard" class="btn btn-primary">Назад к списку</a>';
        
        if($is_my_evaluation == true){
            echo ' <a href="expert/evaluate/'.$application['id_application'].'" class="btn btn-warning">Изменить мою оценку</a>';
        }
        
        echo '
        </div>';
        ?>
    </div>
</div>
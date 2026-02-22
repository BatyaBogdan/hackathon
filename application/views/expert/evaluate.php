<div class="evaluate">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">Оценка работы команды</h2>
        
        <?php
        echo '<div class="row">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header"><h4>Информация о заявке</h4></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Команда:</strong> '.$application['team_name'].'</p>
                                <p><strong>Лидер:</strong> '.$application['leader_name'].' '.$application['leader_lastname'].'</p>
                                <p><strong>Кейс:</strong> '.$application['case_name'].'</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Мероприятие:</strong> '.$application['event_name'].'</p>
                                <p><strong>Дата подачи:</strong> '.date('d.m.Y H:i', strtotime($application['applied_at'])).'</p>';
                                
        if($application['task_file']){
            echo '<p><strong>Задание:</strong> <a href="'.$application['task_file'].'" target="_blank">Скачать</a></p>';
        }
        
        echo '
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
        echo '
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header"><h4>Результаты работы команды</h4></div>
                    <div class="card-body">';
        
        if(empty($results)){
            echo '<p class="text-muted">Команда еще не загрузила результаты</p>';
        } else {
            echo '
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Дата загрузки</th>
                                        <th>Ссылка на GitHub</th>
                                        <th>Описание</th>
                                    </tr>
                                </thead>
                                <tbody>';
            
            foreach($results as $result){
                echo '
                                    <tr>
                                        <td>'.date('d.m.Y H:i', strtotime($result['uploaded_at'])).'</td>
                                        <td>'.($result['result_link'] ? '<a href="'.$result['result_link'].'" target="_blank">Перейти</a>' : '-').'</td>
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
            </div>';
        echo '
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header"><h4>Форма оценки</h4></div>
                    <div class="card-body">
                        <form action="expert/save_evaluation" method="post">
                            <input type="hidden" name="id_application" value="'.$application['id_application'].'">
                            
                            <div class="mb-3">
                                <label class="form-label"><strong>Оценка</strong></label>
                                <input type="number" name="scores" class="form-control" min="0" max="10" value="'.($previous_evaluation['scores'] ?? '').'" required>
                                <small class="text-muted">Оцените работу от 0 до 10</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><strong>Комментарий</strong></label>
                                <textarea name="comment" class="form-control" rows="5">'.($previous_evaluation['comment'] ?? '').'</textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Сохранить оценку</button>
                            <a href="expert/dashboard" class="btn btn-secondary">Отмена</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>';
        ?>
    </div>
</div>
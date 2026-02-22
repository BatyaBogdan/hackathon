<div class="direction">
    <div class="container">
        <h2 class="text-center mb-4 mt-4"><?php echo $event['event_name']; ?></h2>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Описание</h4>
            </div>
            <div class="card-body">
                <p><?php echo nl2br($event['description']); ?></p>
                <p><strong>Даты проведения:</strong> <?php echo $event['start_date']; ?> - <?php echo $event['end_date']; ?></p>
                <p><strong>Регистрация до:</strong> <?php echo $event['registration_deadline']; ?></p>
                <p><strong>Статус:</strong> <span class="badge bg-success"><?php echo $event['status']; ?></span></p>
            </div>
        </div>
        
        <h3 class="mb-3">Кейсы направления</h3>
        
        <div class="row">
            <?php
            if(empty($cases)){
                echo '<div class="col-12"><p class="text-muted">Нет доступных кейсов</p></div>';
            } else {
                foreach($cases as $row){
                    echo '<div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">'.$row['case_name'].'</h5>
                            </div>
                            <div class="card-body">
                                <p>'.$row['description'].'</p>
                                <p><strong>Критерии:</strong> '.nl2br($row['criteria']).'</p>';
                                
                    if($row['task_file']){
                        echo '<p><a href="'.$row['task_file'].'" class="btn btn-sm btn-outline-primary" target="_blank">Скачать задание</a></p>';
                    }
                    
                    echo '          </div>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="home/directions" class="btn btn-secondary">← Назад к направлениям</a>
        </div>
    </div>
</div>
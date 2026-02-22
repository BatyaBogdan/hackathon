<div class="directions">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">НАПРАВЛЕНИЯ ХАКАТОНА</h2>
        
        <div class="row">
            <?php
            if(empty($events)){
                echo '<div class="col-12"><p class="text-center text-muted">Нет доступных направлений</p></div>';
            } else {
                foreach($events as $row){
                    echo '<div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">'.$row['event_name'].'</h5>
                                <p class="card-text">'.$row['description'].'</p>
                                <p><strong>Даты:</strong> '.$row['start_date'].' - '.$row['end_date'].'</p>
                                <p><strong>Регистрация до:</strong> '.$row['registration_deadline'].'</p>
                                <p><span class="badge bg-success">'.$row['status'].'</span></p>
                            </div>
                            <div class="card-footer">
                                <a href="home/direction/'.$row['id_event'].'" class="btn btn-primary">Подробнее</a>
                            </div>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
    </div>
</div>
<div class="events">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">УПРАВЛЕНИЕ МЕРОПРИЯТИЯМИ</h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <a href="admin/create_event" class="btn btn-primary">+ Создать мероприятие</a>
            </div>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Даты</th>
                <th>Регистрация до</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
            <?php
            if(empty($events)){
                echo '<tr><td colspan="6" class="text-center">Нет мероприятий</td></tr>';
            }
            else {
                foreach($events as $row){
                    echo '<tr>
                        <td>'.$row['id_event'].'</td>
                        <td>'.$row['event_name'].'</td>
                        <td>'.$row['start_date'].' - '.$row['end_date'].'</td>
                        <td>'.$row['registration_deadline'].'</td>
                        <td>'.$row['status'].'</td>
                        <td>
                            <a href="admin/cases/'.$row['id_event'].'" class="btn btn-info btn-sm">Кейсы</a>
                            <a href="admin/edit_event/'.$row['id_event'].'" class="btn btn-warning btn-sm">Изменить</a>
                            <a href="admin/delete_event/'.$row['id_event'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Удалить мероприятие?\')">Удалить</a>
                        </td>
                    </tr>';
                }
            }
            ?>
        </table>
    </div>
</div>
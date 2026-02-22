<div class="cases">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">КЕЙСЫ МЕРОПРИЯТИЯ: <?php echo $event['event_name']; ?></h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <a href="admin/create_case/<?php echo $event['id_event']; ?>" class="btn btn-primary">+ Добавить кейс</a>
                <a href="admin/events" class="btn btn-secondary">← Назад к мероприятиям</a>
            </div>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Критерии</th>
                <th>Заявок</th>
                <th>Действие</th>
            </tr>
            <?php
            if(empty($cases)){
                echo '<tr><td colspan="6" class="text-center">Нет кейсов</td></tr>';
            } else {
                foreach($cases as $row){
                    $short_desc = mb_substr($row['description'], 0, 50);
                    if(mb_strlen($row['description']) > 50){
                        $short_desc .= '...';
                    }
                    
                    echo '<tr>
                        <td>'.$row['id_case'].'</td>
                        <td>'.$row['case_name'].'</td>
                        <td>'.$short_desc.'</td>
                        <td>'.$row['criteria'].'</td>
                        <td>'.$row['total_applications'].'</td>
                        <td>
                            <a href="admin/assign_experts/'.$row['id_case'].'" class="btn btn-info btn-sm">Назначить экспертов</a>
                            <a href="admin/edit_case/'.$row['id_case'].'" class="btn btn-warning btn-sm">Изменить</a>
                            <a href="admin/delete_case/'.$row['id_case'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Удалить кейс?\')">Удалить</a>
                        </td>
                    </tr>';
                }
            }
            ?>
        </table>
    </div>
</div>
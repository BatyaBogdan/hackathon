<div class="panel">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">ПАНЕЛЬ АДМИНИСТРАТОРА</h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        
        <h4>ВСЕ ЗАЯВКИ</h4>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Команда</th>
                <th>Кейс</th>
                <th>Мероприятие</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
            <?php
            if(empty($applications)){
                echo '<tr><td colspan="7" class="text-center">Нет заявок</td></tr>';
            }
            else {
                foreach($applications as $row){
                    if($row['status'] == 'Ожидает рассмотрения'){
                        $action = '<a href="admin/view_application/'.$row['id_application'].'" class="btn btn-warning btn-sm">Рассмотреть</a>';
                    } else {
                        $action = '<a href="admin/view_application/'.$row['id_application'].'" class="btn btn-info btn-sm">Просмотр</a>';
                    }
                    
                    echo '<tr>
                        <td>'.$row['id_application'].'</td>
                        <td>'.$row['team_name'].'</td>
                        <td>'.$row['case_name'].'</td>
                        <td>'.$row['event_name'].'</td>
                        <td>'.$row['applied_at'].'</td>
                        <td>'.$row['status'].'</td>
                        <td>'.$action.'</td>
                    </tr>';
                }
            }
            ?>
        </table>
    </div>
</div>
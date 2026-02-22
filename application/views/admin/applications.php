<div class="applications">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">УПРАВЛЕНИЕ ЗАЯВКАМИ</h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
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
            } else {
                foreach($applications as $row){
                    $action = '<a href="admin/view_application/'.$row['id_application'].'" class="btn btn-info btn-sm">Просмотр</a>';
                    
                    if($row['status'] == 'Ожидает рассмотрения'){
                        $action .= ' 
                        <form action="admin/approve_application" method="post" style="display:inline-block">
                            <input type="hidden" name="id_application" value="'.$row['id_application'].'">
                            <button type="submit" class="btn btn-success btn-sm">✓</button>
                        </form>
                        <form action="admin/reject_application" method="post" style="display:inline-block">
                            <input type="hidden" name="id_application" value="'.$row['id_application'].'">
                            <button type="submit" class="btn btn-danger btn-sm">✗</button>
                        </form>';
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
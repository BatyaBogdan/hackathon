<div class="assign_experts">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">НАЗНАЧЕНИЕ ЭКСПЕРТОВ НА КЕЙС: <?php echo $case['case_name']; ?></h2>
        
        <?php if($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        
        <?php if($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">ДОСТУПНЫЕ ПОЛЬЗОВАТЕЛИ</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <th>ФИО</th>
                                <th>Роль</th>
                                <th>Email</th>
                                <th>Действие</th>
                            </tr>
                            <?php
                            if(empty($available_users)){
                                echo '<tr><td colspan="5" class="text-center">Нет доступных пользователей</td></tr>';
                            } else {
                                foreach($available_users as $row){
                                    $role_name = ($row['id_role'] == 1) ? 'Участник' : 'Эксперт';
                                    
                                    echo '<tr>
                                        <td>'.$row['id_user'].'</td>
                                        <td>'.$row['last_name'].' '.$row['first_name'].'</td>
                                        <td>'.$role_name.'</td>
                                        <td>'.$row['email'].'</td>
                                        <td>
                                            <form action="admin/add_expert_to_case" method="post">
                                                <input type="hidden" name="id_case" value="'.$case['id_case'].'">
                                                <input type="hidden" name="id_user" value="'.$row['id_user'].'">
                                                <button type="submit" class="btn btn-success btn-sm">Назначить</button>
                                            </form>
                                        </td>
                                    </tr>';
                                }
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">ТЕКУЩИЕ ЭКСПЕРТЫ НА КЕЙСЕ</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <th>ФИО</th>
                                <th>Email</th>
                                <th>Оценок</th>
                                <th>Действие</th>
                            </tr>
                            <?php
                            if(empty($current_experts)){
                                echo '<tr><td colspan="5" class="text-center">Нет назначенных экспертов</td></tr>';
                            } else {
                                foreach($current_experts as $row){
                                    echo '<tr>
                                        <td>'.$row['id_user'].'</td>
                                        <td>'.$row['last_name'].' '.$row['first_name'].'</td>
                                        <td>'.$row['email'].'</td>
                                        <td>'.$row['evaluations_count'].'</td>
                                        <td>
                                            <form action="admin/remove_expert_from_case" method="post">
                                                <input type="hidden" name="id_case" value="'.$case['id_case'].'">
                                                <input type="hidden" name="id_user" value="'.$row['id_user'].'">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Удалить эксперта?\')">Удалить</button>
                                            </form>
                                        </td>
                                    </tr>';
                                }
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center">
            <a href="admin/cases/<?php echo $case['id_event']; ?>" class="btn btn-secondary">← Назад к кейсам</a>
        </div>
    </div>
</div>
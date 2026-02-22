<div class="edit_event">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">РЕДАКТИРОВАНИЕ МЕРОПРИЯТИЯ</h2>
        
        <form action="admin/edit_event/<?php echo $event['id_event']; ?>" method="post" class="card p-4">
            <div class="mb-3">
                <label class="form-label">Название мероприятия</label>
                <input type="text" name="event_name" class="form-control" value="<?php echo $event['event_name']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo $event['description']; ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата окончания регистрации</label>
                    <input type="date" name="registration_deadline" class="form-control" value="<?php echo $event['registration_deadline']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата начала</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $event['start_date']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата окончания</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $event['end_date']; ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-select" required>
                    <option value="Регистрация" <?php if($event['status'] == 'Регистрация') echo 'selected'; ?>>Регистрация</option>
                    <option value="Активно" <?php if($event['status'] == 'Активно') echo 'selected'; ?>>Активно</option>
                    <option value="Завершено" <?php if($event['status'] == 'Завершено') echo 'selected'; ?>>Завершено</option>
                </select>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="admin/events" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
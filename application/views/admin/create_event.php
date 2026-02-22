<div class="create_event">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">СОЗДАНИЕ МЕРОПРИЯТИЯ</h2>
        
        <form action="admin/create_event" method="post" class="card p-4">
            <div class="mb-3">
                <label class="form-label">Название мероприятия</label>
                <input type="text" name="event_name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата окончания регистрации</label>
                    <input type="date" name="registration_deadline" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата начала</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Дата окончания</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-select" required>
                    <option value="Регистрация">Регистрация</option>
                    <option value="Активно">Активно</option>
                    <option value="Завершено">Завершено</option>
                </select>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Создать</button>
                <a href="admin/events" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
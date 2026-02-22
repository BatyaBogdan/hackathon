<div class="create_case">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">СОЗДАНИЕ КЕЙСА</h2>
        
        <form action="admin/create_case/<?php echo $id_event; ?>" method="post" enctype="multipart/form-data" class="card p-4">
            <div class="mb-3">
                <label class="form-label">Название кейса</label>
                <input type="text" name="case_name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Критерии оценки (каждый с новой строки)</label>
                <textarea name="criteria" class="form-control" rows="5" placeholder="Функциональность
Дизайн и UX
Качество кода
Инновационность" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Файл с заданием (необязательно)</label>
                <input type="file" name="task_file" class="form-control">
                <small class="text-muted">Допустимые форматы: doc, docx, pdf, txt (до 5MB)</small>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Создать</button>
                <a href="admin/cases/<?php echo $id_event; ?>" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
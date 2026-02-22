<div class="edit_case">
    <div class="container">
        <h2 class="text-center mb-4 mt-4">РЕДАКТИРОВАНИЕ КЕЙСА</h2>
        
        <form action="admin/edit_case/<?php echo $case['id_case']; ?>" method="post" enctype="multipart/form-data" class="card p-4">
            <div class="mb-3">
                <label class="form-label">Название кейса</label>
                <input type="text" name="case_name" class="form-control" value="<?php echo $case['case_name']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo $case['description']; ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Критерии оценки</label>
                <textarea name="criteria" class="form-control" rows="5" required><?php echo $case['criteria']; ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Файл</label>
                <p><a href="<?php echo $case['task_file']; ?>" class="btn btn-primary" target="_blank">Скачать файл</a></p>
                
                <label class="form-label">Загрузить новый файл (оставьте пустым, чтобы не менять)</label>
                <input type="file" name="task_file" class="form-control">
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="admin/cases/<?php echo $case['id_event']; ?>" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
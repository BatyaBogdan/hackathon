                    <div class="modal fade text-start" id="create_team" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h1 class="modal-title fs-5 text-center" id="exampleModalLabel">Создание новой команды</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <form action="leader/create_team" method="post">
                              <div class="mb-3">
                                <label for="team_name" class="form-label">Название команды</label>
                                <input type="text" class="form-control" name="team_name" placeholder="Например: Half-cyborg Makar" required>
                              </div>
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-dark">Создать команду</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                          </div>
                          </form>
                        </div>
                      </div>
                    </div>
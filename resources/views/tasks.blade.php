<!DOCTYPE html>
<html>
    <head>
        <title>Task Manager</title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.2.0/dist/web/pusher.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="{{ asset('css/tasks.css') }}" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Task Manager</a>
                <div class="d-flex">
                    <span class="me-3 align-self-center">Hoşgeldiniz, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Çıkış Yap</button>
                    </form>
                </div>
            </div>
        </nav>
        <div class="container">
            <!-- Görev Ekle -->
             <div class="card mb-4 shadow-sm p-3">
                <div class="input-group">
                    <input type="text" id = "title" placeholder="Görev Başlığı" class="form-control">
                    <input type="text" id = "description" placeholder="Görev Açıklaması" class="form-control">
                    <button onclick="addTask()" class="btn btn-primary">Görev Ekle</button>
                </div>
            </div>
            <h2>Görevler</h2>
            <div class="modal fade" id="editModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content p-3">
                        <h5>Görevi Güncelle</h5>
                        <input type="hidden" id="edit-id">
                        <input type="text" id="edit-title" placeholder="Yeni Başlık">
                        <input type="text" id="edit-description" placeholder="Yeni Açıklama">
                        <button onclick="updateTask()">Güncelle</button>
                    </div>
                </div>
            </div>
            <ul id = "task-list"></ul>
           <div id="pagination" class="mt-3"></div>
            <div class="position-fixed bottom-0 end-0 p-3">
                <div id="liveToast" class="toast">
                    <div class="toast-body" id="toastMessage">
                    </div>
                </div>
            </div>
            <script>
                function loadTasks(page=1){

                    $.ajax({
                        url: "http://127.0.0.1:8000/api/tasks?page="+page,
                        type: "GET",
                        success: function(response){

                            console.log("DATA:", response.data);

                            let tasks = response.data;

                            $('#task-list').empty();

                            tasks.forEach(function(task){
                                $('#task-list').append(`
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <input type="checkbox" ${task.completed ? 'checked' : ''} 
                                            onchange="toggleComplete(${task.id}, this.checked)">
                                            
                                            <strong class="${task.completed ? 'text-decoration-line-through text-muted' : ''}">
                                                ${task.title}
                                            </strong>

                                            <small>${task.description ?? ''}</small>
                                        </div>

                                        <div>
                                            <button class="btn btn-warning btn-sm" onclick="openEditModal(${task.id}, '${task.title}', '${task.description ?? ''}')">Düzenle</button>
                                            <button class="btn btn-danger btn-sm" onclick="deleteTask(${task.id})">Sil</button>
                                        </div>
                                    </li>
                                `);
                            });

                            renderPagination(response);
                        },
                        error: function(err){
                            console.log("ERROR:", err);
                        }
                    });
                }

                function addTask(){
                    let title = $('#title').val();
                    let description = $('#description').val();
                    $.ajax({
                        url: "http://127.0.0.1:8000/api/tasks",
                        type:"POST",
                        data: {
                            title: title,
                            description: description,
                        },
                        success: function(response){
                            showToast("Görev Eklendi");
                            loadTasks();
                        },
                    });
                }
                function deleteTask(id){
                    $.ajax({
                        url: `http://127.0.0.1:8000/api/tasks/${id}`,
                        type: "DELETE",
                        success: function(response){
                            showToast("Görev Silindi");
                            loadTasks();
                        },
                    },)
                }
                function openEditModal(id, title, description){
                    $('#edit-id').val(id);
                    $('#edit-title').val(title);
                    $('#edit-description').val(description);     
                    $('#editModal').modal('show');          
                }
                function updateTask(){
                    let id = $('#edit-id').val();
                    $.ajax({
                        url: `http://127.0.0.1:8000/api/tasks/${id}`,
                        type: "PUT",
                        data: {
                            title: $('#edit-title').val(),
                            description: $('#edit-description').val()
                        },
                        success: function(response){
                            showToast("Görev Güncellendi");
                            $('#editModal').modal('hide');
                            loadTasks();
                        }
                    })
                }
                function toggleComplete(id, completed){
                    $.ajax({
                        url: `http://127.0.0.1:8000/api/tasks/${id}`,
                        type: "PUT",
                        data: {
                            completed: completed ? 1 : 0
                        },
                        success: function(){
                            loadTasks();
                        }
                    })
                }
                function showToast(message){
                    $('#toastMessage').text(message);
                    let toast = new bootstrap.Toast(document.getElementById('liveToast'));
                    toast.show();
                }
                $(document).ready(function(){
                    loadTasks();
                    window.Echo = new Echo({
                        broadcaster: 'reverb',
                        host: window.location.hostname + ':6001'
                    });
                    Echo.channel('tasks')
                    .listen('TaskCreated', (e)=>{
                        console.log("TaskCreated:", e);
                        loadTasks();
                        showToast("Yeni Görev Eklendi:"+ e.task.title)
                    })
                });
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                    }
                });
                function renderPagination(response){
                    let pagination = '';
                    for(let i=1; i<=response.meta.last_page; i++){
                        pagination += `<button class="btn btn-sm btn-primary m-1" onclick="loadTasks(${i})">${i}</button>`;
                    }
                    $('#pagination').html(pagination);
                }
            </script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        </div>
    </body>
</html>
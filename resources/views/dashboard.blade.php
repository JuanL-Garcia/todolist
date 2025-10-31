<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mi Lista de Tareas</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="header">
        <h1>Bienvenido, {{ Auth::user()->name }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    </div>

    <div class="content">
        <div class="container">
            <div class="newTask">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEditTask">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-plus-fill" viewBox="0 0 16 16">
                        <path d="M12 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M8.5 6v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 1 0"/>
                    </svg>
                    Crear Tarea
                </a>
            </div>
        </div>
        <div class="container">
            <!-- Columna Nuevas Tareas -->
            <div class="column">
                <h2>Nuevas Tareas</h2>
                @foreach ($newTasks as $task)
                <div class="card w-75 mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{$task->title}}</h5>
                        <p class="card-text">
                            {{$task->description}}                          
                        </p>
                        <span class="dueDate">
                            <span class="strong">Vence: </span>{{$task->due_date}}
                        </span>
                        
                        <a href="#" class="btn btn-primary" onclick="editTask({{ json_encode($task) }})">Editar</a>
                        <a href="#" class="btn btn-danger" onclick="deleteTask({{ json_encode($task) }})">Eliminar</a>
                    </div>
                </div>
                @endforeach
                @if ($newTasks->isEmpty())
                    <p>No hay tareas nuevas.</p>
                @endif
                
                
            </div>

            <!-- Columna En Progreso -->
            <div class="column">
                <h2>En Progreso</h2>
                @foreach ($inProgressTasks as $task)
                <div class="card w-75 mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{$task->title}}</h5>
                        <p class="card-text">
                            {{$task->description}}                          
                        </p>
                        <span class="dueDate">
                            <span class="strong">Vence: </span>{{$task->due_date}}
                        </span>
                        
                        <a href="#" class="btn btn-primary" onclick="editTask({{ json_encode($task) }})">Editar</a>
                        <a href="#" class="btn btn-danger" onclick="deleteTask({{ json_encode($task) }})">Eliminar</a>
                    </div>
                </div>
                @endforeach
                @if (count($inProgressTasks) === 0)
                    <p>No hay tareas en progreso.</p>
                @endif
            </div>

            <!-- Columna Completadas -->
            <div class="column">
                <h2>Completadas</h2>
                @foreach ($completedTasks as $task)
                <div class="card w-75 mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{$task->title}}</h5>
                        <p class="card-text">
                            {{$task->description}}                          
                        </p>
                        <span class="dueDate">
                            <span class="strong">Vence: </span>{{$task->due_date}}
                        </span>
                        
                        <a href="#" class="btn btn-primary" onclick="editTask({{ json_encode($task) }})">Editar</a>
                        <a href="#" class="btn btn-danger" onclick="deleteTask({{ json_encode($task) }})">Eliminar</a>
                    </div>
                </div>
                @endforeach
                @if (count($completedTasks) === 0)
                    <p>No hay tareas completadas.</p>
                @endif
            </div>
        </div>
        
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="createEditTask" tabindex="-1" aria-labelledby="createTask" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createEditTaskLabel">Crear Tarea</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createTaskForm">
                        @csrf 
                        <input type="hidden" id="taskId" name="taskId" value="">
                        <div class="mb-3">
                            <label for="title" class="form-label">Título</label>
                            <input type="text" class="form-control" id="title" name="title" value="" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea id="description" class="form-control" name="description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="dueDate" class="form-label">Fecha vencimiento</label>
                            <input type="date" class="form-control" id="dueDate" name="dueDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select id="status" class="form-control" name="status">
                                <option value="0">No Iniciado</option>
                                <option value="1">En Progreso</option>
                                <option value="2">Completado</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveBtn">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert eliminar tarea -->
    <div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="deleteTaskModalLabel">Eliminar Tarea</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Esta a Punto de eliminar una tarea, ¿Esta seguro de continuar?
                <form id="deleteTaskForm">
                        @csrf 
                        <input type="hidden" id="taskToDeleteId" name="taskToDeleteId" value="">
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="deleteTaskBtn">Eliminar Tarea</button>
            </div>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
            <strong class="me-auto">Notificacion</strong>
            <small>Ahora</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <p id="toastMessage"></p>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/functions.js') }}"></script>

</body>
</html>

const toastTrigger = document.getElementById('deleteTaskBtn');
const toastLiveExample = document.getElementById('liveToast');

if (toastTrigger) {
    const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample);
    toastTrigger.addEventListener('click', () => {
        toastBootstrap.show();
    })
}


// envio del formulario para guardar / actualizar informacion
document.getElementById('saveBtn').addEventListener('click', function() {
    const formData = new FormData(document.getElementById('createTaskForm'));

    // Determinar si se está creando o editando
    const taskId = document.getElementById('taskId').value;
    const url = taskId ? `/tasks/${taskId}` : '/tasks'; // Cambia la URL según tu ruta
            
    fetch(url, {
        method: 'POST', // Usa PUT para editar, POST para crear
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value // Agregar el token CSRF
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resetValues();// vacia la pantalla modal
            location.reload(); // Recargar la página para ver los cambios
        } else {
            
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
});

document.getElementById('deleteTaskBtn').addEventListener('click', function() {
    const formData = new FormData(document.getElementById('deleteTaskForm'));

    // Determinar si se está creando o editando
    const taskId = document.getElementById('taskToDeleteId').value;
    const url = `/tasks/${taskId}/destroy`; // Cambia la URL según tu ruta
            
    fetch(url, {
        method: 'POST', // Usa POST para eliminar la tarea
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value // Agregar el token CSRF
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('toastMessage').textContent = data.message;
                    
            setTimeout(function (){
                location.reload();
            }, 1000);
                    
            } else {
                alert('Error: ' + data.message);
            }
        })
    .catch(error => console.error('Error:', error));
});
        
// Función para llenar el formulario al editar
function editTask(task) {
    document.getElementById('taskId').value = task.id;
    document.getElementById('title').value = task.title;
    document.getElementById('description').value = task.description;
    document.getElementById('dueDate').value = task.due_date.split('T')[0]; // Formato correcto para el input de fecha
    document.getElementById('status').value = task.completed.toString(); // Establecer el estado
    document.getElementById('createEditTaskLabel').innerText = 'Editar Tarea';
    // Mostrar el modal
    var myModal = new bootstrap.Modal(document.getElementById('createEditTask'));
    myModal.show();
}

function deleteTask(task){
    document.getElementById('taskToDeleteId').value = task.id;
    var myModal = new bootstrap.Modal(document.getElementById('deleteTaskModal'));
    myModal.show();
}

function resetValues(){
    const txtTitle = document.getElementById('title');
    txtTitle.value = '';
    const txtDesc = document.getElementById('description');
    txtDesc.value = '';
    const dueDate = document.getElementById('dueDate');
    dueDate.value = '';
    const selectStatus = document.getElementById('status');
    selectStatus.value = '0';
}
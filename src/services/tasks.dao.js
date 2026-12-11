export async function getTasks(proyectId) {
    const response = await fetch(
        '/api/task.php/?action=list&proyect=' + proyectId,
        {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        }
    )


    const json = await response.json()
    if (!json.ok)
        return 'Error: No se ha podido listar los las tareas del proyecto'

    return json.tasks ?? []
}


export async function updateTypeTask(taskId, type) {
    const response = await fetch(`/api/task.php/`,
        {
            method: 'POST',
            credentials: 'same-origin',
            headers:  { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
             },
            body: JSON.stringify({
                action: 'update-type',
                task: taskId,
                type: type
            })
        })
    
    const json = await response.json()
    if (!json.ok) {
        throw new Error(json.error || `HTTP ${response.status} al actualizar tarea`);
    }

}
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
    const params = new URLSearchParams({
        action: 'update-type',
        task: taskId,
        type: type
    })
    console.log(`/api/task.php/?${params}`)
    const data = await fetch(`/api/task.php/?${params}`,
        {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        })
        .catch((ex) => console.error(`Error: ${ex}`))
    console.log('fin:' + data)
}
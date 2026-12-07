export async function getTasks(proyectId) {
    const response = await fetch(
        '/api/task.php/?proyect=' + proyectId,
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
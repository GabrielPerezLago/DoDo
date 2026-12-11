
export async function getProyectos(){
    const response = await fetch('/api/proyectos.php/?action=list', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json'
        },
    })

    const json = await response.json()

    if (!response.ok)
        return 'Error: No se ha podido listar los proyectos'

    console.log(json)
    return  json.data ?? [];

}

export async function shareProyecto(proyectId, userEmial) {
    const resp = await fetch(
        `/api/proyectos.php/?action=share&proyect=${proyectId}&colab=${userEmial}`
    )
    
}

export async function getProyectos(){
    const response = await fetch('/api/proyectos.php', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json'
        },
    })

    const json = await response.json()

    if (!response.ok)
        return 'Error: No se ha podido cargar los proyectos'

    console.log(json)
    return  json.data ?? [];

}
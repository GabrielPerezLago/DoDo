

export const kanvanColumn = (types, tasksArray, author= null) => {
    // Contenedor Principl
    const container = document.createElement('article')
    container.className = 'row justify-content-center gap-5 p-3'
    let children = []
    types.forEach(type => {

        const sectionTable = document.createElement('section')
        sectionTable.className =  `col-md-12 col-lg-2  border border-${type} rounded p-2`

        const title = document.createElement('h4')
        title.textContent = calcTitleOrId(type)
        title.classList.add('text-center')

        const table = document.createElement('article')
        table.id = calcTitleOrId(type, "id")
        table.dataset.valid = 'true'
        table.dataset.type = type
        table.classList.add('k-table','flex-center', 'flex-column', 'border', 'border-' +type,'rounded', 'p-4', 'gap-3')
        table.appendChild(createTask(type))

        tasksArray.forEach(task => {
            if (task.type !== calcTypeTaskByTypeKanvan(type)) return
            table.appendChild(createTask(type, task, author))
        })

        const elems = [title,table]
        elems.forEach(elem => sectionTable.appendChild(elem))
        children.push(sectionTable)
    })
    children.forEach(child => container.appendChild(child))
    return container

}


function createTask(type, task = null, author = null) {
    const btn = document.createElement('button')

    btn.className = `btn w-100 flex-center py-2`


    if (task === null) {
        btn.innerHTML = addIcon
        btn.classList.add(`btn-outline-${type}`)
        btn.draggable = false
        return btn
    }
    btn.classList.add(`btn-${type}`, `draggable`)
    btn.dataset.task = task._id.$oid
    btn.draggable = author !== null && author === task.author
    btn.textContent = task.title

    return btn
}

export function updateTask(type, btn) {
    btn.className = `btn btn-${type} draggable w-100 flex-center py-2`
}

const addIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-patch-plus-fill" viewBox="0 0 16 16">\n' +
    '  <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zM8.5 6v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 1 0"/>\n' +
    '</svg>'

function calcTitleOrId(type, calc = 'title') {
    switch (type) {
        case 'secondary' : return calc === 'id' ? 'k-idea' : 'Idea'; break;
        case 'warning': return calc === 'id' ? 'k-todo' :'To Do'; break;
        case 'primary': return calc === 'id' ? 'k-doing' : 'Doing'; break;
        case  'success': return calc === 'id' ? 'k-done' : 'Done'; break;
    }
}

export function calcTypeTaskByTypeKanvan(kanvanType) {
    switch (kanvanType) {
        case 'primary': return 'DOING';
        case 'secondary': return  'IDEA';
        case 'warning': return 'TODO';
        case 'success': return 'DONE';
    }
}

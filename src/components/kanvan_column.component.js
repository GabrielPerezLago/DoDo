

export const kanvanColumn = (types, tasksArray) => {
    const conainer = document.createElement('article')
    conainer.className = 'row g-3'

    types.forEach(type => {



        const sectionTable = document.createElement('section')
        sectionTable.className =  `col-md-5 col-lg-3 border border-${type} rounded p-2`

        const title = document.createElement('h4')
        title.textContent = calcTitleOrId(type)
        title.classList.add('text-center')

        const table = document.createElement('article')
        table.id = calcTitleOrId(type, "id")
        table.dataset.valid = 'true'
        table.classList.add('k-table','flex-center', 'flex-column', 'border', 'border-' +type,'rounded', 'p-2', 'gap-3')
        table.appendChild(task(type))

        tasksArray.forEach(task => task)

    })








    const children = [title,table]
    children.forEach(child => container.appendChild(child))


    return container

}


function task(type, task = null) {

    const btn = document.createElement('button')
    btn.draggable = true
    btn.classList.add('draggable', 'btn', 'btn-outline-'+type,  'w-100', 'flex-center', 'py-2')

    if (task === null)
        btn.innerHTML = addIcon


    return btn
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

function calcTypeTaskByTypeKanvan(kanvanType) {
    switch (kanvanType) {

    }
}

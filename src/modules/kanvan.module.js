
import {calcTypeTaskByTypeKanvan, kanvanColumn, updateTask} from '../components/kanvan_column.component.js'
import {getTasks, updateTypeTask} from '../services/tasks.dao.js'


let draggedElem
window.addEventListener(
    'load',
    async () => {
        const container = document.getElementById('kanvan_view')
        const email = container.dataset.mail
        const proyect = container.dataset.proyect
        const tasks = await getTasks(proyect)
        const types = ['secondary', 'warning', 'primary', 'success']
        const table = kanvanColumn(types, tasks, email)
        container.appendChild(table)



        const idea = document.getElementById('k-idea')
        const todo = document.getElementById('k-todo')
        const doing = document.getElementById('k-doing')
        const done = document.getElementById('k-done')


        document.querySelectorAll('.k-table')
            .forEach( task => {
                task.addEventListener('dragstart', event => {
                    const btn = event.target.closest('button.draggable')
                    if (!btn) return

                    draggedElem = btn
                    event.dataTransfer.setData('text/plain', 'draggable')
                })
            })

        const containers = [idea, todo, doing, done]
        containers.forEach(container => {

            container.addEventListener('dragover', event => {
                if (container.dataset.valid === 'true') {
                    event.preventDefault()
                }
            })

            container.addEventListener('drop', event => {
                event.preventDefault()
                if (container.dataset.valid !== 'true') return
                if (!draggedElem) return

                const type = container.dataset.type

                updateTask(type, draggedElem)

                container.appendChild(draggedElem)

                updateTypeTask(draggedElem.dataset.task, calcTypeTaskByTypeKanvan(type))
            })
        })

        
        
    }
)




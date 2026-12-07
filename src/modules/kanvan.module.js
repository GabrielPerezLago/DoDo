
import { kanvanColumn } from '../components/kanvan_column.component.js'
import { getTasks } from '../services/tasks.dao.js'

window.addEventListener(
    'load',
    async () => {
        const container = document.getElementById('kanvan_view')
        const proyect = container
                                .dataset
                                .proyect
        const tasks = await getTasks(proyect)

        const types = ['secondary', 'warning', 'primary', 'success']

        for (const type of types) {
            container.appendChild(kanvanColumn(type, tasks))
        }


        const idea = document.getElementById('k-idea')
        const todo = document.getElementById('k-todo')
        const doing = document.getElementById('k-doing')
        const done = document.getElementById('k-done')


        document
            .querySelectorAll('.k-table')
            .forEach( task => {
                task.addEventListener('dragstart', (event) => {
                    event.dataTransfer.setData('text/plain', 'draggable')
                })
            })

        const containers = [idea, todo, doing, done]
        containers.forEach(container => {

            container.addEventListener('dragover', event => {
                console.log('dragOver ..');
                if (container.dataset.valid === 'true') {
                    console.log('es valido')
                    event.preventDefault()
                }
            })

            container.addEventListener('drop', event => {
                event.preventDefault()
                if (container.dataset.valid === 'true') {
                    const btn = document.querySelector('.draggable')
                    container.appendChild(btn)
                    console.log('Drtopeado')
                }
            })
        })
    }
)




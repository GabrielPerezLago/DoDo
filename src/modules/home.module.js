import {getProyectos} from '../services/proyects.dao.js'
import {proyectCard} from '../components/proyect_card.component.js'


window.addEventListener('load', async () => {
    const home = document.getElementById('home_view')

    let proyectos = await getProyectos();

    console.log(`proyectos : ${proyectos}`)

    proyectos.forEach(proyecto => home.appendChild(proyectCard(proyecto)))

})


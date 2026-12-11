export const proyectCard = (proyectObj) => {
    const article = document.createElement('a')
    article.classList.add('proyect-container', 'p-3')

    const ttl = document.createElement('h2')

    const contentContainer = document.createElement('section')
    const desc = document.createElement('p')

    const componentsContainers = document.createElement('div')
    componentsContainers.classList.add('compos-container')

    ttl.textContent = proyectObj.name
    desc.textContent = proyectObj.description
    contentContainer.appendChild(desc)

    let count = 0
    let before = ''
    proyectObj.colabs.forEach(collab => {
        const p = document.createElement('p')

        if(before === '...') return

        if (count > 4 ) {
            p.textContent = '...'
            return
        }

        if (count === 0) {
            p.textContent = collab
        } else  {
            p.textContent = collab + ','
        }
        componentsContainers.appendChild(p)
        count++
    })

    contentContainer.appendChild(componentsContainers)
    const children = [ttl, contentContainer]
    children.forEach(child => article.appendChild(child))
    article.href='?page=/table&proyect=' + proyectObj._id.$oid + '&p-name=' + proyectObj.name
    return article
}
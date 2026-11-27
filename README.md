# DoDo

## Resumen

---
Esta app web consiste en un sistema de gestión de tareas de un proyecto en formato Kanban tipo Treyo. Teniendo un sistema de roles y permisos para poder crear tareas y compartir proyectos con otros usuarios de la app.

## Tecnologías

---

|Backend| Frontend | Styles | Data Base |
|---|----|----|---|
|PHP | JS | CSS && BootStap| MongoDB|


### Sitema 

La app redirigira al ***login*** haciendo que sea obligatorio tener una cuenta , una vez registrado se verán los proyectos , al abrir un proyeccto veremos las taras con los points asignados a dicha tarea en formato camban.
Solos el **creador** de la tarea podrá cambiar su estado , arrastrando sobre las tablas , y tolos dos usuarios podrán compartir el proyecto con otros usuarios de la app.
Todo los usuarios podran completar los **points** de culquier tarea.

## Instalacion

Primero copiamos el archivo ***.env***
```
cp .env.example .env
```

Despues instalamos las dependecias usando docer

````
docker compose up -d
docker compose exec dodo composer require mongodb/mongodb
````


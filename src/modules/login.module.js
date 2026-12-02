const ttl = document.getElementById('form_ttl')
const name = document.getElementById('input_name')
const password = document.getElementById('input_password')
const type = document.getElementById('input_type')
const icon = document.getElementById('password_icon')
const btn = document.getElementById('change_register')
icon.addEventListener('click', () => {
    if (password.type === 'password') {
        password.type = 'text'
        icon.src = '../public/assets/icons/eye_no.svg'
    } else {
        password.type = 'password'
        icon.src = '../public/assets/icons/eye.svg'
    }
})

btn.addEventListener('click', event => {
    event.preventDefault()
    if (type.value === 'login') {
        type.value = 'register'
        name.style.display = 'flex'
        btn.textContent = 'Inciar Sesión'
        ttl.textContent = 'Registrate'
    } else {
        type.value = 'login'
        name.style.display = 'none'
        btn.textContent = 'Registrate'
        ttl.textContent = 'Inciar Sesión'
    }
})
// Variables globales útiles
let barberoLogueadoId = null;

document.addEventListener('DOMContentLoaded', () => {
    // Detectar en qué página estamos
    if (document.getElementById('form-cita-cliente')) {
        initCliente();
    }
    
    if (document.getElementById('form-login')) {
        initBarbero();
    }
    
    if (document.getElementById('form-login-admin')) {
        initAdmin();
    }
});

// Función para mostrar mensajes
function mostrarMensaje(mensaje, tipo, contenedorId = 'mensajes') {
    const contenedor = document.getElementById(contenedorId);
    if (!contenedor) return;
    
    const div = document.createElement('div');
    div.className = `alerta alerta-${tipo === 'error' ? 'error' : 'exito'}`;
    div.textContent = mensaje;
    
    contenedor.appendChild(div);

    setTimeout(() => { div.remove(); }, 5000);
}

function inicializarSelects(datos, idSelect, campoVal, campoTexto, isServicio = false) {
    const select = document.getElementById(idSelect);
    if (!select) return;
    
    select.innerHTML = '<option value="">Seleccione una opción...</option>';
    datos.forEach(item => {
        const option = document.createElement('option');
        option.value = item[campoVal];
        option.textContent = isServicio ? `${item[campoTexto]} ($${item.precio})` : item[campoTexto];
        select.appendChild(option);
    });
}

/* ==========================================
   LÓGICA CLIENTE
========================================== */
async function initCliente() {
    // 1. Cargar sub-listados
    try {
        const res = await fetch('obtener_datos_formulario.php');
        const data = await res.json();
        if (data.status === 'ok') {
            inicializarSelects(data.data.barberos, 'cita-barbero', 'id_barbero', 'nombre');
            inicializarSelects(data.data.servicios, 'cita-servicio', 'id_servicio', 'nombre', true);
        }
    } catch(err) {
        console.error(err);
    }

    // 2. Manejar Agendar Cita
    document.getElementById('form-cita-cliente').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const nombre = document.getElementById('cliente-nombre').value.trim();
        const telefono = document.getElementById('cliente-telefono').value.trim();
        const id_barbero = document.getElementById('cita-barbero').value;
        const id_servicio = document.getElementById('cita-servicio').value;
        const fecha = document.getElementById('cita-fecha').value;
        const hora = document.getElementById('cita-hora').value;

        if (!nombre || !telefono || !id_barbero || !id_servicio || !fecha || !hora) {
            mostrarMensaje('Rellene todos los campos', 'error'); return;
        }

        try {
            // Paso A: Crear/Buscar cliente usando FormData para $_POST
            let paramsCliente = new URLSearchParams();
            paramsCliente.append('nombre', nombre);
            paramsCliente.append('telefono', telefono);

            const resCliente = await fetch('crear_cliente.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsCliente.toString()
            });
            const dataCliente = await resCliente.json();
            
            if (dataCliente.status !== 'ok') {
                mostrarMensaje(dataCliente.mensaje, 'error'); return;
            }
            
            const id_cliente = dataCliente.data.id_cliente;

            // Paso B: Crear Cita usando FormData para $_POST
            let paramsCita = new URLSearchParams();
            paramsCita.append('id_cliente', id_cliente);
            paramsCita.append('id_barbero', id_barbero);
            paramsCita.append('id_servicio', id_servicio);
            paramsCita.append('fecha', fecha);
            paramsCita.append('hora', hora);

            const resCita = await fetch('crear_cita.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsCita.toString()
            });
            const dataCita = await resCita.json();

            if (dataCita.status === 'ok') {
                mostrarMensaje(`¡Cita agendada! Tu clave de consulta es: ${dataCita.data.clave_consulta} - GUÁRDALA`, 'exito');
                document.getElementById('form-cita-cliente').reset();
            } else {
                mostrarMensaje(dataCita.mensaje, 'error');
            }
            
        } catch(err) {
            mostrarMensaje('Error de red al agendar la cita', 'error');
        }
    });

    // 3. Manejar Consultar Cita
    document.getElementById('form-consultar-cita').addEventListener('submit', async (e) => {
        e.preventDefault();
        const clave = document.getElementById('clave-consulta').value.trim();
        
        try {
            const res = await fetch(`consultar_cita_cliente.php?clave_consulta=${encodeURIComponent(clave)}`);
            const data = await res.json();
            
            const divRes = document.getElementById('resultado-consulta');
            if (data.status === 'ok') {
                const c = data.data;
                document.getElementById('res-cliente').textContent = c.cliente;
                document.getElementById('res-barbero').textContent = c.barbero;
                document.getElementById('res-servicio').textContent = c.servicio;
                document.getElementById('res-fecha').textContent = c.fecha;
                document.getElementById('res-hora').textContent = c.hora;
                
                const badge = document.getElementById('res-estado');
                badge.textContent = c.estado.toUpperCase();
                badge.className = `badge estado-${c.estado}`;
                
                divRes.style.display = 'block';
            } else {
                divRes.style.display = 'none';
                mostrarMensaje(data.mensaje, 'error');
            }
        } catch(err) {
            mostrarMensaje('Error buscando cita', 'error');
        }
    });
}

/* ==========================================
   LÓGICA BARBERO
========================================== */
function initBarbero() {
    // 1. Manejar Login
    document.getElementById('form-login').addEventListener('submit', async (e) => {
        e.preventDefault();
        const usuario = document.getElementById('login-usuario').value.trim();
        const password = document.getElementById('login-password').value.trim();
        
        let paramsLogin = new URLSearchParams();
        paramsLogin.append('usuario', usuario);
        paramsLogin.append('password', password);

        try {
            const res = await fetch('login_barbero.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsLogin.toString()
            });
            const data = await res.json();
            
            if (data.status === 'ok') {
                barberoLogueadoId = data.data.id_barbero;
                document.getElementById('nombre-barbero-span').textContent = `(${data.data.nombre})`;
                document.getElementById('seccion-login').style.display = 'none';
                document.getElementById('seccion-panel').style.display = 'block';
                document.getElementById('btn-logout').style.display = 'inline-block';
                cargarCitasBarbero();
            } else {
                mostrarMensaje(data.mensaje, 'error');
            }
        } catch(err) {
            mostrarMensaje('Error de conexión', 'error');
        }
    });
}

function cerrarSesion() {
    barberoLogueadoId = null;
    document.getElementById('seccion-login').style.display = 'block';
    document.getElementById('seccion-panel').style.display = 'none';
    document.getElementById('btn-logout').style.display = 'none';
    document.getElementById('form-login').reset();
}

async function cargarCitasBarbero() {
    if (!barberoLogueadoId) return;
    
    try {
        const res = await fetch(`consultar_citas_barbero.php?id_barbero=${barberoLogueadoId}`);
        const data = await res.json();
        
        if (data.status === 'ok') {
            renderTablaBarbero(data.data);
        } else {
            console.error('Error cargando citas:', data.mensaje);
        }
    } catch(err) {
        console.error('Error fetch:', err);
    }
}

function renderTablaBarbero(citas) {
    const tbody = document.querySelector('#tabla-citas-barbero tbody');
    tbody.innerHTML = '';
    
    if (citas.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No tiene citas agendadas</td></tr>';
        return;
    }
    
    citas.forEach(cita => {
        const tr = document.createElement('tr');
        
        let botonesStr = '';
        if (cita.estado === 'pendiente') {
            botonesStr += `<button class="btn btn-sm btn-success" onclick="actualizarEstado(${cita.id_cita}, 'completada')">Completar</button>`;
            botonesStr += `<button class="btn btn-sm btn-warning" onclick="actualizarEstado(${cita.id_cita}, 'cancelada')">Cancelar</button>`;
            botonesStr += `<button class="btn btn-sm btn-danger" onclick="eliminarCita(${cita.id_cita})">Eliminar</button>`;
        } else {
            botonesStr = '<span style="color:#aaa;">Sin acciones</span>';
        }
        
        tr.innerHTML = `
            <td>${cita.cliente}</td>
            <td>${cita.servicio}</td>
            <td>${cita.fecha}</td>
            <td>${cita.hora}</td>
            <td><span class="badge estado-${cita.estado}">${cita.estado.toUpperCase()}</span></td>
            <td>${botonesStr}</td>
        `;
        tbody.appendChild(tr);
    });
}

async function actualizarEstado(id_cita, estado) {
    if(!confirm(`¿Desea cambiar la cita a ${estado.toUpperCase()}?`)) return;
    
    let params = new URLSearchParams();
    params.append('id_cita', id_cita);
    params.append('estado', estado);

    try {
        const res = await fetch('actualizar_estado.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        });
        const data = await res.json();
        
        if (data.status === 'ok') {
            mostrarMensaje(data.mensaje, 'exito');
            cargarCitasBarbero();
        } else {
            mostrarMensaje(data.mensaje, 'error');
        }
    } catch(err) {
        mostrarMensaje('Error al actualizar estado', 'error');
    }
}

async function eliminarCita(id_cita) {
    if(!confirm('¿Eliminar esta cita permanentemente?')) return;
    
    let params = new URLSearchParams();
    params.append('id_cita', id_cita);

    try {
        const res = await fetch('eliminar_cita.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        });
        const data = await res.json();
        
        if (data.status === 'ok') {
            mostrarMensaje(data.mensaje, 'exito');
            cargarCitasBarbero();
        } else {
            mostrarMensaje(data.mensaje, 'error');
        }
    } catch(err) {
        mostrarMensaje('Error al eliminar cita', 'error');
    }
}

/* ==========================================
   LÓGICA ADMINISTRADOR
========================================== */
function initAdmin() {
    // 1. Manejar Login Admin
    document.getElementById('form-login-admin').addEventListener('submit', async (e) => {
        e.preventDefault();
        const usuario = document.getElementById('login-admin-usuario').value.trim();
        const password = document.getElementById('login-admin-password').value.trim();
        
        let paramsLogin = new URLSearchParams();
        paramsLogin.append('usuario', usuario);
        paramsLogin.append('password', password);

        try {
            const res = await fetch('login_admin.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsLogin.toString()
            });
            const data = await res.json();
            
            if (data.status === 'ok') {
                document.getElementById('seccion-login-admin').style.display = 'none';
                document.getElementById('seccion-panel-admin').style.display = 'block';
                document.getElementById('btn-logout-admin').style.display = 'inline-block';
                mostrarMensaje('Sesión de administrador iniciada', 'exito', 'mensajes-admin');
            } else {
                mostrarMensaje(data.mensaje, 'error', 'mensajes-admin');
            }
        } catch(err) {
            mostrarMensaje('Error de conexión', 'error', 'mensajes-admin');
        }
    });

    // 2. Manejar Crear Barbero
    document.getElementById('form-crear-barbero').addEventListener('submit', async (e) => {
        e.preventDefault();
        const nombre = document.getElementById('barbero-nombre').value.trim();
        const especialidad = document.getElementById('barbero-especialidad').value.trim();
        const usuario = document.getElementById('barbero-usuario').value.trim();
        const password = document.getElementById('barbero-password').value.trim();

        let paramsBarbero = new URLSearchParams();
        paramsBarbero.append('nombre', nombre);
        paramsBarbero.append('especialidad', especialidad);
        paramsBarbero.append('usuario', usuario);
        paramsBarbero.append('password', password);

        try {
            const res = await fetch('crear_barbero.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsBarbero.toString()
            });
            const data = await res.json();
            
            if (data.status === 'ok') {
                mostrarMensaje(data.mensaje, 'exito', 'mensajes-admin');
                document.getElementById('form-crear-barbero').reset();
            } else {
                mostrarMensaje(data.mensaje, 'error', 'mensajes-admin');
            }
        } catch(err) {
            mostrarMensaje('Error de red', 'error', 'mensajes-admin');
        }
    });

    // 3. Manejar Crear Servicio
    document.getElementById('form-crear-servicio').addEventListener('submit', async (e) => {
        e.preventDefault();
        const nombre = document.getElementById('servicio-nombre').value.trim();
        const precio = document.getElementById('servicio-precio').value.trim();

        let paramsServicio = new URLSearchParams();
        paramsServicio.append('nombre', nombre);
        paramsServicio.append('precio', precio);

        try {
            const res = await fetch('crear_servicio.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: paramsServicio.toString()
            });
            const data = await res.json();
            
            if (data.status === 'ok') {
                mostrarMensaje(data.mensaje, 'exito', 'mensajes-admin');
                document.getElementById('form-crear-servicio').reset();
            } else {
                mostrarMensaje(data.mensaje, 'error', 'mensajes-admin');
            }
        } catch(err) {
            mostrarMensaje('Error de red', 'error', 'mensajes-admin');
        }
    });
}

function cerrarSesionAdmin() {
    document.getElementById('seccion-login-admin').style.display = 'block';
    document.getElementById('seccion-panel-admin').style.display = 'none';
    document.getElementById('btn-logout-admin').style.display = 'none';
    document.getElementById('form-login-admin').reset();
}

/**
 * Aplicación CRUD de Usuarios
 * JavaScript ES6+ para manejo de usuarios con validaciones y API REST
 */

// Configuración de la API
const API_BASE_URL = '../backend/api/usuarios.php';

// Variables globales
let usuarioEditando = null;
let usuarioEliminar = null;

/**
 * Inicialización de la aplicación
 */
document.addEventListener('DOMContentLoaded', function() {
    cargarUsuarios();
    inicializarEventListeners();
});

/**
 * Inicializar event listeners
 */
function inicializarEventListeners() {
    // Validación en tiempo real del formulario
    const form = document.getElementById('usuarioForm');
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', () => validarCampo(input));
        input.addEventListener('input', () => limpiarValidacion(input));
    });
    
    // Validación especial para teléfono (solo números)
    document.getElementById('telefono').addEventListener('input', function(e) {
        // Remover cualquier carácter que no sea número
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Validación de email en tiempo real
    document.getElementById('email').addEventListener('blur', function() {
        validarEmail(this);
    });
    
    // Limpiar formulario al cerrar modal
    document.getElementById('usuarioModal').addEventListener('hidden.bs.modal', function() {
        limpiarFormulario();
    });
}

/**
 * Cargar todos los usuarios desde la API
 */
async function cargarUsuarios() {
    try {
        mostrarSpinner(true);
        
        const response = await fetch(API_BASE_URL);
        const data = await response.json();
        
        if (response.ok) {
            mostrarUsuarios(data.registros || []);
        } else {
            mostrarAlerta('Error al cargar usuarios: ' + (data.mensaje || 'Error desconocido'), 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al cargar usuarios', 'danger');
    } finally {
        mostrarSpinner(false);
    }
}

/**
 * Mostrar usuarios en la tabla
 * @param {Array} usuarios - Array de usuarios
 */
function mostrarUsuarios(usuarios) {
    const tbody = document.getElementById('tablaUsuarios');
    const noUsuarios = document.getElementById('noUsuarios');
    
    if (usuarios.length === 0) {
        tbody.innerHTML = '';
        noUsuarios.style.display = 'block';
        return;
    }
    
    noUsuarios.style.display = 'none';
    
    tbody.innerHTML = usuarios.map(usuario => `
        <tr>
            <td><strong>${usuario.id}</strong></td>
            <td>${escapeHtml(usuario.nombres)}</td>
            <td>${escapeHtml(usuario.apellidos)}</td>
            <td>
                <a href="tel:${usuario.telefono}" class="text-decoration-none">
                    <i class="fas fa-phone me-1"></i>${usuario.telefono}
                </a>
            </td>
            <td>
                <a href="mailto:${usuario.email}" class="text-decoration-none">
                    <i class="fas fa-envelope me-1"></i>${escapeHtml(usuario.email)}
                </a>
            </td>
            <td>
                <small class="text-muted">
                    ${formatearFecha(usuario.fecha_registro)}
                </small>
            </td>
            <td>
                <small class="text-muted">
                    ${formatearFecha(usuario.fecha_modificacion)}
                </small>
            </td>
            <td>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary btn-sm btn-action" 
                            onclick="editarUsuario(${usuario.id})" 
                            title="Editar usuario">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm btn-action" 
                            onclick="confirmarEliminar(${usuario.id}, '${escapeHtml(usuario.nombres)} ${escapeHtml(usuario.apellidos)}')" 
                            title="Eliminar usuario">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

/**
 * Abrir modal para crear nuevo usuario
 */
function abrirModalCrear() {
    usuarioEditando = null;
    limpiarFormulario();
    
    document.getElementById('usuarioModalLabel').innerHTML = 
        '<i class="fas fa-user-plus me-2"></i>Agregar Usuario';
    document.getElementById('btnGuardar').innerHTML = 
        '<i class="fas fa-save me-2"></i>Guardar';
    document.getElementById('infoEdicion').style.display = 'none';
}

/**
 * Editar usuario existente
 * @param {number} id - ID del usuario a editar
 */
async function editarUsuario(id) {
    try {
        mostrarSpinner(true);
        
        const response = await fetch(`${API_BASE_URL}?id=${id}`);
        const usuario = await response.json();
        
        if (response.ok) {
            usuarioEditando = id;
            
            // Llenar el formulario con los datos del usuario
            document.getElementById('usuarioId').value = id;
            document.getElementById('nombres').value = usuario.nombres;
            document.getElementById('apellidos').value = usuario.apellidos;
            document.getElementById('telefono').value = usuario.telefono;
            document.getElementById('email').value = usuario.email;
            
            // Mostrar información adicional
            document.getElementById('fechaRegistro').textContent = formatearFecha(usuario.fecha_registro);
            document.getElementById('fechaModificacion').textContent = formatearFecha(usuario.fecha_modificacion);
            document.getElementById('infoEdicion').style.display = 'block';
            
            // Cambiar título del modal
            document.getElementById('usuarioModalLabel').innerHTML = 
                '<i class="fas fa-user-edit me-2"></i>Editar Usuario';
            document.getElementById('btnGuardar').innerHTML = 
                '<i class="fas fa-save me-2"></i>Actualizar';
            
            // Abrir modal
            const modal = new bootstrap.Modal(document.getElementById('usuarioModal'));
            modal.show();
            
        } else {
            mostrarAlerta('Error al cargar usuario: ' + (usuario.mensaje || 'Error desconocido'), 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al cargar usuario', 'danger');
    } finally {
        mostrarSpinner(false);
    }
}

/**
 * Guardar usuario (crear o actualizar)
 */
async function guardarUsuario() {
    const form = document.getElementById('usuarioForm');
    
    // Validar formulario
    if (!validarFormulario(form)) {
        return;
    }
    
    // Recopilar datos del formulario
    const formData = new FormData(form);
    const usuario = {
        nombres: formData.get('nombres').trim(),
        apellidos: formData.get('apellidos').trim(),
        telefono: formData.get('telefono').trim(),
        email: formData.get('email').trim().toLowerCase()
    };
    
    // Si estamos editando, agregar el ID
    if (usuarioEditando) {
        usuario.id = usuarioEditando;
    }
    
    try {
        mostrarSpinner(true);
        
        const method = usuarioEditando ? 'PUT' : 'POST';
        const response = await fetch(API_BASE_URL, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(usuario)
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('usuarioModal'));
            modal.hide();
            
            // Mostrar mensaje de éxito
            const accion = usuarioEditando ? 'actualizado' : 'creado';
            mostrarAlerta(`Usuario ${accion} exitosamente`, 'success');
            
            // Recargar usuarios
            cargarUsuarios();
            
        } else {
            mostrarAlerta('Error: ' + (data.mensaje || 'Error desconocido'), 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al guardar usuario', 'danger');
    } finally {
        mostrarSpinner(false);
    }
}

/**
 * Confirmar eliminación de usuario
 * @param {number} id - ID del usuario
 * @param {string} nombre - Nombre completo del usuario
 */
function confirmarEliminar(id, nombre) {
    usuarioEliminar = id;
    document.getElementById('nombreUsuarioEliminar').textContent = nombre;
    
    const modal = new bootstrap.Modal(document.getElementById('confirmarEliminarModal'));
    modal.show();
    
    // Configurar botón de confirmación
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarUsuario(id);
}

/**
 * Eliminar usuario
 * @param {number} id - ID del usuario a eliminar
 */
async function eliminarUsuario(id) {
    try {
        mostrarSpinner(true);
        
        const response = await fetch(API_BASE_URL, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmarEliminarModal'));
            modal.hide();
            
            // Mostrar mensaje de éxito
            mostrarAlerta('Usuario eliminado exitosamente', 'success');
            
            // Recargar usuarios
            cargarUsuarios();
            
        } else {
            mostrarAlerta('Error al eliminar usuario: ' + (data.mensaje || 'Error desconocido'), 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al eliminar usuario', 'danger');
    } finally {
        mostrarSpinner(false);
    }
}

/**
 * Validar formulario completo
 * @param {HTMLFormElement} form - Formulario a validar
 * @returns {boolean} - True si es válido, false en caso contrario
 */
function validarFormulario(form) {
    let esValido = true;
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        if (!validarCampo(input)) {
            esValido = false;
        }
    });
    
    return esValido;
}

/**
 * Validar un campo individual
 * @param {HTMLInputElement} input - Campo a validar
 * @returns {boolean} - True si es válido, false en caso contrario
 */
function validarCampo(input) {
    const valor = input.value.trim();
    let esValido = true;
    let mensaje = '';
    
    // Validación de campo requerido
    if (!valor) {
        esValido = false;
        mensaje = 'Este campo es requerido';
    } else {
        // Validaciones específicas por tipo de campo
        switch (input.id) {
            case 'nombres':
            case 'apellidos':
                if (valor.length < 2) {
                    esValido = false;
                    mensaje = 'Debe tener al menos 2 caracteres';
                } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(valor)) {
                    esValido = false;
                    mensaje = 'Solo se permiten letras y espacios';
                }
                break;
                
            case 'telefono':
                if (!/^[0-9]{7,15}$/.test(valor)) {
                    esValido = false;
                    mensaje = 'Debe contener entre 7 y 15 dígitos';
                }
                break;
                
            case 'email':
                if (!validarEmail(input)) {
                    esValido = false;
                    mensaje = 'Formato de email inválido';
                }
                break;
        }
    }
    
    // Aplicar estilos de validación
    if (esValido) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
    } else {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        input.nextElementSibling.textContent = mensaje;
    }
    
    return esValido;
}

/**
 * Validar formato de email
 * @param {HTMLInputElement} input - Campo de email
 * @returns {boolean} - True si es válido, false en caso contrario
 */
function validarEmail(input) {
    const email = input.value.trim();
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Limpiar validación de un campo
 * @param {HTMLInputElement} input - Campo a limpiar
 */
function limpiarValidacion(input) {
    input.classList.remove('is-valid', 'is-invalid');
}

/**
 * Limpiar formulario completo
 */
function limpiarFormulario() {
    const form = document.getElementById('usuarioForm');
    form.reset();
    
    // Limpiar validaciones
    const inputs = form.querySelectorAll('input');
    inputs.forEach(input => {
        limpiarValidacion(input);
    });
    
    usuarioEditando = null;
}

/**
 * Mostrar alerta
 * @param {string} mensaje - Mensaje a mostrar
 * @param {string} tipo - Tipo de alerta (success, danger, warning, info)
 */
function mostrarAlerta(mensaje, tipo = 'info') {
    const container = document.getElementById('alertContainer');
    const alertId = 'alert-' + Date.now();
    
    const alertHTML = `
        <div id="${alertId}" class="alert alert-${tipo} alert-dismissible alert-fade-in" role="alert">
            <i class="fas fa-${getIconoAlerta(tipo)} me-2"></i>
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', alertHTML);
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

/**
 * Obtener icono para tipo de alerta
 * @param {string} tipo - Tipo de alerta
 * @returns {string} - Clase del icono
 */
function getIconoAlerta(tipo) {
    const iconos = {
        success: 'check-circle',
        danger: 'exclamation-triangle',
        warning: 'exclamation-circle',
        info: 'info-circle'
    };
    return iconos[tipo] || 'info-circle';
}

/**
 * Mostrar/ocultar spinner de carga
 * @param {boolean} mostrar - True para mostrar, false para ocultar
 */
function mostrarSpinner(mostrar) {
    const spinner = document.getElementById('loadingSpinner');
    const tabla = document.querySelector('.table-responsive');
    
    if (mostrar) {
        spinner.classList.remove('d-none');
        if (tabla) tabla.classList.add('table-loading');
    } else {
        spinner.classList.add('d-none');
        if (tabla) tabla.classList.remove('table-loading');
    }
}

/**
 * Formatear fecha para mostrar
 * @param {string} fecha - Fecha en formato ISO
 * @returns {string} - Fecha formateada
 */
function formatearFecha(fecha) {
    if (!fecha) return '-';
    
    const date = new Date(fecha);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Escapar HTML para prevenir XSS
 * @param {string} texto - Texto a escapar
 * @returns {string} - Texto escapado
 */
function escapeHtml(texto) {
    const div = document.createElement('div');
    div.textContent = texto;
    return div.innerHTML;
}


// Dirección base de nuestra API
const API_URL = "../server/public/api";

// Al cargar la página, consultar los datos
document.addEventListener("DOMContentLoaded", () => {
    cargarVehiculos();
    cargarClientes();
    cargarAlquileres();
    cargarDevoluciones();

    document.getElementById("formVehiculo").addEventListener("submit", registrarVehiculo);
    document.getElementById("formCliente").addEventListener("submit", registrarCliente);
    document.getElementById("formAlquiler").addEventListener("submit", registrarAlquiler);
});

// Función general para comunicarse con la API
async function solicitarAPI(ruta, metodo = "GET", datos = null) {
    const opciones = {
        method: metodo,
        headers: {
            "Content-Type": "application/json"
        }
    };

    if (datos !== null) {
        opciones.body = JSON.stringify(datos);
    }

    const respuesta = await fetch(`${API_URL}${ruta}`, opciones);
    const resultado = await respuesta.json();

    if (!respuesta.ok || resultado.success === false) {
        throw new Error(resultado.message || "Ocurrió un error en la solicitud.");
    }

    return resultado;
}

// Convertir fechas al formato argentino
function formatearFecha(fecha) {
    if (!fecha) return "";

    const fechaSinHora = fecha.split("T")[0];
    const partes = fechaSinHora.split("-");

    if (partes.length !== 3) return fecha;

    const [anio, mes, dia] = partes;

    return `${dia}/${mes}/${anio}`;
}

// Mostrar mensajes al usuario
function mostrarMensaje(mensaje) {
    alert(mensaje);
}

// Cargar vehículos
async function cargarVehiculos() {
    try {
        const resultado = await solicitarAPI("/vehiculos");
        const tabla = document.getElementById("tablaVehiculos");
        const selector = document.getElementById("vehiculo_id");

        tabla.innerHTML = "";
        selector.innerHTML = '<option value="">Seleccione un vehículo</option>';

        resultado.data.forEach(vehiculo => {
            tabla.innerHTML += `
                <tr>
                    <td>${vehiculo.patente}</td>
                    <td>${vehiculo.marca}</td>
                    <td>${vehiculo.modelo}</td>
                    <td>$${vehiculo.precio_por_dia}</td>
                    <td>${vehiculo.disponible ? "Sí" : "No"}</td>
                </tr>
            `;

            if (vehiculo.disponible) {
                selector.innerHTML += `
                    <option value="${vehiculo.id}">
                        ${vehiculo.patente} - ${vehiculo.marca} ${vehiculo.modelo}
                    </option>
                `;
            }
        });
    } catch (error) {
        mostrarMensaje("Error al cargar vehículos: " + error.message);
    }
}

// Registrar vehículo
async function registrarVehiculo(evento) {
    evento.preventDefault();

    const datos = {
        patente: document.getElementById("patente").value,
        marca: document.getElementById("marca").value,
        modelo: document.getElementById("modelo").value,
        precio_por_dia: document.getElementById("precio_por_dia").value,
        disponible: true
    };

    try {
        const resultado = await solicitarAPI("/vehiculos", "POST", datos);
        mostrarMensaje(resultado.message);
        evento.target.reset();
        cargarVehiculos();
    } catch (error) {
        mostrarMensaje("No se pudo registrar el vehículo: " + error.message);
    }
}

// Cargar clientes
async function cargarClientes() {
    try {
        const resultado = await solicitarAPI("/clientes");
        const tabla = document.getElementById("tablaClientes");
        const selector = document.getElementById("cliente_id");

        tabla.innerHTML = "";
        selector.innerHTML = '<option value="">Seleccione un cliente</option>';

        resultado.data.forEach(cliente => {
            tabla.innerHTML += `
                <tr>
                    <td>${cliente.nombre}</td>
                    <td>${cliente.dni}</td>
                    <td>${cliente.licencia_conducir}</td>
                    <td>${cliente.telefono}</td>
                </tr>
            `;

            selector.innerHTML += `
                <option value="${cliente.id}">
                    ${cliente.nombre} - DNI: ${cliente.dni}
                </option>
            `;
        });
    } catch (error) {
        mostrarMensaje("Error al cargar clientes: " + error.message);
    }
}

// Registrar cliente
async function registrarCliente(evento) {
    evento.preventDefault();

    const datos = {
        nombre: document.getElementById("nombre").value,
        dni: document.getElementById("dni").value,
        licencia_conducir: document.getElementById("licencia_conducir").value,
        telefono: document.getElementById("telefono").value
    };

    try {
        const resultado = await solicitarAPI("/clientes", "POST", datos);
        mostrarMensaje(resultado.message);
        evento.target.reset();
        cargarClientes();
    } catch (error) {
        mostrarMensaje("No se pudo registrar el cliente: " + error.message);
    }
}

// Cargar alquileres
async function cargarAlquileres() {
    try {
        const resultado = await solicitarAPI("/alquileres");
        const tabla = document.getElementById("tablaAlquileres");

        tabla.innerHTML = "";

        resultado.data.forEach(alquiler => {
            tabla.innerHTML += `
                <tr>
                    <td>${alquiler.vehiculo?.patente ?? "Sin vehículo"}</td>
                    <td>${alquiler.cliente?.nombre ?? "Sin cliente"}</td>
                    <td>${formatearFecha(alquiler.fecha_inicio)}</td>
                    <td>${formatearFecha(alquiler.fecha_fin_prevista)}</td>
                    <td>$${alquiler.importe_total}</td>
                    <td>${alquiler.estado}</td>
                </tr>
            `;
        });
    } catch (error) {
        mostrarMensaje("Error al cargar alquileres: " + error.message);
    }
}

// Registrar alquiler
async function registrarAlquiler(evento) {
    evento.preventDefault();

    const datos = {
        vehiculo_id: Number(document.getElementById("vehiculo_id").value),
        cliente_id: Number(document.getElementById("cliente_id").value),
        fecha_inicio: document.getElementById("fecha_inicio").value,
        fecha_fin_prevista: document.getElementById("fecha_fin_prevista").value
    };

    try {
        const resultado = await solicitarAPI("/alquileres", "POST", datos);
        mostrarMensaje(resultado.message);
        evento.target.reset();

        cargarAlquileres();
        cargarDevoluciones();
    } catch (error) {
        mostrarMensaje("No se pudo registrar el alquiler: " + error.message);
    }
}

// Cargar alquileres activos para las devoluciones
async function cargarDevoluciones() {
    try {
        const resultado = await solicitarAPI("/alquileres/activos");
        const tabla = document.getElementById("tablaDevoluciones");

        tabla.innerHTML = "";

        resultado.data.forEach(alquiler => {
            tabla.innerHTML += `
                <tr>
                    <td>${alquiler.vehiculo?.patente ?? "Sin vehículo"}</td>
                    <td>${alquiler.cliente?.nombre ?? "Sin cliente"}</td>
                    <td>${formatearFecha(alquiler.fecha_inicio)}</td>
                    <td>${formatearFecha(alquiler.fecha_fin_prevista)}</td>
                    <td>
                        <button onclick="registrarDevolucion(${alquiler.id})">
                            Registrar devolución
                        </button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        mostrarMensaje("Error al cargar devoluciones: " + error.message);
    }
}

// Registrar devolución
async function registrarDevolucion(id) {
    const confirmar = confirm("¿Desea registrar la devolución de este vehículo?");

    if (!confirmar) {
        return;
    }

    try {
        const resultado = await solicitarAPI(
            `/alquileres/${id}/devolucion`,
            "PUT",
            {}
        );

        mostrarMensaje(resultado.message);

        cargarAlquileres();
        cargarDevoluciones();
    } catch (error) {
        mostrarMensaje("No se pudo registrar la devolución: " + error.message);
    }
}


// --- ELEMENTOS DEL DOM ---
const form = document.getElementById('registro-form');
const tablaBody = document.getElementById('registros-tabla');
const editIndexInput = document.getElementById('edit-index');
const btnGuardar = document.getElementById('btn-guardar');
const btnCancelar = document.getElementById('btn-cancelar');
const btnExportarPdf = document.getElementById('btn-exportar-pdf');
const btnLimpiarTodo = document.getElementById('btn-limpiar-todo');
const pieChartCanvas = document.getElementById('pie-chart');
const barChartCanvas = document.getElementById('bar-chart');
const buqueNombreInput = document.getElementById('buque-nombre');
const observacionesInput = document.getElementById('observaciones');
const fotoRegistroInput = document.getElementById('foto-registro');
const btnLogout = document.getElementById('btn-logout');

// --- VARIABLES GLOBALES ---
let registros = [];
let myPieChart;
let myBarChart;
let currentUser = null;
let currentRole = null;

// --- SUPABASE CONFIG ---
const supabaseUrl = 'https://lpommodhgaxevweoacco.supabase.co';
const supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imxwb21tb2RoZ2F4ZXZ3ZW9hY2NvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzAxNTk2NTgsImV4cCI6MjA4NTczNTY1OH0.FM7-nMP7jYeGpyPVv27eUoFH2sp9lCBmrjsvlSv8hYU';
const supabaseClient = (window.supabase) ? window.supabase.createClient(supabaseUrl, supabaseKey) : null;

if (!supabaseClient) {
    alert("Error: No se pudo cargar la librería de Supabase.");
}

// --- AUTH & INITIALIZATION ---
async function init() {
    console.log("Iniciando dashboard...");
    const statusBar = document.getElementById('status-bar');
    if (!statusBar) {
        console.error("No se encontró el elemento 'status-bar'");
        return;
    }

    try {
        if (!supabaseClient) {
            throw new Error("La librería de Supabase no está disponible.");
        }

        // 1. Verificar Sesión
        const { data: { session }, error: authError } = await supabaseClient.auth.getSession();

        if (authError) throw authError;

        if (!session) {
            console.warn("No hay sesión activa, redirigiendo...");
            window.location.href = 'login.html';
            return;
        }

        currentUser = session.user;
        console.log("Sesión activa para:", currentUser.email);

        // 2. Obtener Rol
        const { data: roleData, error: roleError } = await supabaseClient
            .from('user_roles')
            .select('role')
            .eq('user_id', currentUser.id)
            .single();

        if (roleError && roleError.code !== 'PGRST116') { // PGRST116 is 'no rows'
            console.error("Error al obtener el rol:", roleError);
        }

        if (roleData) {
            currentRole = roleData.role;
        } else {
            console.warn("No se encontró rol, asignando 'viewer' por defecto.");
            currentRole = 'viewer';
        }

        console.log("Rol asignado:", currentRole);
        applyRoleUI();

        // 3. Cargar Datos
        await cargarDesdeBD();

        // 4. Update Status Bar
        statusBar.style.background = '#28a745';
        statusBar.style.color = 'white';
        statusBar.innerText = 'SISTEMA CARGADO CORRECTAMENTE - ' + (currentRole === 'admin' ? 'MODO ADMINISTRADOR' : 'MODO VISOR');

    } catch (err) {
        console.error("Error en init:", err);
        statusBar.style.background = '#dc3545';
        statusBar.style.color = 'white';
        statusBar.innerText = 'ERROR CRÍTICO: ' + err.message;
    }
}

function applyRoleUI() {
    const isViewer = currentRole === 'viewer';
    if (isViewer) {
        // Ocultar formulario de ingreso
        const formContainer = document.querySelector('.form-container');
        if (formContainer) {
            formContainer.style.display = 'none';
            const msg = document.createElement('div');
            msg.className = 'dashboard-card';
            msg.style.background = '#fff3cd';
            msg.style.color = '#856404';
            msg.style.padding = '15px';
            msg.style.marginBottom = '20px';
            msg.innerHTML = '<b>Modo Lectura:</b> No tienes permisos para registrar o editar movimientos.';
            formContainer.parentNode.insertBefore(msg, formContainer);
        }
        // Ocultar botón de limpiar todo
        if (btnLimpiarTodo) btnLimpiarTodo.style.display = 'none';
    }
}

// --- CRUD LOGIC ---
async function cargarDesdeBD() {
    try {
        // Fetch movements and join with vehiculos to get the placa
        const { data, error } = await supabaseClient
            .from('movimientos')
            .select('*, vehiculos(placa), buques(nombre)')
            .order('fecha_ingreso', { ascending: false });

        if (error) throw error;

        // Flatten data for the UI
        registros = (data || []).map(r => ({
            ...r,
            placa: r.vehiculos ? r.vehiculos.placa : 'N/A',
            buque_nombre: r.buques ? r.buques.nombre : ''
        }));

        actualizarVistaCompleta();
    } catch (error) {
        console.error('Error cargando datos:', error);
    }
}

async function manejarEnvio(event) {
    event.preventDefault();
    if (currentRole === 'viewer') return alert("No tienes permisos para esta acción.");

    const editIndex = editIndexInput.value;
    let fotoBase64 = null;

    if (fotoRegistroInput.files.length > 0) {
        fotoBase64 = await obtenerBase64DeImagen(fotoRegistroInput.files[0]);
    } else if (editIndex !== "") {
        fotoBase64 = registros[editIndex].foto_base64;
    }

    try {
        // 1. Manejo de Vehículo (Lookup/Insert by Placa)
        let vehiculoId = null;
        const placaRaw = form.placa.value.toUpperCase();

        const { data: vehData } = await supabaseClient
            .from('vehiculos')
            .select('id')
            .eq('placa', placaRaw)
            .limit(1);

        if (vehData && vehData.length > 0) {
            vehiculoId = vehData[0].id;
        } else {
            const { data: newVeh, error: vehErr } = await supabaseClient
                .from('vehiculos')
                .insert([{ placa: placaRaw }])
                .select();
            if (vehErr) throw vehErr;
            if (newVeh) vehiculoId = newVeh[0].id;
        }

        // 2. Manejo de Buque
        let buqueId = null;
        if (buqueNombreInput.value) {
            const { data: buquesData } = await supabaseClient.from('buques').select('id').eq('nombre', buqueNombreInput.value).limit(1);
            if (buquesData && buquesData.length > 0) {
                buqueId = buquesData[0].id;
            } else {
                const { data: newBuque, error: buqErr } = await supabaseClient.from('buques').insert([{ nombre: buqueNombreInput.value }]).select();
                if (buqErr) throw buqErr;
                if (newBuque) buqueId = newBuque[0].id;
            }
        }

        const registroData = {
            vehiculo_id: vehiculoId,
            tipo_movimiento: form.tipo.value,
            fecha_ingreso: form['fecha-ingreso'].value ? new Date(form['fecha-ingreso'].value).toISOString() : null,
            fecha_salida: form['fecha-salida'].value ? new Date(form['fecha-salida'].value).toISOString() : null,
            foto_base64: fotoBase64,
            observaciones: observacionesInput.value,
            buque_id: buqueId
        };

        let opError;
        if (editIndex !== "") {
            const { error } = await supabaseClient.from('movimientos').update(registroData).eq('id', registros[editIndex].id);
            opError = error;
        } else {
            const { error } = await supabaseClient.from('movimientos').insert([registroData]);
            opError = error;
        }

        if (opError) throw opError;

        cancelarEdicion();
        await cargarDesdeBD();
        alert("Guardado correctamente");
    } catch (error) {
        console.error(error);
        alert("Error al guardar: " + error.message);
    }
}

async function eliminarRegistro(index) {
    if (currentRole !== 'admin') return alert("Solo los administradores pueden eliminar.");
    if (confirm(`¿Eliminar el registro ${registros[index].placa}?`)) {
        const { error } = await supabaseClient.from('movimientos').delete().eq('id', registros[index].id);
        if (!error) await cargarDesdeBD();
        else alert("Error al eliminar: " + error.message);
    }
}


// --- UTILS ---
const obtenerBase64DeImagen = file => new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => resolve(reader.result);
    reader.onerror = error => reject(error);
});

function cancelarEdicion() {
    form.reset();
    editIndexInput.value = '';
    btnGuardar.innerText = 'Guardar Movimiento';
    btnCancelar.style.display = 'none';
}

function editarRegistro(index) {
    if (currentRole !== 'admin') return alert("No tienes permisos para editar.");
    const r = registros[index];
    form.placa.value = r.placa;
    form.tipo.value = r.tipo_movimiento;
    form['fecha-ingreso'].value = r.fecha_ingreso ? new Date(r.fecha_ingreso).toISOString().slice(0, 16) : '';
    form['fecha-salida'].value = r.fecha_salida ? new Date(r.fecha_salida).toISOString().slice(0, 16) : '';
    observacionesInput.value = r.observaciones || '';

    // Set Buque Name
    if (buqueNombreInput) {
        buqueNombreInput.value = r.buque_nombre || '';
    }

    editIndexInput.value = index;
    btnGuardar.innerText = 'Actualizar';
    btnCancelar.style.display = 'inline-block';
    window.scrollTo(0, 0);
}

// --- VISUALIZACIÓN ---
function actualizarVistaCompleta() {
    renderizarTabla();
    renderizarGraficos();
    actualizarResumen();
}

function renderizarTabla() {
    tablaBody.innerHTML = '';
    if (registros.length === 0) {
        tablaBody.innerHTML = '<tr><td colspan="8" style="text-align:center;">No hay registros.</td></tr>';
        return;
    }
    registros.forEach((r, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${r.placa}</td>
            <td>${r.tipo_movimiento}</td>
            <td>${new Date(r.fecha_ingreso).toLocaleString()}</td>
            <td>${r.fecha_salida ? new Date(r.fecha_salida).toLocaleString() : '---'}</td>
            <td><b>${calcularDuracion(r.fecha_ingreso, r.fecha_salida)}</b></td>
            <td>${r.foto_base64 ? `<img src="${r.foto_base64}" class="image-preview" style="cursor:pointer">` : 'No hay'}</td>
            <td>${r.observaciones || '---'}</td>
            <td class="actions-cell">
                ${currentRole === 'admin' ? `
                    <button class="edit-btn" onclick="editarRegistro(${i})">Editar</button>
                    <button class="delete-btn" onclick="eliminarRegistro(${i})">X</button>
                ` : '---'}
            </td>
        `;
        tablaBody.appendChild(tr);
    });
}

function calcularDuracion(inicio, fin) {
    if (!inicio || !fin) return "En curso";
    const diff = new Date(fin) - new Date(inicio);
    if (diff < 0) return "Error";
    const h = Math.floor(diff / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    return `${h}h ${m}m`;
}

function actualizarResumen() {
    const ahora = new Date();
    const inicioHoy = new Date(ahora.getFullYear(), ahora.getMonth(), ahora.getDate());

    const vehiculosDentro = registros.filter(r => !r.fecha_salida).length;
    const movimientosHoy = registros.filter(r => new Date(r.fecha_ingreso) >= inicioHoy).length;

    const conteo = registros.reduce((acc, reg) => {
        acc[reg.tipo_movimiento] = (acc[reg.tipo_movimiento] || 0) + 1;
        return acc;
    }, {});

    const movimientoFrecuente = Object.keys(conteo).length > 0
        ? Object.keys(conteo).reduce((a, b) => conteo[a] > conteo[b] ? a : b)
        : "N/A";

    document.getElementById('card-vehiculos-dentro').innerText = vehiculosDentro;
    document.getElementById('card-movimientos-hoy').innerText = movimientosHoy;
    document.getElementById('card-movimiento-frecuente').innerText = movimientoFrecuente;
}

function renderizarGraficos() {
    // 1. Pie Chart
    const conteo = registros.reduce((acc, r) => { acc[r.tipo_movimiento] = (acc[r.tipo_movimiento] || 0) + 1; return acc; }, {});
    if (myPieChart) myPieChart.destroy();
    myPieChart = new Chart(pieChartCanvas, {
        type: 'pie',
        data: {
            labels: Object.keys(conteo),
            datasets: [{ data: Object.values(conteo), backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0'] }]
        },
        options: { plugins: { title: { display: true, text: 'Distribución' } } }
    });

    // 2. Bar Chart
    const duraciones = {}; const counts = {};
    registros.forEach(r => {
        if (r.fecha_ingreso && r.fecha_salida) {
            const mins = (new Date(r.fecha_salida) - new Date(r.fecha_ingreso)) / 60000;
            duraciones[r.tipo_movimiento] = (duraciones[r.tipo_movimiento] || 0) + mins;
            counts[r.tipo_movimiento] = (counts[r.tipo_movimiento] || 0) + 1;
        }
    });
    const promedios = Object.keys(duraciones).map(t => (duraciones[t] / counts[t]).toFixed(0));
    if (myBarChart) myBarChart.destroy();
    myBarChart = new Chart(barChartCanvas, {
        type: 'bar',
        data: { labels: Object.keys(duraciones), datasets: [{ label: 'Minutos Promedio', data: promedios, backgroundColor: '#36a2eb' }] }
    });
}

// --- PDF & LOGOUT ---
async function exportarAPDF() {
    const el = document.getElementById('content-to-export');
    const opt = { margin: 10, filename: 'reporte.pdf', html2canvas: { scale: 2 }, jsPDF: { orientation: 'landscape' } };
    html2pdf().from(el).set(opt).save();
}

if (btnLogout) {
    btnLogout.onclick = async () => {
        await supabaseClient.auth.signOut();
        window.location.href = 'login.html';
    };
}


// --- EVENTS ---
document.addEventListener('DOMContentLoaded', init);
if (form) form.addEventListener('submit', manejarEnvio);
if (btnCancelar) btnCancelar.onclick = cancelarEdicion;
if (btnExportarPdf) btnExportarPdf.onclick = exportarAPDF;

if (btnLimpiarTodo) {
    btnLimpiarTodo.onclick = async () => {
        if (currentRole !== 'admin') return alert("Solo los administradores pueden realizar esta acción.");
        if (confirm("¿ESTÁS COMPLETAMENTE SEGURO? Se borrarán todos los movimientos de la base de datos.")) {
            try {
                const { error } = await supabaseClient.from('movimientos').delete().neq('id', 0);
                if (error) throw error;
                await cargarDesdeBD();
                alert("Base de datos de movimientos limpiada.");
            } catch (err) {
                alert("Error al limpiar: " + err.message);
            }
        }
    };
}

// Modal Logic
const modal = document.getElementById("image-modal");
const modalImg = document.getElementById("img-expanded");
document.getElementById('registros-tabla').addEventListener('click', e => {
    if (e.target.classList.contains('image-preview')) {
        modal.style.display = "block";
        modalImg.src = e.target.src;
    }
});
document.querySelector('.close').onclick = () => modal.style.display = "none";
window.onclick = e => { if (e.target == modal) modal.style.display = "none"; };

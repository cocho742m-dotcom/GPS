// --- DEBUGGING: GLOBAL ERROR HANDLER ---
window.onerror = function (msg, url, lineNo, columnNo, error) {
    const errorDiv = document.createElement('div');
    errorDiv.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; background: red; color: white; padding: 20px; z-index: 9999; font-size: 16px;';
    errorDiv.innerHTML = `<h3>¡Error Detectado!</h3><p>${msg}</p><p>Line: ${lineNo}</p>`;
    document.body.prepend(errorDiv);
    return false;
};

// --- SUPABASE CONFIG ---
const supabaseUrl = 'https://lpommodhgaxevweoacco.supabase.co';
const supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imxwb21tb2RoZ2F4ZXZ3ZW9hY2NvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzAxNTk2NTgsImV4cCI6MjA4NTczNTY1OH0.FM7-nMP7jYeGpyPVv27eUoFH2sp9lCBmrjsvlSv8hYU';

if (!window.supabase) {
    throw new Error("Supabase SDK no cargó. Revisa tu conexión a internet o el archivo dashboard.html");
}

const supabaseClient = window.supabase.createClient(supabaseUrl, supabaseKey);

// --- ELEMENTOS DEL DOM Y VARIABLES GLOBALES ---
const form = document.getElementById('registro-form');
const tablaBody = document.getElementById('registros-tabla');
const editIndexInput = document.getElementById('edit-index');
const btnGuardar = document.getElementById('btn-guardar');
const btnCancelar = document.getElementById('btn-cancelar');
const btnExportarPdf = document.getElementById('btn-exportar-pdf');
const btnLimpiarTodo = document.getElementById('btn-limpiar-todo');
const pieChartCanvas = document.getElementById('pie-chart');
const buqueNombreInput = document.getElementById('buque-nombre');
const observacionesInput = document.getElementById('observaciones');
const fotoRegistroInput = document.getElementById('foto-registro');
const btnLogout = document.getElementById('btn-logout');

let registros = [];
let myPieChart;
let currentUser = null;

// --- INICIO DE SESIÓN Y CARGA ---
async function initDashboard() {
    // Verificar sesión
    const { data: { session } } = await supabaseClient.auth.getSession();
    if (!session) {
        window.location.href = 'login.html';
        return;
    }
    currentUser = session.user;

    // Configurar Logout
    if (btnLogout) {
        btnLogout.addEventListener('click', async () => {
            await supabaseClient.auth.signOut();
            window.location.href = 'login.html';
        });
    }

    // Cargar datos
    await cargarDesdeSupabase();

    // Indicar carga exitosa
    const statusBar = document.getElementById('status-bar');
    if (statusBar) {
        statusBar.style.backgroundColor = '#28a745'; // Green
        statusBar.style.color = 'white';
        statusBar.innerText = 'Sistema Conectado y Listo';
        setTimeout(() => statusBar.style.display = 'none', 3000); // Hide after 3s
    }
}

// --- FUNCIONES DE LÓGICA Y VISUALIZACIÓN ---
const actualizarVistaCompleta = () => { renderizarTabla(); renderizarGrafico(); actualizarDashboard(); }

function actualizarDashboard() {
    const ahora = new Date(); const inicioHoy = new Date(ahora.getFullYear(), ahora.getMonth(), ahora.getDate());
    const vehiculosDentro = registros.filter(r => !r.fecha_salida).length;
    // Ajustar lectura de fecha para formato ISO de supabase
    const movimientosHoy = registros.filter(r => new Date(r.fecha_ingreso) >= inicioHoy).length;
    const conteo = registros.reduce((acc, reg) => { acc[reg.tipo] = (acc[reg.tipo] || 0) + 1; return acc; }, {});
    const movimientoFrecuente = Object.keys(conteo).length > 0 ? Object.keys(conteo).reduce((a, b) => conteo[a] > conteo[b] ? a : b) : "N/A";
    document.getElementById('card-vehiculos-dentro').innerText = vehiculosDentro;
    document.getElementById('card-movimientos-hoy').innerText = movimientosHoy;
    document.getElementById('card-movimiento-frecuente').innerText = movimientoFrecuente;
}

function calcularDuracion(inicio, fin) {
    if (!inicio || !fin) return "Pendiente";
    let diffMs = new Date(fin) - new Date(inicio);
    if (diffMs < 0) return "Error";
    const dias = Math.floor(diffMs / 86400000); diffMs -= dias * 86400000;
    const horas = Math.floor(diffMs / 3600000); diffMs -= horas * 3600000;
    const minutos = Math.floor(diffMs / 60000);
    let duracionStr = "";
    if (dias > 0) duracionStr += `${dias}d `;
    if (horas > 0) duracionStr += `${horas}h `;
    duracionStr += `${minutos}m`;
    return duracionStr.trim();
}

function renderizarTabla() {
    tablaBody.innerHTML = '';
    if (registros.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 8;
        td.style.textAlign = 'center';
        td.textContent = 'No hay registros.';
        tr.appendChild(td);
        tablaBody.appendChild(tr);
    } else {
        const fragment = document.createDocumentFragment();
        registros.forEach((registro, index) => {
            const tr = document.createElement('tr');

            // Placa
            const tdPlaca = document.createElement('td');
            tdPlaca.textContent = registro.placa;
            tr.appendChild(tdPlaca);

            // Tipo
            const tdTipo = document.createElement('td');
            tdTipo.textContent = registro.tipo;
            tr.appendChild(tdTipo);

            // Ingreso (Convertir UTC a hora local para mostrar)
            const tdIngreso = document.createElement('td');
            tdIngreso.textContent = new Date(registro.fecha_ingreso).toLocaleString('es-CO');
            tr.appendChild(tdIngreso);

            // Salida
            const tdSalida = document.createElement('td');
            tdSalida.textContent = registro.fecha_salida ? new Date(registro.fecha_salida).toLocaleString('es-CO') : '---';
            tr.appendChild(tdSalida);

            // Duración
            const tdDuracion = document.createElement('td');
            const bDuracion = document.createElement('b');
            bDuracion.textContent = calcularDuracion(registro.fecha_ingreso, registro.fecha_salida);
            tdDuracion.appendChild(bDuracion);
            tr.appendChild(tdDuracion);

            // Foto
            const tdFoto = document.createElement('td');
            if (registro.foto_base64) {
                const img = document.createElement('img');
                img.src = registro.foto_base64;
                img.className = 'image-preview';
                tdFoto.appendChild(img);
            } else {
                tdFoto.textContent = 'No hay';
            }
            tr.appendChild(tdFoto);

            // Observaciones
            const tdObs = document.createElement('td');
            tdObs.textContent = registro.observaciones || '---';
            tr.appendChild(tdObs);

            // Acciones
            const tdAcciones = document.createElement('td');
            tdAcciones.className = 'actions-cell';

            const btnEditar = document.createElement('button');
            btnEditar.className = 'edit-btn';
            btnEditar.textContent = 'Editar';
            // Usamos el ID real de base de datos o el indice del array local
            // Para editar en array local es facil usar indice, al guardar usaremos el registro.id
            btnEditar.onclick = () => editarRegistro(index);
            tdAcciones.appendChild(btnEditar);

            const btnEliminar = document.createElement('button');
            btnEliminar.className = 'delete-btn';
            btnEliminar.textContent = 'X';
            btnEliminar.onclick = () => eliminarRegistro(index);
            tdAcciones.appendChild(btnEliminar);

            tr.appendChild(tdAcciones);
            fragment.appendChild(tr);
        });
        tablaBody.appendChild(fragment);
    }
}

async function cargarDesdeSupabase() {
    try {
        const { data, error } = await supabaseClient
            .from('registros')
            .select('*')
            .order('fecha_ingreso', { ascending: false });

        if (error) throw error;

        registros = data || [];
        // También cargar preferencia local del buque si existe
        buqueNombreInput.value = localStorage.getItem('buqueNombre') || '';
        if (registros.length > 0 && registros[0].buque) {
            // Opcional: tomar el buque del último registro si es más reciente
        }
        actualizarVistaCompleta();
    } catch (error) {
        console.error('Error cargando registros:', error);
        alert('Error al cargar datos: ' + error.message);
    }
}

const obtenerBase64DeImagen = file => new Promise((resolve, reject) => {
    if (!file) return resolve(null);
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => resolve(reader.result);
    reader.onerror = error => reject(error);
});

async function manejarEnvio(event) {
    event.preventDefault();
    btnGuardar.disabled = true;
    btnGuardar.textContent = 'Guardando...';

    const editIndex = editIndexInput.value;
    let fotoBase64 = null;

    try {
        if (fotoRegistroInput.files.length > 0) {
            fotoBase64 = await obtenerBase64DeImagen(fotoRegistroInput.files[0]);
        } else if (editIndex !== "") {
            fotoBase64 = registros[editIndex].foto_base64;
        }

        const registroData = {
            placa: form.placa.value.toUpperCase(),
            tipo: form.tipo.value,
            fecha_ingreso: form['fecha-ingreso'].value ? new Date(form['fecha-ingreso'].value).toISOString() : null,
            fecha_salida: form['fecha-salida'].value ? new Date(form['fecha-salida'].value).toISOString() : null,
            foto_base64: fotoBase64,
            observaciones: observacionesInput.value,
            buque: buqueNombreInput.value,
            user_id: currentUser.id
        };

        if (editIndex !== "") {
            // ACTUALIZAR
            const idRegistro = registros[editIndex].id;
            const { error } = await supabaseClient
                .from('registros')
                .update(registroData)
                .eq('id', idRegistro);

            if (error) throw error;

        } else {
            // CREAR
            const { error } = await supabaseClient
                .from('registros')
                .insert([registroData]);

            if (error) throw error;
        }

        // Recargar datos
        localStorage.setItem('buqueNombre', buqueNombreInput.value);
        cancelarEdicion();

        alert('Guardado exitosamente en la nube!'); // Success feedback

        await cargarDesdeSupabase();

    } catch (error) {
        console.error('Error al guardar:', error);
        alert('Error al guardar: ' + error.message);
    } finally {
        btnGuardar.disabled = false;
        btnGuardar.textContent = editIndex !== "" ? 'Actualizar' : 'Guardar Movimiento';
    }
}

function editarRegistro(index) {
    const registro = registros[index];
    form.placa.value = registro.placa;
    form.tipo.value = registro.tipo;
    // Convertir fechas ISO a formato datetime-local para el input (YYYY-MM-DDTHH:mm)
    form['fecha-ingreso'].value = registro.fecha_ingreso ? new Date(registro.fecha_ingreso).toISOString().slice(0, 16) : '';
    form['fecha-salida'].value = registro.fecha_salida ? new Date(registro.fecha_salida).toISOString().slice(0, 16) : '';
    observacionesInput.value = registro.observaciones || '';
    editIndexInput.value = index;
    btnGuardar.innerText = 'Actualizar';
    btnCancelar.style.display = 'block';
    window.scrollTo(0, 0);
}

function cancelarEdicion() {
    form.reset();
    editIndexInput.value = '';
    btnGuardar.innerText = 'Guardar Movimiento';
    btnCancelar.style.display = 'none';
    fotoRegistroInput.value = null;
    observacionesInput.value = '';
}

async function eliminarRegistro(index) {
    if (confirm(`¿Eliminar el registro para la placa ${registros[index].placa}?`)) {
        try {
            const idRegistro = registros[index].id;
            const { error } = await supabaseClient
                .from('registros')
                .delete()
                .eq('id', idRegistro);

            if (error) throw error;

            await cargarDesdeSupabase();

        } catch (error) {
            console.error('Error al eliminar:', error);
            alert('Error al eliminar: ' + error.message);
        }
    }
}

async function limpiarTodo() {
    if (confirm("ADVERTENCIA: ¿Estás seguro de borrar TODOS los registros de la base de datos?")) {
        try {
            // Nota: Delete sin where borra todo. RLS debe permitirlo.
            const { error } = await supabaseClient
                .from('registros')
                .delete()
                .neq('id', 0); // Hack para borrar todo si RLS permite

            if (error) throw error;

            localStorage.removeItem('buqueNombre');
            await cargarDesdeSupabase();
        } catch (error) {
            console.error('Error al limpiar todo:', error);
            alert('Error: ' + error.message);
        }
    }
}

function renderizarGrafico() {
    const conteoTipos = registros.reduce((acc, reg) => { acc[reg.tipo] = (acc[reg.tipo] || 0) + 1; return acc; }, {});
    const labels = Object.keys(conteoTipos);
    const data = Object.values(conteoTipos);
    if (myPieChart) myPieChart.destroy();
    if (labels.length > 0) {
        myPieChart = new Chart(pieChartCanvas, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff', '#ff9f40', '#c9cbcf', '#73b764'],
                }]
            },
            options: {
                animation: false,
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: 'Distribución de Movimientos' },
                    datalabels: {
                        formatter: (value, ctx) => {
                            const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1) + '%';
                            return `${value} (${percentage})`;
                        },
                        color: '#fff',
                        font: { weight: 'bold' }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    }
}

// --- INICIO: FUNCIÓN DE EXPORTAR A PDF CON FOTOS EN LA TABLA ---
function exportarAPDF() {
    const element = document.getElementById('content-to-export');
    const buque = buqueNombreInput.value;

    const elementToPrint = element.cloneNode(true);

    // 1. Preparar la tabla
    const tableContainer = elementToPrint.querySelector('.table-scroll-container');
    if (tableContainer) {
        tableContainer.style.maxHeight = 'none';
        tableContainer.style.overflowY = 'visible';
        const table = tableContainer.querySelector('table');
        // Eliminar solo la columna de "Acciones" (índice 7)
        table.querySelectorAll('tr').forEach(row => {
            row.deleteCell(7);
        });
        // Ajustar el tamaño de la fuente para un mejor balance
        table.style.fontSize = '12px';
        table.querySelectorAll('th, td').forEach(cell => cell.style.padding = '5px');
    }

    // 2. Preparar el gráfico
    if (myPieChart && myPieChart.canvas) {
        const pieChartImg = document.createElement('img');
        pieChartImg.src = myPieChart.toBase64Image();
        pieChartImg.style.maxWidth = '450px';
        pieChartImg.style.display = 'block';
        pieChartImg.style.margin = '20px auto';
        elementToPrint.querySelector('#pie-chart').replaceWith(pieChartImg);
    }

    // 3. Crear el encabezado
    const header = document.createElement('div');
    header.style.textAlign = 'center';
    header.style.marginBottom = '20px';
    header.innerHTML = `<h1>WSS Insurance GPS</h1><h2>Reporte del Buque: ${buque || 'No especificado'}</h2>`;

    const containerToPrint = document.createElement('div');
    containerToPrint.appendChild(header);
    containerToPrint.appendChild(elementToPrint);

    // 4. Configurar y generar PDF
    const opt = {
        margin: 10,
        filename: `Reporte_${buque.replace(/\s/g, '_') || 'Flota'}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, letterRendering: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
    };

    html2pdf().from(containerToPrint).set(opt).save();
}
// --- FIN: FUNCIÓN DE EXPORTAR A PDF ---

// --- EVENT LISTENERS ---
document.addEventListener('DOMContentLoaded', initDashboard);
form.addEventListener('submit', manejarEnvio);
btnCancelar.addEventListener('click', cancelarEdicion);
btnExportarPdf.addEventListener('click', exportarAPDF);
// buqueNombreInput.addEventListener('input', guardarEnLocalStorage); // Ya no se guarda en local live, solo al enviar
btnLimpiarTodo.addEventListener('click', limpiarTodo);

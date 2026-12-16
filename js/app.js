// app.js
document.addEventListener("DOMContentLoaded", () => {
    const progressBar = document.getElementById("global-progress");

    // Simulamos un incremento parcial de la barra para simular actividad inmediata
    let progressInterval = setInterval(() => {
        let currentWidth = parseFloat(progressBar.style.width);
        if (currentWidth < 85) {
            progressBar.style.width = (currentWidth + 10) + "%";
        }
    }, 200);

    // Consultamos al servidor de PHP de forma asíncrona
    fetch('datos.php')
        .then(response => response.json())
        .then(data => {
            // Detenemos la simulación previa y llenamos la barra al 100%
            clearInterval(progressInterval);
            progressBar.style.width = "100%";
            
            // Ocultamos la animación de la barra tras finalizar exitosamente
            setTimeout(() => { progressBar.parentElement.style.display = 'none'; }, 500);

            // Renderizamos los resultados en cada tarjeta quitando los placeholders
            actualizarTarjeta("card-usuarios", data.usuarios_activos.valor, `${data.usuarios_activos.cambio} vs mes anterior`);
            actualizarTarjeta("card-conversion", data.tasa_conversion.valor, `${data.tasa_conversion.cambio} de mejora`);
            actualizarTarjeta("card-ingresos", data.ingresos_mes.valor, `${data.ingresos_mes.cambio} crecimiento`);
        })
        .catch(error => {
            console.error("Error al recuperar las estadísticas:", error);
            clearInterval(progressInterval);
        });
});

// Función auxiliar para renderizar los datos limpios en la UI
function actualizarTarjeta(idContenedor, valor, descripcion) {
    const card = document.getElementById(idContenedor);
    const body = card.querySelector('.card-body');
    
    // Obtenemos el título original (que no tenía placeholder)
    const tituloOriginal = body.querySelector('.card-subtitle').innerText;

    // Sustituimos todo el bloque interno eliminando las clases de placeholder
    body.className = "card-body animate-fade-in"; // Puedes añadir transiciones CSS si deseas
    body.innerHTML = `
        <h6 class="card-subtitle mb-2 text-muted text-uppercase">${tituloOriginal}</h6>
        <h2 class="card-title fw-bold text-dark">${valor}</h2>
        <p class="card-text text-success small fw-semibold mt-2">
            <span class="badge bg-success-subtle text-success me-1">↑</span> ${descripcion}
        </p>
    `;
}
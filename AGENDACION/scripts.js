function mostrarExito(mensaje, url) {
    alert(mensaje);
    window.location.href = url;
}

function mostrarError(mensaje, url) {
    alert(mensaje);
    window.location.href = url;
}

function mostrarAdvertencia(mensaje, url) {
    alert(mensaje);
    window.location.href = url;
}

function confirmarAccion(mensaje) {
    return confirm(mensaje);
}

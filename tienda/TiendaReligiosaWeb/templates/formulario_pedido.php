<?php ob_start(); ?>

<div class="row justify-content-center">
<div class="col-md-6">

    <h2 class="text-center mb-4">📋 Datos del Cliente</h2>

    <div class="card shadow p-4">

        <form method="POST" action="index.php?controller=pedido&action=finalizar"
              id="formCliente" novalidate>

            <!-- NOMBRE -->
            <div class="mb-3">
                <label class="form-label">Nombre completo *</label>
                <input type="text" name="nombre" id="nombre" class="form-control"
                       placeholder="Ej: Juan Pérez García">
                <div class="invalid-feedback" id="error-nombre"></div>
            </div>

            <!-- TELÉFONO -->
            <div class="mb-3">
                <label class="form-label">Teléfono *</label>
                <input type="text" name="telefono" id="telefono" class="form-control"
                       placeholder="Ej: 7331234567" maxlength="10">
                <div class="invalid-feedback" id="error-telefono"></div>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control"
                       placeholder="Ej: correo@gmail.com">
                <div class="invalid-feedback" id="error-email"></div>
            </div>

            <!-- DIRECCIÓN -->
            <div class="mb-3">
                <label class="form-label">Dirección *</label>
                <textarea name="direccion" id="direccion" class="form-control" rows="3"
                          placeholder="Calle, número, colonia..."></textarea>
                <div class="invalid-feedback" id="error-direccion"></div>
            </div>

            <button type="submit" class="btn btn-success w-100">
                ✅ Confirmar Pedido
            </button>

            <a href="index.php?controller=pedido&action=carrito"
               class="btn btn-secondary w-100 mt-2">
                ← Volver al carrito
            </a>

        </form>
    </div>
</div>
</div>

<script>
document.getElementById('formCliente').addEventListener('submit', function(e) {

    let valido = true;

    // ─── NOMBRE ───
    const nombre = document.getElementById('nombre');
    const errorNombre = document.getElementById('error-nombre');

    if (nombre.value.trim() === '') {
        errorNombre.textContent = 'El nombre no puede estar vacío.';
        nombre.classList.add('is-invalid');
        valido = false;
    } else if (/\d/.test(nombre.value)) {
        errorNombre.textContent = 'El nombre no puede contener números.';
        nombre.classList.add('is-invalid');
        valido = false;
    } else {
        nombre.classList.remove('is-invalid');
        nombre.classList.add('is-valid');
    }

    // ─── TELÉFONO ───
    const telefono = document.getElementById('telefono');
    const errorTelefono = document.getElementById('error-telefono');

    if (!/^\d{10}$/.test(telefono.value.trim())) {
        errorTelefono.textContent = 'El teléfono debe tener exactamente 10 dígitos numéricos.';
        telefono.classList.add('is-invalid');
        valido = false;
    } else {
        telefono.classList.remove('is-invalid');
        telefono.classList.add('is-valid');
    }

    // ─── EMAIL ───
    const email = document.getElementById('email');
    const errorEmail = document.getElementById('error-email');
    const regexEmail = /^[a-zA-Z0-9._%+-]+@(gmail|hotmail|outlook)\.(com)$/;

    if (email.value.trim() !== '' && !regexEmail.test(email.value.trim())) {
        errorEmail.textContent = 'El email debe ser @gmail.com, @hotmail.com o @outlook.com.';
        email.classList.add('is-invalid');
        valido = false;
    } else {
        email.classList.remove('is-invalid');
        if (email.value.trim() !== '') email.classList.add('is-valid');
    }

    // ─── DIRECCIÓN ───
    const direccion = document.getElementById('direccion');
    const errorDireccion = document.getElementById('error-direccion');

    if (direccion.value.trim() === '') {
        errorDireccion.textContent = 'La dirección no puede estar vacía.';
        direccion.classList.add('is-invalid');
        valido = false;
    } else {
        direccion.classList.remove('is-invalid');
        direccion.classList.add('is-valid');
    }

    if (!valido) e.preventDefault();
});

// Bloquear letras en teléfono al escribir
document.getElementById('telefono').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
});
</script>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
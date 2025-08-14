function showConfirmation() {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Si cancelas, se perderán los cambios realizados.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#9c27b0',
        cancelButtonColor: '#ccc',
        confirmButtonText: 'Sí, salir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(
                'Cancelado',
                'Has cancelado los cambios.',
                'success'
            ).then(() => {
                window.location.href = 'index.php';
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            Swal.fire(
                'Cancelado',
                'Has decidido continuar editando.',
                'info'
            );
        }
    });
}

window.onload = function() {
    document.querySelector('.btn-success').addEventListener('click', function() {
        Swal.fire(
            'Cambios realizados',
            'Los cambios se han realizado satisfactoriamente.',
            'success'
        );
    });
};

function showConfirmation2(event) {
    event.preventDefault(); // Evitar que el formulario se envíe automáticamente

    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm').submit(); // Enviar el formulario
        }
    });
}


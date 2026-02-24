document.getElementById('equipoForm').addEventListener('submit', function(e) {
    let marca = document.getElementById('marca').value.trim();
    let modelo = document.getElementById('modelo').value.trim();
    let precio = document.getElementById('precio').value;
    let stock = document.getElementById('stock').value;
    
    let errorMsg = document.getElementById('error-msg');

    if (marca === '' || modelo === '' || precio < 0 || stock < 0) {
        e.preventDefault(); // Detiene el envío del formulario
        errorMsg.style.display = 'block';
    } else {
        errorMsg.style.display = 'none';
    }
});
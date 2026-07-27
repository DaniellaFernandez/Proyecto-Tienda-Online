/* =====================================================
   Validación del formulario de pedidos.
   Verifica que todos los campos estén completos antes
   del envío del formulario.
   ===================================================== */

function validarFormulario() {

    let cliente = document.getElementById("cliente").value.trim();

    let producto = document.getElementById("producto").value.trim();

    let cantidad = document.getElementById("cantidad").value;

    if (cliente == "" || producto == "" || cantidad == "") {

        alert("Debe completar todos los campos.");

        return false;

    }

    return true;

}
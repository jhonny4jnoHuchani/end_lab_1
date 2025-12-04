function validarFormulario() {
  var formulario = document.forms[0];
  var campos = formulario.querySelectorAll(
    'input[type="text"], input[type="date"]'
  );

  for (var i = 0; i < campos.length; i++) {
    if (campos[i].value.trim() === "") {
      alert(
        "Por favor, complete el campo: " + campos[i].previousSibling.textContent
      );
      campos[i].focus();
      return false;
    }
  }

  return true;
}

window.onload = function () {
  var formularios = document.getElementsByTagName("form");
  for (var i = 0; i < formularios.length; i++) {
    formularios[i].onsubmit = validarFormulario;
  }

  var botonesEliminar = document.querySelectorAll('a[href*="eliminacion"]');
  for (var j = 0; j < botonesEliminar.length; j++) {
    botonesEliminar[j].onclick = function () {
      return confirm("¿Está seguro de eliminar este registro?");
    };
  }
};
